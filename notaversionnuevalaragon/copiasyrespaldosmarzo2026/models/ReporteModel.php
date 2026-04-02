<?php
require_once __DIR__ . '/../config/db.php';

class ReporteModel {

    private $db;

    public function __construct() {
        $this->db = getConexion();
    }

    public function getPeriodo($numero) {
        $sql = "SELECT * FROM periodos WHERE numeroquincena = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$numero]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTotales($quincena) {
        $sql = "SELECT * FROM hojaicp WHERE numeroquincena = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$quincena]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getConceptos() {
        $sql = "SELECT * FROM conceptos";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}