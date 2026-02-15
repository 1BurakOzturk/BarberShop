<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl mb-6">
                <div class="p-6 text-slate-900">
                    <h3 class="text-2xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h3>
                    <p class="text-slate-600">Ready for your next fresh look?</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Next Appointment Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-slate-200">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold mb-4 text-slate-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            Your Next Appointment
                        </h4>
                        
                        @if($nextAppointment)
                            <div class="bg-blue-50 rounded-lg p-5 border border-blue-100">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <div class="text-2xl font-bold text-slate-900">{{ $nextAppointment->start_at->format('M j') }}</div>
                                        <div class="text-sm font-semibold text-blue-600 uppercase tracking-wide">{{ $nextAppointment->start_at->format('l') }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-xl font-bold text-slate-900">{{ $nextAppointment->start_at->format('H:i') }}</div>
                                        <div class="text-xs text-slate-500">{{ $nextAppointment->service->duration_minutes }} mins</div>
                                    </div>
                                </div>
                                
                                <div class="border-t border-blue-100 pt-4 mt-2">
                                    <div class="flex items-center mb-2">
                                        <div class="text-sm text-slate-600 w-20 font-medium">Service:</div>
                                        <div class="text-sm text-slate-900 font-semibold">{{ $nextAppointment->service->name }}</div>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="text-sm text-slate-600 w-20 font-medium">Barber:</div>
                                        <div class="text-sm text-slate-900 font-semibold">{{ $nextAppointment->barber->name }}</div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-4 border-t border-blue-100 flex justify-end">
                                    <a href="{{ route('my-appointments') }}" class="text-sm font-medium text-blue-700 hover:text-blue-900 underline">View Details &rarr;</a>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <p class="text-slate-500 mb-4">You have no upcoming appointments.</p>
                                <a href="{{ route('booking.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Book Now
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions / Promo -->
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 overflow-hidden shadow-sm sm:rounded-xl text-white relative">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white opacity-5 rounded-full blur-2xl"></div>
                    <div class="absolute bottom-0 left-0 -mb-4 -ml-4 w-32 h-32 bg-blue-500 opacity-10 rounded-full blur-2xl"></div>
                    
                    <div class="p-6 relative z-10 flex flex-col h-full justify-between">
                        <div>
                            <h4 class="text-lg font-semibold mb-2 text-white">Looking for a change?</h4>
                            <p class="text-slate-300 text-sm mb-6">Check out our latest services and find the perfect style for you.</p>
                        </div>
                        
                        <div class="space-y-3">
                            <a href="{{ route('booking.create') }}" class="block w-full text-center px-4 py-3 bg-white text-slate-900 font-bold rounded-lg hover:bg-slate-100 transition shadow-lg">
                                Book New Appointment
                            </a>
                            <a href="{{ route('services.index') }}" class="block w-full text-center px-4 py-3 bg-slate-700 text-white font-medium rounded-lg hover:bg-slate-600 transition border border-slate-600">
                                Browse Services
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
