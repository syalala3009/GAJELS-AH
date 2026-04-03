<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user or reset existing admin password';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== Create Admin User ===');
        $this->newLine();

        $email = $this->ask('Email admin', 'admin@sbm.test');
        
        // Check if user exists
        $user = User::where('email', $email)->first();
        
        if ($user) {
            $this->warn("User dengan email {$email} sudah ada!");
            
            if ($this->confirm('Apakah Anda ingin reset password?', true)) {
                $password = $this->secret('Password baru');
                $passwordConfirm = $this->secret('Konfirmasi password');
                
                if ($password !== $passwordConfirm) {
                    $this->error('Password tidak cocok!');
                    return 1;
                }
                
                $user->update([
                    'password' => Hash::make($password),
                ]);
                
                $this->newLine();
                $this->info('✓ Password berhasil direset!');
                $this->newLine();
                $this->table(
                    ['Field', 'Value'],
                    [
                        ['Email', $user->email],
                        ['Password', $password],
                        ['Role', $user->role],
                    ]
                );
                
                return 0;
            }
            
            return 0;
        }
        
        // Create new admin
        $name = $this->ask('Nama lengkap', 'Administrator');
        $password = $this->secret('Password');
        $passwordConfirm = $this->secret('Konfirmasi password');
        
        if ($password !== $passwordConfirm) {
            $this->error('Password tidak cocok!');
            return 1;
        }
        
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
        
        $this->newLine();
        $this->info('✓ Admin berhasil dibuat!');
        $this->newLine();
        $this->table(
            ['Field', 'Value'],
            [
                ['Nama', $user->name],
                ['Email', $user->email],
                ['Password', $password],
                ['Role', $user->role],
            ]
        );
        
        return 0;
    }
}
