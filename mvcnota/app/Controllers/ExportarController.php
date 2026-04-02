<?php
require_once ROOT . '/core/Controller.php';
require_once ROOT . '/app/Models/Model.php';
require_once ROOT . '/app/Models/ExportarModel.php';

/**
 * ExportarController
 *
 * Cada par de metodos formXxx / exportarXxx corresponde a una opcion del menu:
 *   - formXxx()     -> muestra el formulario con el selector de quincena
 *   - exportarXxx() -> procesa el POST y descarga el Excel
 */
class ExportarController extends Controller
{
    // ── Helpers privados ─────────────────────────────────────

    /** Muestra el formulario genérico de exportación */
    private function mostrarForm(string $titulo, string $accion, string $boton): void
    {
        $this->render('exportar/form', compact('titulo', 'accion', 'boton'));
    }

    /** Lee y valida los parámetros POST comunes */
    private function leerParams(): array
    {
        $numero   = $this->post('numero');
        $anual    = $this->post('anual');

        if (!$numero || !$anual) {
            http_response_code(400);
            die('Parámetros inválidos.');
        }

        return [
            'numero'   => $numero,
            'anual'    => $anual,
            'quincena' => $anual . $numero,
        ];
    }

    // ────────────────────────────────────────────────────────
    // HOJA I CON PLAN (CP)
    // ────────────────────────────────────────────────────────

    public function formNotaCP(): void
    {
        $this->mostrarForm(
            'NÚMERO DE QUINCENA PARA EXPORTAR HOJAI CON PLAN',
            '/exportar/nota-cp',
            'ExportarNota'
        );
    }

    public function exportarNotaCP(): void
    {
        $p = $this->leerParams();
        ExportarModel::exportarHojaiCP($p['quincena'], $p['numero'], $p['anual']);
    }

    // ────────────────────────────────────────────────────────
    // HOJA I SIN PLAN (SP)
    // ────────────────────────────────────────────────────────

    public function formNotaSP(): void
    {
        $this->mostrarForm(
            'NÚMERO DE QUINCENA PARA EXPORTAR HOJAI SIN PLAN',
            '/exportar/nota-sp',
            'ExportarNotaSP'
        );
    }

    public function exportarNotaSP(): void
    {
        $p = $this->leerParams();
        ExportarModel::exportarHojaiSP($p['quincena'], $p['numero'], $p['anual']);
    }

    // ────────────────────────────────────────────────────────
    // ESTADO DE ORIGEN
    // ────────────────────────────────────────────────────────

    public function formOrigen(): void
    {
        $this->mostrarForm(
            'NÚMERO DE QUINCENA PARA EXPORTAR ESTADO DE ORIGEN',
            '/exportar/origen',
            'ExportarOrigen'
        );
    }

    public function exportarOrigen(): void
    {
        $p = $this->leerParams();
        ExportarModel::exportarOrigen($p['quincena'], $p['numero'], $p['anual']);
    }

    // ────────────────────────────────────────────────────────
    // NETOS
    // ────────────────────────────────────────────────────────

    public function formNetos(): void
    {
        $this->mostrarForm(
            'NÚMERO DE QUINCENA PARA EXPORTAR NETOS',
            '/exportar/netos',
            'ExportarNetos'
        );
    }

    public function exportarNetos(): void
    {
        $p = $this->leerParams();
        ExportarModel::exportarNetos($p['quincena'], $p['numero'], $p['anual']);
    }

    // ────────────────────────────────────────────────────────
    // PLANTILLA CFDI
    // ────────────────────────────────────────────────────────

    public function formPlantilla(): void
    {
        $this->mostrarForm(
            'NÚMERO DE QUINCENA PARA EXPORTAR PLANTILLA',
            '/exportar/plantilla',
            'ExportarPlantilla'
        );
    }

    public function exportarPlantilla(): void
    {
        $p = $this->leerParams();
        ExportarModel::exportarPlantilla($p['quincena'], $p['numero'], $p['anual']);
    }

    // ────────────────────────────────────────────────────────
    // PLANTILLA POR PERSONA
    // ────────────────────────────────────────────────────────

      public function formPlantillaPer(): void
		{
			$this->mostrarForm(
				'NÚMERO DE QUINCENA PARA EXPORTAR PLANTILLA POR PERSONA',
				'/exportar/plantilla-per',
				'ExportarPlantillaXPer'
			);
		}

		public function exportarPlantillaPer(): void
		{
			$p   = $this->leerParams();
			$rfc = trim(strtoupper($this->post('rfc', '')));
			if (!$rfc) {
				http_response_code(400);
				die('El RFC es obligatorio.');
			}
			ExportarModel::exportarPlantillaPorPersona($p['quincena'], $p['numero'], $p['anual'], $rfc);
		}
    

    // ────────────────────────────────────────────────────────
    // CARÁTULA
    // ────────────────────────────────────────────────────────

    public function formCaratula(): void
    {
        $this->mostrarForm(
            'NÚMERO DE QUINCENA PARA EXPORTAR CARÁTULA',
            '/exportar/caratula',
            'ExportarCaratula'
        );
    }

    public function exportarCaratula(): void
    {
        $p = $this->leerParams();
        ExportarModel::exportarCaratula($p['quincena'], $p['numero'], $p['anual']);
    }

    // ────────────────────────────────────────────────────────
    // VALIDACIONES
    // ────────────────────────────────────────────────────────

    public function formValidacion(): void
    {
        $this->mostrarForm(
            'NÚMERO DE QUINCENA PARA EXPORTAR VALIDACIONES',
            '/exportar/validacion',
            'ExportarValidaciones'
        );
    }

    public function exportarValidacion(): void
    {
        $p = $this->leerParams();
        ExportarModel::exportarValidaciones($p['quincena'], $p['numero'], $p['anual']);
    }
	
			public function formIssste(): void
		{
			$this->mostrarForm(
				'Validar ISSSTE',
				'/exportar/issste',
				'ExportarISSSTe'
			);
		}

		public function exportarIssste(): void
		{
			$p = $this->leerParams();
			ExportarModel::exportarIssste($p['quincena'], $p['numero'], $p['anual']);
		}
		
		
	// ────────────────────────────────────────────────────────
			// VALIDAR ISR
			// ────────────────────────────────────────────────────────

			public function formIsr(): void
			{
				$this->mostrarForm(
					'Validar ISR',
					'/exportar/isr',
					'ExportarISR'
				);
			}

			public function exportarIsr(): void
			{
				$p = $this->leerParams();
				ExportarModel::exportarIsr($p['quincena'], $p['numero'], $p['anual']);
			}
}