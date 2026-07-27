<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // إنشاء التاجات
        Tag::factory(10)->create();

        // إنشاء المستخدمين والبوستات
        User::factory(5)
            ->has(Post::factory()->count(3))
            ->create();

        // ربط كل بوست بتاجين أو ثلاثة
        Post::all()->each(function ($post) {
            $post->tags()->attach(
                Tag::inRandomOrder()
                    ->take(rand(2, 3))
                    ->pluck('id')
            );
        });
    }
}
