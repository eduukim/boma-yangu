<?php 
session_start();
include('config/db.php'); 

if (isset($_POST['register_btn'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $check_email = "SELECT email FROM users WHERE email='$email' LIMIT 1";
    $check_result = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "Email already registered!";
    } else {
        $query = "INSERT INTO users (full_name, email, password, role) VALUES ('$full_name', '$email', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "Registration Successful! Please login below.";
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed. Try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up | Boma Yangu</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="split-container">
        <div class="left-side">
            <div class="brand-overlay">
                <h1>JOIN US</h1>
                <p>Create an account to start managing properties</p>
            </div>
        </div>
        <div class="right-side">
            <div class="login-form-container">
                <h2>Create Account</h2>
                <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>
                <form action="register.php" method="POST">
                    <div class="form-group"><label>Full Name</label><input type="text" name="full_name" required></div>
                    <div class="form-group"><label>Email Address</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                    <div class="form-group">
                        <label>Register As</label>
                        <select name="role" class="custom-select" required>
                            <option value="tenant">Tenant</option>
                            <option value="caretaker">Caretaker</option>
                        </select>
                    </div>
                    <button type="submit" name="register_btn" class="login-btn">Sign Up</button>
                </form>
                <p class="signup-link">Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    </div>
</body>
</html>