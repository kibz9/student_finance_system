<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Finance System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="neon-body">

<div class="auth-container">
    <div class="auth-box neon-card">
        <h2 class="app-title">💰 Student Finance System</h2>

        <form action="login_process.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
    </div>
</div>

</body>
</html>