@extends('layouts.app')

@section('header_title', 'Manage Counseling Schedule Slots')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Slot Registration Form -->
    <div class="lg:col-span-1">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden sticky top-6">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/50">
                <h3 class="text-base font-bold text-slate-900">Create Schedule Slot</h3>
                <p class="text-xs text-slate-500 mt-1">Register your hours of availability for students to choose from</p>
            </div>

            <form action="{{ route('counselor.schedule.store') }}" method="POST" class="p-6 space-y-5">
                @csrf

                <!-- Date Input -->
                <div>
                    <label for="date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Available Date</label>
                    <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-4 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition duration-200">
                </div>

                <!-- Start Time Input -->
                <div>
                    <label for="start_time" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Start Time</label>
                    <input type="time" name="start_time" id="start_time" value="{{ old('start_time', '09:00') }}" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-4 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition duration-200">
                </div>

                <!-- End Time Input -->
                <div>
                    <label for="end_time" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">End Time</label>
                    <input type="time" name="end_time" id="end_time" value="{{ old('end_time', '10:00') }}" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2.5 px-4 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition duration-200">
                </div>

                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold py-3 px-4 rounded-xl shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 hover:-translate-y-0.5 active:translate-y-0 transition duration-200 cursor-pointer">
                    Publish Availability
                </button>
            </form>
        </div>
    </div>

    <!-- Active Schedule Slots Directory -->
    <div class="lg:col-span-2">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Your Registered Schedule Slots</h3>
                    <p class="text-xs text-slate-500 mt-1">Status logs of your personal hours and student reservations</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 border border-slate-200 text-slate-600">
                    {{ $slots->count() }} Slots
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/40 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Time Window</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($slots as $slot)
                            <tr class="hover:bg-slate-50/50 transition text-sm">
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $slot->date->format('l, M d, Y') }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ date('h:i A', strtotime($slot->start_time)) }} - {{ date('h:i A', strtotime($slot->end_time)) }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($slot->status === 'available')
                                        <span class="inline-flex items-center space-x-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2.5 py-1 rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Available</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center space-x-1.5 text-xs font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                            <span>Booked</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('counselor.schedule.destroy', $slot) }}" method="POST" onsubmit="return confirm('{{ $slot->status === 'booked' ? 'Warning: This slot has a student reservation. Deleting it will cancel the student\'s booking. Are you sure?' : 'Are you sure you want to remove this slot?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                            class="inline-flex items-center justify-center p-2 rounded-lg border border-rose-200 hover:border-rose-400 bg-rose-50 hover:bg-rose-100 text-rose-700 transition cursor-pointer"
                                            title="Delete slot">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-500 italic">No schedule slots registered. Please add a slot on the left.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
