<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Collection_Page extends Model
{
    use HasFactory;

    protected $table = 'subject_category';
    protected $primaryKey = 'subject_cat_id';
    public $timestamps = false;

    protected $fillable = ['subject_name', 'subject_cat_id', 'slug'];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(
            Book::class,
            'book_related_subjects',
            'subject_cat_id',
            'book_id'
        );
    }
}
