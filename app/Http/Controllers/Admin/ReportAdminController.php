<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Report;
use App\Mail\ReportRepliedMail;

class ReportAdminController extends Controller
{
    // Menampilkan semua laporan
    public function index()
    {
        $reports = Report::with('user')->latest()->get();
        return view('admin.reports.index', compact('reports'));
    }

    // ✅ Fungsi balas laporan (yang error tadi)
    public function reply(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        // Validasi input balasan
        $request->validate([
            'reply_message' => 'required|string',
        ]);

        // Simpan balasan ke database
        $report->admin_reply = $request->reply_message;
        $report->status = 'Dibalas Admin';
        $report->save();

        // Kirim email ke penyewa
        Mail::to($report->user->email)->send(new ReportRepliedMail($report, $request->reply_message));

        return back()->with('success', 'Balasan berhasil dikirim ke ' . $report->user->name . '!');
    }
public function history()
{
    $user = auth()->user(); // ambil user yang sedang login
    $reports = $user->reports()->latest()->get(); // ambil laporan miliknya

    return view('reports.history', compact('reports'));
}

}
