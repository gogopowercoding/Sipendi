<?php
declare(strict_types=1);

final class View
{
    public static function render(string $template, array $data = []): void
    {
        $path = BASE_PATH . '/app/Views/' . $template . '.php';
        if (!is_file($path)) {
            throw new RuntimeException('Template tidak ditemukan: ' . $template);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $path;
        $content = (string) ob_get_clean();
        require BASE_PATH . '/app/Views/layout.php';
    }
}
