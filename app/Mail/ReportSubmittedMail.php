<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReportSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $report;

    /**
     * Create a new message instance.
     */
    public function __construct($report)
    {
        $this->report = $report;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $email = $this->subject('📢 Laporan Anda Telah Diterima - SEWAQU')
            ->view('emails.report_submitted')
            ->with(['report' => $this->report]);

        // Jika ada gambar, attach ke email
        if ($this->report->image && file_exists(storage_path('app/public/' . $this->report->image))) {
            $email->attach(storage_path('app/public/' . $this->report->image), [
                'as' => 'bukti_laporan.jpg',
                'mime' => 'image/jpeg',
            ]);
        }

        return $email;
    }
}
