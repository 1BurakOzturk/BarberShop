<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Book Appointment — Step 1: Select Service') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                <div class="p-6 text-slate-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($services as $service)
                            <a href="{{ route('booking.create', ['service_id' => $service->id]) }}" class="block p-6 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-blue-500 transition-colors shadow-sm hover:shadow-md group">
                                <h5 class="mb-2 text-2xl font-bold tracking-tight text-slate-900 group-hover:text-blue-600">{{ $service->name }}</h5>
                                <p class="font-normal text-slate-700 mb-3">{{ $service->description }}</p>
                                <div class="flex justify-between items-center mt-4 pt-4 border-t border-slate-100">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $service->duration_minutes }} mins</span>
                                    <span class="text-lg font-bold text-slate-900">₺{{ number_format($service->price, 2) }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
