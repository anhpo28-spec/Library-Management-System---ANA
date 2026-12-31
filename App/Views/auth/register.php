
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Library Management System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8faf9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #183c32;
        }

        .register-container {
            width: 100%;
            max-width: 610px;
            padding: 45px 55px;
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 45px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"],
        select {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 9px;
            font-size: 14px;
        }

        .terms {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #777;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .terms input {
            width: 17px;
            height: 17px;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #17634f;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #124d3e;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #777;
            font-size: 14px;
        }

        .login-link a {
            color: #17634f;
            font-weight: bold;
            text-decoration: none;
            margin-left: 8px;
        }
        .error {
            background: #fdeaea;
            color: #b3261e;
            padding: 12px;
            border-radius: 9px;
        }
    </style>
</head>

<body>

    <div class="register-container">

        <h1>Create an account</h1>

        <p class="subtitle">
            Fill in your details to become a library member.
        </p>

        <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="auth.php?action=register">

            <div class="form-group">
                <label>Full Name</label>
                <input
                    type="text"
                    name="full_name"
                    value="<?= htmlspecialchars($fullName) ?>"
                    placeholder="e.g., Your name.."
                    required
                >
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?= htmlspecialchars($email) ?>"
                    placeholder="yourname@email.vn"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm password"
                    required
                >
            </div>

            <div class="terms">
                <input type="checkbox" name="agree" required>
                <span>
                    I agree to the Terms of Use and Privacy Policy.
                </span>
            </div>

            <button type="submit">
                Sign up
            </button>

        </form>

        <p class="login-link">
            Have an account?
            <a href="auth.php?action=member-login">Log in</a>
        </p>

    </div>

</body>
</html>
