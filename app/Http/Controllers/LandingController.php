<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Car;
use App\Models\Transaction;
use App\Models\Review;

class LandingController extends Controller
{
    public function index()
    {
        $data = [
            'totalUsers' => User::count(),
            'totalCars' => Car::count(),
            'totalTransactions' => Transaction::count(),
            'completedTransactions' => Transaction::where('status', 'selesai')->count(),
            'activeRentals' => Transaction::where('status', 'active')->count(),
            'reviews' => Review::where('is_active', true)->get(),
            'cars' => Car::all(),
        ];

        return view('landing.index', $data);
    }
}