<?php
session_start();
include 'db.php';

if(!isset($_SESSION['student_id']) || !isset($_SESSION['event_id'])){
    header("Location: dashboard.php");
    exit();
}

$sid = $_SESSION['student_id'];
$eid = $_SESSION['event_id'];

$message = "";
$success = false;

try {
    $query = "INSERT INTO registrations(student_id,event_id) VALUES('$sid','$eid')";
    mysqli_query($conn, $query);
    $success = true;
} catch (mysqli_sql_exception $e) {
    // Usually triggered by a UNIQUE constraint on (student_id, event_id)
    $message = "You have already registered for this event!";
}

// Clear the event_id session so a refresh doesn't trigger a re-submit
unset($_SESSION['event_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Status | KJCOEMR Events</title>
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
            background: linear-gradient(135deg, #ffffff 0%, #f8f5ff 25%, #fef5fa 50%, #f0faff 75%, #ffffff 100%);
            color: #2d1f3d;
            overflow: hidden;
            position: relative;
        }

        .container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(168, 85, 247, 0.2);
            padding: 50px 40px;
            border-radius: 32px;
            box-shadow: 0 20px 60px rgba(168, 85, 247, 0.1);
            text-align: center;
            width: 90%;
            max-width: 400px;
            animation: slideIn 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Success Theme */
        .status-icon.success {
            width: 80px;
            height: 80px;
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            border: 2px solid rgba(34, 197, 94, 0.2);
        }

        /* Error Theme */
        .status-icon.error {
            width: 80px;
            height: 80px;
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            border: 2px solid rgba(239, 68, 68, 0.2);
        }

        h2 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 12px;
        }

        h2.success-text {
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        h2.error-text {
            color: #dc2626;
        }

        p {
            color: #6b5b95;
            line-height: 1.6;
            margin-bottom: 35px;
            font-weight: 400;
        }

        button {
            width: 100%;
            padding: 16px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, #a855f7, #7c3aed);
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.25);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.4);
            filter: brightness(1.1);
        }

        /* Background Orbs */
        .glow-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            z-index: 0;
        }
        .orb-1 { width: 300px; height: 300px; background: #a855f7; top: 10%; left: 10%; }
        .orb-2 { width: 250px; height: 250px; background: #ec4899; bottom: 10%; right: 10%; }

    </style>
</head>
<body>

    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>

    <div class="container">
        <?php if($success){ ?>
            <div class="status-icon success">
                <i data-lucide="party-popper" style="width: 40px; height: 40px;"></i>
            </div>
            <h2 class="success-text">Registration Successful!</h2>
            <p>Pack your bags! You have successfully secured your spot for this event. Check your dashboard for details.</p>
        <?php } else { ?>
            <div class="status-icon error">
                <i data-lucide="alert-circle" style="width: 40px; height: 40px;"></i>
            </div>
            <h2 class="error-text">Registration Failed</h2>
            <p><?php echo $message; ?></p>
        <?php } ?>

        <a href="dashboard.php" style="text-decoration: none;">
            <button>Back to Dashboard</button>
        </a>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>