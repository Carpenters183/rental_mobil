<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Transaction;

class TransactionReturnReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function build()
    {
        $email = $this->subject('Pengembalian Diterima')
                      ->view('emails.transaction_return_received_html');

        // attach foto kondisi laptop jika ada
        if ($this->transaction->foto_pengembalian && \Storage::disk('public')->exists($this->transaction->foto_pengembalian)) {
            $email->attach(storage_path('app/public/' . $this->transaction->foto_pengembalian));
        }

        return $email;
    }
}

