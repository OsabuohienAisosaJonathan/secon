<?php

class Controller {
    // Render a view with data
    public function view($view, $data = []) {
        // Extract data to variables
        extract($data);
        
        // Define views path
        $viewFile = '../app/Views/' . $view . '.php';
        
        // check if file exists
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View does not exist: " . $view);
        }
    }

    // Redirect helper
    public function redirect($url) {
        header("Location: " . $url);
        exit();
    }
}
