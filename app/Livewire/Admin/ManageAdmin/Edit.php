<?php

namespace App\Livewire\Admin\ManageAdmin;

use App\Models\User;
use App\Models\EmailVerificationOtp;
use App\Mail\EmailVerificationOtpMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Edit extends Component
{
    public User $admin;
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $originalEmail = '';

    public function mount(User $admin)
    {
        $this->admin = $admin;
        $this->name = $admin->name;
        $this->email = $admin->email;
        $this->originalEmail = $admin->email;
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->admin->id,
            'password' => 'nullable|string|min:8|confirmed',
        ];
    }

    protected $messages = [
        'name.required' => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ];

    public function save()
    {
        $this->validate();

        // Cek apakah email berubah
        $emailChanged = $this->email !== $this->originalEmail;

        if ($emailChanged) {
            // Simpan data ke session untuk digunakan setelah verifikasi OTP
            session()->put('admin_name', $this->name);
            session()->put('admin_password', $this->password);
            session()->put('admin_password_confirmation', $this->password_confirmation);
            
            // Generate OTP
            $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            
            // Hapus OTP lama yang belum terverifikasi
            EmailVerificationOtp::where('user_id', $this->admin->id)
                ->where('is_verified', false)
                ->delete();
            
            // Simpan OTP baru
            EmailVerificationOtp::create([
                'user_id' => $this->admin->id,
                'new_email' => $this->email,
                'otp_code' => $otpCode,
                'expires_at' => now()->addMinutes(10),
            ]);

            // Kirim OTP ke email baru
            try {
                Mail::to($this->email)->send(new EmailVerificationOtpMail($otpCode, $this->name));
                session()->flash('info', 'Kode OTP telah dikirim ke email: ' . $this->email);
            } catch (\Exception $e) {
                // Jika gagal kirim email, tampilkan OTP di session untuk demo
                session()->flash('otp_code', $otpCode);
                session()->flash('warning', 'Gagal mengirim email. Kode OTP ditampilkan di layar untuk testing.');
                \Log::error('Failed to send OTP email: ' . $e->getMessage());
            }

            // Redirect ke halaman verifikasi OTP
            return redirect()->route('admin.manage-admin.verify-otp', ['admin' => $this->admin->id]);
        }

        // Jika email tidak berubah, update langsung
        $data = [
            'name' => $this->name,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        $this->admin->update($data);

        session()->flash('success', 'Admin berhasil diperbarui.');

        return redirect()->route('admin.manage-admin.index');
    }

    public function render()
    {
        return view('livewire.admin.manage-admin.edit');
    }
}