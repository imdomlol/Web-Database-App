<?php
// Given a CWID, list all courses the student took and their grades
require '../includes/db.php';
require '../includes/header.php';

$cwid = $_GET['cwid'];

$stmt = $conn->prepare("SELECT course.title, enrollment.grade
FROM student, enrollment, course
WHERE student.cwid = enrollment.cwid AND course.course_no = enrollment.course_no AND student.cwid = ?");
$stmt->bind_param('s', $cwid);
$stmt->execute();
$result = $stmt->get_result();
?>
<h2>Transcript for <?php echo htmlspecialchars($cwid); ?></h2>
<table border="1">
    <tr><th>Course</th><th>Grade</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['grade']); ?></td>
    </tr>
<?php } ?>
</table>
<?php
$conn->close();
require '../includes/footer.php';
