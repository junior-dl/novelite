<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Books_Page extends Model
{
    use HasFactory;

    protected $table = 'book'; // Ensure this matches your actual table name
    protected $primaryKey = 'book_id';
    public $timestamps = false;

    public function subject()
    {
        return $this->belongsTo(Collection_Page::class, 'subject_type_id', 'subject_cat_id');
    }
}
