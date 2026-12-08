<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_a_verified_demo_user_and_can_be_rerun(): void
    {
        $this->seed();
        $this->seed();

        $user = User::where('email', 'test@example.com')->sole();

        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('password', $user->password));
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('updates', 3);
        $this->assertDatabaseCount('inquiries', 5);
    }
}
