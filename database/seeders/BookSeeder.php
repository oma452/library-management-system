<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            // Fiction
            [
                'isbn' => '978-0-06-112008-4',
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'category' => 'Fiction',
                'publisher' => 'Harper Perennial Modern Classics',
                'publication_year' => 2006,
                'rack_number' => 'A-101',
                'total_quantity' => 5,
                'description' => 'A gripping tale of racial injustice and childhood innocence.',
            ],
            [
                'isbn' => '978-0-7432-7356-5',
                'title' => '1984',
                'author' => 'George Orwell',
                'category' => 'Fiction',
                'publisher' => 'Signet Classic',
                'publication_year' => 1950,
                'rack_number' => 'A-102',
                'total_quantity' => 4,
                'description' => 'A dystopian social science fiction novel.',
            ],
            [
                'isbn' => '978-0-316-76948-0',
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'category' => 'Fiction',
                'publisher' => 'Little, Brown and Company',
                'publication_year' => 1951,
                'rack_number' => 'A-103',
                'total_quantity' => 3,
                'description' => 'The story of teenage rebellion and alienation.',
            ],

            // Science Fiction
            [
                'isbn' => '978-0-441-17271-9',
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'category' => 'Science Fiction',
                'publisher' => 'Ace',
                'publication_year' => 1965,
                'rack_number' => 'B-201',
                'total_quantity' => 6,
                'description' => 'Epic science fiction novel set in the distant future.',
            ],
            [
                'isbn' => '978-0-553-29337-0',
                'title' => 'Foundation',
                'author' => 'Isaac Asimov',
                'category' => 'Science Fiction',
                'publisher' => 'Bantam Spectra',
                'publication_year' => 1951,
                'rack_number' => 'B-202',
                'total_quantity' => 4,
                'description' => 'First book in the Foundation series.',
            ],

            // Mystery
            [
                'isbn' => '978-0-06-207348-8',
                'title' => 'The Girl with the Dragon Tattoo',
                'author' => 'Stieg Larsson',
                'category' => 'Mystery',
                'publisher' => 'Vintage Crime',
                'publication_year' => 2008,
                'rack_number' => 'C-301',
                'total_quantity' => 5,
                'description' => 'A gripping mystery thriller.',
            ],
            [
                'isbn' => '978-0-307-58837-1',
                'title' => 'Gone Girl',
                'author' => 'Gillian Flynn',
                'category' => 'Mystery',
                'publisher' => 'Crown Publishing',
                'publication_year' => 2012,
                'rack_number' => 'C-302',
                'total_quantity' => 4,
                'description' => 'A psychological thriller about a marriage gone wrong.',
            ],

            // Non-Fiction
            [
                'isbn' => '978-1-4516-7381-0',
                'title' => 'Steve Jobs',
                'author' => 'Walter Isaacson',
                'category' => 'Biography',
                'publisher' => 'Simon & Schuster',
                'publication_year' => 2011,
                'rack_number' => 'D-401',
                'total_quantity' => 3,
                'description' => 'Biography of Apple co-founder Steve Jobs.',
            ],
            [
                'isbn' => '978-0-7432-7357-2',
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'category' => 'History',
                'publisher' => 'Harper',
                'publication_year' => 2015,
                'rack_number' => 'D-402',
                'total_quantity' => 5,
                'description' => 'A brief history of humankind.',
            ],
            [
                'isbn' => '978-0-06-231609-7',
                'title' => 'Educated',
                'author' => 'Tara Westover',
                'category' => 'Memoir',
                'publisher' => 'Random House',
                'publication_year' => 2018,
                'rack_number' => 'D-403',
                'total_quantity' => 4,
                'description' => 'A memoir about a woman who grows up in a survivalist family.',
            ],

            // Programming
            [
                'isbn' => '978-0-13-468599-1',
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'category' => 'Programming',
                'publisher' => 'Prentice Hall',
                'publication_year' => 2008,
                'rack_number' => 'E-501',
                'total_quantity' => 6,
                'description' => 'A handbook of agile software craftsmanship.',
            ],
            [
                'isbn' => '978-0-13-235088-4',
                'title' => 'The Clean Coder',
                'author' => 'Robert C. Martin',
                'category' => 'Programming',
                'publisher' => 'Prentice Hall',
                'publication_year' => 2011,
                'rack_number' => 'E-502',
                'total_quantity' => 5,
                'description' => 'A code of conduct for professional programmers.',
            ],
            [
                'isbn' => '978-0-201-63361-0',
                'title' => 'Design Patterns',
                'author' => 'Gang of Four',
                'category' => 'Programming',
                'publisher' => 'Addison-Wesley',
                'publication_year' => 1994,
                'rack_number' => 'E-503',
                'total_quantity' => 4,
                'description' => 'Elements of reusable object-oriented software.',
            ],

            // Self-Help
            [
                'isbn' => '978-1-59184-283-5',
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category' => 'Self-Help',
                'publisher' => 'Avery',
                'publication_year' => 2018,
                'rack_number' => 'F-601',
                'total_quantity' => 7,
                'description' => 'An easy and proven way to build good habits and break bad ones.',
            ],
            [
                'isbn' => '978-1-5011-2430-5',
                'title' => 'The 7 Habits of Highly Effective People',
                'author' => 'Stephen R. Covey',
                'category' => 'Self-Help',
                'publisher' => 'Free Press',
                'publication_year' => 1989,
                'rack_number' => 'F-602',
                'total_quantity' => 5,
                'description' => 'Powerful lessons in personal change.',
            ],
        ];

        foreach ($books as $bookData) {
            $bookData['available_quantity'] = $bookData['total_quantity'];
            Book::create($bookData);
        }

        $this->command->info('Created ' . count($books) . ' books');
    }
}
