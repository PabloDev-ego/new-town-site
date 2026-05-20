<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

$username = $_SESSION['username'];

// Get user data from database
$stmt = $conn->prepare("SELECT * FROM players WHERE name = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Get player skin/outfit information
// Adjust column names based on your SAMP database structure
$skin = isset($user['skin']) ? $user['skin'] : 0;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewTown SAMP - Welcome</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0a0a0a 100%);
            min-height: 100vh;
            color: #fff;
        }

        .header {
            background: linear-gradient(145deg, #0d1b2a 0%, #1b263b 100%);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0066ff;
            box-shadow: 0 5px 20px rgba(0, 102, 255, 0.3);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .logo h1 {
            font-size: 28px;
            color: #0066ff;
            font-weight: 700;
            text-shadow: 0 0 15px rgba(0, 102, 255, 0.5);
        }

        .nav-btn {
            background: #000;
            color: #0066ff;
            border: 2px solid #0066ff;
            padding: 10px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'Cairo', sans-serif;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-btn:hover {
            background: #0066ff;
            color: #000;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 50px;
        }

        .welcome-title {
            font-size: 48px;
            color: #0066ff;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 0 30px rgba(0, 102, 255, 0.5);
        }

        .welcome-subtitle {
            font-size: 20px;
            color: #a0a0a0;
        }

        .player-info {
            background: linear-gradient(145deg, #0d1b2a 0%, #1b263b 100%);
            border-radius: 20px;
            padding: 40px;
            border: 2px solid #0066ff;
            box-shadow: 0 20px 60px rgba(0, 100, 255, 0.3);
            margin-bottom: 30px;
        }

        .player-info h2 {
            font-size: 28px;
            color: #0066ff;
            margin-bottom: 30px;
            text-align: center;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-card {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid #0066ff;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 102, 255, 0.3);
        }

        .info-card h3 {
            color: #0066ff;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .info-card p {
            color: #fff;
            font-size: 24px;
            font-weight: 700;
        }

        .skin-display {
            background: rgba(0, 0, 0, 0.3);
            border: 2px solid #0066ff;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            margin-top: 30px;
        }

        .skin-display h3 {
            color: #0066ff;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .skin-info {
            font-size: 18px;
            color: #a0a0a0;
        }

        .skin-number {
            font-size: 36px;
            color: #0066ff;
            font-weight: 700;
            margin-top: 10px;
        }

        .logout-btn {
            background: #ff0000;
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'Cairo', sans-serif;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .logout-btn:hover {
            background: #cc0000;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 0, 0, 0.4);
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="https://cdn.discordapp.com/attachments/1470797155555082263/1506769369450156103/rp_mta.png?ex=6a0f77d4&is=6a0e2654&hm=cab9bd82fe7c7a3207895a275363a53b4abc4831fb77d2afdda8aad0c38d289c&" alt="NewTown Logo">
            <h1>NewTown</h1>
        </div>
        <a href="logout.php" class="nav-btn">تسجيل الخروج</a>
    </div>

    <div class="container">
        <div class="welcome-section">
            <h1 class="welcome-title">Welcome to NewTown Site</h1>
            <p class="welcome-subtitle">مرحباً بك في موقع سيرفر NewTown</p>
        </div>

        <div class="player-info">
            <h2>معلومات اللاعب</h2>
            <div class="info-grid">
                <div class="info-card">
                    <h3>اسم اللاعب</h3>
                    <p><?php echo htmlspecialchars($username); ?></p>
                </div>
                <div class="info-card">
                    <h3>رقم السكن (Skin)</h3>
                    <p><?php echo $skin; ?></p>
                </div>
                <?php if (isset($user['score'])): ?>
                <div class="info-card">
                    <h3>النقاط</h3>
                    <p><?php echo $user['score']; ?></p>
                </div>
                <?php endif; ?>
                <?php if (isset($user['money'])): ?>
                <div class="info-card">
                    <h3>المال</h3>
                    <p>$<?php echo number_format($user['money']); ?></p>
                </div>
                <?php endif; ?>
            </div>

            <div class="skin-display">
                <h3>ما يرتديه اللاعب في السيرفر</h3>
                <p class="skin-info">Skin ID: <span class="skin-number"><?php echo $skin; ?></span></p>
                <p class="skin-info" style="margin-top: 15px;">
                    أنت ترتدي السكن رقم <strong><?php echo $skin; ?></strong> في سيرفر SAMP
                </p>
            </div>
        </div>
    </div>
</body>
</html>
