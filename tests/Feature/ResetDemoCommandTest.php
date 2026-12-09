<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ResetDemoCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_is_refused_and_keeps_data_unless_enabled(): void
    {
        config(['demo.reset_enabled' => false]);
        $user = User::factory()->create();

        $this->artisan('demo:reset')->assertFailed();

        $this->assertModelExists($user);
    }

    public function test_reset_restores_the_seeded_state(): void
    {
        config(['demo.reset_enabled' => true]);
        $this->seed(DatabaseSeeder::class);

        $visitor = User::factory()->create();
        User::where('email', 'test@example.com')->update(['password' => Hash::make('changed')]);
        DB::table('updates')->where('slug', 'new-chapter-in-berlin')->update(['title' => 'Defaced']);
        DB::table('inquiries')->insert(['name' => 'Visitor', 'email' => 'visitor@example.com', 'project_details' => 'Hello']);
        DB::table('sessions')->insert(['id' => 'abc', 'user_id' => $visitor->id, 'payload' => '', 'last_activity' => time()]);

        $this->artisan('demo:reset')->assertSuccessful();

        $this->assertModelMissing($visitor);
        $this->assertTrue(Hash::check('password', User::where('email', 'test@example.com')->sole()->password));
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('updates', 3);
        $this->assertDatabaseCount('inquiries', 5);
        $this->assertDatabaseCount('sessions', 0);
        $this->assertDatabaseMissing('updates', ['title' => 'Defaced']);
    }

    public function test_reset_is_scheduled_daily_only_when_enabled(): void
    {
        $event = collect(app(Schedule::class)->events())
            ->sole(fn (Event $event): bool => str_contains((string) $event->command, 'demo:reset'));

        $this->assertSame('0 19 * * *', $event->expression);

        config(['demo.reset_enabled' => false]);
        $this->assertFalse($event->filtersPass($this->app));

        config(['demo.reset_enabled' => true]);
        $this->assertTrue($event->filtersPass($this->app));
    }
}
