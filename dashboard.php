<?php
session_start();
include 'db.php';

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$id = $_SESSION['student_id'];

/* All Events */
$events = mysqli_query($conn,"SELECT * FROM events");

/* My Registered Events */
$my = mysqli_query($conn,"
SELECT events.event_name, events.event_date
FROM registrations
JOIN events ON registrations.event_id = events.event_id
WHERE registrations.student_id='$id'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | KJCOEMR Events</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #f8f5ff 50%, #fef5fa 100%);
            color: #2d1f3d;
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Navigation */
        .sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(168, 85, 247, 0.1);
            height: 100vh;
            position: fixed;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .logo-area {
            font-weight: 800;
            font-size: 1.4rem;
            margin-bottom: 40px;
            background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: #6b5b95;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(168, 85, 247, 0.1);
            color: #7c3aed;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            width: calc(100% - 260px);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Event Grid */
        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(168, 85, 247, 0.15);
            border-radius: 24px;
            padding: 24px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(168, 85, 247, 0.1);
            border-color: rgba(168, 85, 247, 0.3);
        }

        .event-name {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #2d1f3d;
        }

        .event-desc {
            font-size: 0.9rem;
            color: #6b5b95;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .event-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #7c3aed;
            background: rgba(168, 85, 247, 0.08);
            padding: 6px 12px;
            border-radius: 8px;
            width: fit-content;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #a855f7, #7c3aed);
            color: white;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            filter: brightness(1.1);
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.3);
        }

        .registered-card {
            border-left: 5px solid #22c55e;
            background: rgba(34, 197, 94, 0.03);
        }

        .badge-check {
            color: #22c55e;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
            font-weight: 700;
        }

    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo-area">KJCOEMR Student</div>
        <nav>
            <a href="#" class="nav-item active"><i data-lucide="layout-grid"></i> Dashboard</a>
            <a href="#" class="nav-item"><i data-lucide="calendar"></i> All Events</a>
            <a href="#" class="nav-item"><i data-lucide="ticket"></i> My Tickets</a>
            <div style="margin-top: auto;">
                <a href="logout.php" class="nav-item" style="color: #ef4444;"><i data-lucide="log-out"></i> Logout</a>
            </div>
        </nav>
    </aside>

    <main class="main-content">
        <div class="section-title">
            <i data-lucide="sparkles" style="color: #a855f7;"></i> 
            <h2>Available Events</h2>
        </div>

        <div class="event-grid">
            <?php while($e=mysqli_fetch_assoc($events)){ ?>
            <div class="glass-card">
                <div>
                    <div class="event-name"><?php echo $e['event_name']; ?></div>
                    <p class="event-desc"><?php echo $e['description']; ?></p>
                    <div class="event-meta">
                        <i data-lucide="calendar-days" style="width:14px;"></i>
                        <?php echo date('M d, Y', strtotime($e['event_date'])); ?>
                    </div>
                </div>
                
                <form action="confirm.php" method="POST">
                    <input type="hidden" name="event_id" value="<?php echo $e['event_id']; ?>">
                    <button type="submit">Register Now</button>
                </form>
            </div>
            <?php } ?>
        </div>

        <div class="section-title">
            <i data-lucide="check-circle-2" style="color: #22c55e;"></i>
            <h2>My Registered Events</h2>
        </div>

        <div class="event-grid">
            <?php if(mysqli_num_rows($my) > 0): ?>
                <?php while($m=mysqli_fetch_assoc($my)){ ?>
                <div class="glass-card registered-card">
                    <div class="event-name"><?php echo $m['event_name']; ?></div>
                    <div class="badge-check">
                        <i data-lucide="check-circle" style="width:16px;"></i> Verified Registration
                    </div>
                    <div class="event-meta" style="margin-top:15px; margin-bottom:0;">
                        <i data-lucide="clock" style="width:14px;"></i>
                        <?php echo date('M d, Y', strtotime($m['event_date'])); ?>
                    </div>
                </div>
                <?php } ?>
            <?php else: ?>
                <p style="color: #6b5b95; font-style: italic;">You haven't registered for any events yet.</p>
            <?php endif; ?>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>