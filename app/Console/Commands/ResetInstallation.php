<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ResetInstallation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'install:reset {--force : Force reset without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset the installation status to allow running the onboarding wizard again';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $installFile = storage_path('app/installed.lock');

        if (!file_exists($installFile)) {
            $this->info('Installation has not been completed yet.');
            return;
        }

        if (!$this->option('force') && !$this->confirm('This will reset the installation status. Are you sure?')) {
            $this->info('Installation reset cancelled.');
            return;
        }

        // Remove the installation lock file
        unlink($installFile);

        // Optionally clear cache
        $this->call('cache:clear');
        $this->call('config:clear');
        $this->call('view:clear');

        $this->info('Installation has been reset. You can now run the onboarding wizard again.');
        $this->line('Visit: <comment>/onboarding</comment> to start the setup process.');
    }
}
