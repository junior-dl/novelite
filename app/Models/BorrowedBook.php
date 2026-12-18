<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class BorrowedBook extends Model
{
    use HasFactory;

    protected $table = 'borrowed_book';
    protected $primaryKey = 'borrowed_book_id';
    public $timestamps = false;


    protected $fillable = [
        'book_id',
        'user_id',
        'date_borrowed',
    ];


    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id', 'book_id');
    }
}
