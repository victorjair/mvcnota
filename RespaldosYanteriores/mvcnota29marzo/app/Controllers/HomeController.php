<?php
require_once ROOT . '/core/Controller.php';

class HomeController extends Controller
{
    public function index(): void
    {
        // La página principal sólo muestra el menú (ya está en el layout)
        $this->render('nota/form');
    }
}
