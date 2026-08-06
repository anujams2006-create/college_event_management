<?php
session_start();
include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$res = mysqli_query($conn,"SELECT * FROM students WHERE email='$email' AND password='$password'");
$row = mysqli_fetch_assoc($res);

if($row){
    $_SESSION['id'] = $row['student_id']; // ✅ SET SESSION
    header("Location: dashboard.php");
} else {
    echo "Invalid Login";
}
?>