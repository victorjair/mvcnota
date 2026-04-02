<?php
require_once ROOT . '/core/Controller.php';
require_once ROOT . '/app/Models/Model.php';
require_once ROOT . '/app/Models/NotaTecnicaModel.php';
require_once ROOT . '/app/Models/QuincenaHelper.php';

/**
 * NotaController
 *
 * Gestiona la generación de la Nota Técnica Quincenal (hojaicp).
 */
class NotaController extends Controller
{
    // ── GET /nota ────────────────────────────────────────────
    public function form(): void
    {
        $this->render('nota/form');
    }

    // ── POST /nota/generar ───────────────────────────────────
    public function generar(): void
    {
        $numero   = $this->post('numero');
        $anual    = $this->post('anual');

        // ── Validación básica ─────────────────────────────────
        if (!$numero || !$anual) {
            $this->render('nota/resultado', ['error' => 'Número de quincena y año son requeridos.']);
            return;
        }

        $quincena = $anual . $numero;

        // ── Delegar toda la lógica de cálculo al Modelo ───────
        try {
            $resultado = NotaTecnicaModel::generarNota($quincena);

            $this->render('nota/resultado', [
                'mensaje'  => $resultado['mensaje'],
                'quincena' => $quincena,
            ]);
        } catch (Throwable $e) {
            $this->render('nota/resultado', [
                'error' => 'Error al generar nota: ' . $e->getMessage(),
            ]);
        }
    }
}
