<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Technology', 'Science', 'Health', 'Travel', 'Food', 'Fashion',
            'Sports', 'Music', 'Art', 'Business', 'Education', 'Politics'
        ]);
        
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(10),
            'color' => fake()->hexColor(),
        ];
    }
}