<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Owner Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Metrics Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Monthly Income -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                    <div class="p-6">
                        <div class="text-slate-500 text-sm font-medium uppercase tracking-wider mb-1">Monthly Income</div>
                        <div class="text-3xl font-bold text-slate-900">₺{{ number_format($monthlyIncome, 2) }}</div>
                        <div class="text-xs text-green-600 font-semibold mt-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                            Current Month
                        </div>
                    </div>
                </div>

                <!-- Monthly Expenses -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                    <div class="p-6">
                        <div class="text-slate-500 text-sm font-medium uppercase tracking-wider mb-1">Monthly Expenses</div>
                        <div class="text-3xl font-bold text-slate-900">₺{{ number_format($monthlyExpenses, 2) }}</div>
                        <div class="text-xs text-red-600 font-semibold mt-2">
                             Current Month
                        </div>
                    </div>
                </div>

                <!-- Monthly Profit -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                    <div class="p-6">
                        <div class="text-slate-500 text-sm font-medium uppercase tracking-wider mb-1">Net Profit</div>
                        <div class="text-3xl font-bold {{ $monthlyProfit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            ₺{{ number_format($monthlyProfit, 2) }}
                        </div>
                        <div class="text-xs text-slate-500 mt-2">
                             Income - Expenses
                        </div>
                    </div>
                </div>

                <!-- Appointments -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                    <div class="p-6">
                        <div class="text-slate-500 text-sm font-medium uppercase tracking-wider mb-1">Appointments</div>
                        <div class="text-3xl font-bold text-slate-900">{{ $monthlyAppointments }}</div>
                        <div class="text-xs text-blue-600 font-semibold mt-2">
                            {{ $completedAppointments }} Completed
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Financial Chart -->
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                    <div class="p-6 border-b border-slate-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-slate-900">Financial Overview (Last 6 Months)</h3>
                    </div>
                    <div class="p-6">
                        <canvas id="financeChart" height="250"></canvas>
                    </div>
                </div>

                <!-- Top Lists -->
                <div class="lg:col-span-1 space-y-8">
                    <!-- Top Services -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                        <div class="p-6 border-b border-slate-200">
                            <h3 class="text-lg font-bold text-slate-900">Top Services</h3>
                        </div>
                        <ul class="divide-y divide-slate-100">
                            @foreach($topServices as $item)
                                <li class="p-4 flex justify-between items-center">
                                    <span class="text-sm font-medium text-slate-700">{{ $item->service->name }}</span>
                                    <span class="text-sm font-bold text-slate-900">{{ $item->total }} bookings</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Top Barbers -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                        <div class="p-6 border-b border-slate-200">
                            <h3 class="text-lg font-bold text-slate-900">Top Barbers</h3>
                        </div>
                        <ul class="divide-y divide-slate-100">
                            @foreach($topBarbers as $item)
                                <li class="p-4 flex justify-between items-center">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-500 mr-3">
                                            {{ substr($item->barber->name, 0, 1) }}
                                        </div>
                                        <span class="text-sm font-medium text-slate-700">{{ $item->barber->name }}</span>
                                    </div>
                                    <span class="text-sm font-bold text-slate-900">{{ $item->total }} bookings</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('financeChart').getContext('2d');
        const financeChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [{!! implode(',', $chartLabels) !!}],
                datasets: [
                    {
                        label: 'Income',
                        data: [{{ implode(',', $chartIncome) }}],
                        backgroundColor: 'rgba(59, 130, 246, 0.5)', // blue-500
                        borderColor: 'rgb(59, 130, 246)',
                        borderWidth: 1
                    },
                    {
                        label: 'Expenses',
                        data: [{{ implode(',', $chartExpense) }}],
                        backgroundColor: 'rgba(239, 68, 68, 0.5)', // red-500
                        borderColor: 'rgb(239, 68, 68)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₺' + value;
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>
