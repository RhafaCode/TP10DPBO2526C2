<?php
require_once __DIR__ . '/BaseViewModel.php';
require_once __DIR__ . '/../Models/Member.php';

class MemberViewModel extends BaseViewModel {
    private Member $model;

    public function __construct(mysqli $db) {
        $this->model = new Member($db);
    }

    public function index(): string {
        $members = $this->model->getAll();
        $rowsHtml = '';

        if (empty($members)) {
            $rowsHtml = '<tr><td colspan="5" class="text-center text-muted">Belum ada data anggota.</td></tr>';
        } else {
            foreach ($members as $row) {
                $id = (int)$row['id'];
                $rowsHtml .= "<tr>
                    <td>{$id}</td>
                    <td>{$this->esc($row['member_name'])}</td>
                    <td>{$this->esc($row['email'])}</td>
                    <td>{$this->esc($row['phone'])}</td>
                    <td>
                        <a href=\"index.php?entity=members&action=edit&id={$id}\" class=\"btn btn-sm btn-warning\">Edit</a>
                        <a href=\"index.php?entity=members&action=delete&id={$id}\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Hapus anggota ini?')\">Delete</a>
                    </td>
                </tr>";
            }
        }

        return $this->renderTemplate(
            'members/index.html',
            ['{{rows}}' => $rowsHtml],
            'Daftar Anggota - Perpustakaan MVVM',
            'members'
        );
    }

    public function create(): string {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create(
                trim($_POST['member_name']),
                trim($_POST['email']),
                trim($_POST['phone'])
            );
            header("Location: index.php?entity=members&action=index");
            exit;
        }

        return $this->renderTemplate(
            'members/form.html',
            [
                '{{form_title}}'   => 'Tambah Anggota Baru',
                '{{form_action}}'  => 'index.php?entity=members&action=create',
                '{{member_name}}'  => '',
                '{{email}}'        => '',
                '{{phone}}'        => '',
                '{{submit_label}}' => 'Simpan',
            ],
            'Tambah Anggota - Perpustakaan MVVM',
            'members'
        );
    }

    public function edit(): string {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $member = $this->model->getById($id);
        if (!$member) {
            header("Location: index.php?entity=members&action=index");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update(
                $id,
                trim($_POST['member_name']),
                trim($_POST['email']),
                trim($_POST['phone'])
            );
            header("Location: index.php?entity=members&action=index");
            exit;
        }

        return $this->renderTemplate(
            'members/form.html',
            [
                '{{form_title}}'   => 'Edit Data Anggota',
                '{{form_action}}'  => "index.php?entity=members&action=edit&id={$id}",
                '{{member_name}}'  => $this->esc($member['member_name']),
                '{{email}}'        => $this->esc($member['email']),
                '{{phone}}'        => $this->esc($member['phone']),
                '{{submit_label}}' => 'Update',
            ],
            'Edit Anggota - Perpustakaan MVVM',
            'members'
        );
    }

    public function delete(): void {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $this->model->delete($id);
        }
        header("Location: index.php?entity=members&action=index");
        exit;
    }
}
