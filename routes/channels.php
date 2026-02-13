<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Ticket;
use App\Models\User;

// Channel untuk notifikasi realtime per user (Echo.private('App.Models.User.{id}'))
Broadcast::channel('App.Models.User.{id}', function (User $user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('dashboard.admin', function (User $user) {
    return $user->isAdmin();
});

Broadcast::channel('ticket.{ticketId}', function (User $user, $ticketId) {
    $ticket = Ticket::findOrFail($ticketId);
    
    // Admin, Supervisor, dan Teknisi bisa akses semua tiket
    if ($user->isAdmin() || $user->isSupervisor() || $user->isTechnician()) {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'role' => $user->role->name,
        ];
    }
    
    // User hanya bisa akses tiket miliknya (pakai (int) agar cocok jika user_id dari DB string)
    if ((int) $ticket->user_id === (int) $user->id) {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'role' => $user->role->name,
        ];
    }
    
    return false;
});
