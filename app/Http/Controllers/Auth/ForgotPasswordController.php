<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function directReset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=]).+$/',
                'confirmed',
            ],
        ], [
            'email.required' => 'Please enter your registered email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'No account found with this email address.',
            'password.required' => 'Please enter a new password.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must include uppercase, lowercase, number, and special character.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->firstOrFail();
        $user->update(['password' => Hash::make($validated['password'])]);

        DB::table('sessions')->where('user_id', $user->id)->delete();

        return redirect()->route('login')
            ->with('success', 'Password reset successfully. Please login with your new password.');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Please enter your registered email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'No account found with this email address.',
        ]);

        $email = strtolower(trim($validated['email']));

        // Invalidate any previous unused OTPs for this email
        PasswordResetOtp::where('email', $email)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $otp = (string) random_int(100000, 999999);

        PasswordResetOtp::create([
            'email' => $email,
            'otp_hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->deliverOtp($email, $otp);

        session(['reset_email' => $email]);

        return redirect()->route('password.reset.form')
            ->with('success', 'A 6-digit OTP has been sent. It is valid for 10 minutes.');
    }

    public function showResetForm(): View|RedirectResponse
    {
        if (! session('reset_email')) {
            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'Please enter your registered email to request an OTP first.']);
        }

        return view('auth.reset-password', [
            'email' => session('reset_email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'otp' => ['required', 'digits:6'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=]).+$/',
                'confirmed',
            ],
        ], [
            'otp.required' => 'Please enter the 6-digit OTP.',
            'otp.digits' => 'OTP must be exactly 6 digits.',
            'password.required' => 'Please enter a new password.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must include uppercase, lowercase, number, and special character.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $email = strtolower(trim($validated['email']));

        $record = PasswordResetOtp::where('email', $email)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $record) {
            return back()->withInput($request->only('email'))
                ->withErrors(['otp' => 'No active OTP found. Please request a new OTP.']);
        }

        if ($record->expires_at->isPast()) {
            return back()->withInput($request->only('email'))
                ->withErrors(['otp' => 'This OTP has expired. Please request a new one.']);
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            return back()->withInput($request->only('email'))
                ->withErrors(['otp' => 'Maximum OTP attempts exceeded. Please request a new OTP.']);
        }

        if (! Hash::check($validated['otp'], $record->otp_hash)) {
            $record->increment('attempts');
            $remaining = max(0, self::MAX_ATTEMPTS - $record->attempts);

            return back()->withInput($request->only('email'))
                ->withErrors(['otp' => "Invalid OTP. {$remaining} attempt(s) remaining."]);
        }

        $record->update(['used_at' => now()]);

        $user = User::where('email', $email)->firstOrFail();
        $user->update(['password' => Hash::make($validated['password'])]);

        // Invalidate all existing sessions for this user so old sessions stop working
        DB::table('sessions')->where('user_id', $user->id)->delete();

        session()->forget('reset_email');

        return redirect()->route('login')
            ->with('success', 'Password reset successfully. Please login with your new password.');
    }

    private function deliverOtp(string $email, string $otp): void
    {
        $mailer = config('mail.default');
        $smtpHost = config('mail.mailers.smtp.host');

        if ($mailer === 'smtp' && ! empty($smtpHost) && ! in_array($smtpHost, ['127.0.0.1', 'localhost', 'mailpit'], true)) {
            Mail::raw(
                "Your Shriraj Dairy Management System password reset OTP is: {$otp}\n\nThis OTP is valid for 10 minutes and can be used only once.",
                function ($message) use ($email) {
                    $message->to($email)
                        ->subject('Shriraj Dairy - Password Reset OTP');
                }
            );
            return;
        }

        Log::info("Password Reset OTP for {$email}: {$otp}");
    }
}
