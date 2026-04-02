<?php
	ob_start();
	error_reporting (0);
	set_time_limit(0);
	//////////////////////////AUNTENTIFICACION DE USUARIO////////////////////////////////////////////////////////
	$numero = $_POST["numero"];
	$anual  = $_POST["anual"];
	$quincena = $anual . $numero; 
	$anoprueba = date("Y");
	include('configdatababase.php');
	$queEmp = "select rfc,nombre,plantel,round(((P_01+P_01A+P_01B+P_01C+P_01D+P_01E)*1.5)/100,2) as importe,'$quincena' as numeroquincena,'CIP' as literal,empleado,facore from hojaicp where 
	numeroquincena = '$quincena' and D_25 > 0";
	
	///////////////////////// NO CONTEMPLA CANCELADOS
	$resEmp = mysql_query($queEmp,$conexion) or die(mysql_error());
	
	$totEmp = mysql_num_rows($resEmp);
	$numfilas = mysql_affected_rows(); 
	
	
	require_once 'Spreadsheet/Excel/Writer.php';
	$reportenombre = "FONSAR".$quincena;
	$workbook = new Spreadsheet_Excel_Writer();
	$workbook->send("$reportenombre.xls");
	$format_header =& $workbook->addFormat();
	$format_header->setBold();
	$format_header->setSize(11);
	$format_row =& $workbook->addFormat();
	$format_row->setSize(11);
	$format_row->setBgColor('green');
	$format_row->setColor('white');
	///////////////////////////////////////////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////////////////////////////////////////
	////////////////////////////FIN DE HOJA///////////////////////////////////////////////////////////////////
	
	$worksheet =& $workbook->addWorksheet('FONSARIMPORTE'.$quincena);
	$worksheet->setLandScape();
	$worksheet->setMarginLeft(0.5);
	
	$format_estadisticas =& $workbook->addFormat();
	$format_estadisticas->setSize(12);
	$format_estadisticas->setFontFamily('Calibri');
	$format_estadisticas->setBold();
	$format_estadisticas2 =& $workbook->addFormat();
	$format_estadisticas2 ->setSize(11);
	$format_estadisticas2->setFontFamily('Calibri');
	$format_estadisticas3 =& $workbook->addFormat();
	$format_estadisticas3->setSize(12);
	$format_estadisticas3->setFontFamily('Calibri');
	$format_estadisticas3->setBold();
	$format_estadisticas3->setAlign('center');
	$format_estadisticas3->setFgColor('gray');
	$decimal_format =& $workbook->addFormat();
	$decimal_format->setNumFormat('_-\\'.$currency_symbol.'$ #,##0.00_-;"-'.$currency_symbol.'"$ #,##0.00_-;_-\\'.  
	$currency_symbol.'$ -??_-;_-@_-');
	$decimal_format->setBold();
	
	
	$worksheet->setColumn(0,0,14.57); 
	$worksheet->setColumn(1,1,32.43);
	$worksheet->setColumn(2,2,13.71);
	$worksheet->setColumn(3,3,18);
	$worksheet->setColumn(4,4,18);	   
	$worksheet->setColumn(5,5,18);	   
	
	
	/*$worksheet->write(1,0,'RFC',$format_estadisticas3);
	$worksheet->write(1,1,'NOMBRE',$format_estadisticas3);
	$worksheet->write(1,2,'PLANTEL',$format_estadisticas3);
	$worksheet->write(1,3,'IMPORTE',$format_estadisticas3);
	$worksheet->write(1,4,'NUMEROQUINCENA',$format_estadisticas3);
	$worksheet->write(1,5,'LITERAL',$format_estadisticas3);*/
	/*$worksheet->write(1,6,'plantel',$format_estadisticas3);
	$worksheet->write(1,7,'d25',$format_estadisticas3);
	$worksheet->write(1,8,'d26',$format_estadisticas3);*/
	
	
	
	
	$aa=0;
	while($row = mysql_fetch_array($resEmp)) 
	{ 
		
		$rfc = $row["rfc"];
		$nombre = $row["nombre"];
		$plantel = $row["plantel"];
		$importe = $row["importe"];
		$numeroquincena = $row["numeroquincena"];
		$literal = $row["literal"];
		$empleado = $row["empleado"];
		$facore = $row["facore"];
		$worksheet->write($aa,0,$rfc,'');
		$worksheet->write($aa,1,$nombre,'');
		$worksheet->write($aa,2,$plantel,'');
		$worksheet->write($aa,3,$facore,'');
		$worksheet->write($aa,4,$importe,'');
		$worksheet->write($aa,5,$numeroquincena,'');
		$worksheet->write($aa,6,$literal,'');
		$worksheet->write($aa,7,$empleado,'');
		
		/*$worksheet->write($aa,6,$literal,$format_estadisticas);
		$worksheet->write($aa,7,$d25,$decimal_format);
		$worksheet->write($aa,8,$d26,$decimal_format);*/
		
		$aa++;
	}
	
	
	
	
	
	
// We still need to explicitly close the workbook
$workbook->close();
?> 

<?php
ob_end_flush();
?> 