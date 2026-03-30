<?php

namespace Database\Seeders;

use App\Models\PostComment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(1000)->create();

        PostComment::factory()->count(10000)->create();

        // User::factory()->create([
        //     'name' => fake()->name('Male'),
        //     'email' => fake()->email(),
        // ]);

        // $this->call([
        //     PostSeeder::class,
        // ]);
    }
}
