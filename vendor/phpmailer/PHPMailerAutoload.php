<?php
spl_autoload_register(function ($class) {
    if (strpos($class, 'PHPMailer\\PHPMailer\\') === 0) {
        $class = str_replace('PHPMailer\\PHPMailer\\', '', $class);
        $path = __DIR__ . '/' . $class . '.php';
        if (file_exists($path)) {
            require $path;
        }
    }
});