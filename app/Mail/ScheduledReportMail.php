<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScheduledReportMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $periodLabel,
        public string $filePath,
        public string $fileName,
        public string $dateFrom,
        public string $dateTo,
        public int $ticketCount,
        public string $format = 'excel' // excel | pdf
    ) {}

    public function envelope(): Envelope
    {
        $appName = config('app.name', 'Helpzen Helpdesk');
        return new Envelope(
            subject: "[{$appName}] Laporan terjadwal: {$this->periodLabel} ({$this->dateFrom} s/d {$this->dateTo})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.scheduled-report',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->filePath)->as($this->fileName),
        ];
    }
}
