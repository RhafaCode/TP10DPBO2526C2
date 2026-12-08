<?php
class Category {
    private mysqli $conn;

    public function __construct(mysqli $db) {
        $this->conn =$db;
    }

    public function getAll(): array {
        $result =$this->conn->query("SELECT * FROM categories ORDER BY id ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt =$this->conn->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);$stmt->execute();
        $res =$stmt->get_result()->fetch_assoc();
        return $res ?: null;
    }

    public function create(string $categoryName, string$shelfCode): bool {
        $stmt =$this->conn->prepare("INSERT INTO categories (category_name, shelf_code) VALUES (?, ?)");
        $stmt->bind_param("ss", $categoryName,$shelfCode);
        return $stmt->execute();
    }

    public function update(int $id, string $categoryName, string$shelfCode): bool {
        $stmt =$this->conn->prepare("UPDATE categories SET category_name = ?, shelf_code = ? WHERE id = ?");
        $stmt->bind_param("ssi", $categoryName, $shelfCode,$id);
        return $stmt->execute();
    }

    public function delete(int $id): bool {
        $stmt =$this->conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
