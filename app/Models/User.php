<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\Rule;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'profile_picture_path',
        'times_borrowed',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_admin' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'user_id', 'user_id');
    }

    /** Null when the user still has a placeholder picture (show their initial instead). */
    public function getAvatarUrlAttribute(): ?string
    {
        $p = (string) $this->profile_picture_path;
        if ($p === '' || str_contains($p, 'placehold.co') || str_contains($p, 'sample_pp')) {
            return null;
        }
        return filter_var($p, FILTER_VALIDATE_URL) ? $p : asset($p);
    }

    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr((string) $this->username, 0, 1)) ?: '?';
    }



    public function toReadList()
    {
        return $this->hasMany(ToReadList::class, 'user_id', 'user_id')->with('book.subjectCategories');
    }

    public function borrowedBooks()
    {
        return $this->hasMany(BorrowedBook::class, 'user_id', 'user_id')->with('book.subjectCategories');
    }

    // Optionally, add a method to get the combined list of to-read and borrowed books with subject categories
    public function getBooksWithSubjects()
    {
        // Fetch both borrowed and to-read books with their subject categories
        $borrowedBooks = $this->borrowedBooks()->get();
        $toReadList = $this->toReadList()->get();

        // Combine both collections
        $allBooks = $borrowedBooks->merge($toReadList);

        return $allBooks;
    }

    public function subjects()
    {
        return $this->belongsToMany(SubjectCategory::class, 'book_related_subjects');
    }
}
