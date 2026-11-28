<?php

namespace Database\Seeders;

use App\Models\RegistrationId;
use Illuminate\Database\Seeder;

class RegistrationIdSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            '1234567890' => 'student',
            '1234567891' => 'student',
            '12345' => 'teacher',
            '12344' => 'teacher',
        ] as $registrationId => $accountType) {
            RegistrationId::firstOrCreate(
                ['registration_id' => $registrationId],
                ['account_type' => $accountType]
            );
        }
    }
}
