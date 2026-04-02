<?php
ob_start();
error_reporting(E_ALL);
set_time_limit(0);

require ROOT . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// ================= VARIABLES =================
$numero = $_POST["numero"] ?? '';
$anual  = $_POST["anual"] ?? '';

$quincena = $anual . $numero;
$quincena2 = $anual;

// ================= CONEXION =================
$conexion = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
mysqli_set_charset($conexion, DB_CHARSET);

// ================= TEXTO QUINCENA =================
if(in_array($numero,['01','03','05','07','09','11','13','15','17','19','21','23'])){
    $numeroquincenatexto = '1A QUINCENA DE';
}else{
    $numeroquincenatexto = '2DA QUINCENA DE';
}

$meses = [
'01'=>'ENERO','02'=>'ENERO','03'=>'FEBRERO','04'=>'FEBRERO',
'05'=>'MARZO','06'=>'MARZO','07'=>'ABRIL','08'=>'ABRIL',
'09'=>'MAYO','10'=>'MAYO','11'=>'JUNIO','12'=>'JUNIO',
'13'=>'JULIO','14'=>'JULIO','15'=>'AGOSTO','16'=>'AGOSTO',
'17'=>'SEPTIEMBRE','18'=>'SEPTIEMBRE','19'=>'OCTUBRE','20'=>'OCTUBRE',
'21'=>'NOVIEMBRE','22'=>'NOVIEMBRE','23'=>'DICIEMBRE','24'=>'DICIEMBRE'
];

$mes = $meses[$numero] ?? '';

// ================= CREAR EXCEL =================
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('EMSAD1');

///////////////////////////////////////////////////////////
//////////////////// FORMATOS EXACTOS //////////////////////
///////////////////////////////////////////////////////////

// MONEDA (equivalente a $currency_format)
$styleMoney = [
    'numberFormat' => [
        'formatCode' => '"$"#,##0.00'
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_RIGHT
    ]
];

// ENCABEZADO GRIS
$styleHeader = [
    'font' => ['bold' => true],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'D9D9D9']
    ],
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ]
];

///////////////////////////////////////////////////////////
//////////////////// DISEÑO EXACTO /////////////////////////
///////////////////////////////////////////////////////////

// COLUMNAS EXACTAS
$sheet->getColumnDimension('A')->setWidth(40.71);
$sheet->getColumnDimension('B')->setWidth(14.14);
$sheet->getColumnDimension('C')->setWidth(31.86);
$sheet->getColumnDimension('D')->setWidth(10.71);
$sheet->getColumnDimension('E')->setWidth(23.14);

// MERGES EXACTOS (MISMAS POSICIONES)
$sheet->mergeCells('B1:E1');
$sheet->mergeCells('B2:E2');
$sheet->mergeCells('B3:E3');
$sheet->mergeCells('B4:E4');
$sheet->mergeCells('B5:E5');

///////////////////////////////////////////////////////////
//////////////////// LOGO (insertBitmap) ///////////////////
///////////////////////////////////////////////////////////

$drawing = new Drawing();
$drawing->setName('Logo');
$drawing->setPath(ROOT . '/public/frontcss/Images/Sefi.bmp'); // MISMA RUTA
$drawing->setCoordinates('A1');
$drawing->setHeight(80);
$drawing->setWorksheet($sheet);

///////////////////////////////////////////////////////////
//////////////////// ENCABEZADO EXACTO /////////////////////
///////////////////////////////////////////////////////////

$sheet->setCellValue('B1','GOBIERNO DEL ESTADO DE GUERRERO');
$sheet->setCellValue('B2','COLEGIO DE BACHILLERES');
$sheet->setCellValue('B3','ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS');
$sheet->setCellValue('B4',$numeroquincenatexto.' '.$mes.' DEL '.$quincena2);
$sheet->setCellValue('B5','PLANTELES EMSAD');

// APLICAR ESTILO CENTRADO
$sheet->getStyle('B1:B5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

///////////////////////////////////////////////////////////
//////////////////// TITULOS TABLA /////////////////////////
///////////////////////////////////////////////////////////

$sheet->setCellValue('A8','CONCEPTO');
$sheet->setCellValue('B8','CLAVE');
$sheet->setCellValue('C8','PRESUPUESTADO');
$sheet->setCellValue('E8','EJERCIDO');

// ESTILO GRIS EXACTO
$sheet->getStyle('A8:E8')->applyFromArray($styleHeader);

///////////////////////////////////////////////////////////
//////////////////// ALTURA FILAS //////////////////////////
///////////////////////////////////////////////////////////
// ================= ENCABEZADOS =================

// fila 8 (índice 7 en PEAR)
$sheet->setCellValue('A8','CONCEPTOS GRAVABLES');
$sheet->setCellValue('B8','CLAVE');

// CLAVES GRAVABLES
$sheet->setCellValue('B9','P01');
$sheet->setCellValue('B10','P_01A');
$sheet->setCellValue('B11','P_01B');
$sheet->setCellValue('B12','P_01C');
$sheet->setCellValue('B13','P_01D');
$sheet->setCellValue('B14','P_01E');
$sheet->setCellValue('B15','P18');
$sheet->setCellValue('B16','P19');

// SUMA
$sheet->setCellValue('A17','SUMA');

// ================= NO GRAVABLES =================

$sheet->setCellValue('A19','CONCEPTOS NO GRAVABLES');
$sheet->setCellValue('B19','CLAVE');

// lista completa
$labels = [
'P02','P03','P04','P05','P06','P07','P08','P09','P10','P11',
'P12','P13','P14','P15','P16','P17','P20','P21','P22','P23',
'P24','P25','P26','P27','P28','P29','P30','P31','P32','P33',
'P34','P35','P36','P37','P38','P39','P40','P41','P42','P43',
'P44','P45','P46','P47','PPE','PPG'
];

$fila = 20;
foreach ($labels as $label) {
    $sheet->setCellValue('B'.$fila, $label);
    $fila++;
}

// SUMA Y TOTAL
$sheet->setCellValue('A67','SUMA');
$sheet->setCellValue('A68','TOTAL PERCEPCIONES');

// ================= DEDUCCIONES =================

$sheet->setCellValue('A70','DEDUCCIONES');
$sheet->setCellValue('B70','CLAVE');

// D01 ? D42
$fila = 71;
for ($i = 1; $i <= 42; $i++) {
    $clave = 'D' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $sheet->setCellValue('B'.$fila, $clave);
    $fila++;
}

// DCB
$sheet->setCellValue('B113','DCB');

// TOTALES
$sheet->setCellValue('A114','TOTAL DEDUCCIONES');
$sheet->setCellValue('A115','NETO A RECIBIR');



for ($i = 1; $i <= 120; $i++) {
    $sheet->getRowDimension($i)->setRowHeight(18);
}

$sql = "SELECT 
SUM(P_01) AS P01,
SUM(P_01A) AS P_01A,
SUM(P_01B) AS P_01B,
SUM(P_01C) AS P_01C,
SUM(P_01D) AS P_01D,
SUM(P_01E) AS P_01E,
SUM(P_18) AS P18,
SUM(P_19) AS P19,

SUM(P_02) AS P02,
SUM(P_03) AS P03,
SUM(P_04) AS P04,
SUM(P_05) AS P05,
SUM(P_06) AS P06,
SUM(P_07) AS P07,
SUM(P_08) AS P08,
SUM(P_09) AS P09,
SUM(P_10) AS P10,
SUM(P_11) AS P11,
SUM(P_12) AS P12,
SUM(P_13) AS P13,
SUM(P_14) AS P14,
SUM(P_15) AS P15,
SUM(P_16) AS P16,
SUM(P_17) AS P17,

SUM(P_20) AS P20,
SUM(P_21) AS P21,
SUM(P_22) AS P22,
SUM(P_23) AS P23,
SUM(P_24) AS P24,
SUM(P_25) AS P25,
SUM(P_26) AS P26,
SUM(P_27) AS P27,
SUM(P_28) AS P28,
SUM(P_29) AS P29,
SUM(P_30) AS P30,
SUM(P_31) AS P31,
SUM(P_32) AS P32,
SUM(P_33) AS P33,
SUM(P_34) AS P34,
SUM(P_35) AS P35,
SUM(P_36) AS P36,
SUM(P_37) AS P37,
SUM(P_38) AS P38,
SUM(P_39) AS P39,
SUM(P_40) AS P40,
SUM(P_41) AS P41,
SUM(P_42) AS P42,
SUM(P_43) AS P43,
SUM(P_44) AS P44,
SUM(P_45) AS P45,
SUM(P_46) AS P46,
SUM(P_47) AS P47,

SUM(P_PE) AS PPE,
SUM(P_PG) AS PPG,

SUM(D_01)   AS   D01,
SUM(D_02)   AS   D02,
SUM(D_03)   AS   D03,
SUM(D_04)   AS   D04,
SUM(D_05)   AS   D05,
SUM(D_06)   AS   D06,
SUM(D_07)   AS   D07,
SUM(D_08)   AS   D08,
SUM(D_09)   AS   D09,
SUM(D_10)   AS   D10,
SUM(D_11)   AS   D11,
SUM(D_12)   AS   D12,
SUM(D_13)   AS   D13,
SUM(D_14)   AS   D14,
SUM(D_15)   AS   D15,
SUM(D_16)   AS   D16,
SUM(D_17)   AS   D17,
SUM(D_18)   AS   D18,
SUM(D_19)   AS   D19,
SUM(D_20)   AS   D20,
SUM(D_21)   AS   D21,
SUM(D_22)   AS   D22,
SUM(D_23)   AS   D23,
SUM(D_24)   AS   D24,
SUM(D_25)   AS   D25,
SUM(D_26)   AS   D26,
SUM(D_27)   AS   D27,
SUM(D_28)   AS   D28,
SUM(D_29)   AS   D29,
SUM(D_30)   AS   D30,
SUM(D_31)   AS   D31,
SUM(D_32)   AS   D32,
SUM(D_33)   AS   D33,
SUM(D_34)   AS   D34,
SUM(D_35)   AS   D35,
SUM(D_36)   AS   D36,
SUM(D_37)   AS   D37,
SUM(D_38)   AS   D38,
SUM(D_39)   AS   D39,
SUM(D_40)   AS   D40,
SUM(D_41)   AS   D41,
SUM(D_42)   AS   D42,
SUM(D_CB)   AS   DCB

FROM hojai
WHERE NUMEROQUINCENA = '$quincena'
AND TPLANTEL = 'EMSAD'";
$res = mysqli_query($conexion,$sql);
$row = mysqli_fetch_assoc($res);
//$worksheet->write(row,col,valor);
$sheet->setCellValue('C9',$row['P01']);
$sheet->setCellValue('C10',$row['P_01A']);
$sheet->setCellValue('C11',$row['P_01B']);
$sheet->setCellValue('C12',$row['P_01C']);
$sheet->setCellValue('C13',$row['P_01D']);
$sheet->setCellValue('C14',$row['P_01E']);
$sheet->setCellValue('C15',$row['P18']);
$sheet->setCellValue('C16',$row['P19']);




$sheet->setCellValue('C20',$row['P02']);
$sheet->setCellValue('C21',$row['P03']);
$sheet->setCellValue('C22',$row['P04']);
$sheet->setCellValue('C23',$row['P05']);
$sheet->setCellValue('C24',$row['P06']);
$sheet->setCellValue('C25',$row['P07']);
$sheet->setCellValue('C26',$row['P08']);
$sheet->setCellValue('C27',$row['P09']);
$sheet->setCellValue('C28',$row['P10']);
$sheet->setCellValue('C29',$row['P11']);
$sheet->setCellValue('C30',$row['P12']);
$sheet->setCellValue('C31',$row['P13']);

$sheet->setCellValue('C32',$row['P14']);
$sheet->setCellValue('C33',$row['P15']);
$sheet->setCellValue('C34',$row['P16']);
$sheet->setCellValue('C35',$row['P17']);

$sheet->setCellValue('C36',$row['P20']);
$sheet->setCellValue('C37',$row['P21']);
$sheet->setCellValue('C38',$row['P22']);
$sheet->setCellValue('C39',$row['P23']);
$sheet->setCellValue('C40',$row['P24']);
$sheet->setCellValue('C41',$row['P25']);
$sheet->setCellValue('C42',$row['P26']);
$sheet->setCellValue('C43',$row['P27']);

$sheet->setCellValue('C44',$row['P28']);
$sheet->setCellValue('C45',$row['P29']);
$sheet->setCellValue('C46',$row['P30']);
$sheet->setCellValue('C47',$row['P31']);
$sheet->setCellValue('C48',$row['P32']);
$sheet->setCellValue('C49',$row['P33']);
$sheet->setCellValue('C50',$row['P34']);
$sheet->setCellValue('C51',$row['P35']);

$sheet->setCellValue('C52',$row['P36']);
$sheet->setCellValue('C53',$row['P37']);
$sheet->setCellValue('C54',$row['P38']);
$sheet->setCellValue('C55',$row['P39']);
$sheet->setCellValue('C56',$row['P40']);
$sheet->setCellValue('C57',$row['P41']);
$sheet->setCellValue('C58',$row['P42']);
$sheet->setCellValue('C59',$row['P43']);

$sheet->setCellValue('C60',$row['P44']);
$sheet->setCellValue('C61',$row['P45']);
$sheet->setCellValue('C62',$row['P46']);
$sheet->setCellValue('C63',$row['P47']);
$sheet->setCellValue('C65',$row['PPE']);
$sheet->setCellValue('C66',$row['PPG']);
$sheet->getStyle('C9:C115')->applyFromArray($styleMoney);
$sheet->setCellValue('C71',$row['D01']);
$sheet->setCellValue('C72',$row['D02']);
$sheet->setCellValue('C73',$row['D03']);
$sheet->setCellValue('C74',$row['D04']);
$sheet->setCellValue('C75',$row['D05']);
$sheet->setCellValue('C76',$row['D06']);
$sheet->setCellValue('C77',$row['D07']);
$sheet->setCellValue('C78',$row['D08']);

$sheet->setCellValue('C79',$row['D09']);
$sheet->setCellValue('C80',$row['D10']);
$sheet->setCellValue('C81',$row['D11']);
$sheet->setCellValue('C82',$row['D12']);
$sheet->setCellValue('C83',$row['D13']);
$sheet->setCellValue('C84',$row['D14']);
$sheet->setCellValue('C85',$row['D15']);
$sheet->setCellValue('C86',$row['D16']);

$sheet->setCellValue('C87',$row['D17']);
$sheet->setCellValue('C88',$row['D18']);
$sheet->setCellValue('C89',$row['D19']);
$sheet->setCellValue('C90',$row['D20']);
$sheet->setCellValue('C91',$row['D21']);
$sheet->setCellValue('C92',$row['D22']);
$sheet->setCellValue('C93',$row['D23']);
$sheet->setCellValue('C94',$row['D24']);

$sheet->setCellValue('C95',$row['D25']);
$sheet->setCellValue('C96',$row['D26']);
$sheet->setCellValue('C97',$row['D27']);
$sheet->setCellValue('C98',$row['D28']);
$sheet->setCellValue('C99',$row['D29']);
$sheet->setCellValue('C100',$row['D30']);
$sheet->setCellValue('C101',$row['D31']);
$sheet->setCellValue('C102',$row['D32']);

$sheet->setCellValue('C103',$row['D33']);
$sheet->setCellValue('C104',$row['D34']);
$sheet->setCellValue('C105',$row['D35']);
$sheet->setCellValue('C106',$row['D36']);
$sheet->setCellValue('C107',$row['D37']);
$sheet->setCellValue('C108',$row['D38']);
$sheet->setCellValue('C109',$row['D39']);
$sheet->setCellValue('C110',$row['D40']);

$sheet->setCellValue('C111',$row['D41']);
$sheet->setCellValue('C112',$row['D42']);
$sheet->setCellValue('C113',$row['DCB']);


$sql = "SELECT 
SUM(P_01) AS P01,
SUM(P_01A) AS P_01A,
SUM(P_01B) AS P_01B,
SUM(P_01C) AS P_01C,
SUM(P_01D) AS P_01D,
SUM(P_01E) AS P_01E,
SUM(P_18) AS P18,
SUM(P_19) AS P19,
SUM(P_02) AS P02,
SUM(P_03) AS P03,
SUM(P_04) AS P04,
SUM(P_05) AS P05,
SUM(P_06) AS P06,
SUM(P_07) AS P07,
SUM(P_08) AS P08,
SUM(P_09) AS P09,
SUM(P_10) AS P10,
SUM(P_11) AS P11,
SUM(P_12) AS P12,
SUM(P_13) AS P13,
SUM(P_14) AS P14,
SUM(P_15) AS P15,
SUM(P_16) AS P16,
SUM(P_17) AS P17,
SUM(P_20) AS P20,
SUM(P_21) AS P21,
SUM(P_22) AS P22,
SUM(P_23) AS P23,
SUM(P_24) AS P24,
SUM(P_25) AS P25,
SUM(P_26) AS P26,
SUM(P_27) AS P27,
SUM(P_28) AS P28,
SUM(P_29) AS P29,
SUM(P_30) AS P30,
SUM(P_31) AS P31,
SUM(P_32) AS P32,
SUM(P_33) AS P33,
SUM(P_34) AS P34,
SUM(P_35) AS P35,
SUM(P_36) AS P36,
SUM(P_37) AS P37,
SUM(P_38) AS P38,
SUM(P_39) AS P39,
SUM(P_40) AS P40,
SUM(P_41) AS P41,
SUM(P_42) AS P42,
SUM(P_43) AS P43,
SUM(P_44) AS P44,
SUM(P_45) AS P45,
SUM(P_46) AS P46,
SUM(P_47) AS P47,
SUM(P_PE) AS PPE,
SUM(P_PG) AS PPG,
SUM(D_01) AS D01,
SUM(D_02) AS D02,
SUM(D_03) AS D03,
SUM(D_04) AS D04,
SUM(D_05) AS D05,
SUM(D_06) AS D06,
SUM(D_07) AS D07,
SUM(D_08) AS D08,
SUM(D_09) AS D09,
SUM(D_10) AS D10,
SUM(D_11) AS D11,
SUM(D_12) AS D12,
SUM(D_13) AS D13,
SUM(D_14) AS D14,
SUM(D_15) AS D15,
SUM(D_16) AS D16,
SUM(D_17) AS D17,
SUM(D_18) AS D18,
SUM(D_19) AS D19,
SUM(D_20) AS D20,
SUM(D_21) AS D21,
SUM(D_22) AS D22,
SUM(D_23) AS D23,
SUM(D_24) AS D24,
SUM(D_25) AS D25,
SUM(D_26) AS D26,
SUM(D_27) AS D27,
SUM(D_28) AS D28,
SUM(D_29) AS D29,
SUM(D_30) AS D30,
SUM(D_31) AS D31,
SUM(D_32) AS D32,
SUM(D_33) AS D33,
SUM(D_34) AS D34,
SUM(D_35) AS D35,
SUM(D_36) AS D36,
SUM(D_37) AS D37,
SUM(D_38) AS D38,
SUM(D_39) AS D39,
SUM(D_40) AS D40,
SUM(D_41) AS D41,
SUM(D_42) AS D42,
SUM(D_CB) AS DCB
FROM hojaicp
WHERE NUMEROQUINCENA = '$quincena'
AND TPLANTEL = 'EMSAD'";

$res = mysqli_query($conexion,$sql);
$row = mysqli_fetch_assoc($res);


// GRAVABLES
$sheet->setCellValue('E9',$row['P01']);
$sheet->setCellValue('E10',$row['P_01A']);
$sheet->setCellValue('E11',$row['P_01B']);
$sheet->setCellValue('E12',$row['P_01C']);
$sheet->setCellValue('E13',$row['P_01D']);
$sheet->setCellValue('E14',$row['P_01E']);
$sheet->setCellValue('E15',$row['P18']);
$sheet->setCellValue('E16',$row['P19']);

// NO GRAVABLES
$sheet->setCellValue('E20',$row['P02']);
$sheet->setCellValue('E21',$row['P03']);
$sheet->setCellValue('E22',$row['P04']);
$sheet->setCellValue('E23',$row['P05']);
$sheet->setCellValue('E24',$row['P06']);
$sheet->setCellValue('E25',$row['P07']);
$sheet->setCellValue('E26',$row['P08']);
$sheet->setCellValue('E27',$row['P09']);
$sheet->setCellValue('E28',$row['P10']);
$sheet->setCellValue('E29',$row['P11']);
$sheet->setCellValue('E30',$row['P12']);
$sheet->setCellValue('E31',$row['P13']);
$sheet->setCellValue('E32',$row['P14']);
$sheet->setCellValue('E33',$row['P15']);
$sheet->setCellValue('E34',$row['P16']);
$sheet->setCellValue('E35',$row['P17']);

$sheet->setCellValue('E36',$row['P20']);
$sheet->setCellValue('E37',$row['P21']);
$sheet->setCellValue('E38',$row['P22']);
$sheet->setCellValue('E39',$row['P23']);
$sheet->setCellValue('E40',$row['P24']);
$sheet->setCellValue('E41',$row['P25']);
$sheet->setCellValue('E42',$row['P26']);
$sheet->setCellValue('E43',$row['P27']);

$sheet->setCellValue('E44',$row['P28']);
$sheet->setCellValue('E45',$row['P29']);
$sheet->setCellValue('E46',$row['P30']);
$sheet->setCellValue('E47',$row['P31']);
$sheet->setCellValue('E48',$row['P32']);
$sheet->setCellValue('E49',$row['P33']);
$sheet->setCellValue('E50',$row['P34']);
$sheet->setCellValue('E51',$row['P35']);

$sheet->setCellValue('E52',$row['P36']);
$sheet->setCellValue('E53',$row['P37']);
$sheet->setCellValue('E54',$row['P38']);
$sheet->setCellValue('E55',$row['P39']);
$sheet->setCellValue('E56',$row['P40']);
$sheet->setCellValue('E57',$row['P41']);
$sheet->setCellValue('E58',$row['P42']);
$sheet->setCellValue('E59',$row['P43']);

$sheet->setCellValue('E60',$row['P44']);
$sheet->setCellValue('E61',$row['P45']);
$sheet->setCellValue('E62',$row['P46']);
$sheet->setCellValue('E63',$row['P47']);
$sheet->setCellValue('E64',$row['PPE']);
$sheet->setCellValue('E65',$row['PPG']);
$sheet->getStyle('E9:E115')->applyFromArray($styleMoney);



$sheet->setCellValue('E71',$row['D01']);
$sheet->setCellValue('E72',$row['D02']);
$sheet->setCellValue('E73',$row['D03']);
$sheet->setCellValue('E74',$row['D04']);
$sheet->setCellValue('E75',$row['D05']);
$sheet->setCellValue('E76',$row['D06']);
$sheet->setCellValue('E77',$row['D07']);
$sheet->setCellValue('E78',$row['D08']);

$sheet->setCellValue('E79',$row['D09']);
$sheet->setCellValue('E80',$row['D10']);
$sheet->setCellValue('E81',$row['D11']);
$sheet->setCellValue('E82',$row['D12']);
$sheet->setCellValue('E83',$row['D13']);
$sheet->setCellValue('E84',$row['D14']);
$sheet->setCellValue('E85',$row['D15']);
$sheet->setCellValue('E86',$row['D16']);

$sheet->setCellValue('E87',$row['D17']);
$sheet->setCellValue('E88',$row['D18']);
$sheet->setCellValue('E89',$row['D19']);
$sheet->setCellValue('E90',$row['D20']);
$sheet->setCellValue('E91',$row['D21']);
$sheet->setCellValue('E92',$row['D22']);
$sheet->setCellValue('E93',$row['D23']);
$sheet->setCellValue('E94',$row['D24']);

$sheet->setCellValue('E95',$row['D25']);
$sheet->setCellValue('E96',$row['D26']);
$sheet->setCellValue('E97',$row['D27']);
$sheet->setCellValue('E98',$row['D28']);
$sheet->setCellValue('E99',$row['D29']);
$sheet->setCellValue('E100',$row['D30']);
$sheet->setCellValue('E101',$row['D31']);
$sheet->setCellValue('E102',$row['D32']);

$sheet->setCellValue('E103',$row['D33']);
$sheet->setCellValue('E104',$row['D34']);
$sheet->setCellValue('E105',$row['D35']);
$sheet->setCellValue('E106',$row['D36']);
$sheet->setCellValue('E107',$row['D37']);
$sheet->setCellValue('E108',$row['D38']);
$sheet->setCellValue('E109',$row['D39']);
$sheet->setCellValue('E110',$row['D40']);

$sheet->setCellValue('E111',$row['D41']);
$sheet->setCellValue('E112',$row['D42']);
$sheet->setCellValue('E113',$row['DCB']);


// DEDUCCION ESPECIAL

$sheet->getStyle('C71:C113')->applyFromArray($styleMoney);
$sheet->setCellValue('C17','=SUM(C9:C16)');
$sheet->setCellValue('C67','=SUM(C18:C65)');
$sheet->setCellValue('C68','=C17+C67');
$sheet->setCellValue('C114','=SUM(C71:C113)');
$sheet->setCellValue('C115','=C68-C114');


$sheet->setCellValue('E113',$row['DCB']);
$sheet->getStyle('E71:E113')->applyFromArray($styleMoney);
$sheet->setCellValue('E17','=SUM(E9:E16)');
$sheet->setCellValue('E67','=SUM(E18:E65)');
$sheet->setCellValue('E68','=E17+E67');
$sheet->setCellValue('E114','=SUM(E71:E113)');
$sheet->setCellValue('E115','=E68-E114');



// ================= CREAR HOJA =================
$sheet2 = $spreadsheet->createSheet();
$sheet2->setTitle('EMSAD2');

// ORIENTACIÓN Y MÁRGENES
$sheet2->getPageSetup()->setOrientation(
    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
);
$sheet2->getPageMargins()->setLeft(0.25);

// ================= ESTILOS =================

$styleTitulo = [
    'font' => [
        'bold' => true,
        'size' => 12,
        'name' => 'Calibri'
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'D9D9D9']
    ]
];

$styleTexto = [
    'font' => [
        'bold' => true,
        'size' => 13,
        'name' => 'Calibri'
    ]
];

$styleMoney = [
    'numberFormat' => [
        'formatCode' => '"$"#,##0.00'
    ]
];

// ================= MERGES =================

$sheet2->mergeCells('B1:D1');
$sheet2->mergeCells('B2:D2');
$sheet2->mergeCells('B3:D3');
$sheet2->mergeCells('B4:D4');
$sheet2->mergeCells('B5:D5');

// ================= COLUMNAS =================

$sheet2->getColumnDimension('A')->setWidth(59);
$sheet2->getColumnDimension('B')->setWidth(20);
$sheet2->getColumnDimension('C')->setWidth(24);
$sheet2->getColumnDimension('D')->setWidth(24);
$sheet2->getColumnDimension('E')->setWidth(23.14);

// ================= LOGO =================

$drawing = new Drawing();
$drawing->setPath(ROOT . '/public/frontcss/Images/Sefi.bmp');
$drawing->setCoordinates('A1');
$drawing->setHeight(80);
$drawing->setWorksheet($sheet2);

// ================= ENCABEZADO =================

$sheet2->setCellValue('B1','GOBIERNO DEL ESTADO DE GUERRERO');
$sheet2->setCellValue('B2','COLEGIO DE BACHILLERES');
$sheet2->setCellValue('B3','ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS');
$sheet2->setCellValue('B4',$numeroquincenatexto.' '.$mes.' DEL '.$quincena2);
$sheet2->setCellValue('B5','PLANTELES EMSAD');

$sheet2->setCellValue('B7','PRESUPUESTADO');
$sheet2->setCellValue('C7','EJERCIDO');
$sheet2->setCellValue('D7','SUPERAVIT/DEFICIT');

// aplicar estilo
$sheet2->getStyle('B1:D7')->applyFromArray($styleTitulo);

// ================= CONTENIDO =================

// fila 10
$sheet2->setCellValue('A10','CONCEPTOS GRAVADOS ISSSTE');
$sheet2->setCellValue('B10','=EMSAD1!C17');
$sheet2->setCellValue('C10','=EMSAD1!E17');
$sheet2->setCellValue('D10','=B10-C10');

// fila 12
$sheet2->setCellValue('A12','D-03 SEG. DE SALUD Y ACTIVOS ISSSTE 7.375%');
$sheet2->setCellValue('B12','=(B10*7.375)/100');
$sheet2->setCellValue('C12','=(C10*7.375)/100');
$sheet2->setCellValue('D12','=B12-C12');

// fila 13
$sheet2->setCellValue('A13','D-21 SEG. DE SALUD PENSIONADOS ISSSTE 0.72%');
$sheet2->setCellValue('B13','=(B10*0.72)/100');
$sheet2->setCellValue('C13','=(C10*0.72)/100');
$sheet2->setCellValue('D13','=B13-C13');

// fila 14
$sheet2->setCellValue('A14','RIESGO DE TRABAJO 0.75%');
$sheet2->setCellValue('B14','=(B10*0.75)/100');
$sheet2->setCellValue('C14','=(C10*0.75)/100');
$sheet2->setCellValue('D14','=B14-C14');

// fila 15
$sheet2->setCellValue('A15','D-04 RETIRO CESANTIA 5.175%');
$sheet2->setCellValue('B15','=(B10*5.175)/100');
$sheet2->setCellValue('C15','=(C10*5.175)/100');
$sheet2->setCellValue('D15','=B15-C15');

// fila 16
$sheet2->setCellValue('A16','D-22 INVALIDEZ Y VIDA 0.625%');
$sheet2->setCellValue('B16','=(B10*0.625)/100');
$sheet2->setCellValue('C16','=(C10*0.625)/100');
$sheet2->setCellValue('D16','=B16-C16');

// fila 17
$sheet2->setCellValue('A17','SERV. SOCIALES 0.5%');
$sheet2->setCellValue('B17','=(B10*0.5)/100');
$sheet2->setCellValue('C17','=(C10*0.5)/100');
$sheet2->setCellValue('D17','=B17-C17');

// fila 18
$sheet2->setCellValue('A18','FOVISSTE 5%');
$sheet2->setCellValue('B18','=(B10*5)/100');
$sheet2->setCellValue('C18','=(C10*5)/100');
$sheet2->setCellValue('D18','=B18-C18');

// totales
$sheet2->setCellValue('D20','=SUM(D10:D19)');
$sheet2->setCellValue('C20','=D20');

// totales generales
$sheet2->setCellValue('A22','TOTALES');
$sheet2->setCellValue('B22','=SUM(B10:B21)');
$sheet2->setCellValue('C22','=SUM(C10:C21)');

// previsión social
$sheet2->setCellValue('A24','APORTACIÓN A PREVISION SOCIAL');
$sheet2->setCellValue('B24','=D20');

// PPE + PPG
$sheet2->setCellValue('A26','PPE Y PPG');
$sheet2->setCellValue('B26','=EMSAD1!E64+EMSAD1!E65');

// resultado final
$sheet2->setCellValue('A28','PREV. SOCIAL CONTINGENTE');
$sheet2->setCellValue('B28','=B24-B26');

// aplicar formato moneda
$sheet2->getStyle('B10:D28')->applyFromArray($styleMoney);






//////////////inicia cooperacion
// ================= CREAR EXCEL =================
$sheet3 = $spreadsheet->createSheet();
$sheet3->setTitle('COOPERACION1');

///////////////////////////////////////////////////////////
//////////////////// FORMATOS EXACTOS //////////////////////
///////////////////////////////////////////////////////////

// MONEDA (equivalente a $currency_format)
$styleMoney = [
    'numberFormat' => [
        'formatCode' => '"$"#,##0.00'
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_RIGHT
    ]
];

// ENCABEZADO GRIS
$styleHeader = [
    'font' => ['bold' => true],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'D9D9D9']
    ],
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ]
];

///////////////////////////////////////////////////////////
//////////////////// DISEÑO EXACTO /////////////////////////
///////////////////////////////////////////////////////////

// COLUMNAS EXACTAS
$sheet3->getColumnDimension('A')->setWidth(40.71);
$sheet3->getColumnDimension('B')->setWidth(14.14);
$sheet3->getColumnDimension('C')->setWidth(31.86);
$sheet3->getColumnDimension('D')->setWidth(10.71);
$sheet3->getColumnDimension('E')->setWidth(23.14);

// MERGES EXACTOS (MISMAS POSICIONES)
$sheet3->mergeCells('B1:E1');
$sheet3->mergeCells('B2:E2');
$sheet3->mergeCells('B3:E3');
$sheet3->mergeCells('B4:E4');
$sheet3->mergeCells('B5:E5');

///////////////////////////////////////////////////////////
//////////////////// LOGO (insertBitmap) ///////////////////
///////////////////////////////////////////////////////////

$drawing = new Drawing();
$drawing->setName('Logo');
$drawing->setPath(ROOT . '/public/frontcss/Images/Sefi.bmp'); // MISMA RUTA
$drawing->setCoordinates('A1');
$drawing->setHeight(80);
$drawing->setWorksheet($sheet3);

///////////////////////////////////////////////////////////
//////////////////// ENCABEZADO EXACTO /////////////////////
///////////////////////////////////////////////////////////

$sheet3->setCellValue('B1','GOBIERNO DEL ESTADO DE GUERRERO');
$sheet3->setCellValue('B2','COLEGIO DE BACHILLERES');
$sheet3->setCellValue('B3','ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS');
$sheet3->setCellValue('B4',$numeroquincenatexto.' '.$mes.' DEL '.$quincena2);
$sheet3->setCellValue('B5','PLANTELES COOPERACION');

// APLICAR ESTILO CENTRADO
$sheet3->getStyle('B1:B5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

///////////////////////////////////////////////////////////
//////////////////// TITULOS TABLA /////////////////////////
///////////////////////////////////////////////////////////

$sheet3->setCellValue('A8','CONCEPTO');
$sheet3->setCellValue('B8','CLAVE');
$sheet3->setCellValue('C8','PRESUPUESTADO');
$sheet3->setCellValue('E8','EJERCIDO');

// ESTILO GRIS EXACTO
$sheet3->getStyle('A8:E8')->applyFromArray($styleHeader);

///////////////////////////////////////////////////////////
//////////////////// ALTURA FILAS //////////////////////////
///////////////////////////////////////////////////////////
// ================= ENCABEZADOS =================

// fila 8 (índice 7 en PEAR)
$sheet3->setCellValue('A8','CONCEPTOS GRAVABLES');
$sheet3->setCellValue('B8','CLAVE');

// CLAVES GRAVABLES
$sheet3->setCellValue('B9','P01');
$sheet3->setCellValue('B10','P_01A');
$sheet3->setCellValue('B11','P_01B');
$sheet3->setCellValue('B12','P_01C');
$sheet3->setCellValue('B13','P_01D');
$sheet3->setCellValue('B14','P_01E');
$sheet3->setCellValue('B15','P18');
$sheet3->setCellValue('B16','P19');

// SUMA
$sheet3->setCellValue('A17','SUMA');

// ================= NO GRAVABLES =================

$sheet3->setCellValue('A19','CONCEPTOS NO GRAVABLES');
$sheet3->setCellValue('B19','CLAVE');

// lista completa
$labelscooperacion = [
'P02','P03','P04','P05','P06','P07','P08','P09','P10','P11',
'P12','P13','P14','P15','P16','P17','P20','P21','P22','P23',
'P24','P25','P26','P27','P28','P29','P30','P31','P32','P33',
'P34','P35','P36','P37','P38','P39','P40','P41','P42','P43',
'P44','P45','P46','P47','PPE','PPG'
];

$fila = 20;
foreach ($labelscooperacion as $labelscooperacion) {
    $sheet3->setCellValue('B'.$fila, $labelscooperacion);
    $fila++;
}

// SUMA Y TOTAL
$sheet3->setCellValue('A67','SUMA');
$sheet3->setCellValue('A68','TOTAL PERCEPCIONES');

// ================= DEDUCCIONES =================

$sheet3->setCellValue('A70','DEDUCCIONES');
$sheet3->setCellValue('B70','CLAVE');

// D01 ? D42
$fila = 71;
for ($i = 1; $i <= 42; $i++) {
    $clave = 'D' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $sheet3->setCellValue('B'.$fila, $clave);
    $fila++;
}

// DCB
$sheet3->setCellValue('B113','DCB');

// TOTALES
$sheet3->setCellValue('A114','TOTAL DEDUCCIONES');
$sheet3->setCellValue('A115','NETO A RECIBIR');



for ($i = 1; $i <= 120; $i++) {
    $sheet3->getRowDimension($i)->setRowHeight(18);
}

$sqlcoopera = "SELECT 
SUM(P_01) AS P01,
SUM(P_01A) AS P_01A,
SUM(P_01B) AS P_01B,
SUM(P_01C) AS P_01C,
SUM(P_01D) AS P_01D,
SUM(P_01E) AS P_01E,
SUM(P_18) AS P18,
SUM(P_19) AS P19,

SUM(P_02) AS P02,
SUM(P_03) AS P03,
SUM(P_04) AS P04,
SUM(P_05) AS P05,
SUM(P_06) AS P06,
SUM(P_07) AS P07,
SUM(P_08) AS P08,
SUM(P_09) AS P09,
SUM(P_10) AS P10,
SUM(P_11) AS P11,
SUM(P_12) AS P12,
SUM(P_13) AS P13,
SUM(P_14) AS P14,
SUM(P_15) AS P15,
SUM(P_16) AS P16,
SUM(P_17) AS P17,

SUM(P_20) AS P20,
SUM(P_21) AS P21,
SUM(P_22) AS P22,
SUM(P_23) AS P23,
SUM(P_24) AS P24,
SUM(P_25) AS P25,
SUM(P_26) AS P26,
SUM(P_27) AS P27,
SUM(P_28) AS P28,
SUM(P_29) AS P29,
SUM(P_30) AS P30,
SUM(P_31) AS P31,
SUM(P_32) AS P32,
SUM(P_33) AS P33,
SUM(P_34) AS P34,
SUM(P_35) AS P35,
SUM(P_36) AS P36,
SUM(P_37) AS P37,
SUM(P_38) AS P38,
SUM(P_39) AS P39,
SUM(P_40) AS P40,
SUM(P_41) AS P41,
SUM(P_42) AS P42,
SUM(P_43) AS P43,
SUM(P_44) AS P44,
SUM(P_45) AS P45,
SUM(P_46) AS P46,
SUM(P_47) AS P47,

SUM(P_PE) AS PPE,
SUM(P_PG) AS PPG,

SUM(D_01)   AS   D01,
SUM(D_02)   AS   D02,
SUM(D_03)   AS   D03,
SUM(D_04)   AS   D04,
SUM(D_05)   AS   D05,
SUM(D_06)   AS   D06,
SUM(D_07)   AS   D07,
SUM(D_08)   AS   D08,
SUM(D_09)   AS   D09,
SUM(D_10)   AS   D10,
SUM(D_11)   AS   D11,
SUM(D_12)   AS   D12,
SUM(D_13)   AS   D13,
SUM(D_14)   AS   D14,
SUM(D_15)   AS   D15,
SUM(D_16)   AS   D16,
SUM(D_17)   AS   D17,
SUM(D_18)   AS   D18,
SUM(D_19)   AS   D19,
SUM(D_20)   AS   D20,
SUM(D_21)   AS   D21,
SUM(D_22)   AS   D22,
SUM(D_23)   AS   D23,
SUM(D_24)   AS   D24,
SUM(D_25)   AS   D25,
SUM(D_26)   AS   D26,
SUM(D_27)   AS   D27,
SUM(D_28)   AS   D28,
SUM(D_29)   AS   D29,
SUM(D_30)   AS   D30,
SUM(D_31)   AS   D31,
SUM(D_32)   AS   D32,
SUM(D_33)   AS   D33,
SUM(D_34)   AS   D34,
SUM(D_35)   AS   D35,
SUM(D_36)   AS   D36,
SUM(D_37)   AS   D37,
SUM(D_38)   AS   D38,
SUM(D_39)   AS   D39,
SUM(D_40)   AS   D40,
SUM(D_41)   AS   D41,
SUM(D_42)   AS   D42,
SUM(D_CB)   AS   DCB

FROM hojai
WHERE NUMEROQUINCENA = '$quincena'
AND TPLANTEL = 'COOPERACION'";
$rescoopera = mysqli_query($conexion,$sqlcoopera);
$rowcoopera = mysqli_fetch_assoc($rescoopera);
//$worksheet->write(row,col,valor);
$sheet3->setCellValue('C9',$rowcoopera['P01']);
$sheet3->setCellValue('C10',$rowcoopera['P_01A']);
$sheet3->setCellValue('C11',$rowcoopera['P_01B']);
$sheet3->setCellValue('C12',$rowcoopera['P_01C']);
$sheet3->setCellValue('C13',$rowcoopera['P_01D']);
$sheet3->setCellValue('C14',$rowcoopera['P_01E']);
$sheet3->setCellValue('C15',$rowcoopera['P18']);
$sheet3->setCellValue('C16',$rowcoopera['P19']);




$sheet3->setCellValue('C20',$rowcoopera['P02']);
$sheet3->setCellValue('C21',$rowcoopera['P03']);
$sheet3->setCellValue('C22',$rowcoopera['P04']);
$sheet3->setCellValue('C23',$rowcoopera['P05']);
$sheet3->setCellValue('C24',$rowcoopera['P06']);
$sheet3->setCellValue('C25',$rowcoopera['P07']);
$sheet3->setCellValue('C26',$rowcoopera['P08']);
$sheet3->setCellValue('C27',$rowcoopera['P09']);
$sheet3->setCellValue('C28',$rowcoopera['P10']);
$sheet3->setCellValue('C29',$rowcoopera['P11']);
$sheet3->setCellValue('C30',$rowcoopera['P12']);
$sheet3->setCellValue('C31',$rowcoopera['P13']);

$sheet3->setCellValue('C32',$rowcoopera['P14']);
$sheet3->setCellValue('C33',$rowcoopera['P15']);
$sheet3->setCellValue('C34',$rowcoopera['P16']);
$sheet3->setCellValue('C35',$rowcoopera['P17']);

$sheet3->setCellValue('C36',$rowcoopera['P20']);
$sheet3->setCellValue('C37',$rowcoopera['P21']);
$sheet3->setCellValue('C38',$rowcoopera['P22']);
$sheet3->setCellValue('C39',$rowcoopera['P23']);
$sheet3->setCellValue('C40',$rowcoopera['P24']);
$sheet3->setCellValue('C41',$rowcoopera['P25']);
$sheet3->setCellValue('C42',$rowcoopera['P26']);
$sheet3->setCellValue('C43',$rowcoopera['P27']);

$sheet3->setCellValue('C44',$rowcoopera['P28']);
$sheet3->setCellValue('C45',$rowcoopera['P29']);
$sheet3->setCellValue('C46',$rowcoopera['P30']);
$sheet3->setCellValue('C47',$rowcoopera['P31']);
$sheet3->setCellValue('C48',$rowcoopera['P32']);
$sheet3->setCellValue('C49',$rowcoopera['P33']);
$sheet3->setCellValue('C50',$rowcoopera['P34']);
$sheet3->setCellValue('C51',$rowcoopera['P35']);

$sheet3->setCellValue('C52',$rowcoopera['P36']);
$sheet3->setCellValue('C53',$rowcoopera['P37']);
$sheet3->setCellValue('C54',$rowcoopera['P38']);
$sheet3->setCellValue('C55',$rowcoopera['P39']);
$sheet3->setCellValue('C56',$rowcoopera['P40']);
$sheet3->setCellValue('C57',$rowcoopera['P41']);
$sheet3->setCellValue('C58',$rowcoopera['P42']);
$sheet3->setCellValue('C59',$rowcoopera['P43']);

$sheet3->setCellValue('C60',$rowcoopera['P44']);
$sheet3->setCellValue('C61',$rowcoopera['P45']);
$sheet3->setCellValue('C62',$rowcoopera['P46']);
$sheet3->setCellValue('C63',$rowcoopera['P47']);
$sheet3->setCellValue('C65',$rowcoopera['PPE']);
$sheet3->setCellValue('C66',$rowcoopera['PPG']);
$sheet3->getStyle('C9:C115')->applyFromArray($styleMoney);
$sheet3->setCellValue('C71',$rowcoopera['D01']);
$sheet3->setCellValue('C72',$rowcoopera['D02']);
$sheet3->setCellValue('C73',$rowcoopera['D03']);
$sheet3->setCellValue('C74',$rowcoopera['D04']);
$sheet3->setCellValue('C75',$rowcoopera['D05']);
$sheet3->setCellValue('C76',$rowcoopera['D06']);
$sheet3->setCellValue('C77',$rowcoopera['D07']);
$sheet3->setCellValue('C78',$rowcoopera['D08']);

$sheet3->setCellValue('C79',$rowcoopera['D09']);
$sheet3->setCellValue('C80',$rowcoopera['D10']);
$sheet3->setCellValue('C81',$rowcoopera['D11']);
$sheet3->setCellValue('C82',$rowcoopera['D12']);
$sheet3->setCellValue('C83',$rowcoopera['D13']);
$sheet3->setCellValue('C84',$rowcoopera['D14']);
$sheet3->setCellValue('C85',$rowcoopera['D15']);
$sheet3->setCellValue('C86',$rowcoopera['D16']);

$sheet3->setCellValue('C87',$rowcoopera['D17']);
$sheet3->setCellValue('C88',$rowcoopera['D18']);
$sheet3->setCellValue('C89',$rowcoopera['D19']);
$sheet3->setCellValue('C90',$rowcoopera['D20']);
$sheet3->setCellValue('C91',$rowcoopera['D21']);
$sheet3->setCellValue('C92',$rowcoopera['D22']);
$sheet3->setCellValue('C93',$rowcoopera['D23']);
$sheet3->setCellValue('C94',$rowcoopera['D24']);

$sheet3->setCellValue('C95',$rowcoopera['D25']);
$sheet3->setCellValue('C96',$rowcoopera['D26']);
$sheet3->setCellValue('C97',$rowcoopera['D27']);
$sheet3->setCellValue('C98',$rowcoopera['D28']);
$sheet3->setCellValue('C99',$rowcoopera['D29']);
$sheet3->setCellValue('C100',$rowcoopera['D30']);
$sheet3->setCellValue('C101',$rowcoopera['D31']);
$sheet3->setCellValue('C102',$rowcoopera['D32']);

$sheet3->setCellValue('C103',$rowcoopera['D33']);
$sheet3->setCellValue('C104',$rowcoopera['D34']);
$sheet3->setCellValue('C105',$rowcoopera['D35']);
$sheet3->setCellValue('C106',$rowcoopera['D36']);
$sheet3->setCellValue('C107',$rowcoopera['D37']);
$sheet3->setCellValue('C108',$rowcoopera['D38']);
$sheet3->setCellValue('C109',$rowcoopera['D39']);
$sheet3->setCellValue('C110',$rowcoopera['D40']);

$sheet3->setCellValue('C111',$rowcoopera['D41']);
$sheet3->setCellValue('C112',$rowcoopera['D42']);
$sheet3->setCellValue('C113',$rowcoopera['DCB']);


$sqlcooperacion = "SELECT 
SUM(P_01) AS P01,
SUM(P_01A) AS P_01A,
SUM(P_01B) AS P_01B,
SUM(P_01C) AS P_01C,
SUM(P_01D) AS P_01D,
SUM(P_01E) AS P_01E,
SUM(P_18) AS P18,
SUM(P_19) AS P19,
SUM(P_02) AS P02,
SUM(P_03) AS P03,
SUM(P_04) AS P04,
SUM(P_05) AS P05,
SUM(P_06) AS P06,
SUM(P_07) AS P07,
SUM(P_08) AS P08,
SUM(P_09) AS P09,
SUM(P_10) AS P10,
SUM(P_11) AS P11,
SUM(P_12) AS P12,
SUM(P_13) AS P13,
SUM(P_14) AS P14,
SUM(P_15) AS P15,
SUM(P_16) AS P16,
SUM(P_17) AS P17,
SUM(P_20) AS P20,
SUM(P_21) AS P21,
SUM(P_22) AS P22,
SUM(P_23) AS P23,
SUM(P_24) AS P24,
SUM(P_25) AS P25,
SUM(P_26) AS P26,
SUM(P_27) AS P27,
SUM(P_28) AS P28,
SUM(P_29) AS P29,
SUM(P_30) AS P30,
SUM(P_31) AS P31,
SUM(P_32) AS P32,
SUM(P_33) AS P33,
SUM(P_34) AS P34,
SUM(P_35) AS P35,
SUM(P_36) AS P36,
SUM(P_37) AS P37,
SUM(P_38) AS P38,
SUM(P_39) AS P39,
SUM(P_40) AS P40,
SUM(P_41) AS P41,
SUM(P_42) AS P42,
SUM(P_43) AS P43,
SUM(P_44) AS P44,
SUM(P_45) AS P45,
SUM(P_46) AS P46,
SUM(P_47) AS P47,
SUM(P_PE) AS PPE,
SUM(P_PG) AS PPG,
SUM(D_01) AS D01,
SUM(D_02) AS D02,
SUM(D_03) AS D03,
SUM(D_04) AS D04,
SUM(D_05) AS D05,
SUM(D_06) AS D06,
SUM(D_07) AS D07,
SUM(D_08) AS D08,
SUM(D_09) AS D09,
SUM(D_10) AS D10,
SUM(D_11) AS D11,
SUM(D_12) AS D12,
SUM(D_13) AS D13,
SUM(D_14) AS D14,
SUM(D_15) AS D15,
SUM(D_16) AS D16,
SUM(D_17) AS D17,
SUM(D_18) AS D18,
SUM(D_19) AS D19,
SUM(D_20) AS D20,
SUM(D_21) AS D21,
SUM(D_22) AS D22,
SUM(D_23) AS D23,
SUM(D_24) AS D24,
SUM(D_25) AS D25,
SUM(D_26) AS D26,
SUM(D_27) AS D27,
SUM(D_28) AS D28,
SUM(D_29) AS D29,
SUM(D_30) AS D30,
SUM(D_31) AS D31,
SUM(D_32) AS D32,
SUM(D_33) AS D33,
SUM(D_34) AS D34,
SUM(D_35) AS D35,
SUM(D_36) AS D36,
SUM(D_37) AS D37,
SUM(D_38) AS D38,
SUM(D_39) AS D39,
SUM(D_40) AS D40,
SUM(D_41) AS D41,
SUM(D_42) AS D42,
SUM(D_CB) AS DCB
FROM hojaicp
WHERE NUMEROQUINCENA = '$quincena'
AND TPLANTEL = 'COOPERACION'";

$rescooperacion = mysqli_query($conexion,$sqlcooperacion);
$rowcooperacion = mysqli_fetch_assoc($rescooperacion);


// GRAVABLES
$sheet3->setCellValue('E9',$rowcooperacion['P01']);
$sheet3->setCellValue('E10',$rowcooperacion['P_01A']);
$sheet3->setCellValue('E11',$rowcooperacion['P_01B']);
$sheet3->setCellValue('E12',$rowcooperacion['P_01C']);
$sheet3->setCellValue('E13',$rowcooperacion['P_01D']);
$sheet3->setCellValue('E14',$rowcooperacion['P_01E']);
$sheet3->setCellValue('E15',$rowcooperacion['P18']);
$sheet3->setCellValue('E16',$rowcooperacion['P19']);

// NO GRAVABLES
$sheet3->setCellValue('E20',$rowcooperacion['P02']);
$sheet3->setCellValue('E21',$rowcooperacion['P03']);
$sheet3->setCellValue('E22',$rowcooperacion['P04']);
$sheet3->setCellValue('E23',$rowcooperacion['P05']);
$sheet3->setCellValue('E24',$rowcooperacion['P06']);
$sheet3->setCellValue('E25',$rowcooperacion['P07']);
$sheet3->setCellValue('E26',$rowcooperacion['P08']);
$sheet3->setCellValue('E27',$rowcooperacion['P09']);
$sheet3->setCellValue('E28',$rowcooperacion['P10']);
$sheet3->setCellValue('E29',$rowcooperacion['P11']);
$sheet3->setCellValue('E30',$rowcooperacion['P12']);
$sheet3->setCellValue('E31',$rowcooperacion['P13']);
$sheet3->setCellValue('E32',$rowcooperacion['P14']);
$sheet3->setCellValue('E33',$rowcooperacion['P15']);
$sheet3->setCellValue('E34',$rowcooperacion['P16']);
$sheet3->setCellValue('E35',$rowcooperacion['P17']);

$sheet3->setCellValue('E36',$rowcooperacion['P20']);
$sheet3->setCellValue('E37',$rowcooperacion['P21']);
$sheet3->setCellValue('E38',$rowcooperacion['P22']);
$sheet3->setCellValue('E39',$rowcooperacion['P23']);
$sheet3->setCellValue('E40',$rowcooperacion['P24']);
$sheet3->setCellValue('E41',$rowcooperacion['P25']);
$sheet3->setCellValue('E42',$rowcooperacion['P26']);
$sheet3->setCellValue('E43',$rowcooperacion['P27']);

$sheet3->setCellValue('E44',$rowcooperacion['P28']);
$sheet3->setCellValue('E45',$rowcooperacion['P29']);
$sheet3->setCellValue('E46',$rowcooperacion['P30']);
$sheet3->setCellValue('E47',$rowcooperacion['P31']);
$sheet3->setCellValue('E48',$rowcooperacion['P32']);
$sheet3->setCellValue('E49',$rowcooperacion['P33']);
$sheet3->setCellValue('E50',$rowcooperacion['P34']);
$sheet3->setCellValue('E51',$rowcooperacion['P35']);

$sheet3->setCellValue('E52',$rowcooperacion['P36']);
$sheet3->setCellValue('E53',$rowcooperacion['P37']);
$sheet3->setCellValue('E54',$rowcooperacion['P38']);
$sheet3->setCellValue('E55',$rowcooperacion['P39']);
$sheet3->setCellValue('E56',$rowcooperacion['P40']);
$sheet3->setCellValue('E57',$rowcooperacion['P41']);
$sheet3->setCellValue('E58',$rowcooperacion['P42']);
$sheet3->setCellValue('E59',$rowcooperacion['P43']);

$sheet3->setCellValue('E60',$rowcooperacion['P44']);
$sheet3->setCellValue('E61',$rowcooperacion['P45']);
$sheet3->setCellValue('E62',$rowcooperacion['P46']);
$sheet3->setCellValue('E63',$rowcooperacion['P47']);
$sheet3->setCellValue('E64',$rowcooperacion['PPE']);
$sheet3->setCellValue('E65',$rowcooperacion['PPG']);
$sheet3->getStyle('E9:E115')->applyFromArray($styleMoney);



$sheet3->setCellValue('E71',$rowcooperacion['D01']);
$sheet3->setCellValue('E72',$rowcooperacion['D02']);
$sheet3->setCellValue('E73',$rowcooperacion['D03']);
$sheet3->setCellValue('E74',$rowcooperacion['D04']);
$sheet3->setCellValue('E75',$rowcooperacion['D05']);
$sheet3->setCellValue('E76',$rowcooperacion['D06']);
$sheet3->setCellValue('E77',$rowcooperacion['D07']);
$sheet3->setCellValue('E78',$rowcooperacion['D08']);

$sheet3->setCellValue('E79',$rowcooperacion['D09']);
$sheet3->setCellValue('E80',$rowcooperacion['D10']);
$sheet3->setCellValue('E81',$rowcooperacion['D11']);
$sheet3->setCellValue('E82',$rowcooperacion['D12']);
$sheet3->setCellValue('E83',$rowcooperacion['D13']);
$sheet3->setCellValue('E84',$rowcooperacion['D14']);
$sheet3->setCellValue('E85',$rowcooperacion['D15']);
$sheet3->setCellValue('E86',$rowcooperacion['D16']);

$sheet3->setCellValue('E87',$rowcooperacion['D17']);
$sheet3->setCellValue('E88',$rowcooperacion['D18']);
$sheet3->setCellValue('E89',$rowcooperacion['D19']);
$sheet3->setCellValue('E90',$rowcooperacion['D20']);
$sheet3->setCellValue('E91',$rowcooperacion['D21']);
$sheet3->setCellValue('E92',$rowcooperacion['D22']);
$sheet3->setCellValue('E93',$rowcooperacion['D23']);
$sheet3->setCellValue('E94',$rowcooperacion['D24']);

$sheet3->setCellValue('E95',$rowcooperacion['D25']);
$sheet3->setCellValue('E96',$rowcooperacion['D26']);
$sheet3->setCellValue('E97',$rowcooperacion['D27']);
$sheet3->setCellValue('E98',$rowcooperacion['D28']);
$sheet3->setCellValue('E99',$rowcooperacion['D29']);
$sheet3->setCellValue('E100',$rowcooperacion['D30']);
$sheet3->setCellValue('E101',$rowcooperacion['D31']);
$sheet3->setCellValue('E102',$rowcooperacion['D32']);

$sheet3->setCellValue('E103',$rowcooperacion['D33']);
$sheet3->setCellValue('E104',$rowcooperacion['D34']);
$sheet3->setCellValue('E105',$rowcooperacion['D35']);
$sheet3->setCellValue('E106',$rowcooperacion['D36']);
$sheet3->setCellValue('E107',$rowcooperacion['D37']);
$sheet3->setCellValue('E108',$rowcooperacion['D38']);
$sheet3->setCellValue('E109',$rowcooperacion['D39']);
$sheet3->setCellValue('E110',$rowcooperacion['D40']);

$sheet3->setCellValue('E111',$rowcooperacion['D41']);
$sheet3->setCellValue('E112',$rowcooperacion['D42']);
$sheet3->setCellValue('E113',$rowcooperacion['DCB']);


// DEDUCCION ESPECIAL

$sheet3->getStyle('C71:C113')->applyFromArray($styleMoney);
$sheet3->setCellValue('C17','=SUM(C9:C16)');
$sheet3->setCellValue('C67','=SUM(C18:C65)');
$sheet3->setCellValue('C68','=C17+C67');
$sheet3->setCellValue('C114','=SUM(C71:C113)');
$sheet3->setCellValue('C115','=C68-C114');


//$sheet3->setCellValue('E113',$row['DCB']);
$sheet3->getStyle('E71:E113')->applyFromArray($styleMoney);
$sheet3->setCellValue('E17','=SUM(E9:E16)');
$sheet3->setCellValue('E67','=SUM(E18:E65)');
$sheet3->setCellValue('E68','=E17+E67');
$sheet3->setCellValue('E114','=SUM(E71:E113)');
$sheet3->setCellValue('E115','=E68-E114');


// ================= CREAR HOJA COOPERACION DOS =================
$sheet4 = $spreadsheet->createSheet();
$sheet4->setTitle('COOPERACION2');

// ORIENTACIÓN Y MÁRGENES
$sheet4->getPageSetup()->setOrientation(
    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
);
$sheet4->getPageMargins()->setLeft(0.25);

// ================= ESTILOS =================

$styleTitulo = [
    'font' => [
        'bold' => true,
        'size' => 12,
        'name' => 'Calibri'
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'D9D9D9']
    ]
];

$styleTexto = [
    'font' => [
        'bold' => true,
        'size' => 13,
        'name' => 'Calibri'
    ]
];

$styleMoney = [
    'numberFormat' => [
        'formatCode' => '"$"#,##0.00'
    ]
];

// ================= MERGES =================

$sheet4->mergeCells('B1:D1');
$sheet4->mergeCells('B2:D2');
$sheet4->mergeCells('B3:D3');
$sheet4->mergeCells('B4:D4');
$sheet4->mergeCells('B5:D5');

// ================= COLUMNAS =================

$sheet4->getColumnDimension('A')->setWidth(59);
$sheet4->getColumnDimension('B')->setWidth(20);
$sheet4->getColumnDimension('C')->setWidth(24);
$sheet4->getColumnDimension('D')->setWidth(24);
$sheet4->getColumnDimension('E')->setWidth(23.14);

// ================= LOGO =================

$drawing = new Drawing();
$drawing->setPath(ROOT . '/public/frontcss/Images/Sefi.bmp');
$drawing->setCoordinates('A1');
$drawing->setHeight(80);
$drawing->setWorksheet($sheet4);

// ================= ENCABEZADO =================

$sheet4->setCellValue('B1','GOBIERNO DEL ESTADO DE GUERRERO');
$sheet4->setCellValue('B2','COLEGIO DE BACHILLERES');
$sheet4->setCellValue('B3','ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS');
$sheet4->setCellValue('B4',$numeroquincenatexto.' '.$mes.' DEL '.$quincena2);
$sheet4->setCellValue('B5','PLANTELES COOPERACION');

$sheet4->setCellValue('B7','PRESUPUESTADO');
$sheet4->setCellValue('C7','EJERCIDO');
$sheet4->setCellValue('D7','SUPERAVIT/DEFICIT');

// aplicar estilo
$sheet4->getStyle('B1:D7')->applyFromArray($styleTitulo);

// ================= CONTENIDO =================

// fila 10
$sheet4->setCellValue('A10','CONCEPTOS GRAVADOS ISSSTE');
$sheet4->setCellValue('B10','=COOPERACION1!C17');
$sheet4->setCellValue('C10','=COOPERACION1!E17');
$sheet4->setCellValue('D10','=B10-C10');

// fila 12
$sheet4->setCellValue('A12','D-03 SEG. DE SALUD Y ACTIVOS ISSSTE 7.375%');
$sheet4->setCellValue('B12','=(B10*7.375)/100');
$sheet4->setCellValue('C12','=(C10*7.375)/100');
$sheet4->setCellValue('D12','=B12-C12');

// fila 13
$sheet4->setCellValue('A13','D-21 SEG. DE SALUD PENSIONADOS ISSSTE 0.72%');
$sheet4->setCellValue('B13','=(B10*0.72)/100');
$sheet4->setCellValue('C13','=(C10*0.72)/100');
$sheet4->setCellValue('D13','=B13-C13');

// fila 14
$sheet4->setCellValue('A14','RIESGO DE TRABAJO 0.75%');
$sheet4->setCellValue('B14','=(B10*0.75)/100');
$sheet4->setCellValue('C14','=(C10*0.75)/100');
$sheet4->setCellValue('D14','=B14-C14');

// fila 15
$sheet4->setCellValue('A15','D-04 RETIRO CESANTIA 5.175%');
$sheet4->setCellValue('B15','=(B10*5.175)/100');
$sheet4->setCellValue('C15','=(C10*5.175)/100');
$sheet4->setCellValue('D15','=B15-C15');

// fila 16
$sheet4->setCellValue('A16','D-22 INVALIDEZ Y VIDA 0.625%');
$sheet4->setCellValue('B16','=(B10*0.625)/100');
$sheet4->setCellValue('C16','=(C10*0.625)/100');
$sheet4->setCellValue('D16','=B16-C16');

// fila 17
$sheet4->setCellValue('A17','SERV. SOCIALES 0.5%');
$sheet4->setCellValue('B17','=(B10*0.5)/100');
$sheet4->setCellValue('C17','=(C10*0.5)/100');
$sheet4->setCellValue('D17','=B17-C17');

// fila 18
$sheet4->setCellValue('A18','FOVISSTE 5%');
$sheet4->setCellValue('B18','=(B10*5)/100');
$sheet4->setCellValue('C18','=(C10*5)/100');
$sheet4->setCellValue('D18','=B18-C18');

// totales
$sheet4->setCellValue('D20','=SUM(D10:D19)');
$sheet4->setCellValue('C20','=D20');

// totales generales
$sheet4->setCellValue('A22','TOTALES');
$sheet4->setCellValue('B22','=SUM(B10:B21)');
$sheet4->setCellValue('C22','=SUM(C10:C21)');

// previsión social
$sheet4->setCellValue('A24','APORTACIÓN A PREVISION SOCIAL');
$sheet4->setCellValue('B24','=D20');

// PPE + PPG
$sheet4->setCellValue('A26','PPE Y PPG');
$sheet4->setCellValue('B26','=COOPERACION1!E64+COOPERACION1!E65');

// resultado final
$sheet4->setCellValue('A28','PREV. SOCIAL CONTINGENTE');
$sheet4->setCellValue('B28','=B24-B26');

// aplicar formato moneda
$sheet4->getStyle('B10:D28')->applyFromArray($styleMoney);



//////////////inicia oficiales
// ================= CREAR EXCEL =================
$sheet5 = $spreadsheet->createSheet();
$sheet5->setTitle('OFICIALES1');

///////////////////////////////////////////////////////////
//////////////////// FORMATOS EXACTOS //////////////////////
///////////////////////////////////////////////////////////

// MONEDA (equivalente a $currency_format)
$styleMoney = [
    'numberFormat' => [
        'formatCode' => '"$"#,##0.00'
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_RIGHT
    ]
];

// ENCABEZADO GRIS
$styleHeader = [
    'font' => ['bold' => true],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'D9D9D9']
    ],
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ]
];

///////////////////////////////////////////////////////////
//////////////////// DISEÑO EXACTO /////////////////////////
///////////////////////////////////////////////////////////

// COLUMNAS EXACTAS
$sheet5->getColumnDimension('A')->setWidth(40.71);
$sheet5->getColumnDimension('B')->setWidth(14.14);
$sheet5->getColumnDimension('C')->setWidth(31.86);
$sheet5->getColumnDimension('D')->setWidth(10.71);
$sheet5->getColumnDimension('E')->setWidth(23.14);

// MERGES EXACTOS (MISMAS POSICIONES)
$sheet5->mergeCells('B1:E1');
$sheet5->mergeCells('B2:E2');
$sheet5->mergeCells('B3:E3');
$sheet5->mergeCells('B4:E4');
$sheet5->mergeCells('B5:E5');

///////////////////////////////////////////////////////////
//////////////////// LOGO (insertBitmap) ///////////////////
///////////////////////////////////////////////////////////

$drawing = new Drawing();
$drawing->setName('Logo');
$drawing->setPath(ROOT . '/public/frontcss/Images/Sefi.bmp'); // MISMA RUTA
$drawing->setCoordinates('A1');
$drawing->setHeight(80);
$drawing->setWorksheet($sheet5);

///////////////////////////////////////////////////////////
//////////////////// ENCABEZADO EXACTO /////////////////////
///////////////////////////////////////////////////////////

$sheet5->setCellValue('B1','GOBIERNO DEL ESTADO DE GUERRERO');
$sheet5->setCellValue('B2','COLEGIO DE BACHILLERES');
$sheet5->setCellValue('B3','ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS');
$sheet5->setCellValue('B4',$numeroquincenatexto.' '.$mes.' DEL '.$quincena2);
$sheet5->setCellValue('B5','PLANTELES COOPERACION');

// APLICAR ESTILO CENTRADO
$sheet5->getStyle('B1:B5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

///////////////////////////////////////////////////////////
//////////////////// TITULOS TABLA /////////////////////////
///////////////////////////////////////////////////////////

$sheet5->setCellValue('A8','CONCEPTO');
$sheet5->setCellValue('B8','CLAVE');
$sheet5->setCellValue('C8','PRESUPUESTADO');
$sheet5->setCellValue('E8','EJERCIDO');

// ESTILO GRIS EXACTO
$sheet5->getStyle('A8:E8')->applyFromArray($styleHeader);

///////////////////////////////////////////////////////////
//////////////////// ALTURA FILAS //////////////////////////
///////////////////////////////////////////////////////////
// ================= ENCABEZADOS =================

// fila 8 (índice 7 en PEAR)
$sheet5->setCellValue('A8','CONCEPTOS GRAVABLES');
$sheet5->setCellValue('B8','CLAVE');

// CLAVES GRAVABLES
$sheet5->setCellValue('B9','P01');
$sheet5->setCellValue('B10','P_01A');
$sheet5->setCellValue('B11','P_01B');
$sheet5->setCellValue('B12','P_01C');
$sheet5->setCellValue('B13','P_01D');
$sheet5->setCellValue('B14','P_01E');
$sheet5->setCellValue('B15','P18');
$sheet5->setCellValue('B16','P19');

// SUMA
$sheet5->setCellValue('A17','SUMA');

// ================= NO GRAVABLES =================

$sheet5->setCellValue('A19','CONCEPTOS NO GRAVABLES');
$sheet5->setCellValue('B19','CLAVE');

// lista completa
$labelscooperacion = [
'P02','P03','P04','P05','P06','P07','P08','P09','P10','P11',
'P12','P13','P14','P15','P16','P17','P20','P21','P22','P23',
'P24','P25','P26','P27','P28','P29','P30','P31','P32','P33',
'P34','P35','P36','P37','P38','P39','P40','P41','P42','P43',
'P44','P45','P46','P47','PPE','PPG'
];

$fila = 20;
foreach ($labelscooperacion as $labelscooperacion) {
    $sheet5->setCellValue('B'.$fila, $labelscooperacion);
    $fila++;
}

// SUMA Y TOTAL
$sheet5->setCellValue('A67','SUMA');
$sheet5->setCellValue('A68','TOTAL PERCEPCIONES');

// ================= DEDUCCIONES =================

$sheet5->setCellValue('A70','DEDUCCIONES');
$sheet5->setCellValue('B70','CLAVE');

// D01 ? D42
$fila = 71;
for ($i = 1; $i <= 42; $i++) {
    $clave = 'D' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $sheet5->setCellValue('B'.$fila, $clave);
    $fila++;
}

// DCB
$sheet5->setCellValue('B113','DCB');

// TOTALES
$sheet5->setCellValue('A114','TOTAL DEDUCCIONES');
$sheet5->setCellValue('A115','NETO A RECIBIR');



for ($i = 1; $i <= 120; $i++) {
    $sheet5->getRowDimension($i)->setRowHeight(18);
}

$sqlcoopera = "SELECT 
SUM(P_01) AS P01,
SUM(P_01A) AS P_01A,
SUM(P_01B) AS P_01B,
SUM(P_01C) AS P_01C,
SUM(P_01D) AS P_01D,
SUM(P_01E) AS P_01E,
SUM(P_18) AS P18,
SUM(P_19) AS P19,

SUM(P_02) AS P02,
SUM(P_03) AS P03,
SUM(P_04) AS P04,
SUM(P_05) AS P05,
SUM(P_06) AS P06,
SUM(P_07) AS P07,
SUM(P_08) AS P08,
SUM(P_09) AS P09,
SUM(P_10) AS P10,
SUM(P_11) AS P11,
SUM(P_12) AS P12,
SUM(P_13) AS P13,
SUM(P_14) AS P14,
SUM(P_15) AS P15,
SUM(P_16) AS P16,
SUM(P_17) AS P17,

SUM(P_20) AS P20,
SUM(P_21) AS P21,
SUM(P_22) AS P22,
SUM(P_23) AS P23,
SUM(P_24) AS P24,
SUM(P_25) AS P25,
SUM(P_26) AS P26,
SUM(P_27) AS P27,
SUM(P_28) AS P28,
SUM(P_29) AS P29,
SUM(P_30) AS P30,
SUM(P_31) AS P31,
SUM(P_32) AS P32,
SUM(P_33) AS P33,
SUM(P_34) AS P34,
SUM(P_35) AS P35,
SUM(P_36) AS P36,
SUM(P_37) AS P37,
SUM(P_38) AS P38,
SUM(P_39) AS P39,
SUM(P_40) AS P40,
SUM(P_41) AS P41,
SUM(P_42) AS P42,
SUM(P_43) AS P43,
SUM(P_44) AS P44,
SUM(P_45) AS P45,
SUM(P_46) AS P46,
SUM(P_47) AS P47,

SUM(P_PE) AS PPE,
SUM(P_PG) AS PPG,

SUM(D_01)   AS   D01,
SUM(D_02)   AS   D02,
SUM(D_03)   AS   D03,
SUM(D_04)   AS   D04,
SUM(D_05)   AS   D05,
SUM(D_06)   AS   D06,
SUM(D_07)   AS   D07,
SUM(D_08)   AS   D08,
SUM(D_09)   AS   D09,
SUM(D_10)   AS   D10,
SUM(D_11)   AS   D11,
SUM(D_12)   AS   D12,
SUM(D_13)   AS   D13,
SUM(D_14)   AS   D14,
SUM(D_15)   AS   D15,
SUM(D_16)   AS   D16,
SUM(D_17)   AS   D17,
SUM(D_18)   AS   D18,
SUM(D_19)   AS   D19,
SUM(D_20)   AS   D20,
SUM(D_21)   AS   D21,
SUM(D_22)   AS   D22,
SUM(D_23)   AS   D23,
SUM(D_24)   AS   D24,
SUM(D_25)   AS   D25,
SUM(D_26)   AS   D26,
SUM(D_27)   AS   D27,
SUM(D_28)   AS   D28,
SUM(D_29)   AS   D29,
SUM(D_30)   AS   D30,
SUM(D_31)   AS   D31,
SUM(D_32)   AS   D32,
SUM(D_33)   AS   D33,
SUM(D_34)   AS   D34,
SUM(D_35)   AS   D35,
SUM(D_36)   AS   D36,
SUM(D_37)   AS   D37,
SUM(D_38)   AS   D38,
SUM(D_39)   AS   D39,
SUM(D_40)   AS   D40,
SUM(D_41)   AS   D41,
SUM(D_42)   AS   D42,
SUM(D_CB)   AS   DCB

FROM hojai
WHERE NUMEROQUINCENA = '$quincena'
AND TPLANTEL = 'OFICIALES'";
$rescoopera = mysqli_query($conexion,$sqlcoopera);
$rowcoopera = mysqli_fetch_assoc($rescoopera);
//$worksheet->write(row,col,valor);
$sheet5->setCellValue('C9',$rowcoopera['P01']);
$sheet5->setCellValue('C10',$rowcoopera['P_01A']);
$sheet5->setCellValue('C11',$rowcoopera['P_01B']);
$sheet5->setCellValue('C12',$rowcoopera['P_01C']);
$sheet5->setCellValue('C13',$rowcoopera['P_01D']);
$sheet5->setCellValue('C14',$rowcoopera['P_01E']);
$sheet5->setCellValue('C15',$rowcoopera['P18']);
$sheet5->setCellValue('C16',$rowcoopera['P19']);




$sheet5->setCellValue('C20',$rowcoopera['P02']);
$sheet5->setCellValue('C21',$rowcoopera['P03']);
$sheet5->setCellValue('C22',$rowcoopera['P04']);
$sheet5->setCellValue('C23',$rowcoopera['P05']);
$sheet5->setCellValue('C24',$rowcoopera['P06']);
$sheet5->setCellValue('C25',$rowcoopera['P07']);
$sheet5->setCellValue('C26',$rowcoopera['P08']);
$sheet5->setCellValue('C27',$rowcoopera['P09']);
$sheet5->setCellValue('C28',$rowcoopera['P10']);
$sheet5->setCellValue('C29',$rowcoopera['P11']);
$sheet5->setCellValue('C30',$rowcoopera['P12']);
$sheet5->setCellValue('C31',$rowcoopera['P13']);

$sheet5->setCellValue('C32',$rowcoopera['P14']);
$sheet5->setCellValue('C33',$rowcoopera['P15']);
$sheet5->setCellValue('C34',$rowcoopera['P16']);
$sheet5->setCellValue('C35',$rowcoopera['P17']);

$sheet5->setCellValue('C36',$rowcoopera['P20']);
$sheet5->setCellValue('C37',$rowcoopera['P21']);
$sheet5->setCellValue('C38',$rowcoopera['P22']);
$sheet5->setCellValue('C39',$rowcoopera['P23']);
$sheet5->setCellValue('C40',$rowcoopera['P24']);
$sheet5->setCellValue('C41',$rowcoopera['P25']);
$sheet5->setCellValue('C42',$rowcoopera['P26']);
$sheet5->setCellValue('C43',$rowcoopera['P27']);

$sheet5->setCellValue('C44',$rowcoopera['P28']);
$sheet5->setCellValue('C45',$rowcoopera['P29']);
$sheet5->setCellValue('C46',$rowcoopera['P30']);
$sheet5->setCellValue('C47',$rowcoopera['P31']);
$sheet5->setCellValue('C48',$rowcoopera['P32']);
$sheet5->setCellValue('C49',$rowcoopera['P33']);
$sheet5->setCellValue('C50',$rowcoopera['P34']);
$sheet5->setCellValue('C51',$rowcoopera['P35']);

$sheet5->setCellValue('C52',$rowcoopera['P36']);
$sheet5->setCellValue('C53',$rowcoopera['P37']);
$sheet5->setCellValue('C54',$rowcoopera['P38']);
$sheet5->setCellValue('C55',$rowcoopera['P39']);
$sheet5->setCellValue('C56',$rowcoopera['P40']);
$sheet5->setCellValue('C57',$rowcoopera['P41']);
$sheet5->setCellValue('C58',$rowcoopera['P42']);
$sheet5->setCellValue('C59',$rowcoopera['P43']);

$sheet5->setCellValue('C60',$rowcoopera['P44']);
$sheet5->setCellValue('C61',$rowcoopera['P45']);
$sheet5->setCellValue('C62',$rowcoopera['P46']);
$sheet5->setCellValue('C63',$rowcoopera['P47']);
$sheet5->setCellValue('C65',$rowcoopera['PPE']);
$sheet5->setCellValue('C66',$rowcoopera['PPG']);
$sheet5->getStyle('C9:C115')->applyFromArray($styleMoney);
$sheet5->setCellValue('C71',$rowcoopera['D01']);
$sheet5->setCellValue('C72',$rowcoopera['D02']);
$sheet5->setCellValue('C73',$rowcoopera['D03']);
$sheet5->setCellValue('C74',$rowcoopera['D04']);
$sheet5->setCellValue('C75',$rowcoopera['D05']);
$sheet5->setCellValue('C76',$rowcoopera['D06']);
$sheet5->setCellValue('C77',$rowcoopera['D07']);
$sheet5->setCellValue('C78',$rowcoopera['D08']);

$sheet5->setCellValue('C79',$rowcoopera['D09']);
$sheet5->setCellValue('C80',$rowcoopera['D10']);
$sheet5->setCellValue('C81',$rowcoopera['D11']);
$sheet5->setCellValue('C82',$rowcoopera['D12']);
$sheet5->setCellValue('C83',$rowcoopera['D13']);
$sheet5->setCellValue('C84',$rowcoopera['D14']);
$sheet5->setCellValue('C85',$rowcoopera['D15']);
$sheet5->setCellValue('C86',$rowcoopera['D16']);

$sheet5->setCellValue('C87',$rowcoopera['D17']);
$sheet5->setCellValue('C88',$rowcoopera['D18']);
$sheet5->setCellValue('C89',$rowcoopera['D19']);
$sheet5->setCellValue('C90',$rowcoopera['D20']);
$sheet5->setCellValue('C91',$rowcoopera['D21']);
$sheet5->setCellValue('C92',$rowcoopera['D22']);
$sheet5->setCellValue('C93',$rowcoopera['D23']);
$sheet5->setCellValue('C94',$rowcoopera['D24']);

$sheet5->setCellValue('C95',$rowcoopera['D25']);
$sheet5->setCellValue('C96',$rowcoopera['D26']);
$sheet5->setCellValue('C97',$rowcoopera['D27']);
$sheet5->setCellValue('C98',$rowcoopera['D28']);
$sheet5->setCellValue('C99',$rowcoopera['D29']);
$sheet5->setCellValue('C100',$rowcoopera['D30']);
$sheet5->setCellValue('C101',$rowcoopera['D31']);
$sheet5->setCellValue('C102',$rowcoopera['D32']);

$sheet5->setCellValue('C103',$rowcoopera['D33']);
$sheet5->setCellValue('C104',$rowcoopera['D34']);
$sheet5->setCellValue('C105',$rowcoopera['D35']);
$sheet5->setCellValue('C106',$rowcoopera['D36']);
$sheet5->setCellValue('C107',$rowcoopera['D37']);
$sheet5->setCellValue('C108',$rowcoopera['D38']);
$sheet5->setCellValue('C109',$rowcoopera['D39']);
$sheet5->setCellValue('C110',$rowcoopera['D40']);

$sheet5->setCellValue('C111',$rowcoopera['D41']);
$sheet5->setCellValue('C112',$rowcoopera['D42']);
$sheet5->setCellValue('C113',$rowcoopera['DCB']);


$sqlcooperacion = "SELECT 
SUM(P_01) AS P01,
SUM(P_01A) AS P_01A,
SUM(P_01B) AS P_01B,
SUM(P_01C) AS P_01C,
SUM(P_01D) AS P_01D,
SUM(P_01E) AS P_01E,
SUM(P_18) AS P18,
SUM(P_19) AS P19,
SUM(P_02) AS P02,
SUM(P_03) AS P03,
SUM(P_04) AS P04,
SUM(P_05) AS P05,
SUM(P_06) AS P06,
SUM(P_07) AS P07,
SUM(P_08) AS P08,
SUM(P_09) AS P09,
SUM(P_10) AS P10,
SUM(P_11) AS P11,
SUM(P_12) AS P12,
SUM(P_13) AS P13,
SUM(P_14) AS P14,
SUM(P_15) AS P15,
SUM(P_16) AS P16,
SUM(P_17) AS P17,
SUM(P_20) AS P20,
SUM(P_21) AS P21,
SUM(P_22) AS P22,
SUM(P_23) AS P23,
SUM(P_24) AS P24,
SUM(P_25) AS P25,
SUM(P_26) AS P26,
SUM(P_27) AS P27,
SUM(P_28) AS P28,
SUM(P_29) AS P29,
SUM(P_30) AS P30,
SUM(P_31) AS P31,
SUM(P_32) AS P32,
SUM(P_33) AS P33,
SUM(P_34) AS P34,
SUM(P_35) AS P35,
SUM(P_36) AS P36,
SUM(P_37) AS P37,
SUM(P_38) AS P38,
SUM(P_39) AS P39,
SUM(P_40) AS P40,
SUM(P_41) AS P41,
SUM(P_42) AS P42,
SUM(P_43) AS P43,
SUM(P_44) AS P44,
SUM(P_45) AS P45,
SUM(P_46) AS P46,
SUM(P_47) AS P47,
SUM(P_PE) AS PPE,
SUM(P_PG) AS PPG,
SUM(D_01) AS D01,
SUM(D_02) AS D02,
SUM(D_03) AS D03,
SUM(D_04) AS D04,
SUM(D_05) AS D05,
SUM(D_06) AS D06,
SUM(D_07) AS D07,
SUM(D_08) AS D08,
SUM(D_09) AS D09,
SUM(D_10) AS D10,
SUM(D_11) AS D11,
SUM(D_12) AS D12,
SUM(D_13) AS D13,
SUM(D_14) AS D14,
SUM(D_15) AS D15,
SUM(D_16) AS D16,
SUM(D_17) AS D17,
SUM(D_18) AS D18,
SUM(D_19) AS D19,
SUM(D_20) AS D20,
SUM(D_21) AS D21,
SUM(D_22) AS D22,
SUM(D_23) AS D23,
SUM(D_24) AS D24,
SUM(D_25) AS D25,
SUM(D_26) AS D26,
SUM(D_27) AS D27,
SUM(D_28) AS D28,
SUM(D_29) AS D29,
SUM(D_30) AS D30,
SUM(D_31) AS D31,
SUM(D_32) AS D32,
SUM(D_33) AS D33,
SUM(D_34) AS D34,
SUM(D_35) AS D35,
SUM(D_36) AS D36,
SUM(D_37) AS D37,
SUM(D_38) AS D38,
SUM(D_39) AS D39,
SUM(D_40) AS D40,
SUM(D_41) AS D41,
SUM(D_42) AS D42,
SUM(D_CB) AS DCB
FROM hojaicp
WHERE NUMEROQUINCENA = '$quincena'
AND TPLANTEL = 'OFICIALES'";

$rescooperacion = mysqli_query($conexion,$sqlcooperacion);
$rowcooperacion = mysqli_fetch_assoc($rescooperacion);


// GRAVABLES
$sheet5->setCellValue('E9',$rowcooperacion['P01']);
$sheet5->setCellValue('E10',$rowcooperacion['P_01A']);
$sheet5->setCellValue('E11',$rowcooperacion['P_01B']);
$sheet5->setCellValue('E12',$rowcooperacion['P_01C']);
$sheet5->setCellValue('E13',$rowcooperacion['P_01D']);
$sheet5->setCellValue('E14',$rowcooperacion['P_01E']);
$sheet5->setCellValue('E15',$rowcooperacion['P18']);
$sheet5->setCellValue('E16',$rowcooperacion['P19']);

// NO GRAVABLES
$sheet5->setCellValue('E20',$rowcooperacion['P02']);
$sheet5->setCellValue('E21',$rowcooperacion['P03']);
$sheet5->setCellValue('E22',$rowcooperacion['P04']);
$sheet5->setCellValue('E23',$rowcooperacion['P05']);
$sheet5->setCellValue('E24',$rowcooperacion['P06']);
$sheet5->setCellValue('E25',$rowcooperacion['P07']);
$sheet5->setCellValue('E26',$rowcooperacion['P08']);
$sheet5->setCellValue('E27',$rowcooperacion['P09']);
$sheet5->setCellValue('E28',$rowcooperacion['P10']);
$sheet5->setCellValue('E29',$rowcooperacion['P11']);
$sheet5->setCellValue('E30',$rowcooperacion['P12']);
$sheet5->setCellValue('E31',$rowcooperacion['P13']);
$sheet5->setCellValue('E32',$rowcooperacion['P14']);
$sheet5->setCellValue('E33',$rowcooperacion['P15']);
$sheet5->setCellValue('E34',$rowcooperacion['P16']);
$sheet5->setCellValue('E35',$rowcooperacion['P17']);

$sheet5->setCellValue('E36',$rowcooperacion['P20']);
$sheet5->setCellValue('E37',$rowcooperacion['P21']);
$sheet5->setCellValue('E38',$rowcooperacion['P22']);
$sheet5->setCellValue('E39',$rowcooperacion['P23']);
$sheet5->setCellValue('E40',$rowcooperacion['P24']);
$sheet5->setCellValue('E41',$rowcooperacion['P25']);
$sheet5->setCellValue('E42',$rowcooperacion['P26']);
$sheet5->setCellValue('E43',$rowcooperacion['P27']);

$sheet5->setCellValue('E44',$rowcooperacion['P28']);
$sheet5->setCellValue('E45',$rowcooperacion['P29']);
$sheet5->setCellValue('E46',$rowcooperacion['P30']);
$sheet5->setCellValue('E47',$rowcooperacion['P31']);
$sheet5->setCellValue('E48',$rowcooperacion['P32']);
$sheet5->setCellValue('E49',$rowcooperacion['P33']);
$sheet5->setCellValue('E50',$rowcooperacion['P34']);
$sheet5->setCellValue('E51',$rowcooperacion['P35']);

$sheet5->setCellValue('E52',$rowcooperacion['P36']);
$sheet5->setCellValue('E53',$rowcooperacion['P37']);
$sheet5->setCellValue('E54',$rowcooperacion['P38']);
$sheet5->setCellValue('E55',$rowcooperacion['P39']);
$sheet5->setCellValue('E56',$rowcooperacion['P40']);
$sheet5->setCellValue('E57',$rowcooperacion['P41']);
$sheet5->setCellValue('E58',$rowcooperacion['P42']);
$sheet5->setCellValue('E59',$rowcooperacion['P43']);

$sheet5->setCellValue('E60',$rowcooperacion['P44']);
$sheet5->setCellValue('E61',$rowcooperacion['P45']);
$sheet5->setCellValue('E62',$rowcooperacion['P46']);
$sheet5->setCellValue('E63',$rowcooperacion['P47']);
$sheet5->setCellValue('E64',$rowcooperacion['PPE']);
$sheet5->setCellValue('E65',$rowcooperacion['PPG']);
$sheet5->getStyle('E9:E115')->applyFromArray($styleMoney);



$sheet5->setCellValue('E71',$rowcooperacion['D01']);
$sheet5->setCellValue('E72',$rowcooperacion['D02']);
$sheet5->setCellValue('E73',$rowcooperacion['D03']);
$sheet5->setCellValue('E74',$rowcooperacion['D04']);
$sheet5->setCellValue('E75',$rowcooperacion['D05']);
$sheet5->setCellValue('E76',$rowcooperacion['D06']);
$sheet5->setCellValue('E77',$rowcooperacion['D07']);
$sheet5->setCellValue('E78',$rowcooperacion['D08']);

$sheet5->setCellValue('E79',$rowcooperacion['D09']);
$sheet5->setCellValue('E80',$rowcooperacion['D10']);
$sheet5->setCellValue('E81',$rowcooperacion['D11']);
$sheet5->setCellValue('E82',$rowcooperacion['D12']);
$sheet5->setCellValue('E83',$rowcooperacion['D13']);
$sheet5->setCellValue('E84',$rowcooperacion['D14']);
$sheet5->setCellValue('E85',$rowcooperacion['D15']);
$sheet5->setCellValue('E86',$rowcooperacion['D16']);

$sheet5->setCellValue('E87',$rowcooperacion['D17']);
$sheet5->setCellValue('E88',$rowcooperacion['D18']);
$sheet5->setCellValue('E89',$rowcooperacion['D19']);
$sheet5->setCellValue('E90',$rowcooperacion['D20']);
$sheet5->setCellValue('E91',$rowcooperacion['D21']);
$sheet5->setCellValue('E92',$rowcooperacion['D22']);
$sheet5->setCellValue('E93',$rowcooperacion['D23']);
$sheet5->setCellValue('E94',$rowcooperacion['D24']);

$sheet5->setCellValue('E95',$rowcooperacion['D25']);
$sheet5->setCellValue('E96',$rowcooperacion['D26']);
$sheet5->setCellValue('E97',$rowcooperacion['D27']);
$sheet5->setCellValue('E98',$rowcooperacion['D28']);
$sheet5->setCellValue('E99',$rowcooperacion['D29']);
$sheet5->setCellValue('E100',$rowcooperacion['D30']);
$sheet5->setCellValue('E101',$rowcooperacion['D31']);
$sheet5->setCellValue('E102',$rowcooperacion['D32']);

$sheet5->setCellValue('E103',$rowcooperacion['D33']);
$sheet5->setCellValue('E104',$rowcooperacion['D34']);
$sheet5->setCellValue('E105',$rowcooperacion['D35']);
$sheet5->setCellValue('E106',$rowcooperacion['D36']);
$sheet5->setCellValue('E107',$rowcooperacion['D37']);
$sheet5->setCellValue('E108',$rowcooperacion['D38']);
$sheet5->setCellValue('E109',$rowcooperacion['D39']);
$sheet5->setCellValue('E110',$rowcooperacion['D40']);

$sheet5->setCellValue('E111',$rowcooperacion['D41']);
$sheet5->setCellValue('E112',$rowcooperacion['D42']);
$sheet5->setCellValue('E113',$rowcooperacion['DCB']);


// DEDUCCION ESPECIAL

$sheet5->getStyle('C71:C113')->applyFromArray($styleMoney);
$sheet5->setCellValue('C17','=SUM(C9:C16)');
$sheet5->setCellValue('C67','=SUM(C18:C65)');
$sheet5->setCellValue('C68','=C17+C67');
$sheet5->setCellValue('C114','=SUM(C71:C113)');
$sheet5->setCellValue('C115','=C68-C114');


//$sheet5->setCellValue('E113',$row['DCB']);
$sheet5->getStyle('E71:E113')->applyFromArray($styleMoney);
$sheet5->setCellValue('E17','=SUM(E9:E16)');
$sheet5->setCellValue('E67','=SUM(E18:E65)');
$sheet5->setCellValue('E68','=E17+E67');
$sheet5->setCellValue('E114','=SUM(E71:E113)');
$sheet5->setCellValue('E115','=E68-E114');



// ================= CREAR HOJA OFICIALES DOS =================
$sheet6 = $spreadsheet->createSheet();
$sheet6->setTitle('OFICIALES2');

// ORIENTACIÓN Y MÁRGENES
$sheet6->getPageSetup()->setOrientation(
    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
);
$sheet6->getPageMargins()->setLeft(0.25);

// ================= ESTILOS =================

$styleTitulo = [
    'font' => [
        'bold' => true,
        'size' => 12,
        'name' => 'Calibri'
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'D9D9D9']
    ]
];

$styleTexto = [
    'font' => [
        'bold' => true,
        'size' => 13,
        'name' => 'Calibri'
    ]
];

$styleMoney = [
    'numberFormat' => [
        'formatCode' => '"$"#,##0.00'
    ]
];

// ================= MERGES =================

$sheet6->mergeCells('B1:D1');
$sheet6->mergeCells('B2:D2');
$sheet6->mergeCells('B3:D3');
$sheet6->mergeCells('B4:D4');
$sheet6->mergeCells('B5:D5');

// ================= COLUMNAS =================

$sheet6->getColumnDimension('A')->setWidth(59);
$sheet6->getColumnDimension('B')->setWidth(20);
$sheet6->getColumnDimension('C')->setWidth(24);
$sheet6->getColumnDimension('D')->setWidth(24);
$sheet6->getColumnDimension('E')->setWidth(23.14);

// ================= LOGO =================

$drawing = new Drawing();
$drawing->setPath(ROOT . '/public/frontcss/Images/Sefi.bmp');
$drawing->setCoordinates('A1');
$drawing->setHeight(80);
$drawing->setWorksheet($sheet6);

// ================= ENCABEZADO =================

$sheet6->setCellValue('B1','GOBIERNO DEL ESTADO DE GUERRERO');
$sheet6->setCellValue('B2','COLEGIO DE BACHILLERES');
$sheet6->setCellValue('B3','ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS');
$sheet6->setCellValue('B4',$numeroquincenatexto.' '.$mes.' DEL '.$quincena2);
$sheet6->setCellValue('B5','PLANTELES OFICIALES');

$sheet6->setCellValue('B7','PRESUPUESTADO');
$sheet6->setCellValue('C7','EJERCIDO');
$sheet6->setCellValue('D7','SUPERAVIT/DEFICIT');

// aplicar estilo
$sheet6->getStyle('B1:D7')->applyFromArray($styleTitulo);

// ================= CONTENIDO =================

// fila 10
$sheet6->setCellValue('A10','CONCEPTOS GRAVADOS ISSSTE');
$sheet6->setCellValue('B10','=OFICIALES1!C17');
$sheet6->setCellValue('C10','=OFICIALES1!E17');
$sheet6->setCellValue('D10','=B10-C10');

// fila 12
$sheet6->setCellValue('A12','D-03 SEG. DE SALUD Y ACTIVOS ISSSTE 7.375%');
$sheet6->setCellValue('B12','=(B10*7.375)/100');
$sheet6->setCellValue('C12','=(C10*7.375)/100');
$sheet6->setCellValue('D12','=B12-C12');

// fila 13
$sheet6->setCellValue('A13','D-21 SEG. DE SALUD PENSIONADOS ISSSTE 0.72%');
$sheet6->setCellValue('B13','=(B10*0.72)/100');
$sheet6->setCellValue('C13','=(C10*0.72)/100');
$sheet6->setCellValue('D13','=B13-C13');

// fila 14
$sheet6->setCellValue('A14','RIESGO DE TRABAJO 0.75%');
$sheet6->setCellValue('B14','=(B10*0.75)/100');
$sheet6->setCellValue('C14','=(C10*0.75)/100');
$sheet6->setCellValue('D14','=B14-C14');

// fila 15
$sheet6->setCellValue('A15','D-04 RETIRO CESANTIA 5.175%');
$sheet6->setCellValue('B15','=(B10*5.175)/100');
$sheet6->setCellValue('C15','=(C10*5.175)/100');
$sheet6->setCellValue('D15','=B15-C15');

// fila 16
$sheet6->setCellValue('A16','D-22 INVALIDEZ Y VIDA 0.625%');
$sheet6->setCellValue('B16','=(B10*0.625)/100');
$sheet6->setCellValue('C16','=(C10*0.625)/100');
$sheet6->setCellValue('D16','=B16-C16');

// fila 17
$sheet6->setCellValue('A17','SERV. SOCIALES 0.5%');
$sheet6->setCellValue('B17','=(B10*0.5)/100');
$sheet6->setCellValue('C17','=(C10*0.5)/100');
$sheet6->setCellValue('D17','=B17-C17');

// fila 18
$sheet6->setCellValue('A18','FOVISSTE 5%');
$sheet6->setCellValue('B18','=(B10*5)/100');
$sheet6->setCellValue('C18','=(C10*5)/100');
$sheet6->setCellValue('D18','=B18-C18');

// totales
$sheet6->setCellValue('D20','=SUM(D10:D19)');
$sheet6->setCellValue('C20','=D20');

// totales generales
$sheet6->setCellValue('A22','TOTALES');
$sheet6->setCellValue('B22','=SUM(B10:B21)');
$sheet6->setCellValue('C22','=SUM(C10:C21)');

// previsión social
$sheet6->setCellValue('A24','APORTACIÓN A PREVISION SOCIAL');
$sheet6->setCellValue('B24','=D20');

// PPE + PPG
$sheet6->setCellValue('A26','PPE Y PPG');
$sheet6->setCellValue('B26','=OFICIALES1!E64+OFICIALES1!E65');

// resultado final
$sheet6->setCellValue('A28','PREV. SOCIAL CONTINGENTE');
$sheet6->setCellValue('B28','=B24-B26');

// aplicar formato moneda
$sheet6->getStyle('B10:D28')->applyFromArray($styleMoney);



//////////////inicia totales
// ================= CREAR EXCEL =================
$sheet7 = $spreadsheet->createSheet();
$sheet7->setTitle('TOTALES1');

///////////////////////////////////////////////////////////
//////////////////// FORMATOS EXACTOS //////////////////////
///////////////////////////////////////////////////////////

// MONEDA (equivalente a $currency_format)
$styleMoney = [
    'numberFormat' => [
        'formatCode' => '"$"#,##0.00'
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_RIGHT
    ]
];

// ENCABEZADO GRIS
$styleHeader = [
    'font' => ['bold' => true],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'D9D9D9']
    ],
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ]
];

///////////////////////////////////////////////////////////
//////////////////// DISEÑO EXACTO /////////////////////////
///////////////////////////////////////////////////////////

// COLUMNAS EXACTAS
$sheet7->getColumnDimension('A')->setWidth(40.71);
$sheet7->getColumnDimension('B')->setWidth(14.14);
$sheet7->getColumnDimension('C')->setWidth(31.86);
$sheet7->getColumnDimension('D')->setWidth(10.71);
$sheet7->getColumnDimension('E')->setWidth(23.14);

// MERGES EXACTOS (MISMAS POSICIONES)
$sheet7->mergeCells('B1:E1');
$sheet7->mergeCells('B2:E2');
$sheet7->mergeCells('B3:E3');
$sheet7->mergeCells('B4:E4');
$sheet7->mergeCells('B5:E5');

///////////////////////////////////////////////////////////
//////////////////// LOGO (insertBitmap) ///////////////////
///////////////////////////////////////////////////////////

$drawing = new Drawing();
$drawing->setName('Logo');
$drawing->setPath(ROOT . '/public/frontcss/Images/Sefi.bmp'); // MISMA RUTA
$drawing->setCoordinates('A1');
$drawing->setHeight(80);
$drawing->setWorksheet($sheet7);

///////////////////////////////////////////////////////////
//////////////////// ENCABEZADO EXACTO /////////////////////
///////////////////////////////////////////////////////////

$sheet7->setCellValue('B1','GOBIERNO DEL ESTADO DE GUERRERO');
$sheet7->setCellValue('B2','COLEGIO DE BACHILLERES');
$sheet7->setCellValue('B3','ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS');
$sheet7->setCellValue('B4',$numeroquincenatexto.' '.$mes.' DEL '.$quincena2);
$sheet7->setCellValue('B5','PLANTELES TOTALES');

// APLICAR ESTILO CENTRADO
$sheet7->getStyle('B1:B5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

///////////////////////////////////////////////////////////
//////////////////// TITULOS TABLA /////////////////////////
///////////////////////////////////////////////////////////

$sheet7->setCellValue('A8','CONCEPTO');
$sheet7->setCellValue('B8','CLAVE');
$sheet7->setCellValue('C8','PRESUPUESTADO');
$sheet7->setCellValue('E8','EJERCIDO');

// ESTILO GRIS EXACTO
$sheet7->getStyle('A8:E8')->applyFromArray($styleHeader);

///////////////////////////////////////////////////////////
//////////////////// ALTURA FILAS //////////////////////////
///////////////////////////////////////////////////////////
// ================= ENCABEZADOS =================

// fila 8 (índice 7 en PEAR)
$sheet7->setCellValue('A8','CONCEPTOS GRAVABLES');
$sheet7->setCellValue('B8','CLAVE');

// CLAVES GRAVABLES
$sheet7->setCellValue('B9','P01');
$sheet7->setCellValue('B10','P_01A');
$sheet7->setCellValue('B11','P_01B');
$sheet7->setCellValue('B12','P_01C');
$sheet7->setCellValue('B13','P_01D');
$sheet7->setCellValue('B14','P_01E');
$sheet7->setCellValue('B15','P18');
$sheet7->setCellValue('B16','P19');

// SUMA
$sheet7->setCellValue('A17','SUMA');

// ================= NO GRAVABLES =================

$sheet7->setCellValue('A19','CONCEPTOS NO GRAVABLES');
$sheet7->setCellValue('B19','CLAVE');

// lista completa
$labelscooperacion = [
'P02','P03','P04','P05','P06','P07','P08','P09','P10','P11',
'P12','P13','P14','P15','P16','P17','P20','P21','P22','P23',
'P24','P25','P26','P27','P28','P29','P30','P31','P32','P33',
'P34','P35','P36','P37','P38','P39','P40','P41','P42','P43',
'P44','P45','P46','P47','PPE','PPG'
];

$fila = 20;
foreach ($labelscooperacion as $labelscooperacion) {
    $sheet7->setCellValue('B'.$fila, $labelscooperacion);
    $fila++;
}

// SUMA Y TOTAL
$sheet7->setCellValue('A67','SUMA');
$sheet7->setCellValue('A68','TOTAL PERCEPCIONES');

// ================= DEDUCCIONES =================

$sheet7->setCellValue('A70','DEDUCCIONES');
$sheet7->setCellValue('B70','CLAVE');

// D01 ? D42
$fila = 71;
for ($i = 1; $i <= 42; $i++) {
    $clave = 'D' . str_pad($i, 2, '0', STR_PAD_LEFT);
    $sheet7->setCellValue('B'.$fila, $clave);
    $fila++;
}

// DCB
$sheet7->setCellValue('B113','DCB');

// TOTALES
$sheet7->setCellValue('A114','TOTAL DEDUCCIONES');
$sheet7->setCellValue('A115','NETO A RECIBIR');



for ($i = 1; $i <= 120; $i++) {
    $sheet7->getRowDimension($i)->setRowHeight(18);
}

$sqlcoopera = "SELECT 
SUM(P_01) AS P01,
SUM(P_01A) AS P_01A,
SUM(P_01B) AS P_01B,
SUM(P_01C) AS P_01C,
SUM(P_01D) AS P_01D,
SUM(P_01E) AS P_01E,
SUM(P_18) AS P18,
SUM(P_19) AS P19,

SUM(P_02) AS P02,
SUM(P_03) AS P03,
SUM(P_04) AS P04,
SUM(P_05) AS P05,
SUM(P_06) AS P06,
SUM(P_07) AS P07,
SUM(P_08) AS P08,
SUM(P_09) AS P09,
SUM(P_10) AS P10,
SUM(P_11) AS P11,
SUM(P_12) AS P12,
SUM(P_13) AS P13,
SUM(P_14) AS P14,
SUM(P_15) AS P15,
SUM(P_16) AS P16,
SUM(P_17) AS P17,

SUM(P_20) AS P20,
SUM(P_21) AS P21,
SUM(P_22) AS P22,
SUM(P_23) AS P23,
SUM(P_24) AS P24,
SUM(P_25) AS P25,
SUM(P_26) AS P26,
SUM(P_27) AS P27,
SUM(P_28) AS P28,
SUM(P_29) AS P29,
SUM(P_30) AS P30,
SUM(P_31) AS P31,
SUM(P_32) AS P32,
SUM(P_33) AS P33,
SUM(P_34) AS P34,
SUM(P_35) AS P35,
SUM(P_36) AS P36,
SUM(P_37) AS P37,
SUM(P_38) AS P38,
SUM(P_39) AS P39,
SUM(P_40) AS P40,
SUM(P_41) AS P41,
SUM(P_42) AS P42,
SUM(P_43) AS P43,
SUM(P_44) AS P44,
SUM(P_45) AS P45,
SUM(P_46) AS P46,
SUM(P_47) AS P47,

SUM(P_PE) AS PPE,
SUM(P_PG) AS PPG,

SUM(D_01)   AS   D01,
SUM(D_02)   AS   D02,
SUM(D_03)   AS   D03,
SUM(D_04)   AS   D04,
SUM(D_05)   AS   D05,
SUM(D_06)   AS   D06,
SUM(D_07)   AS   D07,
SUM(D_08)   AS   D08,
SUM(D_09)   AS   D09,
SUM(D_10)   AS   D10,
SUM(D_11)   AS   D11,
SUM(D_12)   AS   D12,
SUM(D_13)   AS   D13,
SUM(D_14)   AS   D14,
SUM(D_15)   AS   D15,
SUM(D_16)   AS   D16,
SUM(D_17)   AS   D17,
SUM(D_18)   AS   D18,
SUM(D_19)   AS   D19,
SUM(D_20)   AS   D20,
SUM(D_21)   AS   D21,
SUM(D_22)   AS   D22,
SUM(D_23)   AS   D23,
SUM(D_24)   AS   D24,
SUM(D_25)   AS   D25,
SUM(D_26)   AS   D26,
SUM(D_27)   AS   D27,
SUM(D_28)   AS   D28,
SUM(D_29)   AS   D29,
SUM(D_30)   AS   D30,
SUM(D_31)   AS   D31,
SUM(D_32)   AS   D32,
SUM(D_33)   AS   D33,
SUM(D_34)   AS   D34,
SUM(D_35)   AS   D35,
SUM(D_36)   AS   D36,
SUM(D_37)   AS   D37,
SUM(D_38)   AS   D38,
SUM(D_39)   AS   D39,
SUM(D_40)   AS   D40,
SUM(D_41)   AS   D41,
SUM(D_42)   AS   D42,
SUM(D_CB)   AS   DCB

FROM hojai
WHERE NUMEROQUINCENA = '$quincena'";
$rescoopera = mysqli_query($conexion,$sqlcoopera);
$rowcoopera = mysqli_fetch_assoc($rescoopera);
//$worksheet->write(row,col,valor);
$sheet7->setCellValue('C9',$rowcoopera['P01']);
$sheet7->setCellValue('C10',$rowcoopera['P_01A']);
$sheet7->setCellValue('C11',$rowcoopera['P_01B']);
$sheet7->setCellValue('C12',$rowcoopera['P_01C']);
$sheet7->setCellValue('C13',$rowcoopera['P_01D']);
$sheet7->setCellValue('C14',$rowcoopera['P_01E']);
$sheet7->setCellValue('C15',$rowcoopera['P18']);
$sheet7->setCellValue('C16',$rowcoopera['P19']);




$sheet7->setCellValue('C20',$rowcoopera['P02']);
$sheet7->setCellValue('C21',$rowcoopera['P03']);
$sheet7->setCellValue('C22',$rowcoopera['P04']);
$sheet7->setCellValue('C23',$rowcoopera['P05']);
$sheet7->setCellValue('C24',$rowcoopera['P06']);
$sheet7->setCellValue('C25',$rowcoopera['P07']);
$sheet7->setCellValue('C26',$rowcoopera['P08']);
$sheet7->setCellValue('C27',$rowcoopera['P09']);
$sheet7->setCellValue('C28',$rowcoopera['P10']);
$sheet7->setCellValue('C29',$rowcoopera['P11']);
$sheet7->setCellValue('C30',$rowcoopera['P12']);
$sheet7->setCellValue('C31',$rowcoopera['P13']);

$sheet7->setCellValue('C32',$rowcoopera['P14']);
$sheet7->setCellValue('C33',$rowcoopera['P15']);
$sheet7->setCellValue('C34',$rowcoopera['P16']);
$sheet7->setCellValue('C35',$rowcoopera['P17']);

$sheet7->setCellValue('C36',$rowcoopera['P20']);
$sheet7->setCellValue('C37',$rowcoopera['P21']);
$sheet7->setCellValue('C38',$rowcoopera['P22']);
$sheet7->setCellValue('C39',$rowcoopera['P23']);
$sheet7->setCellValue('C40',$rowcoopera['P24']);
$sheet7->setCellValue('C41',$rowcoopera['P25']);
$sheet7->setCellValue('C42',$rowcoopera['P26']);
$sheet7->setCellValue('C43',$rowcoopera['P27']);

$sheet7->setCellValue('C44',$rowcoopera['P28']);
$sheet7->setCellValue('C45',$rowcoopera['P29']);
$sheet7->setCellValue('C46',$rowcoopera['P30']);
$sheet7->setCellValue('C47',$rowcoopera['P31']);
$sheet7->setCellValue('C48',$rowcoopera['P32']);
$sheet7->setCellValue('C49',$rowcoopera['P33']);
$sheet7->setCellValue('C50',$rowcoopera['P34']);
$sheet7->setCellValue('C51',$rowcoopera['P35']);

$sheet7->setCellValue('C52',$rowcoopera['P36']);
$sheet7->setCellValue('C53',$rowcoopera['P37']);
$sheet7->setCellValue('C54',$rowcoopera['P38']);
$sheet7->setCellValue('C55',$rowcoopera['P39']);
$sheet7->setCellValue('C56',$rowcoopera['P40']);
$sheet7->setCellValue('C57',$rowcoopera['P41']);
$sheet7->setCellValue('C58',$rowcoopera['P42']);
$sheet7->setCellValue('C59',$rowcoopera['P43']);

$sheet7->setCellValue('C60',$rowcoopera['P44']);
$sheet7->setCellValue('C61',$rowcoopera['P45']);
$sheet7->setCellValue('C62',$rowcoopera['P46']);
$sheet7->setCellValue('C63',$rowcoopera['P47']);
$sheet7->setCellValue('C65',$rowcoopera['PPE']);
$sheet7->setCellValue('C66',$rowcoopera['PPG']);
$sheet7->getStyle('C9:C115')->applyFromArray($styleMoney);
$sheet7->setCellValue('C71',$rowcoopera['D01']);
$sheet7->setCellValue('C72',$rowcoopera['D02']);
$sheet7->setCellValue('C73',$rowcoopera['D03']);
$sheet7->setCellValue('C74',$rowcoopera['D04']);
$sheet7->setCellValue('C75',$rowcoopera['D05']);
$sheet7->setCellValue('C76',$rowcoopera['D06']);
$sheet7->setCellValue('C77',$rowcoopera['D07']);
$sheet7->setCellValue('C78',$rowcoopera['D08']);

$sheet7->setCellValue('C79',$rowcoopera['D09']);
$sheet7->setCellValue('C80',$rowcoopera['D10']);
$sheet7->setCellValue('C81',$rowcoopera['D11']);
$sheet7->setCellValue('C82',$rowcoopera['D12']);
$sheet7->setCellValue('C83',$rowcoopera['D13']);
$sheet7->setCellValue('C84',$rowcoopera['D14']);
$sheet7->setCellValue('C85',$rowcoopera['D15']);
$sheet7->setCellValue('C86',$rowcoopera['D16']);

$sheet7->setCellValue('C87',$rowcoopera['D17']);
$sheet7->setCellValue('C88',$rowcoopera['D18']);
$sheet7->setCellValue('C89',$rowcoopera['D19']);
$sheet7->setCellValue('C90',$rowcoopera['D20']);
$sheet7->setCellValue('C91',$rowcoopera['D21']);
$sheet7->setCellValue('C92',$rowcoopera['D22']);
$sheet7->setCellValue('C93',$rowcoopera['D23']);
$sheet7->setCellValue('C94',$rowcoopera['D24']);

$sheet7->setCellValue('C95',$rowcoopera['D25']);
$sheet7->setCellValue('C96',$rowcoopera['D26']);
$sheet7->setCellValue('C97',$rowcoopera['D27']);
$sheet7->setCellValue('C98',$rowcoopera['D28']);
$sheet7->setCellValue('C99',$rowcoopera['D29']);
$sheet7->setCellValue('C100',$rowcoopera['D30']);
$sheet7->setCellValue('C101',$rowcoopera['D31']);
$sheet7->setCellValue('C102',$rowcoopera['D32']);

$sheet7->setCellValue('C103',$rowcoopera['D33']);
$sheet7->setCellValue('C104',$rowcoopera['D34']);
$sheet7->setCellValue('C105',$rowcoopera['D35']);
$sheet7->setCellValue('C106',$rowcoopera['D36']);
$sheet7->setCellValue('C107',$rowcoopera['D37']);
$sheet7->setCellValue('C108',$rowcoopera['D38']);
$sheet7->setCellValue('C109',$rowcoopera['D39']);
$sheet7->setCellValue('C110',$rowcoopera['D40']);

$sheet7->setCellValue('C111',$rowcoopera['D41']);
$sheet7->setCellValue('C112',$rowcoopera['D42']);
$sheet7->setCellValue('C113',$rowcoopera['DCB']);


$sqlcooperacion = "SELECT 
SUM(P_01) AS P01,
SUM(P_01A) AS P_01A,
SUM(P_01B) AS P_01B,
SUM(P_01C) AS P_01C,
SUM(P_01D) AS P_01D,
SUM(P_01E) AS P_01E,
SUM(P_18) AS P18,
SUM(P_19) AS P19,
SUM(P_02) AS P02,
SUM(P_03) AS P03,
SUM(P_04) AS P04,
SUM(P_05) AS P05,
SUM(P_06) AS P06,
SUM(P_07) AS P07,
SUM(P_08) AS P08,
SUM(P_09) AS P09,
SUM(P_10) AS P10,
SUM(P_11) AS P11,
SUM(P_12) AS P12,
SUM(P_13) AS P13,
SUM(P_14) AS P14,
SUM(P_15) AS P15,
SUM(P_16) AS P16,
SUM(P_17) AS P17,
SUM(P_20) AS P20,
SUM(P_21) AS P21,
SUM(P_22) AS P22,
SUM(P_23) AS P23,
SUM(P_24) AS P24,
SUM(P_25) AS P25,
SUM(P_26) AS P26,
SUM(P_27) AS P27,
SUM(P_28) AS P28,
SUM(P_29) AS P29,
SUM(P_30) AS P30,
SUM(P_31) AS P31,
SUM(P_32) AS P32,
SUM(P_33) AS P33,
SUM(P_34) AS P34,
SUM(P_35) AS P35,
SUM(P_36) AS P36,
SUM(P_37) AS P37,
SUM(P_38) AS P38,
SUM(P_39) AS P39,
SUM(P_40) AS P40,
SUM(P_41) AS P41,
SUM(P_42) AS P42,
SUM(P_43) AS P43,
SUM(P_44) AS P44,
SUM(P_45) AS P45,
SUM(P_46) AS P46,
SUM(P_47) AS P47,
SUM(P_PE) AS PPE,
SUM(P_PG) AS PPG,
SUM(D_01) AS D01,
SUM(D_02) AS D02,
SUM(D_03) AS D03,
SUM(D_04) AS D04,
SUM(D_05) AS D05,
SUM(D_06) AS D06,
SUM(D_07) AS D07,
SUM(D_08) AS D08,
SUM(D_09) AS D09,
SUM(D_10) AS D10,
SUM(D_11) AS D11,
SUM(D_12) AS D12,
SUM(D_13) AS D13,
SUM(D_14) AS D14,
SUM(D_15) AS D15,
SUM(D_16) AS D16,
SUM(D_17) AS D17,
SUM(D_18) AS D18,
SUM(D_19) AS D19,
SUM(D_20) AS D20,
SUM(D_21) AS D21,
SUM(D_22) AS D22,
SUM(D_23) AS D23,
SUM(D_24) AS D24,
SUM(D_25) AS D25,
SUM(D_26) AS D26,
SUM(D_27) AS D27,
SUM(D_28) AS D28,
SUM(D_29) AS D29,
SUM(D_30) AS D30,
SUM(D_31) AS D31,
SUM(D_32) AS D32,
SUM(D_33) AS D33,
SUM(D_34) AS D34,
SUM(D_35) AS D35,
SUM(D_36) AS D36,
SUM(D_37) AS D37,
SUM(D_38) AS D38,
SUM(D_39) AS D39,
SUM(D_40) AS D40,
SUM(D_41) AS D41,
SUM(D_42) AS D42,
SUM(D_CB) AS DCB
FROM hojaicp
WHERE NUMEROQUINCENA = '$quincena'";

$rescooperacion = mysqli_query($conexion,$sqlcooperacion);
$rowcooperacion = mysqli_fetch_assoc($rescooperacion);


// GRAVABLES
$sheet7->setCellValue('E9',$rowcooperacion['P01']);
$sheet7->setCellValue('E10',$rowcooperacion['P_01A']);
$sheet7->setCellValue('E11',$rowcooperacion['P_01B']);
$sheet7->setCellValue('E12',$rowcooperacion['P_01C']);
$sheet7->setCellValue('E13',$rowcooperacion['P_01D']);
$sheet7->setCellValue('E14',$rowcooperacion['P_01E']);
$sheet7->setCellValue('E15',$rowcooperacion['P18']);
$sheet7->setCellValue('E16',$rowcooperacion['P19']);

// NO GRAVABLES
$sheet7->setCellValue('E20',$rowcooperacion['P02']);
$sheet7->setCellValue('E21',$rowcooperacion['P03']);
$sheet7->setCellValue('E22',$rowcooperacion['P04']);
$sheet7->setCellValue('E23',$rowcooperacion['P05']);
$sheet7->setCellValue('E24',$rowcooperacion['P06']);
$sheet7->setCellValue('E25',$rowcooperacion['P07']);
$sheet7->setCellValue('E26',$rowcooperacion['P08']);
$sheet7->setCellValue('E27',$rowcooperacion['P09']);
$sheet7->setCellValue('E28',$rowcooperacion['P10']);
$sheet7->setCellValue('E29',$rowcooperacion['P11']);
$sheet7->setCellValue('E30',$rowcooperacion['P12']);
$sheet7->setCellValue('E31',$rowcooperacion['P13']);
$sheet7->setCellValue('E32',$rowcooperacion['P14']);
$sheet7->setCellValue('E33',$rowcooperacion['P15']);
$sheet7->setCellValue('E34',$rowcooperacion['P16']);
$sheet7->setCellValue('E35',$rowcooperacion['P17']);

$sheet7->setCellValue('E36',$rowcooperacion['P20']);
$sheet7->setCellValue('E37',$rowcooperacion['P21']);
$sheet7->setCellValue('E38',$rowcooperacion['P22']);
$sheet7->setCellValue('E39',$rowcooperacion['P23']);
$sheet7->setCellValue('E40',$rowcooperacion['P24']);
$sheet7->setCellValue('E41',$rowcooperacion['P25']);
$sheet7->setCellValue('E42',$rowcooperacion['P26']);
$sheet7->setCellValue('E43',$rowcooperacion['P27']);

$sheet7->setCellValue('E44',$rowcooperacion['P28']);
$sheet7->setCellValue('E45',$rowcooperacion['P29']);
$sheet7->setCellValue('E46',$rowcooperacion['P30']);
$sheet7->setCellValue('E47',$rowcooperacion['P31']);
$sheet7->setCellValue('E48',$rowcooperacion['P32']);
$sheet7->setCellValue('E49',$rowcooperacion['P33']);
$sheet7->setCellValue('E50',$rowcooperacion['P34']);
$sheet7->setCellValue('E51',$rowcooperacion['P35']);

$sheet7->setCellValue('E52',$rowcooperacion['P36']);
$sheet7->setCellValue('E53',$rowcooperacion['P37']);
$sheet7->setCellValue('E54',$rowcooperacion['P38']);
$sheet7->setCellValue('E55',$rowcooperacion['P39']);
$sheet7->setCellValue('E56',$rowcooperacion['P40']);
$sheet7->setCellValue('E57',$rowcooperacion['P41']);
$sheet7->setCellValue('E58',$rowcooperacion['P42']);
$sheet7->setCellValue('E59',$rowcooperacion['P43']);

$sheet7->setCellValue('E60',$rowcooperacion['P44']);
$sheet7->setCellValue('E61',$rowcooperacion['P45']);
$sheet7->setCellValue('E62',$rowcooperacion['P46']);
$sheet7->setCellValue('E63',$rowcooperacion['P47']);
$sheet7->setCellValue('E64',$rowcooperacion['PPE']);
$sheet7->setCellValue('E65',$rowcooperacion['PPG']);
$sheet7->getStyle('E9:E115')->applyFromArray($styleMoney);



$sheet7->setCellValue('E71',$rowcooperacion['D01']);
$sheet7->setCellValue('E72',$rowcooperacion['D02']);
$sheet7->setCellValue('E73',$rowcooperacion['D03']);
$sheet7->setCellValue('E74',$rowcooperacion['D04']);
$sheet7->setCellValue('E75',$rowcooperacion['D05']);
$sheet7->setCellValue('E76',$rowcooperacion['D06']);
$sheet7->setCellValue('E77',$rowcooperacion['D07']);
$sheet7->setCellValue('E78',$rowcooperacion['D08']);

$sheet7->setCellValue('E79',$rowcooperacion['D09']);
$sheet7->setCellValue('E80',$rowcooperacion['D10']);
$sheet7->setCellValue('E81',$rowcooperacion['D11']);
$sheet7->setCellValue('E82',$rowcooperacion['D12']);
$sheet7->setCellValue('E83',$rowcooperacion['D13']);
$sheet7->setCellValue('E84',$rowcooperacion['D14']);
$sheet7->setCellValue('E85',$rowcooperacion['D15']);
$sheet7->setCellValue('E86',$rowcooperacion['D16']);

$sheet7->setCellValue('E87',$rowcooperacion['D17']);
$sheet7->setCellValue('E88',$rowcooperacion['D18']);
$sheet7->setCellValue('E89',$rowcooperacion['D19']);
$sheet7->setCellValue('E90',$rowcooperacion['D20']);
$sheet7->setCellValue('E91',$rowcooperacion['D21']);
$sheet7->setCellValue('E92',$rowcooperacion['D22']);
$sheet7->setCellValue('E93',$rowcooperacion['D23']);
$sheet7->setCellValue('E94',$rowcooperacion['D24']);

$sheet7->setCellValue('E95',$rowcooperacion['D25']);
$sheet7->setCellValue('E96',$rowcooperacion['D26']);
$sheet7->setCellValue('E97',$rowcooperacion['D27']);
$sheet7->setCellValue('E98',$rowcooperacion['D28']);
$sheet7->setCellValue('E99',$rowcooperacion['D29']);
$sheet7->setCellValue('E100',$rowcooperacion['D30']);
$sheet7->setCellValue('E101',$rowcooperacion['D31']);
$sheet7->setCellValue('E102',$rowcooperacion['D32']);

$sheet7->setCellValue('E103',$rowcooperacion['D33']);
$sheet7->setCellValue('E104',$rowcooperacion['D34']);
$sheet7->setCellValue('E105',$rowcooperacion['D35']);
$sheet7->setCellValue('E106',$rowcooperacion['D36']);
$sheet7->setCellValue('E107',$rowcooperacion['D37']);
$sheet7->setCellValue('E108',$rowcooperacion['D38']);
$sheet7->setCellValue('E109',$rowcooperacion['D39']);
$sheet7->setCellValue('E110',$rowcooperacion['D40']);

$sheet7->setCellValue('E111',$rowcooperacion['D41']);
$sheet7->setCellValue('E112',$rowcooperacion['D42']);
$sheet7->setCellValue('E113',$rowcooperacion['DCB']);


// DEDUCCION ESPECIAL

$sheet7->getStyle('C71:C113')->applyFromArray($styleMoney);
$sheet7->setCellValue('C17','=SUM(C9:C16)');
$sheet7->setCellValue('C67','=SUM(C18:C65)');
$sheet7->setCellValue('C68','=C17+C67');
$sheet7->setCellValue('C114','=SUM(C71:C113)');
$sheet7->setCellValue('C115','=C68-C114');


//$sheet7->setCellValue('E113',$row['DCB']);
$sheet7->getStyle('E71:E113')->applyFromArray($styleMoney);
$sheet7->setCellValue('E17','=SUM(E9:E16)');
$sheet7->setCellValue('E67','=SUM(E18:E65)');
$sheet7->setCellValue('E68','=E17+E67');
$sheet7->setCellValue('E114','=SUM(E71:E113)');
$sheet7->setCellValue('E115','=E68-E114');


// ================= CREAR HOJA TOTALES DOS =================
$sheet8 = $spreadsheet->createSheet();
$sheet8->setTitle('TOTALES2');

// ORIENTACIÓN Y MÁRGENES
$sheet8->getPageSetup()->setOrientation(
    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
);
$sheet8->getPageMargins()->setLeft(0.25);

// ================= ESTILOS =================

$styleTitulo = [
    'font' => [
        'bold' => true,
        'size' => 12,
        'name' => 'Calibri'
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'D9D9D9']
    ]
];

$styleTexto = [
    'font' => [
        'bold' => true,
        'size' => 13,
        'name' => 'Calibri'
    ]
];

$styleMoney = [
    'numberFormat' => [
        'formatCode' => '"$"#,##0.00'
    ]
];

// ================= MERGES =================

$sheet8->mergeCells('B1:D1');
$sheet8->mergeCells('B2:D2');
$sheet8->mergeCells('B3:D3');
$sheet8->mergeCells('B4:D4');
$sheet8->mergeCells('B5:D5');

// ================= COLUMNAS =================

$sheet8->getColumnDimension('A')->setWidth(59);
$sheet8->getColumnDimension('B')->setWidth(20);
$sheet8->getColumnDimension('C')->setWidth(24);
$sheet8->getColumnDimension('D')->setWidth(24);
$sheet8->getColumnDimension('E')->setWidth(23.14);

// ================= LOGO =================

$drawing = new Drawing();
$drawing->setPath(ROOT . '/public/frontcss/Images/Sefi.bmp');
$drawing->setCoordinates('A1');
$drawing->setHeight(80);
$drawing->setWorksheet($sheet8);

// ================= ENCABEZADO =================

$sheet8->setCellValue('B1','GOBIERNO DEL ESTADO DE GUERRERO');
$sheet8->setCellValue('B2','COLEGIO DE BACHILLERES');
$sheet8->setCellValue('B3','ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS');
$sheet8->setCellValue('B4',$numeroquincenatexto.' '.$mes.' DEL '.$quincena2);
$sheet8->setCellValue('B5','PLANTELES TOTALES');

$sheet8->setCellValue('B7','PRESUPUESTADO');
$sheet8->setCellValue('C7','EJERCIDO');
$sheet8->setCellValue('D7','SUPERAVIT/DEFICIT');

// aplicar estilo
$sheet8->getStyle('B1:D7')->applyFromArray($styleTitulo);

// ================= CONTENIDO =================

// fila 10
$sheet8->setCellValue('A10','CONCEPTOS GRAVADOS ISSSTE');
$sheet8->setCellValue('B10','=TOTALES1!C17');
$sheet8->setCellValue('C10','=TOTALES1!E17');
$sheet8->setCellValue('D10','=B10-C10');

// fila 12
$sheet8->setCellValue('A12','D-03 SEG. DE SALUD Y ACTIVOS ISSSTE 7.375%');
$sheet8->setCellValue('B12','=(B10*7.375)/100');
$sheet8->setCellValue('C12','=(C10*7.375)/100');
$sheet8->setCellValue('D12','=B12-C12');

// fila 13
$sheet8->setCellValue('A13','D-21 SEG. DE SALUD PENSIONADOS ISSSTE 0.72%');
$sheet8->setCellValue('B13','=(B10*0.72)/100');
$sheet8->setCellValue('C13','=(C10*0.72)/100');
$sheet8->setCellValue('D13','=B13-C13');

// fila 14
$sheet8->setCellValue('A14','RIESGO DE TRABAJO 0.75%');
$sheet8->setCellValue('B14','=(B10*0.75)/100');
$sheet8->setCellValue('C14','=(C10*0.75)/100');
$sheet8->setCellValue('D14','=B14-C14');

// fila 15
$sheet8->setCellValue('A15','D-04 RETIRO CESANTIA 5.175%');
$sheet8->setCellValue('B15','=(B10*5.175)/100');
$sheet8->setCellValue('C15','=(C10*5.175)/100');
$sheet8->setCellValue('D15','=B15-C15');

// fila 16
$sheet8->setCellValue('A16','D-22 INVALIDEZ Y VIDA 0.625%');
$sheet8->setCellValue('B16','=(B10*0.625)/100');
$sheet8->setCellValue('C16','=(C10*0.625)/100');
$sheet8->setCellValue('D16','=B16-C16');

// fila 17
$sheet8->setCellValue('A17','SERV. SOCIALES 0.5%');
$sheet8->setCellValue('B17','=(B10*0.5)/100');
$sheet8->setCellValue('C17','=(C10*0.5)/100');
$sheet8->setCellValue('D17','=B17-C17');

// fila 18
$sheet8->setCellValue('A18','FOVISSTE 5%');
$sheet8->setCellValue('B18','=(B10*5)/100');
$sheet8->setCellValue('C18','=(C10*5)/100');
$sheet8->setCellValue('D18','=B18-C18');

// totales
$sheet8->setCellValue('D20','=SUM(D10:D19)');
$sheet8->setCellValue('C20','=D20');

// totales generales
$sheet8->setCellValue('A22','TOTALES');
$sheet8->setCellValue('B22','=SUM(B10:B21)');
$sheet8->setCellValue('C22','=SUM(C10:C21)');

// previsión social
$sheet8->setCellValue('A24','APORTACIÓN A PREVISION SOCIAL');
$sheet8->setCellValue('B24','=D20');

// PPE + PPG
$sheet8->setCellValue('A26','PPE Y PPG');
$sheet8->setCellValue('B26','=TOTALES1!E64+TOTALES1!E65');

// resultado final
$sheet8->setCellValue('A28','PREV. SOCIAL CONTINGENTE');
$sheet8->setCellValue('B28','=B24-B26');

// aplicar formato moneda
$sheet8->getStyle('B10:D28')->applyFromArray($styleMoney);

setcookie('descarga_lista', '1', time() + 60, '/');

ob_end_clean();

$writer = new Xlsx($spreadsheet);
$EdoDeOrigen = "EdoDeOrigen$quincena.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//header('Content-Disposition: attachment; filename="EdoDeOrigen$quincena.xlsx"');
header("Content-Disposition: attachment; filename=\"$EdoDeOrigen\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;