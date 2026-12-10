-- interface queries

-- For the Professors
-- Query A
-- Given the social security number of a professor, list the titles, classrooms, meeting days and time of his/her classes.
SELECT course.title, section.classroom, section.meeting_days, section.begin_time, section.end_time
FROM professor, course, section 
WHERE professor.ssn = section.prof_ssn AND section.course_no = course.course_no AND professor.ssn = '462813045';

-- Query B
-- Given a course number and a section number, count how many students get each distinct grade, i.e. ‘A’, ‘A-’, ‘B+’, ‘B’, ‘B-’, etc.
SELECT grade, COUNT(*) AS num_students
FROM enrollment
WHERE course_no = 'CPSC131' AND section_no = 1
GROUP BY grade;

-- For the Students
-- Query A
-- Given a course number list the sections of the course, including the classrooms, the meeting days and time, and the number of students enrolled in each section.
SELECT section.section_no, section.classroom, section.meeting_days, section.begin_time, section.end_time, COUNT(enrollment.cwid) AS enrollment_students
FROM section LEFT JOIN enrollment
ON enrollment.course_no = section.course_no AND enrollment.section_no = section.section_no
WHERE section.course_no = 'CPSC131'
GROUP BY section.section_no, section.course_no;

-- Query B
-- Given the campus wide ID of a student, list all courses the student took and the grades.
SELECT course.title, enrollment.grade
FROM student, enrollment, course
WHERE student.cwid = enrollment.cwid AND course.course_no = enrollment.course_no AND student.cwid = '100000000';
