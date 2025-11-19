<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Report;

class ReportRepliedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $report;
    public $replyMessage;

    public function __construct(Report $report, $replyMessage)
    {
        $this->report = $report;
        $this->replyMessage = $replyMessage;
    }

    public function build()
    {
        return $this->subject('Balasan Laporan: ' . $this->report->subject)
                    ->view('emails.report_replied');
    }
}
