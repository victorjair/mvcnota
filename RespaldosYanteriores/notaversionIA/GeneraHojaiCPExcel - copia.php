<?php
//ob_start();
//error_reporting (0);
//set_time_limit(0);

$numero = $_POST["numero"];
$anual  = $_POST["anual"];
$quincena = $anual . $numero; 
$anoprueba = date("Y");
//$link = mysql_connect("localhost", "root","");
include('configdatababase.php');

$queEmp = "select * from hojaicp where numeroquincena = '$quincena' ";
 ///////////////////////// NO CONTEMPLA CANCELADOS

$resEmp = @mysql_query($queEmp,$conexion) or die(mysql_error());

//$totEmp = mysql_num_rows($resEmp);

//$numfilas = mysql_affected_rows();        						
	
		
		
	


///////////////////////////////<br />
//////////////
///////////////////////////////////
/////////////////////uno
require_once 'Spreadsheet/Excel/Writer.php';
//$reportenombre = "$numero"."ReporteTrimestral"."$anoprueba".".xls";
$reportenombre = "HojaiCP".$quincena;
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
    

////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////FIN DE HOJA///////////////////////////////////////////////////////////////////

$worksheet =& $workbook->addWorksheet('HojaiCP'.$quincena);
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
	  
	  //$format_estadisticastxt->setDataType(PHPExcel_Cell_DataType::TYPE_STRING);
	
       $filauno=1;

	   
	   $worksheet->write($filauno,0,'RFC',$format_estadisticas);
       $worksheet->write($filauno,1,'empleado',$format_estadisticas);
       $worksheet->write($filauno,2,'periodo',$format_estadisticas);
       $worksheet->write($filauno,3,'clavemvto',$format_estadisticas);
	   $worksheet->write($filauno,4,'P_01',$format_estadisticas);
	   $worksheet->write($filauno,5,'P_02',$format_estadisticas);
	   $worksheet->write($filauno,6,'P_03',$format_estadisticas);
	   $worksheet->write($filauno,7,'P_04',$format_estadisticas);
	   $worksheet->write($filauno,8,'P_05',$format_estadisticas);
	   $worksheet->write($filauno,9,'P_06',$format_estadisticas);
	   $worksheet->write($filauno,10,'P_07',$format_estadisticas);
	   $worksheet->write($filauno,11,'P_08',$format_estadisticas);
       $worksheet->write($filauno,12,'P_09',$format_estadisticas);
	   $worksheet->write($filauno,13,'P_10',$format_estadisticas);
       $worksheet->write($filauno,14,'P_11',$format_estadisticas);
       $worksheet->write($filauno,15,'P_12',$format_estadisticas);
       $worksheet->write($filauno,16,'P_13',$format_estadisticas);
	   $worksheet->write($filauno,17,'P_14',$format_estadisticas);
	   $worksheet->write($filauno,18,'P_15',$format_estadisticas);
	   $worksheet->write($filauno,19,'P_16',$format_estadisticas);
	   $worksheet->write($filauno,20,'P_17',$format_estadisticas);
	   $worksheet->write($filauno,21,'P_18',$format_estadisticas);
	   $worksheet->write($filauno,22,'P_19',$format_estadisticas);
	   $worksheet->write($filauno,23,'P_20',$format_estadisticas);
	   $worksheet->write($filauno,24,'P_21',$format_estadisticas);
       $worksheet->write($filauno,25,'P_22',$format_estadisticas);
	 
	
       $worksheet->write($filauno,26,'P_23',$format_estadisticas);
       $worksheet->write($filauno,27,'P_24',$format_estadisticas);
       $worksheet->write($filauno,28,'P_25',$format_estadisticas);
       $worksheet->write($filauno,29,'P_26',$format_estadisticas);
	   $worksheet->write($filauno,30,'P_27',$format_estadisticas);
	   $worksheet->write($filauno,31,'P_28',$format_estadisticas);
	   $worksheet->write($filauno,32,'P_29',$format_estadisticas);
	   $worksheet->write($filauno,33,'D_01',$format_estadisticas);
	   $worksheet->write($filauno,34,'D_10',$format_estadisticas);
	   $worksheet->write($filauno,35,'P_32',$format_estadisticas);
       $worksheet->write($filauno,36,'P_33',$format_estadisticas);
       $worksheet->write($filauno,37,'D_CB',$format_estadisticas);
	   $worksheet->write($filauno,38,'D_02',$format_estadisticas);
	   $worksheet->write($filauno,39,'D_03',$format_estadisticas);
	   $worksheet->write($filauno,40,'D_04',$format_estadisticas);
	   $worksheet->write($filauno,41,'D_05',$format_estadisticas);
	   $worksheet->write($filauno,42,'D_06',$format_estadisticas);
	   $worksheet->write($filauno,43,'D_07',$format_estadisticas);
       $worksheet->write($filauno,44,'D_08',$format_estadisticas);
	  $worksheet->write($filauno,45,'D_09',$format_estadisticas);
      $worksheet->write($filauno,46,'D_11',$format_estadisticas);
	  $worksheet->write($filauno,47,'D_12',$format_estadisticas);
       $worksheet->write($filauno,48,'D_13',$format_estadisticas);
       $worksheet->write($filauno,49,'D_14',$format_estadisticas);
       $worksheet->write($filauno,50,'D_15',$format_estadisticas);
	   $worksheet->write($filauno,51,'D_16',$format_estadisticas);
	   $worksheet->write($filauno,52,'D_17',$format_estadisticas);
	   $worksheet->write($filauno,53,'D_18',$format_estadisticas);
	   $worksheet->write($filauno,54,'D_19',$format_estadisticas);
	   $worksheet->write($filauno,55,'D_20',$format_estadisticas);
	   $worksheet->write($filauno,56,'D_21',$format_estadisticas);
	   $worksheet->write($filauno,57,'D_22',$format_estadisticas);
	   $worksheet->write($filauno,58,'D_23',$format_estadisticas);
       $worksheet->write($filauno,59,'D_24',$format_estadisticas);
	   $worksheet->write($filauno,60,'D_25',$format_estadisticas);
       $worksheet->write($filauno,61,'D_26',$format_estadisticas);
       $worksheet->write($filauno,62,'D_27',$format_estadisticas);
       $worksheet->write($filauno,63,'D_28',$format_estadisticas);
	   $worksheet->write($filauno,64,'P_PG',$format_estadisticas);
	   $worksheet->write($filauno,65,'P_PE',$format_estadisticas);
	   $worksheet->write($filauno,66,'P_36',$format_estadisticas);
	   $worksheet->write($filauno,67,'D_29',$format_estadisticas);
	   $worksheet->write($filauno,68,'P_37',$format_estadisticas);
	   $worksheet->write($filauno,69,'D_30',$format_estadisticas);
	   $worksheet->write($filauno,70,'D_31',$format_estadisticas);
       $worksheet->write($filauno,71,'P_35',$format_estadisticas);
	   $worksheet->write($filauno,72,'P_38',$format_estadisticas);
       $worksheet->write($filauno,73,'P_39',$format_estadisticas);
       $worksheet->write($filauno,74,'D_32',$format_estadisticas);
       $worksheet->write($filauno,75,'D_33',$format_estadisticas);
	   $worksheet->write($filauno,76,'D_34',$format_estadisticas);
	

	   $worksheet->write($filauno,77,'D_35',$format_estadisticas);
	   $worksheet->write($filauno,78,'P_40',$format_estadisticas);
	   $worksheet->write($filauno,79,'D_36',$format_estadisticas);
	   $worksheet->write($filauno,80,'D_37',$format_estadisticas);
	   $worksheet->write($filauno,81,'P_01A',$format_estadisticas);
	   $worksheet->write($filauno,82,'P_01B',$format_estadisticas);
	   $worksheet->write($filauno,83,'P_01C',$format_estadisticas);
       $worksheet->write($filauno,84,'P_01D',$format_estadisticas);
	  $worksheet->write($filauno,85,'P_34',$format_estadisticas);
       $worksheet->write($filauno,86,'D_38',$format_estadisticas);
       $worksheet->write($filauno,87,'P_41',$format_estadisticas);
	   $worksheet->write($filauno,88,'P_42',$format_estadisticas);
	   $worksheet->write($filauno,89,'P_43',$format_estadisticas);
	   $worksheet->write($filauno,90,'P_44',$format_estadisticas);
	   $worksheet->write($filauno,91,'P_45',$format_estadisticas);
	   $worksheet->write($filauno,92,'P_46',$format_estadisticas);
	   $worksheet->write($filauno,93,'P_47',$format_estadisticas);
	   $worksheet->write($filauno,94,'D_39',$format_estadisticas);
	   $worksheet->write($filauno,95,'D_40',$format_estadisticas);
       $worksheet->write($filauno,96,'D_41',$format_estadisticas);
	  
	   
	   
	   $worksheet->write($filauno,97,'D_42',$format_estadisticas);
       $worksheet->write($filauno,98,'D_01A',$format_estadisticas);
       $worksheet->write($filauno,99,'D_43',$format_estadisticas);
       $worksheet->write($filauno,100,'D_44',$format_estadisticas);
	   $worksheet->write($filauno,101,'D_45',$format_estadisticas);
	   $worksheet->write($filauno,102,'D_46',$format_estadisticas);
       $worksheet->write($filauno,103,'D_47',$format_estadisticas);
       $worksheet->write($filauno,104,'D_48',$format_estadisticas);
       $worksheet->write($filauno,105,'D_49',$format_estadisticas);
       $worksheet->write($filauno,106,'D_50',$format_estadisticas);
	   $worksheet->write($filauno,107,'D_51',$format_estadisticas);
	   
	   $worksheet->write($filauno,108,'P_53',$format_estadisticas);
	   $worksheet->write($filauno,109,'P_54',$format_estadisticas);
	   
	   
   	   $worksheet->write($filauno,110,'TIPO',$format_estadisticas);
       $worksheet->write($filauno,111,'QUINCENA',$format_estadisticas);
	   $worksheet->write($filauno,112,'LAPSO',$format_estadisticas);
	   $worksheet->write($filauno,113,'PLANTEL',$format_estadisticas);
	   $worksheet->write($filauno,114,'NOPUESTO',$format_estadisticas);
	   $worksheet->write($filauno,115,'LEIDO',$format_estadisticas);
	   $worksheet->write($filauno,116,'NOMBRE',$format_estadisticas);
	   $worksheet->write($filauno,117,'CATEGORIA',$format_estadisticas);
       $worksheet->write($filauno,118,'HORAS',$format_estadisticas);
	   $worksheet->write($filauno,119,'NIVEL',$format_estadisticas);
       $worksheet->write($filauno,120,'FECHAOLD',$format_estadisticas);
       $worksheet->write($filauno,121,'TIPOPER',$format_estadisticas);
       $worksheet->write($filauno,122,'ZONA',$format_estadisticas);
	   $worksheet->write($filauno,123,'SEMESTRE',$format_estadisticas);
	   $worksheet->write($filauno,124,'TPLANTEL',$format_estadisticas);
	   $worksheet->write($filauno,125,'TIPOSIN',$format_estadisticas);
	   $worksheet->write($filauno,126,'MUTUAL',$format_estadisticas);
	   $worksheet->write($filauno,127,'FACORE',$format_estadisticas);
	  // $worksheet->write($filauno,126,'CEDULAIMSS',$format_estadisticas);
	  // $worksheet->write($filauno,127,'REGIMENPENSIONARIO',$format_estadisticas);
	 
	 


$aa=2;
while($row = mysql_fetch_array($resEmp)) 
{ 


$RFC = $row["RFC"];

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
$D_01 = $row["D_01"];
$D_10 = $row["D_10"];
$P_DI = $row["P_DI"];
$P_C1 = $row["P_C1"];
$P_C2 = $row["P_C2"];
$P_31 = $row["P_31"];
$P_32 = $row["P_32"];
$P_33 = $row["P_33"];
$D_CB = $row["D_CB"];
$D_02 = $row["D_02"];
$D_03 = $row["D_03"];
$D_04 = $row["D_04"];
$D_05 = $row["D_05"];
$D_06 = $row["D_06"];
$D_07 = $row["D_07"];
$D_08 = $row["D_08"];
$D_09 = $row["D_09"];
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
$P_MC = $row["P_MC"];
$P_PG = $row["P_PG"];
$P_PE = $row["P_PE"];
$P_36 = $row["P_36"];
$D_29 = $row["D_29"];
$P_37 = $row["P_37"];
$D_30 = $row["D_30"];
$D_31 = $row["D_31"];
$P_35 = $row["P_35"];
$P_38 = $row["P_38"];
$P_39 = $row["P_39"];
$D_32 = $row["D_32"];
$D_33 = $row["D_33"];
$D_34 = $row["D_34"];
$D_35 = $row["D_35"];
$P_40 = $row["P_40"];
$D_36 = $row["D_36"];
$D_37 = $row["D_37"];
$P_01A= $row["P_01A"];
$P_01B= $row["P_01B"];
$P_01C= $row["P_01C"];
$P_01D= $row["P_01D"];
$P_01E= $row["P_01E"];
$P_34= $row["P_34"];
$D_38= $row["D_38"];
$P_41= $row["P_41"];
$P_42= $row["P_42"];
$P_43= $row["P_43"];
$P_44= $row["P_44"];
$P_45= $row["P_45"];
$P_46= $row["P_46"];
$P_47= $row["P_47"];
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



$P_53= $row["P_53"];
$P_54= $row["P_54"];


$D_01A= $row["D_01A"];
$TIPO = $row["TIPO"];
$QUINCENA = $row["QUINCENA"];
$LAPSO = $row["LAPSO"];
$PLANTEL = $row["PLANTEL"];
$longitudplantel = strlen($PLANTEL);

$NOPUESTO = $row["NOPUESTO"];
$LEIDO = $row["LEIDO"];
$AP_PAT = $row["AP_PAT"];
$AP_MAT = $row["AP_MAT"];
$NOMBRE = $row["NOMBRE"];
$CATEGORIA = $row["CATEGORIA"];
$HORAS = $row["HORAS"];
$NIVEL = $row["NIVEL"];
$FECHAOLD = $row["FECHAOLD"];
$TIPOPER = $row["TIPOPER"];
$ZONA = $row["ZONA"];
$SEMESTRE = $row["SEMESTRE"];
$TPLANTEL = $row["TPLANTEL"];
$TIPOSIN = $row["TIPOSIN"];
$MUTUAL = $row["MUTUAL"];
$FACORE = $row["FACORE"];
$CEDULAIMSS = $row["CEDULAIMSS"];
$longitudcedula = strlen($CEDULAIMSS);

$REGIMENPENSIONARIO = $row["REGIMENPENSIONARIO"];										








$worksheet->write($aa,0,$RFC,$format_estadisticas2);


//$worksheet->writeFormula(0, 4, "=SUM(A1,C1)");
$worksheet->writeFormula($aa,1,"=TEXT($empleado," ."\"0000\"".")",$format_estadisticas2);
//$worksheet->writeString($aa,1,"0" + $empleado,$format_estadisticas2);

$worksheet->write($aa,2,$periodo,$format_estadisticas2);
$worksheet->write($aa,3,$clavemvto,$format_estadisticas2);
$worksheet->write($aa,4,$P_01,$format_estadisticas2);
$worksheet->write($aa,5,$P_02,$format_estadisticas2);
$worksheet->write($aa,6,$P_03,$format_estadisticas2);
$worksheet->write($aa,7,$P_04,$format_estadisticas2);
$worksheet->write($aa,8,$P_05,$format_estadisticas2);
$worksheet->write($aa,9,$P_06,$format_estadisticas2);
$worksheet->write($aa,10,$P_07,$format_estadisticas2);
$worksheet->write($aa,11,$P_08,$format_estadisticas2);
$worksheet->write($aa,12,$P_09,$format_estadisticas2);



$worksheet->write($aa,13,$P_10,$format_estadisticas2);
$worksheet->write($aa,14,$P_11,$format_estadisticas2);
$worksheet->write($aa,15,$P_12,$format_estadisticas2);
$worksheet->write($aa,16,$P_13,$format_estadisticas2);
$worksheet->write($aa,17,$P_14,$format_estadisticas2);
$worksheet->write($aa,18,$P_15,$format_estadisticas2);
$worksheet->write($aa,19,$P_16,$format_estadisticas2);
$worksheet->write($aa,20,$P_17,$format_estadisticas2);
$worksheet->write($aa,21,$P_18,$format_estadisticas2);
$worksheet->write($aa,22,$P_19,$format_estadisticas2);
$worksheet->write($aa,23,$P_20,$format_estadisticas2);
$worksheet->write($aa,24,$P_21,$format_estadisticas2);
$worksheet->write($aa,25,$P_22,$format_estadisticas2);




$worksheet->write($aa,26,$P_23,$format_estadisticas2);
$worksheet->write($aa,27,$P_24,$format_estadisticas2);
$worksheet->write($aa,28,$P_25,$format_estadisticas2);
$worksheet->write($aa,29,$P_26,$format_estadisticas2);
$worksheet->write($aa,30,$P_27,$format_estadisticas2);
$worksheet->write($aa,31,$P_28,$format_estadisticas2);
$worksheet->write($aa,32,$P_29,$format_estadisticas2);
//$worksheet->write($aa,33,$P_30,$format_estadisticas2);
$worksheet->write($aa,33,$D_01,$format_estadisticas2);
$worksheet->write($aa,34,$D_10,$format_estadisticas2);
//$worksheet->write($aa,36,$P_DI,$format_estadisticas2);
//$worksheet->write($aa,37,$P_C1,$format_estadisticas2);
//$worksheet->write($aa,38,$P_C2,$format_estadisticas2);



//$worksheet->write($aa,39,$P_31,$format_estadisticas2);
$worksheet->write($aa,35,$P_32,$format_estadisticas2);
$worksheet->write($aa,36,$P_33,$format_estadisticas2);
$worksheet->write($aa,37,$D_CB,$format_estadisticas2);
$worksheet->write($aa,38,$D_02,$format_estadisticas2);
$worksheet->write($aa,39,$D_03,$format_estadisticas2);
$worksheet->write($aa,40,$D_04,$format_estadisticas2);
$worksheet->write($aa,41,$D_05,$format_estadisticas2);
$worksheet->write($aa,42,$D_06,$format_estadisticas2);
$worksheet->write($aa,43,$D_07,$format_estadisticas2);
$worksheet->write($aa,44,$D_08,$format_estadisticas2);
$worksheet->write($aa,45,$D_09,$format_estadisticas2);
$worksheet->write($aa,46,$D_11,$format_estadisticas2);




$worksheet->write($aa,47,$D_12,$format_estadisticas2);
$worksheet->write($aa,48,$D_13,$format_estadisticas2);
$worksheet->write($aa,49,$D_14,$format_estadisticas2);
$worksheet->write($aa,50,$D_15,$format_estadisticas2);
$worksheet->write($aa,51,$D_16,$format_estadisticas2);
$worksheet->write($aa,52,$D_17,$format_estadisticas2);
$worksheet->write($aa,53,$D_18,$format_estadisticas2);
$worksheet->write($aa,54,$D_19,$format_estadisticas2);
$worksheet->write($aa,55,$D_20,$format_estadisticas2);
$worksheet->write($aa,56,$D_21,$format_estadisticas2);
$worksheet->write($aa,57,$D_22,$format_estadisticas2);
$worksheet->write($aa,58,$D_23,$format_estadisticas2);
$worksheet->write($aa,59,$D_24,$format_estadisticas2);



$worksheet->write($aa,60,$D_25,$format_estadisticas2);
$worksheet->write($aa,61,$D_26,$format_estadisticas2);
$worksheet->write($aa,62,$D_27,$format_estadisticas2);
$worksheet->write($aa,63,$D_28,$format_estadisticas2);
//$worksheet->write($aa,69,$P_MC,$format_estadisticas2);
$worksheet->write($aa,64,$P_PG,$format_estadisticas2);
$worksheet->write($aa,65,$P_PE,$format_estadisticas2);
$worksheet->write($aa,66,$P_36,$format_estadisticas2);
$worksheet->write($aa,67,$D_29,$format_estadisticas2);
$worksheet->write($aa,68,$P_37,$format_estadisticas2);
$worksheet->write($aa,69,$D_30,$format_estadisticas2);
$worksheet->write($aa,70,$D_31,$format_estadisticas2);
$worksheet->write($aa,71,$P_35,$format_estadisticas2);




$worksheet->write($aa,72,$P_38,$format_estadisticas2);
$worksheet->write($aa,73,$P_39,$format_estadisticas2);
$worksheet->write($aa,74,$D_32,$format_estadisticas2);
$worksheet->write($aa,75,$D_33,$format_estadisticas2);
$worksheet->write($aa,76,$D_34,$format_estadisticas2);
$worksheet->write($aa,77,$D_35,$format_estadisticas2);
$worksheet->write($aa,78,$P_40,$format_estadisticas2);
$worksheet->write($aa,79,$D_36,$format_estadisticas2);
$worksheet->write($aa,80,$D_37,$format_estadisticas2);
$worksheet->write($aa,81,$P_01A,$format_estadisticas2);
$worksheet->write($aa,82,$P_01B,$format_estadisticas2);
$worksheet->write($aa,83,$P_01C,$format_estadisticas2);
$worksheet->write($aa,84,$P_01D,$format_estadisticas2);



//$worksheet->write($aa,91,$P_01E,$format_estadisticas2);
$worksheet->write($aa,85,$P_34,$format_estadisticas2);
$worksheet->write($aa,86,$D_38,$format_estadisticas2);
$worksheet->write($aa,87,$P_41,$format_estadisticas2);
$worksheet->write($aa,88,$P_42,$format_estadisticas2);
$worksheet->write($aa,89,$P_43,$format_estadisticas2);
$worksheet->write($aa,90,$P_44,$format_estadisticas2);
$worksheet->write($aa,91,$P_45,$format_estadisticas2);
$worksheet->write($aa,92,$P_46,$format_estadisticas2);
$worksheet->write($aa,93,$P_47,$format_estadisticas2);
$worksheet->write($aa,94,$D_39,$format_estadisticas2);
$worksheet->write($aa,95,$D_40,$format_estadisticas2);
$worksheet->write($aa,96,$D_41,$format_estadisticas2);



$worksheet->write($aa,97,$D_42,$format_estadisticas2);
$worksheet->write($aa,98,$D_01A,$format_estadisticas2);

$worksheet->write($aa,99,$D_43,$format_estadisticas2);
$worksheet->write($aa,100,$D_44,$format_estadisticas2);
$worksheet->write($aa,101,$D_45,$format_estadisticas2);
$worksheet->write($aa,102,$D_46,$format_estadisticas2);
$worksheet->write($aa,103,$D_47,$format_estadisticas2);
$worksheet->write($aa,104,$D_48,$format_estadisticas2);
$worksheet->write($aa,105,$D_49,$format_estadisticas2);
$worksheet->write($aa,106,$D_50,$format_estadisticas2);
$worksheet->write($aa,107,$D_51,$format_estadisticas2);


$worksheet->write($aa,108,$P_53,$format_estadisticas2);
$worksheet->write($aa,109,$P_54,$format_estadisticas2);


$worksheet->write($aa,110,$TIPO,$format_estadisticas2);
$worksheet->write($aa,111,$QUINCENA,$format_estadisticas2);
$worksheet->write($aa,112,$LAPSO,$format_estadisticas2);
$worksheet->writeString($aa,113,$PLANTEL,$format_estadisticas2);
//$worksheet->writeFormula($aa,111,"=TEXT($PLANTEL," ."\"00\"".")",$format_estadisticas2);

$worksheet->write($aa,114,$NOPUESTO,$format_estadisticas2);
$worksheet->write($aa,115,$LEIDO,$format_estadisticas2);
//$worksheet->write($aa,121,$AP_PAT,$format_estadisticas2);
//$worksheet->write($aa,122,$AP_MAT,$format_estadisticas2);
$worksheet->write($aa,116,$NOMBRE,$format_estadisticas2);
$worksheet->write($aa,117,$CATEGORIA,$format_estadisticas2);
$worksheet->write($aa,118,$HORAS,$format_estadisticas2);



$worksheet->write($aa,119,$NIVEL,$format_estadisticas2);
$worksheet->write($aa,120,$FECHAOLD,$format_estadisticas2);
$worksheet->write($aa,121,$TIPOPER,$format_estadisticas2);
$worksheet->write($aa,122,$ZONA,$format_estadisticas2);
$worksheet->write($aa,123,$SEMESTRE,$format_estadisticas2);
$worksheet->write($aa,124,$TPLANTEL,$format_estadisticas2);
$worksheet->write($aa,125,$TIPOSIN,$format_estadisticas2);
$worksheet->write($aa,126,$MUTUAL,$format_estadisticas2);
$worksheet->write($aa,127,$FACORE,$format_estadisticas2);
//$worksheet->write($aa,126,$CEDULAIMSS,$format_estadisticas2);



/*if($CEDULAIMSS ==  "")
{
	
$CEDULAIMSS = "00000000000";	
}
$worksheet->writeFormula($aa,126,"=TEXT($CEDULAIMSS," ."\"00000000000\"".")",$format_estadisticas2);

$worksheet->write($aa,127,$REGIMENPENSIONARIO,$format_estadisticas2);


$worksheet->write($aa,128,$longitudempleado,$format_estadisticas2);
$worksheet->write($aa,129,$longitudplantel,$format_estadisticas2);
$worksheet->write($aa,130,$longitudcedula,$format_estadisticas2);*/



												
$aa++;
										
	
                                               
}
				  
									
// We still need to explicitly close the workbook
$workbook->close();
?> 

