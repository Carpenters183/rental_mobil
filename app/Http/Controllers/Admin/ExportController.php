<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laptop;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Report;
use Illuminate\Http\Request;

class ExportController extends Controller
{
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
                            'User' => $transaction->user->name,
                            'Laptop' => $transaction->laptop->name,
                            'Jumlah' => $transaction->jumlah,
                            'Durasi' => $transaction->durasi . ' ' . $transaction->durasi_type,
                            'Total Harga' => 'Rp ' . number_format($transaction->total_price, 0, ',', '.'),
                            'Status' => $this->translateStatus($transaction->status),
                            'Tanggal Mulai' => $transaction->tgl_mulai,
                            'Tanggal Selesai' => $transaction->tgl_selesai,
                            'Dibuat Pada' => $transaction->created_at->format('d/m/Y H:i'),
                        ];
                    })->toArray();
                    $filename = 'transactions_export_' . date('Y-m-d') . '.xlsx';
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
                    $filename = 'users_export_' . date('Y-m-d') . '.xlsx';
                    break;
                    
                case 'laptops':
                    $data = Laptop::get()->map(function($laptop) {
                        $specs = json_decode($laptop->spec, true);
                        return [
                            'ID' => $laptop->id,
                            'Kode' => $laptop->code,
                            'Nama' => $laptop->name,
                            'Brand' => $laptop->brand,
                            'Processor' => $specs['processor'] ?? '-',
                            'RAM' => $specs['ram'] ?? '-',
                            'Storage' => $specs['storage'] ?? '-',
                            'Stok' => $laptop->stock,
                            'Harga per Hari' => 'Rp ' . number_format($laptop->price_per_day, 0, ',', '.'),
                            'Harga Asli' => 'Rp ' . number_format($laptop->harga_asli, 0, ',', '.'),
                            'Dibuat Pada' => $laptop->created_at->format('d/m/Y H:i'),
                        ];
                    })->toArray();
                    $filename = 'laptops_export_' . date('Y-m-d') . '.xlsx';
                    break;
                    
                case 'reports':
                    $data = Report::with(['user'])->get()->map(function($report) {
                        return [
                            'ID' => $report->id,
                            'User' => $report->user->name,
                            'Subject' => $report->subject,
                            'Status' => $report->status === 'Menunggu Balasan Admin' ? 'Menunggu' : 'Dibalas',
                            'Dibuat Pada' => $report->created_at->format('d/m/Y H:i'),
                        ];
                    })->toArray();
                    $filename = 'reports_export_' . date('Y-m-d') . '.xlsx';
                    break;
                    
                default:
                    return response()->json(['success' => false, 'message' => 'Tipe ekspor tidak valid']);
            }
            
            // Generate Excel file
            $fileUrl = $this->generateExcelFile($data, $filename);
            
            return response()->json([
                'success' => true,
                'file_url' => $fileUrl,
                'filename' => $filename
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    private function generateExcelFile($data, $filename)
    {
        // Simple CSV implementation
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