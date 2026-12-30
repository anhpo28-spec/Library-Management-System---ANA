
<?php

class User
{
    private $conn;

    // Constructor
    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Check email already exists
    public function emailExists($email)
    {
        $sql = "SELECT UserID FROM users WHERE Email = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->num_rows > 0;
    }

    // Register new user
    public function register($fullName, $email, $password)
    {
        $sql = "INSERT INTO users
                (FullName, Email, Passwords, Roles)
                VALUES (?, ?, ?, 'Member')";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sss",
            $fullName,
            $email,
            $password
        );

        return $stmt->execute();
    }
}
