<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            CategorySeeder::class,
            SubCategorySeeder::class,
            LocationSeeder::class,
            StatusSeeder::class,
        ]);

        // Sample users and ads, only for local development.
        if (app()->isLocal()) {
            $this->call(DemoSeeder::class);
        }
    }
}
