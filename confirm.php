<?php
session_start();
include 'db.php';

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

// Check if event_id was actually sent to prevent errors
if(!isset($_POST['event_id'])){
    header("Location: dashboard.php");
    exit();
}

$event_id = mysqli_real_escape_string($conn, $_POST['event_id']);
$_SESSION['event_id'] = $event_id;

$event_query = mysqli_query($conn, "SELECT * FROM events WHERE event_id='$event_id'");
$event = mysqli_fetch_assoc($event_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Your Spot | KJCOEMR Events</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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

        /* Decorative Background Orbs */
        .glow-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            z-index: 0;
        }
        .orb-1 { width: 300px; height: 300px; background: #a855f7; top: 10%; left: 10%; }
        .orb-2 { width: 250px; height: 250px; background: #ec4899; bottom: 10%; right: 10%; }

        .container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(168, 85, 247, 0.2);
            padding: 40px;
            border-radius: 28px;
            box-shadow: 0 20px 50px rgba(168, 85, 247, 0.1);
            text-align: center;
            width: 90%;
            max-width: 450px;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: rgba(168, 85, 247, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #a855f7;
        }

        h2 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .event-details {
            background: white;
            border-radius: 20px;
            padding: 24px;
            text-align: left;
            margin-bottom: 30px;
            border: 1px solid rgba(168, 85, 247, 0.1);
        }

        .detail-item {
            margin-bottom: 12px;
        }

        .label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #a855f7;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d1f3d;
        }

        .desc {
            font-size: 0.95rem;
            color: #6b5b95;
            line-height: 1.5;
        }

        button {
            width: 100%;
            padding: 16px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, #a855f7, #7c3aed);
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.25);
            margin-bottom: 15px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.4);
            filter: brightness(1.1);
        }

        .cancel-btn {
            display: block;
            text-decoration: none;
            color: #6b5b95;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .cancel-btn:hover {
            color: #dc2626;
        }
    </style>
</head>
<body>

    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>

    <div class="container">
        <div class="icon-box">
            <i data-lucide="ticket-check" style="width: 32px; height: 32px;"></i>
        </div>

        <h2>Confirm Your Spot</h2>

        <div class="event-details">
            <div class="detail-item">
                <span class="label">Event Name</span>
                <span class="value"><?php echo $event['event_name']; ?></span>
            </div>
            
            <div class="detail-item">
                <span class="label">Date</span>
                <span class="value"><?php echo date('F d, Y', strtotime($event['event_date'])); ?></span>
            </div>

            <div class="detail-item" style="margin-bottom: 0;">
                <span class="label">About</span>
                <p class="desc"><?php echo $event['description']; ?></p>
            </div>
        </div>

        <form action="final_register.php" method="POST">
            <button type="submit">Confirm Registration</button>
        </form>

        <a href="dashboard.php" class="cancel-btn">Cancel and Go Back</a>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>