<?php
require_once __DIR__ . '/../Models/UserModel.php';

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Login member
    public function login()
    {
        $error = '';
        $success = '';
        if (isset($_GET['registered'])) {
            $success = 'Sign up successful. Please log in.';
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $error = $this->checkLogin('member');
        }
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function showMemberLogin()
    {
        $error = '';
        $success = '';
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function showStaffLogin()
    {
        $error = '';
        require __DIR__ . '/../Views/auth/staff-login.php';
    }

    public function showRegister()
    {
        $error = '';
        $fullName = '';
        $email = '';
        $phoneNumber = '';
        $gender = '';
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function switchRole()
    {
        header('Location: auth.php?action=member-login');
        exit;
    }

    // Login staff
    public function staffLogin()
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $error = $this->checkLogin('staff');
        }
        require __DIR__ . '/../Views/auth/staff-login.php';
    }

    // Use the same form, but different roles
    private function checkLogin($role)
    {
        $email = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findUser($email);

        if (!$user || $user['role'] !== $role) {
            return 'Wrong account or password.';
        }

        $passwordHash = $user['password'];
        if (!password_verify($password, $passwordHash)) {
            if (password_get_info($passwordHash)['algoName'] !== 'unknown'
                || !hash_equals($passwordHash, $password)) {
                return 'Wrong account or password.';
            }

            if (!$this->userModel->updatePassword($user['id'], password_hash($password, PASSWORD_DEFAULT))) {
                return 'Could not securely update your password. Please try again or contact the administrator.';
            }
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        // header.php read information from $_SESSION['user']
        $_SESSION['user'] = [
            'name' => $user['full_name'],
            'active_role' => $user['role'],
            'roles' => [$user['role']],
        ];

        header('Location: index.php');
        exit;
    }

    // Register
    public function register()
    {
        $error = '';
        $fullName = '';
        $email = '';
        $phoneNumber = '';
        $gender = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phoneNumber = trim($_POST['phone_number'] ?? '');
            $gender = $_POST['gender'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            $phoneDigits = preg_replace('/\D+/', '', $phoneNumber);

            if ($fullName == '' || $email == '' || $password == '') {
                $error = 'Please fill in all fields.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Email is not valid.';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters.';
            } elseif ($password != $confirm) {
                $error = 'Passwords do not match.';
            } elseif (!isset($_POST['agree'])) {
                $error = 'Please agree to the Terms of Use.';
            } elseif ($this->userModel->findUser($email)) {
                $error = 'This email is already registered.';
            } else {
                if ($this->userModel->addMember($fullName, $email, $phoneNumber, $password, $gender)) {
                    header('Location: auth.php?action=login&registered=1');
                    exit;
                }
                $error = 'Unable to create the account. Please try again.';
            }
        }
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function logout()
    {
        session_destroy();
        header('Location: auth.php');
        exit;
    }
}
