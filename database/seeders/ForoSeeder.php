<?php

namespace Database\Seeders;

use App\Models\Foro;
use Illuminate\Database\Seeder;

class ForoSeeder extends Seeder
{
    public function run(): void
    {
        Foro::factory()->count(100)->create();
    }
}
