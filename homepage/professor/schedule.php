<?php
// Given a professor SSN, list titles, classrooms, meeting days and times of their classes
require '../includes/db.php';
require '../includes/header.php';

$ssn = $_GET['ssn'];

$stmt = $conn->prepare("SELECT course.title, section.classroom, section.meeting_days, section.begin_time, section.end_time
FROM professor, course, section
WHERE professor.ssn = section.prof_ssn AND section.course_no = course.course_no AND professor.ssn = ?");
$stmt->bind_param('s', $ssn);
$stmt->execute();
$result = $stmt->get_result();
?>
<h2>Classes for Professor <?php echo htmlspecialchars($ssn); ?></h2>
<table border="1">
    <tr><th>Title</th><th>Classroom</th><th>Days</th><th>Begin</th><th>End</th></tr>
<?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['classroom']); ?></td>
        <td><?php echo htmlspecialchars($row['meeting_days']); ?></td>
        <td><?php echo $row['begin_time']; ?></td>
        <td><?php echo $row['end_time']; ?></td>
    </tr>
<?php } ?>
</table>
<?php
$conn->close();
require '../includes/footer.php';
