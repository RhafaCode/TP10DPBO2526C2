# TP10DPBO2526C2

## Janji
Saya Rhafa Farell Valeno dengan NIM 2508020 mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek. Saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.


## 1. Desain Program

Aplikasi web **Sistem Manajemen Perpustakaan** dibangun menggunakan **PHP Native (OOP)** dan database **MySQL/MariaDB** dengan pola arsitektur **Model-View-ViewModel (MVVM) 

### A. Desain Arsitektur MVVM
* **Entry Point (`project/index.php`):** Membaca parameter `entity` dan `action` dari URL, lalu meneruskannya ke kelas ViewModel yang sesuai.
* **Config (`project/config/Database.php`):** Mengelola koneksi database MySQLi secara OOP (`utf8mb4`).
* **Models (`project/Models/`):** Bertanggung jawab atas seluruh operasi query SQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE`, `JOIN`) dengan *Prepared Statements* untuk mencegah *SQL Injection*:
  * `Category.php` -> Tabel `categories`
  * `Book.php` -> Tabel `books` (relasi ke `categories`)
  * `Member.php` -> Tabel `members`
  * `Loan.php` -> Tabel `loans` (relasi ke `books` dan `members`)
* **ViewModels (`project/ViewModels/`):** Mengambil data dari Model, memproses logika *request* `$_GET`/`$_POST`, mensanitasi seluruh output menggunakan `htmlspecialchars()`, lalu melakukan *data binding* ke template HTML menggunakan `file_get_contents()` dan `str_replace()`:
  * `BaseViewModel.php`
  * `CategoryViewModel.php`
  * `BookViewModel.php`
  * `MemberViewModel.php`
  * `LoanViewModel.php`
* **Views (`project/Views/*.html`):** Seluruh tampilan menggunakan berkas `.html` murni **tanpa tag PHP**, hanya berisi struktur HTML/Bootstrap 5 dan placeholder `{{...}}`.

### B. Desain Database (`tp10_perpustakaan`)
Terdiri dari **4 tabel** dan **3 relasi Primary Key – Foreign Key**:

    +-----------------+       +-----------------+       +-----------------+       +-----------------+
    |   categories    |       |      books      |       |      loans      |       |     members     |
    +-----------------+       +-----------------+       +-----------------+       +-----------------+
    | PK id           |<---+  | PK id           |<---+  | PK id           |  +--->| PK id           |
    |    category_name|    |  |    title        |    +--| FK book_id      |  |    |    member_name  |
    |    shelf_code   |    |  |    author       |       | FK member_id    |--+    |    email        |
    +-----------------+    |  |    stock        |       |    loan_date    |       |    phone        |
                           +--| FK category_id  |       |    return_date  |       +-----------------+
                              +-----------------+       |    status       |
                                                        +-----------------+

---

## 2. Penjelasan Alur Program
1. Pengguna mengakses `project/index.php` (default menampilkan daftar buku pada `entity=books&action=index`).
2. `index.php` menginstansiasi ViewModel yang diminta (`BookViewModel`, `CategoryViewModel`, `MemberViewModel`, atau `LoanViewModel`).
3. Untuk operasi **Read** atau menampilkan **Form Create/Edit**, ViewModel mengambil data dari Model, menyiapkan HTML baris tabel / opsi `<select>` dengan sanitasi `htmlspecialchars()`, memuat template `.html` murni lewat `file_get_contents()`, dan mengganti placeholder `{{...}}` via `str_replace()`.
4. Untuk operasi **Create (`POST`)**, **Update (`POST`)**, dan **Delete (`GET`)**, ViewModel meneruskan data ke Model untuk dieksekusi di MariaDB lalu melakukan *redirect* kembali ke halaman daftar tabel terkait.

---

## 3. Cara Menjalankan Program
1. Impor skrip SQL `project/database/tp10_perpustakaan.sql` ke MySQL/MariaDB.
2. Masuk ke folder `project/` dan jalankan server PHP lokal:

       cd project
       php -S localhost:8000

3. Buka `http://localhost:8000` di browser.
