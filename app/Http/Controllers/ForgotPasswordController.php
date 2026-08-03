<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\User;
use App\Models\PasswordResetOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;


class ForgotPasswordController extends Controller
{
    public function sendOtp(Request $request) {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {

            PasswordResetOtp::where('id_user', $user->id)->delete();

            $otp = str_pad(
                random_int(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            );

            PasswordResetOtp::create([
                'id_user' => $user->id,
                'otp' => Hash::make($otp),
                'expires_at' => now()->addMinutes(10)
            ]);

            Mail::to($user->email)
                ->send(new OtpMail($otp));

            session([
                'password_reset_user_id' => $user->id,
                 'reset_email' => $user->email
            ]);
        }

        return redirect()->route('otp.form')->with(
            'success',
            'Jika email terdaftar, kode OTP telah dikirim.'
        );
    }

    public function showVerifyOtpForm()
    {
        return view('auth.verify');
    }

    public function verifyOtp(Request $request) {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $userId = session('password_reset_user_id');

        if (!$userId) {
            return redirect()
                ->route('forgot-password')
                ->with('error', 'Silakan minta OTP terlebih dahulu.');
        }

        $user = User::find($userId);

        if (!$user) {
            session()->forget([
                'password_reset_user_id',
                'password_reset_email'
            ]);

            return redirect()
                ->route('forgot-password')
                ->with('error', 'Pengguna tidak ditemukan.');
        }

        $otpData = PasswordResetOtp::where('id_user', $user->id)
            ->latest()
            ->first();

        if (!$otpData) {
            return back()->with(
                'error',
                'OTP tidak ditemukan. Silakan minta OTP baru.'
            );
        }

        if ($otpData->used_at !== null) {
            return back()->with(
                'error',
                'OTP sudah digunakan.'
            );
        }

        if (now()->gt($otpData->expires_at)) {
            return back()->with(
                'error',
                'OTP telah kedaluwarsa.'
            );
        }

        if ($otpData->attempts >= 5) {
            return back()->with(
                'error',
                'Terlalu banyak percobaan. Silakan minta OTP baru.'
            );
        }

        if (!Hash::check($request->otp, $otpData->otp)) {

            $otpData->increment('attempts');

            return back()->with(
                'error',
                'Kode OTP yang dimasukkan salah.'
            );
        }

        // Tandai OTP telah digunakan
        $otpData->update([
            'used_at' => now()
        ]);

        // Hapus session OTP
        session()->forget([
            'password_reset_user_id',
            'password_reset_email'
        ]);

        // Session untuk reset password
        session([
            'reset_user_id' => $user->id,
            'otp_verified' => true
        ]);

        return redirect()
            ->route('password.reset.form')
            ->with(
                'success',
                'OTP berhasil diverifikasi.'
            );
    }

    public function showResetPasswordForm() {
        if (
            !session()->has('reset_user_id') ||
            !session()->has('otp_verified')
        ) {
            return redirect()
                ->route('forgot.password')
                ->with(
                    'error',
                    'Silakan verifikasi OTP terlebih dahulu.'
                );
        }

        return view('auth.reset-password');
    }

    public function updatePassword(Request $request) {
        if (
            !session()->has('reset_user_id') ||
            !session()->has('otp_verified')
        ) {
            return redirect()
                ->route('forgot.password');
        }

        $request->validate([
            'password' => [
                'required',
                'min:8',
                'confirmed'
            ]
        ], [
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.'
        ]);

        $user = User::find(session('reset_user_id'));

        if (!$user) {

            session()->forget([
                'reset_user_id',
                'otp_verified'
            ]);

            return redirect()
                ->route('forgot.password')
                ->with(
                    'error',
                    'Pengguna tidak ditemukan.'
                );
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        session()->forget([
            'reset_user_id',
            'otp_verified'
        ]);

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Password berhasil diubah. Silakan login kembali.'
            );
    }

    public function resendOtp(Request $request)
    {
        $email = session('reset_email');

        if (!$email) {
            return redirect()->route('otp.form')
                ->with('error', 'Silakan masukkan email terlebih dahulu.');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan.');
        }

        $otp = rand(100000, 999999);

        PasswordResetOtp::updateOrCreate(
            ['id_user' => $user->id],
            [
                'otp' => Hash::make($otp),
                'expires_at' => now()->addMinutes(5)
            ]
        );

        Mail::to($email)->send(new OtpMail($otp));

        return back()->with('success', 'Kode OTP berhasil dikirim ulang.');
    }
}
