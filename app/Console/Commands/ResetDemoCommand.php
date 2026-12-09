<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ResetDemoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demo:reset';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete all demo data and seed it again';

    public function handle(): int
    {
        if (! config('demo.reset_enabled')) {
            $this->components->error('Demo reset is disabled. Set DEMO_RESET_ENABLED=true on a demo environment.');

            return self::FAILURE;
        }

        // One transaction, so other readers of the database never see it empty.
        // Rows are deleted rather than truncated to avoid blocking those reads.
        DB::transaction(function (): void {
            // Articles come before users because of their foreign key.
            foreach (['sessions', 'password_reset_tokens', 'passkeys', 'inquiries', 'updates', 'users'] as $table) {
                DB::table($table)->delete();
            }

            if ($this->callSilent('db:seed', ['--force' => true]) !== self::SUCCESS) {
                throw new RuntimeException('Seeding failed; the demo reset was rolled back.');
            }
        });

        $this->components->info('Demo data has been reset.');

        return self::SUCCESS;
    }
}
