<?php

namespace App\Livewire\Admin\ManageAdmin;

use App\Models\User;
use App\Models\EmailVerificationOtp;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class VerifyEmailOtp extends Component
{
    public User $admin;
    public $otp_code = '';
    public $name = '';
    public $password = '';
    public $password_confirmation = '';
    public $newEmail = '';
    public $remainingTime = 600; // 10 minutes in seconds

    public function mount(User $admin)
    {
        $this->admin = $admin;
        
        // Ambil OTP terakhir yang belum terverifikasi
        $latestOtp = EmailVerificationOtp::where('user_id', $admin->id)
            ->where('is_verified', false)
            ->latest()
            ->first();

        if (!$latestOtp) {
            session()->flash('error', 'Tidak ada permintaan perubahan email yang aktif.');
            return redirect()->route('admin.manage-admin.edit', ['admin' => $admin->id]);
        }

        if ($latestOtp->isExpired()) {
            session()->flash('error', 'Kode OTP telah kadaluarsa. Silakan coba lagi.');
            return redirect()->route('admin.manage-admin.edit', ['admin' => $admin->id]);
        }

        $this->newEmail = $latestOtp->new_email;
        
        // Hitung sisa waktu
        $this->remainingTime = max(0, $latestOtp->expires_at->diffInSeconds(now()));
        
        // Ambil data dari session untuk update lainnya
        $this->name = session()->get('admin_name', $admin->name);
        $this->password = session()->get('admin_password', '');
        $this->password_confirmation = session()->get('admin_password_confirmation', '');
    }

    public function verifyOtp()
    {
        $this->validate([
            'otp_code' => 'required|string|size:6',
        ], [
            'otp_code.required' => 'Kode OTP wajib diisi.',
            'otp_code.size' => 'Kode OTP harus 6 digit.',
        ]);

        // Cari OTP yang valid
        $otp = EmailVerificationOtp::where('user_id', $this->admin->id)
            ->where('otp_code', $this->otp_code)
            ->where('is_verified', false)
            ->latest()
            ->first();

        if (!$otp) {
            $this->addError('otp_code', 'Kode OTP tidak valid.');
            return;
        }

        if ($otp->isExpired()) {
            $this->addError('otp_code', 'Kode OTP telah kadaluarsa.');
            return;
        }

        // Tandai OTP sebagai terverifikasi
        $otp->update(['is_verified' => true]);

        // Update email admin
        $data = [
            'email' => $otp->new_email,
        ];

        // Update nama jika ada
        if ($this->name) {
            $data['name'] = $this->name;
        }

        // Update password jika ada
        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        $this->admin->update($data);

        // Hapus session
        session()->forget(['admin_name', 'admin_password', 'admin_password_confirmation', 'otp_code']);

        session()->flash('success', 'Email berhasil diperbarui dan terverifikasi.');

        return redirect()->route('admin.manage-admin.index');
    }

    public function resendOtp()
    {
        // Hapus OTP lama
        EmailVerificationOtp::where('user_id', $this->admin->id)
            ->where('is_verified', false)
            ->delete();

        // Generate OTP baru
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        EmailVerificationOtp::create([
            'user_id' => $this->admin->id,
            'new_email' => $this->newEmail,
            'otp_code' => $otpCode,
            'expires_at' => now()->addMinutes(10),
        ]);

        // Kirim OTP ke email baru
        try {
            \Mail::to($this->newEmail)->send(new \App\Mail\EmailVerificationOtpMail($otpCode, $this->name ?: 'Admin'));
            session()->flash('info', 'Kode OTP baru telah dikirim ke email: ' . $this->newEmail);
        } catch (\Exception $e) {
            // Jika gagal kirim email, tampilkan OTP di session untuk demo
            session()->flash('otp_code', $otpCode);
            session()->flash('warning', 'Gagal mengirim email. Kode OTP ditampilkan di layar untuk testing.');
            \Log::error('Failed to send OTP email: ' . $e->getMessage());
        }

        // Reset timer
        $this->remainingTime = 600;
        
        $this->dispatch('otp-resent');
    }

    public function cancel()
    {
        // Hapus OTP yang belum terverifikasi
        EmailVerificationOtp::where('user_id', $this->admin->id)
            ->where('is_verified', false)
            ->delete();

        session()->forget(['admin_name', 'admin_password', 'admin_password_confirmation', 'otp_code']);

        return redirect()->route('admin.manage-admin.edit', ['admin' => $this->admin->id]);
    }

    public function render()
    {
        return view('livewire.admin.manage-admin.verify-email-otp');
    }
}
