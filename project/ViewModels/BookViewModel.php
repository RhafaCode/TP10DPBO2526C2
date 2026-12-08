<?php
require_once __DIR__ . '/BaseViewModel.php';
require_once __DIR__ . '/../Models/Book.php';
require_once __DIR__ . '/../Models/Category.php';

class BookViewModel extends BaseViewModel {
    private Book $bookModel;
    private Category $categoryModel;

    public function __construct(mysqli $db) {
        $this->bookModel = new Book($db);
        $this->categoryModel = new Category($db);
    }

    private function buildCategoryOptions(?int $selectedId = null): string {
        $categories = $this->categoryModel->getAll();
        $options = '<option value="">-- Pilih Kategori --</option>';
        foreach ($categories as $cat) {
            $catId = (int)$cat['id'];
            $selected = ($selectedId !== null && $selectedId === $catId) ? 'selected' : '';
            $label = $this->esc($cat['category_name']) . ' (' . $this->esc($cat['shelf_code']) . ')';
            $options .= "<option value=\"{$catId}\" {$selected}>{$label}</option>";
        }
        return $options;
    }

    public function index(): string {
        $books = $this->bookModel->getAll();
        $rowsHtml = '';

        if (empty($books)) {
            $rowsHtml = '<tr><td colspan="6" class="text-center text-muted">Belum ada data buku.</td></tr>';
        } else {
            foreach ($books as $row) {
                $id = (int)$row['id'];
                $categoryLabel = $row['category_name']
                    ? $this->esc($row['category_name']) . ' <span class="badge bg-info text-dark">' . $this->esc($row['shelf_code']) . '</span>'
                    : '<span class="text-muted">-</span>';

                $rowsHtml .= "<tr>
                    <td>{$id}</td>
                    <td>{$this->esc($row['title'])}</td>
                    <td>{$this->esc($row['author'])}</td>
                    <td>{$this->esc($row['stock'])}</td>
                    <td>{$categoryLabel}</td>
                    <td>
                        <a href=\"index.php?entity=books&action=edit&id={$id}\" class=\"btn btn-sm btn-warning\">Edit</a>
                        <a href=\"index.php?entity=books&action=delete&id={$id}\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Hapus buku ini?')\">Delete</a>
                    </td>
                </tr>";
            }
        }

        return $this->renderTemplate(
            'books/index.html',
            ['{{rows}}' => $rowsHtml],
            'Daftar Buku - Perpustakaan MVVM',
            'books'
        );
    }

    public function create(): string {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
            $this->bookModel->create(
                trim($_POST['title']),
                trim($_POST['author']),
                (int)$_POST['stock'],
                $categoryId
            );
            header("Location: index.php?entity=books&action=index");
            exit;
        }

        return $this->renderTemplate(
            'books/form.html',
            [
                '{{form_title}}'       => 'Tambah Buku Baru',
                '{{form_action}}'      => 'index.php?entity=books&action=create',
                '{{title}}'            => '',
                '{{author}}'           => '',
                '{{stock}}'            => '1',
                '{{category_options}}' => $this->buildCategoryOptions(),
                '{{submit_label}}'     => 'Simpan',
            ],
            'Tambah Buku - Perpustakaan MVVM',
            'books'
        );
    }

    public function edit(): string {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $book = $this->bookModel->getById($id);
        if (!$book) {
            header("Location: index.php?entity=books&action=index");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
            $this->bookModel->update(
                $id,
                trim($_POST['title']),
                trim($_POST['author']),
                (int)$_POST['stock'],
                $categoryId
            );
            header("Location: index.php?entity=books&action=index");
            exit;
        }

        $selectedCat = $book['category_id'] !== null ? (int)$book['category_id'] : null;

        return $this->renderTemplate(
            'books/form.html',
            [
                '{{form_title}}'       => 'Edit Data Buku',
                '{{form_action}}'      => "index.php?entity=books&action=edit&id={$id}",
                '{{title}}'            => $this->esc($book['title']),
                '{{author}}'           => $this->esc($book['author']),
                '{{stock}}'            => $this->esc($book['stock']),
                '{{category_options}}' => $this->buildCategoryOptions($selectedCat),
                '{{submit_label}}'     => 'Update',
            ],
            'Edit Buku - Perpustakaan MVVM',
            'books'
        );
    }

    public function delete(): void {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $this->bookModel->delete($id);
        }
        header("Location: index.php?entity=books&action=index");
        exit;
    }
}
