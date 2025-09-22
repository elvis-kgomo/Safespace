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
                    <li><a href="/admin/reports" class="block px-6 py-2 rounded bg-blue-50 text-blue-700 font-semibold"><i class="fas fa-file-alt mr-2"></i>Reports</a></li>
                    <li><a href="/admin/settings" class="block px-6 py-2 rounded hover:bg-blue-50 text-gray-700"><i class="fas fa-cog mr-2"></i>Settings</a></li>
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
    <main class="flex-1 p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">All Reports</h1>
        <div class="bg-white rounded-lg shadow-xl p-6">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b">Case Number</th>
                        <th class="py-2 px-4 border-b">Reporter Email</th>
                        <th class="py-2 px-4 border-b">Abuse Type</th>
                        <th class="py-2 px-4 border-b">Subtype</th>
                        <th class="py-2 px-4 border-b">Status</th>
                        <th class="py-2 px-4 border-b">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="py-2 px-4 border-b text-center font-mono">{{ $report->case_number }}</td>
                            <td class="py-2 px-4 border-b text-center">{{ $report->reporter_email ?? 'Anonymous' }}</td>
                            <td class="py-2 px-4 border-b text-center">{{ $report->abuseType->type_name }}</td>
                            <td class="py-2 px-4 border-b text-center">{{ $report->subtype->sub_type_name }}</td>
                            <td class="py-2 px-4 border-b text-center">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    @if($report->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($report->status == 'in-process') bg-blue-100 text-blue-800
                                    @elseif($report->status == 'escalated') bg-red-100 text-red-800
                                    @elseif($report->status == 'completed') bg-green-100 text-green-800
                                    @endif">
                                    {{ ucfirst($report->status) }}
                                </span>
                            </td>
                            <td class="py-2 px-4 border-b text-center">
                                <select wire:change="updateStatus({{ $report->id }}, $event.target.value)" class="rounded-md shadow-sm border-gray-300">
                                    <option value="">Update Status</option>
                                    <option value="pending" {{ $report->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in-process" {{ $report->status == 'in-process' ? 'selected' : '' }}>In-Process</option>
                                    <option value="escalated" {{ $report->status == 'escalated' ? 'selected' : '' }}>Escalated</option>
                                    <option value="completed" {{ $report->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</div>
<!-- Font Awesome for icons -->
<script src="https://kit.fontawesome.com/2c36e9b7b9.js" crossorigin="anonymous"></script>
