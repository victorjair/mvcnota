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



$queEmpImpuestos = "SELECT sum(D_03)as D_03, sum(D_04) as D_04, sum(D_21) as D_21, sum(D_22) as D_22, sum(D_23)as D_23,rfc, COUNT(*) total
FROM hojaicp WHERE numeroquincena = '$quincena' GROUP BY rfc HAVING COUNT(*) > 1";

$queEmpSubsidio = "SELECT empleado,P_14 FROM hojaicp WHERE P_14 > 0 AND numeroquincena = '$quincena' ";


$queEmpSubsidioacreditable = "SELECT empleado,P_42 FROM hojaicp WHERE P_42 > 0 AND numeroquincena = '$quincena' ";

$queEmpISR = "SELECT empleado,D_01 FROM hojaicp WHERE D_01 < 0 AND numeroquincena = '$quincena' ";

$queEmpPrev_Negativa = " SELECT empleado,P_PG,P_PE FROM hojaicp WHERE P_PE < 0 OR P_PG < 0 AND numeroquincena = '$quincena' ";



$queEmpValidacionesHojaiCP = "SELECT a.empleado,a.P_01,a.P_01A,a.P_01B,a.P_01C,a.P_01D,a.D_01,a.D_03,a.D_04,a.D_21,a.D_22,a.D_23,a.P_PE,a.P_PG
from hojaicp a  
where a.numeroquincena = '$quincena' AND a.empleado in (SELECT cast(Numero_Empleado AS UNSIGNED)FROM jubilados) ORDER BY empleado asc";


$queEmpValidacionesHojaiSP = "SELECT a.empleado,a.P_01,a.P_01A,a.P_01B,a.P_01C,a.P_01D,a.D_01,a.D_03,a.D_04,a.D_21,a.D_22,a.D_23,a.P_PE,a.P_PG
from hojai a  
where a.numeroquincena = '$quincena' AND a.empleado in (SELECT cast(Numero_Empleado AS UNSIGNED)FROM jubilados) ORDER BY empleado asc";

 ///////////////////////// NO CONTEMPLA CANCELADOS

$resValidacionesCP = @mysql_query($queEmpValidacionesHojaiCP,$conexion) or die(mysql_error());
$resValidacionesSP = @mysql_query($queEmpValidacionesHojaiSP,$conexion) or die(mysql_error());

$resEmpImpuestos = @mysql_query($queEmpImpuestos,$conexion) or die(mysql_error());

$resEmpSubsidio = @mysql_query($queEmpSubsidio,$conexion) or die(mysql_error());

$resEmpSubsidioacreditable = @mysql_query($queEmpSubsidioacreditable,$conexion) or die(mysql_error());

$resEmpIsr = @mysql_query($queEmpISR,$conexion) or die(mysql_error());

$resEmpPrev_Negativa = @mysql_query($queEmpPrev_Negativa,$conexion) or die(mysql_error());


///////////////////////////////<br />
//////////////
///////////////////////////////////
/////////////////////uno
require_once 'Spreadsheet/Excel/Writer.php';
//$reportenombre = "$numero"."ReporteTrimestral"."$anoprueba".".xls";
$reportenombre = "Validaciones".$quincena;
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
$worksheet =& $workbook->addWorksheet('Validaciones'.$quincena);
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

	   $worksheet->write($filauno,0,'EMPLEADO',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno,'P_01CP',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+1,'P_01ACP',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+2,'P_01BCP',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+3,'P_01CCP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+4,'P_01DCP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+5,'D_01CP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+6,'D_03CP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+7,'D_04CP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+8,'D_21CP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+9,'D_22CP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+10,'D_23CP',$format_estadisticas);
  	   $worksheet->write($filauno,$columnauno+11,'P_PGCP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+12,'P_PECP',$format_estadisticas);

	   
	   $worksheet->write($filauno,$columnauno+13,' ',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+14,'P_01SP',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+15,'P_01ASP',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+16,'P_01BSP',$format_estadisticas);
       $worksheet->write($filauno,$columnauno+17,'P_01CSP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+18,'P_01DSP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+19,'D_01SP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+20,'D_03SP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+21,'D_04SP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+22,'D_21SP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+23,'D_22SP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+24,'D_23SP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+25,'P_PGSP',$format_estadisticas);
	   $worksheet->write($filauno,$columnauno+26,'P_PESP',$format_estadisticas);

	  
	  
	   $aa=2;
	   $filadeduccion=2;
	   while($row = mysql_fetch_array($resValidacionesCP)) 
       {
		    $P_01 = $row["P_01"];$P_01A= $row["P_01A"];$P_01B= $row["P_01B"];$P_01C= $row["P_01C"];$P_01D= $row["P_01D"];
			$D_01 = $row["D_01"];$D_03 = $row["D_03"];$D_04 = $row["D_04"];$D_21 = $row["D_21"];$D_22 = $row["D_22"];$D_23 = $row["D_23"];
			$P_PG = $row["P_PG"];$P_PE = $row["P_PE"];
		    $empleadoper = $row["empleado"];
	
	        $worksheet->write($aa,0,$empleadoper,$format_estadisticas2);
			$worksheet->write($aa,1,$P_01,$format_estadisticas2);
			$worksheet->write($aa,2,$P_01A,$format_estadisticas2);
			$worksheet->write($aa,3,$P_01B,$format_estadisticas2);
			$worksheet->write($aa,4,$P_01C,$format_estadisticas2);
			$worksheet->write($aa,5,$P_01D,$format_estadisticas2);
			$worksheet->write($aa,6,$D_01,$format_estadisticas2);
			$worksheet->write($aa,7,$D_03,$format_estadisticas2);
			$worksheet->write($aa,8,$D_04,$format_estadisticas2);
			$worksheet->write($aa,9,$D_21,$format_estadisticas2);
			$worksheet->write($aa,10,$D_22,$format_estadisticas2);
			$worksheet->write($aa,11,$D_23,$format_estadisticas2);
		   	$worksheet->write($aa,12,$P_PG,$format_estadisticas2);
            $worksheet->write($aa,13,$P_PE,$format_estadisticas2);
		    //$worksheet->write($aa,14,$P_PE,$format_estadisticas2);
          
          $aa++;
	   } 
	   
	   
	   $bb=2;
	   $cc=3;
	   //$filadeduccion=2;
	   while($row = mysql_fetch_array($resValidacionesSP)) 
       {
		    $P_01SP = $row["P_01"];$P_01ASP= $row["P_01A"];$P_01BSP= $row["P_01B"];$P_01CSP= $row["P_01C"];$P_01DSP= $row["P_01D"];
			$D_01SP = $row["D_01"];$D_03SP = $row["D_03"];$D_04SP = $row["D_04"];$D_21SP = $row["D_21"];$D_22SP = $row["D_22"];$D_23SP = $row["D_23"];
			$P_PGSP = $row["P_PG"];$P_PESP = $row["P_PE"];
		    $empleadoper = $row["empleado"];
	        $worksheet->write($bb,14,$empleadoper,$format_estadisticas2);
			$worksheet->write($bb,15,$P_01SP,$format_estadisticas2);
			$worksheet->write($bb,16,$P_01ASP,$format_estadisticas2);
			$worksheet->write($bb,17,$P_01BSP,$format_estadisticas2);
			$worksheet->write($bb,18,$P_01CSP,$format_estadisticas2);
			$worksheet->write($bb,19,$P_01DSP,$format_estadisticas2);
			$worksheet->write($bb,20,$D_01SP,$format_estadisticas2);
			$worksheet->write($bb,21,$D_03SP,$format_estadisticas2);
			$worksheet->write($bb,22,$D_04SP,$format_estadisticas2);
			$worksheet->write($bb,23,$D_21SP,$format_estadisticas2);
			$worksheet->write($bb,24,$D_22SP,$format_estadisticas2);
			$worksheet->write($bb,25,$D_23SP,$format_estadisticas2);
		   	$worksheet->write($bb,26,$P_PGSP,$format_estadisticas2);
            $worksheet->write($bb,27,$P_PESP,$format_estadisticas2);
			
			
			$worksheet->writeFormula($bb,29,"=B$cc - P$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,30,"=C$cc - Q$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,31,"=D$cc - R$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,32,"=E$cc - S$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,33,"=F$cc - T$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,34,"=G$cc - U$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,35,"=H$cc - V$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,36,"=I$cc - W$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,37,"=J$cc - X$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,38,"=K$cc - Y$cc",$format_estadisticas2);
			$worksheet->writeFormula($bb,39,"=L$cc - Z$cc",$format_estadisticas2);
		   	$worksheet->writeFormula($bb,40,"=M$cc - AA$cc",$format_estadisticas2);
            $worksheet->writeFormula($bb,41,"=N$cc - AB$cc",$format_estadisticas2);
		   
          
          $bb++;
		  $cc++;
	   } 
	  
       /////////////////////////termina validaciones bajas de sefi
	   
	   
	   ///////////////////////inicia auditoria hojai
			$worksheet =& $workbook->addWorksheet('Auditoria'.$quincena);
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

		   $worksheet->write($filauno,0,'D_03',$format_estadisticas);
		   $worksheet->write($filauno,$columnauno,'D_04',$format_estadisticas);
		   $worksheet->write($filauno,$columnauno+1,'D_21',$format_estadisticas);
		   $worksheet->write($filauno,$columnauno+2,'D_22',$format_estadisticas);
		   $worksheet->write($filauno,$columnauno+3,'D_23',$format_estadisticas);
		   $worksheet->write($filauno,$columnauno+4,'RFC',$format_estadisticas);
		   $worksheet->write($filauno,$columnauno+5,'TOTAL',$format_estadisticas);
		  // $worksheet->write($filauno,$columnauno+6,'D_03CP',$format_estadisticas);
		   $bb=2;
		   $cc=3;
		   //$filadeduccion=2;
		   
		   while($row = mysql_fetch_array($resEmpImpuestos)) 
		   {
			   $D_03 = $row["D_03"];$D_04 = $row["D_04"];$D_21 = $row["D_21"];$D_22 = $row["D_22"];$D_23 = $row["D_23"];
			   $rfc = $row["rfc"];$total = $row["total"];
			$worksheet->write($bb,0,$D_03,$format_estadisticas2);
			$worksheet->write($bb,1,$D_04,$format_estadisticas2);
			$worksheet->write($bb,2,$D_21,$format_estadisticas2);
			$worksheet->write($bb,3,$D_22,$format_estadisticas2);
			$worksheet->write($bb,4,$D_23,$format_estadisticas2);
			$worksheet->write($bb,5,$rfc,$format_estadisticas2);
			$worksheet->write($bb,6,$total,$format_estadisticas2);
		    $bb++;
			   
		   }
		   
		   
		   
		   ///////////////////////////////////////////INICIA AUDITORIA 2//////////////////
		   
		   	$worksheet =& $workbook->addWorksheet('Auditoria2'.$quincena);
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
		  $worksheet->write($filauno,0,'EMPLEADO',$format_estadisticas);
		  $worksheet->write($filauno,$columnauno,'P_14',$format_estadisticas);
		  //$worksheet->write($filauno,$columnauno+1,'D_21',$format_estadisticas);
		  
		  
		  $bb=2;
		  while($row = mysql_fetch_array($resEmpSubsidio)) 
		   {
			   $empleado = $row["empleado"];$P_14 = $row["P_14"];
			   
			$worksheet->write($bb,0,$empleado,$format_estadisticas2);
			$worksheet->write($bb,1,$P_14,$format_estadisticas2);
			
		    $bb++;
			   
		   }
		   
	       $bb++;
		   $worksheet->write($bb,0,'EMPLEADO',$format_estadisticas);
		   $worksheet->write($bb,$columnauno,'D_01',$format_estadisticas);
		
		   
		   $bb++;
		    while($row = mysql_fetch_array($resEmpIsr)) 
		   {
			   $empleado = $row["empleado"];$D_01 = $row["D_01"];
			   
			$worksheet->write($bb,0,$empleado,$format_estadisticas2);
			$worksheet->write($bb,1,$D_01,$format_estadisticas2);
			
		    $bb++;
			   
		   }
		   
		   
		   $bb++;
		   $worksheet->write($bb,0,'EMPLEADO',$format_estadisticas);
		   $worksheet->write($bb,$columnauno,'P_PE',$format_estadisticas);
		   $worksheet->write($bb,$columnauno+1,'P_PG',$format_estadisticas);
		
		   $bb++;
		   
		   while($row = mysql_fetch_array($resEmpPrev_Negativa)) 
		   {
			   $empleado = $row["empleado"];$P_PE = $row["P_PE"];$P_PG = $row["P_PG"];
			   
			$worksheet->write($bb,0,$empleado,$format_estadisticas2);
			$worksheet->write($bb,1,$P_PE,$format_estadisticas2);
			$worksheet->write($bb,2,$P_PG,$format_estadisticas2);
			
		    $bb++;
			   
		   }
		   
		   $bb++;
		   $worksheet->write($bb,0,'EMPLEADO',$format_estadisticas);
		   $worksheet->write($bb,$columnauno,'P_42',$format_estadisticas);
		  // $worksheet->write($bb,$columnauno+1,'P_PG',$format_estadisticas);
		
		   $bb++;
		   
		   
		   while($row = mysql_fetch_array($resEmpSubsidioacreditable)) 
		   {
			   $empleado = $row["empleado"];$P_42 = $row["P_42"];
			   
			$worksheet->write($bb,0,$empleado,$format_estadisticas2);
			$worksheet->write($bb,1,$P_42,$format_estadisticas2);
			//$worksheet->write($bb,2,$P_PG,$format_estadisticas2);
			
		    $bb++;
			   
		   }
		   
		  
		  
	  
					
// We still need to explicitly close the workbook
$workbook->close();


?> 

