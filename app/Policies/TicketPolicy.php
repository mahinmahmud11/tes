<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Semua user yang login bisa lihat tiket
    }

    public function view(User $user, Ticket $ticket): bool
    {
        // Admin, Supervisor, dan Teknisi bisa lihat semua tiket
        if ($user->isAdmin() || $user->isSupervisor() || $user->isTechnician()) {
            return true;
        }
        
        // User hanya bisa lihat tiket miliknya (pakai (int) agar cocok jika user_id dari DB string)
        return (int) $ticket->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isUser();
    }

    public function update(User $user, Ticket $ticket): bool
    {
        // Admin dan Supervisor bisa update semua tiket
        if ($user->isAdmin() || $user->isSupervisor()) {
            return true;
        }
        
        // Teknisi bisa update tiket yang di-assign ke mereka
        if ($user->isTechnician() && (int) $ticket->assigned_to === (int) $user->id) {
            return true;
        }
        
        // User bisa update tiket miliknya jika masih open
        if ((int) $ticket->user_id === (int) $user->id && $ticket->status === 'open') {
            return true;
        }
        
        return false;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin();
    }

    public function assign(User $user, Ticket $ticket): bool
    {
        return $user->isAdmin() || $user->isSupervisor() || $user->isTechnician();
    }

    public function reopen(User $user, Ticket $ticket): bool
    {
        // User bisa reopen tiket miliknya jika sudah solved/closed
        if ((int) $ticket->user_id === (int) $user->id && $ticket->canReopen()) {
            return true;
        }
        
        // Admin dan Supervisor bisa reopen semua tiket
        return $user->isAdmin() || $user->isSupervisor();
    }

    public function close(User $user, Ticket $ticket): bool
    {
        // Admin, Supervisor, dan Teknisi yang di-assign bisa close
        if ($user->isAdmin() || $user->isSupervisor()) {
            return true;
        }
        
        if ($user->isTechnician() && (int) $ticket->assigned_to === (int) $user->id) {
            return true;
        }
        
        return false;
    }

    /** Siapa yang boleh buat sub-tiket dari parent ini (siapa yang bisa view parent) */
    public function createSubTicket(User $user, Ticket $parent): bool
    {
        return $user->can('view', $parent);
    }

    /** Siapa yang boleh menambah/hapus tiket terkait (Admin/Teknisi atau pemilik tiket) */
    public function addRelated(User $user, Ticket $ticket): bool
    {
        return $user->can('update', $ticket);
    }

    public function removeRelated(User $user, Ticket $ticket): bool
    {
        return $user->can('update', $ticket);
    }

    /** Pemilik tiket boleh memberi rating/feedback sekali setelah solved/closed */
    public function giveFeedback(User $user, Ticket $ticket): bool
    {
        return (int) $ticket->user_id === (int) $user->id
            && in_array($ticket->status, ['solved', 'closed'], true)
            && $ticket->feedback_at === null;
    }
}
