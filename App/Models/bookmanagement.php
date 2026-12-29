<?php
    // Add book
    










// Edit book information
function getBook(mysqli $conn, int $id): ?array
{
    $stmt = $conn->prepare('SELECT * FROM Books WHERE BookID = ?');
    $stmt->execute([$id]);
    return $stmt->get_result()->fetch_assoc();
}

function getCategories(mysqli $conn): array
{
    return $conn->query('SELECT * FROM Categories')->fetch_all(MYSQLI_ASSOC);
}