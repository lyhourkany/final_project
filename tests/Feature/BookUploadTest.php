<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookUploadTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;
    protected User $admin;
    protected User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Software Engineering',
            'slug' => 'software-engineering',
            'description' => 'Books about software design patterns and practices',
        ]);

        $this->admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin_test@library.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->student = User::create([
            'name' => 'Student User',
            'email' => 'student_test@library.com',
            'password' => bcrypt('password'),
            'role' => 'student',
            'student_id' => 'CS-TEST-001',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_access_book_create_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('books.create'));

        $response->assertStatus(200);
        $response->assertSee('Upload New Book Entry');
    }

    public function test_admin_can_access_book_create_with_selected_category(): void
    {
        $response = $this->actingAs($this->admin)->get(route('books.create', ['category_id' => $this->category->id]));

        $response->assertStatus(200);
        $response->assertSee('value="' . $this->category->id . '" selected', false);
    }

    public function test_admin_can_upload_new_book_with_cover_image(): void
    {
        Storage::fake('public');

        $coverFile = UploadedFile::fake()->image('clean_architecture.jpg', 600, 800);

        $postData = [
            'category_id' => $this->category->id,
            'title' => 'Clean Architecture',
            'author' => 'Robert C. Martin',
            'isbn' => '978-0134494166',
            'quantity' => 10,
            'description' => 'A Craftsman\'s Guide to Software Structure and Design.',
            'cover_image' => $coverFile,
        ];

        $response = $this->actingAs($this->admin)->post(route('books.store'), $postData);

        $response->assertRedirect(route('books.index'));
        $response->assertSessionHas('success', 'Book created successfully.');

        $this->assertDatabaseHas('books', [
            'category_id' => $this->category->id,
            'title' => 'Clean Architecture',
            'author' => 'Robert C. Martin',
            'isbn' => '978-0134494166',
            'quantity' => 10,
            'available_quantity' => 10,
        ]);

        $book = Book::where('isbn', '978-0134494166')->first();
        $this->assertNotNull($book->cover_image);
        Storage::disk('public')->assertExists($book->cover_image);
    }

    public function test_uploading_book_requires_unique_isbn(): void
    {
        Book::create([
            'category_id' => $this->category->id,
            'title' => 'Existing Book',
            'author' => 'Author X',
            'isbn' => '978-1111111111',
            'quantity' => 5,
            'available_quantity' => 5,
        ]);

        $response = $this->actingAs($this->admin)->post(route('books.store'), [
            'category_id' => $this->category->id,
            'title' => 'New Duplicate Book',
            'author' => 'Author Y',
            'isbn' => '978-1111111111',
            'quantity' => 3,
        ]);

        $response->assertSessionHasErrors(['isbn']);
    }

    public function test_student_cannot_access_or_upload_books(): void
    {
        $responseCreate = $this->actingAs($this->student)->get(route('books.create'));
        $responseCreate->assertStatus(403);

        $responseStore = $this->actingAs($this->student)->post(route('books.store'), [
            'category_id' => $this->category->id,
            'title' => 'Unauthorized Upload Attempt',
            'author' => 'Hacker',
            'isbn' => '978-9999999999',
            'quantity' => 1,
        ]);
        $responseStore->assertStatus(403);
    }
}
