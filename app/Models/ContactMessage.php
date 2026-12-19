<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $table = 'contact_messages';

    protected $fillable = ['name', 'email', 'subject', 'message', 'user_id'];

    protected $casts = ['handled_at' => 'datetime'];

    public function getIsHandledAttribute(): bool
    {
        return $this->handled_at !== null;
    }
}
