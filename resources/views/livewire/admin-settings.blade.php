<!-- Tailwind CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

<div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg flex flex-col justify-between">
        <div>
            <div class="p-6 border-b">
                <h2 class="text-2xl font-bold text-blue-700">Admin Panel</h2>
                <p class="text-sm text-gray-500">Welcome, {{ auth()->user()->name ?? 'Admin' }}!</p>
            </div>
            <nav class="mt-6">
                <ul class="space-y-2">
                    <li><a href="/admin/dashboard" class="block px-6 py-2 rounded hover:bg-blue-50 text-gray-700"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a></li>
                    <li><a href="/admin/reports" class="block px-6 py-2 rounded hover:bg-blue-50 text-gray-700"><i class="fas fa-file-alt mr-2"></i>Reports</a></li>
                    <li><a href="/admin/settings" class="block px-6 py-2 rounded bg-blue-50 text-blue-700 font-semibold"><i class="fas fa-cog mr-2"></i>Settings</a></li>
                </ul>
            </nav>
        </div>
        <div class="p-6 border-t">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full py-2 px-6 text-gray-500 hover:text-red-600 text-left transition">Logout</button>
            </form>
        </div>
    </aside>
    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center bg-gray-50">
        <div class="w-full max-w-lg bg-white rounded-xl shadow-2xl p-10">
            <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Settings</h1>
            @php($success_message = $success_message ?? '')
            @if($success_message)
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg text-center font-semibold">
                    {{ $success_message }}
                </div>
            @endif
            <form wire:submit.prevent="updateSettings" class="space-y-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Name</label>
                    <input type="text" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" wire:model.defer="name" />
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" wire:model.defer="email" />
                </div>
                <hr class="my-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Current Password</label>
                    <input type="password" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" wire:model.defer="current_password" />
                    @error('current_password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">New Password</label>
                    <input type="password" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" wire:model.defer="new_password" />
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Confirm New Password</label>
                    <input type="password" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" wire:model.defer="confirm_password" />
                    @error('confirm_password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow font-semibold text-lg transition">Save Changes</button>
            </form>
        </div>
    </main>
</div>
<!-- Font Awesome for icons -->
<script src="https://kit.fontawesome.com/2c36e9b7b9.js" crossorigin="anonymous"></script>
