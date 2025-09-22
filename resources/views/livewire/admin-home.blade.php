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
                    <li><a href="/admin/dashboard" class="block px-6 py-2 rounded hover:bg-blue-50 text-blue-700 font-semibold"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a></li>
                    <li><a href="/admin/reports" class="block px-6 py-2 rounded hover:bg-blue-50 text-gray-700"><i class="fas fa-file-alt mr-2"></i>Reports</a></li>
                    <li><a href="/admin/support" class="block px-6 py-2 rounded hover:bg-blue-50 text-gray-700"><i class="fas fa-life-ring mr-2"></i>Support</a></li>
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
    <main class="flex-1 p-8 space-y-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-8">Admin Dashboard</h1>
        <!-- System Health & Security -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-700 mb-2">System Status</h2>
                <div class="text-green-600 font-bold">Online</div>
                <div class="text-gray-500 text-sm">API Health: <span class="font-semibold">OK</span></div>
                <div class="text-gray-500 text-sm">Storage: <span class="font-semibold">Normal</span></div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-700 mb-2">Security</h2>
                <div class="text-gray-500 text-sm">2FA: <span class="font-semibold">Enabled</span></div>
                <div class="text-gray-500 text-sm">IP/Device Tracking: <span class="font-semibold">Active</span></div>
                <div class="text-gray-500 text-sm">RBAC: <span class="font-semibold">Role-Based</span></div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-700 mb-2">Compliance</h2>
                <div class="text-gray-500 text-sm">GDPR/CCPA: <span class="font-semibold">Compliant</span></div>
                <div class="text-gray-500 text-sm">Audit Log: <span class="font-semibold">Enabled</span></div>
                <div class="text-gray-500 text-sm">Encryption: <span class="font-semibold">Active</span></div>
            </div>
        </div>
        <!-- Quick Stats & Analytics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
                <div class="text-3xl font-bold text-blue-600">{{ $reports->count() }}</div>
                <div class="text-gray-500 mt-2">Total Reports</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
                <div class="text-3xl font-bold text-yellow-500">{{ $reports->where('status', 'pending')->count() }}</div>
                <div class="text-gray-500 mt-2">Pending</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
                <div class="text-3xl font-bold text-green-500">{{ $reports->where('status', 'completed')->count() }}</div>
                <div class="text-gray-500 mt-2">Completed</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
                <div class="text-3xl font-bold text-red-500">{{ $reports->where('status', 'escalated')->count() }}</div>
                <div class="text-gray-500 mt-2">Escalated</div>
            </div>
        </div>
        <!-- Data Visualization -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-700 mb-4">Trends & Analytics</h2>
                <canvas id="reportsTrendsChart" class="w-full h-48"></canvas>
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Backend data passed from controller/component
                    const months = @json($months);
                    const monthlyCounts = @json($monthlyCounts);
                    const ctx = document.getElementById('reportsTrendsChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: months,
                            datasets: [{
                                label: 'Reports per Month',
                                data: monthlyCounts,
                                borderColor: 'rgba(59, 130, 246, 1)',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: true },
                                title: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                });
                </script>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-700 mb-4">Report Demographics</h2>
                <canvas id="demographicsChart" class="w-full h-48"></canvas>
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Example: Age group breakdown (replace with backend data)
                    const labels = ['<18', '18-25', '26-35', '36-50', '51+'];
                    const data = @json(\App\Models\Report::selectRaw('CASE WHEN age < 18 THEN "<18" WHEN age BETWEEN 18 AND 25 THEN "18-25" WHEN age BETWEEN 26 AND 35 THEN "26-35" WHEN age BETWEEN 36 AND 50 THEN "36-50" ELSE "51+" END as age_group, COUNT(*) as count')->groupBy('age_group')->pluck('count', 'age_group')->toArray());
                    const chartLabels = labels;
                    const chartData = labels.map(label => data[label] ?? 0);
                    const ctx = document.getElementById('demographicsChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: chartLabels,
                            datasets: [{
                                label: 'Reports by Age Group',
                                data: chartData,
                                backgroundColor: [
                                    'rgba(59,130,246,0.7)',
                                    'rgba(34,197,94,0.7)',
                                    'rgba(253,224,71,0.7)',
                                    'rgba(239,68,68,0.7)',
                                    'rgba(168,85,247,0.7)'
                                ],
                                borderColor: 'rgba(59,130,246,1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: false },
                                title: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                });
                </script>
            </div>
        </div>
        <!-- Notifications & Alerts -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-700 mb-4">Notifications & Alerts</h2>
            <ul class="list-disc ml-6 text-gray-600">
                <li>New report submitted: <span class="font-semibold">{{ $reports->last()->case_number ?? 'N/A' }}</span></li>
                <li>Escalation alert: <span class="font-semibold">{{ $reports->where('status', 'escalated')->count() }}</span> cases</li>
                <li>Follow-up reminders: <span class="font-semibold">[Reminders Placeholder]</span></li>
            </ul>
        </div>
        <!-- Community & Support -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-700 mb-4">Support & Resources</h2>
                <ul class="list-disc ml-6 text-gray-600">
                    <li><a href="#" class="text-blue-600 underline">Crisis Helplines</a></li>
                    <li><a href="#" class="text-blue-600 underline">Victim Support Groups</a></li>
                    <li><a href="#" class="text-blue-600 underline">Therapy Options</a></li>
                </ul>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-700 mb-4">Help Center & Feedback</h2>
                <ul class="list-disc ml-6 text-gray-600">
                    <li><a href="#" class="text-blue-600 underline">Help Center / FAQ</a></li>
                    <li><a href="#" class="text-blue-600 underline">Submit Feedback</a></li>
                </ul>
            </div>
        </div>
    </main>
</div>
<!-- Font Awesome for icons -->
<script src="https://kit.fontawesome.com/2c36e9b7b9.js" crossorigin="anonymous"></script>
