<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        \App\Models\Post::create(
        [
            'title' => 'タイトル1',
            'body' => '本文1',
            'user_id' => 1,
        ]);
    }
}
