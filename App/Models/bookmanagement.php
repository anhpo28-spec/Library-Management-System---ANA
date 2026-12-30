<?php
class Book
{
    public function __construct(private mysqli $conn) {}

    // ===== ADD BOOK =====
    public function insert(array $values): bool
    {
        $sql = 'INSERT INTO books (BookName, Author, CategoryID, TotalQuantity, ISBN, Image,
                    Publisher, PublicationYear)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        return $this->conn->prepare($sql)->execute($values);
    }

    // ===== EDIT BOOK =====
    public function find(int $id): ?array
    {
        $stmt = $this->conn->prepare('SELECT * FROM books WHERE BookID = ?');
        $stmt->execute([$id]);
        return $stmt->get_result()->fetch_assoc();
    }

    public function categories(): array
    {
        return $this->conn->query('SELECT * FROM categories')->fetch_all(MYSQLI_ASSOC);
    }

    public function update(array $values): bool
    {
        $sql = 'UPDATE books SET BookName = ?, Author = ?, CategoryID = ?, TotalQuantity = ?,
                    ISBN = ?, Image = COALESCE(?, Image), Publisher = ?, PublicationYear = ?
                WHERE BookID = ?';
        return $this->conn->prepare($sql)->execute($values);
    }
}