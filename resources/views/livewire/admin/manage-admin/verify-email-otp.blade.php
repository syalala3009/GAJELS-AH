<div>
    <x-admin-layout>
        <div class="min-h-screen flex items-center justify-center p-6 bg-gray-50">
            <div class="max-w-md w-full">
                
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-100 rounded-full mb-4">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900">Verifikasi Email</h1>
                    <p class="text-sm text-gray-600 mt-2">
                        Masukkan kode OTP yang telah dikirim ke
                    </p>
                    <p class="text-sm font-semibold text-orange-600 mt-1">
                        {{ $newEmail }}
                    </p>
                </div>

                <!-- Alert Info (Demo OTP Code) -->
                @if(session('otp_code'))
                    <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-yellow-800">⚠️ Mode Testing</p>
                                <p class="text-xs text-yellow-700 mt-1">
                                    Email gagal dikirim. Kode OTP Anda adalah: 
                                    <span class="font-mono font-bold text-lg">{{ session('otp_code') }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Alert Warning -->
                @if(session('warning'))
                    <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-sm text-yellow-800">{{ session('warning') }}</p>
                    </div>
                @endif

                <!-- Alert Messages -->
                @if(session('info'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm text-green-800">{{ session('info') }}</p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm text-red-800">{{ session('error') }}</p>
                    </div>
                @endif

                <!-- Form -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <form wire:submit="verifyOtp">
                        
                        <!-- OTP Input -->
                        <div class="mb-6">
                            <label for="otp_code" class="block text-sm font-medium text-gray-700 mb-3 text-center">
                                Kode OTP (6 Digit)
                            </label>
                            <input 
                                type="text" 
                                id="otp_code"
                                wire:model="otp_code"
                                maxlength="6"
                                class="w-full px-4 py-3 text-center text-2xl font-mono tracking-widest border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('otp_code') border-red-500 @enderror"
                                placeholder="000000"
                                autofocus
                            >
                            @error('otp_code')
                                <p class="mt-2 text-sm text-red-600 text-center">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Timer -->
                        <div class="mb-6 text-center">
                            <p class="text-sm text-gray-600">
                                Kode akan kadaluarsa dalam 
                                <span class="font-semibold text-orange-600">
                                    <span id="timer-display">{{ floor($remainingTime / 60) }}:{{ str_pad($remainingTime % 60, 2, '0', STR_PAD_LEFT) }}</span>
                                </span>
                            </p>
                        </div>

                        <!-- Actions -->
                        <div class="space-y-3">
                            <button 
                                type="submit"
                                class="w-full px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-lg transition shadow-md hover:shadow-lg"
                            >
                                Verifikasi OTP
                            </button>

                            <button 
                                type="button"
                                wire:click="resendOtp"
                                class="w-full px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition"
                            >
                                Kirim Ulang Kode OTP
                            </button>

                            <button 
                                type="button"
                                wire:click="cancel"
                                class="w-full px-6 py-3 bg-white hover:bg-gray-50 text-gray-600 font-medium rounded-lg border border-gray-300 transition"
                            >
                                Batal
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Help Text -->
                <div class="mt-6 text-center">
                    <p class="text-xs text-gray-500">
                        Tidak menerima kode? Periksa folder spam atau klik "Kirim Ulang Kode OTP"
                    </p>
                </div>

            </div>
        </div>

        <script>
            // Timer Countdown
            let remainingTime = {{ $remainingTime }};
            const timerDisplay = document.getElementById('timer-display');
            
            function updateTimer() {
                if (remainingTime > 0) {
                    const minutes = Math.floor(remainingTime / 60);
                    const seconds = remainingTime % 60;
                    timerDisplay.textContent = minutes + ':' + String(seconds).padStart(2, '0');
                    remainingTime--;
                } else {
                    timerDisplay.textContent = '0:00';
                    timerDisplay.parentElement.parentElement.innerHTML = '<span class="text-red-600 font-semibold">⏰ Kode OTP telah kadaluarsa</span>';
                }
            }
            
            // Update timer setiap detik
            setInterval(updateTimer, 1000);
            
            // Auto-focus on OTP input
            document.addEventListener('livewire:navigated', () => {
                document.getElementById('otp_code')?.focus();
            });

            // Auto-submit when 6 digits entered
            document.addEventListener('DOMContentLoaded', () => {
                const otpInput = document.getElementById('otp_code');
                if (otpInput) {
                    otpInput.addEventListener('input', (e) => {
                        // Only allow numbers
                        e.target.value = e.target.value.replace(/[^0-9]/g, '');
                        
                        // Auto-submit when 6 digits
                        if (e.target.value.length === 6) {
                            setTimeout(() => {
                                e.target.closest('form').requestSubmit();
                            }, 300);
                        }
                    });
                }
            });

            // Reset timer on OTP resent
            window.addEventListener('otp-resent', () => {
                location.reload();
            });
        </script>
    </x-admin-layout>
</div>
