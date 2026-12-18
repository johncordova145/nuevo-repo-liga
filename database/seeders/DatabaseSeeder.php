<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        $this->call([
            TeamSeeder::class,
            GameMatchSeeder::class,
            MacrorregionalSeeder::class,
        ]);
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
    }
    
}
