<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TagFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'laravel', 'php', 'javascript', 'react', 'vue', 'nodejs', 'python',
            'machine-learning', 'ai', 'web-development', 'mobile', 'design',
            'ux', 'ui', 'frontend', 'backend', 'database', 'api', 'tutorial',
            'tips', 'tricks', 'best-practices', 'coding', 'programming'
        ]);
        
        return [
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}