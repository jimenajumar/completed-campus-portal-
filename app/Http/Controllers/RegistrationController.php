<?php

namespace App\Http\Controllers;

use App\Models\RegistrationId;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    public function create()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        if (is_string($name = $request->input('name'))) {
            $request->merge([
                'name' => preg_replace('/\s+/', ' ', trim($name)),
            ]);
        }

        $registrationIdRules = [
            'required',
            'string',
            Rule::exists('registration_ids', 'registration_id')
                ->where(fn ($query) => $query
                    ->where('account_type', $request->input('account_type'))
                    ->whereNull('claimed_at')),
        ];

        if ($request->input('account_type') === 'student') {
            $registrationIdRules[] = Rule::unique('users', 'student_id');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\pL\s.\'-]+$/u',
                Rule::unique('users', 'name'),
            ],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'account_type' => ['required', Rule::in(['student', 'teacher'])],
            'registration_id' => $registrationIdRules,
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'registration_id.exists' => 'This ID is invalid, already registered, or does not match your account type.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['account_type'] === 'teacher' ? 'club_advisor' : 'student',
                'student_id' => $validated['account_type'] === 'student'
                    ? $validated['registration_id']
                    : null,
            ]);

            $claimed = RegistrationId::where('registration_id', $validated['registration_id'])
                ->where('account_type', $validated['account_type'])
                ->whereNull('claimed_at')
                ->update([
                    'user_id' => $user->id,
                    'claimed_at' => now(),
                ]);

            if ($claimed !== 1) {
                throw ValidationException::withMessages([
                    'registration_id' => 'This ID has already been used to register.',
                ]);
            }
        });

        return redirect('/login')
            ->with('success', 'Your account has been created. You can now sign in.');
    }
}
