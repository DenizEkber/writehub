<?php

// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@writehub.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'bio' => 'Administrator of WriteHub platform. Passionate about content management and community building.',
            'social_links' => [
                'twitter' => 'https://twitter.com/writehub',
                'github' => 'https://github.com/writehub',
                'website' => 'https://writehub.com'
            ],
            'email_verified_at' => now(),
        ]);

        // Create sample authors
        User::create([
            'name' => 'Jane Smith',
            'username' => 'janesmith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'author',
            'bio' => 'Tech writer and software engineer. I love writing about web development, AI, and the future of technology.',
            'social_links' => [
                'twitter' => 'https://twitter.com/janesmith',
                'github' => 'https://github.com/janesmith',
                'linkedin' => 'https://linkedin.com/in/janesmith'
            ],
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'author',
            'bio' => 'Digital marketing specialist and content strategist. Helping businesses grow through compelling storytelling.',
            'social_links' => [
                'twitter' => 'https://twitter.com/johndoe',
                'website' => 'https://johndoe.com'
            ],
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Sarah Johnson',
            'username' => 'sarahjohnson',
            'email' => 'sarah@example.com',
            'password' => Hash::make('password'),
            'role' => 'author',
            'bio' => 'UX/UI designer and design systems advocate. Passionate about creating accessible and beautiful user experiences.',
            'social_links' => [
                'twitter' => 'https://twitter.com/sarahjohnson',
                'linkedin' => 'https://linkedin.com/in/sarahjohnson',
                'website' => 'https://sarahdesigns.com'
            ],
            'email_verified_at' => now(),
        ]);

        // Create sample readers
        User::factory(10)->create([
            'role' => 'reader',
            'email_verified_at' => now(),
        ]);
    }
}