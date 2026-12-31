<?php
class Book
{
    private $conn;   

    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    // Thêm sách
    public function insert($data)
    {
        $sql = "INSERT INTO books
                (BookName, Author, CategoryID, TotalQuantity, ISBN, Image, Publisher, PublicationYear)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }
    // sửa sách
    public function find($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE BookID = ?");
        $stmt->execute([$id]);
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
        return $stmt->execute($data);
    }
}