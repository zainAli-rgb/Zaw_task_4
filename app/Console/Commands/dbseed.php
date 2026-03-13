<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class dbseed extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:dump';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate and seed at a time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Migration has started');
        $this->call('migrate:fresh');
        $this->info('Seeding');
        $this->call('db:seed');
        $this->info('Migration and Seeding Done');

    }
}
