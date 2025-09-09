<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Ante Antić',
        //     'email' => 'ante@ante.com',
        //     'password' => bcrypt('1234')
        // ]);

        // Book::factory()->create([
          
        // ]);

        DB::table('books')->insert([
          'author' => 'Ante Antić',
          'title' => 'Preobraženje',
          'year' => 2000,
          'user_id' => 2
        ]);
    }
}
