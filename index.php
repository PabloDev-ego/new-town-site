<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewTown SAMP - Login</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .login-box {
            background: linear-gradient(145deg, #0d1b2a 0%, #1b263b 100%);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 100, 255, 0.3), 
                        0 0 40px rgba(0, 100, 255, 0.1),
                        inset 0 1px 0 rgba(255, 255, 255, 0.1);
            border: 2px solid #0066ff;
        }

        .header-btn {
            background: #000;
            color: #0066ff;
            border: 2px solid #0066ff;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'Cairo', sans-serif;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .header-btn:hover {
            background: #0066ff;
            color: #000;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-image {
            width: 150px;
            height: 150px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        .title {
            font-size: 32px;
            font-weight: 700;
            color: #0066ff;
            margin-bottom: 10px;
            text-shadow: 0 0 20px rgba(0, 102, 255, 0.5);
        }

        .subtitle {
            font-size: 16px;
            color: #a0a0a0;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #0066ff;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid #0066ff;
            border-radius: 10px;
            color: #fff;
            font-family: 'Cairo', sans-serif;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            box-shadow: 0 0 20px rgba(0, 102, 255, 0.5);
            border-color: #00aaff;
        }

        .form-group input::placeholder {
            color: #666;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: #000;
            color: #0066ff;
            border: 2px solid #0066ff;
            border-radius: 10px;
            font-family: 'Cairo', sans-serif;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .login-btn:hover {
            background: #0066ff;
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 102, 255, 0.4);
        }

        .error-message {
            background: rgba(255, 0, 0, 0.2);
            border: 2px solid #ff0000;
            color: #ff4444;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        .success-message {
            background: rgba(0, 255, 0, 0.2);
            border: 2px solid #00ff00;
            color: #00ff00;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <button class="header-btn">
                <span>🏠</span>
                الرئيسية
            </button>
            
            <div class="logo-container">
                <img src="https://cdn.discordapp.com/attachments/1470797155555082263/1506769369450156103/rp_mta.png?ex=6a0f77d4&is=6a0e2654&hm=cab9bd82fe7c7a3207895a275363a53b4abc4831fb77d2afdda8aad0c38d289c&" alt="NewTown Logo" class="logo-image">
                <h1 class="title">NewTown</h1>
                <p class="subtitle">سجل دخولك للوصول إلى عالم المغامرة</p>
            </div>

            <?php
            if (isset($_GET['error'])) {
                echo '<div class="error-message">كلمة المرور غير صحيحة</div>';
            }
            ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" name="username" placeholder="أدخل اسم المستخدم" required>
                </div>
                
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" placeholder="أدخل كلمة المرور" required>
                </div>
                
                <button type="submit" class="login-btn">
                    تسجيل الدخول
                    <span>→</span>
                </button>
            </form>
        </div>
    </div>
</body>
</html>
