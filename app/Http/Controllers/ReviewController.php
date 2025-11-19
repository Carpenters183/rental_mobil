<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('bintang'); // null atau 1..5

        $baseAll = Transaction::whereNotNull('rating')->whereNotNull('komentar');

        // Hitung rata-rata rating
        $average = (float) ($baseAll->avg('rating') ?? 0);

        // Hitung jumlah tiap bintang
        $counts = $baseAll
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->toArray();

        for ($i = 1; $i <= 5; $i++) {
            if (!isset($counts[$i])) {
                $counts[$i] = 0;
            }
        }

        // Ambil data review + relasi user & laptop
        $query = Transaction::whereNotNull('rating')
            ->whereNotNull('komentar')
            ->with(['user', 'laptop']); // ⬅️ tambahkan ini

        if ($filter) {
            $query->where('rating', $filter);
        }

        $reviews = $query->latest()->paginate(6)->appends(['bintang' => $filter]);

        return view('reviews.index', compact('average', 'counts', 'reviews', 'filter'));
    }
}
