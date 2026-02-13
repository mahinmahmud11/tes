<?php

namespace App\Http\Controllers;

use App\Models\QuickReplyTemplate;
use Illuminate\Http\Request;

class QuickReplyTemplateController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', QuickReplyTemplate::class);

        $templates = QuickReplyTemplate::orderBy('name')
            ->when($request->boolean('active_only'), fn ($q) => $q->active())
            ->paginate(20);

        return view('quick-reply-templates.index', compact('templates'));
    }

    public function create()
    {
        $this->authorize('create', QuickReplyTemplate::class);

        return view('quick-reply-templates.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', QuickReplyTemplate::class);

        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string|max:10000',
            'is_active' => 'boolean',
        ]);

        QuickReplyTemplate::create([
            'name' => $request->name,
            'content' => $request->content,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('quick-reply-templates.index')
            ->with('success', __('Template balas cepat berhasil ditambahkan.'));
    }

    public function edit(QuickReplyTemplate $quickReplyTemplate)
    {
        $this->authorize('update', $quickReplyTemplate);

        $template = $quickReplyTemplate;

        return view('quick-reply-templates.edit', compact('template'));
    }

    public function update(Request $request, QuickReplyTemplate $quickReplyTemplate)
    {
        $this->authorize('update', $quickReplyTemplate);

        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string|max:10000',
            'is_active' => 'boolean',
        ]);

        $quickReplyTemplate->update([
            'name' => $request->name,
            'content' => $request->content,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('quick-reply-templates.index')
            ->with('success', __('Template balas cepat berhasil diperbarui.'));
    }

    public function destroy(QuickReplyTemplate $quickReplyTemplate)
    {
        $this->authorize('delete', $quickReplyTemplate);

        $quickReplyTemplate->delete();

        return redirect()->route('quick-reply-templates.index')
            ->with('success', __('Template balas cepat berhasil dihapus.'));
    }
}
