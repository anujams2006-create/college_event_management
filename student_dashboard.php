<?php
session_start();
include 'db.php';

$id=$_SESSION['student_id'];

$events=mysqli_query($conn,"SELECT * FROM events");
?>

<link rel="stylesheet" href="style.css">

<h2>Student Dashboard</h2>

<?php while($e=mysqli_fetch_assoc($events)){ ?>

<div class="card">
<h3><?php echo $e['event_name']; ?></h3>
<p><?php echo $e['description']; ?></p>

<form action="confirm.php" method="POST">
<input type="hidden" name="event_id" value="<?php echo $e['event_id']; ?>">
<button>Register</button>
</form>

</div>

<?php } ?>