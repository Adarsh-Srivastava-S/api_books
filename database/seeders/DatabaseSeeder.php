<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Create sample books
        $books = [
            ['title' => 'Clean Code',            'author' => 'Robert C. Martin',  'price' => 35.99, 'published_date' => '2008-08-01'],
            ['title' => 'The Pragmatic Programmer','author' => 'Andrew Hunt',      'price' => 42.50, 'published_date' => '1999-10-20'],
            ['title' => 'Design Patterns',        'author' => 'Gang of Four',      'price' => 55.00, 'published_date' => '1994-11-10'],
            ['title' => 'Laravel: Up & Running',  'author' => 'Matt Stauffer',     'price' => 49.99, 'published_date' => '2019-03-05'],
            ['title' => 'PHP Objects, Patterns',  'author' => 'Matt Zandstra',     'price' => 38.00, 'published_date' => '2016-06-15'],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
