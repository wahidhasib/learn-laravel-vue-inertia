<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PostComment; // <-- important

class PostCommentFactory extends Factory
{
    protected $model = PostComment::class; // <-- point to PostComment model

    public function definition()
    {
        return [
            'comment' => fake()->paragraph(1, true),
            'post_id' => 1
        ];
    }
}
