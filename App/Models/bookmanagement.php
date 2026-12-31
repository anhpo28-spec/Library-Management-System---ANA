<?php
class Book
{
    private $conn;   

    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    // Add books
    public function insert($data)
    {
        $sql = "INSERT INTO books
                (BookName, Author, CategoryID, TotalQuantity, ISBN, Image, Publisher, PublicationYear)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssiissss', ...$data);
        return $stmt->execute();
    }
    // Edit books
    public function find($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE BookID = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }


    public function categories()
    {
        $result = $this->conn->query("SELECT * FROM categories");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function update($data)
    {
        $sql = "UPDATE books SET
                    BookName = ?, Author = ?, CategoryID = ?, TotalQuantity = ?,
                    ISBN = ?, Image = COALESCE(?, Image), Publisher = ?, PublicationYear = ?
                WHERE BookID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssiissssi', ...$data);
        return $stmt->execute();
    }
}