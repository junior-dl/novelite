<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Genre matching: whole-word keyword lists per subject instead of a loose substring match,
 * and art/design genres only match the main heading (so "Tunnels -- Design and construction"
 * doesn't land in Design).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
ALTER TABLE novelite.subject_category ADD COLUMN keywords text[] NOT NULL DEFAULT '{}';
ALTER TABLE novelite.subject_category ADD COLUMN heading_only boolean NOT NULL DEFAULT false;
UPDATE novelite.subject_category SET keywords = ARRAY[subject_name];
UPDATE novelite.subject_category s SET keywords = v.k FROM (VALUES
  ('fantasy', ARRAY['Fantasy','Fantasy fiction','Fairy tales','Dragons -- Fiction','Magic -- Fiction']),
  ('historical-fiction', ARRAY['Historical fiction','History -- Fiction']),
  ('horror', ARRAY['Horror','Horror tales','Ghost stories','Supernatural']),
  ('humor', ARRAY['Humor','Humorous stories','Wit and humor','Satire']),
  ('mystery', ARRAY['Mystery','Detective and mystery stories','Detectives']),
  ('science-fiction', ARRAY['Science fiction']),
  ('romance', ARRAY['Romance','Love stories']),
  ('short-stories', ARRAY['Short stories']),
  ('poetry', ARRAY['Poetry','Poems']),
  ('plays', ARRAY['Drama','Plays','Tragedies','Comedies']),
  ('thriller', ARRAY['Thriller','Adventure stories','Suspense']),
  ('young-adult', ARRAY['Juvenile fiction','Young adult']),
  ('design', ARRAY['Design','Decoration and ornament']),
  ('kids-book', ARRAY['Juvenile literature','Children''s stories']),
  ('world-war-2', ARRAY['World War, 1939-1945']),
  ('kings-and-rulers', ARRAY['Kings and rulers','Queens']),
  ('autobiographies', ARRAY['Autobiography','Autobiographies','Biography']),
  ('art-history', ARRAY['Art -- History','Art history']),
  ('world-history', ARRAY['World history','History, Ancient','History, Modern'])
) v(slug, k) WHERE s.slug = v.slug;
UPDATE novelite.subject_category SET heading_only = true
  WHERE slug IN ('design','architecture','music','painting','photography','film','dance','fashion');
DROP VIEW IF EXISTS novelite.book_related_subjects;
-- Materialized: regex matching is too slow to run per request. Refresh with `php artisan novelite:refresh-subjects`.
CREATE MATERIALIZED VIEW novelite.book_related_subjects AS
SELECT row_number() OVER () AS id, b.id AS book_id, sc.subject_cat_id
FROM public.books_cache b
JOIN novelite.subject_category sc ON EXISTS (
  SELECT 1
  FROM jsonb_array_elements_text(CASE WHEN jsonb_typeof(b.subjects) = 'array' THEN b.subjects ELSE '[]'::jsonb END) subj,
       unnest(sc.keywords) kw
  WHERE (CASE WHEN sc.heading_only THEN split_part(subj, ' -- ', 1) ELSE subj END)
        ~* ('(^|[^[:alnum:]])' || regexp_replace(kw, '([.^$*+?()\[\]{}|\\-])', '\\\1', 'g') || '($|[^[:alnum:]])')
);
CREATE UNIQUE INDEX book_related_subjects_pk ON novelite.book_related_subjects (book_id, subject_cat_id);
CREATE INDEX book_related_subjects_subject_idx ON novelite.book_related_subjects (subject_cat_id);
SQL);
    }

    public function down(): void
    {
        DB::unprepared(<<<'SQL'
DROP MATERIALIZED VIEW IF EXISTS novelite.book_related_subjects;
CREATE VIEW novelite.book_related_subjects AS
SELECT row_number() OVER () AS id, b.id AS book_id, sc.subject_cat_id
FROM public.books_cache b JOIN novelite.subject_category sc
  ON b.subjects::text ILIKE '%' || sc.subject_name || '%';
ALTER TABLE novelite.subject_category DROP COLUMN heading_only;
ALTER TABLE novelite.subject_category DROP COLUMN keywords;
SQL);
    }
};
