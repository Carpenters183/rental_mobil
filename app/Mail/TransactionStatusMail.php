<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Transaction;

class TransactionStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;
    public $subjectText;
    public $rejectionReason;

    public function __construct(Transaction $transaction, $subjectText, $rejectionReason = null)
    {
        $this->transaction = $transaction;
        $this->subjectText = $subjectText;
        $this->rejectionReason = $rejectionReason;
    }

    public function build()
    {
        return $this->subject($this->subjectText)
                    ->view('emails.transaction_status')
                    ->with([
                        'rejectionReason' => $this->rejectionReason,
                    ]);
    }
}