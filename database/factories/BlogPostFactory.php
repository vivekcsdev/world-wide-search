<?php

namespace Database\Factories;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BlogPost>
 */
class BlogPostFactory extends Factory
{

    protected $model = BlogPost::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->catchPhrase(), // real-sounding titles
            'body' => $this->faker->realText(800),  // natural paragraphs
            'tags' => implode(',', $this->faker->words(3)), 
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
