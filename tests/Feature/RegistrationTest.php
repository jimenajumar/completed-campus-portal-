<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RegistrationIdSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RegistrationIdSeeder::class);
    }

    public function test_registration_page_is_available(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Create your account')
            ->assertSee('Teacher');
    }

    public function test_student_can_register_with_student_id(): void
    {
        $response = $this->post('/register', [
            'name' => 'Jamie Student',
            'email' => 'jamie@example.com',
            'account_type' => 'student',
            'registration_id' => '1234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/login')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Jamie Student',
            'email' => 'jamie@example.com',
            'role' => 'student',
            'student_id' => '1234567890',
        ]);

        $this->assertTrue(Hash::check('password123', User::where('email', 'jamie@example.com')->firstOrFail()->password));
    }

    public function test_teacher_registration_uses_club_advisor_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Taylor Teacher',
            'email' => 'taylor@example.com',
            'account_type' => 'teacher',
            'registration_id' => '12345',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'email' => 'taylor@example.com',
            'role' => 'club_advisor',
            'student_id' => null,
        ]);
    }

    public function test_registration_ignores_submitted_role_and_requires_valid_id(): void
    {
        $this->post('/register', [
            'name' => 'Alex Student',
            'email' => 'alex@example.com',
            'account_type' => 'student',
            'registration_id' => '1234567890',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'email' => 'alex@example.com',
            'role' => 'student',
        ]);

        $this->from('/register')->post('/register', [
            'name' => 'Casey Student',
            'email' => 'casey@example.com',
            'account_type' => 'student',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register')->assertSessionHasErrors('registration_id');

        $this->assertDatabaseMissing('users', ['email' => 'casey@example.com']);
    }

    public function test_duplicate_names_are_checked_after_whitespace_normalization(): void
    {
        User::factory()->create(['name' => 'Jamie Student']);

        $this->from('/register')->post('/register', [
            'name' => '  Jamie   Student ',
            'email' => 'another@example.com',
            'account_type' => 'student',
            'registration_id' => '1234567891',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register')->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('users', ['email' => 'another@example.com']);
    }

    public function test_registration_id_must_match_account_type_and_can_only_be_used_once(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Wrong Type Student',
            'email' => 'wrong-type@example.com',
            'account_type' => 'student',
            'registration_id' => '12345',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register')->assertSessionHasErrors('registration_id');

        $this->post('/register', [
            'name' => 'Registered Student',
            'email' => 'registered@example.com',
            'account_type' => 'student',
            'registration_id' => '1234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/login');

        $this->from('/register')->post('/register', [
            'name' => 'Second Student',
            'email' => 'second@example.com',
            'account_type' => 'student',
            'registration_id' => '1234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/register')->assertSessionHasErrors('registration_id');

        $this->assertDatabaseMissing('users', ['email' => 'second@example.com']);
    }
}
