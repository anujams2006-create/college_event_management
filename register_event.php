<?php
session_start();
include 'db.php';

$sid=$_SESSION['id'];
$eid=$_POST['event_id'];

mysqli_query($conn,"INSERT INTO registrations(student_id,event_id)
VALUES('$sid','$eid')");

header("Location: dashboard.php");
?>