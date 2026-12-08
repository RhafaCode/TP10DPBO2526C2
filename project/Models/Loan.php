<?php
class Loan {
    private mysqli $conn;

    public function __construct(mysqli $db) {
        $this->conn =$db;
    }

    public function getAll(): array {
        $sql = "SELECT loans.*, books.title AS book_title, members.member_name 
                FROM loans 
                INNER JOIN books ON loans.book_id = books.id 
                INNER JOIN members ON loans.member_id = members.id 
                ORDER BY loans.id ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt =$this->conn->prepare("SELECT * FROM loans WHERE id = ?");
        $stmt->bind_param("i", $id);$stmt->execute();
        $res =$stmt->get_result()->fetch_assoc();
        return $res ?: null;
    }

    public function create(int $bookId, int $memberId, string$loanDate, string $returnDate, string$status): bool {
        $stmt =$this->conn->prepare(
            "INSERT INTO loans (book_id, member_id, loan_date, return_date, status) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iisss", $bookId, $memberId,$loanDate, $returnDate,$status);
        return $stmt->execute();
    }

    public function update(int $id, int$bookId, int $memberId, string$loanDate, string $returnDate, string$status): bool {
        $stmt =$this->conn->prepare(
            "UPDATE loans SET book_id = ?, member_id = ?, loan_date = ?, return_date = ?, status = ? WHERE id = ?"
        );
        $stmt->bind_param("iisssi", $bookId,$memberId, $loanDate,$returnDate, $status,$id);
        return $stmt->execute();
    }

    public function delete(int $id): bool {
        $stmt =$this->conn->prepare("DELETE FROM loans WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
