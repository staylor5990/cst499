USE cst499_db;

DELETE FROM waiting_list;
DELETE FROM enrollments;
DELETE FROM course_offerings;
DELETE FROM courses;

ALTER TABLE courses AUTO_INCREMENT = 1;
ALTER TABLE course_offerings AUTO_INCREMENT = 1;
ALTER TABLE enrollments AUTO_INCREMENT = 1;
ALTER TABLE waiting_list AUTO_INCREMENT = 1;

INSERT INTO courses (code, title, max_enrollment) VALUES
('CPT 200', 'Fundamentals of Programming Languages', 30),
('CPT 307', 'Data Structures, Algorithms and Designs', 25),
('CPT 310', 'Database Systems & Management', 25),
('CST 301', 'Software Technology & Design', 25),
('CST 304', 'Software Requirements & Analysis', 20),
('CST 307', 'Software Architecture & Design', 20),
('CST 310', 'Software Development', 20),
('CST 499', 'Capstone for Computer Software Technology', 2);

INSERT INTO course_offerings (course_id, semester)
SELECT id, 'spring' FROM courses WHERE code IN ('CPT 200','CPT 307','CST 301','CST 310','CST 499');
INSERT INTO course_offerings (course_id, semester)
SELECT id, 'summer' FROM courses WHERE code IN ('CPT 200','CPT 310','CST 304');
INSERT INTO course_offerings (course_id, semester)
SELECT id, 'fall' FROM courses WHERE code IN ('CPT 307','CPT 310','CST 304','CST 307','CST 310','CST 499');