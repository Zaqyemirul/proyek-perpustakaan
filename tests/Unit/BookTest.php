<?php

namespace Tests\Unit;

use App\Models\Book;
use PHPUnit\Framework\TestCase;

class BookTest extends TestCase
{
    /**
     * Tes untuk memastikan buku dari sebelum tahun 2000
     * dianggap sebagai buku lawas.
     */
    public function test_a_book_from_before_2000_is_considered_an_old_book(): void
    {
        // Arrange: Buat objek buku secara manual di memori (tidak ke database)
        $book = new Book(['published_year' => 1999]);

        // Assert: Tegaskan bahwa method isOldBook() mengembalikan true
        $this->assertTrue($book->isOldBook());
    }

    /**
     * Tes untuk memastikan buku dari tahun 2000 atau setelahnya
     * tidak dianggap sebagai buku lawas.
     */
    public function test_a_book_from_2000_or_after_is_not_an_old_book(): void
    {
        // Arrange
        $book = new Book(['published_year' => 2005]);

        // Assert
        $this->assertFalse($book->isOldBook());
    }
}