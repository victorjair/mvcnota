<?php
ob_start();
error_reporting(E_ALL);
set_time_limit(0);

require 'vendor/autoload.php';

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
$conexion = mysqli_connect('localhost','administrador','chivas10','notatecnica');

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
$drawing->setPath('Images/Sefi.bmp'); // MISMA RUTA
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
$drawing->setPath('Images/Sefi.bmp');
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



ob_end_clean();

$writer = new Xlsx($spreadsheet);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="EdoDeOrigen.xlsx"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;