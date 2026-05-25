@extends('layouts.app')

@section('header_title', 'Student Client Dashboard')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Appointment Booking Form -->
    <div class="lg:col-span-1">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden sticky top-6">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/50">
                <h3 class="text-base font-bold text-slate-900">Book Counseling Session</h3>
                <p class="text-xs text-slate-500 mt-1">Select an available counselor slot and input your concerns</p>
            </div>

            <form action="{{ route('student.appointments.book') }}" method="POST" class="p-6 space-y-5">
                @csrf

                <!-- Schedule Slot Selection -->
                <div>
                    <label for="schedule_slot_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Available Time Slot</label>
                    <div class="relative">
                        <select name="schedule_slot_id" id="schedule_slot_id" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition duration-200 appearance-none cursor-pointer">
                            <option value="" disabled selected>-- Select an Available Slot --</option>
                            @foreach($availableSlots as $slot)
                                <option value="{{ $slot->id }}" {{ old('schedule_slot_id') == $slot->id ? 'selected' : '' }}>
                                    {{ $slot->counselor->name }} — {{ $slot->date->format('M d') }} ({{ date('h:i A', strtotime($slot->start_time)) }} - {{ date('h:i A', strtotime($slot->end_time)) }})
                                </option>
                            @endforeach
                        </select>
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </div>
                    @if($availableSlots->isEmpty())
                        <p class="text-xs text-amber-600 mt-2 font-medium">No counseling schedule slots are currently available. Please check back later.</p>
                    @endif
                </div>

                <!-- Concern Textarea -->
                <div>
                    <label for="concern" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Reason / Concerns</label>
                    <textarea name="concern" id="concern" rows="5" required placeholder="State your reasons for setting up a guidance counseling session..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl py-3 px-4 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 transition duration-200 resize-none">{{ old('concern') }}</textarea>
                    <p class="text-xs text-slate-500 mt-1">Please provide some details to help your counselor prepare.</p>
                </div>

                <button type="submit" @disabled($availableSlots->isEmpty())
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold py-3 px-4 rounded-xl shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 transition duration-200 cursor-pointer">
                    Submit Appointment Request
                </button>
            </form>
        </div>
    </div>

    <!-- Personal Appointment Status List -->
    <div class="lg:col-span-2">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Your Appointments</h3>
                    <p class="text-xs text-slate-500 mt-1">Status log and details of your booked sessions</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 border border-slate-200 text-slate-600">
                    {{ $appointments->count() }} Total
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/40 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="px-6 py-4">Counselor</th>
                            <th class="px-6 py-4">Date & Time</th>
                            <th class="px-6 py-4">Reason / Concern</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($appointments as $appointment)
                            <tr class="hover:bg-slate-50/50 transition text-sm">
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $appointment->counselor->name }}
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    @if($appointment->scheduleSlot)
                                        <div class="font-semibold text-slate-900">{{ $appointment->scheduleSlot->date->format('M d, Y') }}</div>
                                        <div class="text-xs text-slate-500">{{ date('h:i A', strtotime($appointment->scheduleSlot->start_time)) }} - {{ date('h:i A', strtotime($appointment->scheduleSlot->end_time)) }}</div>
                                    @else
                                        <span class="text-slate-400 italic">Slot Removed</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-600 max-w-xs truncate" title="{{ $appointment->concern }}">
                                    {{ $appointment->concern }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold tracking-wide capitalize border
                                        {{ $appointment->status === 'pending' ? 'bg-amber-50 text-amber-700 border-amber-100' : '' }}
                                        {{ $appointment->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : '' }}
                                        {{ $appointment->status === 'cancelled' ? 'bg-rose-50 text-rose-700 border-rose-100' : '' }}">
                                        {{ $appointment->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($appointment->status === 'pending')
                                        <form action="{{ route('student.appointments.cancel', $appointment) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this pending appointment request?')">
                                            @csrf
                                            <button type="submit" 
                                                class="inline-flex items-center justify-center text-xs font-bold py-1.5 px-3 rounded-lg border border-rose-200 hover:border-rose-400 bg-rose-50 hover:bg-rose-100 text-rose-700 transition cursor-pointer">
                                                Cancel Request
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-455 italic">No Actions</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-500 italic">No counseling appointments requested yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
