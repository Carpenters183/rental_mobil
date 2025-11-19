<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Report;
use App\Mail\ReportNotification;
use App\Mail\ReportSubmittedMail;

class ReportController extends Controller
{

public function store(Request $request)
{
    $request->validate([
        'transaction_id' => 'required|exists:transactions,id',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('reports', 'public');
    }

    $report = \App\Models\Report::create([
        'user_id' => auth()->id(),
        'transaction_id' => $request->transaction_id,
        'subject' => $request->subject,
        'message' => $request->message,
        'image' => $imagePath,
        'status' => 'Menunggu Balasan Admin',
    ]);

    // Kirim email ke penyewa (user yang login)
    Mail::to(auth()->user()->email)->send(new ReportSubmittedMail($report));

    return back()->with('success', 'Laporan berhasil dikirim! Silakan cek email Anda untuk konfirmasi.');
}
 public function history()
    {
        $user = Auth::user();
        $reports = $user->reports()->latest()->get();

        return view('reports.history', compact('reports'));
    }

    public function destroy($id)
{
    $report = Report::findOrFail($id);

    // hapus foto kalau ada
    if ($report->image && \Storage::disk('public')->exists($report->image)) {
        \Storage::disk('public')->delete($report->image);
    }

    $report->delete();

    return back()->with('success', 'Laporan berhasil dihapus.');
}

}
