<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;
use App\Models\PhoneNumber;
use App\Models\Post;
use App\Models\Profile;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $tags = Tag::factory(10)->create();
        User::factory()
        ->count(10)
        ->has(Profile::factory())
        ->has(PhoneNumber::factory()->count(rand(1, 3)))
        ->has(Post::factory()->count(rand(2,6))->hasAttached($tags->random()))
        ->create();

    }
}
