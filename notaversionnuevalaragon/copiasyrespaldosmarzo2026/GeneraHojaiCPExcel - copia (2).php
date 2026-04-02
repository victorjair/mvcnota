<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Fill;

set_time_limit(0);
ini_set('memory_limit', '1024M');

// ================= PARAMS =================
$numero = $_POST["numero"] ?? '';
$anual  = $_POST["anual"] ?? '';

if(!$numero || !$anual){
    die("Parámetros inválidos");
}

$quincena = $anual.$numero;

// ================= PDO =================
$conexion = new PDO(
    "mysql:host=localhost;dbname=notatecnica;charset=utf8",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);



$conexion->exec("SET NAMES utf8mb4");

function fixNombre($text){
    return iconv('UTF-8', 'UTF-8//IGNORE',
        mb_convert_encoding($text, 'UTF-8', 'ISO-8859-1')
    );
}

// ================= QUERY =================
$stmt = $conexion->prepare("SELECT * FROM hojaicp WHERE numeroquincena=? ");
$stmt->execute([$quincena]);

// ================= HEADERS =================
$headers = [
'RFC','empleado','periodo','clavemvto','P_01','P_02','P_03','P_04','P_05','P_06',
'P_07','P_08','P_09','P_10','P_11','P_12','P_13','P_14','P_15','P_16','P_17','P_18',
'P_19','P_20','P_21','P_22','P_23','P_24','P_25','P_26','P_27','P_28','P_29',
'D_01','D_10','P_32','P_33','D_CB','D_02','D_03','D_04','D_05','D_06','D_07',
'D_08','D_09','D_11','D_12','D_13','D_14','D_15','D_16','D_17','D_18','D_19',
'D_20','D_21','D_22','D_23','D_24','D_25','D_26','D_27','D_28','P_PG','P_PE',
'P_36','D_29','P_37','D_30','D_31','P_35','P_38','P_39','D_32','D_33','D_34',
'D_35','P_40','D_36','D_37','P_01A','P_01B','P_01C','P_01D','P_34','D_38',
'P_41','P_42','P_43','P_44','P_45','P_46','P_47','D_39','D_40','D_41','D_42',
'D_01A','D_43','D_44','D_45','D_46','D_47','D_48','D_49','D_50','D_51',
'P_53','P_54','TIPO','QUINCENA','LAPSO','PLANTEL','NOPUESTO','LEIDO',
'NOMBRE','CATEGORIA','HORAS','NIVEL','FECHAOLD','TIPOPER','ZONA',
'SEMESTRE','TPLANTEL','TIPOSIN','MUTUAL','FACORE'
];

// ================= EXCEL =================
$excel = new Spreadsheet();
$sheet = $excel->getActiveSheet();
$sheet->setTitle("HojaiCP".$quincena);

// ================= HEADER =================
$filaHeader = 2;
$col = 1;

foreach($headers as $h){
    $letra = Coordinate::stringFromColumnIndex($col);
    $sheet->setCellValue($letra.$filaHeader, $h);
    $col++;
}

// estilo encabezado
$lastCol = Coordinate::stringFromColumnIndex(count($headers));
$sheet->getStyle("A2:{$lastCol}2")->getFont()->setBold(true);
$sheet->getStyle("A2:{$lastCol}2")->getFill()
    ->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('D9D9D9');

// ================= DATOS =================
$fila = 3;


$camposNumericos = [
'P_01','P_02','P_03','P_04','P_05','P_06','P_07','P_08','P_09','P_10','P_11','P_12',
'P_13','P_14','P_15','P_16','P_17','P_18','P_19','P_20','P_21','P_22','P_23','P_24',
'P_25','P_26','P_27','P_28','P_29','P_32','P_33','P_35','P_36','P_37','P_38','P_39',
'P_40','P_41','P_42','P_43','P_44','P_45','P_46','P_47','P_53','P_54',
'P_01A','P_01B','P_01C','P_01D','P_34','P_PG','P_PE',

'D_01','D_01A','D_02','D_03','D_04','D_05','D_06','D_07','D_08','D_09','D_10',
'D_11','D_12','D_13','D_14','D_15','D_16','D_17','D_18','D_19','D_20','D_21',
'D_22','D_23','D_24','D_25','D_26','D_27','D_28','D_29','D_30','D_31','D_32',
'D_33','D_34','D_35','D_36','D_37','D_38','D_39','D_40','D_41','D_42','D_43',
'D_44','D_45','D_46','D_47','D_48','D_49','D_50','D_51','D_CB'
];

$camposEnteros = [
'QUINCENA',
'NOPUESTO',
'HORAS',
'NIVEL',
'ZONA',
'SEMESTRE',
'TIPOSIN'
];


while($row = $stmt->fetch()){

    $col = 1;

    foreach($headers as $campo){

        if($campo === 'empleado'){
            $valor = str_pad($row[$campo],4,'0',STR_PAD_LEFT);
        } else {
            $valor = $row[$campo] ?? '';
			
        }

        $letra = Coordinate::stringFromColumnIndex($col);

     if(in_array($campo, $camposNumericos)){

    // 🔵 NUMÉRICOS CON DECIMALES
    $numero = floatval($row[$campo] ?? 0);

    $sheet->setCellValue($letra.$fila, $numero);

    $sheet->getStyle($letra.$fila)
          ->getNumberFormat()
         ->setFormatCode('0.00');

}
elseif(in_array($campo, $camposEnteros)){

    // 🟢 ENTEROS SIN DECIMALES
    $numero = intval($row[$campo] ?? 0);

    $sheet->setCellValue($letra.$fila, $numero);

    $sheet->getStyle($letra.$fila)
          ->getNumberFormat()
          ->setFormatCode('0');

}
else{

    // 🟡 TEXTO
    if($campo === 'empleado'){
        $valor = str_pad($row[$campo],4,'0',STR_PAD_LEFT);
    } else {
        $valor = $row[$campo] ?? '';
		
    }

    $sheet->setCellValueExplicit(
        $letra.$fila,
        $valor,
        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
    );
}

        $col++;
    }

    $fila++;

    // liberar memoria
    if($fila % 300 === 0){
        $excel->garbageCollect();
    }
}

// ================= EXPORT =================
$writer = new Xlsx($excel);
$writer->setPreCalculateFormulas(false);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="HojaiCP'.$quincena.'.xlsx"');

$writer->save('php://output');

// liberar memoria final
$excel->disconnectWorksheets();
unset($excel);

exit;