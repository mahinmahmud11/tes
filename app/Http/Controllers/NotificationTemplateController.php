<?php

namespace App\Http\Controllers;

use App\Models\NotificationTemplate;
use Illuminate\Http\Request;

class NotificationTemplateController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', NotificationTemplate::class);

        $query = NotificationTemplate::query();

        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
        }

        $templates = $query->orderBy('channel')->orderBy('slug')->paginate(20);

        return view('notification-templates.index', compact('templates'));
    }

    public function edit(NotificationTemplate $notification_template)
    {
        $this->authorize('update', $notification_template);

        $template = $notification_template;

        return view('notification-templates.edit', compact('template'));
    }

    public function update(Request $request, NotificationTemplate $notification_template)
    {
        $this->authorize('update', $notification_template);

        $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string',
            'variables_help' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $notification_template->update([
            'name' => $request->name,
            'subject' => $request->subject,
            'body' => $request->body,
            'variables_help' => $request->variables_help,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('notification-templates.index')
            ->with('success', __('Template berhasil diperbarui.'));
    }
}
