<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account - ACES Campus Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F3F5F9]">
    <main class="flex min-h-screen items-center justify-center px-5 py-10">
        <section class="w-full max-w-lg rounded-2xl border border-gray-100 bg-white p-7 shadow-xl shadow-blue-950/5 sm:p-10">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-[#173F91] hover:underline">
                &larr; Back to sign in
            </a>

            <div class="mb-8 mt-6">
                <p class="mb-2 text-sm font-semibold uppercase tracking-[2px] text-[#173F91]">
                    ACES Campus Portal
                </p>
                <h1 class="text-3xl font-bold text-[#102B59]">Create your account</h1>
                <p class="mt-2 text-gray-500">Register as a student or teacher to get started.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 p-4 text-sm text-red-700" role="alert">
                    <p class="font-semibold">Please correct the following:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-[#102B59]">Full name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required
                        class="w-full rounded-xl border border-gray-200 bg-[#F8FAFC] px-4 py-3 text-gray-700 outline-none focus:border-[#173F91] focus:ring-2 focus:ring-[#173F91]/20">
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#102B59]">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                        class="w-full rounded-xl border border-gray-200 bg-[#F8FAFC] px-4 py-3 text-gray-700 outline-none focus:border-[#173F91] focus:ring-2 focus:ring-[#173F91]/20">
                </div>

                <div>
                    <label for="account_type" class="mb-2 block text-sm font-semibold text-[#102B59]">I am registering as</label>
                    <select id="account_type" name="account_type" required
                        class="w-full rounded-xl border border-gray-200 bg-[#F8FAFC] px-4 py-3 text-gray-700 outline-none focus:border-[#173F91] focus:ring-2 focus:ring-[#173F91]/20">
                        <option value="student" @selected(old('account_type', 'student') === 'student')>Student</option>
                        <option value="teacher" @selected(old('account_type') === 'teacher')>Teacher</option>
                    </select>
                </div>

                <div>
                    <label id="registrationIdLabel" for="registration_id" class="mb-2 block text-sm font-semibold text-[#102B59]">Student ID</label>
                    <input id="registration_id" name="registration_id" type="text" value="{{ old('registration_id') }}" autocomplete="off" required
                        class="w-full rounded-xl border border-gray-200 bg-[#F8FAFC] px-4 py-3 text-gray-700 outline-none focus:border-[#173F91] focus:ring-2 focus:ring-[#173F91]/20">
                    <p class="mt-1 text-xs text-gray-500">Enter the ID provided to you by the school.</p>
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#102B59]">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                        class="w-full rounded-xl border border-gray-200 bg-[#F8FAFC] px-4 py-3 text-gray-700 outline-none focus:border-[#173F91] focus:ring-2 focus:ring-[#173F91]/20">
                    <p class="mt-1 text-xs text-gray-500">Use at least 8 characters.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#102B59]">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                        class="w-full rounded-xl border border-gray-200 bg-[#F8FAFC] px-4 py-3 text-gray-700 outline-none focus:border-[#173F91] focus:ring-2 focus:ring-[#173F91]/20">
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-[#102B59] py-3.5 font-bold tracking-wide text-white shadow-lg shadow-blue-950/15 transition hover:-translate-y-0.5 hover:bg-[#173F91]">
                    Create Account
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-[#173F91] hover:underline">Sign in</a>
            </p>
        </section>
    </main>

    <script>
        const accountType = document.getElementById('account_type');
        const registrationIdLabel = document.getElementById('registrationIdLabel');

        function updateRegistrationIdLabel() {
            registrationIdLabel.textContent = accountType.value === 'student' ? 'Student ID' : 'Teacher ID';
        }

        accountType.addEventListener('change', updateRegistrationIdLabel);
        updateRegistrationIdLabel();
    </script>
</body>
</html>
