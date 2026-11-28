<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;

// Runs the existing UserSeeder once, so the online database gets the demo accounts
return new class extends Migration
{
    public function up(): void
    {
        Artisan::call('db:seed', ['--class' => 'UserSeeder', '--force' => true]);
    }

    public function down(): void
    {
    }
};
