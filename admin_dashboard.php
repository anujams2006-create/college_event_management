<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* Get selected event for filter */
$selected_event = "";
if(isset($_GET['event_id'])){
    $selected_event = mysqli_real_escape_string($conn, $_GET['event_id']);
}

$events = mysqli_query($conn,"SELECT * FROM events");
$students = mysqli_query($conn,"SELECT * FROM students");

/* Registrations (FILTER LOGIC) */
if($selected_event != ""){
    $reg = mysqli_query($conn,"
    SELECT students.name, students.email, events.event_name, events.event_date
    FROM registrations
    JOIN students ON registrations.student_id = students.student_id
    JOIN events ON registrations.event_id = events.event_id
    WHERE events.event_id = '$selected_event'
    ");
} else {
    $reg = mysqli_query($conn,"
    SELECT students.name, students.email, events.event_name, events.event_date
    FROM registrations
    JOIN students ON registrations.student_id = students.student_id
    JOIN events ON registrations.event_id = events.event_id
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | KJCOEMR</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lucide@0.263.0/dist/umd/lucide.min.js"></script>
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #f8f5ff 50%, #f0faff 100%);
            color: #2d1f3d;
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Sidebar */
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
            background: linear-gradient(135deg, #4f46e5 0%, #a855f7 100%);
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

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        /* Glass Cards */
        .glass-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(168, 85, 247, 0.15);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(168, 85, 247, 0.05);
        }

        /* Forms */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        input, select {
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid rgba(168, 85, 247, 0.2);
            background: white;
            font-family: 'Outfit', sans-serif;
            outline: none;
        }

        button {
            padding: 12px 24px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover { transform: translateY(-2px); opacity: 0.9; }

        /* Modern Tables */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 15px;
            color: #6b5b95;
            font-weight: 600;
            border-bottom: 2px solid rgba(168, 85, 247, 0.1);
            font-size: 0.9rem;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(168, 85, 247, 0.05);
            font-size: 0.95rem;
        }

        tr:hover { background: rgba(168, 85, 247, 0.02); }

        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .event-mini-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid rgba(168, 85, 247, 0.1);
        }

        .badge-date {
            display: inline-block;
            padding: 4px 10px;
            background: rgba(168, 85, 247, 0.1);
            color: #7c3aed;
            border-radius: 8px;
            font-size: 0.8rem;
            margin-top: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo-area">KJCOEMR Admin</div>
        <nav>
            <a href="#" class="nav-item active"><i data-lucide="layout-dashboard"></i> Overview</a>
            <a href="#events" class="nav-item"><i data-lucide="calendar"></i> Events</a>
            <a href="#students" class="nav-item"><i data-lucide="users"></i> Students</a>
            <a href="#registrations" class="nav-item"><i data-lucide="bar-chart"></i> Reports</a>
            <div style="margin-top: 50px;">
                <a href="logout.php" class="nav-item" style="color: #ef4444;"><i data-lucide="log-out"></i> Logout</a>
            </div>
        </nav>
    </aside>

    <main class="main-content">
        <div class="header-flex">
            <h1>🧑‍💼 Admin Dashboard</h1>
            <div id="current-date" style="color: #6b5b95; font-weight: 500;"></div>
        </div>

        <div class="glass-card">
            <h2 style="margin-bottom: 20px; font-size: 1.25rem;">➕ Create New Event</h2>
            <form action="create_event.php" method="POST" class="form-grid">
                <input name="name" placeholder="Event Name" required>
                <input name="desc" placeholder="Brief Description" required>
                <input name="date" type="date" required>
                <button type="submit">Create Event</button>
            </form>
        </div>

        <h2 id="events" style="margin-bottom: 20px;">📌 Active Events</h2>
        <div class="event-grid">
            <?php while($e=mysqli_fetch_assoc($events)){ ?>
            <div class="event-mini-card">
                <h3 style="color: #2d1f3d; margin-bottom: 8px;"><?php echo $e['event_name']; ?></h3>
                <p style="color: #6b5b95; font-size: 0.9rem; line-height: 1.5;"><?php echo $e['description']; ?></p>
                <div class="badge-date"><?php echo date('M d, Y', strtotime($e['event_date'])); ?></div>
            </div>
            <?php } ?>
        </div>

        <div class="glass-card" id="students">
            <h2 style="margin-bottom: 20px;">🎓 Registered Students</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Email Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($s=mysqli_fetch_assoc($students)){ ?>
                        <tr>
                            <td><b><?php echo $s['name']; ?></b></td>
                            <td><?php echo $s['email']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="glass-card" id="registrations">
            <div class="header-flex">
                <h2>📊 Registration Tracking</h2>
                <form method="GET" style="display:flex; gap:10px;">
                    <select name="event_id">
                        <option value="">All Events</option>
                        <?php
                        $events2 = mysqli_query($conn,"SELECT * FROM events");
                        while($ev=mysqli_fetch_assoc($events2)){ ?>
                            <option value="<?php echo $ev['event_id']; ?>" <?php if($selected_event == $ev['event_id']) echo "selected"; ?>>
                                <?php echo $ev['event_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                    <button style="background: #a855f7;">Filter</button>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Email</th>
                            <th>Event Name</th>
                            <th>Event Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($r=mysqli_fetch_assoc($reg)){ ?>
                        <tr>
                            <td><b><?php echo $r['name']; ?></b></td>
                            <td><?php echo $r['email']; ?></td>
                            <td><span style="color: #7c3aed; font-weight: 600;"><?php echo $r['event_name']; ?></span></td>
                            <td><?php echo $r['event_date']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
        document.getElementById('current-date').innerText = new Date().toLocaleDateString('en-US', { 
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' 
        });
    </script>
</body>
</html>