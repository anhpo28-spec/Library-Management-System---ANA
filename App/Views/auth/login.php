<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in</title>
    <link rel="stylesheet" href="App/Views/auth/auth.css">
</head>
<body>
<div class="card">
    <h1 class="center">Welcome back!</h1>
    <p class="sub center">Log in to your library account.</p>

    <form method="POST" action="auth.php?action=login">
        <label>Email</label>
        <input type="email" name="login" placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••••" required>

        <div class="row">
            <span><input type="checkbox" name="remember"> Remember me</span>
            <a href="#">Forgot password?</a>
        </div>

        <button type="submit">Log in</button>
    </form>

    <p class="bottom">Don't have an account? <a href="auth.php?action=register">Sign up now</a></p>
    <div class="box">Library staff? <a href="auth.php?action=staff-login">Go to staff login →</a></div>
</div>
</body>
</html>
