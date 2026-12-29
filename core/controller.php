
<?php

class Controller {

    protected function model($model) {
        require_once __DIR__ . "/../model/$model.php";
        return new $model();
    }

    protected function view($view, $data = []) {
        extract($data);

        ob_start();

        require __DIR__ . "/../view/$view.php";

        $content = ob_get_clean();

        require __DIR__ . "/../view/layout.php";
    }
}

?>
