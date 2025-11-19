<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Laptop;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\TransactionCreatedMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\TransactionStatusMail;
use App\Mail\TransactionReturnReceivedMail;

class TransactionController extends Controller
{
    // ==========================
    // User melihat riwayat transaksi
    // ==========================
    public function userTransactions()
    {
        $transactions = Transaction::with('laptop')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('transactions.my_transactions', compact('transactions'));
    }

    // ==========================
    // Admin melihat semua transaksi
    // ==========================
    public function adminIndex()
    {
        $transactions = Transaction::with('laptop')
            ->when(request('status'), function($query){
                $query->where('status', request('status'));
            })
            ->when(request('periode'), function($query){
                $periode = request('periode');
                if ($periode == 'hari_ini') {
                    $query->whereDate('created_at', now());
                } elseif ($periode == 'minggu_ini') {
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($periode == 'bulan_ini') {
                    $query->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                }
            })
            ->when(request('search'), function($query){
                $search = request('search');
                $query->where(function($q) use ($search){
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhereHas('laptop', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->get();

        return view('admin.transactions', compact('transactions'));
    }

    // ==========================
    // Store transaksi baru
    // ==========================
    public function store(Request $request)
    {
        $request->validate([
            'laptop_id'   => 'required|exists:laptops,id',
            'nama'        => 'required|string|max:255',
            'hp'          => 'required|string|max:20',
            'jumlah'      => 'required|integer|min:1',
            'tgl_mulai'   => 'required|date',
            'durasi'      => 'required|integer|min:1',
            'durasi_type' => 'required|in:harian,mingguan,bulanan',
            'ktp'         => 'required|image|max:2048',
        ]);

        $laptop = Laptop::findOrFail($request->laptop_id);

        if ($request->jumlah > $laptop->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia');
        }

        // Upload KTP
        if ($request->hasFile('ktp')) {
            $file = $request->file('ktp');
            $filename = time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $ktpPath = $file->storeAs('ktp', $filename, 'public');
        } else {
            $ktpPath = null;
        }

        // ==============================
        // Hitung tgl_selesai otomatis
        // ==============================
        $startDate = \Carbon\Carbon::parse($request->tgl_mulai);
        $endDate = $startDate->copy();

        switch ($request->durasi_type) {
            case 'harian':
                $endDate->addDays($request->durasi);
                break;
            case 'mingguan':
                $endDate->addWeeks($request->durasi);
                break;
            case 'bulanan':
                $endDate->addMonths($request->durasi);
                break;
        }

        // ==============================
        // Hitung total harga
        // ==============================
        $totalDays = match ($request->durasi_type) {
            'harian' => $request->durasi,
            'mingguan' => $request->durasi * 7,
            'bulanan' => $request->durasi * 30,
        };

        $totalPrice = $laptop->price_per_day * $totalDays * $request->jumlah;

        // Simpan transaksi
        $transaction = Transaction::create([
            'laptop_id'   => $laptop->id,
            'user_id'     => Auth::id(),
            'nama'        => $request->nama,
            'hp'          => $request->hp,
            'jumlah'      => $request->jumlah,
            'tgl_mulai'   => $startDate,
            'tgl_selesai' => $endDate,
            'durasi'      => $request->durasi,
            'durasi_type' => $request->durasi_type,
            'total_price' => $totalPrice,
            'ktp_path'    => $ktpPath,
            'catatan'     => $request->catatan,
            'status'      => 'pending',
        ]);

        Mail::to($transaction->user->email)->send(new TransactionCreatedMail($transaction));

        return redirect()->route('transactions.invoice', $transaction->id);
    }

    // ==========================
    // Approve transaksi
    // ==========================
    public function approve($id)
    {
        $trx = Transaction::findOrFail($id);

        if ($trx->status != 'pending') {
            return back()->with('error', 'Transaksi sudah diproses');
        }

        $trx->status = 'approved';
        $trx->save();

        // Kurangi stok
        $trx->laptop->decrement('stock', $trx->jumlah);

        // ✅ Kirim email notifikasi
        Mail::to($trx->user->email)->send(
            new TransactionStatusMail($trx, 'Transaksi Anda Diterima')
        );

        return back()->with('success', 'Transaksi berhasil di-approve & email dikirim.');
    }

    // ==========================
    // Reject transaksi DENGAN ALASAN (VERSI UPDATE)
    // ==========================
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        $trx = Transaction::findOrFail($id);

        if ($trx->status != 'pending') {
            return back()->with('error', 'Transaksi sudah diproses');
        }

        $trx->status = 'rejected';
        $trx->rejection_reason = $request->rejection_reason;
        $trx->save();

        // ✅ Email notifikasi dengan alasan penolakan
        Mail::to($trx->user->email)->send(
            new TransactionStatusMail($trx, 'Transaksi Anda Ditolak', $request->rejection_reason)
        );

        return back()->with('success', 'Transaksi berhasil di-reject & email dengan alasan dikirim.');
    }

    // ==========================
    // Update status menjadi proses sewa (ketika laptop sudah diambil)
    // ==========================
    public function startRental($id)
    {
        $trx = Transaction::findOrFail($id);

        if ($trx->status != 'approved') {
            return redirect()->back()->with('error', 'Transaksi tidak dapat diproses');
        }

        $trx->status = 'proses_sewa';
        $trx->save();
        
        Mail::to($trx->user->email)->send(
            new TransactionStatusMail($trx, 'Laptop Sudah Diambil')
        );

        return redirect()->back()->with('success', 'Status diubah menjadi Proses Sewa');
    }

    // ==========================
    // Form pengembalian
    // ==========================
    public function showReturnForm($id)
    {
        $transaction = Transaction::with('laptop')->findOrFail($id);

        // keamanan & validasi status
        if ($transaction->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke transaksi ini.');
        }
        if ($transaction->status !== 'proses_sewa') {
            return back()->with('error', 'Transaksi ini belum bisa dikembalikan.');
        }

        return view('transactions.return_form', ['transaction' => $transaction]);
    }

    // ==========================
    // Penyewa mengajukan pengembalian (versi final)
    // ==========================
    public function submitReturn(Request $request, $id)
    {
        // 🔹 Validasi input
        $request->validate([
            'tgl_pengembalian' => 'required|date',
            'kondisi_barang' => 'required|in:baik,rusak_ringan,rusak_berat',
            'catatan_pengembalian' => 'nullable|string',
            'foto_kondisi' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 🔹 Ambil data transaksi
        $transaction = Transaction::findOrFail($id);

        // 🔒 Validasi kepemilikan transaksi
        if ($transaction->user_id !== auth()->id()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk transaksi ini.');
        }

        // 🔒 Validasi status (hanya boleh mengembalikan jika sedang disewa)
        if ($transaction->status !== 'proses_sewa') {
            return back()->with('error', 'Transaksi ini belum bisa dikembalikan.');
        }

        // 🔹 Upload foto kondisi (jika ada)
        $fotoPath = $transaction->foto_pengembalian; 
        if ($request->hasFile('foto_kondisi')) {
            // Hapus foto lama
            if ($fotoPath && \Storage::disk('public')->exists($fotoPath)) {
                \Storage::disk('public')->delete($fotoPath);
            }
            // Upload foto baru
            $fotoPath = $request->file('foto_kondisi')->store('foto_pengembalian', 'public');
        }

        // 🔹 Update data transaksi
        $transaction->update([
            'tgl_pengembalian' => $request->tgl_pengembalian,
            'kondisi_barang' => $request->kondisi_barang,
            'catatan_pengembalian' => $request->catatan_pengembalian,
            'foto_pengembalian' => $fotoPath,
            'status' => 'menunggu_pengembalian',
        ]);

        // 🔹 Kirim email notifikasi pengembalian diterima
        try {
            \Mail::to($transaction->user->email)
                ->send(new \App\Mail\TransactionReturnReceivedMail($transaction));
        } catch (\Exception $e) {
            \Log::error("Gagal kirim email pengembalian: " . $e->getMessage());
        }

        return redirect()
            ->route('transactions.my')
            ->with('success', '✅ Pengembalian berhasil diajukan! Email notifikasi telah dikirim.');
    }

    // ==========================
    // Admin memproses pengembalian
    // ==========================
    public function processReturn(Request $request, $id)
    {
        $trx = Transaction::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pengembalian_diterima,terkena_denda',
            'denda' => 'nullable|numeric|min:0',
        ]);

        if ($request->status === 'terkena_denda') {
            $trx->denda = $request->denda ?? 0;
        }

        $trx->status = $request->status;
        $trx->save();

        $trx->laptop->increment('stock', $trx->jumlah);

        // ✅ Email notifikasi pengembalian
        $subject = $request->status === 'terkena_denda'
            ? 'Pengembalian Diproses (Ada Denda)'
            : 'Pengembalian Diterima';

        Mail::to($trx->user->email)->send(
            new TransactionStatusMail($trx, $subject)
        );

        return back()->with('success', 'Pengembalian diproses & email dikirim.');
    }

    // ==========================
    // Hapus transaksi
    // ==========================
    public function destroy($id)
    {
        $trx = Transaction::findOrFail($id);

        // Kembalikan stok jika transaksi approved
        if ($trx->status == 'approved') {
            $laptop = $trx->laptop;
            $laptop->stock += $trx->jumlah;
            $laptop->save();
        }

        // Hapus file KTP jika ada
        if ($trx->ktp_path && Storage::disk('public')->exists($trx->ktp_path)) {
            Storage::disk('public')->delete($trx->ktp_path);
        }

        $trx->delete();

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus');
    }

    public function invoicePdf($id)
    {
        $transaction = \App\Models\Transaction::with('laptop')->findOrFail($id);

        $pdf = Pdf::loadView('transactions.invoice', compact('transaction'));
        return $pdf->download('invoice_'.$transaction->id.'.pdf');
    }

    public function invoice($id)
    {
        $transaction = Transaction::with('laptop')->findOrFail($id);

        return view('transactions.invoice', compact('transaction'));
    }

    public function finalInvoice($id)
    {
        $transaction = Transaction::with('laptop')->findOrFail($id);

        return view('transactions.invoice_return', compact('transaction'));
    }

    public function rate(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
        ]);

        $trx = Transaction::findOrFail($id);

        if ($trx->rating) {
            return back()->with('error', 'Anda sudah memberikan rating.');
        }

        $trx->rating = $request->rating;
        $trx->komentar = $request->komentar;
        $trx->save();

        return back()->with('success', 'Terima kasih! Rating Anda tersimpan.');
    }

    public function finish($id)
    {
        $trx = Transaction::findOrFail($id);
        $trx->status = 'selesai';
        $trx->save();

        // ✅ Email ucapan terima kasih
        Mail::to($trx->user->email)->send(
            new TransactionStatusMail($trx, 'Terima Kasih Telah Bertransaksi')
        );

        return back()->with('success', 'Transaksi selesai & email terkirim.');
    }

    public function submitReport(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'message' => 'required|string|max:1000',
        ]);

        \Log::info("Laporan dari user #".auth()->id().": ".$request->message);

        return back()->with('success', 'Laporan Anda telah dikirim ke admin.');
    }

    public function submitExtend(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'extra_duration' => 'required|integer|min:1',
        ]);

        $transaction = Transaction::find($request->transaction_id);
        $transaction->tgl_selesai = \Carbon\Carbon::parse($transaction->tgl_selesai)
            ->addDays($request->extra_duration);
        $transaction->save();

        return back()->with('success', 'Perpanjangan sewa berhasil dilakukan.');
    }

    public function history()
    {
        $transactions = auth()->user()->transactions;
        $reports = Report::where('user_id', auth()->id())
                         ->latest()
                         ->get();

        return view('user.transactions.history', compact('transactions', 'reports'));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}