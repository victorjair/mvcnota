<?php
ob_start();
error_reporting (0);
set_time_limit(0);
//////////////////////////AUNTENTIFICACION DE USUARIO////////////////////////////////////////////////////////
/*session_start();
if ($_SESSION["autentificado"] != "SI") {
	header("Location:login.php");
	exit();
	}

$usuario = $_SESSION["miusuario"];
$autentico = $_SESSION["autentificado"];*/
$numero = $_POST["numero"];
$anual  = $_POST["anual"];
$quincena = $anual . $numero; 
$anoprueba = date("Y");
//$link = mysql_connect("localhost", "root","");
$conexion = @mysql_connect("localhost", "administrador", "chivas10");
@mysql_select_db("notatecnica", $conexion);



$queEmp = "select * from hojaicp where numeroquincena = '$quincena' ";
 ///////////////////////// NO CONTEMPLA CANCELADOS

$resEmp = @mysql_query($queEmp,$conexion) or die(mysql_error());

//$totEmp = @mysql_num_rows($resEmp);

//$numfilas = @mysql_affected_rows();        						
	
		
		
	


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
	  //$format_estadisticas->setSize(9);
      $format_estadisticas->setFontFamily('Calibri');
	  //$format_estadisticas->setTextWrap();
      //$format_row->setBorder(2);
//	  $format_estadisticas->setBgColor('green');
//	  $format_estadisticas->setColor('white');
     // $format_estadisticas->setAlign('justify');
     // $format_estadisticas->setAlign('vjustify');
   
      $format_estadisticas2 =& $workbook->addFormat();
	  //$format_estadisticas2 ->setBorder(2);
	 // $format_estadisticas2 ->setBold();
	  $format_estadisticas2 ->setSize(11);
	   $format_estadisticas2->setFontFamily('Calibri');
	  //$format_estadisticas2 ->setSize(9);
      //$format_estadisticas2->setTextWrap();
	  
	  
	/*  $worksheet->setColumn(0,0,6.14); 
	  $worksheet->setColumn(1,1,13); 
	  $worksheet->setColumn(2,2,24.43); 
	  $worksheet->setColumn(3,3,10.86); 
	  $worksheet->setColumn(4,4,10.86); 
	  $worksheet->setColumn(5,5,10.86); 
	  $worksheet->setColumn(6,6,10.86); 
      $worksheet->setColumn(8,8,24.14); 
	  $worksheet->setColumn(9,9,24.86); 
	  $worksheet->setColumn(10,10,19.29); 
      $worksheet->setColumn(11,11,20.86);*/
      // $format_estadisticas2 ->setAlign('justify');
     // $format_estadisticas2 ->setAlign('vjustify');
	 	
	  // $worksheet->write(1,1,'ADMINISTRADORES Y CONSULTORES EN PREVISIÓN SOCIAL S.A. DE C.V.',$format_header);
      // $worksheet->insertBitmap(2,0,'imagenes/Fiarlogo.bmp',0,0,.5,.5);
	  // $worksheet->write(5,5,'DEUDORES FONDO DE INVERSION DE AHORRO PARA EL RETIRO',$format_header);
       
	   
	   $worksheet->write(1,0,'RFC',$format_estadisticas);
       $worksheet->write(1,1,'empleado',$format_estadisticas);
       $worksheet->write(1,2,'periodo',$format_estadisticas);
       $worksheet->write(1,3,'clavemvto',$format_estadisticas);
	   $worksheet->write(1,4,'P_01',$format_estadisticas);
	   $worksheet->write(1,5,'P_02',$format_estadisticas);
	   $worksheet->write(1,6,'P_03',$format_estadisticas);
	   $worksheet->write(1,7,'P_04',$format_estadisticas);
	   $worksheet->write(1,8,'P_05',$format_estadisticas);
	   $worksheet->write(1,9,'P_06',$format_estadisticas);
	   $worksheet->write(1,10,'P_07',$format_estadisticas);
	   $worksheet->write(1,11,'P_08',$format_estadisticas);
       $worksheet->write(1,12,'P_09',$format_estadisticas);
	   $worksheet->write(1,13,'P_10',$format_estadisticas);
       $worksheet->write(1,14,'P_11',$format_estadisticas);
       $worksheet->write(1,15,'P_12',$format_estadisticas);
       $worksheet->write(1,16,'P_13',$format_estadisticas);
	   $worksheet->write(1,17,'P_14',$format_estadisticas);
	   $worksheet->write(1,18,'P_15',$format_estadisticas);
	   $worksheet->write(1,19,'P_16',$format_estadisticas);
	   $worksheet->write(1,20,'P_17',$format_estadisticas);
	   $worksheet->write(1,21,'P_18',$format_estadisticas);
	   $worksheet->write(1,22,'P_19',$format_estadisticas);
	   $worksheet->write(1,23,'P_20',$format_estadisticas);
	   $worksheet->write(1,24,'P_21',$format_estadisticas);
       $worksheet->write(1,25,'P_22',$format_estadisticas);
	 
	
       $worksheet->write(1,26,'P_23',$format_estadisticas);
       $worksheet->write(1,27,'P_24',$format_estadisticas);
       $worksheet->write(1,28,'P_25',$format_estadisticas);
       $worksheet->write(1,29,'P_26',$format_estadisticas);
	   $worksheet->write(1,30,'P_27',$format_estadisticas);
	   $worksheet->write(1,31,'P_28',$format_estadisticas);
	   $worksheet->write(1,32,'P_29',$format_estadisticas);
	   $worksheet->write(1,33,'P_30',$format_estadisticas);
	   $worksheet->write(1,34,'D_01',$format_estadisticas);
	   $worksheet->write(1,35,'D_10',$format_estadisticas);
	   $worksheet->write(1,36,'P_DI',$format_estadisticas);
	   $worksheet->write(1,37,'P_C1',$format_estadisticas);
       $worksheet->write(1,38,'P_C2',$format_estadisticas);
	   $worksheet->write(1,39,'P_31',$format_estadisticas);
       $worksheet->write(1,40,'P_32',$format_estadisticas);
       $worksheet->write(1,41,'P_33',$format_estadisticas);
       $worksheet->write(1,42,'D_CB',$format_estadisticas);
	   $worksheet->write(1,43,'D_02',$format_estadisticas);
	   $worksheet->write(1,44,'D_03',$format_estadisticas);
	   $worksheet->write(1,45,'D_04',$format_estadisticas);
	   $worksheet->write(1,46,'D_05',$format_estadisticas);
	   $worksheet->write(1,47,'D_06',$format_estadisticas);
	   $worksheet->write(1,48,'D_07',$format_estadisticas);
	   $worksheet->write(1,49,'D_08',$format_estadisticas);
	   $worksheet->write(1,50,'D_09',$format_estadisticas);
       $worksheet->write(1,51,'D_11',$format_estadisticas);
	   
	   
	   
	   
	   $worksheet->write(1,52,'D_12',$format_estadisticas);
       $worksheet->write(1,53,'D_13',$format_estadisticas);
       $worksheet->write(1,54,'D_14',$format_estadisticas);
       $worksheet->write(1,55,'D_15',$format_estadisticas);
	   $worksheet->write(1,56,'D_16',$format_estadisticas);
	   $worksheet->write(1,57,'D_17',$format_estadisticas);
	   $worksheet->write(1,58,'D_18',$format_estadisticas);
	   $worksheet->write(1,59,'D_19',$format_estadisticas);
	   $worksheet->write(1,60,'D_20',$format_estadisticas);
	   $worksheet->write(1,61,'D_21',$format_estadisticas);
	   $worksheet->write(1,62,'D_22',$format_estadisticas);
	   $worksheet->write(1,63,'D_23',$format_estadisticas);
       $worksheet->write(1,64,'D_24',$format_estadisticas);
	   $worksheet->write(1,65,'D_25',$format_estadisticas);
       $worksheet->write(1,66,'D_26',$format_estadisticas);
       $worksheet->write(1,67,'D_27',$format_estadisticas);
       $worksheet->write(1,68,'D_28',$format_estadisticas);
	   $worksheet->write(1,69,'P_MC',$format_estadisticas);
	   $worksheet->write(1,70,'P_PG',$format_estadisticas);
	   $worksheet->write(1,71,'P_PE',$format_estadisticas);
	   $worksheet->write(1,72,'P_36',$format_estadisticas);
	   $worksheet->write(1,73,'D_29',$format_estadisticas);
	   $worksheet->write(1,74,'P_37',$format_estadisticas);
	   $worksheet->write(1,75,'D_30',$format_estadisticas);
	   $worksheet->write(1,76,'D_31',$format_estadisticas);
       $worksheet->write(1,77,'P_35',$format_estadisticas);
	 
	
       $worksheet->write(1,78,'P_38',$format_estadisticas);
       $worksheet->write(1,79,'P_39',$format_estadisticas);
       $worksheet->write(1,80,'D_32',$format_estadisticas);
       $worksheet->write(1,81,'D_33',$format_estadisticas);
	   $worksheet->write(1,82,'D_34',$format_estadisticas);
	   $worksheet->write(1,83,'D_35',$format_estadisticas);
	   $worksheet->write(1,84,'P_40',$format_estadisticas);
	   $worksheet->write(1,85,'D_36',$format_estadisticas);
	   $worksheet->write(1,86,'D_37',$format_estadisticas);
	   $worksheet->write(1,87,'P_01A',$format_estadisticas);
	   $worksheet->write(1,88,'P_01B',$format_estadisticas);
	   $worksheet->write(1,89,'P_01C',$format_estadisticas);
       $worksheet->write(1,90,'P_01D',$format_estadisticas);
	   $worksheet->write(1,91,'P_01E',$format_estadisticas);
       $worksheet->write(1,92,'P_34',$format_estadisticas);
       $worksheet->write(1,93,'D_38',$format_estadisticas);
       $worksheet->write(1,94,'P_41',$format_estadisticas);
	   $worksheet->write(1,95,'P_42',$format_estadisticas);
	   $worksheet->write(1,96,'P_43',$format_estadisticas);
	   $worksheet->write(1,97,'P_44',$format_estadisticas);
	   $worksheet->write(1,98,'P_45',$format_estadisticas);
	   $worksheet->write(1,99,'P_46',$format_estadisticas);
	   $worksheet->write(1,100,'P_47',$format_estadisticas);
	   $worksheet->write(1,101,'D_39',$format_estadisticas);
	   $worksheet->write(1,102,'D_40',$format_estadisticas);
       $worksheet->write(1,103,'D_41',$format_estadisticas);
	   
	   
	   
	   
	   
	   $worksheet->write(1,104,'D_42',$format_estadisticas);
       $worksheet->write(1,105,'D_01A',$format_estadisticas);
       $worksheet->write(1,106,'D_43',$format_estadisticas);
       $worksheet->write(1,107,'D_44',$format_estadisticas);
	   $worksheet->write(1,108,'D_45',$format_estadisticas);
	   $worksheet->write(1,109,'D_46',$format_estadisticas);
       $worksheet->write(1,110,'D_47',$format_estadisticas);
       $worksheet->write(1,111,'D_48',$format_estadisticas);
       $worksheet->write(1,112,'D_49',$format_estadisticas);
       $worksheet->write(1,113,'D_50',$format_estadisticas);
     
   	   $worksheet->write(1,114,'TIPO',$format_estadisticas);
       $worksheet->write(1,115,'QUINCENA',$format_estadisticas);
	   $worksheet->write(1,116,'LAPSO',$format_estadisticas);
	   $worksheet->write(1,117,'PLANTEL',$format_estadisticas);
	   $worksheet->write(1,118,'NOPUESTO',$format_estadisticas);
	   $worksheet->write(1,119,'LEIDO',$format_estadisticas);
	   $worksheet->write(1,120,'AP_PAT',$format_estadisticas);
	   $worksheet->write(1,121,'AP_MAT',$format_estadisticas);
	   $worksheet->write(1,122,'NOMBRE',$format_estadisticas);
	   $worksheet->write(1,123,'CATEGORIA',$format_estadisticas);
       $worksheet->write(1,124,'HORAS',$format_estadisticas);
	   $worksheet->write(1,125,'NIVEL',$format_estadisticas);
       $worksheet->write(1,126,'FECHAOLD',$format_estadisticas);
       $worksheet->write(1,127,'TIPOPER',$format_estadisticas);
       $worksheet->write(1,128,'ZONA',$format_estadisticas);
	   $worksheet->write(1,129,'SEMESTRE',$format_estadisticas);
	   $worksheet->write(1,130,'TPLANTEL',$format_estadisticas);
	   $worksheet->write(1,131,'TIPOSIN',$format_estadisticas);
	   $worksheet->write(1,132,'MUTUAL',$format_estadisticas);
	   $worksheet->write(1,133,'FACORE',$format_estadisticas);
	   $worksheet->write(1,134,'CEDULAIMSS',$format_estadisticas);
	   $worksheet->write(1,135,'REGIMENPENSIONARIO',$format_estadisticas);
	//   $worksheet->write(1,128,'numeroquincena',$format_estadisticas);
    
	 


$aa=2;
while($row = mysql_fetch_array($resEmp)) 
{ 


$RFC = $row["RFC"];
$empleado = $row["empleado"];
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

$D_01A= $row["D_01A"];
$TIPO = $row["TIPO"];
$QUINCENA = $row["QUINCENA"];
$LAPSO = $row["LAPSO"];
$PLANTEL = $row["PLANTEL"];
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
$REGIMENPENSIONARIO = $row["REGIMENPENSIONARIO"];										








$worksheet->write($aa,0,$RFC,$format_estadisticas2);
$worksheet->write($aa,1,$empleado,$format_estadisticas2);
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
$worksheet->write($aa,33,$P_30,$format_estadisticas2);
$worksheet->write($aa,34,$D_01,$format_estadisticas2);
$worksheet->write($aa,35,$D_10,$format_estadisticas2);
$worksheet->write($aa,36,$P_DI,$format_estadisticas2);
$worksheet->write($aa,37,$P_C1,$format_estadisticas2);
$worksheet->write($aa,38,$P_C2,$format_estadisticas2);



$worksheet->write($aa,39,$P_31,$format_estadisticas2);
$worksheet->write($aa,40,$P_32,$format_estadisticas2);
$worksheet->write($aa,41,$P_33,$format_estadisticas2);
$worksheet->write($aa,42,$D_CB,$format_estadisticas2);
$worksheet->write($aa,43,$D_02,$format_estadisticas2);
$worksheet->write($aa,44,$D_03,$format_estadisticas2);
$worksheet->write($aa,45,$D_04,$format_estadisticas2);
$worksheet->write($aa,46,$D_05,$format_estadisticas2);
$worksheet->write($aa,47,$D_06,$format_estadisticas2);
$worksheet->write($aa,48,$D_07,$format_estadisticas2);
$worksheet->write($aa,49,$D_08,$format_estadisticas2);
$worksheet->write($aa,50,$D_09,$format_estadisticas2);
$worksheet->write($aa,51,$D_11,$format_estadisticas2);




$worksheet->write($aa,52,$D_12,$format_estadisticas2);
$worksheet->write($aa,53,$D_13,$format_estadisticas2);
$worksheet->write($aa,54,$D_14,$format_estadisticas2);
$worksheet->write($aa,55,$D_15,$format_estadisticas2);
$worksheet->write($aa,56,$D_16,$format_estadisticas2);
$worksheet->write($aa,57,$D_17,$format_estadisticas2);
$worksheet->write($aa,58,$D_18,$format_estadisticas2);
$worksheet->write($aa,59,$D_19,$format_estadisticas2);
$worksheet->write($aa,60,$D_20,$format_estadisticas2);
$worksheet->write($aa,61,$D_21,$format_estadisticas2);
$worksheet->write($aa,62,$D_22,$format_estadisticas2);
$worksheet->write($aa,63,$D_23,$format_estadisticas2);
$worksheet->write($aa,64,$D_24,$format_estadisticas2);



$worksheet->write($aa,65,$D_25,$format_estadisticas2);
$worksheet->write($aa,66,$D_26,$format_estadisticas2);
$worksheet->write($aa,67,$D_27,$format_estadisticas2);
$worksheet->write($aa,68,$D_28,$format_estadisticas2);
$worksheet->write($aa,69,$P_MC,$format_estadisticas2);
$worksheet->write($aa,70,$P_PG,$format_estadisticas2);
$worksheet->write($aa,71,$P_PE,$format_estadisticas2);
$worksheet->write($aa,72,$P_36,$format_estadisticas2);
$worksheet->write($aa,73,$D_29,$format_estadisticas2);
$worksheet->write($aa,74,$P_37,$format_estadisticas2);
$worksheet->write($aa,75,$D_30,$format_estadisticas2);
$worksheet->write($aa,76,$D_31,$format_estadisticas2);
$worksheet->write($aa,77,$P_35,$format_estadisticas2);




$worksheet->write($aa,78,$P_38,$format_estadisticas2);
$worksheet->write($aa,79,$P_39,$format_estadisticas2);
$worksheet->write($aa,80,$D_32,$format_estadisticas2);
$worksheet->write($aa,81,$D_33,$format_estadisticas2);
$worksheet->write($aa,82,$D_34,$format_estadisticas2);
$worksheet->write($aa,83,$D_35,$format_estadisticas2);
$worksheet->write($aa,84,$P_40,$format_estadisticas2);
$worksheet->write($aa,85,$D_36,$format_estadisticas2);
$worksheet->write($aa,86,$D_37,$format_estadisticas2);
$worksheet->write($aa,87,$P_01A,$format_estadisticas2);
$worksheet->write($aa,88,$P_01B,$format_estadisticas2);
$worksheet->write($aa,89,$P_01C,$format_estadisticas2);
$worksheet->write($aa,90,$P_01D,$format_estadisticas2);



$worksheet->write($aa,91,$P_01E,$format_estadisticas2);
$worksheet->write($aa,92,$P_34,$format_estadisticas2);
$worksheet->write($aa,93,$D_38,$format_estadisticas2);
$worksheet->write($aa,94,$P_41,$format_estadisticas2);
$worksheet->write($aa,95,$P_42,$format_estadisticas2);
$worksheet->write($aa,96,$P_43,$format_estadisticas2);
$worksheet->write($aa,97,$P_44,$format_estadisticas2);
$worksheet->write($aa,98,$P_45,$format_estadisticas2);
$worksheet->write($aa,99,$P_46,$format_estadisticas2);
$worksheet->write($aa,100,$P_47,$format_estadisticas2);
$worksheet->write($aa,101,$D_39,$format_estadisticas2);
$worksheet->write($aa,102,$D_40,$format_estadisticas2);
$worksheet->write($aa,103,$D_41,$format_estadisticas2);



$worksheet->write($aa,104,$D_42,$format_estadisticas2);
$worksheet->write($aa,105,$D_01A,$format_estadisticas2);

$worksheet->write($aa,106,$D_43,$format_estadisticas2);
$worksheet->write($aa,107,$D_44,$format_estadisticas2);
$worksheet->write($aa,108,$D_45,$format_estadisticas2);
$worksheet->write($aa,109,$D_46,$format_estadisticas2);
$worksheet->write($aa,110,$D_47,$format_estadisticas2);
$worksheet->write($aa,111,$D_48,$format_estadisticas2);
$worksheet->write($aa,112,$D_49,$format_estadisticas2);
$worksheet->write($aa,113,$D_50,$format_estadisticas2);

$worksheet->write($aa,114,$TIPO,$format_estadisticas2);
$worksheet->write($aa,115,$QUINCENA,$format_estadisticas2);
$worksheet->write($aa,116,$LAPSO,$format_estadisticas2);
$worksheet->write($aa,117,$PLANTEL,$format_estadisticas2);
$worksheet->write($aa,118,$NOPUESTO,$format_estadisticas2);
$worksheet->write($aa,119,$LEIDO,$format_estadisticas2);
$worksheet->write($aa,120,$AP_PAT,$format_estadisticas2);
$worksheet->write($aa,121,$AP_MAT,$format_estadisticas2);
$worksheet->write($aa,122,$NOMBRE,$format_estadisticas2);
$worksheet->write($aa,123,$CATEGORIA,$format_estadisticas2);
$worksheet->write($aa,124,$HORAS,$format_estadisticas2);



$worksheet->write($aa,125,$NIVEL,$format_estadisticas2);
$worksheet->write($aa,126,$FECHAOLD,$format_estadisticas2);
$worksheet->write($aa,127,$TIPOPER,$format_estadisticas2);
$worksheet->write($aa,128,$ZONA,$format_estadisticas2);
$worksheet->write($aa,129,$SEMESTRE,$format_estadisticas2);
$worksheet->write($aa,130,$TPLANTEL,$format_estadisticas2);
$worksheet->write($aa,131,$TIPOSIN,$format_estadisticas2);
$worksheet->write($aa,132,$MUTUAL,$format_estadisticas2);
$worksheet->write($aa,133,$FACORE,$format_estadisticas2);
$worksheet->write($aa,134,$CEDULAIMSS,$format_estadisticas2);
$worksheet->write($aa,135,$REGIMENPENSIONARIO,$format_estadisticas2);



												
$aa++;
										
	
                                               
}
				  
									
// We still need to explicitly close the workbook
$workbook->close();
?> 

 <?php
ob_end_flush();
?> 