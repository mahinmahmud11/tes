@extends('layouts.app')

@section('title', __('Detail Tiket'))
@section('page-title', __('Detail Tiket') . ': ' . $ticket->ticket_number)

@section('content')
<div class="ticket-detail-grid">
    <div class="card">
        <div class="card-header">
            <div class="card-title">{{ $ticket->subject }}</div>
            <div>
                <span class="badge badge-{{ $ticket->status === 'open' ? 'warning' : ($ticket->status === 'solved' ? 'success' : ($ticket->status === 'closed' ? 'secondary' : 'info')) }}">
                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                </span>
                @if($ticket->is_overdue)
                <span class="badge badge-danger">{{ __('Overdue') }}</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div style="margin-bottom: 20px;">
                <strong>{{ __('Ticket No.') }}:</strong> {{ $ticket->ticket_number }}<br>
                <strong>{{ __('Category') }}:</strong> {{ optional($ticket->category)->name ?? '-' }}<br>
                @if($ticket->subCategory)
                <strong>{{ __('Sub Kategori') }}:</strong> {{ $ticket->subCategory->name }}<br>
                @endif
                <strong>{{ __('Priority') }}:</strong> <span class="badge badge-{{ $ticket->priority === 'urgent' ? 'danger' : ($ticket->priority === 'high' ? 'warning' : 'info') }}">{{ ucfirst($ticket->priority) }}</span><br>
                <strong>{{ __('Created by') }}:</strong> {{ optional($ticket->user)->name ?? '-' }}<br>
                <strong>{{ __('Created at') }}:</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}<br>
                @if($ticket->assignedTechnician)
                <strong>{{ __('Technician') }}:</strong> {{ $ticket->assignedTechnician->name }}<br>
                @endif
                @if($ticket->parent)
                <strong>{{ __('Tiket induk') }}:</strong> <a href="{{ route('tickets.show', $ticket->parent->id) }}">{{ $ticket->parent->ticket_number }}</a> — {{ Str::limit($ticket->parent->subject, 40) }}<br>
                @endif
            </div>

            <div style="margin-bottom: 20px;">
                <strong>{{ __('Deskripsi') }}:</strong>
                <div style="margin-top: 10px; padding: 15px; background-color: var(--bg-tertiary); border-radius: 6px;">
                    {{ $ticket->description }}
                </div>
            </div>

            @if($ticket->attachments->count() > 0)
            <div>
                <strong>{{ __('Lampiran') }}:</strong>
                <div class="ticket-attachments-preview" style="margin-top: 10px; display: flex; flex-wrap: wrap; gap: 10px;">
                    @foreach($ticket->attachments as $attachment)
                    @php
                        $attUrl = Storage::url($attachment->file_path);
                        $isImage = \Illuminate\Support\Str::startsWith($attachment->file_type ?? '', 'image/');
                    @endphp
                    @if($isImage)
                    <div class="attachment-preview-thumb" style="position: relative;">
                        <a href="{{ $attUrl }}" target="_blank" class="attachment-preview-link" data-preview-url="{{ $attUrl }}" data-preview-type="image" title="{{ $attachment->file_name }}">
                            <img src="{{ $attUrl }}" alt="{{ $attachment->file_name }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); cursor: pointer;">
                        </a>
                        <span style="display: block; font-size: 11px; color: var(--text-muted); margin-top: 4px; max-width: 80px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $attachment->file_name }}</span>
                    </div>
                    @else
                    <a href="{{ $attUrl }}" target="_blank" class="btn btn-sm btn-secondary">
                        <i class="fas fa-file"></i> {{ $attachment->file_name }}
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>
            @endif

            @can('update', $ticket)
            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border);">
                <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-secondary">
                    <i class="fas fa-edit"></i> {{ __('Edit Tiket') }}
                </a>
            </div>
            @endcan
        </div>
    </div>

    <div class="ticket-sidebar-cards">
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <div class="card-title">{{ __('Actions') }}</div>
            </div>
            <div class="card-body" style="display: flex; flex-direction: column; gap: 10px;">
                @can('assign', $ticket)
                @if(!$ticket->assigned_to)
                <button type="button" class="btn btn-primary" onclick="showAssignModal()">
                    <i class="fas fa-user-plus"></i> {{ __('Assign Technician') }}
                </button>
                @endif
                @endcan

                @can('reopen', $ticket)
                @if($ticket->canReopen())
                <form method="POST" action="{{ route('tickets.reopen', $ticket->id) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-warning" style="width: 100%;">
                        <i class="fas fa-redo"></i> {{ __('Re-open Ticket') }}
                    </button>
                </form>
                @endif
                @endcan

                @can('close', $ticket)
                @if($ticket->status !== 'closed')
                <form method="POST" action="{{ route('tickets.close', $ticket->id) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger" style="width: 100%;">
                        <i class="fas fa-times-circle"></i> {{ __('Close Ticket') }}
                    </button>
                </form>
                @endif
                @endcan
            </div>
        </div>

        {{-- Rating & Feedback (setelah solved/closed) --}}
        @if($ticket->feedback_at)
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <div class="card-title">{{ __('Rating & Feedback') }}</div>
            </div>
            <div class="card-body">
                <div style="margin-bottom: 8px;">
                    <span style="color: var(--accent); font-size: 18px;" title="{{ $ticket->rating }}/5">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star{{ $i <= $ticket->rating ? '' : '-o' }}"></i>
                        @endfor
                    </span>
                    <span style="margin-left: 8px; color: var(--text-muted); font-size: 13px;">{{ $ticket->rating }}/5 — {{ $ticket->feedback_at->format('d/m/Y H:i') }}</span>
                </div>
                @if($ticket->feedback_comment)
                <div style="padding: 10px; background-color: var(--bg-tertiary); border-radius: 6px; font-size: 13px;">{{ $ticket->feedback_comment }}</div>
                @endif
            </div>
        </div>
        @elseif(auth()->user()->can('giveFeedback', $ticket))
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <div class="card-title">{{ __('Give Rating & Feedback') }}</div>
            </div>
            <div class="card-body">
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">{{ __('How was your experience? Give a rating and optional comment.') }}</p>
                <form method="POST" action="{{ route('tickets.feedback.store', $ticket->id) }}">
                    @csrf
                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label">{{ __('Rating *') }}</label>
                        <div id="feedback-stars" style="display: flex; gap: 4px; align-items: center;">
                            @for($i = 1; $i <= 5; $i++)
                            <label style="cursor: pointer; font-size: 28px; color: var(--text-muted); transition: color 0.15s;" class="feedback-star-label" data-value="{{ $i }}" title="{{ $i }}/5">
                                <input type="radio" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} required style="display: none;">
                                <i class="fas fa-star-o feedback-star-icon"></i>
                            </label>
                            @endfor
                            <span id="rating-label" style="font-size: 13px; color: var(--text-secondary); margin-left: 8px;"></span>
                        </div>
                        @error('rating')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label">{{ __('Comment (optional)') }}</label>
                        <textarea name="feedback_comment" class="form-control" rows="3" placeholder="{{ __('Comment or suggestion...') }}">{{ old('feedback_comment') }}</textarea>
                        @error('feedback_comment')<span class="invalid-feedback" style="display: block;">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> {{ __('Send Feedback') }}
                    </button>
                </form>
            </div>
        </div>
        @endif

        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <div class="card-title">{{ __('Sub-tickets') }}</div>
            </div>
            <div class="card-body">
                @if($ticket->children->count() > 0)
                <ul style="list-style: none; padding: 0; margin: 0 0 12px 0;">
                    @foreach($ticket->children as $child)
                    <li style="padding: 8px 0; border-bottom: 1px solid var(--border);">
                        <a href="{{ route('tickets.show', $child->id) }}">{{ $child->ticket_number }}</a>
                        — {{ Str::limit($child->subject, 40) }}
                        <span class="badge badge-{{ $child->status === 'open' ? 'warning' : ($child->status === 'solved' ? 'success' : ($child->status === 'closed' ? 'secondary' : 'info')) }}">{{ ucfirst(str_replace('_', ' ', $child->status)) }}</span>
                    </li>
                    @endforeach
                </ul>
                @else
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">{{ __('No sub-tickets.') }}</p>
                @endif
                @can('createSubTicket', $ticket)
                <a href="{{ route('tickets.sub-ticket.create', $ticket->id) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> {{ __('Create sub-ticket') }}
                </a>
                @endcan
            </div>
        </div>

        @php $relatedTickets = $ticket->related_tickets; @endphp
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <div class="card-title">{{ __('Related tickets') }}</div>
            </div>
            <div class="card-body">
                @if($relatedTickets->count() > 0)
                <ul style="list-style: none; padding: 0; margin: 0 0 12px 0;">
                    @foreach($relatedTickets as $rel)
                    <li style="padding: 8px 0; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <a href="{{ route('tickets.show', $rel->id) }}">{{ $rel->ticket_number }}</a> — {{ Str::limit($rel->subject, 35) }}
                        @can('removeRelated', $ticket)
                        <form method="POST" action="{{ route('tickets.related.destroy', [$ticket->id, $rel->id]) }}" style="display: inline;" onsubmit="return confirm('{{ __('Hapus tautan tiket terkait?') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="{{ __('Remove link') }}"><i class="fas fa-unlink"></i></button>
                        </form>
                        @endcan
                    </li>
                    @endforeach
                </ul>
                @else
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">{{ __('No related tickets yet.') }}</p>
                @endif
                @can('addRelated', $ticket)
                <form method="POST" action="{{ route('tickets.related.store', $ticket->id) }}" style="display: flex; gap: 8px; align-items: flex-end;">
                    @csrf
                    <div class="form-group" style="margin-bottom: 0; flex: 1;">
                        <label class="form-label" style="font-size: 12px;">{{ __('Ticket No.') }}</label>
                        <input type="text" name="ticket_number" class="form-control form-control-sm" placeholder="{{ __('TKT-XXXXXXXX') }}" required>
                    </div>
                    <button type="submit" class="btn btn-sm btn-secondary"><i class="fas fa-link"></i> {{ __('Link') }}</button>
                </form>
                @endcan
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">{{ __('Timeline') }}</div>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    @foreach($ticket->timelines as $timeline)
                    <div style="padding: 12px; background-color: var(--bg-tertiary); border-radius: 6px; border-left: 3px solid var(--accent);">
                        <div style="font-weight: 600; margin-bottom: 5px;">{{ $timeline->user->name }}</div>
                        <div style="font-size: 13px; color: var(--text-secondary);">{{ $timeline->description }}</div>
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 5px;">{{ $timeline->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chat Section -->
<div class="card">
    <div class="card-header">
        <div class="card-title">{{ __('Chat') }}</div>
    </div>
    <div class="card-body">
        <div id="chat-container" class="chat-container">
            <input type="text" id="chat-search" class="form-control" placeholder="{{ __('Search in chat...') }}" style="margin-bottom: 10px;">
            <div id="chat-typing-indicator" style="display: none; font-size: 12px; color: var(--text-muted); margin-bottom: 6px; padding: 4px 0;">...</div>
            <div id="chat-messages" class="chat-messages"></div>
            <div class="chat-input-container">
                <div id="chat-reply-preview" style="display: none; padding: 8px 10px; margin-bottom: 8px; background: var(--bg-tertiary); border-radius: 6px; border-left: 3px solid var(--accent); font-size: 12px; align-items: center; justify-content: space-between; gap: 8px;">
                    <span id="chat-reply-preview-text" style="flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"></span>
                    <button type="button" id="chat-reply-cancel" class="btn btn-sm btn-secondary" title="{{ __('Cancel reply') }}"><i class="fas fa-times"></i> {{ __('Cancel') }}</button>
                </div>
                <div id="chat-attachment-preview-wrap" style="display: none;">
                    <span style="font-size: 12px; color: var(--text-muted); margin-bottom: 6px; display: block;">{{ __('Attachment preview') }}:</span>
                    <div id="chat-attachment-preview" class="chat-attachment-preview" style="padding: 10px 0; border-bottom: 1px solid var(--border); margin-bottom: 10px; flex-wrap: wrap; gap: 10px; align-items: flex-start; display: flex;"></div>
                </div>
                <form id="chat-form" class="chat-input-form">
                    @csrf
                    <input type="hidden" name="reply_to_id" id="chat-reply-to-id" value="">
                    <div class="chat-input-row chat-input-textarea-wrap">
                        <textarea id="chat-message-input" class="chat-input" placeholder="{{ __('Type message or attach file...') }}" rows="2" style="min-height: 42px; resize: vertical;"></textarea>
                    </div>
                    <div class="chat-input-row chat-input-actions">
                        <input type="file" id="chat-attachments" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip" style="display: none;">
                        <button type="button" class="btn btn-secondary chat-btn-attach" onclick="document.getElementById('chat-attachments').click()" title="{{ __('Lampirkan file') }}" aria-label="{{ __('Lampirkan file') }}">
                            <i class="fas fa-paperclip"></i>
                        </button>
                        @if(isset($quickReplyTemplates) && $quickReplyTemplates->isNotEmpty())
                        <div class="chat-quick-reply-wrap">
                            <select id="quick-reply-select" class="form-control chat-quick-reply-select" title="{{ __('Template Balas Cepat') }}">
                                <option value="">{{ __('— Template —') }}</option>
                                @foreach($quickReplyTemplates as $tpl)
                                <option value="{{ e($tpl->content) }}" data-content="{{ e($tpl->content) }}">{{ $tpl->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        @if(auth()->user()->isAdmin() || auth()->user()->isTechnician())
                        <label class="chat-internal-note-label" title="Internal Note">
                            <input type="checkbox" id="is-internal-note" style="cursor: pointer;">
                            <span class="chat-internal-note-text">Internal Note</span>
                            <i class="fas fa-lock chat-internal-note-icon" aria-hidden="true"></i>
                        </label>
                        @endif
                        <button type="submit" class="btn btn-primary chat-btn-send">
                            <i class="fas fa-paper-plane"></i> <span class="chat-send-text">{{ __('Send') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Image Preview Modal (attachment lightbox) -->
<div id="attachment-preview-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 3000; align-items: center; justify-content: center; padding: 20px;">
    <div style="position: relative; max-width: 90vw; max-height: 90vh;">
        <img id="attachment-preview-img" src="" alt="Preview" style="max-width: 90vw; max-height: 85vh; object-fit: contain; border-radius: 8px;">
        <button type="button" id="attachment-preview-close" style="position: absolute; top: -40px; right: 0; width: 36px; height: 36px; border: none; border-radius: 50%; background: var(--bg-secondary); color: var(--text-primary); cursor: pointer; font-size: 18px; display: flex; align-items: center; justify-content: center;" title="{{ __('Tutup') }}">&times;</button>
    </div>
</div>

<!-- Assign Modal -->
<div id="assign-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div style="background-color: var(--bg-secondary); padding: 30px; border-radius: 8px; max-width: 400px; width: 90%;">
        <h3 style="margin-bottom: 20px;">{{ __('Assign Teknisi') }}</h3>
        <form method="POST" action="{{ route('tickets.assign', $ticket->id) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('Pilih Teknisi') }}</label>
                <select name="assigned_to" class="form-control" required>
                    <option value="">{{ __('Pilih Teknisi') }}</option>
                    @foreach(\App\Models\User::whereHas('role', fn($q) => $q->where('name', 'technician'))->get() as $technician)
                    <option value="{{ $technician->id }}">{{ $technician->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">{{ __('Assign') }}</button>
                <button type="button" class="btn btn-secondary" onclick="hideAssignModal()">{{ __('Cancel') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
const ticketId = {{ $ticket->id }};
let chatMessages = [];
let selectedChatFiles = [];
let chatSearchQuery = '';

// Load chat messages
function loadChatMessages() {
    fetch('/tickets/' + ticketId + '/chat')
        .then(function(response) { return response.json(); })
        .then(function(data) {
            chatMessages = Array.isArray(data) ? data : [];
            renderChatMessages();
        })
        .catch(function() { chatMessages = []; renderChatMessages(); });
}

// Render chat messages (dengan filter pencarian, read receipt, reply/quote)
function renderChatMessages() {
    var container = document.getElementById('chat-messages');
    if (!container) return;
    container.innerHTML = '';

    var myId = Number({{ auth()->id() }}) || 0;
    var baseUrl = window.location.origin + '/storage/';
    var q = (chatSearchQuery || '').toLowerCase().trim();
    var list = q ? chatMessages.filter(function(m) {
        var msg = (m.message || '') + ' ' + ((m.reply_to && m.reply_to.message) ? m.reply_to.message : '');
        return msg.toLowerCase().indexOf(q) !== -1;
    }) : chatMessages;

    list.forEach(function(msg) {
        var userName = (msg.user && msg.user.name) ? msg.user.name : 'User';
        var isOwn = Number(msg.user_id) === myId;
        var initial = userName.charAt(0).toUpperCase();
        var avatarUrl = (msg.user && msg.user.avatar_url) ? msg.user.avatar_url : null;
        if (avatarUrl && avatarUrl.indexOf('http') !== 0) avatarUrl = window.location.origin + (avatarUrl.indexOf('/') === 0 ? '' : '/') + avatarUrl;
        var avatarHtml = avatarUrl
            ? '<img src="' + String(avatarUrl).replace(/"/g, '&quot;').replace(/'/g, '&#39;') + '" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">'
            : initial;
        var time = msg.created_at ? new Date(msg.created_at).toLocaleString('id-ID') : '';
        var text = (msg.message || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        var readReceipt = (msg.read_at || msg.is_read) && !isOwn ? ' <span style="font-size: 11px; color: var(--text-muted);" title="' + @json(__('Read')) + '"><i class="fas fa-check-double"></i> ' + @json(__('Read')) + '</span>' : '';

        var replyQuoteHtml = '';
        if (msg.reply_to && (msg.reply_to.message || msg.reply_to.user_name || (msg.reply_to.user && msg.reply_to.user.name))) {
            var rName = (msg.reply_to.user_name || (msg.reply_to.user && msg.reply_to.user.name) || 'User').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            var rMsg = (msg.reply_to.message || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            replyQuoteHtml = '<div class="chat-reply-quote" style="margin-bottom: 8px; padding: 8px 10px; background: var(--bg-tertiary); border-radius: 6px; border-left: 3px solid var(--accent); font-size: 12px;"><strong>' + rName + '</strong>: ' + rMsg + '</div>';
        }

        var attachmentsHtml = '';
        var attachments = msg.attachments || [];
        if (attachments.length > 0) {
            attachmentsHtml = '<div class="chat-message-attachments" style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px;">';
            attachments.forEach(function(att) {
                var url = att.url || (baseUrl + (att.file_path || ''));
                if (url && url.indexOf('http') !== 0) url = window.location.origin + (url.indexOf('/') === 0 ? '' : '/') + url;
                var safeUrl = String(url).replace(/"/g, '&quot;').replace(/'/g, '&#39;');
                var fileName = (att.file_name || 'Lampiran').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                var isImage = (att.file_type || '').indexOf('image') !== -1;
                if (isImage) {
                    attachmentsHtml += '<a href="' + safeUrl + '" target="_blank" rel="noopener" class="chat-attachment-preview-img" style="display: block; border-radius: 8px; overflow: hidden; border: 1px solid var(--border); max-width: 200px; max-height: 200px;"><img src="' + safeUrl + '" alt="' + fileName + '" style="display: block; max-width: 200px; max-height: 200px; object-fit: cover; width: 100%; height: auto;"></a>';
                } else {
                    attachmentsHtml += '<a href="' + safeUrl + '" target="_blank" rel="noopener" class="chat-attachment-link" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; background: var(--bg-tertiary); border-radius: 6px; color: var(--accent); text-decoration: none; font-size: 13px;"><i class="fas fa-file"></i><span>' + fileName + '</span></a>';
                }
            });
            attachmentsHtml += '</div>';
        }

        var replyBtn = '<button type="button" class="chat-reply-btn" data-msg-id="' + msg.id + '" data-user-name="' + String(userName).replace(/"/g, '&quot;') + '" data-msg-text="' + String((msg.message || '')).replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;').substring(0, 80) + '" style="font-size: 11px; color: var(--text-muted); background: none; border: none; cursor: pointer; padding: 0; margin-top: 4px;"><i class="fas fa-reply"></i> ' + @json(__('Reply')) + '</button>';

        var div = document.createElement('div');
        div.className = 'chat-message ' + (isOwn ? 'own' : '');
        div.setAttribute('data-msg-id', msg.id);
        div.innerHTML = '<div class="chat-message-avatar" style="border-radius: 50%; background: var(--accent); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; overflow: hidden; flex-shrink: 0;">' + avatarHtml + '</div>' +
            '<div class="chat-message-content">' +
            '<div class="chat-message-header">' +
            '<span class="chat-message-author">' + userName + '</span>' +
            '<span class="chat-message-time">' + time + readReceipt + '</span>' +
            '</div>' +
            replyQuoteHtml +
            (text ? '<div class="chat-message-text">' + text + '</div>' : '') +
            attachmentsHtml +
            replyBtn +
            '</div>';
        container.appendChild(div);
    });

    container.querySelectorAll('.chat-reply-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.getAttribute('data-msg-id');
            var userName = this.getAttribute('data-user-name') || 'User';
            var text = this.getAttribute('data-msg-text') || '';
            document.getElementById('chat-reply-to-id').value = id;
            document.getElementById('chat-reply-preview-text').textContent = userName + ': ' + text;
            var replyPreviewEl = document.getElementById('chat-reply-preview');
            if (replyPreviewEl) { replyPreviewEl.style.display = 'flex'; }
            document.getElementById('chat-message-input').focus();
        });
    });

    container.scrollTop = container.scrollHeight;
}

// Preview attachment sebelum kirim
var chatAttachmentsInput = document.getElementById('chat-attachments');
var chatPreviewContainer = document.getElementById('chat-attachment-preview');
if (chatAttachmentsInput && chatPreviewContainer) {
    chatAttachmentsInput.addEventListener('change', function() {
        selectedChatFiles = Array.from(this.files || []);
        renderAttachmentPreview();
    });
}
function renderAttachmentPreview() {
    var wrap = document.getElementById('chat-attachment-preview-wrap');
    if (!chatPreviewContainer) return;
    chatPreviewContainer.innerHTML = '';
    if (wrap) wrap.style.display = selectedChatFiles.length ? 'block' : 'none';
    selectedChatFiles.forEach(function(file, index) {
        var wrap = document.createElement('div');
        wrap.className = 'chat-preview-item';
        wrap.style.cssText = 'position: relative; display: inline-flex; align-items: center; gap: 8px; padding: 8px; background: var(--bg-tertiary); border-radius: 8px; border: 1px solid var(--border);';
        var isImage = file.type && file.type.indexOf('image') !== -1;
        if (isImage) {
            var img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = file.name;
            img.style.cssText = 'width: 64px; height: 64px; object-fit: cover; border-radius: 6px;';
            wrap.appendChild(img);
        } else {
            var icon = document.createElement('span');
            icon.innerHTML = '<i class="fas fa-file" style="font-size: 24px; color: var(--text-muted);"></i>';
            wrap.appendChild(icon);
        }
        var name = document.createElement('span');
        name.textContent = file.name.length > 20 ? file.name.slice(0, 17) + '...' : file.name;
        name.style.cssText = 'font-size: 12px; color: var(--text-secondary); max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;';
        wrap.appendChild(name);
        var removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.innerHTML = '<i class="fas fa-times"></i>';
        removeBtn.style.cssText = 'position: absolute; top: 4px; right: 4px; width: 22px; height: 22px; border: none; border-radius: 50%; background: var(--danger); color: #fff; cursor: pointer; font-size: 11px; display: flex; align-items: center; justify-content: center; padding: 0;';
        removeBtn.addEventListener('click', function() {
            selectedChatFiles.splice(index, 1);
            renderAttachmentPreview();
        });
        wrap.appendChild(removeBtn);
        chatPreviewContainer.appendChild(wrap);
    });
}
function clearAttachmentPreview() {
    selectedChatFiles = [];
    if (chatAttachmentsInput) chatAttachmentsInput.value = '';
    if (chatPreviewContainer) chatPreviewContainer.innerHTML = '';
    var wrap = document.getElementById('chat-attachment-preview-wrap');
    if (wrap) wrap.style.display = 'none';
}

// Attachment preview modal (lightbox) untuk gambar
var attachmentPreviewModal = document.getElementById('attachment-preview-modal');
var attachmentPreviewImg = document.getElementById('attachment-preview-img');
var attachmentPreviewClose = document.getElementById('attachment-preview-close');
function openAttachmentPreview(url, type) {
    if (type !== 'image' || !url) return;
    if (attachmentPreviewImg) attachmentPreviewImg.src = url;
    if (attachmentPreviewModal) {
        attachmentPreviewModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}
function closeAttachmentPreview() {
    if (attachmentPreviewImg) attachmentPreviewImg.src = '';
    if (attachmentPreviewModal) attachmentPreviewModal.style.display = 'none';
    document.body.style.overflow = '';
}
if (attachmentPreviewClose) attachmentPreviewClose.addEventListener('click', closeAttachmentPreview);
if (attachmentPreviewModal) attachmentPreviewModal.addEventListener('click', function(e) { if (e.target === attachmentPreviewModal) closeAttachmentPreview(); });
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeAttachmentPreview(); });
document.addEventListener('DOMContentLoaded', function() {
    document.body.addEventListener('click', function(e) {
        var link = e.target.closest('.attachment-preview-link, .attachment-open-preview');
        if (link && link.getAttribute('data-preview-type') === 'image') {
            e.preventDefault();
            openAttachmentPreview(link.getAttribute('data-preview-url') || link.href, 'image');
        }
    });
});

// Send chat message
var chatForm = document.getElementById('chat-form');
if (chatForm) {
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        var input = document.getElementById('chat-message-input');
        var attachmentsEl = document.getElementById('chat-attachments');
        var msg = input ? input.value.trim() : '';
        var hasFiles = selectedChatFiles.length > 0 || (attachmentsEl && attachmentsEl.files && attachmentsEl.files.length > 0);
        if (!msg && !hasFiles) return;

        var formData = new FormData();
        formData.append('_token', document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '');
        formData.append('message', msg);
        formData.append('is_internal_note', document.getElementById('is-internal-note') ? (document.getElementById('is-internal-note').checked ? '1' : '0') : '0');
        var replyToIdEl = document.getElementById('chat-reply-to-id');
        if (replyToIdEl && replyToIdEl.value) formData.append('reply_to_id', replyToIdEl.value);

        var filesToSend = selectedChatFiles.length ? selectedChatFiles : (attachmentsEl && attachmentsEl.files ? Array.from(attachmentsEl.files) : []);
        for (var i = 0; i < filesToSend.length; i++) {
            formData.append('attachments[]', filesToSend[i]);
        }

        var sendBtn = chatForm.querySelector('button[type="submit"]');
        if (sendBtn) sendBtn.disabled = true;

        var csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';
        fetch('/tickets/' + ticketId + '/chat', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(function(response) {
            if (!response.ok) {
                return response.json().then(function(err) {
                    throw new Error(err.message || @json(__('Failed to send.')) + ' Status: ' + response.status);
                }).catch(function() { throw new Error(@json(__('Failed to send.')) + ' Status: ' + response.status); });
            }
            return response.json();
        })
        .then(function(data) {
            if (input) input.value = '';
            clearAttachmentPreview();
            var replyPreview = document.getElementById('chat-reply-preview');
            var replyToIdEl = document.getElementById('chat-reply-to-id');
            if (replyToIdEl) replyToIdEl.value = '';
            if (replyPreview) replyPreview.style.display = 'none';
            loadChatMessages();
        })
        .catch(function(err) {
            alert(err.message || @json(__('Failed to send message. Check connection or try again.')));
        })
        .finally(function() {
            if (sendBtn) sendBtn.disabled = false;
        });
    });
}

// Batal reply
document.getElementById('chat-reply-cancel')?.addEventListener('click', function() {
    document.getElementById('chat-reply-to-id').value = '';
    document.getElementById('chat-reply-preview').style.display = 'none';
});

// Pencarian dalam chat
document.getElementById('chat-search')?.addEventListener('input', function() {
    chatSearchQuery = this.value;
    renderChatMessages();
});

// Typing indicator: kirim typing saat user mengetik (debounce), tampilkan "X sedang mengetik..."
var typingTimeout;
var typingIndicatorTimeout;
document.getElementById('chat-message-input')?.addEventListener('input', function() {
    clearTimeout(typingTimeout);
    var self = this;
    typingTimeout = setTimeout(function() {
        var token = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';
        fetch('/tickets/' + ticketId + '/typing', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({})
        }).catch(function() {});
    }, 300);
});
function showTypingIndicator(userName) {
    var el = document.getElementById('chat-typing-indicator');
    if (!el) return;
                el.textContent = userName + ' ' + @json(__('is typing...'));
    el.style.display = 'block';
    clearTimeout(typingIndicatorTimeout);
    typingIndicatorTimeout = setTimeout(function() { el.style.display = 'none'; }, 4000);
}

// Laravel Echo: subscribe setelah Echo siap (app.js Vite bisa load setelah script ini)
function subscribeTicketChannel() {
    if (typeof window.Echo !== 'undefined') {
        try {
            var channel = window.Echo.private('ticket.' + ticketId);
            channel.listen('.message.sent', function(e) { loadChatMessages(); });
            channel.listen('.ticket.status.changed', function(e) { location.reload(); });
            channel.listen('.ticket.assigned', function(e) { location.reload(); });
            channel.listen('.user.typing', function(e) {
                var name = (e && e.user_name) ? e.user_name : 'Someone';
                if (e && e.user_id != null && Number(e.user_id) === Number({{ auth()->id() }})) return;
                showTypingIndicator(name);
            });
        } catch (e) { console.warn('Echo not configured:', e); }
        return;
    }
    if (typeof subscribeTicketChannel._retries === 'undefined') subscribeTicketChannel._retries = 0;
    subscribeTicketChannel._retries++;
    if (subscribeTicketChannel._retries < 100) setTimeout(subscribeTicketChannel, 50);
}
subscribeTicketChannel();

function showAssignModal() {
    document.getElementById('assign-modal').style.display = 'flex';
}

function hideAssignModal() {
    document.getElementById('assign-modal').style.display = 'none';
}

// Load initial chat messages
loadChatMessages();

// Feedback stars: update visual on change/hover
(function() {
    var starsWrap = document.getElementById('feedback-stars');
    if (!starsWrap) return;
    var labels = starsWrap.querySelectorAll('.feedback-star-label');
    var labelText = document.getElementById('rating-label');
    var labelsArr = Array.prototype.slice.call(labels);
    function updateStars(selectedValue) {
        labelsArr.forEach(function(lab, idx) {
            var val = parseInt(lab.getAttribute('data-value'), 10);
            var icon = lab.querySelector('.feedback-star-icon');
            if (icon) {
                icon.className = 'fas ' + (val <= selectedValue ? 'fa-star' : 'fa-star-o') + ' feedback-star-icon';
                lab.style.color = val <= selectedValue ? 'var(--accent)' : 'var(--text-muted)';
            }
        });
        if (labelText) labelText.textContent = selectedValue ? selectedValue + '/5' : '';
    }
    labelsArr.forEach(function(lab) {
        lab.addEventListener('click', function() {
            var val = parseInt(this.getAttribute('data-value'), 10);
            var radio = this.querySelector('input[type="radio"]');
            if (radio) { radio.checked = true; updateStars(val); }
        });
        lab.addEventListener('mouseenter', function() {
            var val = parseInt(this.getAttribute('data-value'), 10);
            updateStars(val);
        });
    });
    starsWrap.addEventListener('mouseleave', function() {
        var checked = starsWrap.querySelector('input[name="rating"]:checked');
        updateStars(checked ? parseInt(checked.value, 10) : 0);
    });
    var checked = starsWrap.querySelector('input[name="rating"]:checked');
    updateStars(checked ? parseInt(checked.value, 10) : 0);
})();
</script>
@endsection
