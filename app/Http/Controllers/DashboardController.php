<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Laptop;
use App\Models\Transaction;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalLaptops = Laptop::count();
        $activeRentals = Transaction::where('status', 'proses_sewa')->count();

        $months = [];
        $rentalsPerMonth = [];
        $incomePerMonth = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->translatedFormat('M');

            // jumlah semua transaksi
            $rentalsPerMonth[] = Transaction::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            // pendapatan dari transaksi selesai / terkena denda
            $incomePerMonth[] = Transaction::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->whereIn('status', ['selesai', 'terkena_denda'])
                ->sum(DB::raw('total_price + IFNULL(denda,0)'));
        }

        // total pendapatan keseluruhan
        $totalIncome = Transaction::whereIn('status', ['selesai', 'terkena_denda'])
            ->sum(DB::raw('total_price + IFNULL(denda,0)'));

        return view('dashboard', compact(
            'totalUsers',
            'totalLaptops',
            'activeRentals',
            'months',
            'rentalsPerMonth',
            'incomePerMonth',
            'totalIncome'
        ));
    }

    // Tambahkan method export untuk handle request export
    public function export($type)
{
    try {
        $filename = '';
        $data = [];
        
        switch ($type) {
            case 'transactions':
                $data = Transaction::with(['user', 'laptop'])->get()->map(function($transaction) {
                    return [
                        'ID' => $transaction->id,
                        'User' => $transaction->user->name ?? 'N/A',
                        'Laptop' => $transaction->laptop->name ?? 'N/A',
                        'Jumlah' => $transaction->jumlah,
                        'Durasi' => $transaction->durasi . ' ' . $transaction->durasi_type,
                        'Total Harga' => 'Rp ' . number_format($transaction->total_price, 0, ',', '.'),
                        'Status' => $this->translateStatus($transaction->status),
                        'Tanggal Mulai' => $transaction->tgl_mulai,
                        'Tanggal Selesai' => $transaction->tgl_selesai,
                        'Dibuat Pada' => $transaction->created_at->format('d/m/Y H:i'),
                    ];
                })->toArray();
                $filename = 'transactions_export_' . date('Y-m-d') . '.csv';
                break;
                
            case 'users':
                $data = User::get()->map(function($user) {
                    return [
                        'ID' => $user->id,
                        'Nama' => $user->name,
                        'Email' => $user->email,
                        'Role' => $this->translateRole($user->role),
                        'Email Verified' => $user->email_verified_at ? 'Ya' : 'Tidak',
                        'Dibuat Pada' => $user->created_at->format('d/m/Y H:i'),
                    ];
                })->toArray();
                $filename = 'users_export_' . date('Y-m-d') . '.csv';
                break;
                
            case 'laptops':
                $data = Laptop::get()->map(function($laptop) {
                    // Handle spec field dengan aman
                    $specs = [];
                    if (!empty($laptop->spec)) {
                        if (is_string($laptop->spec)) {
                            $specs = json_decode($laptop->spec, true) ?? [];
                        } else if (is_array($laptop->spec)) {
                            $specs = $laptop->spec;
                        }
                    }
                    
                    // Handle photo_path dengan aman
                    $photoCount = 0;
                    if (!empty($laptop->photo_path)) {
                        if (is_string($laptop->photo_path)) {
                            $photos = json_decode($laptop->photo_path, true);
                            $photoCount = is_array($photos) ? count($photos) : 0;
                        } else if (is_array($laptop->photo_path)) {
                            $photoCount = count($laptop->photo_path);
                        }
                    }
                    
                    return [
                        'ID' => $laptop->id,
                        'Kode' => $laptop->code ?? '-',
                        'Nama' => $laptop->name,
                        'Brand' => $laptop->brand ?? '-',
                        'Processor' => $specs['processor'] ?? '-',
                        'RAM' => $specs['ram'] ?? '-',
                        'VGA' => $specs['vga'] ?? '-',
                        'Storage' => $specs['storage'] ?? '-',
                        'Lainnya' => $specs['others'] ?? '-',
                        'Stok' => $laptop->stock,
                        'Harga per Hari' => 'Rp ' . number_format($laptop->price_per_day, 0, ',', '.'),
                        'Harga Asli' => $laptop->harga_asli ? 'Rp ' . number_format($laptop->harga_asli, 0, ',', '.') : '-',
                        'Jumlah Foto' => $photoCount,
                        'Deskripsi' => $laptop->deskripsi ?? '-',
                        'Dibuat Pada' => $laptop->created_at->format('d/m/Y H:i'),
                    ];
                })->toArray();
                $filename = 'laptops_export_' . date('Y-m-d') . '.csv';
                break;
                
            case 'reports':
                $data = Report::with(['user'])->get()->map(function($report) {
                    return [
                        'ID' => $report->id,
                        'User' => $report->user->name ?? 'N/A',
                        'Transaction ID' => $report->transaction_id ?? '-',
                        'Subject' => $report->subject,
                        'Message' => $report->message,
                        'Status' => $report->status === 'Menunggu Balasan Admin' ? 'Menunggu' : 'Dibalas',
                        'Admin Reply' => $report->admin_reply ?? '-',
                        'Dibuat Pada' => $report->created_at->format('d/m/Y H:i'),
                        'Diupdate Pada' => $report->updated_at->format('d/m/Y H:i'),
                    ];
                })->toArray();
                $filename = 'reports_export_' . date('Y-m-d') . '.csv';
                break;
                
            default:
                return response()->json(['success' => false, 'message' => 'Tipe ekspor tidak valid']);
        }
        
        // Generate CSV file
        $fileUrl = $this->generateCSVFile($data, $filename);
        
        return response()->json([
            'success' => true,
            'file_url' => $fileUrl,
            'filename' => $filename
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Export Error: ' . $e->getMessage());
        \Log::error('Export Trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
}
    
    private function generateCSVFile($data, $filename)
    {
        $tempPath = storage_path('app/public/exports/' . $filename);
        
        // Ensure directory exists
        if (!file_exists(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0755, true);
        }
        
        // Create CSV
        $handle = fopen($tempPath, 'w');
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // Add BOM for UTF-8
        
        // Write headers
        if (!empty($data)) {
            fputcsv($handle, array_keys($data[0]));
            
            // Write data
            foreach ($data as $row) {
                fputcsv($handle, $row);
            }
        }
        
        fclose($handle);
        
        return asset('storage/exports/' . $filename);
    }
    
    private function translateStatus($status)
    {
        $translations = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'proses_sewa' => 'Proses Sewa',
            'menunggu_pengembalian' => 'Menunggu Pengembalian',
            'pengembalian_diterima' => 'Pengembalian Diterima',
            'terkena_denda' => 'Terkena Denda',
            'selesai' => 'Selesai'
        ];
        
        return $translations[$status] ?? $status;
    }
    
    private function translateRole($role)
    {
        $translations = [
            'admin' => 'Administrator',
            'petugas' => 'Petugas',
            'penyewa' => 'Penyewa'
        ];
        
        return $translations[$role] ?? $role;
    }
}