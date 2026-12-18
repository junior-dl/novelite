<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ToReadList extends Model
{
    use HasFactory;

    protected $table = 'to_read_list';
    protected $primaryKey = 'read_list_id';
    public $timestamps = false;

    protected $fillable = [
        'read_list_id',
        'book_id',
        'user_id',
        'date_added',
    ];


    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id', 'book_id');
    }
}
