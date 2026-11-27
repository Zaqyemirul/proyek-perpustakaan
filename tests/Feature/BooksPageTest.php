<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BooksPageTest extends TestCase
{
    use RefreshDatabase; // Ini sangat penting!

    /**
     * Tes untuk memastikan halaman daftar buku bisa diakses
     * dan menampilkan data dengan benar.
     *
     * @return void
     */
    public function test_the_books_index_page_is_displayed_correctly(): void
    {
        // 1. Arrange (Persiapan)
        // Kita buat satu data buku palsu menggunakan factory
        $book = Book::factory()->create([
            'title' => 'Buku Ujicoba Keren'
        ]);

        // 2. Act (Aksi)
        // Kita simulasikan membuka URL /books
        $response = $this->get('/books');

        // 3. Assert (Penegasan)
        // Kita periksa beberapa hal:
        // a. Apakah halaman merespons dengan status 200 (OK)
        $response->assertStatus(200);

        // b. Apakah di halaman ada tulisan judul buku yang kita buat tadi
        $response->assertSee('Buku Ujicoba Keren');
    }
}