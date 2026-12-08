CREATE DATABASE IF NOT EXISTS tp10_perpustakaan;
USE tp10_perpustakaan;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS categories;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Tabel Kategori Buku
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    shelf_code VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- 2. Tabel Buku (Relasi FK ke categories)
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    stock INT NOT NULL DEFAULT 1,
    category_id INT NULL,
    CONSTRAINT fk_book_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. Tabel Anggota Perpustakaan
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- 4. Tabel Peminjaman (Relasi FK ke books dan members)
CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    loan_date DATE NOT NULL,
    return_date DATE NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Dipinjam',
    CONSTRAINT fk_loan_book
        FOREIGN KEY (book_id) REFERENCES books(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_loan_member
        FOREIGN KEY (member_id) REFERENCES members(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data Awal
INSERT INTO categories (category_name, shelf_code) VALUES
('Pemrograman & Komputer', 'RAK-A1'),
('Basis Data & Sistem Informasi', 'RAK-A2'),
('Matematika & Logika', 'RAK-B1');

INSERT INTO books (title, author, stock, category_id) VALUES
('Clean Code: A Handbook of Agile Software Craftsmanship', 'Robert C. Martin', 5, 1),
('Design Patterns: Elements of Reusable Object-Oriented Software', 'Erich Gamma et al.', 3, 1),
('Database System Concepts', 'Abraham Silberschatz', 4, 2);

INSERT INTO members (member_name, email, phone) VALUES
('Andi Saputra', 'andi.saputra@student.upi.edu', '081234567890'),
('Nadia Putri', 'nadia.putri@student.upi.edu', '082198765432'),
('Raka Pratama', 'raka.pratama@student.upi.edu', '085712349876');

INSERT INTO loans (book_id, member_id, loan_date, return_date, status) VALUES
(1, 1, '2026-12-01', '2026-12-08', 'Dipinjam'),
(3, 2, '2026-11-25', '2026-12-02', 'Dikembalikan');
