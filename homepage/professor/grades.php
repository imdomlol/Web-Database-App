<?php
// Given a course number and section number, count students per distinct grade
require '../includes/db.php';
require '../includes/header.php';

$course_no = $_GET['course_no'];
$section_no = $_GET['section_no'];

$stmt = $conn->prepare("SELECT grade, COUNT(*) AS num_students
FROM enrollment
WHERE course_no = ? AND section_no = ?
GROUP BY grade");
$stmt->bind_param('si', $course_no, $section_no);
$stmt->execute();
$result = $stmt->get_result();
?>
<h2>Grades for <?php echo htmlspecialchars($course_no); ?> Section <?php echo htmlspecialchars($section_no); ?></h2>
<table border="1">
    <tr><th>Grade</th><th>Number of Students</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['grade']); ?></td>
        <td><?php echo $row['num_students']; ?></td>
    </tr>
<?php } ?>
</table>
<?php
$conn->close();
require '../includes/footer.php';
