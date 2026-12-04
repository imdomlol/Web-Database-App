<?php
// Given a course number, list its sections with classrooms, days, times and number enrolled
require '../includes/db.php';
require '../includes/header.php';

$course_no = $_GET['course_no'];

// LEFT JOIN so sections with no students still show up with 0
$stmt = $conn->prepare("SELECT section.section_no, section.classroom, section.meeting_days, section.begin_time, section.end_time, COUNT(enrollment.cwid) AS enrollment_students
FROM section LEFT JOIN enrollment
ON enrollment.course_no = section.course_no AND enrollment.section_no = section.section_no
WHERE section.course_no = ?
GROUP BY section.section_no, section.course_no");
$stmt->bind_param('s', $course_no);
$stmt->execute();
$result = $stmt->get_result();
?>
<h2>Sections of <?php echo htmlspecialchars($course_no); ?></h2>
<table border="1">
    <tr><th>Section</th><th>Classroom</th><th>Days</th><th>Begin</th><th>End</th><th>Students Enrolled</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['section_no']; ?></td>
        <td><?php echo htmlspecialchars($row['classroom']); ?></td>
        <td><?php echo htmlspecialchars($row['meeting_days']); ?></td>
        <td><?php echo $row['begin_time']; ?></td>
        <td><?php echo $row['end_time']; ?></td>
        <td><?php echo $row['enrollment_students']; ?></td>
    </tr>
<?php } ?>
</table>
<?php
$conn->close();
require '../includes/footer.php';
