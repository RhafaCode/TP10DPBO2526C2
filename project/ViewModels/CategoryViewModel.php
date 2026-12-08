<?php
require_once __DIR__ . '/BaseViewModel.php';
require_once __DIR__ . '/../Models/Category.php';

class CategoryViewModel extends BaseViewModel {
    private Category $model;

    public function __construct(mysqli $db) {
        $this->model = new Category($db);
    }

    public function index(): string {
        $categories = $this->model->getAll();
        $rowsHtml = '';

        if (empty($categories)) {
            $rowsHtml = '<tr><td colspan="4" class="text-center text-muted">Belum ada data kategori.</td></tr>';
        } else {
            foreach ($categories as $row) {
                $id = (int)$row['id'];
                $rowsHtml .= "<tr>
                    <td>{$id}</td>
                    <td>{$this->esc($row['category_name'])}</td>
                    <td><span class=\"badge bg-secondary\">{$this->esc($row['shelf_code'])}</span></td>
                    <td>
                        <a href=\"index.php?entity=categories&action=edit&id={$id}\" class=\"btn btn-sm btn-warning\">Edit</a>
                        <a href=\"index.php?entity=categories&action=delete&id={$id}\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Hapus kategori ini?')\">Delete</a>
                    </td>
                </tr>";
            }
        }

        return $this->renderTemplate(
            'categories/index.html',
            ['{{rows}}' => $rowsHtml],
            'Daftar Kategori - Perpustakaan MVVM',
            'categories'
        );
    }

    public function create(): string {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create(trim($_POST['category_name']), trim($_POST['shelf_code']));
            header("Location: index.php?entity=categories&action=index");
            exit;
        }

        return $this->renderTemplate(
            'categories/form.html',
            [
                '{{form_title}}'    => 'Tambah Kategori Baru',
                '{{form_action}}'   => 'index.php?entity=categories&action=create',
                '{{category_name}}' => '',
                '{{shelf_code}}'    => '',
                '{{submit_label}}'  => 'Simpan',
            ],
            'Tambah Kategori - Perpustakaan MVVM',
            'categories'
        );
    }

    public function edit(): string {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $category = $this->model->getById($id);
        if (!$category) {
            header("Location: index.php?entity=categories&action=index");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, trim($_POST['category_name']), trim($_POST['shelf_code']));
            header("Location: index.php?entity=categories&action=index");
            exit;
        }

        return $this->renderTemplate(
            'categories/form.html',
            [
                '{{form_title}}'    => 'Edit Kategori',
                '{{form_action}}'   => "index.php?entity=categories&action=edit&id={$id}",
                '{{category_name}}' => $this->esc($category['category_name']),
                '{{shelf_code}}'    => $this->esc($category['shelf_code']),
                '{{submit_label}}'  => 'Update',
            ],
            'Edit Kategori - Perpustakaan MVVM',
            'categories'
        );
    }

    public function delete(): void {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $this->model->delete($id);
        }
        header("Location: index.php?entity=categories&action=index");
        exit;
    }
}
