<?php

namespace App\Http\Controllers;

use App\Events\DashboardStatsRefresh;
use App\Events\TicketAssigned;
use App\Events\TicketStatusChanged;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\SlaSetting;
use App\Models\SubCategory;
use App\Models\Ticket;
use App\Models\QuickReplyTemplate;
use App\Models\TicketAttachment;
use App\Models\TicketTimeline;
use App\Models\User;
use App\Notifications\TicketNotification;
use App\Notifications\TicketEmailNotification;
use App\Notifications\TicketWhatsAppNotification;
use App\Services\WhatsAppService;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\StoreSubTicketRequest;
use App\Http\Requests\StoreFeedbackRequest;
use App\Http\Requests\UpdateTicketRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Ticket::with(['user', 'assignedTechnician', 'category', 'subCategory']);

        // Filter berdasarkan role
        if ($user->isUser()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isTechnician()) {
            $query->where('assigned_to', $user->id);
        }
        // Admin bisa lihat semua

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tickets = $query->latest()->paginate(15);

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->with('subCategories')->get();

        return view('tickets.create', compact('categories'));
    }

    public function store(StoreTicketRequest $request)
    {
        $user = auth()->user();
        
        // Generate ticket number
        $ticketNumber = 'TKT-' . strtoupper(Str::random(8));

        // Calculate SLA dates
        $slaSetting = SlaSetting::find($request->sla_setting_id);
        $responseDueAt = $slaSetting ? now()->addHours($slaSetting->response_time_hours) : null;
        $resolutionDueAt = $slaSetting ? now()->addHours($slaSetting->resolution_time_hours) : null;

        $ticket = Ticket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $user->id,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'priority' => $request->priority,
            'status' => 'open',
            'subject' => $request->subject,
            'description' => $request->description,
            'sla_setting_id' => $request->sla_setting_id,
            'response_due_at' => $responseDueAt,
            'resolution_due_at' => $resolutionDueAt,
        ]);

        // Handle attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets/attachments', 'public');
                
                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        // Auto assign (opsional, diaktifkan lewat .env TICKET_AUTO_ASSIGN=true)
        if (config('helpdesk.auto_assign_tickets', false)) {
            $technician = User::whereHas('role', fn ($q) => $q->where('name', 'technician'))
                ->where('is_active', true)
                ->withCount(['assignedTickets' => fn ($q) => $q->whereIn('status', ['open', 'in_progress'])])
                ->orderBy('assigned_tickets_count')
                ->first();
            if ($technician) {
                $ticket->update(['assigned_to' => $technician->id, 'status' => 'in_progress', 'responded_at' => now()]);
                TicketTimeline::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $user->id,
                    'action' => 'assigned',
                    'description' => 'Ticket auto-assigned to ' . $technician->name,
                    'new_data' => ['assigned_to' => $technician->id],
                ]);
                event(new TicketAssigned($ticket));
            }
        }

        // Create timeline
        TicketTimeline::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'action' => 'created',
            'description' => 'Ticket created',
        ]);

        // Activity log (jangan gagalkan redirect)
        try {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'create_ticket',
                'model_type' => Ticket::class,
                'model_id' => $ticket->id,
                'description' => "Created ticket {$ticket->ticket_number}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('ActivityLog failed for create_ticket: ' . $e->getMessage());
        }

        try {
            event(new DashboardStatsRefresh());
        } catch (\Throwable $e) {
            Log::warning('DashboardStatsRefresh failed after ticket create: ' . $e->getMessage());
        }

        // Notifikasi tiket baru ke Admin & Teknisi (in-app + email via queue) — jangan gagalkan redirect
        try {
            $adminsAndTechs = User::whereHas('role', fn ($q) => $q->whereIn('name', ['admin', 'technician']))
                ->where('is_active', true)
                ->get();
            $msgNew = "Tiket baru: {$ticket->ticket_number} - {$ticket->subject}";
            foreach ($adminsAndTechs as $u) {
                if ($u->wantsNotification('in_app')) {
                    $u->notify(new TicketNotification('new_ticket', $ticket, $msgNew));
                }
                if ($u->wantsNotification('email')) {
                    $u->notify(new TicketEmailNotification('new_ticket', $ticket, $msgNew));
                }
                if ($u->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($u->phone)) {
                    $u->notify(new TicketWhatsAppNotification('new_ticket', $ticket, $msgNew));
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Notifications failed after ticket create: ' . $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket->id)
            ->with('success', 'Tiket berhasil dibuat.');
    }

    public function show(Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        // Check and update SLA (jangan gagalkan halaman jika error)
        try {
            $ticket->checkSlaOverdue();
        } catch (\Throwable $e) {
            Log::warning('checkSlaOverdue failed: ' . $e->getMessage());
        }

        $ticket->load([
            'user',
            'assignedTechnician',
            'category',
            'subCategory',
            'slaSetting',
            'attachments',
            'timelines.user',
            'chatMessages.user',
            'parent',
            'children.user',
            'relatedAsFirst',
            'relatedAsSecond',
        ]);

        $quickReplyTemplates = (auth()->user()->isAdmin() || auth()->user()->isSupervisor() || auth()->user()->isTechnician())
            ? QuickReplyTemplate::active()->orderBy('name')->get()
            : collect();

        return view('tickets.show', compact('ticket', 'quickReplyTemplates'));
    }

    public function edit(Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $categories = Category::where('is_active', true)->with('subCategories')->get();
        $slaSettings = SlaSetting::where('is_active', true)->get();

        return view('tickets.edit', compact('ticket', 'categories', 'slaSettings'));
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $oldStatus = $ticket->status;
        $oldData = $ticket->toArray();

        $ticket->update($request->validated());

        // Update responded_at if status changed to in_progress
        if ($oldStatus === 'open' && $ticket->status === 'in_progress' && !$ticket->responded_at) {
            $ticket->update(['responded_at' => now()]);
        }

        // Update resolved_at if status changed to solved
        if ($ticket->status === 'solved' && !$ticket->resolved_at) {
            $ticket->update(['resolved_at' => now()]);
        }

        // Handle new attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets/attachments', 'public');
                
                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        // Create timeline for status change
        if ($oldStatus !== $ticket->status) {
            TicketTimeline::create([
                'ticket_id' => $ticket->id,
                'user_id' => auth()->id(),
                'action' => 'status_changed',
                'description' => "Status changed from {$oldStatus} to {$ticket->status}",
                'old_data' => ['status' => $oldStatus],
                'new_data' => ['status' => $ticket->status],
            ]);

            try {
                event(new TicketStatusChanged($ticket, $oldStatus, $ticket->status));
                event(new DashboardStatsRefresh());
            } catch (\Throwable $e) {
                Log::warning('Update ticket events failed: ' . $e->getMessage());
            }

            // Notifikasi ke user & teknisi — jangan gagalkan redirect jika error
            try {
                $msgStatus = "Status tiket {$ticket->ticket_number} diubah menjadi " . str_replace('_', ' ', $ticket->status);
                $ticketFresh = $ticket->fresh();
                $ticket->load('user', 'assignedTechnician');
                $ticketUser = $ticket->user;
                if ($ticketUser && (int) $ticket->user_id !== (int) auth()->id()) {
                    if ($ticketUser->wantsNotification('in_app')) {
                        $ticketUser->notify(new TicketNotification('status_changed', $ticketFresh, $msgStatus));
                    }
                    if ($ticketUser->wantsNotification('email')) {
                        $ticketUser->notify(new TicketEmailNotification('status_changed', $ticketFresh, $msgStatus));
                    }
                    if ($ticketUser->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($ticketUser->phone)) {
                        $ticketUser->notify(new TicketWhatsAppNotification('status_changed', $ticketFresh, $msgStatus));
                    }
                }
                if ($ticket->assigned_to && (int) $ticket->assigned_to !== (int) auth()->id()) {
                    $tech = $ticket->assignedTechnician;
                    if ($tech) {
                        if ($tech->wantsNotification('in_app')) {
                            $tech->notify(new TicketNotification('status_changed', $ticketFresh, $msgStatus));
                        }
                        if ($tech->wantsNotification('email')) {
                            $tech->notify(new TicketEmailNotification('status_changed', $ticketFresh, $msgStatus));
                        }
                        if ($tech->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($tech->phone)) {
                            $tech->notify(new TicketWhatsAppNotification('status_changed', $ticketFresh, $msgStatus));
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Update ticket notifications failed: ' . $e->getMessage());
            }
        }

        // Activity log (jangan gagalkan redirect)
        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'update_ticket',
                'model_type' => Ticket::class,
                'model_id' => $ticket->id,
                'description' => "Updated ticket {$ticket->ticket_number}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('ActivityLog failed for update_ticket: ' . $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket->id)
            ->with('success', 'Tiket berhasil diperbarui.');
    }

    public function assign(Request $request, Ticket $ticket)
    {
        $this->authorize('assign', $ticket);

        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $oldAssignedTo = $ticket->assigned_to;

        $ticket->update([
            'assigned_to' => $request->assigned_to,
            'status' => 'in_progress',
            'responded_at' => now(),
        ]);

        // Create timeline
        TicketTimeline::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'action' => 'assigned',
            'description' => "Ticket assigned to technician",
            'old_data' => ['assigned_to' => $oldAssignedTo],
            'new_data' => ['assigned_to' => $request->assigned_to],
        ]);

        try {
            event(new TicketAssigned($ticket));
            event(new DashboardStatsRefresh());
        } catch (\Throwable $e) {
            Log::warning('Assign events failed: ' . $e->getMessage());
        }

        // Notifikasi ke teknisi & pemilik tiket — jangan gagalkan redirect jika error
        try {
            $ticketFresh = $ticket->fresh();
            $technician = User::find($request->assigned_to);
            if ($technician && (int) $technician->id !== (int) auth()->id()) {
                if ($technician->wantsNotification('in_app')) {
                    $technician->notify(new TicketNotification('assigned', $ticketFresh, "Tiket {$ticket->ticket_number} di-assign ke Anda.", null));
                }
                if ($technician->wantsNotification('email')) {
                    $technician->notify(new TicketEmailNotification('assigned', $ticketFresh, "Tiket {$ticket->ticket_number} di-assign ke Anda.", null));
                }
                if ($technician->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($technician->phone)) {
                    $technician->notify(new TicketWhatsAppNotification('assigned', $ticketFresh, "Tiket {$ticket->ticket_number} di-assign ke Anda.", null));
                }
            }
            $ticketUser = $ticket->user;
            if ($ticketUser && (int) $ticket->user_id !== (int) auth()->id()) {
                if ($ticketUser->wantsNotification('in_app')) {
                    $ticketUser->notify(new TicketNotification('assigned', $ticketFresh, "Tiket {$ticket->ticket_number} telah di-assign ke teknisi.", null));
                }
                if ($ticketUser->wantsNotification('email')) {
                    $ticketUser->notify(new TicketEmailNotification('assigned', $ticketFresh, "Tiket {$ticket->ticket_number} telah di-assign ke teknisi.", null));
                }
                if ($ticketUser->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($ticketUser->phone)) {
                    $ticketUser->notify(new TicketWhatsAppNotification('assigned', $ticketFresh, "Tiket {$ticket->ticket_number} telah di-assign ke teknisi.", null));
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Assign notifications failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Tiket berhasil di-assign.');
    }

    public function reopen(Ticket $ticket)
    {
        $this->authorize('reopen', $ticket);

        $oldStatus = $ticket->status;

        $ticket->update([
            'status' => 'open',
            'reopen_count' => $ticket->reopen_count + 1,
        ]);

        // Create timeline
        TicketTimeline::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'action' => 'reopened',
            'description' => "Ticket reopened",
            'old_data' => ['status' => $oldStatus],
            'new_data' => ['status' => 'open'],
        ]);

        try {
            event(new TicketStatusChanged($ticket, $oldStatus, 'open'));
            event(new DashboardStatsRefresh());
        } catch (\Throwable $e) {
            Log::warning('Reopen events failed: ' . $e->getMessage());
        }

        // Notifikasi ke pemilik tiket & teknisi — jangan gagalkan redirect jika error
        try {
            $ticket->load('user', 'assignedTechnician');
            $ticketFresh = $ticket->fresh();
            $msgReopen = "Tiket {$ticket->ticket_number} dibuka kembali.";
            $ticketUser = $ticket->user;
            if ($ticketUser && (int) $ticket->user_id !== (int) auth()->id()) {
                if ($ticketUser->wantsNotification('in_app')) {
                    $ticketUser->notify(new TicketNotification('reopened', $ticketFresh, $msgReopen));
                }
                if ($ticketUser->wantsNotification('email')) {
                    $ticketUser->notify(new TicketEmailNotification('reopened', $ticketFresh, $msgReopen));
                }
                if ($ticketUser->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($ticketUser->phone)) {
                    $ticketUser->notify(new TicketWhatsAppNotification('reopened', $ticketFresh, $msgReopen));
                }
            }
            if ($ticket->assigned_to && (int) $ticket->assigned_to !== (int) auth()->id()) {
                $tech = $ticket->assignedTechnician;
                if ($tech) {
                    if ($tech->wantsNotification('in_app')) {
                        $tech->notify(new TicketNotification('reopened', $ticketFresh, $msgReopen));
                    }
                    if ($tech->wantsNotification('email')) {
                        $tech->notify(new TicketEmailNotification('reopened', $ticketFresh, $msgReopen));
                    }
                    if ($tech->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($tech->phone)) {
                        $tech->notify(new TicketWhatsAppNotification('reopened', $ticketFresh, $msgReopen));
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Reopen notifications failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Tiket berhasil dibuka kembali.');
    }

    public function close(Ticket $ticket)
    {
        $this->authorize('close', $ticket);

        $oldStatus = $ticket->status;

        $ticket->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        // Create timeline
        TicketTimeline::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'action' => 'closed',
            'description' => "Ticket closed",
            'old_data' => ['status' => $oldStatus],
            'new_data' => ['status' => 'closed'],
        ]);

        try {
            event(new TicketStatusChanged($ticket, $oldStatus, 'closed'));
            event(new DashboardStatsRefresh());
        } catch (\Throwable $e) {
            Log::warning('Close events failed: ' . $e->getMessage());
        }

        // Notifikasi ke pemilik tiket & teknisi — jangan gagalkan redirect jika error
        try {
            $ticket->load('user', 'assignedTechnician');
            $ticketFresh = $ticket->fresh();
            $msgClosed = "Tiket {$ticket->ticket_number} telah ditutup.";
            $ticketUser = $ticket->user;
            if ($ticketUser && (int) $ticket->user_id !== (int) auth()->id()) {
                if ($ticketUser->wantsNotification('in_app')) {
                    $ticketUser->notify(new TicketNotification('closed', $ticketFresh, $msgClosed));
                }
                if ($ticketUser->wantsNotification('email')) {
                    $ticketUser->notify(new TicketEmailNotification('closed', $ticketFresh, $msgClosed));
                }
                if ($ticketUser->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($ticketUser->phone)) {
                    $ticketUser->notify(new TicketWhatsAppNotification('closed', $ticketFresh, $msgClosed));
                }
            }
            if ($ticket->assigned_to && (int) $ticket->assigned_to !== (int) auth()->id()) {
                $tech = $ticket->assignedTechnician;
                if ($tech) {
                    if ($tech->wantsNotification('in_app')) {
                        $tech->notify(new TicketNotification('closed', $ticketFresh, $msgClosed));
                    }
                    if ($tech->wantsNotification('email')) {
                        $tech->notify(new TicketEmailNotification('closed', $ticketFresh, $msgClosed));
                    }
                    if ($tech->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($tech->phone)) {
                        $tech->notify(new TicketWhatsAppNotification('closed', $ticketFresh, $msgClosed));
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Close notifications failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Tiket berhasil ditutup.');
    }

    public function createSubTicket(Ticket $parent)
    {
        $this->authorize('createSubTicket', $parent);
        $categories = Category::where('is_active', true)->with('subCategories')->get();
        return view('tickets.sub-ticket-create', compact('parent', 'categories'));
    }

    public function storeSubTicket(StoreSubTicketRequest $request, Ticket $parent)
    {
        $user = auth()->user();
        $slaSetting = SlaSetting::resolveForTicket($request->category_id, $request->priority);
        $responseDueAt = $slaSetting ? now()->addHours($slaSetting->response_time_hours) : null;
        $resolutionDueAt = $slaSetting ? now()->addHours($slaSetting->resolution_time_hours) : null;

        $ticket = Ticket::create([
            'parent_id' => $parent->id,
            'ticket_number' => 'TKT-' . strtoupper(Str::random(8)),
            'user_id' => $user->id,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'priority' => $request->priority,
            'status' => 'open',
            'subject' => $request->subject,
            'description' => $request->description,
            'sla_setting_id' => $slaSetting?->id,
            'response_due_at' => $responseDueAt,
            'resolution_due_at' => $resolutionDueAt,
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('tickets/attachments', 'public');
                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        if (config('helpdesk.auto_assign_tickets', false)) {
            $technician = User::whereHas('role', fn ($q) => $q->where('name', 'technician'))
                ->where('is_active', true)
                ->withCount(['assignedTickets' => fn ($q) => $q->whereIn('status', ['open', 'in_progress'])])
                ->orderBy('assigned_tickets_count')
                ->first();
            if ($technician) {
                $ticket->update(['assigned_to' => $technician->id, 'status' => 'in_progress', 'responded_at' => now()]);
                TicketTimeline::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $user->id,
                    'action' => 'assigned',
                    'description' => 'Ticket auto-assigned to ' . $technician->name,
                    'new_data' => ['assigned_to' => $technician->id],
                ]);
                try {
                    event(new TicketAssigned($ticket));
                } catch (\Throwable $e) {
                    Log::warning('SubTicket TicketAssigned failed: ' . $e->getMessage());
                }
            }
        }

        TicketTimeline::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'action' => 'created',
            'description' => 'Sub-ticket created (parent: ' . $parent->ticket_number . ')',
        ]);

        try {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'create_sub_ticket',
                'model_type' => Ticket::class,
                'model_id' => $ticket->id,
                'description' => "Created sub-ticket {$ticket->ticket_number} under {$parent->ticket_number}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('ActivityLog failed for create_sub_ticket: ' . $e->getMessage());
        }

        try {
            event(new DashboardStatsRefresh());
        } catch (\Throwable $e) {
            Log::warning('SubTicket DashboardStatsRefresh failed: ' . $e->getMessage());
        }

        try {
            $adminsAndTechs = User::whereHas('role', fn ($q) => $q->whereIn('name', ['admin', 'technician']))
                ->where('is_active', true)
                ->get();
            $msgNew = "Sub-tiket baru: {$ticket->ticket_number} - {$ticket->subject} (parent: {$parent->ticket_number})";
            foreach ($adminsAndTechs as $u) {
                if ($u->wantsNotification('in_app')) {
                    $u->notify(new TicketNotification('new_ticket', $ticket, $msgNew));
                }
                if ($u->wantsNotification('email')) {
                    $u->notify(new TicketEmailNotification('new_ticket', $ticket, $msgNew));
                }
                if ($u->wantsNotification('whatsapp') && WhatsAppService::isEnabled() && !empty($u->phone)) {
                    $u->notify(new TicketWhatsAppNotification('new_ticket', $ticket, $msgNew));
                }
            }
        } catch (\Throwable $e) {
            Log::warning('SubTicket notifications failed: ' . $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket->id)
            ->with('success', 'Sub-tiket berhasil dibuat.');
    }

    public function storeRelated(Request $request, Ticket $ticket)
    {
        $this->authorize('addRelated', $ticket);

        $request->validate([
            'related_ticket_id' => 'nullable|exists:tickets,id',
            'ticket_number' => 'nullable|string|exists:tickets,ticket_number',
        ], [], ['ticket_number' => 'No. tiket']);

        if (empty($request->related_ticket_id) && empty($request->ticket_number)) {
            return back()->with('error', 'Masukkan No. tiket atau pilih tiket.');
        }

        $relatedId = $request->related_ticket_id
            ?? Ticket::where('ticket_number', $request->ticket_number)->value('id');

        if ($relatedId == $ticket->id) {
            return back()->with('error', 'Tiket tidak dapat ditautkan ke dirinya sendiri.');
        }

        $related = Ticket::findOrFail($relatedId);
        if (!auth()->user()->can('view', $related)) {
            return back()->with('error', 'Anda tidak memiliki akses ke tiket tersebut.');
        }

        if ($ticket->relatedAsFirst->contains($related) || $ticket->relatedAsSecond->contains($related)) {
            return back()->with('error', 'Tiket tersebut sudah ditautkan.');
        }

        $ticket->relatedAsFirst()->attach($related->id);
        $related->relatedAsFirst()->attach($ticket->id);

        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'link_related_ticket',
                'model_type' => Ticket::class,
                'model_id' => $ticket->id,
                'description' => "Linked {$ticket->ticket_number} with {$related->ticket_number}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('ActivityLog failed for link_related_ticket: ' . $e->getMessage());
        }

        return back()->with('success', 'Tiket terkait berhasil ditambahkan.');
    }

    public function destroyRelated(Ticket $ticket, Ticket $related)
    {
        $this->authorize('removeRelated', $ticket);

        $ticket->relatedAsFirst()->detach($related->id);
        $ticket->relatedAsSecond()->detach($related->id);
        $related->relatedAsFirst()->detach($ticket->id);
        $related->relatedAsSecond()->detach($ticket->id);

        return back()->with('success', 'Tautan tiket terkait dihapus.');
    }

    public function storeFeedback(StoreFeedbackRequest $request, Ticket $ticket)
    {
        $ticket->update([
            'rating' => $request->rating,
            'feedback_comment' => $request->feedback_comment,
            'feedback_at' => now(),
        ]);

        TicketTimeline::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'action' => 'feedback',
            'description' => 'User gave rating: ' . $request->rating . '/5' . ($request->feedback_comment ? ' with comment' : ''),
        ]);

        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'ticket_feedback',
                'model_type' => Ticket::class,
                'model_id' => $ticket->id,
                'description' => "Feedback submitted for ticket {$ticket->ticket_number} (rating: {$request->rating}/5)",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('ActivityLog failed for ticket_feedback: ' . $e->getMessage());
        }

        return back()->with('success', 'Terima kasih! Rating dan komentar Anda telah disimpan.');
    }
}
