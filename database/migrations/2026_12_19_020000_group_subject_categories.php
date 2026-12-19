<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Store the Collection Subjects grouping in the database so the page is data-driven. */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
ALTER TABLE novelite.subject_category ADD COLUMN IF NOT EXISTS group_name text;
ALTER TABLE novelite.subject_category ADD COLUMN IF NOT EXISTS group_icon text;
ALTER TABLE novelite.subject_category ADD COLUMN IF NOT EXISTS sort_order int NOT NULL DEFAULT 0;
UPDATE novelite.subject_category s SET group_name = v.g, group_icon = v.i, sort_order = v.o
FROM (VALUES
  ('architecture','Arts','fa-palette',0),
  ('art-instruction','Arts','fa-palette',1),
  ('art-history','Arts','fa-palette',2),
  ('dance','Arts','fa-palette',3),
  ('design','Arts','fa-palette',4),
  ('fashion','Arts','fa-palette',5),
  ('film','Arts','fa-palette',6),
  ('graphic-design','Arts','fa-palette',7),
  ('music','Arts','fa-palette',8),
  ('music-theory','Arts','fa-palette',9),
  ('painting','Arts','fa-palette',10),
  ('photography','Arts','fa-palette',11),
  ('fantasy','Fiction','fa-dragon',100),
  ('historical-fiction','Fiction','fa-dragon',101),
  ('horror','Fiction','fa-dragon',102),
  ('humor','Fiction','fa-dragon',103),
  ('magic','Fiction','fa-dragon',104),
  ('mystery','Fiction','fa-dragon',105),
  ('plays','Fiction','fa-dragon',106),
  ('poetry','Fiction','fa-dragon',107),
  ('romance','Fiction','fa-dragon',108),
  ('science-fiction','Fiction','fa-dragon',109),
  ('short-stories','Fiction','fa-dragon',110),
  ('thriller','Fiction','fa-dragon',111),
  ('young-adult','Fiction','fa-dragon',112),
  ('anthropology','Science & Mathematics','fa-flask',200),
  ('astronomy','Science & Mathematics','fa-flask',201),
  ('biology','Science & Mathematics','fa-flask',202),
  ('biochemistry','Science & Mathematics','fa-flask',203),
  ('botany','Science & Mathematics','fa-flask',204),
  ('chemistry','Science & Mathematics','fa-flask',205),
  ('computer-science','Science & Mathematics','fa-flask',206),
  ('earth-science','Science & Mathematics','fa-flask',207),
  ('ecology','Science & Mathematics','fa-flask',208),
  ('environmental-science','Science & Mathematics','fa-flask',209),
  ('geology','Science & Mathematics','fa-flask',210),
  ('genetics','Science & Mathematics','fa-flask',211),
  ('meteorology','Science & Mathematics','fa-flask',212),
  ('physics','Science & Mathematics','fa-flask',213),
  ('psychology','Science & Mathematics','fa-flask',214),
  ('medicine','Science & Mathematics','fa-flask',215),
  ('microbiology','Science & Mathematics','fa-flask',216),
  ('mathematics','Science & Mathematics','fa-flask',217),
  ('management','Business & Finance','fa-briefcase',300),
  ('entrepreneurship','Business & Finance','fa-briefcase',301),
  ('business-economics','Business & Finance','fa-briefcase',302),
  ('business-success','Business & Finance','fa-briefcase',303),
  ('finance','Business & Finance','fa-briefcase',304),
  ('ancient-civilization','History','fa-landmark',400),
  ('archaeology','History','fa-landmark',401),
  ('anthropology-history','History','fa-landmark',402),
  ('world-history','History','fa-landmark',403),
  ('social-life-and-customs','History','fa-landmark',404),
  ('cooking','Health & Wellness','fa-heart-pulse',500),
  ('mental-health','Health & Wellness','fa-heart-pulse',501),
  ('exercise','Health & Wellness','fa-heart-pulse',502),
  ('nutrition','Health & Wellness','fa-heart-pulse',503),
  ('self-help','Health & Wellness','fa-heart-pulse',504),
  ('autobiographies','Biography','fa-user-pen',600),
  ('history-politics-and-government','Biography','fa-user-pen',601),
  ('world-war-2','Biography','fa-user-pen',602),
  ('kings-and-rulers','Biography','fa-user-pen',603),
  ('composers','Biography','fa-user-pen',604),
  ('artists','Biography','fa-user-pen',605),
  ('kids-book','Children''s Books','fa-child-reaching',700),
  ('stories-in-rhyme','Children''s Books','fa-child-reaching',701),
  ('baby-books','Children''s Books','fa-child-reaching',702),
  ('bedtime-books','Children''s Books','fa-child-reaching',703),
  ('picture-books','Children''s Books','fa-child-reaching',704)
) v(slug, g, i, o) WHERE s.slug = v.slug;
SQL);
    }

    public function down(): void
    {
        DB::unprepared('ALTER TABLE novelite.subject_category DROP COLUMN group_name, DROP COLUMN group_icon, DROP COLUMN sort_order;');
    }
};
