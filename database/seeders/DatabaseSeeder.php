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
        $samuel = User::create([
            'name' => 'Ewumi Samuel',
            'email' => 'samuel@campuspress.test',
            'password' => Hash::make('password'),
        ]);

        $chidi = User::create([
            'name' => 'Chidi Okafor',
            'email' => 'chidi@campuspress.test',
            'password' => Hash::make('password'),
        ]);

        $amina = User::create([
            'name' => 'Amina Bello',
            'email' => 'amina@campuspress.test',
            'password' => Hash::make('password'),
        ]);

        $tunde = User::create([
            'name' => 'Tunde Adeyemi',
            'email' => 'tunde@campuspress.test',
            'password' => Hash::make('password'),
        ]);

        $users = collect([$samuel, $chidi, $amina, $tunde]);

        $categories = collect(['Technology', 'Campus Life', 'Engineering', 'Design', 'Culture'])
            ->mapWithKeys(function ($name) {
                $cat = Category::create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                ]);
                return [$name => $cat];
            });

        $articles = [
            [
                'user' => $samuel,
                'category' => 'Technology',
                'status' => 'published',
                'title' => 'Why Moving From Vanilla PHP to Laravel Changes Everything',
                'body' => "When you first learn web development with Vanilla PHP, you write every SQL query, session check, and routing rule by hand. That foundation is priceless because it teaches you how the web actually works under the hood.\n\nOnce you move to Laravel, however, you immediately notice how much cleaner your code becomes. Eloquent ORM replaces repetitive PDO boilerplate, migrations keep your database schema in version control, and Form Requests isolate validation logic cleanly.\n\nFor student projects and production apps alike, adopting an MVC framework lets you spend less time wiring up plumbing and more time building features users care about.",
            ],
            [
                'user' => $amina,
                'category' => 'Campus Life',
                'status' => 'published',
                'title' => 'How to Balance Exam Preparation With Practical Coding Projects',
                'body' => "Every software engineering student eventually hits the same wall: exams are two weeks away, and a major practical assignment is due right after the break.\n\nThe secret is breaking large builds into tiny daily milestones. Instead of trying to finish an entire full-stack platform in one sleepless weekend, dedicate ninety minutes a day to one focused layerâ€”database migrations on Monday, controllers on Tuesday, and UI polish on Wednesday.\n\nConsistent small commits not only protect your grades, they also leave you with a clean Git history you can actually explain during your code defense.",
            ],
            [
                'user' => $chidi,
                'category' => 'Engineering',
                'status' => 'published',
                'title' => 'Understanding JWT Authentication in Modern RESTful APIs',
                'body' => "Traditional web applications rely on server-side sessions and browser cookies to remember who is logged in. That works great for Blade templates, but mobile apps and third-party API clients need a stateless alternative.\n\nJSON Web Tokens (JWT) solve this by issuing a cryptographically signed token when a user logs in. The client sends that token in the Authorization header as a Bearer token on every protected request.\n\nWhen paired with proper ownership policies, JWT ensures both authentication (verifying who you are) and authorization (verifying what you are allowed to edit or delete).",
            ],
            [
                'user' => $tunde,
                'category' => 'Design',
                'status' => 'published',
                'title' => 'Designing Calm, Readable Web Interfaces Without Visual Clutter',
                'body' => "Many modern web templates overload the screen with neon gradients, heavy drop shadows, and unnecessary animations. While those effects look flashy in a demo, they quickly exhaust readers on content-focused platforms.\n\nEditorial typography takes the opposite approach. Pairing a warm off-white background with high-contrast charcoal text, generous whitespace, and subtle hairline borders puts the focus back on the writing.\n\nGood interface design should feel invisibleâ€”guiding the reader effortlessly from the homepage to the article and into the comments section.",
            ],
            [
                'user' => $samuel,
                'category' => 'Engineering',
                'status' => 'published',
                'title' => 'Preventing IDOR Vulnerabilities With Laravel Authorization Policies',
                'body' => "Insecure Direct Object Reference (IDOR) is one of the most common security mistakes in beginner web apps. It happens when an application checks if a user is logged in, but forgets to check if they actually own the record they are trying to modify.\n\nFor example, if User B sends a DELETE request to /api/v1/posts/5â€”a post written by User Aâ€”the server must reject it with a 403 Forbidden response.\n\nIn Laravel, Policy classes make this check clean, reusable, and impossible to overlook across both web controllers and API endpoints.",
            ],
            [
                'user' => $amina,
                'category' => 'Culture',
                'status' => 'published',
                'title' => 'Why Writing Technical Articles Makes You a Better Developer',
                'body' => "You never truly understand a concept until you try to explain it to someone else in plain English. Writing short articles about bugs you fixed or tools you learned forces you to organize your thoughts clearly.\n\nBeyond helping your classmates, a public trail of technical writing becomes a living portfolio. When lecturers or future employers read your posts, they see not just that your code runs, but how you think through problems.",
            ],
            [
                'user' => $chidi,
                'category' => 'Technology',
                'status' => 'published',
                'title' => 'A Practical Guide to Testing API Endpoints With Postman',
                'body' => "Building a RESTful API is only half the jobâ€”proving that every status code works as expected is just as important.\n\nBefore submitting any backend project, test both the happy paths (200 OK, 201 Created) and the failure cases (401 Unauthorized without a token, 403 Forbidden as another user, and 422 Unprocessable Entity with missing fields).\n\nExporting your Postman collection into your repository's docs folder makes it effortless for anyone reviewing your work to verify every endpoint in seconds.",
            ],
            [
                'user' => $tunde,
                'category' => 'Campus Life',
                'status' => 'published',
                'title' => 'Inside Our Late-Night Study Sessions at the Engineering Lab',
                'body' => "There is a unique energy in the computer lab the week before project submissions. Half the room is debugging database migrations, someone is explaining Git branches on the whiteboard, and everyone is sharing coffee.\n\nThose collaborative moments are where real software engineering habits are formedâ€”learning to read error messages calmly, asking sharper questions, and helping a teammate trace a stubborn bug.",
            ],
            [
                'user' => $samuel,
                'category' => 'Design',
                'status' => 'published',
                'title' => 'Structuring Clean Blade Templates With Layout Inheritance',
                'body' => "Repeating the same navigation bar and footer across ten different HTML files is a maintenance nightmare. One small change to a menu link forces you to edit every single file.\n\nLaravel's Blade templating engine solves this with @extends, @section, and @yield. By keeping your shared shell inside layouts/app.blade.php, every page stays short, readable, and visually consistent.",
            ],
            [
                'user' => $samuel,
                'category' => 'Technology',
                'status' => 'draft',
                'title' => 'Upcoming Notes: Deploying Laravel Apps to Production (Draft)',
                'body' => "This is a private draft saved in my dashboard. Because its status is set to draft, it will never appear on the public homepage or in the public GET /api/v1/posts endpoint until I choose to publish it.",
            ],
        ];

        $sampleComments = [
            'This was super clear and easy to follow. Thanks for sharing!',
            'Great breakdownâ€”especially the part about keeping commits small and meaningful.',
            'I ran into this exact issue last week. Wish I had read this sooner!',
            'Really love the clean editorial layout on this platform.',
            'Solid explanation. This will definitely help during our code defense.',
            'Completely agree. Testing 401 and 403 responses in Postman saved me from a huge bug.',
        ];

        foreach ($articles as $index => $item) {
            $post = Post::create([
                'user_id' => $item['user']->id,
                'category_id' => $categories[$item['category']]->id,
                'title' => $item['title'],
                'slug' => Str::slug($item['title']),
                'body' => $item['body'],
                'status' => $item['status'],
                'published_at' => $item['status'] === 'published' ? now()->subDays(10 - $index) : null,
            ]);

            if ($post->status === 'published') {
                $commentCount = rand(2, 3);
                for ($i = 0; $i < $commentCount; $i++) {
                    Comment::create([
                        'post_id' => $post->id,
                        'user_id' => $users->random()->id,
                        'body' => $sampleComments[array_rand($sampleComments)],
                    ]);
                }
            }
        }
    }
}