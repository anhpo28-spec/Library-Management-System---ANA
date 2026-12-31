<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in</title>
    <!-- <link rel="stylesheet" href="App/Views/auth/auth.css"> -->

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: #f5f5f5;
            color: #17332b;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 440px;
            min-height: 540px;
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 16px;
            padding: 32px 38px;
        }
        h1 { font-size: 26px; margin-bottom: 10px; }
        .center { text-align: center; }
        .line { border-bottom: 4px solid #2e9be6; }
        .sub { font-size: 13px; color: #6b7672; margin-bottom: 30px; }
        label { display: block; font-size: 12px; font-weight: bold; margin: 14px 0 7px; }
        input[type=text], input[type=email], input[type=password] {
            width: 100%;
            padding: 11px 10px;
            border: 1px solid #e2e5e4;
            border-radius: 7px;
            font-size: 13px;
        }
        input[type=tel], select {
            width: 100%;
            padding: 11px 10px;
            border: 1px solid #e2e5e4;
            border-radius: 7px;
            font-size: 13px;
        }
        .row { display: flex; justify-content: space-between; margin: 16px 0 24px; font-size: 12px; color: #6b7672; }
        a { color: #1b5e4b; font-weight: bold; text-decoration: none; }
        button {
            width: 100%;
            padding: 12px;
            background: #1b5e4b;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }
        input + button { margin-top: 18px; }
        .bottom { text-align: center; font-size: 12px; color: #6b7672; margin: 30px 0 0; padding-bottom: 16px; }
        .box {
            display: block;
            text-align: center;
            font-size: 12px;
            border: 1px solid #e2e5e4;
            border-radius: 7px;
            padding: 12px;
            margin-top: 55px;
            color: #6b7672;
        }
        .back { margin-top: 12px; color: #1b5e4b; }
        .tag { display: inline-block; font-size: 10px; font-weight: bold; background: #eef5ef; padding: 5px 8px; border-radius: 4px; margin-bottom: 14px; }
        .help { background: #f1f6ef; border-radius: 7px; padding: 12px; font-size: 12px; margin-top: 50px; line-height: 1.6; color: #55635e; }
        .error, .success { font-size: 13px; padding: 9px; border-radius: 6px; }
        .error { background: #fdeaea; color: #b3261e; }
        .success { background: #e8f5ec; color: #1b5e4b; }

    </style>
</head>
<body>
<div class="card">
    <h1 class="center">Welcome back!</h1>
    <p class="sub center">Log in to your library account.</p>

    <?php if (!empty($success)): ?>
    <p class="success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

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
