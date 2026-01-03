<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        Author::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
        ]);
    }
}
