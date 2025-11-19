<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Laptop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RatingController extends Controller
{
    /**
     * Display a listing of the ratings.
     */
    public function index(Request $request)
    {
        $query = Transaction::hasRating()
            ->with(['user', 'laptop'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status balasan
        if ($request->has('filter') && $request->filter != 'all') {
            if ($request->filter == 'replied') {
                $query->whereNotNull('admin_reply_rating');
            } elseif ($request->filter == 'unreplied') {
                $query->whereNull('admin_reply_rating');
            }
        }

        $ratings = $query->get();

        return view('admin.ratings.index', compact('ratings'));
    }

    /**
     * Show the form for replying to a rating.
     */
    public function show($id)
    {
        $rating = Transaction::hasRating()
            ->with(['user', 'laptop'])
            ->findOrFail($id);

        return view('admin.ratings.show', compact('rating'));
    }

    /**
     * Store admin reply to rating.
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'admin_reply_rating' => 'required|string|max:1000'
        ]);

        $transaction = Transaction::findOrFail($id);
        
        $transaction->update([
            'admin_reply_rating' => $request->admin_reply_rating
        ]);

        return redirect()->route('admin.ratings.index')
            ->with('success', 'Balasan rating berhasil dikirim.');
    }

    /**
     * Delete a rating.
     */
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        // Reset rating dan komentar
        $transaction->update([
            'rating' => null,
            'komentar' => null,
            'admin_reply_rating' => null
        ]);

        return redirect()->route('admin.ratings.index')
            ->with('success', 'Rating berhasil dihapus.');
    }
}