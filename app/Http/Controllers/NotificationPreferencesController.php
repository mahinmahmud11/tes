<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationPreferencesController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('notification-preferences.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'notify_in_app' => 'boolean',
            'notify_email' => 'boolean',
            'notify_whatsapp' => 'boolean',
        ]);

        auth()->user()->update([
            'notify_in_app' => $request->boolean('notify_in_app'),
            'notify_email' => $request->boolean('notify_email'),
            'notify_whatsapp' => $request->boolean('notify_whatsapp'),
        ]);

        return redirect()->route('notification-preferences.edit')
            ->with('success', __('Preferensi notifikasi berhasil disimpan.'));
    }
}
