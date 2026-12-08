<?php
class Member {
    private mysqli $conn;

    public function __construct(mysqli $db) {
        $this->conn =$db;
    }

    public function getAll(): array {
        $result =$this->conn->query("SELECT * FROM members ORDER BY id ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt =$this->conn->prepare("SELECT * FROM members WHERE id = ?");
        $stmt->bind_param("i", $id);$stmt->execute();
        $res =$stmt->get_result()->fetch_assoc();
        return $res ?: null;
    }

    public function create(string $memberName, string $email, string$phone): bool {
        $stmt =$this->conn->prepare("INSERT INTO members (member_name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $memberName, $email,$phone);
        return $stmt->execute();
    }

    public function update(int $id, string$memberName, string $email, string$phone): bool {
        $stmt =$this->conn->prepare("UPDATE members SET member_name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("sssi", $memberName,$email, $phone,$id);
        return $stmt->execute();
    }

    public function delete(int $id): bool {
        $stmt =$this->conn->prepare("DELETE FROM members WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
