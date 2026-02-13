<?php

namespace App\Policies;

use App\Models\ChatMessage;
use App\Models\Ticket;
use App\Models\User;

class ChatMessagePolicy
{
    public function view(User $user, ChatMessage $chatMessage): bool
    {
        $ticket = $chatMessage->ticket;
        
        // Admin dan Teknisi bisa lihat semua chat
        if ($user->isAdmin() || $user->isTechnician()) {
            return true;
        }
        
        // User hanya bisa lihat chat di tiket miliknya, kecuali internal note
        if ($ticket->user_id === $user->id && !$chatMessage->is_internal_note) {
            return true;
        }
        
        return false;
    }

    public function create(User $user, Ticket $ticket): bool
    {
        // Admin dan Teknisi bisa chat di semua tiket
        if ($user->isAdmin() || $user->isTechnician()) {
            return true;
        }
        
        // User hanya bisa chat di tiket miliknya
        return $ticket->user_id === $user->id;
    }

    public function createInternalNote(User $user, Ticket $ticket): bool
    {
        // Hanya Admin dan Teknisi yang bisa buat internal note
        return $user->isAdmin() || $user->isTechnician();
    }
}
