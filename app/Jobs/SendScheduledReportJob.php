<?php

namespace App\Jobs;

use App\Exports\TicketsExport;
use App\Mail\ScheduledReportMail;
use App\Models\Ticket;
use App\Models\User;
use App\Services\SiteSettings;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class SendScheduledReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $type, // 'daily' | 'weekly'
        public string $dateFrom,
        public string $dateTo
    ) {}

    public function handle(): void
    {
        $config = config('helpdesk.scheduled_report', []);
        if (empty($config['enabled'])) {
            return;
        }

        $query = Ticket::with(['user', 'assignedTechnician', 'category', 'subCategory'])
            ->whereDate('created_at', '>=', $this->dateFrom)
            ->whereDate('created_at', '<=', $this->dateTo)
            ->orderBy('created_at', 'desc');

        $tickets = $query->get();
        $filters = ['date_from' => $this->dateFrom, 'date_to' => $this->dateTo];
        $format = $config['format'] ?? 'excel';
        $periodLabel = $this->type === 'weekly' ? 'Laporan Mingguan' : 'Laporan Harian';

        $dir = 'reports/scheduled';
        Storage::makeDirectory($dir);
        $baseName = 'laporan-' . $this->type . '-' . $this->dateFrom . '-' . $this->dateTo;
        $fullPath = null;

        try {
            if ($format === 'pdf') {
                $fileName = $baseName . '.pdf';
                $path = Storage::path($dir . '/' . $fileName);
                
                $siteSettings = app(SiteSettings::class);
                $logoPath = $siteSettings->getLogoPath();
                $logoBase64 = null;
                if ($logoPath && file_exists($logoPath)) {
                    $imageData = file_get_contents($logoPath);
                    $imageInfo = getimagesize($logoPath);
                    $mimeType = $imageInfo['mime'] ?? 'image/png';
                    $logoBase64 = 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
                }
                $companyAddress = $siteSettings->getCompanyAddress();
                $appName = config('app.name');
                
                // Get column labels for PDF
                $columnKeys = array_keys(\App\Exports\TicketsExport::AVAILABLE_COLUMNS);
                $columnLabels = array_map(fn ($k) => \App\Exports\TicketsExport::AVAILABLE_COLUMNS[$k], $columnKeys);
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
                    $rows[] = array_values($row);
                }
                
                Pdf::loadView('reports.pdf', [
                    'tickets' => $tickets,
                    'filters' => $filters,
                    'columnLabels' => $columnLabels,
                    'rows' => $rows,
                    'logoBase64' => $logoBase64,
                    'companyAddress' => $companyAddress,
                    'appName' => $appName,
                ])->setPaper('a4', 'landscape')->save($path);
                $fullPath = $path;
            } else {
                $fileName = $baseName . '.xlsx';
                $relativePath = $dir . '/' . $fileName;
                Excel::store(new TicketsExport($tickets, $filters), $relativePath, 'local');
                $fullPath = Storage::path($relativePath);
            }

            $recipients = $this->getRecipients($config);
            if (empty($recipients)) {
                return;
            }

            foreach ($recipients as $email) {
                Mail::to($email)->send(new ScheduledReportMail(
                    $periodLabel,
                    $fullPath,
                    $fileName,
                    $this->dateFrom,
                    $this->dateTo,
                    $tickets->count(),
                    $format
                ));
            }
        } finally {
            if ($fullPath && file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    protected function getRecipients(array $config): array
    {
        $recipients = $config['recipients'] ?? 'admins';
        if ($recipients === 'admins') {
            return User::whereHas('role', fn ($q) => $q->where('name', 'admin'))
                ->where('is_active', true)
                ->pluck('email')
                ->filter()
                ->values()
                ->all();
        }
        if (is_string($recipients)) {
            return array_map('trim', array_filter(explode(',', $recipients)));
        }
        return is_array($recipients) ? $recipients : [];
    }
}
