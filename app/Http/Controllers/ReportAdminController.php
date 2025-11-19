<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReportReplyMail;

class ReportAdminController extends Controller
{
    public function index()
    {
        $reports = Report::with('user')->latest()->get();
        return view('admin.reports.index', compact('reports'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required|string',
        ]);

        $report = Report::findOrFail($id);
        $report->admin_reply = $request->reply_message;
        $report->status = 'Dibalas Admin';
        $report->save();

        // Kirim email balasan ke penyewa
        Mail::to($report->user->email)->send(new ReportReplyMail($report));

        return back()->with('success', 'Balasan berhasil dikirim ke penyewa!');
    }
    
}
