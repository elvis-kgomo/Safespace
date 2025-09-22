<div class="p-6 bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-lg text-center">
        @if ($showOtpForm)
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Verify Your Login</h1>
            <p class="text-gray-600 mb-8">An OTP has been sent to your email address.</p>

            <form wire:submit.prevent="sendOtp" class="space-y-4">
                <div>
                    <label for="otp" class="block text-gray-700 text-sm font-bold mb-2">One-Time Password (OTP)</label>
                    <input type="text" id="otp" wire:model.live="otp" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    @error('otp') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="w-full py-3 px-4 rounded-md shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    Verify
                </button>
            </form>
        @else
            <h1 class="text-3xl font-bold text-gray-800 mb-6">School Admin Login</h1>

            <form wire:submit.prevent="login" class="space-y-4">
                <div>
                    <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" wire:model.live="username" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('username') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" wire:model.live="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                @error('login') <span class="text-red-500 text-sm mt-4 block">{{ $message }}</span> @enderror
                <button type="submit" class="w-full py-3 px-4 rounded-md shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    Log In
                </button>
            </form>
        @endif
    </div>
</div>
