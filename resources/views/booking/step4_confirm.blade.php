<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Book Appointment — Step 4: Confirm') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                <div class="p-6 text-slate-900">
                    <h3 class="text-xl font-bold mb-6">Confirm Appointment</h3>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-sm uppercase text-slate-500 font-semibold mb-1">Service</h4>
                                <p class="text-lg font-bold text-slate-900">{{ $service->name }}</p>
                                <p class="text-sm text-slate-600">{{ $service->duration_minutes }} mins • ₺{{ number_format($service->price, 2) }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm uppercase text-slate-500 font-semibold mb-1">Barber</h4>
                                <p class="text-lg font-bold text-slate-900">{{ $barber->name }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm uppercase text-slate-500 font-semibold mb-1">Date</h4>
                                <p class="text-lg font-bold text-slate-900">{{ $startAt->format('l, F j, Y') }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm uppercase text-slate-500 font-semibold mb-1">Time</h4>
                                <p class="text-lg font-bold text-slate-900">{{ $startAt->format('H:i') }} - {{ $endAt->format('H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <input type="hidden" name="barber_id" value="{{ $barber->id }}">
                        <input type="hidden" name="start_at" value="{{ $startAt->format('Y-m-d H:i:s') }}">

                        <div class="mb-6">
                            <x-input-label for="customer_note" :value="__('Add a Note (Optional)')" />
                            <textarea id="customer_note" name="customer_note" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" rows="3" placeholder="Any specific instructions?">{{ old('customer_note') }}</textarea>
                            <x-input-error :messages="$errors->get('customer_note')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('booking.create', ['service_id' => $service->id, 'barber_id' => $barber->id, 'date' => $startAt->format('Y-m-d')]) }}" class="text-sm text-slate-600 hover:text-slate-900 underline">
                                Back to Time Selection
                            </a>
                            <x-primary-button class="ml-4">
                                {{ __('Confirm Booking') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
