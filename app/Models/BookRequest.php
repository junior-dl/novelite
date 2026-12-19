<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookRequest extends Model
{
    protected $fillable = ['title', 'author', 'genre', 'email', 'info'];

    protected $casts = ['handled_at' => 'datetime'];

    public function getIsHandledAttribute(): bool
    {
        return $this->handled_at !== null;
    }
}
