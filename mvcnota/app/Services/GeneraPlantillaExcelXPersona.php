<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors',1);
set_time_limit(0);

require ROOT . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// =============================
// FUNCION CELDA
// =============================
function setCell($sheet,$col,$row,$value){
    $colLetra = Coordinate::stringFromColumnIndex($col+1);
    $sheet->setCellValue($colLetra.($row+1), $value);
}

function setCellNumeric($sheet,$col,$row,$value){
    $colLetra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col+1);
    $celda = $colLetra.($row+1);
    $sheet->setCellValueExplicit($celda, intval($value), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
}

function setCellText($sheet,$col,$row,$value){
    $colLetra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col+1);
    $celda = $colLetra.($row+1);
    $sheet->setCellValueExplicit($celda, $value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
}

function setCellLeft($sheet,$col,$row,$value){
    $colLetra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col+1);
    $celda = $colLetra.($row+1);

    $sheet->setCellValue($celda, $value);

    $sheet->getStyle($celda)
          ->getAlignment()
          ->setHorizontal(Alignment::HORIZONTAL_LEFT);
}


function fixEncoding($text){
    return mb_convert_encoding($text, 'UTF-8', 'UTF-8, ISO-8859-1, latin1');
}

function limpiarTexto($texto){
    return mb_convert_encoding(
        mb_convert_encoding($texto, 'ISO-8859-1', 'UTF-8'),
        'UTF-8',
        'ISO-8859-1'
    );
}


function limpiarTextoReal($texto){
    // corrige doble encoding típico
    $texto = utf8_decode($texto);
    $texto = utf8_encode($texto);

    return $texto;
}


function fixUTF8($text){
    return iconv('UTF-8', 'UTF-8//IGNORE', $text);
}

// =============================
// VARIABLES
// =============================
include ROOT . '/arreglo_rfc_timbrado.php';

$numero = $_POST["numero"];
$anual  = $_POST["anual"];
$quincena = $anual.$numero;
$rfcenviado = $_POST["rfc"];
$rfchomoclaveenviado = $_POST["rfchomoclave"];

// configdatababase reemplazado por Model::db() en MVC

// =============================
// CONSULTAS
// =============================
$sqldatosperiodo = "SELECT fechapago,fechainicialpago,fechafinalpago,fechafinalantiguedad FROM periodos WHERE numeroquincena = '$numero'";
$sqldatosemisor = "SELECT * FROM datosemisor";

$resPeriodo = mysqli_query($conexion,$sqldatosperiodo);
$resdatosemisor = mysqli_query($conexion,$sqldatosemisor);

while($row = mysqli_fetch_assoc($resPeriodo)){
    $fechapago = $row["fechapago"].$anual;
    $fechainicialpago = $row["fechainicialpago"].$anual;
    $fechafinalpago = $row["fechafinalpago"].$anual;
    $fechasemanas = $anual.$row["fechafinalantiguedad"];
}

while($row = mysqli_fetch_assoc($resdatosemisor)){
    $regimen = $row["regimen"];
    $tipo_regimen = $row["tipo_regimen"];
    $periodicidad_pago = $row["periodicidad_pago"];
    $tipo_jornada = $row["tipo_jornada"];
    $tipo_nomina = $row["tipo_nomina"];
    $concepto_descripcion = $row["concepto_descripcion"];
    $numero_dias_pagados = $row["numero_dias_pagados"];
    $estado_emisor = $row["estado_emisor"];
}

// =============================
// QUERY ORIGINAL (SIN CAMBIAR)
// =============================
if($anual <= '2024')
{
$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) LIMIT 1)AS nombrecfdi,
(SELECT curp FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS curp,
(SELECT rfc_homoclave FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS rfchomoclave,
(SELECT codigo_postal FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS codigopostal,
TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%d/%m/%Y'),'$fechasemanas') as antiguedadsemanas
from hojaicp where numeroquincena = '$quincena' and rfc = '$rfcenviado'";
}
else
{
$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) LIMIT 1)AS nombrecfdi,
(SELECT curp FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS curp,
(SELECT rfc_homoclave FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS rfchomoclave,
(SELECT codigo_postal FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS codigopostal,
(SELECT numero_seguro FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS cedulaimssdatos,
TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'),'$fechasemanas') as antiguedadsemanas
from hojaicp where numeroquincena = '$quincena' and rfc = '$rfcenviado'";
}

$resEmp = mysqli_query($conexion,$queEmp);
$resEmpper = mysqli_query($conexion,$queEmp);
$resEmpdeduc = mysqli_query($conexion,$queEmp);

// =============================
// CREAR EXCEL
// =============================
$excel = new Spreadsheet();
$excel->removeSheetByIndex(0);

// =====================================================
// HOJA 1: PLANTILLA CFDI
// =====================================================
$sheet = $excel->createSheet();
$sheet->setTitle("PlantillaCFDI".$quincena);

$headers = ['NOMBRE','RFC','CURP','REGIMEN FISCAL','CORREO','NUMERO_EMPLEADO','NUMERO_SS',
'BANCO','CUENTA_CLABE','TIPO_DE_REGIMEN','FECHA_INICIO','DEPARTAMENTO','PUESTO',
'TIPO_CONTRATO','PERIODICIDAD_PAGO','SINDICALIZADO','TIPO_JORNADA',
'SALARIO BASE DE COTIZACION','SALARIO DIARIO INTEGRADO','TIPO_NOMINA',
'CONCEPTO_DESCRIPCION','ConceptoValorUnitario','ConceptoImporte','DESCUENTO',
'SUBTOTAL','TOTAL','FECHA INICIAL PAGO','FECHA FINAL PAGO','FECHA DE PAGO',
'NUMERO_DIAS_PAGADOS','ANTIGUEDAD','ENTIDAD FEDERATIVA PRESTO SERVICIOS','CODIGO POSTAL','TIPO_RELACION',
'CFDI Relacionados',
'Separacion Indemnizacion Total PagadO',
'Separacion Indemnizacion Numero Años Servicio',
'Separacion Indemnizacion Ultimo Sueldo MensuaL',
'Separacion Indemnizacion Ingreso Acumulable',
'Separacion Indemnizacion  Ingreso No Acumulable',
'Jubilacion Pension Retiro TotalUnaExhibicion',
'Jubilacion Pension Retiro TotalParcial',
'Jubilacion Pension Retiro MontoDiario',
'Jubilacion Pension Retiro IngresoAcumulable',
'Jubilacion Pension Retiro IngresoNoAcumulable',
'RFCSubcontratacion1',
'PorcentajeTiempo1',
'IncapacidadTipo1',
'IncapacidadNumeroDias1',
'IncapacidadImporte1',
'IncapacidadTipo2',
'IncapacidadNumeroDias2',
'IncapacidadImporte2',
'HorasExtrasTipoHoras1',
'HorasExtrasDias1',
'NumeroHorasExtras1',
'HorasExtrasImportePagado1'
];

$filauno = 1;
foreach($headers as $i=>$h){
    setCell($sheet,$i,$filauno,$h);
}

$fila = 2;

while($row = mysqli_fetch_assoc($resEmp)){

    $sumapercepciones = 0;
    $sumadeducciones = 0;

    foreach($row as $k=>$v){
        if(strpos($k,'P_')===0) $sumapercepciones += $v;
        if(strpos($k,'D_')===0) $sumadeducciones += $v;
    }

    $neto = round($sumapercepciones,2) - round($sumadeducciones,2);


   $salariobase = round((($row["P_01"]+$row["P_01A"]+$row["P_01B"]+$row["P_01C"]+$row["P_01D"]+$row["P_01E"]+$row["P_03"])/15),2);
   $salario_integrado = round($salariobase * 1.0493,2);
   
  

    //$salariodiariointegrado = round((($P_01+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E+$P_03)/15)*1.0493,2);

    //$salario_base = round(($row["P_01"] ?? 0)/15,2);
    //$salario_integrado = round($salario_base * 1.0493,2);

    setCell($sheet,0,$fila,limpiarTextoReal($row["nombrecfdi"]));
    setCell($sheet,1,$fila,$row["rfchomoclave"]);
    setCell($sheet,2,$fila,$row["curp"]);
    setCell($sheet,3,$fila,$regimen);

    // Numero de empleado como numerico
    setCellNumeric($sheet, 5, $fila, $row["empleado"]);

    // NSS como texto
    $nss = str_pad($row["cedulaimssdatos"] ?? '', 11, '0', STR_PAD_LEFT);
    setCellText($sheet, 6, $fila, $nss);

    // Fecha inicio en formato dd/mm/yyyy
    $fechaold = $row["FECHAOLD"];
    $fechaFormateada = date('d/m/Y', strtotime($fechaold));
    setCell($sheet,9,$fila,$tipo_regimen);
    setCell($sheet,10,$fila,$fechaFormateada);
    setCellLeft($sheet,11,$fila,$row["PLANTEL"]);
    setCell($sheet,12,$fila,$row["CATEGORIA"]);
	
	
	$TIPOPER = $row["TIPOPER"];
	if($TIPOPER == 'B')
	{
	$TIPO_CONTRATO = "1 - Contrato de trabajo por tiempo indeterminado";
	}else{
		
	$TIPO_CONTRATO = "3 - Contrato de trabajo por tiempo determinado";
		
	}	
	
    setCell($sheet,13,$fila,$TIPO_CONTRATO);
    setCell($sheet,14,$fila,$periodicidad_pago);
	
	$TIPOSIN = $row["TIPOSIN"];
	if($TIPOSIN == '0')
	{
		$sindicalizado = 'NO';
	}else
	{
		$sindicalizado = 'SI';
	}
    setCell($sheet,15,$fila,$sindicalizado);
    setCell($sheet,16,$fila,$tipo_jornada);

    setCell($sheet,17,$fila,$salariobase);
    setCell($sheet,18,$fila,$salario_integrado);
    setCell($sheet,19,$fila,$tipo_nomina);
    setCell($sheet,20,$fila,$concepto_descripcion);

    setCell($sheet,21,$fila,$sumapercepciones);
	setCell($sheet,22,$fila,$sumapercepciones);
    setCell($sheet,23,$fila,$sumadeducciones);
    setCell($sheet,24,$fila,$neto);
	setCell($sheet,25,$fila,$neto);

    setCell($sheet,26,$fila,$fechainicialpago);
    setCell($sheet,27,$fila,$fechafinalpago);
    setCell($sheet,28,$fila,$fechapago);
    setCell($sheet,29,$fila,$numero_dias_pagados);
    setCell($sheet,30,$fila,$row["antiguedadsemanas"]);
    setCell($sheet,31,$fila,$estado_emisor);

    // Codigo postal como texto alineado a la derecha en columna 32
    setCellText($sheet, 32, $fila, $row["codigopostal"]);
    $colLetraCP = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(33);
    $celdaCP = $colLetraCP.($fila+1);
    $sheet->getStyle($celdaCP)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

    $fila++;
}

// =====================================================
// CARGAR CONCEPTOS EN MEMORIA
// =====================================================
$mapaConceptos = [];
$resConceptosTodos = mysqli_query($conexion, "SELECT Concepto, Catalogo, Descripcion, gravado FROM conceptos");
while($rc = mysqli_fetch_assoc($resConceptosTodos)){
    $mapaConceptos[$rc["Concepto"]] = $rc;
}

// =====================================================
// HOJA 2: PERCEPCIONES
// =====================================================
$sheet2 = $excel->createSheet();
$sheet2->setTitle("Percerpciones".$quincena);

// FILA DE ENCABEZADOS
$filauno = 1;

// PRIMERA COLUMNA
setCellLeft($sheet2,0,$filauno,'#Empleado');

// INICIO EN COLUMNA 1
$filaper = 1;

for($ip = 1; $ip <= 20; $ip++){
    setCell($sheet2,$filaper,$filauno,'PercepcionTipoPercepcion'.$ip);
    setCell($sheet2,$filaper+1,$filauno,'PercepcionClave'.$ip);
    setCell($sheet2,$filaper+2,$filauno,'PercepcionConcepto'.$ip);
    setCell($sheet2,$filaper+3,$filauno,'PercepcionImporteGravado'.$ip);
    setCell($sheet2,$filaper+4,$filauno,'PercepcionImporteExento'.$ip);
    $filaper = $filaper + 5;
}

$fila = 2;

while($row = mysqli_fetch_assoc($resEmpper)){

    setCellNumeric($sheet2, 0, $fila, $row["empleado"]);
    $col = 1;

    foreach($row as $k=>$v){

        if(strpos($k,'P_')===0 && $v != 0){

            $c = $mapaConceptos[$k] ?? null;

            $gravado = intval($c["gravado"] ?? 1) == 1 ? $v : 0;
            $exento  = intval($c["gravado"] ?? 1) == 2 ? $v : 0;

            setCell($sheet2,$col,$fila,$c["Catalogo"] ?? '');
            setCell($sheet2,$col+1,$fila,$k);
            setCell($sheet2,$col+2,$fila,$c["Descripcion"] ?? '');
            setCell($sheet2,$col+3,$fila,$gravado);
            setCell($sheet2,$col+4,$fila,$exento);

            $col += 5;
        }
    }

    $fila++;
}

// =====================================================
// HOJA 3: DEDUCCIONES
// =====================================================
$sheet3 = $excel->createSheet();
$sheet3->setTitle("Deducciones".$quincena);

$filauno = 1;

setCellLeft($sheet3,0,$filauno,'#Empleado');

$filaded = 1;

for($i = 1; $i <= 20; $i++){
    setCell($sheet3,$filaded,$filauno,'DeduccionTipoDeduccion'.$i);
    setCell($sheet3,$filaded+1,$filauno,'DeduccionClave'.$i);
    setCell($sheet3,$filaded+2,$filauno,'DeduccionConcepto'.$i);
    setCell($sheet3,$filaded+3,$filauno,'DeduccionImporte'.$i);
    $filaded += 4;
}

$fila = 2;

while($row = mysqli_fetch_assoc($resEmpdeduc)){

    setCellNumeric($sheet3, 0, $fila, $row["empleado"]);
    $col = 1;

    foreach($row as $k=>$v){

        if(strpos($k,'D_')===0 && $v != 0){

            $sqlConceptos = "SELECT * FROM conceptos WHERE Concepto = '$k'";
            $resConceptos = mysqli_query($conexion,$sqlConceptos);
            $c = mysqli_fetch_assoc($resConceptos);

            setCell($sheet3,$col,$fila,$c["Catalogo"] ?? '');
            setCell($sheet3,$col+1,$fila,$k);
            setCell($sheet3,$col+2,$fila,$c["Descripcion"] ?? '');
            setCell($sheet3,$col+3,$fila,$v);

            $col += 4;
        }
    }

    $fila++;
}

// =============================
// DESCARGA
// =============================
setcookie('descarga_lista', '1', time() + 60, '/');
ob_end_clean();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"PlantillaCFDI$quincena$rfcenviado.xlsx\"");

$writer = new Xlsx($excel);
$writer->save('php://output');

exit;