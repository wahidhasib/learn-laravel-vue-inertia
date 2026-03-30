<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 10; $i++) {
            Post::create([
                'title' => fake()->paragraph(),
                'content' => fake()->paragraph()
            ]);
        }
    }
}
