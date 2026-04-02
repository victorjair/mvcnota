<?php
require ROOT . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;


// ---------------------------
// CONFIGURACIÓN
// ---------------------------
set_time_limit(0);

// 🔐 INPUT SEGURO
$numero = $_POST["numero"] ?? '';
$anual  = $_POST["anual"] ?? '';

if (!$numero || !$anual) {
    die("Parámetros inválidos");
}

$quincena = $anual . $numero;

// ---------------------------
// CONEXIÓN PDO
// ---------------------------
try {
    $conexion = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// ---------------------------
// PERIODO
// ---------------------------
$stmtPeriodo = $conexion->prepare("
    SELECT fechafinalantiguedad 
    FROM periodos 
    WHERE numeroquincena = :numero
");
$stmtPeriodo->execute([':numero' => $numero]);

$fechasemanas = '';
if ($row = $stmtPeriodo->fetch()) {
    $fechasemanas = $anual . $row["fechafinalantiguedad"];
}

// ---------------------------
// CARGA TOTAL DE DATOS (1 sola vez)
// ---------------------------
$stmtDatos = $conexion->prepare("
    SELECT * 
    FROM hojaicp 
    WHERE numeroquincena = :quincena
");
$stmtDatos->execute([':quincena' => $quincena]);

$registros = $stmtDatos->fetchAll();

// ---------------------------
// CATÁLOGO DE CONCEPTOS (CACHE)
// ---------------------------
$stmtConceptos = $conexion->query("
    SELECT Concepto, Descripcion, Gravado 
    FROM conceptos
");

$catalogo = [];
foreach ($stmtConceptos as $row) {
    $catalogo[$row['Concepto']] = $row;
}

// ---------------------------
// COLUMNAS PERMITIDAS (SEGURIDAD)
// ---------------------------
$columnasPermitidas = array_keys($catalogo);

// ---------------------------
// ACUMULADORES
// ---------------------------
$percepciones = [];
$deducciones  = [];
$conteoConceptos = [];

// ---------------------------
// PROCESAMIENTO (ULTRA OPTIMIZADO)
// ---------------------------
foreach ($registros as $row) {

    foreach ($row as $campo => $valor) {

        if (!in_array($campo, $columnasPermitidas)) continue;
        if ($valor <= 0) continue;

        // Inicializar
        if (!isset($conteoConceptos[$campo])) {
            $conteoConceptos[$campo] = 0;
        }

        $conteoConceptos[$campo]++;

        if (strpos($campo, 'P_') === 0) {
            if (!isset($percepciones[$campo])) {
                $percepciones[$campo] = 0;
            }
            $percepciones[$campo] += $valor;
        }

        if (strpos($campo, 'D_') === 0) {
            if (!isset($deducciones[$campo])) {
                $deducciones[$campo] = 0;
            }
            $deducciones[$campo] += $valor;
        }
    }
}

// ---------------------------
// CREAR EXCEL
// ---------------------------
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Caratula $quincena");

// ENCABEZADOS
$sheet->fromArray([
    'CLAVE','DESCRIPCION','APLICADO','IMPORTE1','GRAVABLE','EXENTO','APLICADOS',
    '',
    'CLAVE','DESCRIPCION','APLICADO','IMPORTE1','APLICADOS'
], NULL, 'B2');

$sheet->getStyle('B2:N2')->getFont()->setBold(true);

// ---------------------------
// ESCRIBIR PERCEPCIONES
// ---------------------------
$filaPer = 3;

foreach ($percepciones as $clave => $importe) {

    $desc = $catalogo[$clave]['Descripcion'] ?? '';
    $gravado = $catalogo[$clave]['Gravado'] ?? 0;
    $cantidad = $conteoConceptos[$clave] ?? 0;

    $sheet->setCellValue("B$filaPer", $clave);
    $sheet->setCellValue("C$filaPer", $desc);
    $sheet->setCellValue("D$filaPer", $importe);

    if ($gravado == 1) {
        $sheet->setCellValue("F$filaPer", $importe);
        $sheet->setCellValue("G$filaPer", 0);
    } else {
        $sheet->setCellValue("F$filaPer", 0);
        $sheet->setCellValue("G$filaPer", $importe);
    }

    $sheet->setCellValue("H$filaPer", $cantidad);

    $filaPer++;
}


// ---------------------------
// TOTALES PERCEPCIONES
// ---------------------------
$filaTotalPer = $filaPer + 1;

$sheet->setCellValue("C$filaTotalPer", "TOTAL");

// SUMAS
$sheet->setCellValue("D$filaTotalPer", "=SUM(D3:D".($filaPer-1).")"); // aplicado
$sheet->setCellValue("F$filaTotalPer", "=SUM(F3:F".($filaPer-1).")"); // gravado
$sheet->setCellValue("G$filaTotalPer", "=SUM(G3:G".($filaPer-1).")"); // exento
$sheet->setCellValue("H$filaTotalPer", "=SUM(H3:H".($filaPer-1).")"); // aplicados

// estilo negrita
$sheet->getStyle("B$filaTotalPer:H$filaTotalPer")->getFont()->setBold(true);


// Percepciones (incluye fila total)
$sheet->getStyle("D3:D$filaTotalPer")
      ->getNumberFormat()
      ->setFormatCode('"$"#,##0.00');

$sheet->getStyle("F3:F$filaTotalPer")
      ->getNumberFormat()
      ->setFormatCode('"$"#,##0.00');

$sheet->getStyle("G3:G$filaTotalPer")
      ->getNumberFormat()
      ->setFormatCode('"$"#,##0.00');

// ---------------------------
// ESCRIBIR DEDUCCIONES
// ---------------------------
$filaDed = 3;

foreach ($deducciones as $clave => $importe) {

    $desc = $catalogo[$clave]['Descripcion'] ?? '';
    $cantidad = $conteoConceptos[$clave] ?? 0;

    $sheet->setCellValue("J$filaDed", $clave);
    $sheet->setCellValue("K$filaDed", $desc);
    $sheet->setCellValue("L$filaDed", $importe);
    $sheet->setCellValue("N$filaDed", $cantidad);

    $filaDed++;
}

// ---------------------------
// TOTALES DEDUCCIONES
// ---------------------------
$filaTotalDed = $filaDed + 1;

$sheet->setCellValue("K$filaTotalDed", "TOTAL");

// SUMAS
$sheet->setCellValue("L$filaTotalDed", "=SUM(L3:L".($filaDed-1).")"); // aplicado
$sheet->setCellValue("N$filaTotalDed", "=SUM(N3:N".($filaDed-1).")"); // aplicados

// estilo negrita
$sheet->getStyle("J$filaTotalDed:N$filaTotalDed")->getFont()->setBold(true);
      

// Deducciones (incluye fila total)
$sheet->getStyle("L3:L$filaTotalDed")
      ->getNumberFormat()
      ->setFormatCode('"$"#,##0.00');

// ---------------------------
// AJUSTES VISUALES
// ---------------------------
foreach (range('B','N') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ---------------------------
// DESCARGA
// ---------------------------
$nombreArchivo = "Caratula_$quincena.xlsx";
setcookie('descarga_lista', '1', time() + 60, '/');

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

exit;