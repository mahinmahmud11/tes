@component('mail::message')
# Laporan Tiket Terjadwal

**{{ $periodLabel }}**

Periode: **{{ $dateFrom }}** s/d **{{ $dateTo }}**

Jumlah tiket dalam periode: **{{ $ticketCount }}**

Laporan dalam format {{ $format === 'excel' ? 'Excel' : 'PDF' }} terlampir.

Terima kasih,<br>
{{ config('app.name', 'Helpzen Helpdesk') }}
@endcomponent
