<?php
require_once __DIR__ . '/../models/ReporteModel.php';

class ReporteController {

    private $model;

    public function __construct() {
        $this->model = new ReporteModel();
    }

    public function generar($numero, $anual) {

        $quincena = $anual . $numero;

        $periodo = $this->model->getPeriodo($numero);
        $datos = $this->model->getTotales($quincena);
        $conceptos = $this->model->getConceptos();

        return [
            'periodo' => $periodo,
            'datos' => $datos,
            'conceptos' => $conceptos,
            'quincena' => $quincena
        ];
    }
}