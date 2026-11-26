@extends('layouts.advisor')

@section('content')
<div class="p-6 space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-[#102B59]">My Profile</h1>
        <p class="text-gray-500 text-sm mt-1">
            View your Club Advisor account information.
        </p>
    </div>

    <div class="bg-white border rounded-xl p-6 max-w-3xl">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-[#173F91] text-white flex items-center justify-center text-2xl font-bold">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div>
                <h2 class="text-xl font-bold text-[#102B59]">
                    {{ auth()->user()->name }}
                </h2>
                <p class="text-sm text-gray-500">Club Advisor</p>
            </div>
        </div>

        <div class="space-y-4">
            <div class="border-b pb-3">
                <p class="text-sm text-gray-500">Full Name</p>
                <p class="font-semibold text-gray-800">
                    {{ auth()->user()->name }}
                </p>
            </div>

            <div class="border-b pb-3">
                <p class="text-sm text-gray-500">Email Address</p>
                <p class="font-semibold text-gray-800">
                    {{ auth()->user()->email }}
                </p>
            </div>

            <div class="border-b pb-3">
                <p class="text-sm text-gray-500">Student ID</p>
                <p class="font-semibold text-gray-800">
                    {{ auth()->user()->student_id ?: 'Not applicable' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Account Role</p>
                <p class="font-semibold text-gray-800">Club Advisor</p>
            </div>
        </div>
    </div>

</div>
@endsection
