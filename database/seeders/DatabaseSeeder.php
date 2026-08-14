<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default Users for 3 Roles
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@library.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'phone' => '+855 12 345 678',
        ]);

        $librarian1 = User::create([
            'name' => 'Sophea Chan (Senior Librarian)',
            'email' => 'librarian@library.com',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'is_active' => true,
            'phone' => '+855 16 987 654',
        ]);

        $librarian2 = User::create([
            'name' => 'Vannak Heng (Assistant Librarian)',
            'email' => 'librarian2@library.com',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'is_active' => true,
            'phone' => '+855 92 111 222',
        ]);

        $studentMain = User::create([
            'name' => 'Kany Lyhour',
            'email' => 'student@library.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => 'CS-2024-001',
            'is_active' => true,
            'phone' => '+855 77 333 444',
        ]);

        $student2 = User::create([
            'name' => 'Dara Sok',
            'email' => 'dara@student.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => 'CS-2024-002',
            'is_active' => true,
            'phone' => '+855 88 555 666',
        ]);

        // 2. Create Categories
        $categoriesData = [
            [
                'name' => 'Computer Science & Programming',
                'slug' => 'computer-science-programming',
                'description' => 'Books covering core algorithms, web development, PHP, Laravel, and software craftsmanship.',
            ],
            [
                'name' => 'Software Engineering & Systems',
                'slug' => 'software-engineering-systems',
                'description' => 'System architecture, clean code, DevOps, database design, and cloud engineering.',
            ],
            [
                'name' => 'Data Science & Artificial Intelligence',
                'slug' => 'data-science-artificial-intelligence',
                'description' => 'Machine learning, neural networks, Python data tools, and AI foundation principles.',
            ],
            [
                'name' => 'Cyber Security & Networks',
                'slug' => 'cyber-security-networks',
                'description' => 'Network protocols, ethical hacking, cryptography, and information assurance.',
            ],
            [
                'name' => 'Mathematics & Logic',
                'slug' => 'mathematics-logic',
                'description' => 'Discrete mathematics, linear algebra, logic gates, and theoretical computer science.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cData) {
            $categories[$cData['slug']] = Category::create($cData);
        }

        // 3. Create Books
        $booksData = [
            [
                'category_id' => $categories['computer-science-programming']->id,
                'title' => 'Laravel Up & Running: A Framework for Building Modern PHP Apps',
                'author' => 'Matt Stauffer',
                'isbn' => '978-1492041214',
                'quantity' => 5,
                'available_quantity' => 3,
                'description' => 'Comprehensive guide to mastering the Laravel web application framework for modern web developers.',
            ],
            [
                'category_id' => $categories['computer-science-programming']->id,
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin',
                'isbn' => '978-0132350884',
                'quantity' => 4,
                'available_quantity' => 2,
                'description' => 'Even bad code can function. But if code isn\'t clean, it can bring a development organization to its knees.',
            ],
            [
                'category_id' => $categories['software-engineering-systems']->id,
                'title' => 'Designing Data-Intensive Applications',
                'author' => 'Martin Kleppmann',
                'isbn' => '978-1449373320',
                'quantity' => 3,
                'available_quantity' => 2,
                'description' => 'The definitive guide to data systems architecture, scalability, reliability, and maintainability.',
            ],
            [
                'category_id' => $categories['data-science-artificial-intelligence']->id,
                'title' => 'Deep Learning with Python',
                'author' => 'François Chollet',
                'isbn' => '978-1617294433',
                'quantity' => 4,
                'available_quantity' => 4,
                'description' => 'Introduces the field of deep learning using Python and the powerful Keras library by the creator of Keras.',
            ],
            [
                'category_id' => $categories['cyber-security-networks']->id,
                'title' => 'Computer Networking: A Top-Down Approach',
                'author' => 'James Kurose & Keith Ross',
                'isbn' => '978-0133594140',
                'quantity' => 6,
                'available_quantity' => 5,
                'description' => 'Classic textbook focusing on the Internet and fundamental networking protocol layers.',
            ],
            [
                'category_id' => $categories['mathematics-logic']->id,
                'title' => 'Introduction to Algorithms (4th Edition)',
                'author' => 'Thomas H. Cormen, Charles E. Leiserson',
                'isbn' => '978-0262046305',
                'quantity' => 5,
                'available_quantity' => 4,
                'description' => 'The leading textbook on computer algorithms, covering dynamic programming, graph algorithms, and data structures.',
            ],
        ];

        $books = [];
        foreach ($booksData as $bData) {
            $books[] = Book::create($bData);
        }

        // 4. Create Sample Borrowing Records
        // Record 1: Returned normally
        Borrowing::create([
            'user_id' => $studentMain->id,
            'book_id' => $books[0]->id,
            'borrowed_at' => now()->subDays(14),
            'due_at' => now()->subDays(7),
            'returned_at' => now()->subDays(7),
            'status' => 'returned',
            'fine_amount' => 0.00,
            'payment_status' => 'paid',
            'approved_by' => $librarian1->id,
        ]);

        // Record 2: Currently Approved & Active
        Borrowing::create([
            'user_id' => $studentMain->id,
            'book_id' => $books[1]->id,
            'borrowed_at' => now()->subDays(3),
            'due_at' => now()->addDays(4),
            'returned_at' => null,
            'status' => 'approved',
            'fine_amount' => 0.00,
            'payment_status' => 'unpaid',
            'approved_by' => $librarian1->id,
        ]);

        // Record 3: Overdue with Fine (Unpaid - for testing PayWay)
        $overdueBorrowing = Borrowing::create([
            'user_id' => $studentMain->id,
            'book_id' => $books[2]->id,
            'borrowed_at' => now()->subDays(10),
            'due_at' => now()->subDays(3),
            'returned_at' => null,
            'status' => 'approved',
            'fine_amount' => 0.00,
            'payment_status' => 'paid',
            'approved_by' => $librarian2->id,
        ]);

        // Record 4: Pending approval
        Borrowing::create([
            'user_id' => $student2->id,
            'book_id' => $books[0]->id,
            'borrowed_at' => null,
            'due_at' => null,
            'returned_at' => null,
            'status' => 'pending',
            'fine_amount' => 0.00,
            'payment_status' => 'unpaid',
            'approved_by' => null,
        ]);
    }
}
