<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectCategory extends Model
{
    protected $table = 'subject_category';
    protected $primaryKey = 'subject_cat_id';

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_related_subjects', 'subject_cat_id', 'book_id');
    }
}
