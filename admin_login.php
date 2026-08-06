<?php
session_start();
include 'db.php';

$error = "";

if($_POST){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Secure Admin Password check
    if($pass == "RAS222329"){
        $_SESSION['admin'] = "admin";
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Wrong Admin Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | KJCOEMR Events</title>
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
            animation: float 8s ease-in-out infinite;
        }
        .glow-orb-1 { width: 350px; height: 350px; background: #6366f1; top: -5%; left: -5%; }
        .glow-orb-2 { width: 300px; height: 300px; background: #a855f7; bottom: -5%; right: -5%; animation-delay: -3s; }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(20px, -20px); }
        }

        .container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            padding: 48px 32px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(99, 102, 241, 0.1);
            text-align: center;
            width: 90%;
            max-width: 400px;
            animation: fadeUp 0.8s ease-out;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .admin-icon {
            width: 64px;
            height: 64px;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: #4f46e5;
        }

        h2 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #4f46e5 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: #6b5b95;
            font-size: 0.95rem;
            margin-bottom: 32px;
        }

        .error-msg {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            padding: 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            border: 1px solid rgba(220, 38, 38, 0.2);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid rgba(99, 102, 241, 0.2);
            background: rgba(255, 255, 255, 0.5);
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus {
            border-color: #6366f1;
            background: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        button {
            width: 100%;
            padding: 16px;
            margin-top: 10px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.25);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
            filter: brightness(1.1);
        }

        .back-link {
            margin-top: 24px;
            display: block;
            text-decoration: none;
            color: #6b5b95;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #4f46e5;
        }
    </style>
</head>
<body>

    <div class="glow-orb glow-orb-1"></div>
    <div class="glow-orb glow-orb-2"></div>

    <div class="container">
        <div class="admin-icon">
            <i data-lucide="shield-check" style="width: 32px; height: 32px;"></i>
        </div>

        <h2>Admin Login</h2>
        <p class="subtitle">Access the management console</p>

        <?php if($error != ""){ ?>
            <div class="error-msg">
                <i data-lucide="alert-circle" style="width: 16px; height: 16px; vertical-align: middle; margin-right: 4px;"></i>
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Admin Password" required>
            <button type="submit">Unlock Console</button>
        </form>

        <a href="home.html" class="back-link">← Back to selection</a>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>