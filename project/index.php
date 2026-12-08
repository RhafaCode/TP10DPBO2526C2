<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/ViewModels/CategoryViewModel.php';
require_once __DIR__ . '/ViewModels/BookViewModel.php';
require_once __DIR__ . '/ViewModels/MemberViewModel.php';
require_once __DIR__ . '/ViewModels/LoanViewModel.php';

$database = new Database();
$db = $database->connect();

$entity = $_GET['entity'] ?? 'books';
$action = $_GET['action'] ?? 'index';

$viewModel = match ($entity) {
    'categories' => new CategoryViewModel($db),
    'members'    => new MemberViewModel($db),
    'loans'      => new LoanViewModel($db),
    default      => new BookViewModel($db),
};

if (method_exists($viewModel, $action)) {
    echo $viewModel->$action();
} else {
    echo $viewModel->index();
}
