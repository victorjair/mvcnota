<?php
//header('Content-type: text/html; charset=utf-8');
//ob_start();
//error_reporting (0);
set_time_limit(0);
include 'arreglo_rfc_timbrado.php';
$numero = $_POST["numero"];
$anual  = $_POST["anual"];

$rfcenviado = $_POST["rfc"];
$rfchomoclaveenviado = $_POST["rfchomoclave"];
//$numerofinal = $_POST["numero2"];
//$anualfinal  = $_POST["anual2"];
$quincena = $anual . $numero; 
//$quincenafinal = $anualfinal.$numerofinal;
$anoprueba = date("Y");
$folioinicial = 29014;
//$link = mysql_connect("localhost", "root","");

//$conexionplanxper = @mysql_connect("localhost", "administrador", "chivas10");
//@mysql_select_db("notatecnica", $conexionplanxper);

//$conexionplanxper = new mysqli('localhost', 'administrador' ,'chivas10', 'notatecnica');
	//$connection = mysqli_connect('integrasoftgro.com', 'u957839843_admin', 'Chivas10$$#', 'u957839843_fiar');

//mysqli_set_charset($conexionplanxper,'utf8'); 
//@mysql_set_charset('utf8', $conexionplanxper);
//@mysql_set_charset("utf8", $conexionplanxper); // para mostrar correctamente los acentos y las ñ 

//$fechasemanas = '2025/01/15';
include('configdatababase.php');
$conexionplanxper = @mysqli_connect('localhost', 'administrador' ,'chivas10', 'notatecnica');
//mysqli_set_charset($conexionplanxper,'utf8');



//15 quincena
//SELECT STR_TO_DATE(fechaold, "%Y/%m/%d")AS fecha,fechaold FROM hojaicp WHERE numeroquincena = 202415;

// de la qna 19 a la 24
//SELECT STR_TO_DATE(fechaold, "%d/%m/%Y")AS fecha,fechaold FROM hojaicp WHERE numeroquincena = 202501
// de la qna 01 del 25 en adelante
//SELECT STR_TO_DATE(fechaold, "%m/%d/%Y")AS fecha,fechaold FROM hojaicp WHERE numeroquincena = 202501;

$sqldatosperiodo = "SELECT fechapago,fechainicialpago,fechafinalpago,fechafinalantiguedad FROM periodos WHERE numeroquincena = '$numero'";

$sqldatosemisor = "SELECT * FROM datosemisor ";

$resPeriodo = @mysqli_query($conexionplanxper,$sqldatosperiodo) or die(mysqli_error());

$resdatosemisor = @mysqli_query($conexionplanxper,$sqldatosemisor) or die(mysqli_error());


while($row = mysqli_fetch_array($resPeriodo)) 
{ 
  $fechapago = $row["fechapago"] . $anual;
  $fechainicialpago = $row["fechainicialpago"] . $anual ;
  $fechafinalpago =  $row["fechafinalpago"] . $anual;
  $fechasemanas =  $anual.$row["fechafinalantiguedad"];

}

while($row = mysqli_fetch_array($resdatosemisor)) 
{ 
  $RfcEmisor = $row["RfcEmisor"];
  $RazonSocial = $row["RazonSocial"];
  $EntidadOrigenRecurso =  $row["EntidadOrigenRecurso"];
  $RegistroPatronal =  $row["RegistroPatronal"];

}


//08 de enero del 2025
//$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = hojaicp.empleado LIMIT 1)AS nombrecfdi,
//(SELECT curp FROM datoscurp WHERE datoscurp.empleado = hojaicp.empleado)AS curp,TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), '$fechasemanas') as antiguedadsemanas from hojaicp where numeroquincena = '$quincena' ";



//respaldo consulta 08 de enero 2025
/*$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = hojaicp.empleado LIMIT 1)AS nombrecfdi,
(SELECT curp FROM datosgenerales WHERE datosgenerales.empleado = hojaicp.empleado)AS curp,
(SELECT rfc_homoclave FROM datosgenerales WHERE datosgenerales.empleado = hojaicp.empleado)AS rfchomoclave,
(SELECT codigo_postal FROM datosgenerales WHERE datosgenerales.empleado = hojaicp.empleado)AS codigopostal,
TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), '$fechasemanas') as antiguedadsemanas from hojaicp where numeroquincena = '$quincena' ";*/

/*$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED)  LIMIT 1)AS nombrecfdi,
(SELECT curp FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS curp,
(SELECT rfc_homoclave FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS rfchomoclave,
(SELECT codigo_postal FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS codigopostal,
TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%Y/%m/%d'), '$fechasemanas') as antiguedadsemanas from hojaicp where numeroquincena = '$quincena' ";*/


if($anual <= '2024')
{
$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED)  LIMIT 1)AS nombrecfdi,
(SELECT curp FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS curp,
(SELECT rfc_homoclave FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS rfchomoclave,
(SELECT codigo_postal FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS codigopostal,
TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%d/%m/%Y'), '$fechasemanas')  as antiguedadsemanas 
from hojaicp where numeroquincena = '$quincena'  and rfc = '$rfcenviado' ";
}
else{
	
	$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED)  LIMIT 1)AS nombrecfdi,
(SELECT curp FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS curp,
(SELECT rfc_homoclave FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS rfchomoclave,
(SELECT codigo_postal FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS codigopostal,
TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), '$fechasemanas')  as antiguedadsemanas 
from hojaicp where numeroquincena = '$quincena'  and rfc = '$rfchomoclaveenviado' ";

/*	$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED)  LIMIT 1)AS nombrecfdi,
(SELECT curp FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS curp,
(SELECT rfc_homoclave FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS rfchomoclave,
(SELECT codigo_postal FROM datosgenerales WHERE datosgenerales.empleado = cast(hojaicp.empleado AS SIGNED) )AS codigopostal,
TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), '$fechasemanas')  as antiguedadsemanas 
from hojaicp where numeroquincena = '$quincena' and rfc not in ('AAAA710403PH3',
'AAAA841227DX9',
'AAAC7508194L0',
'AAAD8711058D3',
'AAAG840815QK7',
'AAAM851219P14',
'AAAM890620S1A',
'AAAT660107BK0',
'AAAV790904Q37',
'AAAY750112I80',
'AABE7102165HA',
'AABM710324U63',
'AABR6711154E8',
'AABR781029IZ0',
'AACA8609257C6',
'AACF860428BK1',
'AACM7706309Z9',
'AACW710528G42',
'AADC7911168Z6',
'AAER890611HF3',
'AAFD670103QR4',
'AAGA6404175N7',
'AAGA671221FXA',
'AAGD7902137Z1',
'AAGO8202033V8',
'AAGZ710214EQ4',
'AAGZ710214EQ4',
'AAHS71042297A',
'AAJN660623BH8',
'AALC900228532',
'AAMR8006114T7'
) ";*/

}

//$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = hojaicp.empleado LIMIT 1)AS nombrecfdi,
//(SELECT curp FROM datoscurp WHERE datoscurp.empleado = hojaicp.empleado)AS curp,TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), CURDATE()) as antiguedadsemanas from hojaicp where numeroquincena = '$quincena' ";


//$sqldatosantiguedad = "SELECT TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), CURDATE()) as antiguedadsemanas,TIMESTAMPDIFF(YEAR,STR_TO_DATE(fechaold,'%m/%d/%Y'), CURDATE()) as antiguedadperiodo
//from hojaicp where numeroquincena = '$quincena'  and empleado = 537 GROUP BY empleado ";


 ///////////////////////// NO CONTEMPLA CANCELADOS

$resEmp = @mysqli_query($conexionplanxper,$queEmp) or die(mysqli_error());
$resEmpper = @mysqli_query($conexionplanxper,$queEmp) or die(mysqli_error());
$resEmpdeduc = @mysqli_query($conexionplanxper,$queEmp) or die(mysqli_error());







///////////////////////////////<br />
//////////////
///////////////////////////////////
/////////////////////uno
require_once 'Spreadsheet/Excel/Writer.php';
//$reportenombre = "$numero"."ReporteTrimestral"."$anoprueba".".xls";
$reportenombre = "PlantillaCFDI".$quincena.$rfcenviado;
// We give the path to our file here
$workbook = new Spreadsheet_Excel_Writer();
$workbook->send("$reportenombre.xls");
	 
	  $format_header =& $workbook->addFormat();
      $format_header->setBold();
      $format_header->setSize(11);
      //$format_header->setSize(10);
	  
	  
	  $format_row =& $workbook->addFormat();
	  $format_row->setSize(11);
	 // $format_row->setSize(12);

	  $format_row->setBgColor('green');
	  $format_row->setColor('white');
    

//////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////FIN DE HOJA///////////////////////////////////////////////////////////////////

$worksheet =& $workbook->addWorksheet('PlantillaCFDI'.$quincena);
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.5);




      $format_estadisticas =& $workbook->addFormat();
	  $format_estadisticas->setSize(11);
      $format_estadisticas->setFontFamily('Calibri');
  
      $format_estadisticas2 =& $workbook->addFormat();
	  $format_estadisticas2 ->setSize(11);
	  $format_estadisticas2->setFontFamily('Calibri');
	  
	  $format_estadisticastxt =& $workbook->addFormat();
	  $format_estadisticastxt ->setSize(11);
	  $format_estadisticastxt->setFontFamily('Calibri');
	
       $filauno=1;

	   
	   $worksheet->write($filauno,0,'NOMBRE',$format_estadisticas);
       $worksheet->write($filauno,1,'RFC',$format_estadisticas);
       $worksheet->write($filauno,2,'CURP',$format_estadisticas);
       $worksheet->write($filauno,3,'REGIMEN FISCAL',$format_estadisticas);
	   $worksheet->write($filauno,4,'CORREO',$format_estadisticas);
	   $worksheet->write($filauno,5,'NUMERO_EMPLEADO',$format_estadisticas);
	   $worksheet->write($filauno,6,'NUMERO_SS',$format_estadisticas);
	   $worksheet->write($filauno,7,'BANCO',$format_estadisticas);
	   $worksheet->write($filauno,8,'CUENTA_CLABE',$format_estadisticas);
	   $worksheet->write($filauno,9,'TIPO_DE_REGIMEN',$format_estadisticas);
	   $worksheet->write($filauno,10,'FECHA_INICIO',$format_estadisticas);
	   $worksheet->write($filauno,11,'DEPARTAMENTO',$format_estadisticas);
       $worksheet->write($filauno,12,'PUESTO',$format_estadisticas);
	   $worksheet->write($filauno,13,'TIPO_CONTRATO',$format_estadisticas);
       $worksheet->write($filauno,14,'PERIODICIDAD_PAGO',$format_estadisticas);
       $worksheet->write($filauno,15,'SINDICALIZADO',$format_estadisticas);
       $worksheet->write($filauno,16,'TIPO_JORNADA',$format_estadisticas);
	   $worksheet->write($filauno,17,'SALARIO BASE DE COTIZACION',$format_estadisticas);
	   $worksheet->write($filauno,18,'SALARIO DIARIO INTEGRADO',$format_estadisticas);
	   $worksheet->write($filauno,19,'TIPO_NOMINA',$format_estadisticas);
	   $worksheet->write($filauno,20,'CONCEPTO_DESCRIPCION',$format_estadisticas);
	   $worksheet->write($filauno,21,'ConceptoValorUnitario',$format_estadisticas);
	   $worksheet->write($filauno,22,'ConceptoImporte',$format_estadisticas);
	   $worksheet->write($filauno,23,'DESCUENTO',$format_estadisticas);
	   $worksheet->write($filauno,24,'SUBTOTAL',$format_estadisticas);
       $worksheet->write($filauno,25,'TOTAL',$format_estadisticas);
	 
	
       $worksheet->write($filauno,26,'FECHA INICIAL PAGO',$format_estadisticas);
       $worksheet->write($filauno,27,'FECHA FINAL PAGO',$format_estadisticas);
       $worksheet->write($filauno,28,'FECHA DE PAGO',$format_estadisticas);
       $worksheet->write($filauno,29,'NUMERO_DIAS_PAGADOS',$format_estadisticas);
	   $worksheet->write($filauno,30,'ANTIGUEDAD',$format_estadisticas);
	   $worksheet->write($filauno,31,'ENTIDAD FEDERATIVA PRESTO SERVICIOS',$format_estadisticas);
	   $worksheet->write($filauno,32,'CODIGO POSTAL',$format_estadisticas);
	   $worksheet->write($filauno,33,'TIPO_RELACION',$format_estadisticas);
	   $worksheet->write($filauno,34,'CFDI Relacionados',$format_estadisticas);
	   $worksheet->write($filauno,35,'Separacion Indemnizacion Total PagadO',$format_estadisticas);
       $worksheet->write($filauno,36,'Separacion Indemnizacion Numero Años Servicio',$format_estadisticas);
       $worksheet->write($filauno,37,'Separacion Indemnizacion Ultimo Sueldo MensuaL',$format_estadisticas);
	   $worksheet->write($filauno,38,'Separacion Indemnizacion Ingreso Acumulable',$format_estadisticas);
	   $worksheet->write($filauno,39,'Separacion Indemnizacion  Ingreso No Acumulable',$format_estadisticas);
	   $worksheet->write($filauno,40,'Jubilacion Pension Retiro TotalUnaExhibicion',$format_estadisticas);
	   $worksheet->write($filauno,41,'Jubilacion Pension Retiro TotalParcial',$format_estadisticas);
	   $worksheet->write($filauno,42,'Jubilacion Pension Retiro MontoDiario',$format_estadisticas);
	   $worksheet->write($filauno,43,'Jubilacion Pension Retiro IngresoAcumulable',$format_estadisticas);
       $worksheet->write($filauno,44,'Jubilacion Pension Retiro IngresoNoAcumulable',$format_estadisticas);
	  $worksheet->write($filauno,45,'RFCSubcontratacion1',$format_estadisticas);
      $worksheet->write($filauno,46,'PorcentajeTiempo1',$format_estadisticas);
	  $worksheet->write($filauno,47,'IncapacidadTipo1',$format_estadisticas);
       $worksheet->write($filauno,48,'IncapacidadNumeroDias1',$format_estadisticas);
       $worksheet->write($filauno,49,'IncapacidadImporte1',$format_estadisticas);
       $worksheet->write($filauno,50,'IncapacidadTipo2',$format_estadisticas);
	   $worksheet->write($filauno,51,'IncapacidadNumeroDias2',$format_estadisticas);
	   $worksheet->write($filauno,52,'IncapacidadImporte2',$format_estadisticas);
	   $worksheet->write($filauno,53,'HorasExtrasTipoHoras1',$format_estadisticas);
	   $worksheet->write($filauno,54,'HorasExtrasDias1',$format_estadisticas);
	   $worksheet->write($filauno,55,'NumeroHorasExtras1',$format_estadisticas);
	   $worksheet->write($filauno,56,'HorasExtrasImportePagado1',$format_estadisticas);
	   
	  




$aa=2;
while($row = mysqli_fetch_array($resEmp)) 
{ 


$RFC = $row["RFC"];
$CURP = $row["curp"];
$RFCHOMOCLAVE = $row["rfchomoclave"];


$codigo_postal = $row["codigopostal"];

if($codigo_postal == ""){
	
	$codigo_postal = '39000';
}

$antiguedadsemanas = $row["antiguedadsemanas"];

if($antiguedadsemanas == "")
{
	
	$antiguedadsemanas = 1;
	
}

$empleado = $row["empleado"];



$longitudempleado = strlen($empleado);
$periodo = $row["periodo"];
$clavemvto = $row["clavemvto"];





$P_01 = $row["P_01"];
$P_02 = $row["P_02"];
$P_03 = $row["P_03"];
$P_04 = $row["P_04"];
$P_05 = $row["P_05"];
$P_06 = $row["P_06"];
$P_07 = $row["P_07"];
$P_08 = $row["P_08"];
$P_09 = $row["P_09"];
$P_10 = $row["P_10"];

$P_11 = $row["P_11"];
$P_12 = $row["P_12"];
$P_13 = $row["P_13"];
$P_14 = $row["P_14"];
$P_15 = $row["P_15"];
$P_16 = $row["P_16"];
$P_17 = $row["P_17"];
$P_18 = $row["P_18"];
$P_19 = $row["P_19"];
$P_20 = $row["P_20"];

$P_21 = $row["P_21"];
$P_22 = $row["P_22"];
$P_23 = $row["P_23"];
$P_24 = $row["P_24"];
$P_25 = $row["P_25"];
$P_26 = $row["P_26"];
$P_27 = $row["P_27"];
$P_28 = $row["P_28"];
$P_29 = $row["P_29"];
$P_30 = $row["P_30"];

$P_31 = $row["P_31"];
$P_32 = $row["P_32"];
$P_33 = $row["P_33"];
$P_34= $row["P_34"];
$P_35 = $row["P_35"];
$P_36 = $row["P_36"];
$P_37 = $row["P_37"];
$P_38 = $row["P_38"];
$P_39 = $row["P_39"];
$P_40 = $row["P_40"];

$P_41= $row["P_41"];
$P_42= $row["P_42"];
$P_43= $row["P_43"];
$P_44= $row["P_44"];
$P_45= $row["P_45"];
$P_46= $row["P_46"];
$P_47= $row["P_47"];


$P_53= $row["P_53"];
$P_54= $row["P_54"];


$P_01A= $row["P_01A"];
$P_01B= $row["P_01B"];
$P_01C= $row["P_01C"];
$P_01D= $row["P_01D"];
$P_01E= $row["P_01E"];



$P_DI = $row["P_DI"];
$P_C1 = $row["P_C1"];
$P_C2 = $row["P_C2"];
$P_MC = $row["P_MC"];
$P_PG = $row["P_PG"];
$P_PE = $row["P_PE"];





$D_01 = $row["D_01"];
$D_02 = $row["D_02"];
$D_03 = $row["D_03"];
$D_04 = $row["D_04"];
$D_05 = $row["D_05"];
$D_06 = $row["D_06"];
$D_07 = $row["D_07"];
$D_08 = $row["D_08"];
$D_09 = $row["D_09"];
$D_10 = $row["D_10"];
$D_11 = $row["D_11"];
$D_12 = $row["D_12"];
$D_13 = $row["D_13"];
$D_14 = $row["D_14"];
$D_15 = $row["D_15"];
$D_16 = $row["D_16"];
$D_17 = $row["D_17"];
$D_18 = $row["D_18"];
$D_19 = $row["D_19"];
$D_20 = $row["D_20"];
$D_21 = $row["D_21"];
$D_22 = $row["D_22"];
$D_23 = $row["D_23"];
$D_24 = $row["D_24"];
$D_25 = $row["D_25"];
$D_26 = $row["D_26"];
$D_27 = $row["D_27"];
$D_28 = $row["D_28"];
$D_29 = $row["D_29"];
$D_30 = $row["D_30"];
$D_31 = $row["D_31"];
$D_32 = $row["D_32"];
$D_33 = $row["D_33"];
$D_34 = $row["D_34"];
$D_35 = $row["D_35"];

$D_36 = $row["D_36"];
$D_37 = $row["D_37"];
$D_38= $row["D_38"];
$D_39= $row["D_39"];
$D_40= $row["D_40"];
$D_41= $row["D_41"];
$D_42= $row["D_42"];
$D_43= $row["D_43"];
$D_44= $row["D_44"];
$D_45= $row["D_45"];
$D_46= $row["D_46"];
$D_47= $row["D_47"];
$D_48= $row["D_48"];
$D_49= $row["D_49"];
$D_50= $row["D_50"];
$D_51= $row["D_51"];
$D_CB = $row["D_CB"];


$D_01A= $row["D_01A"];
$TIPO = $row["TIPO"];
$QUINCENA = $row["numeroquincena"];
$LAPSO = $row["LAPSO"];
$PLANTEL = $row["PLANTEL"];
$longitudplantel = strlen($PLANTEL);
$quincena_periodo = substr($QUINCENA,4,2);

$NOPUESTO = $row["NOPUESTO"];
$LEIDO = $row["LEIDO"];
$AP_PAT = $row["AP_PAT"];
$AP_MAT = $row["AP_MAT"];
$NOMBRE = $row["NOMBRE"];

$NOMBRECFDI = $row["nombrecfdi"];

/*$buscar = "?";
$reemplazo = "Ñ";

$NOMBRECFDI = utf8_decode(str_replace($buscar, $reemplazo, $NOMBRECFDI));

$buscar2 = "Ã‘";
$reemplazo2 = "Ñ";

$NOMBRECFDI = utf8_decode(str_replace($buscar2, $reemplazo2, $NOMBRECFDI));*/
//$NOMBRECFDI = utf8_decode($NOMBRECFDI);
$CATEGORIA = $row["CATEGORIA"];
$HORAS = $row["HORAS"];
$NIVEL = $row["NIVEL"];
$FECHAOLD = $row["FECHAOLD"];

if($anual <= '2024')
{
	
if($quincena_periodo <= '10')
{
//$FECHAOLD =	"menor a 10";
$FECHAOLD =	date("d/m/Y", strtotime($FECHAOLD));
}else
{	
$FECHAOLD = $row["FECHAOLD"];
}

}
else
{
$FECHAOLD =	date("d/m/Y", strtotime($FECHAOLD));

}	
$TIPOPER = $row["TIPOPER"];
if($TIPOPER == 'B')
{
$TIPO_CONTRATO = "1 - Contrato de trabajo por tiempo indeterminado";
}else{
	
$TIPO_CONTRATO = "3 - Contrato de trabajo por tiempo determinado";
	
}

	

$ZONA = $row["ZONA"];
$SEMESTRE = $row["SEMESTRE"];
$TPLANTEL = $row["TPLANTEL"];
$TIPOSIN = $row["TIPOSIN"];
$MUTUAL = $row["MUTUAL"];
$FACORE = $row["FACORE"];
$CEDULAIMSS = $row["CEDULAIMSS"];
$longitudcedula = strlen($CEDULAIMSS);

$REGIMENPENSIONARIO = $row["REGIMENPENSIONARIO"];		


$sumasalario = $P_01 + $P_01A+$P_01B+$P_01C+$P_01D+$P_01E;


$sumapercepciones = $P_01+$P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+
$P_11+$P_12+$P_13+$P_14+$P_15+$P_16+$P_17+$P_18+$P_19+$P_20+
$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+
$P_31+$P_32+$P_33+$P_34+$P_35+$P_36+$P_37+$P_38+$P_39+$P_40+
$P_41+$P_42+P_43+$P_44+$P_45+$P_46+$P_47+
$P_01A+$P_01B+$P_01C+$P_01D+$P_01E+$P_DI+$P_C1+$P_C2+$P_MC+
$P_PG+$P_PE+$P_53+$P_54;

$sumadeducciones = $D_01+$D_02+$D_03+$D_04+$D_05+$D_06+$D_07+$D_08+$D_09+$D_10+
$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+$D_20+
$D_21+$D_22+$D_23+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+
$D_31+$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+
$D_41+$D_42+$D_43+$D_44+$D_45+$D_46+$D_47+$D_48+$D_49+$D_50+
$D_51+$D_CB+$D_01A;

$neto = round($sumapercepciones,2) - round($sumadeducciones,2);								


//1.0452 es el anterior factor de integracion
//1.0493 es el nuevo factor de integracion
$salariobase = round((($P_01+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E+$P_03)/15),2);
$salariodiariointegrado = round((($P_01+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E+$P_03)/15)*1.0493,2);


//(SUM(P_01+P_01A+P_01B+P_01C+P_01D+P_01E+P_03)/15)*1.0452 AS salariobase
//SUM(P_01+P_01A+(P_01B+P_01C+P_01D+P_01E+P_03)/15)*1.0452 AS salariodiariointegrado
//$worksheet->write($aa,0,$RFC,$format_estadisticas2);
//$worksheet->writeFormula(0, 4, "=SUM(A1,C1)");
//$worksheet->writeFormula($aa,1,"=TEXT($empleado," ."\"0000\"".")",$format_estadisticas2);
//$worksheet->writeString($aa,1,"0" + $empleado,$format_estadisticas2);

$worksheet->write($aa,0,$NOMBRECFDI,$format_estadisticas2);

if($RFCHOMOCLAVE == ""){
	
	$RFCHOMOCLAVE = $RFC;
}
$worksheet->write($aa,1,$RFCHOMOCLAVE,$format_estadisticas2);
$worksheet->write($aa,2,$CURP,$format_estadisticas2);

$worksheet->write($aa,3,'605 - Sueldos y Salarios e Ingresos Asimilados a Salarios',$format_estadisticas2);
$worksheet->write($aa,4,'',$format_estadisticas2);
$worksheet->write($aa,5,$empleado,$format_estadisticas2);

if($CEDULAIMSS ==  "")
{
	
$CEDULAIMSS = "00000000000";	
}
$worksheet->writeFormula($aa,6,"=TEXT($CEDULAIMSS," ."\"00000000000\"".")",$format_estadisticas2);
//$worksheet->write($aa,6,$CEDULAIMSS,$format_estadisticas2);
$worksheet->write($aa,7,'',$format_estadisticas2);
$worksheet->write($aa,8,'',$format_estadisticas2);
$worksheet->write($aa,9,'2 - Sueldos',$format_estadisticas2);
$worksheet->write($aa,10,$FECHAOLD,$format_estadisticas2);
$worksheet->write($aa,11,$PLANTEL,$format_estadisticas2);
$worksheet->write($aa,12,$CATEGORIA,$format_estadisticas2);

$worksheet->write($aa,13,$TIPO_CONTRATO,$format_estadisticas2);
$worksheet->write($aa,14,'4 - Quincenal',$format_estadisticas2);

if($TIPOSIN == '0')
{
	$sindicalizado = 'NO';
}else
{
	$sindicalizado = 'SI';
}
$worksheet->write($aa,15,$sindicalizado,$format_estadisticas2);
$worksheet->write($aa,16,'1 - Diurna',$format_estadisticas2);
$worksheet->write($aa,17,$salariobase,$format_estadisticas2);
$worksheet->write($aa,18,$salariodiariointegrado,$format_estadisticas2);
$worksheet->write($aa,19,'O - Ordinaria',$format_estadisticas2);
$worksheet->write($aa,20,'Pago de Nomina',$format_estadisticas2);


////////salarios
$worksheet->write($aa,21,$sumapercepciones,$format_estadisticas2); //pago valor unitario
$worksheet->write($aa,22,$sumapercepciones,$format_estadisticas2); //ConceptoImporte
$worksheet->write($aa,23,$sumadeducciones,$format_estadisticas2); // DESCUENTO
$worksheet->write($aa,24,$neto,$format_estadisticas2); //subtotal
$worksheet->write($aa,25,$neto,$format_estadisticas2);  //total
////////////fin salarios

$sqldatosperiodo = "SELECT fechapago,fechainicialpago,fechafinalpago,fechafinalantiguedad FROM periodos WHERE numeroquincena = '$quincena_periodo'";
$resPeriodo = @mysqli_query($conexionplanxper,$sqldatosperiodo) or die(mysqli_error());
while($row = mysqli_fetch_array($resPeriodo)) 
{ 
  $fechapago_per = $row["fechapago"] . $anual;
  $fechainicialpago_per = $row["fechainicialpago"] . $anual ;
  $fechafinalpago_per =  $row["fechafinalpago"] . $anual;
  $fechasemanas_per =  $anual.$row["fechafinalantiguedad"];

}
 
 
$worksheet->write($aa,26,$fechainicialpago_per,$format_estadisticas2);
$worksheet->write($aa,27,$fechafinalpago_per,$format_estadisticas2);
$worksheet->write($aa,28,$fechapago_per,$format_estadisticas2);
$worksheet->write($aa,29,'15',$format_estadisticas2);


if($anual <= '2024')
{
	
	
if($quincena_periodo <= '10')
{
        $queEmp_Semanas = "select TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%Y/%m/%d'), '$fechasemanas_per')  as antiguedadsemanas 
		from hojaicp where numeroquincena = '$QUINCENA' and rfc = '$rfcenviado' ";

}
		else
		{	
		$queEmp_Semanas = "select TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%d/%m/%Y'), '$fechasemanas_per')  as antiguedadsemanas 
		from hojaicp where numeroquincena = '$QUINCENA' and rfc = '$rfcenviado' ";

		}
}
else{
	
$queEmp_Semanas = "select TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), '$fechasemanas_per')  as antiguedadsemanas 
from hojaicp where numeroquincena = '$QUINCENA' and rfc = '$rfchomoclaveenviado'";
}
$resEmp_Semanas = @mysqli_query($conexionplanxper,$queEmp_Semanas) or die(mysqli_error());

while($row = mysqli_fetch_array($resEmp_Semanas)) 
{
		$antiguedadsemanas_per = $row["antiguedadsemanas"];

	   if($antiguedadsemanas_per == "")
	{
		
		$antiguedadsemanas_per = 1;
		
	}
	
}


////////////antiguedad
$worksheet->write($aa,30,$antiguedadsemanas_per,$format_estadisticas2);




$worksheet->write($aa,31,'GRO - Guerrero',$format_estadisticas2);
$worksheet->write($aa,32,$codigo_postal,$format_estadisticas2);
$worksheet->write($aa,33,'',$format_estadisticas2);
$worksheet->write($aa,34,'',$format_estadisticas2);

////Folio inicial
//$worksheet->write($aa,35,$folioinicial,$format_estadisticas2);

////Datos emisor
/*$worksheet->write($aa,35,$RfcEmisor,$format_estadisticas2);
$worksheet->write($aa,36,$RazonSocial,$format_estadisticas2);
$worksheet->write($aa,37,$EntidadOrigenRecurso,$format_estadisticas2);
$worksheet->write($aa,38,$RegistroPatronal,$format_estadisticas2);*/
												
$aa++;
$folioinicial++;
										
	
                                               
}

////////////////////////////////////////Comienza Hoja de percepciones/////////////////////////////////////////
$worksheet =& $workbook->addWorksheet('Percerpciones'.$quincena);
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.5);




      $format_estadisticasper =& $workbook->addFormat();
	  $format_estadisticasper->setSize(11);
      $format_estadisticasper->setFontFamily('Calibri');
  
      $format_estadisticas2per =& $workbook->addFormat();
	  $format_estadisticas2per ->setSize(11);
	  $format_estadisticas2per->setFontFamily('Calibri');
	  
	  $format_estadisticastxtper =& $workbook->addFormat();
	  $format_estadisticastxtper ->setSize(11);
	  $format_estadisticastxtper->setFontFamily('Calibri');
	  
	  
	  $worksheet->write($filauno,0,'#Empleado',$format_estadisticasper);
	  
	   $filaper = 1;
	   for($ip = 1;$ip<=20;$ip++)
	   {
       $worksheet->write($filauno,$filaper,'PercepcionTipoPercepcion'.$ip,$format_estadisticasper);
	   $worksheet->write($filauno,$filaper+1,'PercepcionClave'.$ip,$format_estadisticasper);
       $worksheet->write($filauno,$filaper+2,'PercepcionConcepto'.$ip,$format_estadisticasper);
       $worksheet->write($filauno,$filaper+3,'PercepcionImporteGravado'.$ip,$format_estadisticasper);
	   $worksheet->write($filauno,$filaper+4,'PercepcionImporteExento'.$ip,$format_estadisticasper);
       $filaper = $filaper + 5;

	   }
	   $bb=2;
	   $cc=0;
	   while($row = mysqli_fetch_array($resEmpper)) 
       {
		    $P_01 = $row["P_01"];
			$P_02 = $row["P_02"];$P_03 = $row["P_03"];$P_04 = $row["P_04"];$P_05 = $row["P_05"];$P_06 = $row["P_06"];$P_07 = $row["P_07"];$P_08 = $row["P_08"];$P_09 = $row["P_09"];$P_10 = $row["P_10"];
			$P_11 = $row["P_11"];$P_12 = $row["P_12"];$P_13 = $row["P_13"];$P_14 = $row["P_14"];$P_15 = $row["P_15"];$P_16 = $row["P_16"];$P_17 = $row["P_17"];$P_18 = $row["P_18"];$P_19 = $row["P_19"];$P_20 = $row["P_20"];
			$P_21 = $row["P_21"];$P_22 = $row["P_22"];$P_23 = $row["P_23"];$P_24 = $row["P_24"];$P_25 = $row["P_25"];$P_26 = $row["P_26"];$P_27 = $row["P_27"];$P_28 = $row["P_28"];$P_29 = $row["P_29"];$P_30 = $row["P_30"];
			$P_31 = $row["P_31"];$P_32 = $row["P_32"];$P_33 = $row["P_33"];$P_34= $row["P_34"];$P_35 = $row["P_35"];$P_36 = $row["P_36"];$P_37 = $row["P_37"];$P_38 = $row["P_38"];$P_39 = $row["P_39"];$P_40 = $row["P_40"];
			$P_41= $row["P_41"];$P_42= $row["P_42"];$P_43= $row["P_43"];$P_44= $row["P_44"];$P_45= $row["P_45"];$P_46= $row["P_46"];$P_47= $row["P_47"];
			$P_01A= $row["P_01A"];$P_01B= $row["P_01B"];$P_01C= $row["P_01C"];$P_01D= $row["P_01D"];$P_01E= $row["P_01E"];
			$P_DI = $row["P_DI"];$P_C1 = $row["P_C1"];$P_C2 = $row["P_C2"];$P_MC = $row["P_MC"];$P_PG = $row["P_PG"];$P_PE = $row["P_PE"];$P_53 = $row["P_53"];$P_54 = $row["P_54"];
		    $empleadoper = $row["empleado"];
			
			
			
			//$array_cant_mat = array($P_01);
			
			/*$array_cant_mat = array($P_01,$P_02,$P_03,$P_04,$P_05,$P_06,$P_07,$P_08,$P_09,$P_10,
             $P_11,$P_12,$P_13,$P_14,$P_15,$P_16,$P_17,$P_18,$P_19,$P_20,$P_21,$P_22,$P_23,$P_24,
            $P_25,$P_26,$P_27,$P_28,$P_29,$P_30,$P_31,$P_32,$P_33,$P_34,$P_35,$P_36,$P_37,$P_38,
            $P_39,$P_40,$P_41,$P_42,$P_43,$P_44,$P_45,$P_46,$P_47,$P_01A,$P_01B,$P_01C,$P_01D,$P_01E,
            $P_DI,$P_C1,$P_C2,$P_MC,$P_PG,$P_PE);*/
			
			$array_cant_mat = array("P_01"=>$P_01,"P_02"=>$P_02,"P_03"=>$P_03,"P_04"=>$P_04,"P_05"=>$P_05,"P_06"=>$P_06,"P_07"=>$P_07,"P_08"=>$P_08,"P_09"=>$P_09,"P_10"=>$P_10,
			"P_11"=>$P_11,"P_12"=>$P_12,"P_13"=>$P_13,"P_14"=>$P_14,"P_15"=>$P_15,"P_16"=>$P_16,"P_17"=>$P_17,"P_18"=>$P_18,"P_19"=>$P_19,"P_20"=>$P_20,"P_21"=>$P_21,"P_22"=>$P_22,"P_23"=>$P_23,"P_24"=>$P_24,"P_25"=>$P_25,
			"P_26"=>$P_26,"P_27"=>$P_27,"P_28"=>$P_28,"P_29"=>$P_29,"P_30"=>$P_30,"P_31"=>$P_31,"P_32"=>$P_32,"P_33"=>$P_33,"P_34"=>$P_34,"P_35"=>$P_35,"P_36"=>$P_36,"P_37"=>$P_37,"P_38"=>$P_38,"P_39"=>$P_39,
			"P_40"=>$P_40,"P_41"=>$P_41,"P_42"=>$P_42,"P_43"=>$P_43,"P_44"=>$P_44,"P_45"=>$P_45,"P_46"=>$P_46,"P_47"=>$P_47,"P_01A"=>$P_01A,"P_01B"=>$P_01B,"P_01C"=>$P_01C,"P_01D"=>$P_01D,
			"P_01E"=>$P_01E,"P_DI"=>$P_DI,"P_C1"=>$P_C1,"P_C2"=>$P_C2,"P_MC"=>$P_MC,"P_PG"=>$P_PG,"P_PE"=>$P_PE,"P_53"=>$P_53,"P_54"=>$P_54);
			
				
			
			$worksheet->write($bb,0,$empleadoper,$format_estadisticas2per);
			//$newarr = array_filter($array_cant_mat);
		    $newarr = array_filter($array_cant_mat);
			foreach ($newarr as $array_key => $array_item) {
			  if ($newarr[$array_key] == 0) {
				unset($newarr[$array_key]);
			  }
			}
			
		   $cc = 1;
		   foreach ($newarr as $v => $cve) {
		   
		   $sqlConceptos = "SELECT * FROM conceptos WHERE Concepto = '$v'";
		   $resConceptos = @mysqli_query($conexionplanxper,$sqlConceptos) or die(mysqli_error());
		   while($rowConceptos = mysqli_fetch_array($resConceptos)) 
		   {
			 $descripcionConcepto = $rowConceptos["Descripcion"];
			 $CatalogoConcepto = $rowConceptos["Catalogo"];
			 $Gravado = $rowConceptos["Gravado"];

			 
		   }
		  				
		   $worksheet->write($bb,$cc,$CatalogoConcepto,$format_estadisticas2per);
		   $worksheet->write($bb,$cc+1,$v,$format_estadisticas2per);
		   $worksheet->write($bb,$cc+2,$descripcionConcepto,$format_estadisticas2per);
		   if($Gravado == 1){
		   $worksheet->write($bb,$cc+3,$cve,$format_estadisticas2per);
		   $worksheet->write($bb,$cc+4,0,$format_estadisticas2per);
		    }else{
		   $worksheet->write($bb,$cc+3,0,$format_estadisticas2per);
		   $worksheet->write($bb,$cc+4,$cve,$format_estadisticas2per);
		  	
			}
		  	
		   $cc = $cc+5;	   
		   }
		
          
           $bb++;
	   } 
	  
       //PercepcionTipoPercepcion1	PercepcionClave1	PercepcionConcepto1	PercepcionImporteGravado1	PercepcionImporteExento1
       ///////////////////////////////////////////////////////TERMINA HOJA PERCEPCIONES
	   
	   ////////////////////////////////COMIENZA HOJA DE DEDUCCIONES
				  $worksheet =& $workbook->addWorksheet('Deducciones'.$quincena);
		  $worksheet->setLandScape();
  		  $worksheet->setMarginLeft(0.5);

		  $format_estadisticasded =& $workbook->addFormat();
		  $format_estadisticasded->setSize(11);
		  $format_estadisticasded->setFontFamily('Calibri');
	  
		  $format_estadisticas2ded =& $workbook->addFormat();
		  $format_estadisticas2ded ->setSize(11);
		  $format_estadisticas2ded->setFontFamily('Calibri');
		  
		  $format_estadisticastxtded =& $workbook->addFormat();
		  $format_estadisticastxtded ->setSize(11);
		  $format_estadisticastxtded->setFontFamily('Calibri');
		  
		  $worksheet->write($filauno,0,'#Empleado',$format_estadisticasded);

		  
		   $filaded = 1;
		   for($id = 1;$id<=20;$id++)
		   {
		   $worksheet->write($filauno,$filaded,'DeduccionTipoDeduccion'.$id,$format_estadisticasded);
		   $worksheet->write($filauno,$filaded+1,'DeduccionClave'.$id,$format_estadisticasded);
		   $worksheet->write($filauno,$filaded+2,'DeduccionConcepto'.$id,$format_estadisticasded);
		   $worksheet->write($filauno,$filaded+3,'DeduccionImporte'.$id,$format_estadisticasded);
		   //$worksheet->write($filauno,$filaded+4,'PercepcionImporteExento'.$id,$format_estadisticasper);
		   $filaded = $filaded + 4;

		   }
		   
		   $filadeducciones=2;
	       $xz=0;
		   while($row = mysqli_fetch_array($resEmpdeduc)) 
		   {
		   
		   $D_01 = $row["D_01"];$D_02 = $row["D_02"];$D_03 = $row["D_03"];$D_04 = $row["D_04"];$D_05 = $row["D_05"];$D_06 = $row["D_06"];$D_07 = $row["D_07"];$D_08 = $row["D_08"];$D_09 = $row["D_09"];$D_10 = $row["D_10"];
           $D_11 = $row["D_11"];$D_12 = $row["D_12"];$D_13 = $row["D_13"];$D_14 = $row["D_14"];$D_15 = $row["D_15"];$D_16 = $row["D_16"];$D_17 = $row["D_17"];$D_18 = $row["D_18"];$D_19 = $row["D_19"];$D_20 = $row["D_20"];
           $D_21 = $row["D_21"];$D_22 = $row["D_22"];$D_23 = $row["D_23"];$D_24 = $row["D_24"];$D_25 = $row["D_25"];$D_26 = $row["D_26"];$D_27 = $row["D_27"];$D_28 = $row["D_28"];$D_29 = $row["D_29"];$D_30 = $row["D_30"];
           $D_31 = $row["D_31"];$D_32 = $row["D_32"];$D_33 = $row["D_33"];$D_34 = $row["D_34"];$D_35 = $row["D_35"];$D_36 = $row["D_36"];$D_37 = $row["D_37"];$D_38 = $row["D_38"];$D_39 = $row["D_39"];$D_40 = $row["D_40"];
		   $D_41 = $row["D_41"];$D_42 = $row["D_42"];$D_43 = $row["D_43"];$D_44 = $row["D_44"];$D_45 = $row["D_45"];$D_46 = $row["D_46"];$D_47 = $row["D_47"];$D_48 = $row["D_48"];$D_49 = $row["D_49"];$D_50 = $row["D_50"];
		   $D_51 = $row["D_51"];$D_CB = $row["D_CB"];$D_01A= $row["D_01A"];
		   $empleadoper = $row["empleado"];
		   
		   //$array_cant_mat_deducciones = array($D_01,$D_02,$D_03,$D_04,$D_05,$D_06,$D_07,$D_08,$D_09,$D_10,$D_11,$D_12,$D_13,$D_14,$D_15,$D_16,$D_17,$D_18,$D_19,$D_20,$D_21,$D_22,$D_23,$D_24,$D_25,$D_26,$D_27,$D_28,$D_29,$D_30,$D_31,
            //                      $D_32,$D_33,$D_34,$D_35,$D_36,$D_37,$D_38,$D_39,$D_40,$$D_42,$D_43,$D_44,$D_45,$D_46,$D_47,$D_48,$D_49,$D_50,$$D_CB,$D_01A);
			
				$array_cant_mat_deducciones = array("D_01"=>$D_01,"D_02"=>$D_02,"D_03"=>$D_03,"D_04"=>$D_04,"D_05"=>$D_05,"D_06"=>$D_06,"D_07"=>$D_07,"D_08"=>$D_08,"D_09"=>$D_09,"D_10"=>$D_10,"D_11"=>$D_11,"D_12"=>$D_12,
                                 "D_13"=>$D_13,"D_14"=>$D_14,"D_15"=>$D_15,"D_16"=>$D_16,"D_17"=>$D_17,"D_18"=>$D_18,"D_19"=>$D_19,"D_20"=>$D_20,"D_21"=>$D_21,"D_22"=>$D_22,"D_23"=>$D_23,"D_24"=>$D_24,"D_25"=>$D_25,
                                 "D_26"=>$D_26,"D_27"=>$D_27,"D_28"=>$D_28,"D_29"=>$D_29,"D_30"=>$D_30,"D_31"=>$D_31,"D_32"=>$D_32,"D_33"=>$D_33,"D_34"=>$D_34,"D_35"=>$D_35,"D_36"=>$D_36,"D_37"=>$D_37,"D_38"=>$D_38,
                                 "D_39"=>$D_39,"D_40"=>$D_40,"D_41"=>$D_41,"D_42"=>$D_42,"D_43"=>$D_43,"D_44"=>$D_44,"D_45"=>$D_45,"D_46"=>$D_46,"D_47"=>$D_47,"D_48"=>$D_48,"D_49"=>$D_49,"D_50"=>$D_50,"D_51"=>$D_51,
                                 "D_CB"=>$D_CB,"D_01A"=>$D_01A);
		
			$worksheet->write($filadeducciones,0,$empleadoper,$format_estadisticas2ded);
			
		    $newarrdeducciones = array_filter($array_cant_mat_deducciones);
			foreach ($newarrdeducciones as $array_key => $array_item) {
			  if ($newarrdeducciones[$array_key] == 0) {
				unset($newarrdeducciones[$array_key]);
			  }
			}
			
			
			$columnadeducciones = 1;
		   foreach ($newarrdeducciones as $v => $cve) {
			   
			   
		   $sqlConceptos = "SELECT * FROM conceptos WHERE Concepto = '$v'";
		   $resConceptos = @mysqli_query($conexionplanxper,$sqlConceptos) or die(mysqli_error());
		   while($rowConceptos = mysqli_fetch_array($resConceptos)) 
		   {
			 $descripcionConcepto = $rowConceptos["Descripcion"];
			 $CatalogoConcepto = $rowConceptos["Catalogo"];

			 
		   }
				
		   $worksheet->write($filadeducciones,$columnadeducciones,$CatalogoConcepto,$format_estadisticas2ded);
		   $worksheet->write($filadeducciones,$columnadeducciones+1,$v,$format_estadisticas2ded);
		   $worksheet->write($filadeducciones,$columnadeducciones+2,$descripcionConcepto,$format_estadisticas2ded);
		   $worksheet->write($filadeducciones,$columnadeducciones+3,$cve,$format_estadisticas2ded);
		   //$worksheet->write($filadeducciones,$columnadeducciones+4,'PercepcionImporteExento1',$format_estadisticas2ded);
			
		   $columnadeducciones = $columnadeducciones+4;	   
		   }
		
          
           $filadeducciones++;
	   }
			


					
// We still need to explicitly close the workbook
$workbook->close();


?> 

