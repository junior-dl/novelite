<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Novelite's own tables live in the `novelite` schema of the Bookverse database.
 * Books, authors and genres are read-only views over Bookverse's catalogue
 * (public.works / authors / subjects / work_formats).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE SCHEMA IF NOT EXISTS novelite;

-- ---------- Novelite-owned tables ----------
CREATE TABLE novelite.users (
  user_id bigserial PRIMARY KEY, username text NOT NULL UNIQUE, email text NOT NULL UNIQUE,
  email_verified_at timestamptz, password text NOT NULL, remember_token text,
  times_borrowed int NOT NULL DEFAULT 0, profile_picture_path text NOT NULL DEFAULT '',
  created_at timestamptz, updated_at timestamptz);
CREATE TABLE novelite.password_reset_tokens (email text PRIMARY KEY, token text NOT NULL, created_at timestamptz);
CREATE TABLE novelite.sessions (id text PRIMARY KEY, user_id bigint, ip_address varchar(45), user_agent text, payload text NOT NULL, last_activity int NOT NULL);
CREATE INDEX ON novelite.sessions(user_id);
CREATE INDEX ON novelite.sessions(last_activity);
CREATE TABLE novelite.cache (key text PRIMARY KEY, value text NOT NULL, expiration int NOT NULL);
CREATE TABLE novelite.cache_locks (key text PRIMARY KEY, owner text NOT NULL, expiration int NOT NULL);
CREATE TABLE novelite.jobs (id bigserial PRIMARY KEY, queue text NOT NULL, payload text NOT NULL, attempts smallint NOT NULL, reserved_at int, available_at int NOT NULL, created_at int NOT NULL);
CREATE TABLE novelite.job_batches (id text PRIMARY KEY, name text NOT NULL, total_jobs int NOT NULL, pending_jobs int NOT NULL, failed_jobs int NOT NULL, failed_job_ids text NOT NULL, options text, cancelled_at int, created_at int NOT NULL, finished_at int);
CREATE TABLE novelite.failed_jobs (id bigserial PRIMARY KEY, uuid text UNIQUE NOT NULL, connection text NOT NULL, queue text NOT NULL, payload text NOT NULL, exception text NOT NULL, failed_at timestamptz NOT NULL DEFAULT now());

CREATE TABLE novelite.borrowed_book (borrowed_book_id bigserial PRIMARY KEY, date_borrowed date NOT NULL DEFAULT current_date,
  book_id uuid NOT NULL REFERENCES public.works(id) ON DELETE CASCADE,
  user_id bigint NOT NULL REFERENCES novelite.users(user_id) ON DELETE CASCADE);
CREATE TABLE novelite.to_read_list (read_list_id bigserial PRIMARY KEY, date_added date NOT NULL DEFAULT current_date,
  book_id uuid NOT NULL REFERENCES public.works(id) ON DELETE CASCADE,
  user_id bigint NOT NULL REFERENCES novelite.users(user_id) ON DELETE CASCADE, UNIQUE (book_id, user_id));
CREATE TABLE novelite.book_review (review_id bigserial PRIMARY KEY, rating_score int NOT NULL CHECK (rating_score BETWEEN 1 AND 5), review_text text NOT NULL,
  book_id uuid NOT NULL REFERENCES public.works(id) ON DELETE CASCADE,
  user_id bigint NOT NULL REFERENCES novelite.users(user_id) ON DELETE CASCADE,
  created_at timestamptz NOT NULL DEFAULT now(), updated_at timestamptz NOT NULL DEFAULT now());
CREATE TABLE novelite.book_requests (id bigserial PRIMARY KEY, title text NOT NULL, author text NOT NULL, genre text NOT NULL, email text NOT NULL, info text, created_at timestamptz, updated_at timestamptz);
CREATE TABLE novelite.contact_messages (id bigserial PRIMARY KEY, name text NOT NULL, email text NOT NULL, subject text NOT NULL, message text NOT NULL,
  user_id bigint REFERENCES novelite.users(user_id) ON DELETE SET NULL, created_at timestamptz, updated_at timestamptz);
CREATE INDEX ON novelite.borrowed_book(user_id);
CREATE INDEX ON novelite.borrowed_book(book_id);
CREATE INDEX ON novelite.to_read_list(user_id);
CREATE INDEX ON novelite.book_review(book_id);

-- How Bookverse's genres are grouped on Novelite's Collection page
CREATE TABLE novelite.subject_groups (
  subject_slug text PRIMARY KEY, group_name text NOT NULL, group_icon text NOT NULL,
  group_order int NOT NULL, category text NOT NULL DEFAULT '');
INSERT INTO novelite.subject_groups (subject_slug, group_name, group_icon, group_order, category) VALUES
  ('fiction','Fiction','fa-dragon',1,'fiction'), ('adventure','Fiction','fa-dragon',1,'fiction'),
  ('fantasy','Fiction','fa-dragon',1,'fiction'), ('science-fiction','Fiction','fa-dragon',1,'fiction'),
  ('mystery','Fiction','fa-dragon',1,'fiction'), ('romance','Fiction','fa-dragon',1,'fiction'),
  ('horror','Fiction','fa-dragon',1,'fiction'), ('historical-fiction','Fiction','fa-dragon',1,'fiction'),
  ('short-stories','Fiction','fa-dragon',1,'fiction'), ('humor','Fiction','fa-dragon',1,'fiction'),
  ('poetry','Poetry & Drama','fa-feather',2,'arts'), ('drama','Poetry & Drama','fa-feather',2,'arts'),
  ('childrens','Children''s','fa-child-reaching',3,''),
  ('history','History & Society','fa-landmark',4,''), ('biography','History & Society','fa-landmark',4,''),
  ('politics','History & Society','fa-landmark',4,''), ('travel','History & Society','fa-landmark',4,''),
  ('philosophy','Ideas & Belief','fa-lightbulb',5,''), ('religion','Ideas & Belief','fa-lightbulb',5,''),
  ('self-help','Ideas & Belief','fa-lightbulb',5,''),
  ('science','Science, Arts & Living','fa-flask',6,''), ('art','Science, Arts & Living','fa-flask',6,'arts'),
  ('business','Science, Arts & Living','fa-flask',6,''), ('cooking','Science, Arts & Living','fa-flask',6,'');

-- ---------- Read-only views over Bookverse's catalogue ----------
CREATE VIEW novelite.subject_category AS
SELECT s.id::int AS subject_cat_id, s.name AS subject_name, s.slug,
       coalesce(g.category, '') AS category,
       coalesce(g.group_name, 'More') AS group_name,
       coalesce(g.group_icon, 'fa-book') AS group_icon,
       coalesce(g.group_order, 99) * 1000 + s.sort_order AS sort_order
FROM public.subjects s LEFT JOIN novelite.subject_groups g ON g.subject_slug = s.slug;

CREATE VIEW novelite.book_related_subjects AS
SELECT row_number() OVER () AS id, ws.work_id AS book_id, ws.subject_id::int AS subject_cat_id
FROM public.work_subjects ws;

CREATE VIEW novelite.book AS
SELECT w.id AS book_id,
  w.slug,
  CASE WHEN w.subtitle IS NOT NULL AND w.subtitle <> '' THEN w.title || ': ' || w.subtitle ELSE w.title END AS title,
  coalesce((SELECT string_agg(a.name, ', ' ORDER BY wa.position) FROM public.work_authors wa JOIN public.authors a ON a.id = wa.author_id WHERE wa.work_id = w.id), 'Unknown') AS author,
  coalesce(w.description, '') AS description,
  CASE dl.source WHEN 'gutenberg' THEN 'Project Gutenberg' WHEN 'internet-archive' THEN 'Internet Archive' WHEN 'standard-ebooks' THEN 'Standard Ebooks' ELSE dl.source END AS publisher,
  NULL::date AS published_date,
  w.first_published_year,
  (SELECT count(*) FROM novelite.borrowed_book bb WHERE bb.book_id = w.id)::int AS times_borrowed,
  dl.url AS book_file_path,
  coalesce(w.cover_url, 'book-cover-placeholder.png') AS cover_file_path,
  upper(dl.format) AS format,
  coalesce(w.languages[1], 'en') AS language,
  coalesce((SELECT jsonb_agg(r.alias_norm ORDER BY r.alias_norm) FROM public.work_raw_subjects r WHERE r.work_id = w.id), '[]'::jsonb) AS subjects,
  w.popularity AS download_count,
  (dl.url IS NOT NULL) AS is_available
FROM public.works w
LEFT JOIN LATERAL (
  SELECT f.url, f.format, f.source FROM public.work_formats f
  WHERE f.work_id = w.id AND f.format IN ('epub', 'pdf')
  ORDER BY (f.format = 'epub') DESC, (f.source = 'gutenberg') DESC
  LIMIT 1
) dl ON true;
SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP SCHEMA IF EXISTS novelite CASCADE;');
    }
};
