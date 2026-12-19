<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Collection_Page;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $table = 'book';
    protected $primaryKey = 'book_id';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    // Read-only view over Bookverse's public.books_cache (see migration).

    protected $fillable = [
        'title',
        'author',
        'description',
        'publisher',
        'published_date',
        'times_borrowed',
        'book_file_path',
        'cover_file_path',
        'format',
        'language',
    ];

    protected $casts = [
        'published_date' => 'date',
        'subjects' => 'array',
        'is_available' => 'boolean',
        // Add other casting rules
    ];


    // In your App\Models\Book.php

    public function collectionPage()
    {
        return $this->belongsTo(Collection_Page::class, 'collection_page_id', 'id', 'collection_pages');
    }


    /**
     * The entities that are related to Book.
     */
    public function relatedSubjects(): BelongsToMany
    {
        return $this->belongsToMany(
            Collection_Page::class,
            'book_related_subjects',
            'book_id',
            'subject_cat_id'
        );
    }

    public function subjectCategories() // This is the relationship method
    {
        return $this->belongsToMany(SubjectCategory::class, 'book_related_subjects', 'book_id', 'subject_cat_id');
    }
    /** Gutenberg titles pack series/subtitles in; show the part before the first ":" or ";". */
    public function getMainTitleAttribute(): string
    {
        return trim(preg_split('/\s*[:;]\s+/', $this->title ?? '', 2)[0]);
    }

    public function getSubtitleAttribute(): ?string
    {
        $parts = preg_split('/\s*[:;]\s+/', $this->title ?? '', 2);
        return isset($parts[1]) ? trim($parts[1]) : null;
    }

    public function getLanguageNameAttribute(): string
    {
        $names = ['en' => 'English', 'fr' => 'French', 'de' => 'German', 'es' => 'Spanish', 'it' => 'Italian',
                  'pt' => 'Portuguese', 'nl' => 'Dutch', 'fi' => 'Finnish', 'sv' => 'Swedish', 'la' => 'Latin',
                  'zh' => 'Chinese', 'ja' => 'Japanese', 'ru' => 'Russian', 'el' => 'Greek', 'tl' => 'Tagalog', 'eo' => 'Esperanto', 'pl' => 'Polish', 'da' => 'Danish', 'hu' => 'Hungarian', 'cy' => 'Welsh'];
        return $names[$this->language] ?? strtoupper((string) $this->language);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'book_id', 'book_id');
    }



    // public function reviews()
    // {
    //     return $this->hasMany(Review::class);
    // }

    // You can add other relationship methods here
}
