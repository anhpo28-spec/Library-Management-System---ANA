<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff login</title>
    <link rel="stylesheet" href="App/Views/auth/auth.css">
</head>
<body>
<div class="card">
    <span class="tag">ANA LIBRARY · STAFF</span>
    <h1>Staff login</h1>
    <p class="sub">Sign in with your staff account to access the library management system.</p>


    <form method="POST" action="auth.php?action=staff-login">
        <label>Staff email</label>
        <input type="email" name="login" placeholder="Enter your staff email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <button type="submit">Log in to staff portal</button>
    </form>

    <div class="help">
        <b>Need help signing in?</b><br>
        Contact your library administrator for help with your staff account.
    </div>
    <a class="box back" href="auth.php?action=login">← Back to member login</a>
</div>
</body>
</html>
