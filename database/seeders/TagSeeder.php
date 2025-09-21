<?php

// database/seeders/TagSeeder.php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            // Technology tags
            'JavaScript', 'Python', 'PHP', 'Laravel', 'React', 'Vue.js', 'Node.js',
            'TypeScript', 'Machine Learning', 'AI', 'Web Development', 'Mobile Development',
            'DevOps', 'Cloud Computing', 'Cybersecurity', 'Blockchain',
            
            // Design tags
            'UI Design', 'UX Design', 'Figma', 'Adobe', 'Typography', 'Color Theory',
            'User Research', 'Design Systems', 'Prototyping', 'Branding',
            
            // Business tags
            'Startup', 'Marketing', 'SEO', 'Social Media', 'Leadership', 'Management',
            'Finance', 'Investment', 'E-commerce', 'Digital Marketing',
            
            // Lifestyle tags
            'Productivity', 'Health', 'Fitness', 'Travel', 'Cooking', 'Photography',
            'Mindfulness', 'Self-Improvement', 'Work-Life Balance',
            
            // Science tags
            'Physics', 'Biology', 'Chemistry', 'Space', 'Environment', 'Climate Change',
            'Research', 'Innovation',
            
            // Arts & Culture tags
            'Literature', 'Music', 'Film', 'Art', 'History', 'Philosophy', 'Culture',
            
            // Education tags
            'Tutorial', 'Guide', 'Tips', 'Best Practices', 'Learning', 'Teaching',
            
            // General tags
            'News', 'Opinion', 'Review', 'Interview', 'Case Study', 'Analysis'
        ];

        foreach ($tags as $tagName) {
            Tag::create([
                'name' => $tagName,
                'slug' => \Illuminate\Support\Str::slug($tagName)
            ]);
        }
    }
}