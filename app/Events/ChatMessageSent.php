<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public ChatMessage $chatMessage
    ) {}

    public function broadcastOn(): Channel
    {
        // Private channel berdasarkan ticket_id
        return new PrivateChannel('ticket.' . $this->chatMessage->ticket_id);
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        $msg = $this->chatMessage;
        $msg->load(['user.role', 'attachments', 'replyTo.user']);
        $replyTo = $msg->replyTo ? [
            'id' => $msg->replyTo->id,
            'user_name' => $msg->replyTo->user->name ?? 'User',
            'message' => \Illuminate\Support\Str::limit($msg->replyTo->message, 100),
        ] : null;
        return [
            'id' => $msg->id,
            'ticket_id' => $msg->ticket_id,
            'user_id' => $msg->user_id,
            'user' => $msg->user ? ['name' => $msg->user->name, 'avatar_url' => $msg->user->avatar_url ?? null] : null,
            'user_name' => $msg->user->name,
            'user_role' => $msg->user->role->name ?? null,
            'message' => $msg->message,
            'reply_to_id' => $msg->reply_to_id,
            'reply_to' => $replyTo,
            'is_internal_note' => $msg->is_internal_note,
            'is_read' => $msg->is_read,
            'read_at' => $msg->read_at?->toIso8601String(),
            'created_at' => $msg->created_at->toIso8601String(),
            'attachments' => $msg->attachments->map(function ($attachment) {
                return [
                    'id' => $attachment->id,
                    'file_name' => $attachment->file_name,
                    'file_path' => $attachment->file_path,
                    'file_type' => $attachment->file_type,
                    'file_size' => $attachment->file_size,
                ];
            }),
        ];
    }
}
