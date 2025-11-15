<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Owner Dashboard</h1>
            <div class="flex space-x-2">
                <a href="{{ route('events.create') }}"
                    class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    style="background-color: #012A4A;">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Create New Event
                </a>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        style="background-color: #012A4A;">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Export Report
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10">
                        <a href="#" wire:click.prevent="exportRevenueReport('excel')" @click="open = false"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Export as Excel</a>
                        <a href="#" wire:click.prevent="exportRevenueReport('pdf')" @click="open = false"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Export as PDF</a>
                    </div>
                </div>
            </div>
        </div>


        <div class="mb-6 p-4 bg-white rounded-2xl shadow-md" style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
            <h2 class="text-xl font-semibold text-gray-900 mb-3">Dashboard Filters</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="filterPeriod" class="block text-sm font-medium text-gray-700">Period</label>
                    <select wire:model.live="filterPeriod" id="filterPeriod"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="month">Current Month</option>
                        <option value="quarter">Current Quarter</option>
                        <option value="year">Current Year</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
                <div class="md:col-span-2" x-data="dateRangePicker()" x-init="init()">
                    <label for="dateRange" class="block text-sm font-medium text-gray-700">Date Range</label>
                    <input x-ref="dateRange" type="text" id="dateRange"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
                        placeholder="Select a date range">
                </div>
            </div>
        </div>

        <div wire:loading.delay class="text-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gray-900 mx-auto"></div>
            <p class="text-gray-700 mt-4">Loading dashboard data...</p>
        </div>

        <div wire:loading.remove>
            @if ($overdueInvoicesCount > 0)
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-2xl relative mb-6 shadow-md"
                    role="alert" style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
                    <strong class="font-bold">Warning!</strong>
                    <span class="block sm:inline">You have {{ $overdueInvoicesCount }} overdue invoice(s).</span>
                    <a href="{{ route('invoices.index', ['statusFilter' => 'overdue']) }}"
                        class="ml-4 inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-red-200 hover:bg-red-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        View Overdue Invoices
                    </a>
                </div>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card 1: Total Events -->
                <div class="bg-white sm:p-6 p-4 rounded-2xl shadow-md"
                    style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
                    <h2 class="text-lg font-medium text-gray-700 mb-2">Total Events</h2>
                    <p class="text-4xl font-bold text-gray-900">{{ $totalEvents }}</p>
                    <p class="text-sm text-gray-500 mt-1">All events you manage</p>
                </div>

                <!-- Card 2: Upcoming Events -->
                <div class="bg-white sm:p-6 p-4 rounded-2xl shadow-md"
                    style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
                    <h2 class="text-lg font-medium text-gray-700 mb-2">Upcoming Events</h2>
                    <p class="text-4xl font-bold text-gray-900">{{ $upcomingEvents }}</p>
                    <p class="text-sm text-green-600 mt-1">Events in the future</p>
                </div>

                <!-- Card 3: Total Revenue with Percentage Change -->
                <div class="bg-white sm:p-6 p-4 rounded-2xl shadow-md"
                    style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
                    <h2 class="text-lg font-medium text-gray-700 mb-2">Total Revenue (This Month)</h2>
                    <p class="text-4xl font-bold text-gray-900">Rp
                        {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    @if ($revenueChangePercentage !== null)
                        <p class="text-sm mt-1 flex items-center">
                            @if ($revenueChangePercentage > 0)
                                <svg class="w-4 h-4 text-green-600 mr-1" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                </svg>
                                <span class="text-green-600">{{ number_format($revenueChangePercentage, 2) }}%</span>
                            @elseif($revenueChangePercentage < 0)
                                <svg class="w-4 h-4 text-red-600 mr-1" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                </svg>
                                <span class="text-red-600">{{ number_format(abs($revenueChangePercentage), 2) }}%</span>
                            @else
                                <span class="text-gray-500">0%</span>
                            @endif
                            <span class="ml-1 text-gray-500">vs. last month</span>
                        </p>
                    @endif
                </div>
                <!-- Card 4: Pending Invoices -->
                <div class="bg-white sm:p-6 p-4 rounded-2xl shadow-md"
                    style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
                    <h2 class="text-lg font-medium text-gray-700 mb-2">Pending Invoices</h2>
                    <p class="text-4xl font-bold text-gray-900">{{ $pendingInvoicesCount }}</p>
                    <p class="text-sm text-red-600 mt-1">Awaiting payment</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
            <!-- Revenue Chart -->
            <div class="bg-white sm:p-6 p-4 rounded-2xl shadow-md"
                style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Monthly Revenue</h2>
                <div style="height: 300px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Activity Log -->
            <div class="bg-white sm:p-6 p-4 rounded-2xl shadow-md"
                style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Activities</h2>
                <ul class="divide-y divide-gray-200">
                    @forelse($activityLog ?? [] as $activity)
                        <li class="py-3 flex justify-between items-center">
                            <span class="text-gray-700">{{ $activity['message'] }}</span>
                            <span class="text-sm text-gray-500"
                                title="{{ \Carbon\Carbon::parse($activity['date'])->format('M d, Y H:i') }}">{{ \Carbon\Carbon::parse($activity['date'])->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="py-3 text-gray-500">No recent activities.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Section: Recent Events -->
        <div class="mt-8 bg-white sm:p-6 p-4 rounded-2xl shadow-md"
            style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Events</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Event Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Start Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentEvents ?? [] as $event)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $event->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($event->start_time)->format('M d, Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if ($event->status == 'active') bg-green-100 text-green-800 
                                        @elseif($event->status == 'pending') bg-yellow-100 text-yellow-800 
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('events.show', $event) }}"
                                        class="text-indigo-600 hover:text-indigo-900">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No recent events
                                    found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section: Recent Invoices -->
        <div class="mt-8 bg-white sm:p-6 p-4 rounded-2xl shadow-md"
            style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Invoices</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Invoice #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Event</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentInvoices ?? [] as $invoice)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $invoice->invoice_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $invoice->event->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp
                                    {{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if ($invoice->status == 'paid') bg-green-100 text-green-800 
                                        @elseif($invoice->status == 'pending') bg-yellow-100 text-yellow-800 
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('invoice.show', $invoice) }}"
                                        class="text-indigo-600 hover:text-indigo-900">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No recent invoices
                                    found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function dateRangePicker() {
            return {
                init() {
                    flatpickr(this.$refs.dateRange, {
                        mode: 'range',
                        dateFormat: 'Y-m-d',
                        onChange: (selectedDates) => {
                            if (selectedDates.length === 2) {
                                @this.set('startDate', selectedDates[0].toISOString().split('T')[0]);
                                @this.set('endDate', selectedDates[1].toISOString().split('T')[0]);
                                @this.call('applyFilters');
                            }
                        }
                    });
                }
            }
        }

        document.addEventListener('livewire:navigated', () => {
            const ctx = document.getElementById('revenueChart');
            if (ctx && @json($revenueChartData).length > 0) { // Validate if canvas element exists and data is not empty
                new Chart(ctx.getContext('2d'), {
                    type: 'bar', // or 'line'
                    data: {
                        labels: @json($revenueChartLabels),
                        datasets: [{
                            label: 'Monthly Revenue',
                            data: @json($revenueChartData),
                            backgroundColor: '#27AE60', // Soft green
                            borderColor: '#27AE60',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value, index, ticks) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (context.parsed.y !== null) {
                                            label += 'Rp ' + context.parsed.y
                                                .toLocaleString('id-ID');
                                        }
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush