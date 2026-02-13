<?php

namespace App\Http\Controllers;

use App\Exports\TicketsExport;
use App\Models\Category;
use App\Models\ReportFilterTemplate;
use App\Models\Ticket;
use App\Models\User;
use App\Services\SiteSettings;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct(
        protected SiteSettings $siteSettings
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Ticket::class);

        $technicians = User::whereHas('role', fn ($q) => $q->where('name', 'technician'))->orderBy('name')->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $templates = ReportFilterTemplate::where('user_id', auth()->id())->orderBy('name')->get();
        $availableColumns = TicketsExport::AVAILABLE_COLUMNS;

        $template = null;
        if ($request->filled('template_id')) {
            $t = ReportFilterTemplate::find($request->template_id);
            if ($t && $request->user()->can('view', $t)) {
                $template = $t;
            }
        }

        return view('reports.index', compact('technicians', 'categories', 'templates', 'availableColumns', 'template'));
    }

    public function export(Request $request)
    {
        $this->authorize('viewAny', Ticket::class);

        $validKeys = array_keys(TicketsExport::AVAILABLE_COLUMNS);
        $request->validate([
            'format' => 'required|in:excel,pdf',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'status' => 'nullable|in:open,in_progress,solved,closed',
            'technician_id' => 'nullable|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'columns' => 'nullable|array',
            'columns.*' => 'in:' . implode(',', $validKeys),
        ]);

        $query = Ticket::with(['user', 'assignedTechnician', 'category', 'subCategory']);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('technician_id')) {
            $query->where('assigned_to', $request->technician_id);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tickets = $query->orderBy('created_at', 'desc')->get();
        $filters = $request->only(['date_from', 'date_to', 'status', 'technician_id', 'category_id', 'priority']);
        
        // Format filters untuk display di PDF
        $formattedFilters = [];
        if (isset($filters['date_from'])) {
            $formattedFilters['date_from'] = \Carbon\Carbon::parse($filters['date_from'])->format('d/m/Y');
        }
        if (isset($filters['date_to'])) {
            $formattedFilters['date_to'] = \Carbon\Carbon::parse($filters['date_to'])->format('d/m/Y');
        }
        if (isset($filters['status'])) {
            $formattedFilters['status'] = ucfirst(str_replace('_', ' ', $filters['status']));
        }
        if (isset($filters['priority'])) {
            $formattedFilters['priority'] = ucfirst($filters['priority']);
        }
        if (isset($filters['category_id'])) {
            $category = Category::find($filters['category_id']);
            $formattedFilters['category'] = $category ? $category->name : '-';
        }
        if (isset($filters['technician_id'])) {
            $technician = User::find($filters['technician_id']);
            $formattedFilters['technician'] = $technician ? $technician->name : '-';
        }
        
        $columns = $request->filled('columns') ? $request->columns : null;

        if ($request->format === 'excel') {
            return Excel::download(
                new TicketsExport($tickets, $filters, $columns),
                'laporan-tiket-' . now()->format('Y-m-d') . '.xlsx'
            );
        }

        $columnKeys = $columns && count($columns) > 0
            ? array_intersect($columns, $validKeys)
            : $validKeys;
        $columnLabels = array_map(fn ($k) => TicketsExport::AVAILABLE_COLUMNS[$k], array_values($columnKeys));
        $rows = [];
        foreach ($tickets as $ticket) {
            $row = [
                'ticket_number' => $ticket->ticket_number,
                'date' => $ticket->created_at->format('d/m/Y H:i'),
                'user' => $ticket->user->name,
                'category' => $ticket->category->name,
                'sub_category' => $ticket->subCategory?->name ?? '-',
                'priority' => ucfirst($ticket->priority),
                'status' => ucfirst(str_replace('_', ' ', $ticket->status)),
                'technician' => $ticket->assignedTechnician?->name ?? '-',
                'subject' => $ticket->subject,
                'description' => \Illuminate\Support\Str::limit($ticket->description, 80),
                'responded_at' => $ticket->responded_at?->format('d/m/Y H:i') ?? '-',
                'resolved_at' => $ticket->resolved_at?->format('d/m/Y H:i') ?? '-',
                'overdue' => $ticket->is_overdue ? 'Ya' : 'Tidak',
                'rating' => $ticket->rating !== null ? (string) $ticket->rating : '-',
                'feedback_comment' => \Illuminate\Support\Str::limit($ticket->feedback_comment ?? '-', 50),
            ];
            $rows[] = array_values(array_intersect_key($row, array_flip($columnKeys)));
        }

        $logoPath = $this->siteSettings->getLogoPath();
        $logoBase64 = null;
        if ($logoPath && file_exists($logoPath)) {
            $imageData = file_get_contents($logoPath);
            $imageInfo = getimagesize($logoPath);
            $mimeType = $imageInfo['mime'] ?? 'image/png';
            $logoBase64 = 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
        }
        $companyAddress = $this->siteSettings->getCompanyAddress();
        $appName = config('app.name');

        $pdf = Pdf::loadView('reports.pdf', [
            'tickets' => $tickets,
            'filters' => $formattedFilters,
            'columnLabels' => $columnLabels,
            'rows' => $rows,
            'logoBase64' => $logoBase64,
            'companyAddress' => $companyAddress,
            'appName' => $appName,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-tiket-' . now()->format('Y-m-d') . '.pdf');
    }

    public function storeTemplate(Request $request)
    {
        $this->authorize('viewAny', Ticket::class);

        $validKeys = array_keys(TicketsExport::AVAILABLE_COLUMNS);
        $request->validate([
            'name' => 'required|string|max:100',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'status' => 'nullable|in:open,in_progress,solved,closed',
            'technician_id' => 'nullable|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'columns' => 'nullable|array',
            'columns.*' => 'in:' . implode(',', $validKeys),
        ]);

        $filters = $request->only(['date_from', 'date_to', 'status', 'technician_id', 'category_id', 'priority']);
        $columns = $request->filled('columns') ? $request->columns : null;

        ReportFilterTemplate::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'filters' => $filters,
            'columns' => $columns ? array_values(array_intersect($columns, $validKeys)) : null,
        ]);

        return redirect()->route('reports.index')->with('success', 'Template filter berhasil disimpan.');
    }

    public function destroyTemplate(ReportFilterTemplate $template)
    {
        $this->authorize('delete', $template);
        $template->delete();
        return redirect()->route('reports.index')->with('success', 'Template dihapus.');
    }
}
