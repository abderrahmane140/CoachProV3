<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class TwigView
{
    public static function render(string $template, array $data = [])
    {
        $loader = new FilesystemLoader(__DIR__ . '/../views');
        $twig = new Environment($loader, [
            'cache' => false, 
        ]);

        echo $twig->render($template, $data);
    }
}
