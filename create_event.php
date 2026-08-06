<?php
include 'db.php';

$name=$_POST['name'];
$desc=$_POST['desc'];
$date=$_POST['date'];

mysqli_query($conn,"INSERT INTO events(event_name,description,event_date)
VALUES('$name','$desc','$date')");

header("Location: admin_dashboard.php");
?>