<?php
require_once ROOT . '/core/Controller.php';

class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home/index');
    }
}
