<?php

namespace App\Core;

class View
{
    public static function render($view, $data = [])
    {
        extract($data);

        require BASE_PATH . '/app/Views/layouts/header.php';
        require BASE_PATH . '/app/Views/' . $view . '.php';
       // require BASE_PATH . '/app/Views/layouts/footer.php';
    }
}
