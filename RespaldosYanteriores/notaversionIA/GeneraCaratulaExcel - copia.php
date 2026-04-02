<?php
//ob_start();
//error_reporting (0);
set_time_limit(0);

$numero = $_POST["numero"];
$anual  = $_POST["anual"];
$quincena = $anual . $numero; 
$anoprueba = date("Y");
$folioinicial = 29014;
//$link = mysql_connect("localhost", "root","");
include('configdatababase.php');


//$fechasemanas = '2025/01/15';


$sqldatosperiodo = "SELECT fechapago,fechainicialpago,fechafinalpago,fechafinalantiguedad FROM periodos WHERE numeroquincena = '$numero'";

$sqldatosemisor = "SELECT * FROM datosemisor ";

$resPeriodo = @mysql_query($sqldatosperiodo,$conexion) or die(mysql_error());

$resdatosemisor = @mysql_query($sqldatosemisor,$conexion) or die(mysql_error());


while($row = mysql_fetch_array($resPeriodo)) 
{ 
  $fechapago = $row["fechapago"] . $anual;
  $fechainicialpago = $row["fechainicialpago"] . $anual ;
  $fechafinalpago =  $row["fechafinalpago"] . $anual;
  $fechasemanas =  $anual.$row["fechafinalantiguedad"];

}

while($row = mysql_fetch_array($resdatosemisor)) 
{ 
  $RfcEmisor = $row["RfcEmisor"];
  $RazonSocial = $row["RazonSocial"];
  $EntidadOrigenRecurso =  $row["EntidadOrigenRecurso"];
  $RegistroPatronal =  $row["RegistroPatronal"];

}

$queEmpTotales = "SELECT SUM(P_01) AS P_01,SUM(P_01A) AS P_01A,SUM(P_01B) AS P_01B,SUM(P_01C) AS P_01C,SUM(P_01D) AS P_01D,SUM(P_02) AS P_02,SUM(P_03) AS P_03,SUM(P_04) AS P_04,SUM(P_05) AS P_05,SUM(P_06) AS P_06,
SUM(P_07) AS P_07,SUM(P_08) AS P_08,SUM(P_09) AS P_09,SUM(P_10) AS P_10,SUM(P_11) AS P_11,SUM(P_12) AS P_12,SUM(P_13) AS P_13,SUM(P_14) AS P_14,SUM(P_15) AS P_15,SUM(P_16) AS P_16,SUM(P_17) AS P_17,SUM(P_18) AS P_18,SUM(P_19) AS P_19,
SUM(P_20) AS P_20,SUM(P_21) AS P_21,SUM(P_22) AS P_22,SUM(P_23) AS P_23,SUM(P_24) AS P_24,SUM(P_25) AS P_25,SUM(P_26) AS P_26,SUM(P_27) AS P_27,SUM(P_28) AS P_28,SUM(P_29) AS P_29,SUM(P_30) AS P_30,SUM(P_31) AS P_31,SUM(P_32) AS P_32,
SUM(P_33) AS P_33,SUM(P_34) AS P_34,SUM(P_35) AS P_35,SUM(P_36) AS P_36,SUM(P_37) AS P_37,SUM(P_38) AS P_38,SUM(P_39) AS P_39,SUM(P_40) AS P_40,SUM(P_41) AS P_41,SUM(P_42) AS P_42,SUM(P_43) AS P_43,SUM(P_44) AS P_44,SUM(P_45) AS P_45,
SUM(P_46) AS P_46,SUM(P_47) AS P_47,SUM(P_PE) AS P_PE,SUM(P_PG) AS P_PG,SUM(P_53) AS P_53,SUM(P_54) AS P_54,
	
SUM(D_01) AS D_01,SUM(D_02) AS D_02,SUM(D_03) AS D_03,SUM(D_04) AS D_04,SUM(D_05) AS D_05,SUM(D_06) AS D_06,SUM(D_07) AS D_07,SUM(D_08) AS D_08,SUM(D_09) AS D_09,SUM(D_10) AS D_10,SUM(D_11) AS D_11,SUM(D_12) AS D_12,SUM(D_13) AS D_13,
SUM(D_14) AS D_14,SUM(D_15) AS D_15,SUM(D_16) AS D_16,SUM(D_17) AS D_17,SUM(D_18) AS D_18,SUM(D_19) AS D_19,SUM(D_20) AS D_20,SUM(D_21) AS D_21,SUM(D_22) AS D_22,SUM(D_23) AS D_23,SUM(D_24) AS D_24,SUM(D_25) AS D_25,SUM(D_26) AS D_26,
SUM(D_27) AS D_27,SUM(D_28) AS D_28,SUM(D_29) AS D_29,SUM(D_30) AS D_30,SUM(D_31) AS D_31,SUM(D_32) AS D_32,SUM(D_33) AS D_33,SUM(D_34) AS D_34,SUM(D_35) AS D_35,SUM(D_36) AS D_36,SUM(D_37) AS D_37,SUM(D_38) AS D_38,SUM(D_39) AS D_39,
SUM(D_40) AS D_40,SUM(D_41) AS D_41,SUM(D_42) AS D_42,SUM(D_43) AS D_43,SUM(D_44) AS D_44,SUM(D_45) AS D_45,SUM(D_46) AS D_46,SUM(D_47) AS D_47,SUM(D_48) AS D_48,SUM(D_49) AS D_49,SUM(D_50) AS D_50,SUM(D_51) AS D_51,SUM(D_CB) AS D_CB
from hojaicp where  numeroquincena = '$quincena' ";


$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = hojaicp.empleado LIMIT 1)AS nombrecfdi,
(SELECT curp FROM datoscurp WHERE datoscurp.empleado = hojaicp.empleado)AS curp,TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), '$fechasemanas') as antiguedadsemanas from hojaicp where numeroquincena = '$quincena' ";

//$queEmp = "select *,(SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat) FROM datosgenerales WHERE datosgenerales.empleado = hojaicp.empleado LIMIT 1)AS nombrecfdi,
//(SELECT curp FROM datoscurp WHERE datoscurp.empleado = hojaicp.empleado)AS curp,TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), CURDATE()) as antiguedadsemanas from hojaicp where numeroquincena = '$quincena' ";


//$sqldatosantiguedad = "SELECT TIMESTAMPDIFF(WEEK,STR_TO_DATE(fechaold,'%m/%d/%Y'), CURDATE()) as antiguedadsemanas,TIMESTAMPDIFF(YEAR,STR_TO_DATE(fechaold,'%m/%d/%Y'), CURDATE()) as antiguedadperiodo
//from hojaicp where numeroquincena = '$quincena'  and empleado = 537 GROUP BY empleado ";


 ///////////////////////// NO CONTEMPLA CANCELADOS

$resEmp = @mysql_query($queEmp,$conexion) or die(mysql_error());
$resEmpper = @mysql_query($queEmpTotales,$conexion) or die(mysql_error());
$resEmpdeduc = @mysql_query($queEmp,$conexion) or die(mysql_error());







///////////////////////////////<br />
//////////////
///////////////////////////////////
/////////////////////uno
require_once 'Spreadsheet/Excel/Writer.php';
//$reportenombre = "$numero"."ReporteTrimestral"."$anoprueba".".xls";
$reportenombre = "Caratula".$quincena;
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
    



////////////////////////////////////////Comienza Hoja de percepciones/////////////////////////////////////////
$worksheet =& $workbook->addWorksheet('Caratula'.$quincena);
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
	  
	  
	   $filauno=1;
       $columnauno=1;

	   
	   $worksheet->write($filauno,$columnauno,'CLAVE',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+1,'DESCRIPCION',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+2,'APLICADO',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+3,'IMPORTE1',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+4,'GRAVABLE',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+5,'EXENTO',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+6,'APLICADOS',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+7,' ',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+8,'CLAVE',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+9,'DESCRIPCION',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+10,'APLICADO',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+11,'IMPORTE1',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+12,'APLICADOS',$format_estadisticas);
	   
	  
	  
	   $bb=2;
	   $filadeduccion=2;
	   while($row = mysql_fetch_array($resEmpper)) 
       {
		    $P_01 = $row["P_01"];
			$P_02 = $row["P_02"];$P_03 = $row["P_03"];$P_04 = $row["P_04"];$P_05 = $row["P_05"];$P_06 = $row["P_06"];$P_07 = $row["P_07"];$P_08 = $row["P_08"];$P_09 = $row["P_09"];$P_10 = $row["P_10"];
			$P_11 = $row["P_11"];$P_12 = $row["P_12"];$P_13 = $row["P_13"];$P_14 = $row["P_14"];$P_15 = $row["P_15"];$P_16 = $row["P_16"];$P_17 = $row["P_17"];$P_18 = $row["P_18"];$P_19 = $row["P_19"];$P_20 = $row["P_20"];
			$P_21 = $row["P_21"];$P_22 = $row["P_22"];$P_23 = $row["P_23"];$P_24 = $row["P_24"];$P_25 = $row["P_25"];$P_26 = $row["P_26"];$P_27 = $row["P_27"];$P_28 = $row["P_28"];$P_29 = $row["P_29"];$P_30 = $row["P_30"];
			$P_31 = $row["P_31"];$P_32 = $row["P_32"];$P_33 = $row["P_33"];$P_34= $row["P_34"];$P_35 = $row["P_35"];$P_36 = $row["P_36"];$P_37 = $row["P_37"];$P_38 = $row["P_38"];$P_39 = $row["P_39"];$P_40 = $row["P_40"];
			$P_41= $row["P_41"];$P_42= $row["P_42"];$P_43= $row["P_43"];$P_44= $row["P_44"];$P_45= $row["P_45"];$P_46= $row["P_46"];$P_47= $row["P_47"];
			$P_01A= $row["P_01A"];$P_01B= $row["P_01B"];$P_01C= $row["P_01C"];$P_01D= $row["P_01D"];$P_01E= $row["P_01E"];
			$P_DI = $row["P_DI"];$P_C1 = $row["P_C1"];$P_C2 = $row["P_C2"];$P_MC = $row["P_MC"];$P_PG = $row["P_PG"];$P_PE = $row["P_PE"];$P_53 = $row["P_53"];$P_54 = $row["P_54"];
			
			
		   $D_01 = $row["D_01"];$D_02 = $row["D_02"];$D_03 = $row["D_03"];$D_04 = $row["D_04"];$D_05 = $row["D_05"];$D_06 = $row["D_06"];$D_07 = $row["D_07"];$D_08 = $row["D_08"];$D_09 = $row["D_09"];$D_10 = $row["D_10"];
           $D_11 = $row["D_11"];$D_12 = $row["D_12"];$D_13 = $row["D_13"];$D_14 = $row["D_14"];$D_15 = $row["D_15"];$D_16 = $row["D_16"];$D_17 = $row["D_17"];$D_18 = $row["D_18"];$D_19 = $row["D_19"];$D_20 = $row["D_20"];
           $D_21 = $row["D_21"];$D_22 = $row["D_22"];$D_23 = $row["D_23"];$D_24 = $row["D_24"];$D_25 = $row["D_25"];$D_26 = $row["D_26"];$D_27 = $row["D_27"];$D_28 = $row["D_28"];$D_29 = $row["D_29"];$D_30 = $row["D_30"];
           $D_31 = $row["D_31"];$D_32 = $row["D_32"];$D_33 = $row["D_33"];$D_34 = $row["D_34"];$D_35 = $row["D_35"];$D_36 = $row["D_36"];$D_37 = $row["D_37"];$D_38 = $row["D_38"];$D_39 = $row["D_39"];$D_40 = $row["D_40"];
		   $D_41 = $row["D_41"];$D_42 = $row["D_42"];$D_43 = $row["D_43"];$D_44 = $row["D_44"];$D_45 = $row["D_45"];$D_46 = $row["D_46"];$D_47 = $row["D_47"];$D_48 = $row["D_48"];$D_49 = $row["D_49"];$D_50 = $row["D_50"];
		   $D_51 = $row["D_51"];$D_CB = $row["D_CB"];$D_01A= $row["D_01A"];
		   $empleadoper = $row["empleado"];
	
			$array_cant_mat = array("P_01"=>$P_01,"P_02"=>$P_02,"P_03"=>$P_03,"P_04"=>$P_04,"P_05"=>$P_05,"P_06"=>$P_06,"P_07"=>$P_07,"P_08"=>$P_08,"P_09"=>$P_09,"P_10"=>$P_10,
			"P_11"=>$P_11,"P_12"=>$P_12,"P_13"=>$P_13,"P_14"=>$P_14,"P_15"=>$P_15,"P_16"=>$P_16,"P_17"=>$P_17,"P_18"=>$P_18,"P_19"=>$P_19,"P_20"=>$P_20,"P_21"=>$P_21,"P_22"=>$P_22,"P_23"=>$P_23,"P_24"=>$P_24,"P_25"=>$P_25,
			"P_26"=>$P_26,"P_27"=>$P_27,"P_28"=>$P_28,"P_29"=>$P_29,"P_30"=>$P_30,"P_31"=>$P_31,"P_32"=>$P_32,"P_33"=>$P_33,"P_34"=>$P_34,"P_35"=>$P_35,"P_36"=>$P_36,"P_37"=>$P_37,"P_38"=>$P_38,"P_39"=>$P_39,
			"P_40"=>$P_40,"P_41"=>$P_41,"P_42"=>$P_42,"P_43"=>$P_43,"P_44"=>$P_44,"P_45"=>$P_45,"P_46"=>$P_46,"P_47"=>$P_47,"P_01A"=>$P_01A,"P_01B"=>$P_01B,"P_01C"=>$P_01C,"P_01D"=>$P_01D,
			"P_01E"=>$P_01E,"P_DI"=>$P_DI,"P_C1"=>$P_C1,"P_C2"=>$P_C2,"P_MC"=>$P_MC,"P_PG"=>$P_PG,"P_PE"=>$P_PE,"P_53"=>$P_53,"P_54"=>$P_54);
			
			
			
			$array_cant_mat_deducciones = array("D_01"=>$D_01,"D_02"=>$D_02,"D_03"=>$D_03,"D_04"=>$D_04,"D_05"=>$D_05,"D_06"=>$D_06,"D_07"=>$D_07,"D_08"=>$D_08,"D_09"=>$D_09,"D_10"=>$D_10,"D_11"=>$D_11,"D_12"=>$D_12,
                                 "D_13"=>$D_13,"D_14"=>$D_14,"D_15"=>$D_15,"D_16"=>$D_16,"D_17"=>$D_17,"D_18"=>$D_18,"D_19"=>$D_19,"D_20"=>$D_20,"D_21"=>$D_21,"D_22"=>$D_22,"D_23"=>$D_23,"D_24"=>$D_24,"D_25"=>$D_25,
                                 "D_26"=>$D_26,"D_27"=>$D_27,"D_28"=>$D_28,"D_29"=>$D_29,"D_30"=>$D_30,"D_31"=>$D_31,"D_32"=>$D_32,"D_33"=>$D_33,"D_34"=>$D_34,"D_35"=>$D_35,"D_36"=>$D_36,"D_37"=>$D_37,"D_38"=>$D_38,
                                 "D_39"=>$D_39,"D_40"=>$D_40,"D_41"=>$D_41,"D_42"=>$D_42,"D_43"=>$D_43,"D_44"=>$D_44,"D_45"=>$D_45,"D_46"=>$D_46,"D_47"=>$D_47,"D_48"=>$D_48,"D_49"=>$D_49,"D_50"=>$D_50,"D_51"=>$D_51,
                                 "D_CB"=>$D_CB,"D_01A"=>$D_01A);
		
			//$worksheet->write($bb,0,$empleadoper,$format_estadisticas2per);
		    
			
			$newarr = array_filter($array_cant_mat);
			foreach ($newarr as $array_key => $array_item) {
			  if ($newarr[$array_key] == 0) {
				unset($newarr[$array_key]);
			  }
			}
			
			$newarrdeducciones = array_filter($array_cant_mat_deducciones);
			foreach ($newarrdeducciones as $array_key => $array_item) {
			  if ($newarrdeducciones[$array_key] == 0) {
				unset($newarrdeducciones[$array_key]);
			  }
			}
			
		   //$cc = 1;
		   
		   //IMPRIMIR PERCEPCIONES
		   foreach ($newarr as $v => $cve) {
		   
		   $sqlConceptos = "SELECT * FROM conceptos WHERE Concepto = '$v'";
		   $sqlCantidadXConcepto = "SELECT COUNT(*)as cantidad FROM hojaicp WHERE numeroquincena = '$quincena' AND $v > 0 ";
		   $resConceptos = @mysql_query($sqlConceptos,$conexion) or die(mysql_error());
		   $resCantidadXConcepto = @mysql_query($sqlCantidadXConcepto,$conexion) or die(mysql_error());
           
		   while($rowCantidadXConcepto = mysql_fetch_array($resCantidadXConcepto)) 
		   {
			 $cantidadXPercepcion = $rowCantidadXConcepto["cantidad"];
		   }
		   
		   while($rowConceptos = mysql_fetch_array($resConceptos)) 
		   {
			 $descripcionConcepto = $rowConceptos["Descripcion"];
			 $CatalogoConcepto = $rowConceptos["Catalogo"];
			 $Gravado = $rowConceptos["Gravado"];
			
			
		   }
		  				
		   $worksheet->write($bb,1,$v,$format_estadisticas2per);
		   $worksheet->write($bb,2,$descripcionConcepto,$format_estadisticas2per);
		   $worksheet->write($bb,3,$cve,$format_estadisticas2per);
		   $worksheet->write($bb,4,' ',$format_estadisticas2per);
		   if($Gravado == 1){
		   $worksheet->write($bb,5,$cve,$format_estadisticas2per);
		   $worksheet->write($bb,6,0,$format_estadisticas2per);
		    }
		   else{
		   $worksheet->write($bb,5,0,$format_estadisticas2per);
		   $worksheet->write($bb,6,$cve,$format_estadisticas2per);
		  	
			}
			
		  $worksheet->write($bb,7,$cantidadXPercepcion,$format_estadisticas2per);
		  $worksheet->write($bb,8,' ',$format_estadisticas2per);
		  	
		   $bb++;		   
		   }
		   
		   //IMPRIMIR DEDUCCIONES
		   foreach ($newarrdeducciones as $vdeducciones => $cvededucciones) {
		   
		   $sqlConceptos = "SELECT * FROM conceptos WHERE Concepto = '$vdeducciones'";
		   $resConceptos = @mysql_query($sqlConceptos,$conexion) or die(mysql_error());
		   $sqlCantidadXConcepto = "SELECT COUNT(*)as cantidad FROM hojaicp WHERE numeroquincena = '$quincena' AND $vdeducciones > 0 ";
		   $resCantidadXConcepto = @mysql_query($sqlCantidadXConcepto,$conexion) or die(mysql_error());
		    while($rowCantidadXConcepto = mysql_fetch_array($resCantidadXConcepto)) 
		   {
			 $cantidadXPercepcion = $rowCantidadXConcepto["cantidad"];
		   }
		   
         
		   while($rowConceptos = mysql_fetch_array($resConceptos)) 
		   {
			 $descripcionConcepto = $rowConceptos["Descripcion"];
			 $CatalogoConcepto = $rowConceptos["Catalogo"];
			 $Gravado = $rowConceptos["Gravado"];
			 
		   }
		  				
		   $worksheet->write($filadeduccion,9,$vdeducciones,$format_estadisticas2per);
		   $worksheet->write($filadeduccion,10,$descripcionConcepto,$format_estadisticas2per);
		   $worksheet->write($filadeduccion,11,$cvededucciones,$format_estadisticas2per);
		   $worksheet->write($filadeduccion,12,$cantidadXPercepcion,$format_estadisticas2per);
		  	
		   $filadeduccion++;		   
		   }
		   
		   
		
          
          
	   } 
	  
       
					
// We still need to explicitly close the workbook
$workbook->close();


?> 

