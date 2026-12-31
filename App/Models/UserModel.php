<?php
class UserModel
{
    private $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        require __DIR__ . '/../../Config/database.php';
        $this->conn = $conn;
    }

    public function findUser($email)
    {
        $sql = "SELECT UserID AS id, FullName AS full_name, Email AS email,
                       Passwords AS password, LOWER(Roles) AS role
                FROM Users WHERE Email = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function addMember($fullName, $email, $phoneNumber, $password, $gender)
    {
        $phoneNumber = $phoneNumber !== '' ? $phoneNumber : null;
        $gender = $gender !== '' ? $gender : null;
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO Users (FullName, Email, PhoneNumber, Passwords, Gender, Roles)
                VALUES (?, ?, ?, ?, ?, 'Member')";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, 'sssss', $fullName, $email, $phoneNumber, $hash, $gender);
        return mysqli_stmt_execute($stmt);
    }

    public function updatePassword($userId, $passwordHash)
    {
        $stmt = mysqli_prepare($this->conn, 'UPDATE Users SET Passwords = ? WHERE UserID = ?');
        mysqli_stmt_bind_param($stmt, 'si', $passwordHash, $userId);
        return mysqli_stmt_execute($stmt);
    }
}
