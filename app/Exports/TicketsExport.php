<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TicketsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public const AVAILABLE_COLUMNS = [
        'ticket_number' => 'No. Tiket',
        'date' => 'Tanggal',
        'user' => 'User',
        'category' => 'Kategori',
        'sub_category' => 'Sub Kategori',
        'priority' => 'Prioritas',
        'status' => 'Status',
        'technician' => 'Teknisi',
        'subject' => 'Subject',
        'description' => 'Deskripsi',
        'responded_at' => 'Tanggal Respon',
        'resolved_at' => 'Tanggal Selesai',
        'overdue' => 'Overdue',
        'rating' => 'Rating',
        'feedback_comment' => 'Komentar Feedback',
    ];

    protected $tickets;
    protected $filters;
    /** @var array|null Kolom yang dipilih (keys). Null = semua. */
    protected $columns;

    public function __construct($tickets, $filters = [], ?array $columns = null)
    {
        $this->tickets = $tickets;
        $this->filters = $filters;
        $this->columns = $columns && count($columns) > 0
            ? array_intersect($columns, array_keys(self::AVAILABLE_COLUMNS))
            : null;
    }

    public function collection()
    {
        return $this->tickets;
    }

    public function headings(): array
    {
        $keys = $this->columns ?? array_keys(self::AVAILABLE_COLUMNS);
        return array_map(fn ($k) => self::AVAILABLE_COLUMNS[$k], $keys);
    }

    public function map($ticket): array
    {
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
            'description' => $ticket->description,
            'responded_at' => $ticket->responded_at?->format('d/m/Y H:i') ?? '-',
            'resolved_at' => $ticket->resolved_at?->format('d/m/Y H:i') ?? '-',
            'overdue' => $ticket->is_overdue ? 'Ya' : 'Tidak',
            'rating' => $ticket->rating !== null ? (string) $ticket->rating : '-',
            'feedback_comment' => $ticket->feedback_comment ?? '-',
        ];
        $keys = $this->columns ?? array_keys(self::AVAILABLE_COLUMNS);
        return array_values(array_intersect_key($row, array_flip($keys)));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
