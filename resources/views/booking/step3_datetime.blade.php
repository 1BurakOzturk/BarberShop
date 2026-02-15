<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Book Appointment — Step 3: Date & Time') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Summary -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-sm flex justify-between items-center">
                    <div>
                        <span class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Service</span>
                        <div class="font-bold text-slate-900">{{ $service->name }} ({{ $service->duration_minutes }} min)</div>
                    </div>
                    <a href="{{ route('booking.create') }}" class="text-xs text-blue-600 hover:text-blue-800 underline">Edit</a>
                </div>
                <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-sm flex justify-between items-center">
                    <div>
                        <span class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Barber</span>
                        <div class="font-bold text-slate-900">{{ $barber->name }}</div>
                    </div>
                    <a href="{{ route('booking.create', ['service_id' => $service->id]) }}" class="text-xs text-blue-600 hover:text-blue-800 underline">Edit</a>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Left: Calendar / Date Picker -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Select Date</h3>
                            <form action="{{ route('booking.create') }}" method="GET" id="dateForm">
                                <input type="hidden" name="service_id" value="{{ $service->id }}">
                                <input type="hidden" name="barber_id" value="{{ $barber->id }}">
                                <input type="date" name="date" 
                                       value="{{ $selectedDate->format('Y-m-d') }}"
                                       min="{{ now()->format('Y-m-d') }}"
                                       max="{{ now()->addMonths(2)->format('Y-m-d') }}"
                                       class="w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                       onchange="document.getElementById('dateForm').submit();">
                                <p class="text-xs text-slate-500 mt-2">Pick a date to see available times.</p>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right: Time Slots -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Available Times for {{ $selectedDate->format('D, M j') }}</h3>
                            
                            @if(count($slots) > 0)
                                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3">
                                    @foreach($slots as $slot)
                                        <a href="{{ route('booking.showConfirm', ['service_id' => $service->id, 'barber_id' => $barber->id, 'start_at' => $slot->format('Y-m-d H:i:s')]) }}" 
                                           class="block w-full py-2 px-1 text-center text-sm font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-600 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            {{ $slot->format('H:i') }}
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-12 text-slate-500">
                                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p>No available slots for this date.</p>
                                    <p class="text-sm">Please try another date or barber.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
