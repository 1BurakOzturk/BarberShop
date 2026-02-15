<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Book Appointment — Step 2: Select Barber') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Summary of Step 1 -->
            <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4 flex justify-between items-center">
                <div>
                    <span class="text-sm text-blue-600 font-semibold uppercase tracking-wide">Selected Service</span>
                    <h3 class="text-lg font-bold text-slate-900">{{ $service->name }}</h3>
                </div>
                <a href="{{ route('booking.create') }}" class="text-sm text-blue-600 hover:text-blue-800 underline">Change</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                <div class="p-6 text-slate-900">
                    <h3 class="text-lg font-semibold mb-6">Choose a Barber</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($barbers as $barber)
                            <a href="{{ route('booking.create', ['service_id' => $service->id, 'barber_id' => $barber->id]) }}" class="flex items-center p-6 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-blue-500 transition-colors shadow-sm hover:shadow-md group">
                                <div class="w-16 h-16 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 text-xl font-bold mr-4 group-hover:bg-blue-100 group-hover:text-blue-600">
                                    {{ substr($barber->name, 0, 1) }}
                                </div>
                                <div>
                                    <h5 class="mb-1 text-xl font-bold tracking-tight text-slate-900 group-hover:text-blue-600">{{ $barber->name }}</h5>
                                    <p class="font-normal text-sm text-slate-500">
                                        {{-- We could add 'Rating' or 'Specialty' here later --}}
                                        Senior Barber
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
