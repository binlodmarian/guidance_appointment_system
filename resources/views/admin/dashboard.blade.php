@extends('layouts.app')

@section('header_title', 'System Administrator Dashboard')

@section('content')
<div class="space-y-8 print:space-y-4">
    <!-- Reports & Analytics Section -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Stat Card 1 -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 relative overflow-hidden shadow-sm">
            <div class="absolute right-4 bottom-4 text-slate-100">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Total Users</span>
            <span class="text-3xl font-extrabold text-slate-900 mt-2 block">{{ $totalUsers }}</span>
            <div class="flex items-center space-x-2.5 mt-2.5 text-xs">
                <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold border border-indigo-100/50">{{ $totalCounselors }} Counselors</span>
                <span class="px-2 py-0.5 rounded-full bg-violet-50 text-violet-700 font-semibold border border-violet-100/50">{{ $totalStudents }} Students</span>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 relative overflow-hidden shadow-sm">
            <div class="absolute right-4 bottom-4 text-slate-100">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
            </div>
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Total Sessions</span>
            <span class="text-3xl font-extrabold text-slate-900 mt-2 block">{{ $totalAppointments }}</span>
            <div class="flex items-center space-x-2 mt-2.5 text-xs">
                <span class="text-amber-600 font-semibold bg-amber-50 border border-amber-100 px-2 py-0.5 rounded-full">{{ $pendingAppointments }} pending</span>
                <span class="text-slate-400 font-semibold bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-full text-emerald-700">{{ $confirmedAppointments }} active</span>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 relative overflow-hidden shadow-sm">
            <div class="absolute right-4 bottom-4 text-slate-100">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Completed Ratio</span>
            <span class="text-3xl font-extrabold text-emerald-600 mt-2 block">
                @if($totalAppointments > 0)
                    {{ round(($confirmedAppointments / $totalAppointments) * 100) }}%
                @else
                    100%
                @endif
            </span>
            <p class="text-slate-400 text-xs mt-2.5">Ratio of accepted requests</p>
        </div>

        <!-- Stat Card 4 -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 relative overflow-hidden shadow-sm">
            <div class="absolute right-4 bottom-4 text-slate-100">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Cancelled Sessions</span>
            <span class="text-3xl font-extrabold text-rose-600 mt-2 block">{{ $cancelledAppointments }}</span>
            <p class="text-slate-400 text-xs mt-2.5">Cancelled or rejected requests</p>
        </div>
    </div>

    <!-- Analytics Dashboard widgets -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Counselor Workload Analytics -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm lg:col-span-1">
            <h3 class="text-base font-bold text-slate-900 mb-4">Counselor Workload</h3>
            <div class="space-y-4">
                @forelse($counselors as $counselor)
                    @php
                        $percentage = $totalAppointments > 0 ? ($counselor->counselor_appointments_count / $totalAppointments) * 100 : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-slate-700">{{ $counselor->name }}</span>
                            <span class="text-slate-500">{{ $counselor->counselor_appointments_count }} sessions ({{ round($percentage) }}%)</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2">
                            <div class="bg-gradient-to-r from-indigo-600 to-violet-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm italic">No counselors registered.</p>
                @endforelse
            </div>
        </div>

        <!-- Print Actions & Quick Actions -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm lg:col-span-2 flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Reports and Actions</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">
                    As an administrator, you have full access to generate reports for internal counseling metrics. Utilize the button below to display a clean print-ready layout of active users, scheduling metrics, and appointment histories.
                </p>
            </div>
            <div class="flex flex-wrap gap-4 pt-2">
                <button onclick="window.print()" class="inline-flex items-center space-x-2 bg-indigo-600 hover:bg-indigo-500 text-white font-medium text-sm py-2.5 px-5 rounded-xl transition shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    <span>Print Report</span>
                </button>
                <a href="{{ route('admin.users.create') }}" class="inline-flex items-center space-x-2 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 font-medium text-sm py-2.5 px-5 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    <span>Create User Account</span>
                </a>
            </div>
        </div>
    </div>

    <!-- User Accounts Directory -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden print:border-slate-300 print:text-black">
        <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50/50 print:border-slate-300">
            <div>
                <h3 class="text-base font-bold text-slate-900 print:text-black">User Accounts Directory</h3>
                <p class="text-xs text-slate-500 mt-1 print:hidden">Manage administrator, counselor, and student credentials</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 border border-slate-200 text-slate-600 print:text-black print:border-slate-400">
                {{ $users->count() }} Accounts
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/40 text-xs font-semibold text-slate-500 uppercase tracking-wider print:border-slate-300 print:bg-slate-100 print:text-slate-700">
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right print:hidden">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 print:divide-slate-200">
                    @foreach($users as $user)
                        <tr class="hover:bg-slate-50/50 transition text-sm print:hover:bg-transparent">
                            <td class="px-6 py-4 font-semibold text-slate-900 print:text-black">
                                {{ $user->name }}
                                @if($user->id === auth()->id())
                                    <span class="ml-1 text-xs text-indigo-600 font-semibold">(You)</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 print:text-slate-700">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize 
                                    {{ $user->role === 'admin' ? 'bg-indigo-50 text-indigo-700 border border-indigo-100/50' : '' }}
                                    {{ $user->role === 'counselor' ? 'bg-amber-50 text-amber-700 border border-amber-100/50' : '' }}
                                    {{ $user->role === 'student' ? 'bg-teal-50 text-teal-700 border border-teal-100/50' : '' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center space-x-1.5">
                                    <span class="w-2 h-2 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    <span class="text-xs font-bold {{ $user->is_active ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right print:hidden">
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle', $user) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                            class="inline-flex items-center justify-center text-xs font-bold py-1.5 px-3 rounded-lg border transition cursor-pointer
                                                {{ $user->is_active 
                                                    ? 'border-rose-200 hover:border-rose-400 bg-rose-50 hover:bg-rose-100 text-rose-700' 
                                                    : 'border-emerald-200 hover:border-emerald-400 bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }}">
                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic">Self-Managed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- All Sessions List -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden print:border-slate-300 print:text-black">
        <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50/50 print:border-slate-300">
            <div>
                <h3 class="text-base font-bold text-slate-900 print:text-black">All Sessions List</h3>
                <p class="text-xs text-slate-500 mt-1 print:hidden">Logs of all bookings and counselor logs</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 border border-slate-200 text-slate-600 print:text-black print:border-slate-400">
                {{ $appointments->count() }} Sessions
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/40 text-xs font-semibold text-slate-500 uppercase tracking-wider print:border-slate-300 print:bg-slate-100 print:text-slate-700">
                        <th class="px-6 py-4">Student</th>
                        <th class="px-6 py-4">Counselor</th>
                        <th class="px-6 py-4">Schedule Date & Time</th>
                        <th class="px-6 py-4">Reason / Concern</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 print:divide-slate-200">
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-slate-50/50 transition text-sm print:hover:bg-transparent">
                            <td class="px-6 py-4 font-semibold text-slate-900 print:text-black">{{ $appointment->student->name }}</td>
                            <td class="px-6 py-4 text-slate-600 print:text-slate-700">{{ $appointment->counselor->name }}</td>
                            <td class="px-6 py-4 text-slate-700 print:text-slate-800">
                                @if($appointment->scheduleSlot)
                                    <div class="font-semibold text-slate-900">{{ $appointment->scheduleSlot->date->format('M d, Y') }}</div>
                                    <div class="text-xs text-slate-500">{{ date('h:i A', strtotime($appointment->scheduleSlot->start_time)) }} - {{ date('h:i A', strtotime($appointment->scheduleSlot->end_time)) }}</div>
                                @else
                                    <span class="text-slate-400 italic">Slot Removed</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 max-w-xs truncate print:max-w-none print:whitespace-normal" title="{{ $appointment->concern }}">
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500 italic">No counseling appointments found in the system.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        body {
            background: white !important;
            color: black !important;
        }
        aside, header, button, .print\:hidden, form {
            display: none !important;
        }
        main {
            padding: 0 !important;
        }
        .bg-white {
            background-color: transparent !important;
            border-color: #e2e8f0 !important;
        }
        .text-slate-900, .text-slate-700 {
            color: black !important;
        }
        .text-slate-500 {
            color: #475569 !important;
        }
    }
</style>
@endsection
