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
// FUNCIONES CELDA
// =============================
function setCell($sheet,$col,$row,$value){
    $colLetra = Coordinate::stringFromColumnIndex($col+1);
    $sheet->setCellValue($colLetra.($row+1), $value);
}

function setCellNumeric($sheet,$col,$row,$value){
    $colLetra = Coordinate::stringFromColumnIndex($col+1);
    $celda = $colLetra.($row+1);
    $sheet->setCellValueExplicit($celda, intval($value), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
}

function setCellText($sheet,$col,$row,$value){
    $colLetra = Coordinate::stringFromColumnIndex($col+1);
    $celda = $colLetra.($row+1);
    $sheet->setCellValueExplicit($celda, $value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
}

function setCellLeft($sheet,$col,$row,$value){
    $colLetra = Coordinate::stringFromColumnIndex($col+1);
    $celda = $colLetra.($row+1);
    $sheet->setCellValue($celda, $value);
    $sheet->getStyle($celda)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
}

function limpiarTextoReal($texto){
    $texto = utf8_decode($texto);
    $texto = utf8_encode($texto);
    return $texto;
}

// =============================
// VARIABLES
// =============================
include ROOT . '/arreglo_rfc_timbrado.php';

$numero   = $_POST["numero"];
$anual    = $_POST["anual"];
$quincena = $anual.$numero;

// =============================
// CONSULTAS PERIODOS Y EMISOR
// =============================
$sqldatosperiodo  = "SELECT fechapago,fechainicialpago,fechafinalpago,fechafinalantiguedad FROM periodos WHERE numeroquincena = '$numero'";
$sqldatosemisor   = "SELECT * FROM datosemisor";

$resPeriodo      = mysqli_query($conexion, $sqldatosperiodo);
$resdatosemisor  = mysqli_query($conexion, $sqldatosemisor);

while($row = mysqli_fetch_assoc($resPeriodo)){
    $fechapago        = $row["fechapago"].$anual;
    $fechainicialpago = $row["fechainicialpago"].$anual;
    $fechafinalpago   = $row["fechafinalpago"].$anual;
    $fechasemanas     = $anual.$row["fechafinalantiguedad"];
}

while($row = mysqli_fetch_assoc($resdatosemisor)){
    $regimen             = $row["regimen"];
    $tipo_regimen        = $row["tipo_regimen"];
    $periodicidad_pago   = $row["periodicidad_pago"];
    $tipo_jornada        = $row["tipo_jornada"];
    $tipo_nomina         = $row["tipo_nomina"];
    $concepto_descripcion= $row["concepto_descripcion"];
    $numero_dias_pagados = $row["numero_dias_pagados"];
    $estado_emisor       = $row["estado_emisor"];
}

// =============================
// QUERY EMPLEADOS
// =============================
if($anual <= '2024'){
    $queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) LIMIT 1)AS nombrecfdi,
    (SELECT curp FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS curp,
    (SELECT rfc_homoclave FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS rfchomoclave,
    (SELECT codigo_postal FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS codigopostal,
    TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%d/%m/%Y'),'$fechasemanas') as antiguedadsemanas
    from hojaicp where numeroquincena = '$quincena'
    and empleado not IN (SELECT cast(empleado AS UNSIGNED) FROM timbrado_personal WHERE numeroquincena = '$quincena')
    and empleado not IN (SELECT cast(empleado AS UNSIGNED) FROM no_timbrar)";
} else {
    $queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) LIMIT 1)AS nombrecfdi,
    (SELECT curp FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS curp,
    (SELECT rfc_homoclave FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS rfchomoclave,
    (SELECT codigo_postal FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS codigopostal,
    (SELECT numero_seguro FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED))AS cedulaimssdatos,
    TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'),'$fechasemanas') as antiguedadsemanas
    from hojaicp where numeroquincena = '$quincena'
    and empleado not IN (SELECT cast(empleado AS UNSIGNED) FROM timbrado_personal WHERE numeroquincena = '$quincena')
    and empleado not IN (SELECT cast(empleado AS UNSIGNED) FROM no_timbrar)";
}

$resEmp      = mysqli_query($conexion, $queEmp);
$resEmpper   = mysqli_query($conexion, $queEmp);
$resEmpdeduc = mysqli_query($conexion, $queEmp);

// =============================
// CARGAR CONCEPTOS EN MEMORIA
// =============================
$mapaConceptos = [];
$resConceptosTodos = mysqli_query($conexion, "SELECT Concepto, Catalogo, Descripcion, gravado FROM conceptos");
while($rc = mysqli_fetch_assoc($resConceptosTodos)){
    $mapaConceptos[$rc["Concepto"]] = $rc;
}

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

$filauno = 1;
$sheet->setCellValue('A'.($filauno+1), 'NOMBRE');
$sheet->setCellValue('B'.($filauno+1), 'RFC');
$sheet->setCellValue('C'.($filauno+1), 'CURP');
$sheet->setCellValue('D'.($filauno+1), 'REGIMEN FISCAL');
$sheet->setCellValue('E'.($filauno+1), 'CORREO');
$sheet->setCellValue('F'.($filauno+1), 'NUMERO_EMPLEADO');
$sheet->setCellValue('G'.($filauno+1), 'NUMERO_SS');
$sheet->setCellValue('H'.($filauno+1), 'BANCO');
$sheet->setCellValue('I'.($filauno+1), 'CUENTA_CLABE');
$sheet->setCellValue('J'.($filauno+1), 'TIPO_DE_REGIMEN');
$sheet->setCellValue('K'.($filauno+1), 'FECHA_INICIO');
$sheet->setCellValue('L'.($filauno+1), 'DEPARTAMENTO');
$sheet->setCellValue('M'.($filauno+1), 'PUESTO');
$sheet->setCellValue('N'.($filauno+1), 'TIPO_CONTRATO');
$sheet->setCellValue('O'.($filauno+1), 'PERIODICIDAD_PAGO');
$sheet->setCellValue('P'.($filauno+1), 'SINDICALIZADO');
$sheet->setCellValue('Q'.($filauno+1), 'TIPO_JORNADA');
$sheet->setCellValue('R'.($filauno+1), 'SALARIO BASE DE COTIZACION');
$sheet->setCellValue('S'.($filauno+1), 'SALARIO DIARIO INTEGRADO');
$sheet->setCellValue('T'.($filauno+1), 'TIPO_NOMINA');
$sheet->setCellValue('U'.($filauno+1), 'CONCEPTO_DESCRIPCION');
$sheet->setCellValue('V'.($filauno+1), 'ConceptoValorUnitario');
$sheet->setCellValue('W'.($filauno+1), 'ConceptoImporte');
$sheet->setCellValue('X'.($filauno+1), 'DESCUENTO');
$sheet->setCellValue('Y'.($filauno+1), 'SUBTOTAL');
$sheet->setCellValue('Z'.($filauno+1), 'TOTAL');
$sheet->setCellValue('AA'.($filauno+1), 'FECHA INICIAL PAGO');
$sheet->setCellValue('AB'.($filauno+1), 'FECHA FINAL PAGO');
$sheet->setCellValue('AC'.($filauno+1), 'FECHA DE PAGO');
$sheet->setCellValue('AD'.($filauno+1), 'NUMERO_DIAS_PAGADOS');
$sheet->setCellValue('AE'.($filauno+1), 'ANTIGUEDAD');
$sheet->setCellValue('AF'.($filauno+1), 'ENTIDAD FEDERATIVA PRESTO SERVICIOS');
$sheet->setCellValue('AG'.($filauno+1), 'CODIGO POSTAL');
$sheet->setCellValue('AH'.($filauno+1), 'TIPO_RELACION');
$sheet->setCellValue('AI'.($filauno+1), 'CFDI Relacionados');
$sheet->setCellValue('AJ'.($filauno+1), 'Separacion Indemnizacion Total PagadO');
$sheet->setCellValue('AK'.($filauno+1), 'Separacion Indemnizacion Numero Años Servicio');
$sheet->setCellValue('AL'.($filauno+1), 'Separacion Indemnizacion Ultimo Sueldo MensuaL');
$sheet->setCellValue('AM'.($filauno+1), 'Separacion Indemnizacion Ingreso Acumulable');
$sheet->setCellValue('AN'.($filauno+1), 'Separacion Indemnizacion  Ingreso No Acumulable');
$sheet->setCellValue('AO'.($filauno+1), 'Jubilacion Pension Retiro TotalUnaExhibicion');
$sheet->setCellValue('AP'.($filauno+1), 'Jubilacion Pension Retiro TotalParcial');
$sheet->setCellValue('AQ'.($filauno+1), 'Jubilacion Pension Retiro MontoDiario');
$sheet->setCellValue('AR'.($filauno+1), 'Jubilacion Pension Retiro IngresoAcumulable');
$sheet->setCellValue('AS'.($filauno+1), 'Jubilacion Pension Retiro IngresoNoAcumulable');
$sheet->setCellValue('AT'.($filauno+1), 'RFCSubcontratacion1');
$sheet->setCellValue('AU'.($filauno+1), 'PorcentajeTiempo1');
$sheet->setCellValue('AV'.($filauno+1), 'IncapacidadTipo1');
$sheet->setCellValue('AW'.($filauno+1), 'IncapacidadNumeroDias1');
$sheet->setCellValue('AX'.($filauno+1), 'IncapacidadImporte1');
$sheet->setCellValue('AY'.($filauno+1), 'IncapacidadTipo2');
$sheet->setCellValue('AZ'.($filauno+1), 'IncapacidadNumeroDias2');
$sheet->setCellValue('BA'.($filauno+1), 'IncapacidadImporte2');
$sheet->setCellValue('BB'.($filauno+1), 'HorasExtrasTipoHoras1');
$sheet->setCellValue('BC'.($filauno+1), 'HorasExtrasDias1');
$sheet->setCellValue('BD'.($filauno+1), 'NumeroHorasExtras1');
$sheet->setCellValue('BE'.($filauno+1), 'HorasExtrasImportePagado1');

$fila = 2;

while($row = mysqli_fetch_assoc($resEmp)){

    $NOMBRECFDI      = limpiarTextoReal($row["nombrecfdi"]);
    $RFC             = $row["RFC"];
    $CURP            = $row["curp"];
    $RFCHOMOCLAVE    = $row["rfchomoclave"];
    $empleado        = $row["empleado"];
    $cedulaimssdatos = $row["cedulaimssdatos"] ?? '';
    $codigo_postal   = $row["codigopostal"];
    $antiguedadsemanas = $row["antiguedadsemanas"];
    $PLANTEL         = $row["PLANTEL"];
    $CATEGORIA       = $row["CATEGORIA"];
    $TIPOPER         = $row["TIPOPER"];
    $TIPOSIN         = $row["TIPOSIN"];
    $CEDULAIMSS      = $row["CEDULAIMSS"] ?? '';

    if($codigo_postal == '') $codigo_postal = '39000';
    if($antiguedadsemanas == '') $antiguedadsemanas = 1;

    if($RFCHOMOCLAVE == '') $RFCHOMOCLAVE = $RFC;

    // Fecha
    if($anual <= '2024'){
        $FECHAOLD = $row["FECHAOLD"];
    } else {
        $FECHAOLD = date("d/m/Y", strtotime($row["FECHAOLD"]));
    }

    // Tipo contrato
    $TIPO_CONTRATO = ($TIPOPER == 'B')
        ? "1 - Contrato de trabajo por tiempo indeterminado"
        : "3 - Contrato de trabajo por tiempo determinado";

    // Sindicalizado
    $sindicalizado = ($TIPOSIN == '0') ? 'NO' : 'SI';

    // NSS
    if($CEDULAIMSS == ''){
        $CEDULAIMSS = ($cedulaimssdatos != '') ? $cedulaimssdatos : '00000000000';
    }
    $nss = str_pad($CEDULAIMSS, 11, '0', STR_PAD_LEFT);

    // Percepciones y deducciones
    $sumapercepciones = 0;
    $sumadeducciones  = 0;
    foreach($row as $k=>$v){
        if(strpos($k,'P_')===0) $sumapercepciones += $v;
        if(strpos($k,'D_')===0) $sumadeducciones  += $v;
    }
    $neto = round($sumapercepciones,2) - round($sumadeducciones,2);

    $salariobase       = round((($row["P_01"]+$row["P_01A"]+$row["P_01B"]+$row["P_01C"]+$row["P_01D"]+$row["P_01E"]+$row["P_03"])/15),2);
    $salario_integrado = round($salariobase * 1.0493, 2);

    setCell($sheet,0,$fila,$NOMBRECFDI);
    setCell($sheet,1,$fila,$RFCHOMOCLAVE);
    setCell($sheet,2,$fila,$CURP);
    setCell($sheet,3,$fila,'605 - Sueldos y Salarios e Ingresos Asimilados a Salarios');
    setCell($sheet,4,$fila,'');
    setCellNumeric($sheet,5,$fila,$empleado);
    setCellText($sheet,6,$fila,$nss);
    setCell($sheet,7,$fila,'');
    setCell($sheet,8,$fila,'');
    setCell($sheet,9,$fila,$tipo_regimen);
    setCell($sheet,10,$fila,$FECHAOLD);
    setCellLeft($sheet,11,$fila,$PLANTEL);
    setCell($sheet,12,$fila,$CATEGORIA);
    setCell($sheet,13,$fila,$TIPO_CONTRATO);
    setCell($sheet,14,$fila,$periodicidad_pago);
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
    setCell($sheet,30,$fila,$antiguedadsemanas);
    setCell($sheet,31,$fila,$estado_emisor);

    // CP como texto alineado derecha
    setCellText($sheet,32,$fila,$codigo_postal);
    $colCP = Coordinate::stringFromColumnIndex(33);
    $sheet->getStyle($colCP.($fila+1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

    setCell($sheet,33,$fila,'');
    setCell($sheet,34,$fila,'');

    $fila++;
}

// =====================================================
// HOJA 2: PERCEPCIONES
// =====================================================
$sheet2 = $excel->createSheet();
$sheet2->setTitle("Percerpciones".$quincena);

$filauno = 1;
setCellLeft($sheet2,0,$filauno,'#Empleado');

$filaper = 1;
for($ip = 1; $ip <= 20; $ip++){
    setCell($sheet2,$filaper,$filauno,'PercepcionTipoPercepcion'.$ip);
    setCell($sheet2,$filaper+1,$filauno,'PercepcionClave'.$ip);
    setCell($sheet2,$filaper+2,$filauno,'PercepcionConcepto'.$ip);
    setCell($sheet2,$filaper+3,$filauno,'PercepcionImporteGravado'.$ip);
    setCell($sheet2,$filaper+4,$filauno,'PercepcionImporteExento'.$ip);
    $filaper += 5;
}

$fila = 2;

while($row = mysqli_fetch_assoc($resEmpper)){

    setCellNumeric($sheet2,0,$fila,$row["empleado"]);
    $col = 1;

    $array_per = array(
        "P_01"=>$row["P_01"],"P_02"=>$row["P_02"],"P_03"=>$row["P_03"],"P_04"=>$row["P_04"],
        "P_05"=>$row["P_05"],"P_06"=>$row["P_06"],"P_07"=>$row["P_07"],"P_08"=>$row["P_08"],
        "P_09"=>$row["P_09"],"P_10"=>$row["P_10"],"P_11"=>$row["P_11"],"P_12"=>$row["P_12"],
        "P_13"=>$row["P_13"],"P_14"=>$row["P_14"],"P_15"=>$row["P_15"],"P_16"=>$row["P_16"],
        "P_17"=>$row["P_17"],"P_18"=>$row["P_18"],"P_19"=>$row["P_19"],"P_20"=>$row["P_20"],
        "P_21"=>$row["P_21"],"P_22"=>$row["P_22"],"P_23"=>$row["P_23"],"P_24"=>$row["P_24"],
        "P_25"=>$row["P_25"],"P_26"=>$row["P_26"],"P_27"=>$row["P_27"],"P_28"=>$row["P_28"],
        "P_29"=>$row["P_29"],"P_30"=>$row["P_30"],"P_31"=>$row["P_31"],"P_32"=>$row["P_32"],
        "P_33"=>$row["P_33"],"P_34"=>$row["P_34"],"P_35"=>$row["P_35"],"P_36"=>$row["P_36"],
        "P_37"=>$row["P_37"],"P_38"=>$row["P_38"],"P_39"=>$row["P_39"],"P_40"=>$row["P_40"],
        "P_41"=>$row["P_41"],"P_42"=>$row["P_42"],"P_43"=>$row["P_43"],"P_44"=>$row["P_44"],
        "P_45"=>$row["P_45"],"P_46"=>$row["P_46"],"P_47"=>$row["P_47"],
        "P_01A"=>$row["P_01A"],"P_01B"=>$row["P_01B"],"P_01C"=>$row["P_01C"],
        "P_01D"=>$row["P_01D"],"P_01E"=>$row["P_01E"],
        "P_DI"=>$row["P_DI"],"P_C1"=>$row["P_C1"],"P_C2"=>$row["P_C2"],
        "P_MC"=>$row["P_MC"],"P_PG"=>$row["P_PG"],"P_PE"=>$row["P_PE"],
        "P_53"=>$row["P_53"],"P_54"=>$row["P_54"]
    );

    foreach($array_per as $k => $v){
        if($v == 0) continue;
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

    setCellNumeric($sheet3,0,$fila,$row["empleado"]);
    $col = 1;

    $array_ded = array(
        "D_01"=>$row["D_01"],"D_02"=>$row["D_02"],"D_03"=>$row["D_03"],"D_04"=>$row["D_04"],
        "D_05"=>$row["D_05"],"D_06"=>$row["D_06"],"D_07"=>$row["D_07"],"D_08"=>$row["D_08"],
        "D_09"=>$row["D_09"],"D_10"=>$row["D_10"],"D_11"=>$row["D_11"],"D_12"=>$row["D_12"],
        "D_13"=>$row["D_13"],"D_14"=>$row["D_14"],"D_15"=>$row["D_15"],"D_16"=>$row["D_16"],
        "D_17"=>$row["D_17"],"D_18"=>$row["D_18"],"D_19"=>$row["D_19"],"D_20"=>$row["D_20"],
        "D_21"=>$row["D_21"],"D_22"=>$row["D_22"],"D_23"=>$row["D_23"],"D_24"=>$row["D_24"],
        "D_25"=>$row["D_25"],"D_26"=>$row["D_26"],"D_27"=>$row["D_27"],"D_28"=>$row["D_28"],
        "D_29"=>$row["D_29"],"D_30"=>$row["D_30"],"D_31"=>$row["D_31"],"D_32"=>$row["D_32"],
        "D_33"=>$row["D_33"],"D_34"=>$row["D_34"],"D_35"=>$row["D_35"],"D_36"=>$row["D_36"],
        "D_37"=>$row["D_37"],"D_38"=>$row["D_38"],"D_39"=>$row["D_39"],"D_40"=>$row["D_40"],
        "D_41"=>$row["D_41"],"D_42"=>$row["D_42"],"D_43"=>$row["D_43"],"D_44"=>$row["D_44"],
        "D_45"=>$row["D_45"],"D_46"=>$row["D_46"],"D_47"=>$row["D_47"],"D_48"=>$row["D_48"],
        "D_49"=>$row["D_49"],"D_50"=>$row["D_50"],"D_51"=>$row["D_51"],
        "D_CB"=>$row["D_CB"],"D_01A"=>$row["D_01A"]
    );

    foreach($array_ded as $k => $v){
        if($v == 0) continue;
        $c = $mapaConceptos[$k] ?? null;
        setCell($sheet3,$col,$fila,$c["Catalogo"] ?? '');
        setCell($sheet3,$col+1,$fila,$k);
        setCell($sheet3,$col+2,$fila,$c["Descripcion"] ?? '');
        setCell($sheet3,$col+3,$fila,$v);
        $col += 4;
    }

    $fila++;
}

// =============================
// DESCARGA
// =============================
setcookie('descarga_lista', '1', time() + 60, '/');
ob_end_clean();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"PlantillaCFDI$quincena.xlsx\"");

$writer = new Xlsx($excel);
$writer->save('php://output');

exit;