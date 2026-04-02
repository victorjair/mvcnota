<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

// ---------------------------
// CONFIG
// ---------------------------
set_time_limit(0);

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
    $conexion = new PDO("mysql:host=localhost;dbname=notatecnica;charset=utf8", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// ---------------------------
// CONSULTAS
// ---------------------------
$sqlBase = "
SELECT rfc,nombre,empleado,
(P_01 + P_02 + P_03 + P_04 + P_05 + P_06 + P_07 + P_08 + P_09 + P_10 +
 P_11 + P_12 + P_13 + P_14 + P_15+ P_16 + P_17 + P_18 + P_19 + P_20 +
 P_21 + P_22 + P_23 + P_24 + P_25 + P_26 + P_27 + P_28 + P_29 + P_30 +
 P_DI + P_C1+ P_C2 + P_31 + P_32 + P_33 + P_MC + P_PG + P_PE +
 P_36 + P_37 + P_35 + P_38 + P_39 + P_40 +
 P_01A + P_01B + P_01C + P_01D + P_01E +
 P_34 + P_41 + P_42 + P_43 + P_44 + P_45 + P_46 + P_47 +
 IFNULL(P_53,0) + IFNULL(P_54,0)
) as percepciones,

(D_01 + D_10 + D_CB + D_02 + D_03 + D_04 + D_05 + D_06 +
 D_07 + D_08 + D_09 + D_11 + D_12 + D_13 + D_14 + D_15 +
 D_16 + D_17 + D_18 + D_19 + D_20 + D_21 + D_22 + D_23 +
 D_24 + D_25 + D_26 + D_27 + D_28 + D_29 + D_30 + D_31 +
 D_32 + D_33 + D_34 + D_35 + D_36 + D_37 + D_38 + D_39 +
 D_40 + D_41 + D_42 + D_01A + D_43 + D_44 + D_45 + D_46 +
 D_47 + D_48 + D_49 + D_50 + D_51
) as deducciones,

plantel,d_25,d_26
FROM %s
WHERE numeroquincena = :quincena
ORDER BY empleado
";

// hojai
$stmt1 = $conexion->prepare(sprintf($sqlBase, 'hojai'));
$stmt1->execute([':quincena' => $quincena]);
$data1 = $stmt1->fetchAll();

// hojaicp
$stmt2 = $conexion->prepare(sprintf($sqlBase, 'hojaicp'));
$stmt2->execute([':quincena' => $quincena]);
$data2 = $stmt2->fetchAll();

// ---------------------------
// CREAR EXCEL
// ---------------------------
$spreadsheet = new Spreadsheet();

// ===========================
// HOJA 1: NetosHojai
// ===========================
$sheet1 = $spreadsheet->getActiveSheet();
$sheet1->setTitle("NetosHojai$quincena");

$headers1 = ['RFC','NOMBRE','EMPLEADO','PERCEPCIONES','DEDUCCIONES','NETO','PLANTEL','D25','D26'];
$sheet1->fromArray($headers1, NULL, 'A2');

// estilos encabezado
$sheet1->getStyle('A2:I2')->getFont()->setBold(true);

// datos
$fila = 3;

foreach ($data1 as $row) {

    $neto = round($row['percepciones'] - $row['deducciones'], 2);

    $sheet1->fromArray([
        $row['rfc'],
        $row['nombre'],
        $row['empleado'],
        $row['percepciones'],
        $row['deducciones'],
        $neto,
        $row['plantel'],
        $row['d_25'],
        $row['d_26']
    ], NULL, "A$fila");

    $fila++;
}

// formato moneda
$sheet1->getStyle("D3:F$fila")
       ->getNumberFormat()->setFormatCode('"$"#,##0.00');

$sheet1->getStyle("H3:I$fila")
       ->getNumberFormat()->setFormatCode('"$"#,##0.00');

// ===========================
// HOJA 2: NetosHojaiCP
// ===========================
$sheet2 = $spreadsheet->createSheet();
$sheet2->setTitle("NetosHojaiCP$quincena");

$headers2 = ['RFC','NOMBRE','EMPLEADO','PERCEPCIONES','DEDUCCIONES','NETO CP','NETO SP','DIFERENCIA','PLANTEL','D25','D26'];
$sheet2->fromArray($headers2, NULL, 'A2');

$sheet2->getStyle('A2:K2')->getFont()->setBold(true);

// datos
$fila = 3;
$ref = 3;

foreach ($data2 as $row) {

    $neto = round($row['percepciones'] - $row['deducciones'], 2);

    $sheet2->fromArray([
        $row['rfc'],
        $row['nombre'],
        $row['empleado'],
        $row['percepciones'],
        $row['deducciones'],
        $neto
    ], NULL, "A$fila");

    // fórmulas cruzadas
    $sheet2->setCellValue("G$fila", "=NetosHojai$quincena!F$ref");
    $sheet2->setCellValue("H$fila", "=F$fila-G$fila");

    $sheet2->setCellValue("I$fila", $row['plantel']);
    $sheet2->setCellValue("J$fila", $row['d_25']);
    $sheet2->setCellValue("K$fila", $row['d_26']);

    $fila++;
    $ref++;
}

// formato moneda
$sheet2->getStyle("D3:H$fila")
       ->getNumberFormat()->setFormatCode('"$"#,##0.00');

$sheet2->getStyle("J3:K$fila")
       ->getNumberFormat()->setFormatCode('"$"#,##0.00');

// ---------------------------
// AUTO SIZE
// ---------------------------
foreach (range('A','K') as $col) {
    $sheet1->getColumnDimension($col)->setAutoSize(true);
    $sheet2->getColumnDimension($col)->setAutoSize(true);
}

// ---------------------------
// DESCARGA
// ---------------------------
$nombreArchivo = "NETOS_$quincena.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;