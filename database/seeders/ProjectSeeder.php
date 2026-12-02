<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Data Sun Logistic.
     */
    public function run(): void
    {
        $this->call(SunProjectSeeder::class);
    }
}
