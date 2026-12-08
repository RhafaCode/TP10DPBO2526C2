<?php
require_once __DIR__ . '/BaseViewModel.php';
require_once __DIR__ . '/../Models/Loan.php';
require_once __DIR__ . '/../Models/Book.php';
require_once __DIR__ . '/../Models/Member.php';

class LoanViewModel extends BaseViewModel {
    private Loan $loanModel;
    private Book $bookModel;
    private Member $memberModel;

    public function __construct(mysqli $db) {
        $this->loanModel = new Loan($db);
        $this->bookModel = new Book($db);
        $this->memberModel = new Member($db);
    }

    private function buildBookOptions(?int $selectedId = null): string {
        $books = $this->bookModel->getAll();
        $options = '<option value="">-- Pilih Buku --</option>';
        foreach ($books as $book) {
            $bId = (int)$book['id'];
            $selected = ($selectedId !== null && $selectedId === $bId) ? 'selected' : '';
            $options .= "<option value=\"{$bId}\" {$selected}>{$this->esc($book['title'])}</option>";
        }
        return $options;
    }

    private function buildMemberOptions(?int $selectedId = null): string {
        $members = $this->memberModel->getAll();
        $options = '<option value="">-- Pilih Anggota --</option>';
        foreach ($members as $member) {
            $mId = (int)$member['id'];
            $selected = ($selectedId !== null && $selectedId === $mId) ? 'selected' : '';
            $options .= "<option value=\"{$mId}\" {$selected}>{$this->esc($member['member_name'])}</option>";
        }
        return $options;
    }

    private function buildStatusOptions(string $currentStatus = 'Dipinjam'): string {
        $statuses = ['Dipinjam', 'Dikembalikan'];
        $options = '';
        foreach ($statuses as $st) {
            $selected = ($currentStatus === $st) ? 'selected' : '';
            $options .= "<option value=\"{$st}\" {$selected}>{$st}</option>";
        }
        return $options;
    }

    public function index(): string {
        $loans = $this->loanModel->getAll();
        $rowsHtml = '';

        if (empty($loans)) {
            $rowsHtml = '<tr><td colspan="7" class="text-center text-muted">Belum ada data peminjaman.</td></tr>';
        } else {
            foreach ($loans as $row) {
                $id = (int)$row['id'];
                $badgeClass = $row['status'] === 'Dikembalikan' ? 'bg-success' : 'bg-warning text-dark';
                $rowsHtml .= "<tr>
                    <td>{$id}</td>
                    <td>{$this->esc($row['book_title'])}</td>
                    <td>{$this->esc($row['member_name'])}</td>
                    <td>{$this->esc($row['loan_date'])}</td>
                    <td>{$this->esc($row['return_date'])}</td>
                    <td><span class=\"badge {$badgeClass}\">{$this->esc($row['status'])}</span></td>
                    <td>
                        <a href=\"index.php?entity=loans&action=edit&id={$id}\" class=\"btn btn-sm btn-warning\">Edit</a>
                        <a href=\"index.php?entity=loans&action=delete&id={$id}\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Hapus data peminjaman ini?')\">Delete</a>
                    </td>
                </tr>";
            }
        }

        return $this->renderTemplate(
            'loans/index.html',
            ['{{rows}}' => $rowsHtml],
            'Daftar Peminjaman - Perpustakaan MVVM',
            'loans'
        );
    }

    public function create(): string {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->loanModel->create(
                (int)$_POST['book_id'],
                (int)$_POST['member_id'],
                $_POST['loan_date'],
                $_POST['return_date'],
                $_POST['status']
            );
            header("Location: index.php?entity=loans&action=index");
            exit;
        }

        $today = date('Y-m-d');
        $nextWeek = date('Y-m-d', strtotime('+7 days'));

        return $this->renderTemplate(
            'loans/form.html',
            [
                '{{form_title}}'     => 'Tambah Peminjaman Baru',
                '{{form_action}}'    => 'index.php?entity=loans&action=create',
                '{{book_options}}'   => $this->buildBookOptions(),
                '{{member_options}}' => $this->buildMemberOptions(),
                '{{loan_date}}'      => $today,
                '{{return_date}}'    => $nextWeek,
                '{{status_options}}' => $this->buildStatusOptions('Dipinjam'),
                '{{submit_label}}'   => 'Simpan',
            ],
            'Tambah Peminjaman - Perpustakaan MVVM',
            'loans'
        );
    }

    public function edit(): string {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $loan = $this->loanModel->getById($id);
        if (!$loan) {
            header("Location: index.php?entity=loans&action=index");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->loanModel->update(
                $id,
                (int)$_POST['book_id'],
                (int)$_POST['member_id'],
                $_POST['loan_date'],
                $_POST['return_date'],
                $_POST['status']
            );
            header("Location: index.php?entity=loans&action=index");
            exit;
        }

        return $this->renderTemplate(
            'loans/form.html',
            [
                '{{form_title}}'     => 'Edit Data Peminjaman',
                '{{form_action}}'    => "index.php?entity=loans&action=edit&id={$id}",
                '{{book_options}}'   => $this->buildBookOptions((int)$loan['book_id']),
                '{{member_options}}' => $this->buildMemberOptions((int)$loan['member_id']),
                '{{loan_date}}'      => $this->esc($loan['loan_date']),
                '{{return_date}}'    => $this->esc($loan['return_date']),
                '{{status_options}}' => $this->buildStatusOptions($loan['status']),
                '{{submit_label}}'   => 'Update',
            ],
            'Edit Peminjaman - Perpustakaan MVVM',
            'loans'
        );
    }

    public function delete(): void {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $this->loanModel->delete($id);
        }
        header("Location: index.php?entity=loans&action=index");
        exit;
    }
}
