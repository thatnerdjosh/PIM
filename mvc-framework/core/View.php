<?php
namespace Core;

class View
{
    public static string $basePath = __DIR__ . '/../app/Views/';

    public static function render(string $view, array $data = []): void
    {
        $file = self::$basePath . $view . '.php';

        if (!is_file($file)) {
            http_response_code(500);
            echo "View {$view} not found.";
            return;
        }

        extract($data, EXTR_SKIP);
        require $file;
    }
}
