<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Novelite lives in the Bookverse Neon database under its own `novelite` schema.
 * Books are read from Bookverse's public.books_cache through the novelite.book view.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE SCHEMA IF NOT EXISTS novelite;
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.users (
  user_id bigserial PRIMARY KEY, username text NOT NULL, email text NOT NULL UNIQUE,
  email_verified_at timestamptz, password text NOT NULL, remember_token text,
  times_borrowed int NOT NULL DEFAULT 0, profile_picture_path text NOT NULL DEFAULT 'imgSaves/sample_pp.jpg',
  created_at timestamptz, updated_at timestamptz);
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.password_reset_tokens (email text PRIMARY KEY, token text NOT NULL, created_at timestamptz);
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.sessions (id text PRIMARY KEY, user_id bigint, ip_address varchar(45), user_agent text, payload text NOT NULL, last_activity int NOT NULL);
SQL);
        DB::unprepared(<<<'SQL'
CREATE INDEX ON novelite.sessions(user_id); CREATE INDEX ON novelite.sessions(last_activity);
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.cache (key text PRIMARY KEY, value text NOT NULL, expiration int NOT NULL);
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.cache_locks (key text PRIMARY KEY, owner text NOT NULL, expiration int NOT NULL);
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.jobs (id bigserial PRIMARY KEY, queue text NOT NULL, payload text NOT NULL, attempts smallint NOT NULL, reserved_at int, available_at int NOT NULL, created_at int NOT NULL);
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.job_batches (id text PRIMARY KEY, name text NOT NULL, total_jobs int NOT NULL, pending_jobs int NOT NULL, failed_jobs int NOT NULL, failed_job_ids text NOT NULL, options text, cancelled_at int, created_at int NOT NULL, finished_at int);
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.failed_jobs (id bigserial PRIMARY KEY, uuid text UNIQUE NOT NULL, connection text NOT NULL, queue text NOT NULL, payload text NOT NULL, exception text NOT NULL, failed_at timestamptz NOT NULL DEFAULT now());
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.subject_category (subject_cat_id serial PRIMARY KEY, subject_name text NOT NULL, slug text NOT NULL UNIQUE, category varchar(50) NOT NULL DEFAULT '');
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.borrowed_book (borrowed_book_id bigserial PRIMARY KEY, date_borrowed date NOT NULL DEFAULT current_date,
  book_id uuid NOT NULL REFERENCES public.books_cache(id) ON DELETE CASCADE, user_id bigint NOT NULL REFERENCES novelite.users(user_id) ON DELETE CASCADE);
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.to_read_list (read_list_id bigserial PRIMARY KEY, date_added date NOT NULL DEFAULT current_date,
  book_id uuid NOT NULL REFERENCES public.books_cache(id) ON DELETE CASCADE, user_id bigint NOT NULL REFERENCES novelite.users(user_id) ON DELETE CASCADE,
  UNIQUE (book_id, user_id));
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.book_review (review_id bigserial PRIMARY KEY, rating_score int NOT NULL CHECK (rating_score BETWEEN 1 AND 5), review_text text NOT NULL,
  book_id uuid NOT NULL REFERENCES public.books_cache(id) ON DELETE CASCADE, user_id bigint NOT NULL REFERENCES novelite.users(user_id) ON DELETE CASCADE,
  created_at timestamptz NOT NULL DEFAULT now(), updated_at timestamptz NOT NULL DEFAULT now());
SQL);
        DB::unprepared(<<<'SQL'
CREATE TABLE novelite.book_requests (id bigserial PRIMARY KEY, title text NOT NULL, author text NOT NULL, genre text NOT NULL, email text NOT NULL, info text, created_at timestamptz, updated_at timestamptz);
SQL);
        DB::unprepared(<<<'SQL'
CREATE INDEX ON novelite.borrowed_book(user_id); CREATE INDEX ON novelite.borrowed_book(book_id);
SQL);
        DB::unprepared(<<<'SQL'
CREATE INDEX ON novelite.to_read_list(user_id); CREATE INDEX ON novelite.book_review(book_id);
SQL);
        DB::unprepared(<<<'SQL'
CREATE VIEW novelite.book AS
SELECT b.id AS book_id,
  trim(both '-' from regexp_replace(lower(coalesce(b.title,'untitled')), '[^a-z0-9]+', '-', 'g')) || '-' || left(b.id::text, 8) AS slug,
  coalesce(b.title,'Untitled') AS title,
  coalesce((SELECT string_agg(a->>'name', ', ') FROM jsonb_array_elements(CASE WHEN jsonb_typeof(b.author)='array' THEN b.author ELSE '[]'::jsonb END) a), 'Unknown') AS author,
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
        DB::unprepared(<<<'SQL'
CREATE VIEW novelite.book_related_subjects AS
SELECT row_number() OVER () AS id, b.id AS book_id, sc.subject_cat_id
FROM public.books_cache b JOIN novelite.subject_category sc
  ON b.subjects::text ILIKE '%' || sc.subject_name || '%';
SQL);
        DB::unprepared(<<<'SQL'
INSERT INTO novelite.subject_category (subject_cat_id, subject_name, slug, category) VALUES
(1, 'Architecture', 'architecture', 'arts'),
(2, 'Art Instruction', 'art-instruction', 'arts'),
(3, 'Art History', 'art-history', 'arts'),
(4, 'Dance', 'dance', 'arts'),
(5, 'Design', 'design', 'arts'),
(6, 'Fashion', 'fashion', 'arts'),
(7, 'Film', 'film', 'arts'),
(8, 'Graphic Design', 'graphic-design', 'arts'),
(9, 'Music', 'music', 'arts'),
(10, 'Music Theory', 'music-theory', 'arts'),
(11, 'Painting', 'painting', 'arts'),
(12, 'Photography', 'photography', 'arts'),
(13, 'Fantasy', 'fantasy', 'fiction'),
(14, 'Historical Fiction', 'historical-fiction', 'fiction'),
(15, 'Horror', 'horror', 'fiction'),
(16, 'Humor', 'humor', 'fiction'),
(17, 'Magic', 'magic', 'fiction'),
(18, 'Mystery', 'mystery', 'fiction'),
(19, 'Plays', 'plays', 'fiction'),
(20, 'Poetry', 'poetry', 'fiction'),
(21, 'Romance', 'romance', 'fiction'),
(22, 'Science Fiction', 'science-fiction', 'fiction'),
(23, 'Short Stories', 'short-stories', 'fiction'),
(24, 'Thriller', 'thriller', 'fiction'),
(25, 'Young Adult', 'young-adult', 'fiction'),
(26, 'Anthropology', 'anthropology', ''),
(27, 'Astronomy', 'astronomy', ''),
(28, 'Biology', 'biology', ''),
(29, 'Biochemistry', 'biochemistry', ''),
(30, 'Botany', 'botany', ''),
(31, 'Chemistry', 'chemistry', ''),
(32, 'Computer Science', 'computer-science', ''),
(33, 'Earth Science', 'earth-science', ''),
(34, 'Ecology', 'ecology', ''),
(35, 'Environmental Science', 'environmental-science', ''),
(36, 'Geology', 'geology', ''),
(37, 'Genetics', 'genetics', ''),
(38, 'Meteorology', 'meteorology', ''),
(39, 'Physics', 'physics', ''),
(40, 'Psychology', 'psychology', ''),
(41, 'Medicine', 'medicine', ''),
(42, 'Microbiology', 'microbiology', ''),
(43, 'Mathematics', 'mathematics', ''),
(44, 'Management', 'management', ''),
(45, 'Entrepreneurship', 'entrepreneurship', ''),
(46, 'Business Economics', 'business-economics', ''),
(47, 'Business Success', 'business-success', ''),
(48, 'Finance', 'finance', ''),
(49, 'Ancient Civilization', 'ancient-civilization', ''),
(50, 'Archaeology', 'archaeology', ''),
(51, 'Anthropology', 'anthropology-history', ''),
(52, 'World History', 'world-history', ''),
(53, 'Social Life and Customs', 'social-life-and-customs', ''),
(54, 'Cooking', 'cooking', ''),
(55, 'Mental Health', 'mental-health', ''),
(56, 'Exercise', 'exercise', ''),
(57, 'Nutrition', 'nutrition', ''),
(58, 'Self-Help', 'self-help', ''),
(59, 'Autobiographies', 'autobiographies', ''),
(60, 'History Politics and Government', 'history-politics-and-government', ''),
(61, 'World War 2', 'world-war-2', ''),
(62, 'Kings and Rulers', 'kings-and-rulers', ''),
(63, 'Composers', 'composers', ''),
(64, 'Artists', 'artists', ''),
(65, 'Kids Book', 'kids-book', ''),
(66, 'Stories in Rhyme', 'stories-in-rhyme', ''),
(67, 'Baby Books', 'baby-books', ''),
(68, 'Bedtime Books', 'bedtime-books', ''),
(69, 'Picture Books', 'picture-books', '');
SQL);
        DB::unprepared(<<<'SQL'
SELECT setval('novelite.subject_category_subject_cat_id_seq', (SELECT max(subject_cat_id) FROM novelite.subject_category));
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP SCHEMA IF EXISTS novelite CASCADE;');
    }
};
