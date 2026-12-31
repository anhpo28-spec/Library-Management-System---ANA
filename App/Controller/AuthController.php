<?php

require_once __DIR__ . '/../Models/user.php';

class AuthController
{

    private $user;

    // Constructor
    public function __construct($db)
    {
        $this->user = new User($db);
    }

    // Show register page
    public function register()
    {
        require_once __DIR__ . '/../Views/auth/register.php';
    }


    // func register
    public function registerSubmit()
    {
        // Only accept POST request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        // Get data from form
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Check empty fields
        if (
            $fullName === '' ||
            $email === '' ||
            $password === '' ||
            $confirmPassword === ''
        ) {
            exit('Please fill in all fields!');
        }

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            exit('Invalid email address!');
        }

        // Check password confirmation
        if ($password !== $confirmPassword) {
            exit('Passwords do not match!');
        }

        // Check email exists
        if ($this->user->emailExists($email)) {
            exit('Email already exists!');
        }

        // Hash password
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Save user to database
        $result = $this->user->register(
            $fullName,
            $email,
            $hashedPassword
        );

        // Check result
        if ($result) {
            echo "Registration successful!";
        } else {
            echo "Registration failed!";
        }
    }

    //func logout
    public function logout()
    {
        // Start session if not started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Clear all session data
        $_SESSION = [];

        // Delete session cookie
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Destroy session
        session_destroy();

        // Redirect to login page
        header('Location: index.php?url=auth/login');
        exit;
    }
}