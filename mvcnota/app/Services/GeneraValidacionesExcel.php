<?php
set_time_limit(0);

// =============================
// VARIABLES
// =============================
$numero = $_POST["numero"];
$anual  = $_POST["anual"];
$quincena = $anual . $numero;

// =============================
// CONEXIÓN (MISMA LÓGICA)
// =============================
// configdatababase reemplazado por Model::db() en MVC // debe crear $conexion (mysqli recomendado)

// =============================
// CONSULTAS (SIN CAMBIOS)
// =============================
$queEmpImpuestos = "SELECT sum(D_03)as D_03, sum(D_04) as D_04, sum(D_21) as D_21, sum(D_22) as D_22, sum(D_23)as D_23,rfc, COUNT(*) total
FROM hojaicp WHERE numeroquincena = '$quincena' GROUP BY rfc HAVING COUNT(*) > 1";

$queEmpSubsidio = "SELECT empleado,P_14 FROM hojaicp WHERE P_14 > 0 AND numeroquincena = '$quincena'";

$queEmpSubsidioacreditable = "SELECT empleado,P_42 FROM hojaicp WHERE P_42 > 0 AND numeroquincena = '$quincena'";

$queEmpISR = "SELECT empleado,D_01 FROM hojaicp WHERE D_01 < 0 AND numeroquincena = '$quincena'";

$queEmpPrev_Negativa = "SELECT empleado,P_PG,P_PE FROM hojaicp WHERE (P_PE < 0 OR P_PG < 0) AND numeroquincena = '$quincena'";

$queEmpValidacionesHojaiCP = "SELECT a.empleado,a.P_01,a.P_01A,a.P_01B,a.P_01C,a.P_01D,a.D_01,a.D_03,a.D_04,a.D_21,a.D_22,a.D_23,a.P_PE,a.P_PG
FROM hojaicp a  
WHERE a.numeroquincena = '$quincena' 
AND a.empleado IN (SELECT CAST(Numero_Empleado AS UNSIGNED) FROM jubilados) 
ORDER BY empleado ASC";

$queEmpValidacionesHojaiSP = "SELECT a.empleado,a.P_01,a.P_01A,a.P_01B,a.P_01C,a.P_01D,a.D_01,a.D_03,a.D_04,a.D_21,a.D_22,a.D_23,a.P_PE,a.P_PG
FROM hojai a  
WHERE a.numeroquincena = '$quincena' 
AND a.empleado IN (SELECT CAST(Numero_Empleado AS UNSIGNED) FROM jubilados) 
ORDER BY empleado ASC";

// =============================
// EJECUCIÓN
// =============================
$resValidacionesCP = mysqli_query($conexion,$queEmpValidacionesHojaiCP);
$resValidacionesSP = mysqli_query($conexion,$queEmpValidacionesHojaiSP);
$resEmpImpuestos = mysqli_query($conexion,$queEmpImpuestos);
$resEmpSubsidio = mysqli_query($conexion,$queEmpSubsidio);
$resEmpSubsidioacreditable = mysqli_query($conexion,$queEmpSubsidioacreditable);
$resEmpIsr = mysqli_query($conexion,$queEmpISR);
$resEmpPrev_Negativa = mysqli_query($conexion,$queEmpPrev_Negativa);

// =============================
// PHPSPREADSHEET
// =============================
require ROOT . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();

// =====================================================
// HOJA 1: VALIDACIONES
// =====================================================
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Validaciones$quincena");

// ENCABEZADOS
$headers = [
'EMPLEADO','P_01CP','P_01ACP','P_01BCP','P_01CCP','P_01DCP','D_01CP','D_03CP','D_04CP','D_21CP','D_22CP','D_23CP','P_PGCP','P_PECP',
'','EMPLEADO','P_01SP','P_01ASP','P_01BSP','P_01CSP','P_01DSP','D_01SP','D_03SP','D_04SP','D_21SP','D_22SP','D_23SP','P_PGSP','P_PESP'
];

$sheet->fromArray($headers,NULL,'A2');

// =====================
// DATOS CP
// =====================
$rowIndex = 3;

while($row = mysqli_fetch_assoc($resValidacionesCP)){
    $sheet->setCellValue("A$rowIndex",$row['empleado']);
    $sheet->fromArray([
        $row['P_01'],$row['P_01A'],$row['P_01B'],$row['P_01C'],$row['P_01D'],
        $row['D_01'],$row['D_03'],$row['D_04'],$row['D_21'],$row['D_22'],$row['D_23'],
        $row['P_PG'],$row['P_PE']
    ],NULL,"B$rowIndex");

    $rowIndex++;
}

// =====================
// DATOS SP + FORMULAS
// =====================
$rowIndex = 3;
$formulaRow = 3;

while($row = mysqli_fetch_assoc($resValidacionesSP)){

    $sheet->setCellValue("P$rowIndex",$row['empleado']);

    $sheet->fromArray([
        $row['P_01'],$row['P_01A'],$row['P_01B'],$row['P_01C'],$row['P_01D'],
        $row['D_01'],$row['D_03'],$row['D_04'],$row['D_21'],$row['D_22'],$row['D_23'],
        $row['P_PG'],$row['P_PE']
    ],NULL,"Q$rowIndex");

    // FORMULAS (CLON EXACTO)
    $sheet->setCellValue("AD$rowIndex","=B$formulaRow-Q$formulaRow");
    $sheet->setCellValue("AE$rowIndex","=C$formulaRow-R$formulaRow");
    $sheet->setCellValue("AF$rowIndex","=D$formulaRow-S$formulaRow");
    $sheet->setCellValue("AG$rowIndex","=E$formulaRow-T$formulaRow");
    $sheet->setCellValue("AH$rowIndex","=F$formulaRow-U$formulaRow");
    $sheet->setCellValue("AI$rowIndex","=G$formulaRow-V$formulaRow");

    $rowIndex++;
    $formulaRow++;
}

// =====================================================
// HOJA 2: AUDITORIA
// =====================================================
$sheet2 = $spreadsheet->createSheet();
$sheet2->setTitle("Auditoria$quincena");

$sheet2->fromArray(['D_03','D_04','D_21','D_22','D_23','RFC','TOTAL'],NULL,'A2');

$rowIndex = 3;
while($row = mysqli_fetch_assoc($resEmpImpuestos)){
    $sheet2->fromArray([
        $row['D_03'],$row['D_04'],$row['D_21'],$row['D_22'],$row['D_23'],$row['rfc'],$row['total']
    ],NULL,"A$rowIndex");
    $rowIndex++;
}

// =====================================================
// HOJA 3: AUDITORIA2
// =====================================================
$sheet3 = $spreadsheet->createSheet();
$sheet3->setTitle("Auditoria2$quincena");

$rowIndex = 2;

// Subsidio
$sheet3->fromArray(['EMPLEADO','P_14'],NULL,"A$rowIndex");
$rowIndex++;

while($row = mysqli_fetch_assoc($resEmpSubsidio)){
    $sheet3->fromArray([$row['empleado'],$row['P_14']],NULL,"A$rowIndex");
    $rowIndex++;
}

// ISR
$rowIndex++;
$sheet3->fromArray(['EMPLEADO','D_01'],NULL,"A$rowIndex");
$rowIndex++;

while($row = mysqli_fetch_assoc($resEmpIsr)){
    $sheet3->fromArray([$row['empleado'],$row['D_01']],NULL,"A$rowIndex");
    $rowIndex++;
}

// Prev negativa
$rowIndex++;
$sheet3->fromArray(['EMPLEADO','P_PE','P_PG'],NULL,"A$rowIndex");
$rowIndex++;

while($row = mysqli_fetch_assoc($resEmpPrev_Negativa)){
    $sheet3->fromArray([$row['empleado'],$row['P_PE'],$row['P_PG']],NULL,"A$rowIndex");
    $rowIndex++;
}

// Subsidio acreditable
$rowIndex++;
$sheet3->fromArray(['EMPLEADO','P_42'],NULL,"A$rowIndex");
$rowIndex++;

while($row = mysqli_fetch_assoc($resEmpSubsidioacreditable)){
    $sheet3->fromArray([$row['empleado'],$row['P_42']],NULL,"A$rowIndex");
    $rowIndex++;
}

// =====================================================
// DESCARGA
// =====================================================
$filename = "Validaciones$quincena.xlsx";
setcookie('descarga_lista', '1', time() + 60, '/');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

exit;