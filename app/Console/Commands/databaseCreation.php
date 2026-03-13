<?php

namespace App\Console\Commands;

use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;

class databaseCreation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:create {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create new database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');

        $query = "create database if not exists `$name` ;";
        DB::statement($query);
        $this->info("Database '$name' has created successfully");
    }
}
