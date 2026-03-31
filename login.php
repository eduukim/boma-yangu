<?php
session_start();
include('config/db.php');

if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($user['role'] == 'caretaker') {
            header("Location: caretaker/dashboard.php");
        } else {
            header("Location: tenant/index.php");
        }
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Boma Yangu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #001b36 0%, #002b52 100%);
            color: white;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            padding: 50px 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
            text-align: center;
        }

        .logo { font-size: 2rem; font-weight: 700; margin-bottom: 10px; letter-spacing: 1px; }
        .logo span { color: #4caf50; }
        
        p.subtitle { opacity: 0.6; font-size: 0.9rem; margin-bottom: 35px; }

        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.85rem; color: #a5d6a7; margin-bottom: 8px; font-weight: 400; }
        
        .form-group input {
            width: 100%;
            padding: 14px 18px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            font-size: 0.95rem;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #4caf50;
            background: rgba(0, 0, 0, 0.5);
            box-shadow: 0 0 15px rgba(76, 175, 80, 0.2);
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.2);
        }

        .login-btn:hover {
            background: #388e3c;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(76, 175, 80, 0.3);
        }

        .footer-links { margin-top: 30px; font-size: 0.85rem; opacity: 0.8; }
        .footer-links a { color: #4caf50; text-decoration: none; font-weight: 600; }
        .footer-links a:hover { text-decoration: underline; }

        .error-msg {
            background: rgba(255, 82, 82, 0.1);
            color: #ff8a80;
            padding: 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 82, 82, 0.2);
        }

        .back-home {
            display: inline-block;
            margin-top: 20px;
            color: rgba(255,255,255,0.4);
            text-decoration: none;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo">BOMA <span>YANGU</span></div>
        <p class="subtitle">Welcome back to your estate portal</p>

        <?php if(isset($error)): ?>
            <div class="error-msg">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" name="login_btn" class="login-btn">Sign In to Account</button>
        </form>

        <div class="footer-links">
            Don't have an account? <a href="register.php">Sign Up Now</a>
        </div>

        <a href="index.php" class="back-home">&larr; Back to Landing Page</a>
    </div>

</body>
</html>