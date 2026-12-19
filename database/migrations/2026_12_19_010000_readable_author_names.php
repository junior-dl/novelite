<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Show "H. P. Lovecraft" instead of Gutenberg's "Lovecraft, H. P. (Howard Phillips)". */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE VIEW novelite.book AS
SELECT b.id AS book_id,
  trim(both '-' from regexp_replace(lower(coalesce(b.title,'untitled')), '[^a-z0-9]+', '-', 'g')) || '-' || left(b.id::text, 8) AS slug,
  coalesce(b.title,'Untitled') AS title,
  coalesce((
    SELECT string_agg(CASE WHEN n LIKE '%,%' THEN trim(split_part(n, ',', 2)) || ' ' || trim(split_part(n, ',', 1)) ELSE n END, ', ')
    FROM (SELECT trim(regexp_replace(a->>'name', '\s*\(.*\)', '')) AS n
          FROM jsonb_array_elements(CASE WHEN jsonb_typeof(b.author)='array' THEN b.author ELSE '[]'::jsonb END) a) x
  ), 'Unknown') AS author,
  coalesce(b.summary[1], '') AS description,
  CASE b.source WHEN 'gutendex' THEN 'Project Gutenberg' ELSE b.source END AS publisher,
  NULL::date AS published_date,
  (SELECT count(*) FROM novelite.borrowed_book bb WHERE bb.book_id = b.id)::int AS times_borrowed,
  b.download_links->>'epub' AS book_file_path,
  coalesce(b.cover_url, 'book-cover-placeholder.png') AS cover_file_path,
  'EPUB'::text AS format,
  coalesce(b.language[1], 'en') AS language,
  b.subjects, b.download_count
FROM public.books_cache b;
SQL);
    }

    public function down(): void
    {
        // Previous view only differed in the author column; leaving the readable version in place is harmless.
    }
};
