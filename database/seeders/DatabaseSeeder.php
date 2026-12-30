<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demoUser = User::create([
            'name' => 'Ewumi Samuel',
            'email' => 'samuel@campuspress.test',
            'password' => Hash::make('password'),
        ]);

        $otherUsers = User::factory(4)->create();
        $allUsers = $otherUsers->push($demoUser);

        $categoryNames = ['Technology', 'Campus Life', 'Engineering', 'Design', 'Culture'];
        $categories = collect($categoryNames)->map(fn ($name) => Category::create([
            'name' => $name,
            'slug' => Str::slug($name),
        ]));

        $posts = collect();
        for ($i = 0; $i < 18; $i++) {
            $posts->push(Post::factory()->create([
                'user_id' => $allUsers->random()->id,
                'category_id' => $categories->random()->id,
            ]));
        }

        $posts->where('status', 'published')->each(function ($post) use ($allUsers) {
            Comment::factory(rand(2, 4))->create([
                'post_id' => $post->id,
                'user_id' => $allUsers->random()->id,
            ]);
        });
    }
}