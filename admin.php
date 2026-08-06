<?php
include 'db.php';

$res = mysqli_query($conn,"
SELECT students.name, students.email, students.phone, students.branch, events.event_name
FROM registrations
JOIN students ON registrations.student_id=students.student_id
JOIN events ON registrations.event_id=events.event_id
");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Admin Panel</h1>

<table border="1" style="background:white;color:black;margin:auto;">
<tr>
<th>Name</th><th>Email</th><th>Phone</th><th>Branch</th><th>Event</th>
</tr>

<?php while($r=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?php echo $r['name']; ?></td>
<td><?php echo $r['email']; ?></td>
<td><?php echo $r['phone']; ?></td>
<td><?php echo $r['branch']; ?></td>
<td><?php echo $r['event_name']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>