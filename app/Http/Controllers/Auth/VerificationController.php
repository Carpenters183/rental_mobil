<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class VerificationController extends Controller
{
    /**
     * Menampilkan halaman verifikasi email (verify.blade.php)
     */
    public function notice()
    {
        return view('auth.verify');
    }

    /**
     * Memproses verifikasi dari link email
     */
    public function verify(Request $request)
    {
        $user = User::findOrFail($request->route('id'));

        // Cek validitas hash pada link
        if (!hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification()))) {
            abort(403, 'Link verifikasi tidak valid atau sudah kadaluarsa.');
        }

        // Jika sudah terverifikasi sebelumnya
        if ($user->hasVerifiedEmail()) {
            return redirect('/login')->with('message', 'Email Anda sudah diverifikasi. Silakan login.');
        }

        // Tandai sebagai terverifikasi
        $user->markEmailAsVerified();
        event(new Verified($user));

        return redirect('/login')->with('success', 'Email berhasil diverifikasi! Sekarang Anda bisa login.');
    }

    /**
     * Kirim ulang email verifikasi
     */
public function resend(Request $request)
{
    // Kalau user belum login
    if (!$request->user()) {
        // Coba ambil email dari form
        $email = $request->input('email');

        if (!$email) {
            return redirect('/login')->with('error', 'Silakan login atau masukkan email untuk kirim ulang verifikasi.');
        }

        $user = \App\Models\User::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan.');
        }

        if ($user->hasVerifiedEmail()) {
            return redirect('/login')->with('message', 'Email sudah diverifikasi, silakan login.');
        }

        $user->sendEmailVerificationNotification();
        return back()->with('message', 'Link verifikasi telah dikirim ulang ke email Anda.');
    }

    // Kalau user sudah login
    if ($request->user()->hasVerifiedEmail()) {
        return redirect('/')->with('message', 'Email sudah diverifikasi.');
    }

    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Link verifikasi telah dikirim ulang ke email Anda.');
}

}
