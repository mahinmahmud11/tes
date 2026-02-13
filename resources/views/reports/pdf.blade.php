<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Tiket - {{ now()->format('d/m/Y') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; font-size: 10px; margin: 0; padding: 15px; color: #333; }
        
        /* Header dengan Logo dan Alamat */
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: flex-start; 
            margin-bottom: 25px; 
            padding-bottom: 15px; 
            border-bottom: 3px solid #2c3e50; 
        }
        .header-left { 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            flex: 0 0 auto;
        }
        .header-logo { 
            max-width: 80px; 
            max-height: 80px; 
            width: auto;
            height: auto;
            object-fit: contain; 
            display: block;
        }
        .header-company { 
            display: flex; 
            flex-direction: column; 
            gap: 4px; 
        }
        .header-company-name { 
            font-size: 20px; 
            font-weight: bold; 
            color: #2c3e50; 
            margin: 0; 
        }
        .header-company-subtitle { 
            font-size: 12px; 
            color: #666; 
            font-weight: normal; 
        }
        .header-right { 
            text-align: right; 
            flex: 1; 
            padding-left: 20px;
        }
        .header-address { 
            font-size: 10px; 
            color: #555; 
            line-height: 1.6; 
        }
        
        /* Report Info */
        .report-info { 
            margin-bottom: 20px; 
            padding: 12px 15px; 
            background-color: #f8f9fa; 
            border-left: 4px solid #2c3e50; 
            border-radius: 4px; 
        }
        .report-info-title { 
            font-size: 14px; 
            font-weight: bold; 
            color: #2c3e50; 
            margin-bottom: 8px; 
        }
        .report-info-filters { 
            font-size: 10px; 
            color: #666; 
            line-height: 1.8; 
        }
        .report-info-filters span { 
            display: inline-block; 
            margin-right: 15px; 
        }
        
        /* Table */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
            font-size: 9px; 
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px 6px; 
            text-align: left; 
        }
        th { 
            background-color: #2c3e50; 
            color: #fff; 
            font-weight: bold; 
            font-size: 9px; 
            text-transform: uppercase; 
        }
        tr:nth-child(even) { 
            background-color: #f9f9f9; 
        }
        tr:hover { 
            background-color: #f5f5f5; 
        }
        
        /* Footer */
        .footer { 
            margin-top: 25px; 
            padding-top: 12px; 
            border-top: 2px solid #ddd; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            font-size: 9px; 
            color: #666; 
        }
        .footer-left { 
            text-align: left; 
        }
        .footer-right { 
            text-align: right; 
        }
        
        /* Page Break */
        .page-break { 
            page-break-after: always; 
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            @if(isset($logoBase64) && $logoBase64)
            <img src="{{ $logoBase64 }}" alt="Logo" class="header-logo">
            @endif
            <div class="header-company">
                <h1 class="header-company-name">{{ $appName ?? config('app.name') }}</h1>
                <p class="header-company-subtitle">{{ __('Export Laporan Tiket') }}</p>
            </div>
        </div>
        <div class="header-right">
            <div class="header-address">{!! nl2br(e($companyAddress ?? config('app.name'))) !!}</div>
        </div>
    </div>

    <div class="report-info">
        <div class="report-info-title">{{ __('Export Laporan Tiket') }}</div>
        <div class="report-info-filters">
            @if(isset($filters) && count($filters) > 0)
                @if(isset($filters['date_from']) || isset($filters['date_to']))
                <span><strong>{{ __('From date') }}:</strong> {{ $filters['date_from'] ?? __('All') }} 
                @if(isset($filters['date_to'])) - {{ $filters['date_to'] }} @endif</span>
                @endif
                @if(!empty($filters['status']))
                <span><strong>{{ __('Status') }}:</strong> {{ $filters['status'] }}</span>
                @endif
                @if(!empty($filters['priority']))
                <span><strong>{{ __('Priority') }}:</strong> {{ $filters['priority'] }}</span>
                @endif
                @if(!empty($filters['category']))
                <span><strong>{{ __('Category') }}:</strong> {{ $filters['category'] }}</span>
                @endif
                @if(!empty($filters['technician']))
                <span><strong>{{ __('Technician') }}:</strong> {{ $filters['technician'] }}</span>
                @endif
            @else
                <span>{{ __('All tickets') }}</span>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                @foreach($columnLabels ?? ['No. Tiket','Tanggal','User','Kategori','Prioritas','Status','Teknisi','Subject'] as $label)
                <th>{{ $label }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @isset($rows)
                @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                    <td>{{ $cell }}</td>
                    @endforeach
                </tr>
                @empty
                <tr><td colspan="{{ count($columnLabels ?? []) }}" style="text-align: center;">{{ __('Tidak ada data') }}</td></tr>
                @endforelse
            @else
                @forelse($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->ticket_number }}</td>
                    <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $ticket->user->name }}</td>
                    <td>{{ $ticket->category->name }}</td>
                    <td>{{ ucfirst($ticket->priority) }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</td>
                    <td>{{ $ticket->assignedTechnician?->name ?? '-' }}</td>
                    <td>{{ $ticket->subject }}</td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align: center;">{{ __('Tidak ada data') }}</td></tr>
                @endforelse
            @endisset
        </tbody>
    </table>

    <div class="footer">
        <div class="footer-left">
            <p><strong>{{ $appName ?? config('app.name') }}</strong></p>
            <p>{{ __('Report') }} - {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
        <div class="footer-right">
            <p>{{ __('Total') }}: {{ isset($rows) ? count($rows) : (isset($tickets) ? $tickets->count() : 0) }} {{ __('tickets') }}</p>
            <p>{{ __('Page') }} <span class="page-number"></span></p>
        </div>
    </div>
</body>
</html>
