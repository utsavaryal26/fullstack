-- =====================================================================
-- Week 4: prepare the Course table for the website
-- Run this ONCE in phpMyAdmin: click your database > SQL tab > paste > Go
-- =====================================================================

-- 1. Add the columns the website's course cards need.
--    Description : the paragraph on each card (optional, so NULL is allowed)
--    CourseImage : the image FILE NAME only, e.g. "web.jpg" (the file lives in uploads/)
--    Level       : Beginner / Intermediate / Advanced (used for the filter)
--    LengthWeeks : a NUMBER (6), not text ("6 weeks"), so SQL can SUM it (1NF: atomic)
ALTER TABLE Course
  ADD Description  TEXT         NULL,
  ADD CourseImage  VARCHAR(255) NULL,
  ADD Level        VARCHAR(20)  NOT NULL DEFAULT 'Beginner',
  ADD LengthWeeks  INT          NOT NULL DEFAULT 1;

-- 2. Let MySQL create new CourseIDs automatically (AUTO_INCREMENT).
--    add.php inserts courses WITHOUT an ID, so MySQL must choose the next one.
--    Resource has a foreign key to CourseID, so foreign key checks are paused
--    for this one change and switched straight back on.
SET FOREIGN_KEY_CHECKS = 0;
ALTER TABLE Course MODIFY CourseID INT NOT NULL AUTO_INCREMENT;
SET FOREIGN_KEY_CHECKS = 1;

-- 3. Fill in the new columns for the existing courses.
UPDATE Course SET Description = 'Build websites with semantic HTML and modern CSS, including Flexbox, Grid and responsive design.',
                  CourseImage = 'web.jpg', Level = 'Beginner', LengthWeeks = 6
WHERE CourseID = 1;

UPDATE Course SET Description = 'Design normalised tables, link them with keys and query them with SQL joins.',
                  CourseImage = 'database.jpg', Level = 'Intermediate', LengthWeeks = 5
WHERE CourseID = 2;

UPDATE Course SET Description = 'Write server-side PHP with arrays, functions and PDO database connections.',
                  CourseImage = 'php.jpg', Level = 'Intermediate', LengthWeeks = 4
WHERE CourseID = 3;

UPDATE Course SET Description = 'Learn the basics of design thinking, wireframes and usable interfaces.',
                  CourseImage = 'design.jpg', Level = 'Beginner', LengthWeeks = 3
WHERE CourseID = 5;

UPDATE Course SET Description = 'Understand how businesses plan, market and manage their work.',
                  CourseImage = 'business.jpg', Level = 'Beginner', LengthWeeks = 2
WHERE CourseID = 4;

UPDATE Course SET Description = 'Explore servers, storage and hosting in the cloud.',
                  CourseImage = 'cloud.jpg', Level = 'Advanced', LengthWeeks = 3
WHERE CourseID = 6;

-- 4. Check the result.
SELECT CourseID, CourseName, Level, LengthWeeks, CourseImage FROM Course;
