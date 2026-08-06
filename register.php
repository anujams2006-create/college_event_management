<?php
include 'db.php';

$success = false;

if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $year = mysqli_real_escape_string($conn, $_POST['academic_year']);

    // Note: Ensure your 'students' table has 'department' and 'academic_year' columns
    $query = mysqli_query($conn, "INSERT INTO students(name,email,password,phone,branch,academic_year) 
    VALUES('$name','$email','$pass','$phone','$dept','$year')");
    
    if($query) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | KJCOEMR</title>
    
    <?php if($success): ?>
    <script>
        setTimeout(function(){ window.location.href = 'student_login.php'; }, 2000);
    </script>
    <?php endif; ?>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #ffffff 0%, #f8f5ff 50%, #ffffff 100%);
            color: #2d1f3d;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(168, 85, 247, 0.2);
            padding: 35px;
            border-radius: 28px;
            box-shadow: 0 20px 50px rgba(168, 85, 247, 0.1);
            width: 100%;
            max-width: 480px;
            text-align: center;
        }

        h2 { font-weight: 800; margin-bottom: 20px; background: linear-gradient(135deg, #7c3aed, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        form { display: flex; flex-direction: column; gap: 12px; }

        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        input, select {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid rgba(168, 85, 247, 0.2);
            background: white;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus { border-color: #a855f7; box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.1); }

        button {
            padding: 15px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, #a855f7, #7c3aed);
            color: white;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .success-msg { color: #16a34a; background: rgba(34, 197, 94, 0.1); padding: 10px; border-radius: 10px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="container">
        <h2>Student Register</h2>
        
        <?php if($success): ?>
            <div class="success-msg">Registration Successful! Redirecting...</div>
        <?php endif; ?>

        <form method="POST">
            <input name="name" placeholder="Enter Full Name" required>
            <input type="email" name="email" placeholder="Enter Email Address" required>
            <input type="password" name="password" placeholder="Set Password" required>
            <input type="tel" name="phone" placeholder="Phone Number" required>
            
            <div style="display:flex; flex-direction:column; gap:12px; width:100%;">
    
    <select name="department" required style="width:100%; padding:12px; border-radius:12px; border:1px solid rgba(168,85,247,0.2);">
        <option value="" disabled selected>Select Department</option>
        <option value="Computer">Computer</option>
        <option value="IT">IT</option>
        <option value="Mechanical">Mechanical</option>
        <option value="Civil">Civil</option>
        <option value="E&TC">E&TC</option>
    </select>

    <select name="academic_year" required style="width:100%; padding:12px; border-radius:12px; border:1px solid rgba(168,85,247,0.2);">
        <option value="" disabled selected>Year</option>
        <option value="FE">FE</option>
        <option value="SE">SE</option>
        <option value="TE">TE</option>
        <option value="BE">BE</option>
    </select>

    <select name="college_name" required style="width:100%; padding:12px; border-radius:12px; border:1px solid rgba(168,85,247,0.2);">
        <option value="" disabled selected>Select College</option>
        <option value="KJCOEMR">KJCOEMR</option>
    </select>

            </div>

            <button type="submit" name="submit">Create Account</button>
        </form>

        <p style="margin-top: 20px; font-size: 0.9rem;">
            Already have an account? <a href="student_login.php" style="color: #7c3aed; text-decoration: none; font-weight: 600;">Login</a>
        </p>
    </div>

</body>
</html>