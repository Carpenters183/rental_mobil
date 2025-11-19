<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use Illuminate\Support\Facades\Mail;

class QuestionController extends Controller
{
    // 🗂️ Tampilkan semua pertanyaan
    public function index()
    {
        $questions = Question::latest()->get();
        return view('admin.questions.index', compact('questions'));
    }

    // 💾 Simpan pertanyaan baru dari form (landing page)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string|max:200',
            'message' => 'required|string',
        ]);

        // Default status = Belum Dibalas
        Question::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'Belum Dibalas',
        ]);

        return redirect('/#contact')->with('success', 'Pesan Anda berhasil dikirim! Silakan tunggu balasan melalui email.');
    }

    // 🗑️ Hapus pertanyaan
    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->back()->with('success', 'Pertanyaan berhasil dihapus!');
    }

    // 📩 Balas pertanyaan via email + ubah status jadi "Sudah Dibalas"
    public function reply(Request $request, $id)
{
    $request->validate([
        'reply_message' => 'required|string',
    ]);

    $question = Question::findOrFail($id);

    // Tentukan salam berdasarkan waktu
    $hour = now()->format('H');
    if ($hour >= 5 && $hour < 12) {
        $greeting = 'Selamat pagi';
    } elseif ($hour >= 12 && $hour < 15) {
        $greeting = 'Selamat siang';
    } elseif ($hour >= 15 && $hour < 18) {
        $greeting = 'Selamat sore';
    } else {
        $greeting = 'Selamat malam';
    }

    $subject = 'Balasan dari Admin - Aplikasi Sewa Laptop';

    try {
        Mail::send('emails.reply', [
            'question' => $question,
            'reply_message' => $request->reply_message,
            'status' => 'Sudah Dibalas',
            'greeting' => $greeting
        ], function ($mail) use ($question, $subject) {
            $mail->to($question->email)
                 ->subject($subject);
        });

        // Update status & simpan balasan
        $question->update([
            'reply_message' => $request->reply_message,
            'status' => 'Sudah Dibalas',
        ]);

        return redirect()->back()->with('success', 'Balasan berhasil dikirim ke ' . $question->email);
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
    }
}

}
