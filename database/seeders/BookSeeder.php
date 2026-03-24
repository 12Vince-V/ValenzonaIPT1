<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        $books = [
            [
                'isbn' => '978-0451524935',
                'title' => '1984',
                'author' => 'George Orwell',
                'publisher' => 'Signet Classic',
                'publication_year' => 1949,
                'description' => 'A dystopian social science fiction novel',
                'quantity' => 5,
            ],
            [
                'isbn' => '978-0061120084',
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'publisher' => 'Harper Perennial',
                'publication_year' => 1960,
                'description' => 'A classic of modern American literature',
                'quantity' => 3,
            ],
            [
                'isbn' => '978-0743273565',
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'publisher' => 'Scribner',
                'publication_year' => 1925,
                'description' => 'A novel about the American dream',
                'quantity' => 4,
            ],
            [
                'isbn' => '978-0544003415',
                'title' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'publisher' => 'Mariner Books',
                'publication_year' => 1937,
                'description' => 'A fantasy novel and children\'s book',
                'quantity' => 6,
            ],
            [
                'isbn' => '978-0618260300',
                'title' => 'The Fellowship of the Ring',
                'author' => 'J.R.R. Tolkien',
                'publisher' => 'Houghton Mifflin',
                'publication_year' => 1954,
                'description' => 'First volume of The Lord of the Rings',
                'quantity' => 3,
            ],
        ];

        foreach ($books as $bookData) {
            // Assign to a random category
            $bookData['category_id'] = $categories->random()->id;
            $bookData['available_quantity'] = $bookData['quantity'];
            
            Book::create($bookData);
        }
    }
}