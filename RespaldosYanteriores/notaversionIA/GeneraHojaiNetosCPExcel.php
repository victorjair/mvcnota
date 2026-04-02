<?php
	ob_start();
	error_reporting (0);
	set_time_limit(0);
	//////////////////////////AUNTENTIFICACION DE USUARIO////////////////////////////////////////////////////////
	$numero = $_POST["numero"];
	$anual  = $_POST["anual"];
	$quincena = $anual . $numero; 
	$anoprueba = date("Y");
	//$conexion = mysql_connect("server", "administrador", "chivas10");
    include('configdatababase.php');
	//$queEmp = "select rfc,concat(AP_PAT,' ',AP_MAT,' ',NOMBRE) as nombre,empleado,(P_01 + P_02 + P_03 + P_04 + P_05 + P_06 + P_07 + P_08 + P_09 + P_10 + P_11 + P_12 + P_13 + P_14 + P_15+ P_16 + P_17 + P_18 + P_19 + P_20 + P_21 + P_22 + P_23 + P_24 + P_25 + P_26 + P_27 + P_28 + P_29 + P_30 +P_DI + P_C1+ P_C2 + P_31 + P_32 + P_33 + P_MC + P_PG + P_PE + P_36 + P_37 + P_35 + P_38 + P_39 + P_40 + P_01A + P_01B + P_01C +P_01D + P_01E + P_34 + P_41 + P_42 + P_43 + P_44 + P_45 + P_46 + P_47)as percepciones,(D_01 + D_10 + D_CB + D_02 + D_03 + D_04 + D_05 + D_06 + D_07 + D_08 + D_09 + D_11 + D_12 + D_13 + D_14 + D_15+ D_16 + D_17 + D_18 + D_19 + D_20 + D_21 + D_22 + D_23 + D_24 + D_25 + D_26 + D_27 + D_28 + D_29 + D_30 + D_31 + D_32+ D_33 + D_34 + D_35 + D_36 + D_37 + D_38 + D_39 + D_40 + D_41 + D_42 + D_01A + D_43 + D_44 + D_45 + D_46+D_47+D_48+D_49+D_50+D_51)as deducciones,plantel,d_25,d_26 from hojai where numeroquincena = '$quincena'  order by empleado";
	//$queEmp2 = "select rfc,concat(AP_PAT,' ',AP_MAT,' ',NOMBRE) as nombre,empleado,(P_01 + P_02 + P_03 + P_04 + P_05 + P_06 + P_07 + P_08 + P_09 + P_10 + P_11 + P_12 + P_13 + P_14 + P_15+ P_16 + P_17 + P_18 + P_19 + P_20 + P_21 + P_22 + P_23 + P_24 + P_25 + P_26 + P_27 + P_28 + P_29 + P_30 +P_DI + P_C1+ P_C2 + P_31 + P_32 + P_33 + P_MC + P_PG + P_PE + P_36 + P_37 + P_35 + P_38 + P_39 + P_40 + P_01A + P_01B + P_01C +P_01D + P_01E + P_34 + P_41 + P_42 + P_43 + P_44 + P_45 + P_46 + P_47)as percepciones,(D_01 + D_10 + D_CB + D_02 + D_03 + D_04 + D_05 + D_06 + D_07 + D_08 + D_09 + D_11 + D_12 + D_13 + D_14 + D_15+ D_16 + D_17 + D_18 + D_19 + D_20 + D_21 + D_22 + D_23 + D_24 + D_25 + D_26 + D_27 + D_28 + D_29 + D_30 + D_31 + D_32+ D_33 + D_34 + D_35 + D_36 + D_37 + D_38 + D_39 + D_40 + D_41 + D_42 + D_01A + D_43 + D_44 + D_45 + D_46+D_47+D_48+D_49+D_50+D_51)as deducciones,plantel,d_25,d_26 from hojaicp where numeroquincena = '$quincena'  order by empleado";

      ////////////////NUEVOS
	$queEmp = "select rfc,nombre,empleado,(P_01 + P_02 + P_03 + P_04 + P_05 + P_06 + P_07 + P_08 + P_09 + P_10 + P_11 + P_12 + P_13 + P_14 + P_15+ P_16 + P_17 + P_18 + P_19 + P_20 + P_21 + P_22 + P_23 + P_24 + P_25 + P_26 + P_27 + P_28 + P_29 + P_30 +P_DI + P_C1+ P_C2 + P_31 + P_32 + P_33 + P_MC + P_PG + P_PE + P_36 + P_37 + P_35 + P_38 + P_39 + P_40 + P_01A + P_01B + P_01C +P_01D + P_01E + P_34 + P_41 + P_42 + P_43 + P_44 + P_45 + P_46 + P_47+ ifnull(P_53,0) + ifnull(P_54,0))as percepciones,(D_01 + D_10 + D_CB + D_02 + D_03 + D_04 + D_05 + D_06 + D_07 + D_08 + D_09 + D_11 + D_12 + D_13 + D_14 + D_15+ D_16 + D_17 + D_18 + D_19 + D_20 + D_21 + D_22 + D_23 + D_24 + D_25 + D_26 + D_27 + D_28 + D_29 + D_30 + D_31 + D_32+ D_33 + D_34 + D_35 + D_36 + D_37 + D_38 + D_39 + D_40 + D_41 + D_42 + D_01A + D_43 + D_44 + D_45 + D_46+D_47+D_48+D_49+D_50+D_51)as deducciones,plantel,d_25,d_26 from hojai where numeroquincena = '$quincena'  order by empleado";
	$queEmp2 = "select rfc,nombre,empleado,(P_01 + P_02 + P_03 + P_04 + P_05 + P_06 + P_07 + P_08 + P_09 + P_10 + P_11 + P_12 + P_13 + P_14 + P_15+ P_16 + P_17 + P_18 + P_19 + P_20 + P_21 + P_22 + P_23 + P_24 + P_25 + P_26 + P_27 + P_28 + P_29 + P_30 +P_DI + P_C1+ P_C2 + P_31 + P_32 + P_33 + P_MC + P_PG + P_PE + P_36 + P_37 + P_35 + P_38 + P_39 + P_40 + P_01A + P_01B + P_01C +P_01D + P_01E + P_34 + P_41 + P_42 + P_43 + P_44 + P_45 + P_46 + P_47+ ifnull(P_53,0) + ifnull(P_54,0))as percepciones,(D_01 + D_10 + D_CB + D_02 + D_03 + D_04 + D_05 + D_06 + D_07 + D_08 + D_09 + D_11 + D_12 + D_13 + D_14 + D_15+ D_16 + D_17 + D_18 + D_19 + D_20 + D_21 + D_22 + D_23 + D_24 + D_25 + D_26 + D_27 + D_28 + D_29 + D_30 + D_31 + D_32+ D_33 + D_34 + D_35 + D_36 + D_37 + D_38 + D_39 + D_40 + D_41 + D_42 + D_01A + D_43 + D_44 + D_45 + D_46+D_47+D_48+D_49+D_50+D_51)as deducciones,plantel,d_25,d_26 from hojaicp where numeroquincena = '$quincena'  order by empleado";

	///////////////////////// NO CONTEMPLA CANCELADOS
	$resEmp = @mysql_query($queEmp,$conexion) or die(@mysql_error());
	$resEmp2 = @mysql_query($queEmp2,$conexion) or die(@mysql_error());
	
	$totEmp = @mysql_num_rows($resEmp);
	$numfilas = @mysql_affected_rows(); 
	$totEmp2 = @mysql_num_rows($resEmp2);
	
	
	require_once 'Spreadsheet/Excel/Writer.php';
	$reportenombre = "NETOS".$quincena;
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
	
	$worksheet =& $workbook->addWorksheet('NetosHojai'.$quincena);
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
	
	
	$worksheet->write(1,0,'RFC',$format_estadisticas3);
	$worksheet->write(1,1,'nombre',$format_estadisticas3);
	$worksheet->write(1,2,'empleado',$format_estadisticas3);
	$worksheet->write(1,3,'percepciones',$format_estadisticas3);
	$worksheet->write(1,4,'deducciones',$format_estadisticas3);
	$worksheet->write(1,5,'neto',$format_estadisticas3);
	$worksheet->write(1,6,'plantel',$format_estadisticas3);
	$worksheet->write(1,7,'d25',$format_estadisticas3);
	$worksheet->write(1,8,'d26',$format_estadisticas3);
	
	
	
	
	$aa=2;
	while($row = @mysql_fetch_array($resEmp)) 
	{ 
		
		$rfc = $row["rfc"];
		$nombre = $row["nombre"];
		$empleado = $row["empleado"];
		$percepciones = $row["percepciones"];
		$deducciones = $row["deducciones"];
		$plantel = $row["plantel"];
		$d25 = $row["d_25"];
		$d26 = $row["d_26"];
		
		$neto = round($percepciones - $deducciones,2);
		$worksheet->write($aa,0,$rfc,$format_estadisticas);
		$worksheet->write($aa,1,$nombre,$format_estadisticas);
		$worksheet->write($aa,2,$empleado,$format_estadisticas);
		$worksheet->write($aa,3,$percepciones,$decimal_format);
		$worksheet->write($aa,4,$deducciones,$decimal_format);
		$worksheet->write($aa,5,$neto,$decimal_format);
		$worksheet->write($aa,6,$plantel,$format_estadisticas);
		$worksheet->write($aa,7,$d25,$decimal_format);
		$worksheet->write($aa,8,$d26,$decimal_format);
		
		$aa++;
	}
	
	
	
	
	$worksheet =& $workbook->addWorksheet('NetosHojaiCP'.$quincena);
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
	
	
	$worksheet->write(1,0,'RFC',$format_estadisticas);
	$worksheet->write(1,1,'nombre',$format_estadisticas);
	$worksheet->write(1,2,'empleado',$format_estadisticas);
	$worksheet->write(1,3,'percepciones',$format_estadisticas);
	$worksheet->write(1,4,'deducciones',$format_estadisticas);
	$worksheet->write(1,5,'netoCP',$format_estadisticas);
	$worksheet->write(1,6,'netoSP',$format_estadisticas);
	$worksheet->write(1,7,'Diferencia',$format_estadisticas);
	$worksheet->write(1,8,'plantel',$format_estadisticas3);
	$worksheet->write(1,9,'d25',$format_estadisticas3);
	$worksheet->write(1,10,'d26',$format_estadisticas3);
	
	
	
	
	
	$aa=2;
	$bb=3;
	while($row = @mysql_fetch_array($resEmp2)) 
	{ 
		
		$rfc = $row["rfc"];
		$nombre = $row["nombre"];
		$empleado = $row["empleado"];
		$percepciones = $row["percepciones"];
		$deducciones = $row["deducciones"];
		$plantel = $row["plantel"];
		$d25 = $row["d_25"];
		$d26 = $row["d_26"];
		$neto = round($percepciones - $deducciones,2);
		$worksheet->write($aa,0,$rfc,$format_estadisticas);
		$worksheet->write($aa,1,$nombre,$format_estadisticas);
		$worksheet->write($aa,2,$empleado,$format_estadisticas);
		$worksheet->write($aa,3,$percepciones,$decimal_format);
		$worksheet->write($aa,4,$deducciones,$decimal_format);
		$worksheet->write($aa,5,$neto,$decimal_format);
		$worksheet->writeFormula($aa,6,"=NetosHojai".$quincena."!F".$bb,$decimal_format);
		$worksheet->writeFormula($aa,7,"=F".$bb."-G".$bb,$decimal_format);
	
		$worksheet->write($aa,8,$plantel,$format_estadisticas);
		$worksheet->write($aa,9,$d25,$decimal_format);
		$worksheet->write($aa,10,$d26,$decimal_format);
		$aa++;
		$bb++;
	}		  
	
// We still need to explicitly close the workbook
$workbook->close();
?> 

<?php
ob_end_flush();
?> 