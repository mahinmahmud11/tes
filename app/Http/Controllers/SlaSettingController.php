<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SlaSetting;
use Illuminate\Http\Request;

class SlaSettingController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', SlaSetting::class);

        $query = SlaSetting::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $slaSettings = $query->orderByRaw('category_id IS NULL ASC')->orderBy('category_id')->orderByRaw('priority IS NULL ASC')->orderBy('priority')->paginate(20);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('sla-settings.index', compact('slaSettings', 'categories'));
    }

    public function create()
    {
        $this->authorize('create', SlaSetting::class);

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('sla-settings.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', SlaSetting::class);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'response_time_hours' => 'required|integer|min:1|max:8760',
            'resolution_time_hours' => 'required|integer|min:1|max:8760',
            'is_active' => 'boolean',
        ]);

        SlaSetting::create([
            'name' => $request->name,
            'category_id' => $request->category_id ?: null,
            'priority' => $request->priority ?: null,
            'response_time_hours' => $request->response_time_hours,
            'resolution_time_hours' => $request->resolution_time_hours,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('sla-settings.index')
            ->with('success', __('SLA berhasil ditambahkan.'));
    }

    public function edit(SlaSetting $slaSetting)
    {
        $this->authorize('update', $slaSetting);

        $slaSetting->load('category');
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('sla-settings.edit', compact('slaSetting', 'categories'));
    }

    public function update(Request $request, SlaSetting $slaSetting)
    {
        $this->authorize('update', $slaSetting);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'response_time_hours' => 'required|integer|min:1|max:8760',
            'resolution_time_hours' => 'required|integer|min:1|max:8760',
            'is_active' => 'boolean',
        ]);

        $slaSetting->update([
            'name' => $request->name,
            'category_id' => $request->category_id ?: null,
            'priority' => $request->priority ?: null,
            'response_time_hours' => $request->response_time_hours,
            'resolution_time_hours' => $request->resolution_time_hours,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('sla-settings.index')
            ->with('success', __('SLA berhasil diperbarui.'));
    }

    public function destroy(SlaSetting $slaSetting)
    {
        $this->authorize('delete', $slaSetting);

        if ($slaSetting->tickets()->exists()) {
            return redirect()->route('sla-settings.index')
                ->with('error', __('SLA tidak dapat dihapus karena masih digunakan oleh tiket.'));
        }

        $slaSetting->delete();

        return redirect()->route('sla-settings.index')
            ->with('success', __('SLA berhasil dihapus.'));
    }
}
