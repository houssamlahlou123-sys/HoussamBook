<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Profile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::query()->updateOrCreate(
            
            [
                'content' => 'Test Test'],[
                'title' => 'title test',
                'image' => 'PostTest.png',
                'user_id' => Profile::first()->id,
                
            ],
        );
    }
}
