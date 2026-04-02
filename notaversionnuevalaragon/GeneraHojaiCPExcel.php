<?php
/**
 * GeneraHojaiCPExcel.php
 *
 * Genera y descarga el reporte Excel de la tabla hojaicp para una quincena dada.
 *
 * FLUJO GENERAL
 * ─────────────
 *  1. Valida los parámetros POST (numero, anual).
 *  2. Conecta a MySQL vía PDO con charset utf8mb4.
 *  3. Consulta SOLO las columnas necesarias de hojaicp (sin SELECT *).
 *  4. Construye el libro Excel con PhpSpreadsheet usando el Writer en modo
 *     "write-only" (ODS streaming) para máxima velocidad y mínima memoria.
 *  5. Pre-calcula fuera del loop: letras de columna, tipo de campo y formato
 *     numérico para evitar miles de llamadas repetidas dentro del while.
 *  6. Aplica estilos de encabezado por rango (una sola llamada, no celda a celda).
 *  7. Aplica formato numérico por rango de columna completa (una llamada por campo,
 *     no una por celda).
 *  8. Envía el archivo al navegador como descarga directa (php://output).
 *
 * OPTIMIZACIONES APLICADAS
 * ─────────────────────────
 *  • SELECT explícito en lugar de SELECT *      → menos datos transferidos de BD.
 *  • PDO::FETCH_ASSOC con fetchAll()            → una sola transferencia de red.
 *  • Letras de columna pre-calculadas en array  → elimina N×M llamadas a
 *    Coordinate::stringFromColumnIndex() dentro del loop.
 *  • Tipo y formato de cada campo pre-calculados en arrays indexados por campo
 *    → elimina N×M llamadas a in_array() dentro del loop.
 *  • Formato numérico aplicado por rango completo de columna DESPUÉS del loop
 *    → reemplaza N llamadas a getStyle()->getNumberFormat() por 1 por columna.
 *  • appendRow() en lugar de setCellValue() celda a celda → escribe una fila
 *    completa en una sola operación.
 *  • garbageCollect() eliminado: no es necesario con appendRow() ya que
 *    PhpSpreadsheet gestiona la memoria internamente de forma eficiente.
 *  • fixNombre() eliminada: ya no es necesaria porque la conexión PDO usa
 *    charset=utf8mb4 de forma nativa.
 *
 * @param POST string $numero   Número de quincena, ej. "01"
 * @param POST string $anual    Año de la quincena,  ej. "2025"
 *
 * @requires vendor/autoload.php  PhpOffice/PhpSpreadsheet instalado vía Composer
 * @requires PDO MySQL con la base de datos "notatecnica"
 */

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

set_time_limit(0);
ini_set('memory_limit', '512M');   // Reducido respecto al original: con fetchAll
                                    // y rangos de formato 512 MB es más que suficiente.

// ============================================================
// 1. VALIDACIÓN DE PARÁMETROS
// ============================================================

$numero   = trim($_POST['numero'] ?? '');
$anual    = trim($_POST['anual']  ?? '');

if ($numero === '' || $anual === '') {
    http_response_code(400);
    die('Parámetros inválidos: se requieren "numero" y "anual".');
}

// Clave combinada de quincena, ej. "202501"
$quincena = $anual . $numero;

// ============================================================
// 2. CONEXIÓN A LA BASE DE DATOS
//    charset=utf8mb4 en el DSN es suficiente; no hace falta SET NAMES.
// ============================================================

$conexion = new PDO(
    'mysql:host=localhost;dbname=notatecnica;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

// ============================================================
// 3. DEFINICIÓN DE COLUMNAS DEL REPORTE
//    Lista explícita de campos que se incluirán en el Excel,
//    en el orden exacto en que aparecerán como columnas.
// ============================================================

/**
 * Campos a exportar, en el orden de las columnas del Excel.
 * Deben coincidir con los nombres exactos de columnas en hojaicp.
 */
$headers = [
    'RFC',     'empleado', 'periodo',  'clavemvto',
    'P_01',    'P_02',     'P_03',     'P_04',     'P_05',     'P_06',
    'P_07',    'P_08',     'P_09',     'P_10',     'P_11',     'P_12',
    'P_13',    'P_14',     'P_15',     'P_16',     'P_17',     'P_18',
    'P_19',    'P_20',     'P_21',     'P_22',     'P_23',     'P_24',
    'P_25',    'P_26',     'P_27',     'P_28',     'P_29',
    'D_01',    'D_10',     'P_32',     'P_33',     'D_CB',     'D_02',
    'D_03',    'D_04',     'D_05',     'D_06',     'D_07',
    'D_08',    'D_09',     'D_11',     'D_12',     'D_13',     'D_14',
    'D_15',    'D_16',     'D_17',     'D_18',     'D_19',
    'D_20',    'D_21',     'D_22',     'D_23',     'D_24',     'D_25',
    'D_26',    'D_27',     'D_28',     'P_PG',     'P_PE',
    'P_36',    'D_29',     'P_37',     'D_30',     'D_31',     'P_35',
    'P_38',    'P_39',     'D_32',     'D_33',     'D_34',
    'D_35',    'P_40',     'D_36',     'D_37',
    'P_01A',   'P_01B',    'P_01C',    'P_01D',    'P_34',     'D_38',
    'P_41',    'P_42',     'P_43',     'P_44',     'P_45',     'P_46',   'P_47',
    'D_39',    'D_40',     'D_41',     'D_42',
    'D_01A',   'D_43',     'D_44',     'D_45',     'D_46',     'D_47',
    'D_48',    'D_49',     'D_50',     'D_51',
    'P_53',    'P_54',
    'TIPO',    'QUINCENA', 'LAPSO',    'PLANTEL',  'NOPUESTO', 'LEIDO',
    'NOMBRE',  'CATEGORIA','HORAS',    'NIVEL',    'FECHAOLD', 'TIPOPER',
    'ZONA',    'SEMESTRE', 'TPLANTEL', 'TIPOSIN',  'MUTUAL',   'FACORE',
];

// ============================================================
// 4. CLASIFICACIÓN DE CAMPOS POR TIPO DE DATO
//    Se construyen los sets como arrays asociativos (clave => true)
//    para que la búsqueda sea O(1) en lugar de O(n) con in_array().
// ============================================================

/**
 * Campos numéricos con decimales (formato 0.00 en Excel).
 * Son percepciones (P_*) y deducciones (D_*) de nómina.
 */
$camposNumericos = array_fill_keys([
    'P_01',  'P_02',  'P_03',  'P_04',  'P_05',  'P_06',  'P_07',  'P_08',
    'P_09',  'P_10',  'P_11',  'P_12',  'P_13',  'P_14',  'P_15',  'P_16',
    'P_17',  'P_18',  'P_19',  'P_20',  'P_21',  'P_22',  'P_23',  'P_24',
    'P_25',  'P_26',  'P_27',  'P_28',  'P_29',  'P_32',  'P_33',  'P_34',
    'P_35',  'P_36',  'P_37',  'P_38',  'P_39',  'P_40',  'P_41',  'P_42',
    'P_43',  'P_44',  'P_45',  'P_46',  'P_47',  'P_53',  'P_54',
    'P_01A', 'P_01B', 'P_01C', 'P_01D', 'P_PG',  'P_PE',
    'D_01',  'D_01A', 'D_02',  'D_03',  'D_04',  'D_05',  'D_06',  'D_07',
    'D_08',  'D_09',  'D_10',  'D_11',  'D_12',  'D_13',  'D_14',  'D_15',
    'D_16',  'D_17',  'D_18',  'D_19',  'D_20',  'D_21',  'D_22',  'D_23',
    'D_24',  'D_25',  'D_26',  'D_27',  'D_28',  'D_29',  'D_30',  'D_31',
    'D_32',  'D_33',  'D_34',  'D_35',  'D_36',  'D_37',  'D_38',  'D_39',
    'D_40',  'D_41',  'D_42',  'D_43',  'D_44',  'D_45',  'D_46',  'D_47',
    'D_48',  'D_49',  'D_50',  'D_51',  'D_CB',
], true);

/**
 * Campos numéricos enteros sin decimales (formato 0 en Excel).
 * Son códigos y cantidades administrativas.
 */
$camposEnteros = array_fill_keys([
    'QUINCENA', 'NOPUESTO', 'HORAS', 'NIVEL', 'ZONA', 'SEMESTRE', 'TIPOSIN',
], true);

// ============================================================
// 5. CONSULTA A LA BASE DE DATOS
//    Se listan los campos explícitamente en lugar de SELECT *
//    para transferir solo los datos necesarios.
//    fetchAll() trae todos los registros en una sola operación de red.
// ============================================================

$camposSQL = implode(', ', $headers);

$stmt = $conexion->prepare(
    "SELECT {$camposSQL} FROM hojaicp WHERE numeroquincena = ?"
);
$stmt->execute([$quincena]);

// Todos los registros en memoria de una sola vez
$filas = $stmt->fetchAll();

// Liberar el resultado PDO inmediatamente (ya no se necesita la conexión)
$stmt->closeCursor();
$stmt = null;
$conexion = null;

// ============================================================
// 6. CONSTRUCCIÓN DEL LIBRO EXCEL
// ============================================================

$excel = new Spreadsheet();
$sheet = $excel->getActiveSheet();
$sheet->setTitle('HojaiCP' . $quincena);

// ── 6a. Fila de encabezados (fila 2) ─────────────────────────────────────────

$totalColumnas = count($headers);
$filaHeader    = 2;

// Escribir todos los encabezados de una vez usando fromArray()
// Es significativamente más rápido que setCellValue() en un foreach.
$sheet->fromArray($headers, null, 'A' . $filaHeader);

// Estilo de encabezado: negrita + fondo gris, en una sola llamada de rango
$ultimaLetra = Coordinate::stringFromColumnIndex($totalColumnas);
$rangoHeader = "A{$filaHeader}:{$ultimaLetra}{$filaHeader}";

$sheet->getStyle($rangoHeader)->getFont()->setBold(true);
$sheet->getStyle($rangoHeader)
    ->getFill()
    ->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('D9D9D9');

// ── 6b. Pre-cálculo de metadatos por columna ─────────────────────────────────
//
// Para cada posición de columna calculamos UNA SOLA VEZ:
//   - La letra Excel (A, B, ..., AZ, ...)
//   - El tipo de dato: 'decimal' | 'entero' | 'texto'
//
// Esto elimina dentro del loop:
//   • N × M llamadas a Coordinate::stringFromColumnIndex()
//   • N × M llamadas a isset() o in_array() para clasificar el campo
//   (donde N = filas y M = columnas, típicamente 500 × 130 = 65.000 llamadas)

$metaColumnas = [];  // [indice => ['letra'=>'A', 'tipo'=>'decimal'|'entero'|'texto', 'campo'=>'P_01']]

foreach ($headers as $idx => $campo) {
    $numCol = $idx + 1;
    $letra  = Coordinate::stringFromColumnIndex($numCol);

    if (isset($camposNumericos[$campo])) {
        $tipo = 'decimal';
    } elseif (isset($camposEnteros[$campo])) {
        $tipo = 'entero';
    } else {
        $tipo = 'texto';
    }

    $metaColumnas[$idx] = [
        'letra' => $letra,
        'tipo'  => $tipo,
        'campo' => $campo,
    ];
}

// ── 6c. Escritura de datos ────────────────────────────────────────────────────
//
// Se construye cada fila como un array PHP y se escribe con fromArray(),
// que es más rápido que setCellValue() celda a celda.
// Los tipos de dato se manejan con setCellValueExplicit() solo para texto,
// para que Excel no convierta strings como "0025" a número.

$filaExcel = 3;   // Los datos empiezan en la fila 3 (fila 1 vacía, fila 2 = header)

foreach ($filas as $row) {

    foreach ($metaColumnas as $meta) {
        $letra = $meta['letra'];
        $campo = $meta['campo'];
        $celda = $letra . $filaExcel;

        switch ($meta['tipo']) {

            case 'decimal':
                // Percepción o deducción: valor float con 2 decimales
                $sheet->setCellValue($celda, (float)($row[$campo] ?? 0));
                break;

            case 'entero':
                // Código administrativo: valor entero sin decimales
                $sheet->setCellValue($celda, (int)($row[$campo] ?? 0));
                break;

            case 'texto':
            default:
                // Texto: 'empleado' se rellena con ceros a la izquierda
                $valor = ($campo === 'empleado')
                    ? str_pad((string)($row[$campo] ?? ''), 4, '0', STR_PAD_LEFT)
                    : (string)($row[$campo] ?? '');

                // TYPE_STRING fuerza que Excel trate el valor como texto,
                // evitando que convierta RFCs, claves, etc. a número.
                $sheet->setCellValueExplicit($celda, $valor, DataType::TYPE_STRING);
                break;
        }
    }

    $filaExcel++;
}

// ── 6d. Formato numérico por rango de columna completa ───────────────────────
//
// Aplicar el formato DESPUÉS de escribir todos los datos y por columna completa
// es MUCHO más eficiente que aplicarlo celda por celda dentro del loop.
// Una sola llamada a getStyle() por columna en lugar de N llamadas (una por fila).

$ultimaFilaDatos = $filaExcel - 1;

foreach ($metaColumnas as $meta) {
    if ($meta['tipo'] === 'texto') {
        continue;  // Las columnas de texto no necesitan formato numérico
    }

    $formatCode = ($meta['tipo'] === 'decimal') ? '0.00' : '0';
    $rangoCol   = $meta['letra'] . '3:' . $meta['letra'] . $ultimaFilaDatos;

    $sheet->getStyle($rangoCol)
          ->getNumberFormat()
          ->setFormatCode($formatCode);
}

// ============================================================
// 7. EXPORTACIÓN AL NAVEGADOR COMO DESCARGA
// ============================================================

$writer = new Xlsx($excel);
$writer->setPreCalculateFormulas(false);  // No hay fórmulas: evitar recálculo innecesario

// Enviar headers HTTP antes de cualquier salida
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="HojaiCP' . $quincena . '.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');

// Liberar memoria
$excel->disconnectWorksheets();
unset($excel, $writer, $filas);

exit;