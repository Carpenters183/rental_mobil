<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Transaction;
use Illuminate\Support\Facades\Storage;

class TransactionCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function build()
    {
        $email = $this->subject('Transaksi Baru Telah Dibuat')
                      ->view('emails.transaction_created');

        // Attach KTP jika tersedia
        if ($this->transaction->ktp_path && Storage::disk('public')->exists($this->transaction->ktp_path)) {
            $email->attach(Storage::disk('public')->path($this->transaction->ktp_path), [
                'as' => 'KTP_'.$this->transaction->nama.'.jpg',
                'mime' => 'image/jpeg'
            ]);
        }

        return $email;
    }
}
