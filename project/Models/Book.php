<?php
class Book {
    private mysqli $conn;

    public function __construct(mysqli $db) {
        $this->conn =$db;
    }

    public function getAll(): array {
        $sql = "SELECT books.*, categories.category_name, categories.shelf_code 
                FROM books 
                LEFT JOIN categories ON books.category_id = categories.id 
                ORDER BY books.id ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt =$this->conn->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);$stmt->execute();
        $res =$stmt->get_result()->fetch_assoc();
        return $res ?: null;
    }

    public function create(string $title, string$author, int $stock, ?int $categoryId): bool {
        $stmt =$this->conn->prepare(
            "INSERT INTO books (title, author, stock, category_id) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssii", $title,$author, $stock,$categoryId);
        return $stmt->execute();
    }

    public function update(int $id, string $title, string$author, int $stock, ?int $categoryId): bool {
        $stmt =$this->conn->prepare(
            "UPDATE books SET title = ?, author = ?, stock = ?, category_id = ? WHERE id = ?"
        );
        $stmt->bind_param("ssiii", $title, $author,$stock, $categoryId,$id);
        return $stmt->execute();
    }

    public function delete(int $id): bool {
        $stmt =$this->conn->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
