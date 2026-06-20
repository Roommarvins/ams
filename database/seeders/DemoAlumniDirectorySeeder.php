<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoAlumniDirectorySeeder extends Seeder
{
    public function run(): void
    {
        User::factory()
            ->count(12)
            ->alumni()
            ->approved()
            ->create();
    }
}
