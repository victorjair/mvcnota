<?php
require_once ROOT . '/core/Controller.php';
require_once ROOT . '/app/Models/Model.php';
require_once ROOT . '/app/Models/ImportarModel.php';

/**
 * ImportarController
 *
 * Gestiona la subida e importación del archivo Excel de Hoja I (hojai).
 */
class ImportarController extends Controller
{
    // ── GET /importar ────────────────────────────────────────
    public function form(): void
    {
        $this->render('importar/form');
    }

    // ── POST /importar/procesar ──────────────────────────────
    public function procesar(): void
    {
        $numero = $this->post('numero');
        $anual  = $this->post('anual');

        // ── Validar archivo ───────────────────────────────────
        if (empty($_FILES['filename']['tmp_name'])) {
            $this->render('importar/resultado', ['error' => 'No se seleccionó ningún archivo.']);
            return;
        }

        if (!$numero || !$anual) {
            $this->render('importar/resultado', ['error' => 'Año y número de quincena son requeridos.']);
            return;
        }

        $quincena   = $anual . $numero;
        $tmpArchivo = $_FILES['filename']['tmp_name'];

        try {
            $resultado = ImportarModel::importarHojai($tmpArchivo, $quincena);

            $this->render('importar/resultado', [
                'errores'    => $resultado['errores'],
                'porcentaje' => 100,
            ]);
        } catch (Throwable $e) {
            $this->render('importar/resultado', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
