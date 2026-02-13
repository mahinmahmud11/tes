<?php

namespace App\Http\Controllers;

use App\Events\ChatMessageSent;
use App\Events\UserTyping;
use App\Models\ActivityLog;
use App\Models\ChatAttachment;
use App\Models\ChatMessage;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketNotification;
use App\Notifications\TicketEmailNotification;
use App\Notifications\TicketWhatsAppNotification;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index(Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        $messages = ChatMessage::with(['user.role', 'attachments', 'replyTo.user'])
            ->where('ticket_id', $ticket->id)
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read (read receipt)
        ChatMessage::where('ticket_id', $ticket->id)
            ->where('user_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json($messages);
    }

    public function typing(Request $request, Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        event(new UserTyping($ticket->id, auth()->id(), auth()->user()->name));
        return response()->json(['ok' => true]);
    }

    public function store(Request $request, Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        $request->validate([
            'message' => 'nullable|string|max:10000',
            'is_internal_note' => 'boolean',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|max:10240',
        ]);

        $hasMessage = $request->filled('message') && trim($request->message) !== '';
        $hasAttachments = $request->hasFile('attachments') && count($request->file('attachments')) > 0;
        if (! $hasMessage && ! $hasAttachments) {
            return response()->json(['message' => 'Pesan atau lampiran wajib diisi.'], 422);
        }

        // Check permission for internal note
        if ($request->boolean('is_internal_note')) {
            if (!auth()->user()->isAdmin() && !auth()->user()->isSupervisor() && !auth()->user()->isTechnician()) {
                abort(403, 'Only admin, supervisor and technician can create internal notes.');
            }
        }

        $replyToId = $request->filled('reply_to_id') ? $request->reply_to_id : null;
        if ($replyToId) {
            $replyMsg = ChatMessage::where('ticket_id', $ticket->id)->find($replyToId);
            if (!$replyMsg) {
                $replyToId = null;
            }
        }

        $chatMessage = ChatMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $hasMessage ? trim($request->message) : '',
            'reply_to_id' => $replyToId,
            'is_internal_note' => $request->boolean('is_internal_note', false),
        ]);

        // Handle attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('chats/attachments', 'public');
                
                ChatAttachment::create([
                    'chat_message_id' => $chatMessage->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        $chatMessage->load(['user.role', 'attachments', 'replyTo.user']);

        // Broadcast event (jangan gagalkan response jika Pusher/broadcast error)
        try {
            event(new ChatMessageSent($chatMessage));
        } catch (\Throwable $e) {
            Log::warning('ChatMessageSent broadcast failed: ' . $e->getMessage());
        }

        // Notifikasi: pesan baru di tiket — jangan gagalkan response jika notifikasi error
        try {
            $ticket->load('user', 'assignedTechnician');
            $msg = $request->boolean('is_internal_note') ? 'Pesan internal baru di tiket ' . $ticket->ticket_number : 'Pesan baru di tiket ' . $ticket->ticket_number;
            $senderId = auth()->id();

            if (!$request->boolean('is_internal_note') && (int) $ticket->user_id !== (int) $senderId) {
                $u = $ticket->user;
                if ($u) {
                    if ($u->wantsNotification('in_app')) {
                        $u->notify(new TicketNotification('chat_message', $ticket, $msg, $chatMessage->id));
                    }
                    if ($u->wantsNotification('email')) {
                        $u->notify(new TicketEmailNotification('chat_message', $ticket, $msg, $chatMessage->id));
                    }
                    if ($u->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($u->phone)) {
                        $u->notify(new TicketWhatsAppNotification('chat_message', $ticket, $msg, $chatMessage->id));
                    }
                }
            }
            if ($ticket->assigned_to && (int) $ticket->assigned_to !== (int) $senderId) {
                $tech = $ticket->assignedTechnician;
                if ($tech) {
                    if ($tech->wantsNotification('in_app')) {
                        $tech->notify(new TicketNotification('chat_message', $ticket, $msg, $chatMessage->id));
                    }
                    if ($tech->wantsNotification('email')) {
                        $tech->notify(new TicketEmailNotification('chat_message', $ticket, $msg, $chatMessage->id));
                    }
                    if ($tech->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($tech->phone)) {
                        $tech->notify(new TicketWhatsAppNotification('chat_message', $ticket, $msg, $chatMessage->id));
                    }
                }
            }

            $admins = User::whereHas('role', fn ($q) => $q->where('name', 'admin'))
                ->where('is_active', true)
                ->where('id', '!=', $senderId)
                ->get();
            foreach ($admins as $admin) {
                if ($admin->wantsNotification('in_app')) {
                    $admin->notify(new TicketNotification('chat_message', $ticket, $msg, $chatMessage->id));
                }
                if ($admin->wantsNotification('email')) {
                    $admin->notify(new TicketEmailNotification('chat_message', $ticket, $msg, $chatMessage->id));
                }
                if ($admin->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($admin->phone)) {
                    $admin->notify(new TicketWhatsAppNotification('chat_message', $ticket, $msg, $chatMessage->id));
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Chat notifications failed: ' . $e->getMessage());
        }

        // Activity log (jangan gagalkan response)
        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'send_chat_message',
                'model_type' => ChatMessage::class,
                'model_id' => $chatMessage->id,
                'description' => "Sent chat message in ticket {$ticket->ticket_number}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('ActivityLog failed for chat: ' . $e->getMessage());
        }

        return response()->json($chatMessage, 201);
    }

    public function markAsRead(ChatMessage $chatMessage)
    {
        if ($chatMessage->user_id !== auth()->id()) {
            $chatMessage->update(['is_read' => true]);
        }

        return response()->json(['success' => true]);
    }
}
