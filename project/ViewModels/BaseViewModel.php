<?php
abstract class BaseViewModel {
    protected function esc(mixed $value): string {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    protected function renderTemplate(string $viewPath, array $data, string $pageTitle, string $activeMenu): string {
        $contentTemplate = file_get_contents(__DIR__ . '/../Views/' . $viewPath);
        $contentHtml = str_replace(array_keys($data), array_values($data), $contentTemplate);

        $layoutTemplate = file_get_contents(__DIR__ . '/../Views/layout.html');
        $layoutData = [
            '{{page_title}}'        => $this->esc($pageTitle),
            '{{active_categories}}' => $activeMenu === 'categories' ? 'active fw-semibold' : '',
            '{{active_books}}'      => $activeMenu === 'books' ? 'active fw-semibold' : '',
            '{{active_members}}'    => $activeMenu === 'members' ? 'active fw-semibold' : '',
            '{{active_loans}}'      => $activeMenu === 'loans' ? 'active fw-semibold' : '',
            '{{content}}'           => $contentHtml,
        ];

        return str_replace(array_keys($layoutData), array_values($layoutData), $layoutTemplate);
    }
}
