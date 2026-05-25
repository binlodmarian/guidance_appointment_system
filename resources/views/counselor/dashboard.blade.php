@extends('layouts.app')

@section('header_title', 'Guidance Counselor Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Quick Overview Stats / Actions Bar -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col md:flex-row md:items-center md:justify-between shadow-sm gap-4">
        <div>
            <h3 class="text-base font-bold text-slate-900">Counseling Appointment Queue</h3>
            <p class="text-xs text-slate-500 mt-1">Accept or reject pending student requests and view confirmed slots</p>
        </div>
        <div>
            <a href="{{ route('counselor.schedule') }}" class="inline-flex items-center space-x-2 bg-indigo-600 hover:bg-indigo-500 text-white font-medium text-sm py-2.5 px-5 rounded-xl transition shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Manage Schedule Slots</span>
            </a>
        </div>
    </div>

    <!-- Pending Appointment Requests -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
            <div>
                <h3 class="text-base font-bold text-slate-900">Pending Requests</h3>
                <p class="text-xs text-slate-500 mt-1">Review student issues and confirm booking schedules</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-amber-50 text-amber-700 border border-amber-200/60">
                {{ $pendingAppointments->count() }} Pending
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/40 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Student</th>
                        <th class="px-6 py-4">Slot Date & Time</th>
                        <th class="px-6 py-4">Student Concern</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($pendingAppointments as $appointment)
                        <tr class="hover:bg-slate-50/50 transition text-sm">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $appointment->student->name }}</td>
                            <td class="px-6 py-4 text-slate-700">
                                @if($appointment->scheduleSlot)
                                    <div class="font-semibold text-slate-900">{{ $appointment->scheduleSlot->date->format('M d, Y') }}</div>
                                    <div class="text-xs text-slate-500">{{ date('h:i A', strtotime($appointment->scheduleSlot->start_time)) }} - {{ date('h:i A', strtotime($appointment->scheduleSlot->end_time)) }}</div>
                                @else
                                    <span class="text-slate-400 italic">Slot Removed</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-sm">
                                <div class="whitespace-pre-line text-xs bg-slate-50 border border-slate-200 rounded-xl p-3 text-slate-700 leading-relaxed">
                                    {{ $appointment->concern }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center space-x-2">
                                    <!-- Accept Button -->
                                    <form action="{{ route('counselor.appointments.accept', $appointment) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                            class="inline-flex items-center justify-center text-xs font-bold py-2 px-4 rounded-xl border border-emerald-200 hover:border-emerald-400 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 transition cursor-pointer">
                                            Confirm
                                        </button>
                                    </form>

                                    <!-- Reject Button -->
                                    <form action="{{ route('counselor.appointments.reject', $appointment) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                            class="inline-flex items-center justify-center text-xs font-bold py-2 px-4 rounded-xl border border-rose-200 hover:border-rose-400 bg-rose-50 hover:bg-rose-100 text-rose-700 transition cursor-pointer">
                                            Cancel / Reject
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-500 italic">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>No pending appointment requests.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Confirmed Sessions -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50/50">
            <div>
                <h3 class="text-base font-bold text-slate-900">Confirmed Sessions</h3>
                <p class="text-xs text-slate-500 mt-1">List of schedules marked as confirmed and ready</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                {{ $confirmedAppointments->count() }} Confirmed
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/40 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Student</th>
                        <th class="px-6 py-4">Slot Date & Time</th>
                        <th class="px-6 py-4">Student Concern</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($confirmedAppointments as $appointment)
                        <tr class="hover:bg-slate-50/50 transition text-sm">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $appointment->student->name }}</td>
                            <td class="px-6 py-4 text-slate-700">
                                @if($appointment->scheduleSlot)
                                    <div class="font-semibold text-slate-900">{{ $appointment->scheduleSlot->date->format('M d, Y') }}</div>
                                    <div class="text-xs text-slate-500">{{ date('h:i A', strtotime($appointment->scheduleSlot->start_time)) }} - {{ date('h:i A', strtotime($appointment->scheduleSlot->end_time)) }}</div>
                                @else
                                    <span class="text-slate-400 italic">Slot Removed</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-sm">
                                <div class="whitespace-pre-line text-xs bg-slate-50/50 border border-slate-200 rounded-xl p-3 text-slate-700 leading-relaxed">
                                    {{ $appointment->concern }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center space-x-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Confirmed</span>
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-500 italic">No confirmed appointments registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
