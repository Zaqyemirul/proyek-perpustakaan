<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'author',
        'published_year',
        'stock',
        'status',
        'publisher_id',
    ];

    public function isOldBook(): bool
    {
        return $this->published_year < 2000;
    }

    // Sebuah buku bisa memiliki banyak catatan peminjaman
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }
}
