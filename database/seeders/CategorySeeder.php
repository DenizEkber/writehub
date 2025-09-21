<?php

// database/seeders/CategorySeeder.php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Latest trends in technology, programming, and software development.',
                'color' => '#3B82F6'
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'description' => 'UI/UX design, graphic design, and creative inspiration.',
                'color' => '#8B5CF6'
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Entrepreneurship, startups, marketing, and business strategy.',
                'color' => '#10B981'
            ],
            [
                'name' => 'Lifestyle',
                'slug' => 'lifestyle',
                'description' => 'Personal development, health, travel, and life experiences.',
                'color' => '#F59E0B'
            ],
            [
                'name' => 'Science',
                'slug' => 'science',
                'description' => 'Scientific discoveries, research, and innovations.',
                'color' => '#06B6D4'
            ],
            [
                'name' => 'Arts & Culture',
                'slug' => 'arts-culture',
                'description' => 'Art, literature, music, and cultural commentary.',
                'color' => '#EC4899'
            ],
            [
                'name' => 'Education',
                'slug' => 'education',
                'description' => 'Learning resources, tutorials, and educational content.',
                'color' => '#84CC16'
            ],
            [
                'name' => 'Opinion',
                'slug' => 'opinion',
                'description' => 'Personal opinions, editorials, and thought pieces.',
                'color' => '#EF4444'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}