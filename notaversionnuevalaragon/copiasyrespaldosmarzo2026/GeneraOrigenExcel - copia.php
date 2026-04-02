<?php
ob_start();
error_reporting (0);
set_time_limit(0);


$numero = $_POST["numero"];
$anual  = $_POST["anual"];
$quincena = $anual . $numero;
$quincena2 = $anual; 
$anoprueba = date("Y");
$conexion = @mysqli_connect('localhost', 'administrador' ,'chivas10', 'notatecnica');
$link = @mysqli_connect('localhost', 'administrador' ,'chivas10', 'notatecnica');
$conexionplanxper = @mysqli_connect('localhost', 'administrador' ,'chivas10', 'notatecnica');
if($numero == '01' or $numero == '03' or $numero == '05' or $numero == '07' or $numero == '09' or $numero == '11'
or $numero == '13' or $numero == '15' or $numero == '17' or $numero == '19' or $numero == '21' or $numero == '23')
{
	
$numeroquincenatexto = '1A QUINCENA DE';
}
else
{
$numeroquincenatexto = '2DA QUINCENA DE';	
}

if($numero == '01' or $numero == '02')
{
$mes = 'ENERO';
}
if($numero == '03' or $numero == '04')
{
$mes = 'FEBRERO';
}
if($numero == '05' or $numero == '06')
{
$mes = 'MARZO';
}
if($numero == '07' or $numero == '08')
{
$mes = 'ABRIL';
}
if($numero == '09' or $numero == '10')
{
$mes = 'MAYO';
}
if($numero == '11' or $numero == '12')
{
$mes = 'JUNIO';
}
if($numero == '13' or $numero == '14')
{
$mes = 'JULIO';
}
if($numero == '15' or $numero == '16')
{
$mes = 'AGOSTO';
}
if($numero == '17' or $numero == '18')
{
$mes = 'SEPTIEMBRE';
}
if($numero == '19' or $numero == '20')
{
$mes = 'OCTUBRE';
}		
if($numero == '21' or $numero == '22')
{
$mes = 'NOVIEMBRE';
}		
if($numero == '23' or $numero == '24')
{
$mes = 'DICIEMBRE';
}	


///////////////
//////////////
///////////////////////////////////
/////////////////////
require_once 'Spreadsheet/Excel/Writer.php';
//$reportenombre = "$numero"."ReporteTrimestral"."$anoprueba".".xls";
$reportenombre = "EdoDeOrigen".$quincena;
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

$worksheet =& $workbook->addWorksheet('EMSAD1');
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.5);

      $format_estadisticas =& $workbook->addFormat();
	  $format_estadisticas->setSize(12);
	  $format_estadisticas->setFontFamily('Calibri');
      $format_estadisticas->setBold();
	      
      $format_estadisticas3 =& $workbook->addFormat();
	  $format_estadisticas3->setSize(12);
	  $format_estadisticas3->setFontFamily('Calibri');
      $format_estadisticas3->setBold();
	  $format_estadisticas3->setAlign('center');
	  $format_estadisticas3->setFgColor('gray');


	$format_estadisticas2 =& $workbook->addFormat();
	  $format_estadisticas2 ->setSize(12);
	  $format_estadisticas2->setFontFamily('Calibri');
	  $format_estadisticas2->setBold();
	  $decimal_format =& $workbook->addFormat();
      $decimal_format->setNumFormat('_-\\'.$currency_symbol.'$ #,##0.00_-;"-'.$currency_symbol.'"$ #,##0.00_-;_-\\'.$currency_symbol.'$ -??_-;_-@_-');
      $decimal_format->setBold();
	 
	   $worksheet->setMerge(0, 1, 0, 4);
       $worksheet->setMerge(1, 1, 1, 4);
	   $worksheet->setMerge(2, 1, 2, 4);
	   $worksheet->setMerge(3, 1, 3, 4);
	   $worksheet->setMerge(4, 1, 4, 4);
	 
	   $worksheet->setColumn(0,0,40.71); 
	   $worksheet->setColumn(1,1,14.14);
       $worksheet->setColumn(2,2,31.86);
       $worksheet->setColumn(3,3,10.71);
       $worksheet->setColumn(4,4,23.14);	   
	 
	   $worksheet->insertBitmap(0,0,'Images/Sefi.bmp',0,0,.60,.60);
       $worksheet->write(0,1,'GOBIERNO DEL ESTADO DE GUERRERO',$format_estadisticas3);
	   $worksheet->write(1,1,'COLEGIO DE BACHILLERES',$format_estadisticas3);
	   $worksheet->write(2,1,'ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS',$format_estadisticas3);
	   $worksheet->write(3,1,$numeroquincenatexto.' '.$mes.' DEL '.$quincena2,$format_estadisticas3);
	   $worksheet->write(4,1,'PLANTELES EMSAD',$format_estadisticas3);
	   $worksheet->write(6,2,'PRESUPUESTADO',$format_estadisticas3);
	   $worksheet->write(6,4,'EJERCIDO',$format_estadisticas3);
	 
	 $worksheet->write(7,0,'CONCEPTOS GRAVABLES',$format_estadisticas);
	 $worksheet->write(7,1,'CLAVE',$format_estadisticas);
	 $worksheet->write(8,1,'P01',$format_estadisticas);
	 $worksheet->write(9,1,'P_01A',$format_estadisticas);
	 $worksheet->write(10,1,'P_01B',$format_estadisticas);
	 $worksheet->write(11,1,'P_01C',$format_estadisticas);
	 $worksheet->write(12,1,'P_01D',$format_estadisticas);
	 $worksheet->write(13,1,'P_01E',$format_estadisticas);
	 $worksheet->write(14,1,'P18',$format_estadisticas);
	 $worksheet->write(15,1,'P19',$format_estadisticas);
			  
	  
	 $worksheet->write(16,0,'SUMA',$format_estadisticas);
	 $worksheet->write(18,0,'CONCEPTOS NO GRAVABLES',$format_estadisticas);
	 
	 
	 $worksheet->write(18,1,'CLAVE',$format_estadisticas);
	 $worksheet->write(19,1,'P02',$format_estadisticas);
	 $worksheet->write(20,1,'P03',$format_estadisticas);
	 $worksheet->write(21,1,'P04',$format_estadisticas);
	 $worksheet->write(22,1,'P05',$format_estadisticas);
	 $worksheet->write(23,1,'P06',$format_estadisticas);
	 $worksheet->write(24,1,'P07',$format_estadisticas);
	 $worksheet->write(25,1,'P08',$format_estadisticas);
	 $worksheet->write(26,1,'P09',$format_estadisticas);
	 $worksheet->write(27,1,'P10',$format_estadisticas);
	 $worksheet->write(28,1,'P11',$format_estadisticas);
	 $worksheet->write(29,1,'P12',$format_estadisticas);
	 $worksheet->write(30,1,'P13',$format_estadisticas);
	 $worksheet->write(31,1,'P14',$format_estadisticas);
	 $worksheet->write(32,1,'P15',$format_estadisticas);
	 $worksheet->write(33,1,'P16',$format_estadisticas);
	 $worksheet->write(34,1,'P17',$format_estadisticas);
	 $worksheet->write(35,1,'P20',$format_estadisticas);
	 $worksheet->write(36,1,'P21',$format_estadisticas);
	 $worksheet->write(37,1,'P22',$format_estadisticas);
	 $worksheet->write(38,1,'P23',$format_estadisticas);
	 $worksheet->write(39,1,'P24',$format_estadisticas);
	 $worksheet->write(40,1,'P25',$format_estadisticas);
	 $worksheet->write(41,1,'P26',$format_estadisticas);
	 $worksheet->write(42,1,'P27',$format_estadisticas);
	 $worksheet->write(43,1,'P28',$format_estadisticas);
	 $worksheet->write(44,1,'P29',$format_estadisticas);
	 $worksheet->write(45,1,'P30',$format_estadisticas);
	 $worksheet->write(46,1,'P31',$format_estadisticas);
	 $worksheet->write(47,1,'P32',$format_estadisticas);
	 $worksheet->write(48,1,'P33',$format_estadisticas);
	 $worksheet->write(49,1,'P34',$format_estadisticas);
	 $worksheet->write(50,1,'P35',$format_estadisticas);
	 $worksheet->write(51,1,'P36',$format_estadisticas);
	 $worksheet->write(52,1,'P37',$format_estadisticas);
	 $worksheet->write(53,1,'P38',$format_estadisticas);
     $worksheet->write(54,1,'P39',$format_estadisticas);
	 $worksheet->write(55,1,'P40',$format_estadisticas);
	 $worksheet->write(56,1,'P41',$format_estadisticas);
	 $worksheet->write(57,1,'P42',$format_estadisticas);
	 $worksheet->write(58,1,'P43',$format_estadisticas);
	 $worksheet->write(59,1,'P44',$format_estadisticas);
	 $worksheet->write(60,1,'P45',$format_estadisticas);
	 $worksheet->write(61,1,'P46',$format_estadisticas);
	 $worksheet->write(62,1,'P47',$format_estadisticas);
	 $worksheet->write(63,1,'PPE',$format_estadisticas);
	 $worksheet->write(64,1,'PPG',$format_estadisticas);
	 $worksheet->write(66,0,'SUMA',$format_estadisticas);
	 $worksheet->write(67,0,'TOTAL PERCEPCIONES',$format_estadisticas);
	    $worksheet->write(69,0,'DEDUCCIONES',$format_estadisticas);
	    $worksheet->write(69,1,'CLAVE',$format_estadisticas);
		$worksheet->write(70,1,'D01',$format_estadisticas);
	    $worksheet->write(71,1,'D02',$format_estadisticas);
		$worksheet->write(72,1,'D03',$format_estadisticas);
		$worksheet->write(73,1,'D04',$format_estadisticas);
		$worksheet->write(74,1,'D05',$format_estadisticas);
		$worksheet->write(75,1,'D06',$format_estadisticas);
		$worksheet->write(76,1,'D07',$format_estadisticas);
		$worksheet->write(77,1,'D08',$format_estadisticas);
		$worksheet->write(78,1,'D09',$format_estadisticas);
		$worksheet->write(79,1,'D10',$format_estadisticas);
		$worksheet->write(80,1,'D11',$format_estadisticas);
		$worksheet->write(81,1,'D12',$format_estadisticas);
		$worksheet->write(82,1,'D13',$format_estadisticas);
		$worksheet->write(83,1,'D14',$format_estadisticas);
		$worksheet->write(84,1,'D15',$format_estadisticas);
		$worksheet->write(85,1,'D16',$format_estadisticas);
		$worksheet->write(86,1,'D17',$format_estadisticas);
		$worksheet->write(87,1,'D18',$format_estadisticas);
		$worksheet->write(88,1,'D19',$format_estadisticas);
		$worksheet->write(89,1,'D20',$format_estadisticas);
		$worksheet->write(90,1,'D21',$format_estadisticas);
		$worksheet->write(91,1,'D22',$format_estadisticas);
		$worksheet->write(92,1,'D23',$format_estadisticas);
		$worksheet->write(93,1,'D24',$format_estadisticas);
		$worksheet->write(94,1,'D25',$format_estadisticas);
		$worksheet->write(95,1,'D26',$format_estadisticas);
		$worksheet->write(96,1,'D27',$format_estadisticas);
		$worksheet->write(97,1,'D28',$format_estadisticas);
		$worksheet->write(98,1,'D29',$format_estadisticas);
		$worksheet->write(99,1,'D30',$format_estadisticas);
		$worksheet->write(100,1,'D31',$format_estadisticas);
		$worksheet->write(101,1,'D32',$format_estadisticas);
		$worksheet->write(102,1,'D33',$format_estadisticas);
		$worksheet->write(103,1,'D34',$format_estadisticas);
		$worksheet->write(104,1,'D35',$format_estadisticas);
		$worksheet->write(105,1,'D36',$format_estadisticas);
		$worksheet->write(106,1,'D37',$format_estadisticas);
		$worksheet->write(107,1,'D38',$format_estadisticas);
		$worksheet->write(108,1,'D39',$format_estadisticas);
		$worksheet->write(109,1,'D40',$format_estadisticas);
		$worksheet->write(110,1,'D41',$format_estadisticas);
		$worksheet->write(111,1,'D42',$format_estadisticas);
		$worksheet->write(112,1,'DCB',$format_estadisticas);
		



$worksheet->write(113,0,'TOTAL DEDUCCIONES',$format_estadisticas);
$worksheet->write(114,0,'NETO A RECIBIR',$format_estadisticas);
$queEmpEmsad = "SELECT SUM(P_01)   AS   P01,
SUM(P_01A)   AS   P_01A,
SUM(P_01B)   AS   P_01B,
SUM(P_01C)   AS   P_01C,
SUM(P_01D)   AS   P_01D,
SUM(P_01E)   AS   P_01E,
SUM(P_18)   AS   P18,
SUM(P_19)   AS   P19,
SUM(P_02)   AS   P02,
SUM(P_03)   AS   P03,
SUM(P_04)   AS   P04,
SUM(P_05)   AS   P05,
SUM(P_06)   AS   P06,
SUM(P_07)   AS   P07,
SUM(P_08)   AS   P08,
SUM(P_09)   AS   P09,
SUM(P_10)   AS   P10,
SUM(P_11)   AS   P11,
SUM(P_12)   AS   P12,
SUM(P_13)   AS   P13,
SUM(P_14)   AS   P14,
SUM(P_15)   AS   P15,
SUM(P_16)   AS   P16,
SUM(P_17)   AS   P17,
SUM(P_20)   AS   P20,
SUM(P_21)   AS   P21,
SUM(P_22)   AS   P22,
SUM(P_23)   AS   P23,
SUM(P_24)   AS   P24,
SUM(P_25)   AS   P25,
SUM(P_26)   AS   P26,
SUM(P_27)   AS   P27,
SUM(P_28)   AS   P28,
SUM(P_29)   AS   P29,
SUM(P_30)   AS   P30,
SUM(P_31)   AS   P31,
SUM(P_32)   AS   P32,
SUM(P_33)   AS   P33,
SUM(P_34)   AS   P34,
SUM(P_35)   AS   P35,
SUM(P_36)   AS   P36,
SUM(P_37)   AS   P37,
SUM(P_38)   AS   P38,
SUM(P_39)   AS   P39,
SUM(P_40)   AS   P40,
SUM(P_41)   AS   P41,
SUM(P_42)   AS   P42,
SUM(P_43)   AS   P43,
SUM(P_44)   AS   P44,
SUM(P_45)   AS   P45,
SUM(P_46)   AS   P46,
SUM(P_47)   AS   P47,
SUM(P_PE)   AS   PPE,
SUM(P_PG)   AS   PPG,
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
SUM(D_CB)   AS   DCB FROM hojai WHERE NUMEROQUINCENA = '$quincena' AND TPLANTEL = 'EMSAD'";
        $resEmpEmsad = @mysql_query($queEmpEmsad,$conexion) or die(mysql_error());
        $totEmpEmsad = @mysql_num_rows($resEmpEmsad);
        $numfilasEmsad = @mysql_affected_rows();        						
	
 
    
	 



while($row = @mysql_fetch_array($resEmpEmsad)) 
{ 



$P01=$row["P01"];
$P_01A=$row["P_01A"];
$P_01B=$row["P_01B"];
$P_01C=$row["P_01C"];
$P_01D=$row["P_01D"];
$P_01E=$row["P_01E"];
$P18=$row["P18"];
$P19=$row["P19"];
$P02=$row["P02"];
$P03=$row["P03"];
$P04=$row["P04"];
$P05=$row["P05"];
$P06=$row["P06"];
$P07=$row["P07"];
$P08=$row["P08"];
$P09=$row["P09"];
$P10=$row["P10"];
$P11=$row["P11"];
$P12=$row["P12"];
$P13=$row["P13"];
$P14=$row["P14"];
$P15=$row["P15"];
$P16=$row["P16"];
$P17=$row["P17"];
$P20=$row["P20"];
$P21=$row["P21"];
$P22=$row["P22"];
$P23=$row["P23"];
$P24=$row["P24"];
$P25=$row["P25"];
$P26=$row["P26"];
$P27=$row["P27"];
$P28=$row["P28"];
$P29=$row["P29"];
$P30=$row["P30"];
$P31=$row["P31"];
$P32=$row["P32"];
$P33=$row["P33"];
$P34=$row["P34"];
$P35=$row["P35"];
$P36=$row["P36"];
$P37=$row["P37"];
$P38=$row["P38"];
$P39=$row["P39"];
$P40=$row["P40"];
$P41=$row["P41"];
$P42=$row["P42"];
$P43=$row["P43"];
$P44=$row["P44"];
$P45=$row["P45"];
$P46=$row["P46"];
$P47=$row["P47"];
$PPE=$row["PPE"];
$PPG=$row["PPG"];


$D01=$row["D01"];
$D02=$row["D02"];
$D03=$row["D03"];
$D04=$row["D04"];
$D05=$row["D05"];
$D06=$row["D06"];
$D07=$row["D07"];
$D08=$row["D08"];
$D09=$row["D09"];
$D10=$row["D10"];
$D11=$row["D11"];
$D12=$row["D12"];
$D13=$row["D13"];
$D14=$row["D14"];
$D15=$row["D15"];
$D16=$row["D16"];
$D17=$row["D17"];
$D18=$row["D18"];
$D19=$row["D19"];
$D20=$row["D20"];
$D21=$row["D21"];
$D22=$row["D22"];
$D23=$row["D23"];
$D24=$row["D24"];
$D25=$row["D25"];
$D26=$row["D26"];
$D27=$row["D27"];
$D28=$row["D28"];
$D29=$row["D29"];
$D30=$row["D30"];
$D31=$row["D31"];
$D32=$row["D32"];
$D33=$row["D33"];
$D34=$row["D34"];
$D35=$row["D35"];
$D36=$row["D36"];
$D37=$row["D37"];
$D38=$row["D38"];
$D39=$row["D39"];
$D40=$row["D40"];
$D41=$row["D41"];
$D42=$row["D42"];
$DCB=$row["DCB"];



$worksheet->write(8,2,$P01,$decimal_format);
$worksheet->write(9,2,$P_01A,$decimal_format);
$worksheet->write(10,2,$P_01B,$decimal_format);
$worksheet->write(11,2,$P_01C,$decimal_format);
$worksheet->write(12,2,$P_01D,$decimal_format);
$worksheet->write(13,2,$P_01E,$decimal_format);
$worksheet->write(14,2,$P18,$decimal_format);
$worksheet->write(15,2,$P19,$decimal_format);
$worksheet->write(19,2,$P02,$decimal_format);
$worksheet->write(20,2,$P03,$decimal_format);
$worksheet->write(21,2,$P04,$decimal_format);
$worksheet->write(22,2,$P05,$decimal_format);
$worksheet->write(23,2,$P06,$decimal_format);
$worksheet->write(24,2,$P07,$decimal_format);
$worksheet->write(25,2,$P08,$decimal_format);
$worksheet->write(26,2,$P09,$decimal_format);
$worksheet->write(27,2,$P10,$decimal_format);
$worksheet->write(28,2,$P11,$decimal_format);
$worksheet->write(29,2,$P12,$decimal_format);
$worksheet->write(30,2,$P13,$decimal_format);
$worksheet->write(31,2,$P14,$decimal_format);
$worksheet->write(32,2,$P15,$decimal_format);
$worksheet->write(33,2,$P16,$decimal_format);
$worksheet->write(34,2,$P17,$decimal_format);
$worksheet->write(35,2,$P20,$decimal_format);
$worksheet->write(36,2,$P21,$decimal_format);
$worksheet->write(37,2,$P22,$decimal_format);
$worksheet->write(38,2,$P23,$decimal_format);
$worksheet->write(39,2,$P24,$decimal_format);
$worksheet->write(40,2,$P25,$decimal_format);
$worksheet->write(41,2,$P26,$decimal_format);
$worksheet->write(42,2,$P27,$decimal_format);
$worksheet->write(43,2,$P28,$decimal_format);
$worksheet->write(44,2,$P29,$decimal_format);
$worksheet->write(45,2,$P30,$decimal_format);
$worksheet->write(46,2,$P31,$decimal_format);
$worksheet->write(47,2,$P32,$decimal_format);
$worksheet->write(48,2,$P33,$decimal_format);
$worksheet->write(49,2,$P34,$decimal_format);
$worksheet->write(50,2,$P35,$decimal_format);
$worksheet->write(51,2,$P36,$decimal_format);
$worksheet->write(52,2,$P37,$decimal_format);
$worksheet->write(53,2,$P38,$decimal_format);
$worksheet->write(54,2,$P39,$decimal_format);
$worksheet->write(55,2,$P40,$decimal_format);
$worksheet->write(56,2,$P41,$decimal_format);
$worksheet->write(57,2,$P42,$decimal_format);
$worksheet->write(58,2,$P43,$decimal_format);
$worksheet->write(59,2,$P44,$decimal_format);
$worksheet->write(60,2,$P45,$decimal_format);
$worksheet->write(61,2,$P46,$decimal_format);
$worksheet->write(62,2,$P47,$decimal_format);
$worksheet->write(63,2,$PPE,$decimal_format);
$worksheet->write(64,2,$PPG,$decimal_format);
$worksheet->write(70,2,$D01,$decimal_format);
$worksheet->write(71,2,$D02,$decimal_format);
$worksheet->write(72,2,$D03,$decimal_format);
$worksheet->write(73,2,$D04,$decimal_format);
$worksheet->write(74,2,$D05,$decimal_format);
$worksheet->write(75,2,$D06,$decimal_format);
$worksheet->write(76,2,$D07,$decimal_format);
$worksheet->write(77,2,$D08,$decimal_format);
$worksheet->write(78,2,$D09,$decimal_format);
$worksheet->write(79,2,$D10,$decimal_format);
$worksheet->write(80,2,$D11,$decimal_format);
$worksheet->write(81,2,$D12,$decimal_format);
$worksheet->write(82,2,$D13,$decimal_format);
$worksheet->write(83,2,$D14,$decimal_format);
$worksheet->write(84,2,$D15,$decimal_format);
$worksheet->write(85,2,$D16,$decimal_format);
$worksheet->write(86,2,$D17,$decimal_format);
$worksheet->write(87,2,$D18,$decimal_format);
$worksheet->write(88,2,$D19,$decimal_format);
$worksheet->write(89,2,$D20,$decimal_format);
$worksheet->write(90,2,$D21,$decimal_format);
$worksheet->write(91,2,$D22,$decimal_format);
$worksheet->write(92,2,$D23,$decimal_format);
$worksheet->write(93,2,$D24,$decimal_format);
$worksheet->write(94,2,$D25,$decimal_format);
$worksheet->write(95,2,$D26,$decimal_format);
$worksheet->write(96,2,$D27,$decimal_format);
$worksheet->write(97,2,$D28,$decimal_format);
$worksheet->write(98,2,$D29,$decimal_format);
$worksheet->write(99,2,$D30,$decimal_format);
$worksheet->write(100,2,$D31,$decimal_format);
$worksheet->write(101,2,$D32,$decimal_format);
$worksheet->write(102,2,$D33,$decimal_format);
$worksheet->write(103,2,$D34,$decimal_format);
$worksheet->write(104,2,$D35,$decimal_format);
$worksheet->write(105,2,$D36,$decimal_format);
$worksheet->write(106,2,$D37,$decimal_format);
$worksheet->write(107,2,$D38,$decimal_format);
$worksheet->write(108,2,$D39,$decimal_format);
$worksheet->write(109,2,$D40,$decimal_format);
$worksheet->write(110,2,$D41,$decimal_format);
$worksheet->write(111,2,$D42,$decimal_format);
$worksheet->write(112,2,$DCB,$decimal_format);




}



$queEmpEmsadCP = "SELECT SUM(P_01)   AS   P01,
SUM(P_01A)   AS   P_01A,
SUM(P_01B)   AS   P_01B,
SUM(P_01C)   AS   P_01C,
SUM(P_01D)   AS   P_01D,
SUM(P_01E)   AS   P_01E,
SUM(P_18)   AS   P18,
SUM(P_19)   AS   P19,
SUM(P_02)   AS   P02,
SUM(P_03)   AS   P03,
SUM(P_04)   AS   P04,
SUM(P_05)   AS   P05,
SUM(P_06)   AS   P06,
SUM(P_07)   AS   P07,
SUM(P_08)   AS   P08,
SUM(P_09)   AS   P09,
SUM(P_10)   AS   P10,
SUM(P_11)   AS   P11,
SUM(P_12)   AS   P12,
SUM(P_13)   AS   P13,
SUM(P_14)   AS   P14,
SUM(P_15)   AS   P15,
SUM(P_16)   AS   P16,
SUM(P_17)   AS   P17,
SUM(P_20)   AS   P20,
SUM(P_21)   AS   P21,
SUM(P_22)   AS   P22,
SUM(P_23)   AS   P23,
SUM(P_24)   AS   P24,
SUM(P_25)   AS   P25,
SUM(P_26)   AS   P26,
SUM(P_27)   AS   P27,
SUM(P_28)   AS   P28,
SUM(P_29)   AS   P29,
SUM(P_30)   AS   P30,
SUM(P_31)   AS   P31,
SUM(P_32)   AS   P32,
SUM(P_33)   AS   P33,
SUM(P_34)   AS   P34,
SUM(P_35)   AS   P35,
SUM(P_36)   AS   P36,
SUM(P_37)   AS   P37,
SUM(P_38)   AS   P38,
SUM(P_39)   AS   P39,
SUM(P_40)   AS   P40,
SUM(P_41)   AS   P41,
SUM(P_42)   AS   P42,
SUM(P_43)   AS   P43,
SUM(P_44)   AS   P44,
SUM(P_45)   AS   P45,
SUM(P_46)   AS   P46,
SUM(P_47)   AS   P47,
SUM(P_PE)   AS   PPE,
SUM(P_PG)   AS   PPG,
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
SUM(D_CB)   AS   DCB FROM hojaicp WHERE NUMEROQUINCENA = '$quincena' AND TPLANTEL = 'EMSAD'";
        $resEmpEmsadCP = @mysql_query($queEmpEmsadCP,$conexion) or die(mysql_error());
        $totEmpEmsadCP = @mysql_num_rows($resEmpEmsadCP);
        $numfilasEmsadCP = @mysql_affected_rows(); 



while($row = @mysql_fetch_array($resEmpEmsadCP)) 
{ 



$P01=$row["P01"];
$P_01A=$row["P_01A"];
$P_01B=$row["P_01B"];
$P_01C=$row["P_01C"];
$P_01D=$row["P_01D"];
$P_01E=$row["P_01E"];
$P18=$row["P18"];
$P19=$row["P19"];
$P02=$row["P02"];
$P03=$row["P03"];
$P04=$row["P04"];
$P05=$row["P05"];
$P06=$row["P06"];
$P07=$row["P07"];
$P08=$row["P08"];
$P09=$row["P09"];
$P10=$row["P10"];
$P11=$row["P11"];
$P12=$row["P12"];
$P13=$row["P13"];
$P14=$row["P14"];
$P15=$row["P15"];
$P16=$row["P16"];
$P17=$row["P17"];
$P20=$row["P20"];
$P21=$row["P21"];
$P22=$row["P22"];
$P23=$row["P23"];
$P24=$row["P24"];
$P25=$row["P25"];
$P26=$row["P26"];
$P27=$row["P27"];
$P28=$row["P28"];
$P29=$row["P29"];
$P30=$row["P30"];
$P31=$row["P31"];
$P32=$row["P32"];
$P33=$row["P33"];
$P34=$row["P34"];
$P35=$row["P35"];
$P36=$row["P36"];
$P37=$row["P37"];
$P38=$row["P38"];
$P39=$row["P39"];
$P40=$row["P40"];
$P41=$row["P41"];
$P42=$row["P42"];
$P43=$row["P43"];
$P44=$row["P44"];
$P45=$row["P45"];
$P46=$row["P46"];
$P47=$row["P47"];
$PPE=$row["PPE"];
$PPG=$row["PPG"];


$D01=$row["D01"];
$D02=$row["D02"];
$D03=$row["D03"];
$D04=$row["D04"];
$D05=$row["D05"];
$D06=$row["D06"];
$D07=$row["D07"];
$D08=$row["D08"];
$D09=$row["D09"];
$D10=$row["D10"];
$D11=$row["D11"];
$D12=$row["D12"];
$D13=$row["D13"];
$D14=$row["D14"];
$D15=$row["D15"];
$D16=$row["D16"];
$D17=$row["D17"];
$D18=$row["D18"];
$D19=$row["D19"];
$D20=$row["D20"];
$D21=$row["D21"];
$D22=$row["D22"];
$D23=$row["D23"];
$D24=$row["D24"];
$D25=$row["D25"];
$D26=$row["D26"];
$D27=$row["D27"];
$D28=$row["D28"];
$D29=$row["D29"];
$D30=$row["D30"];
$D31=$row["D31"];
$D32=$row["D32"];
$D33=$row["D33"];
$D34=$row["D34"];
$D35=$row["D35"];
$D36=$row["D36"];
$D37=$row["D37"];
$D38=$row["D38"];
$D39=$row["D39"];
$D40=$row["D40"];
$D41=$row["D41"];
$D42=$row["D42"];
$DCB=$row["DCB"];



$worksheet->write(8,4,$P01,$decimal_format);
$worksheet->write(9,4,$P_01A,$decimal_format);
$worksheet->write(10,4,$P_01B,$decimal_format);
$worksheet->write(11,4,$P_01C,$decimal_format);
$worksheet->write(12,4,$P_01D,$decimal_format);
$worksheet->write(13,4,$P_01E,$decimal_format);
$worksheet->write(14,4,$P18,$decimal_format);
$worksheet->write(15,4,$P19,$decimal_format);
$worksheet->write(19,4,$P02,$decimal_format);
$worksheet->write(20,4,$P03,$decimal_format);
$worksheet->write(21,4,$P04,$decimal_format);
$worksheet->write(22,4,$P05,$decimal_format);
$worksheet->write(23,4,$P06,$decimal_format);
$worksheet->write(24,4,$P07,$decimal_format);
$worksheet->write(25,4,$P08,$decimal_format);
$worksheet->write(26,4,$P09,$decimal_format);
$worksheet->write(27,4,$P10,$decimal_format);
$worksheet->write(28,4,$P11,$decimal_format);
$worksheet->write(29,4,$P12,$decimal_format);
$worksheet->write(30,4,$P13,$decimal_format);
$worksheet->write(31,4,$P14,$decimal_format);
$worksheet->write(32,4,$P15,$decimal_format);
$worksheet->write(33,4,$P16,$decimal_format);
$worksheet->write(34,4,$P17,$decimal_format);
$worksheet->write(35,4,$P20,$decimal_format);
$worksheet->write(36,4,$P21,$decimal_format);
$worksheet->write(37,4,$P22,$decimal_format);
$worksheet->write(38,4,$P23,$decimal_format);
$worksheet->write(39,4,$P24,$decimal_format);
$worksheet->write(40,4,$P25,$decimal_format);
$worksheet->write(41,4,$P26,$decimal_format);
$worksheet->write(42,4,$P27,$decimal_format);
$worksheet->write(43,4,$P28,$decimal_format);
$worksheet->write(44,4,$P29,$decimal_format);
$worksheet->write(45,4,$P30,$decimal_format);
$worksheet->write(46,4,$P31,$decimal_format);
$worksheet->write(47,4,$P32,$decimal_format);
$worksheet->write(48,4,$P33,$decimal_format);
$worksheet->write(49,4,$P34,$decimal_format);
$worksheet->write(50,4,$P35,$decimal_format);
$worksheet->write(51,4,$P36,$decimal_format);
$worksheet->write(52,4,$P37,$decimal_format);
$worksheet->write(53,4,$P38,$decimal_format);
$worksheet->write(54,4,$P39,$decimal_format);
$worksheet->write(55,4,$P40,$decimal_format);
$worksheet->write(56,4,$P41,$decimal_format);
$worksheet->write(57,4,$P42,$decimal_format);
$worksheet->write(58,4,$P43,$decimal_format);
$worksheet->write(59,4,$P44,$decimal_format);
$worksheet->write(60,4,$P45,$decimal_format);
$worksheet->write(61,4,$P46,$decimal_format);
$worksheet->write(62,4,$P47,$decimal_format);
$worksheet->write(63,4,$PPE,$decimal_format);
$worksheet->write(64,4,$PPG,$decimal_format);
$worksheet->write(70,4,$D01,$decimal_format);
$worksheet->write(71,4,$D02,$decimal_format);
$worksheet->write(72,4,$D03,$decimal_format);
$worksheet->write(73,4,$D04,$decimal_format);
$worksheet->write(74,4,$D05,$decimal_format);
$worksheet->write(75,4,$D06,$decimal_format);
$worksheet->write(76,4,$D07,$decimal_format);
$worksheet->write(77,4,$D08,$decimal_format);
$worksheet->write(78,4,$D09,$decimal_format);
$worksheet->write(79,4,$D10,$decimal_format);
$worksheet->write(80,4,$D11,$decimal_format);
$worksheet->write(81,4,$D12,$decimal_format);
$worksheet->write(82,4,$D13,$decimal_format);
$worksheet->write(83,4,$D14,$decimal_format);
$worksheet->write(84,4,$D15,$decimal_format);
$worksheet->write(85,4,$D16,$decimal_format);
$worksheet->write(86,4,$D17,$decimal_format);
$worksheet->write(87,4,$D18,$decimal_format);
$worksheet->write(88,4,$D19,$decimal_format);
$worksheet->write(89,4,$D20,$decimal_format);
$worksheet->write(90,4,$D21,$decimal_format);
$worksheet->write(91,4,$D22,$decimal_format);
$worksheet->write(92,4,$D23,$decimal_format);
$worksheet->write(93,4,$D24,$decimal_format);
$worksheet->write(94,4,$D25,$decimal_format);
$worksheet->write(95,4,$D26,$decimal_format);
$worksheet->write(96,4,$D27,$decimal_format);
$worksheet->write(97,4,$D28,$decimal_format);
$worksheet->write(98,4,$D29,$decimal_format);
$worksheet->write(99,4,$D30,$decimal_format);
$worksheet->write(100,4,$D31,$decimal_format);
$worksheet->write(101,4,$D32,$decimal_format);
$worksheet->write(102,4,$D33,$decimal_format);
$worksheet->write(103,4,$D34,$decimal_format);
$worksheet->write(104,4,$D35,$decimal_format);
$worksheet->write(105,4,$D36,$decimal_format);
$worksheet->write(106,4,$D37,$decimal_format);
$worksheet->write(107,4,$D38,$decimal_format);
$worksheet->write(108,4,$D39,$decimal_format);
$worksheet->write(109,4,$D40,$decimal_format);
$worksheet->write(110,4,$D41,$decimal_format);
$worksheet->write(111,4,$D42,$decimal_format);
$worksheet->write(112,4,$DCB,$decimal_format);
}
		
	
$worksheet->writeFormula(16,2,  "=SUM(C9:C16)",$decimal_format);
$worksheet->writeFormula(16,4,  "=SUM(E9:E16)",$decimal_format);


$worksheet->writeFormula(66,2,  "=SUM(C18:C65)",$decimal_format);
$worksheet->writeFormula(66,4,  "=SUM(E18:E65)",$decimal_format);

$worksheet->writeFormula(67,2,  "=SUM(C17+C67)",$decimal_format);
$worksheet->writeFormula(67,4,  "=SUM(E17+E67)",$decimal_format);


$worksheet->writeFormula(113,2,  "=SUM(C71:C113)",$decimal_format);
$worksheet->writeFormula(113,4,  "=SUM(E71:E113)",$decimal_format);		

$worksheet->writeFormula(114,2,  "=C68-C114",$decimal_format);
$worksheet->writeFormula(114,4,  "=E68-E114",$decimal_format);				  
									





$worksheet =& $workbook->addWorksheet('EMSAD2');
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.25);
$format_estadisticas =& $workbook->addFormat();
$format_estadisticas->setSize(13);
$format_estadisticas->setBold();
	 
$format_estadisticas->setFontFamily('Calibri');
$format_estadisticas2 =& $workbook->addFormat();
$format_estadisticas2 ->setSize(13);
$format_estadisticas2->setFontFamily('Calibri');
$format_estadisticas2->setBold();

$format_estadisticas3 =& $workbook->addFormat();
$format_estadisticas3->setSize(12);
$format_estadisticas3->setFontFamily('Calibri');
$format_estadisticas3->setBold();
$format_estadisticas3->setAlign('center');
$format_estadisticas3->setFgColor('gray');

	 
$decimal_format =& $workbook->addFormat();
$decimal_format->setNumFormat('_-\\'.$currency_symbol.'$ #,##0.00_-;"-'.$currency_symbol.'"$ #,##0.00_-;_-\\'.$currency_symbol.'$ -??_-;_-@_-');
$decimal_format->setBold();
	
	  
       $worksheet->setMerge(0, 1, 0, 3);
       $worksheet->setMerge(1, 1, 1, 3);
	   $worksheet->setMerge(2, 1, 2, 3);
	   $worksheet->setMerge(3, 1, 3, 3);
	   $worksheet->setMerge(4, 1, 4, 3);
	 
	   $worksheet->setColumn(0,0,59); 
	   $worksheet->setColumn(1,1,20);
       $worksheet->setColumn(2,2,24);
       $worksheet->setColumn(3,3,24);
       $worksheet->setColumn(4,4,23.14);	   
	 
	   $worksheet->insertBitmap(0,0,'Images/Sefi.bmp',0,0,.60,.60);
       $worksheet->write(0,1,'GOBIERNO DEL ESTADO DE GUERRERO',$format_estadisticas3);
	   $worksheet->write(1,1,'COLEGIO DE BACHILLERES',$format_estadisticas3);
	   $worksheet->write(2,1,'ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS',$format_estadisticas3);
	   $worksheet->write(3,1,$numeroquincenatexto.' '.$mes.' DEL '.$quincena2,$format_estadisticas3);
	   $worksheet->write(4,1,'PLANTELES EMSAD',$format_estadisticas3);
	   $worksheet->write(6,1,'PRESUPUESTADO',$format_estadisticas3);
	   $worksheet->write(6,2,'EJERCIDO',$format_estadisticas3);
       $worksheet->write(6,3,'SUPERAVIT/DEFICIT',$format_estadisticas3);
         
	   $worksheet->write(9,0,'CONCEPTOS GRAVADOS ISSSTE',$format_estadisticas);
	   $worksheet->writeFormula(9,1,"=EMSAD1!C17",$decimal_format);
       $worksheet->writeFormula(9,2,"=EMSAD1!E17",$decimal_format);
       $worksheet->writeFormula(9,3,"=B10-C10",$decimal_format);	
	   $worksheet->write(11,0,' D-03  SEG. DE SALUD Y ACTIVOS  ISSSTE 7.375%',$format_estadisticas);
	   $worksheet->writeFormula(11,1,"=(B10*7.375)/100",$decimal_format);
       $worksheet->writeFormula(11,2,"=(C10*7.375)/100",$decimal_format);
       $worksheet->writeFormula(11,3,"=B12-C12",$decimal_format);


	  $worksheet->write(12,0,' D-21  SEG.DE SALUD PENSIONADOS  ISSSTE 0.72% ',$format_estadisticas);
      $worksheet->writeFormula(12,1,"=(B10*0.72)/100",$decimal_format);
      $worksheet->writeFormula(12,2,"=(C10*0.72)/100",$decimal_format);
      $worksheet->writeFormula(12,3,"=B13-C13",$decimal_format);
	

	   $worksheet->write(13,0,'          RIESGO DE TRABAJO 0.75% ',$format_estadisticas);
	   $worksheet->writeFormula(13,1,"=(B10*0.75)/100",$decimal_format);
       $worksheet->writeFormula(13,2,"=(C10*0.75)/100",$decimal_format);
       $worksheet->writeFormula(13,3,"=B14-C14",$decimal_format);
	
	   
	   $worksheet->write(14,0,' D-04  SEG. DE RET.CESANTIA EN EDAD AVANZADA 5.175% ',$format_estadisticas);
	   $worksheet->writeFormula(14,1,"=(B10*5.175)/100",$decimal_format);
       $worksheet->writeFormula(14,2,"=(C10*5.175)/100",$decimal_format);
       $worksheet->writeFormula(14,3,"=B15-C15",$decimal_format);
	  

	  $worksheet->write(15,0,' D-22  SEG. DE INVALIDEZ Y VIDA 0.625% ',$format_estadisticas);
       $worksheet->writeFormula(15,1,"=(B10*0.625)/100",$decimal_format);
       $worksheet->writeFormula(15,2,"=(C10*0.625)/100",$decimal_format);
       $worksheet->writeFormula(15,3,"=B16-C16",$decimal_format);
	

	  $worksheet->write(16,0,' D-23  SERV. SOC. Y CULTURALES ISSSTE 0.5 ',$format_estadisticas);
       $worksheet->writeFormula(16,1,"=(B10*0.5)/100",$decimal_format);
       $worksheet->writeFormula(16,2,"=(C10*0.5)/100",$decimal_format);
       $worksheet->writeFormula(16,3,"=B17-C17",$decimal_format);
	

	  $worksheet->write(17,0,'          FOVISSTE 5% ',$format_estadisticas);
       $worksheet->writeFormula(17,1,"=(B10*5)/100",$decimal_format);
       $worksheet->writeFormula(17,2,"=(C10*5)/100",$decimal_format);
       $worksheet->writeFormula(17,3,"=B18-C18",$decimal_format);
	  

	  $worksheet->write(19,0,' APORTACIÓN AL PROGRAMA ',$format_estadisticas);
	  
      $worksheet->writeFormula(19,3,"=SUM(D10:D19)",$decimal_format);
	  $worksheet->writeFormula(19,2,"=D20",$decimal_format);
	  
	  
	  
	   $worksheet->write(21,0,' TOTALES ',$format_estadisticas);
	   $worksheet->writeFormula(21,1,"=SUM(B10:B21)",$decimal_format);
       $worksheet->writeFormula(21,2,"=SUM(C10:C21)",$decimal_format);
       
	   
	   
	   
	   $worksheet->write(23,0,' APORTACIÓN A PREVISION SOCIAL ',$format_estadisticas);
	  $worksheet->writeFormula(23,1,"=D20",$decimal_format);
	   
	   
	   $worksheet->write(25,0,' PPE Y PPG ',$format_estadisticas);
	  $worksheet->writeFormula(25,1,"=EMSAD1!E64+EMSAD1!E65",$decimal_format);
	  

	  $worksheet->write(27,0,' PREV. SOCIAL CONTINGENTE ',$format_estadisticas);
	  $worksheet->writeFormula(27,1,"=B24-B26",$decimal_format);
	 
	    
		
/////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////COOPERACION
$worksheet =& $workbook->addWorksheet('COOPERACION1');
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.5);

      $format_estadisticas =& $workbook->addFormat();
	  $format_estadisticas->setSize(12);
	  $format_estadisticas->setFontFamily('Calibri');
      $format_estadisticas->setBold();
	      
	 $format_estadisticas2 =& $workbook->addFormat();
	  $format_estadisticas2 ->setSize(12);
	  $format_estadisticas2->setFontFamily('Calibri');
	   $format_estadisticas2->setBold();
	   
	   $format_estadisticas3 =& $workbook->addFormat();
$format_estadisticas3->setSize(12);
$format_estadisticas3->setFontFamily('Calibri');
$format_estadisticas3->setBold();
$format_estadisticas3->setAlign('center');
$format_estadisticas3->setFgColor('gray');
	 
	  $decimal_format =& $workbook->addFormat();
      $decimal_format->setNumFormat('_-\\'.$currency_symbol.'$ #,##0.00_-;"-'.$currency_symbol.'"$ #,##0.00_-;_-\\'.$currency_symbol.'$ -??_-;_-@_-');
      $decimal_format->setBold();
	      
	  $worksheet->setMerge(0, 1, 0, 4);
       $worksheet->setMerge(1, 1, 1, 4);
	   $worksheet->setMerge(2, 1, 2, 4);
	   $worksheet->setMerge(3, 1, 3, 4);
	   $worksheet->setMerge(4, 1, 4, 4);
	 
	   $worksheet->setColumn(0,0,40.71); 
	   $worksheet->setColumn(1,1,14.14);
       $worksheet->setColumn(2,2,31.86);
       $worksheet->setColumn(3,3,10.71);
       $worksheet->setColumn(4,4,23.14);	   
	 
	   $worksheet->insertBitmap(0,0,'Images/Sefi.bmp',0,0,.60,.60);
       $worksheet->write(0,1,'GOBIERNO DEL ESTADO DE GUERRERO',$format_estadisticas3);
	   $worksheet->write(1,1,'COLEGIO DE BACHILLERES',$format_estadisticas3);
	   $worksheet->write(2,1,'ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS',$format_estadisticas3);
	   $worksheet->write(3,1,$numeroquincenatexto.' '.$mes.' DEL '.$quincena2,$format_estadisticas3);
	   $worksheet->write(4,1,'PLANTELES COOPERACION',$format_estadisticas3);
	   $worksheet->write(6,2,'PRESUPUESTADO',$format_estadisticas3);
	   $worksheet->write(6,4,'EJERCIDO',$format_estadisticas3);
	 
	 $worksheet->write(7,0,'CONCEPTOS GRAVABLES',$format_estadisticas);
	 $worksheet->write(7,1,'CLAVE',$format_estadisticas);
	 $worksheet->write(8,1,'P01',$format_estadisticas);
	 $worksheet->write(9,1,'P_01A',$format_estadisticas);
	 $worksheet->write(10,1,'P_01B',$format_estadisticas);
	 $worksheet->write(11,1,'P_01C',$format_estadisticas);
	 $worksheet->write(12,1,'P_01D',$format_estadisticas);
	 $worksheet->write(13,1,'P_01E',$format_estadisticas);
	 $worksheet->write(14,1,'P18',$format_estadisticas);
	 $worksheet->write(15,1,'P19',$format_estadisticas);
			  
	  
	 $worksheet->write(16,0,'SUMA',$format_estadisticas);
	 $worksheet->write(18,0,'CONCEPTOS NO GRAVABLES',$format_estadisticas);
	 
	 
	 $worksheet->write(18,1,'CLAVE',$format_estadisticas);
	 $worksheet->write(19,1,'P02',$format_estadisticas);
	 $worksheet->write(20,1,'P03',$format_estadisticas);
	 $worksheet->write(21,1,'P04',$format_estadisticas);
	 $worksheet->write(22,1,'P05',$format_estadisticas);
	 $worksheet->write(23,1,'P06',$format_estadisticas);
	 $worksheet->write(24,1,'P07',$format_estadisticas);
	 $worksheet->write(25,1,'P08',$format_estadisticas);
	 $worksheet->write(26,1,'P09',$format_estadisticas);
	 $worksheet->write(27,1,'P10',$format_estadisticas);
	 $worksheet->write(28,1,'P11',$format_estadisticas);
	 $worksheet->write(29,1,'P12',$format_estadisticas);
	 $worksheet->write(30,1,'P13',$format_estadisticas);
	 $worksheet->write(31,1,'P14',$format_estadisticas);
	 $worksheet->write(32,1,'P15',$format_estadisticas);
	 $worksheet->write(33,1,'P16',$format_estadisticas);
	 $worksheet->write(34,1,'P17',$format_estadisticas);
	 $worksheet->write(35,1,'P20',$format_estadisticas);
	 $worksheet->write(36,1,'P21',$format_estadisticas);
	 $worksheet->write(37,1,'P22',$format_estadisticas);
	 $worksheet->write(38,1,'P23',$format_estadisticas);
	 $worksheet->write(39,1,'P24',$format_estadisticas);
	 $worksheet->write(40,1,'P25',$format_estadisticas);
	 $worksheet->write(41,1,'P26',$format_estadisticas);
	 $worksheet->write(42,1,'P27',$format_estadisticas);
	 $worksheet->write(43,1,'P28',$format_estadisticas);
	 $worksheet->write(44,1,'P29',$format_estadisticas);
	 $worksheet->write(45,1,'P30',$format_estadisticas);
	 $worksheet->write(46,1,'P31',$format_estadisticas);
	 $worksheet->write(47,1,'P32',$format_estadisticas);
	 $worksheet->write(48,1,'P33',$format_estadisticas);
	 $worksheet->write(49,1,'P34',$format_estadisticas);
	 $worksheet->write(50,1,'P35',$format_estadisticas);
	 $worksheet->write(51,1,'P36',$format_estadisticas);
	 $worksheet->write(52,1,'P37',$format_estadisticas);
	 $worksheet->write(53,1,'P38',$format_estadisticas);
     $worksheet->write(54,1,'P39',$format_estadisticas);
	 $worksheet->write(55,1,'P40',$format_estadisticas);
	 $worksheet->write(56,1,'P41',$format_estadisticas);
	 $worksheet->write(57,1,'P42',$format_estadisticas);
	 $worksheet->write(58,1,'P43',$format_estadisticas);
	 $worksheet->write(59,1,'P44',$format_estadisticas);
	 $worksheet->write(60,1,'P45',$format_estadisticas);
	 $worksheet->write(61,1,'P46',$format_estadisticas);
	 $worksheet->write(62,1,'P47',$format_estadisticas);
	 $worksheet->write(63,1,'PPE',$format_estadisticas);
	 $worksheet->write(64,1,'PPG',$format_estadisticas);
	 $worksheet->write(66,0,'SUMA',$format_estadisticas);
	 $worksheet->write(67,0,'TOTAL PERCEPCIONES',$format_estadisticas);
	    $worksheet->write(69,0,'DEDUCCIONES',$format_estadisticas);
	    $worksheet->write(69,1,'CLAVE',$format_estadisticas);
		$worksheet->write(70,1,'D01',$format_estadisticas);
	    $worksheet->write(71,1,'D02',$format_estadisticas);
		$worksheet->write(72,1,'D03',$format_estadisticas);
		$worksheet->write(73,1,'D04',$format_estadisticas);
		$worksheet->write(74,1,'D05',$format_estadisticas);
		$worksheet->write(75,1,'D06',$format_estadisticas);
		$worksheet->write(76,1,'D07',$format_estadisticas);
		$worksheet->write(77,1,'D08',$format_estadisticas);
		$worksheet->write(78,1,'D09',$format_estadisticas);
		$worksheet->write(79,1,'D10',$format_estadisticas);
		$worksheet->write(80,1,'D11',$format_estadisticas);
		$worksheet->write(81,1,'D12',$format_estadisticas);
		$worksheet->write(82,1,'D13',$format_estadisticas);
		$worksheet->write(83,1,'D14',$format_estadisticas);
		$worksheet->write(84,1,'D15',$format_estadisticas);
		$worksheet->write(85,1,'D16',$format_estadisticas);
		$worksheet->write(86,1,'D17',$format_estadisticas);
		$worksheet->write(87,1,'D18',$format_estadisticas);
		$worksheet->write(88,1,'D19',$format_estadisticas);
		$worksheet->write(89,1,'D20',$format_estadisticas);
		$worksheet->write(90,1,'D21',$format_estadisticas);
		$worksheet->write(91,1,'D22',$format_estadisticas);
		$worksheet->write(92,1,'D23',$format_estadisticas);
		$worksheet->write(93,1,'D24',$format_estadisticas);
		$worksheet->write(94,1,'D25',$format_estadisticas);
		$worksheet->write(95,1,'D26',$format_estadisticas);
		$worksheet->write(96,1,'D27',$format_estadisticas);
		$worksheet->write(97,1,'D28',$format_estadisticas);
		$worksheet->write(98,1,'D29',$format_estadisticas);
		$worksheet->write(99,1,'D30',$format_estadisticas);
		$worksheet->write(100,1,'D31',$format_estadisticas);
		$worksheet->write(101,1,'D32',$format_estadisticas);
		$worksheet->write(102,1,'D33',$format_estadisticas);
		$worksheet->write(103,1,'D34',$format_estadisticas);
		$worksheet->write(104,1,'D35',$format_estadisticas);
		$worksheet->write(105,1,'D36',$format_estadisticas);
		$worksheet->write(106,1,'D37',$format_estadisticas);
		$worksheet->write(107,1,'D38',$format_estadisticas);
		$worksheet->write(108,1,'D39',$format_estadisticas);
		$worksheet->write(109,1,'D40',$format_estadisticas);
		$worksheet->write(110,1,'D41',$format_estadisticas);
		$worksheet->write(111,1,'D42',$format_estadisticas);
		$worksheet->write(112,1,'DCB',$format_estadisticas);
		



$worksheet->write(113,0,'TOTAL DEDUCCIONES',$format_estadisticas);
$worksheet->write(114,0,'NETO A RECIBIR',$format_estadisticas);
$queEmpCooperacion = "SELECT SUM(P_01)   AS   P01,
SUM(P_01A)   AS   P_01A,
SUM(P_01B)   AS   P_01B,
SUM(P_01C)   AS   P_01C,
SUM(P_01D)   AS   P_01D,
SUM(P_01E)   AS   P_01E,
SUM(P_18)   AS   P18,
SUM(P_19)   AS   P19,
SUM(P_02)   AS   P02,
SUM(P_03)   AS   P03,
SUM(P_04)   AS   P04,
SUM(P_05)   AS   P05,
SUM(P_06)   AS   P06,
SUM(P_07)   AS   P07,
SUM(P_08)   AS   P08,
SUM(P_09)   AS   P09,
SUM(P_10)   AS   P10,
SUM(P_11)   AS   P11,
SUM(P_12)   AS   P12,
SUM(P_13)   AS   P13,
SUM(P_14)   AS   P14,
SUM(P_15)   AS   P15,
SUM(P_16)   AS   P16,
SUM(P_17)   AS   P17,
SUM(P_20)   AS   P20,
SUM(P_21)   AS   P21,
SUM(P_22)   AS   P22,
SUM(P_23)   AS   P23,
SUM(P_24)   AS   P24,
SUM(P_25)   AS   P25,
SUM(P_26)   AS   P26,
SUM(P_27)   AS   P27,
SUM(P_28)   AS   P28,
SUM(P_29)   AS   P29,
SUM(P_30)   AS   P30,
SUM(P_31)   AS   P31,
SUM(P_32)   AS   P32,
SUM(P_33)   AS   P33,
SUM(P_34)   AS   P34,
SUM(P_35)   AS   P35,
SUM(P_36)   AS   P36,
SUM(P_37)   AS   P37,
SUM(P_38)   AS   P38,
SUM(P_39)   AS   P39,
SUM(P_40)   AS   P40,
SUM(P_41)   AS   P41,
SUM(P_42)   AS   P42,
SUM(P_43)   AS   P43,
SUM(P_44)   AS   P44,
SUM(P_45)   AS   P45,
SUM(P_46)   AS   P46,
SUM(P_47)   AS   P47,
SUM(P_PE)   AS   PPE,
SUM(P_PG)   AS   PPG,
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
SUM(D_CB)   AS   DCB FROM hojai WHERE NUMEROQUINCENA = '$quincena' AND TPLANTEL = 'COOPERACION'";
        $resEmpCooperacion = @mysql_query($queEmpCooperacion,$conexion) or die(mysql_error());
        $totEmpCooperacion = @mysql_num_rows($resEmpCooperacion);
        $numfilasCooperacion = @mysql_affected_rows();        						
	
 
    
	 



while($row = @mysql_fetch_array($resEmpCooperacion)) 
{ 



$P01=$row["P01"];
$P_01A=$row["P_01A"];
$P_01B=$row["P_01B"];
$P_01C=$row["P_01C"];
$P_01D=$row["P_01D"];
$P_01E=$row["P_01E"];
$P18=$row["P18"];
$P19=$row["P19"];
$P02=$row["P02"];
$P03=$row["P03"];
$P04=$row["P04"];
$P05=$row["P05"];
$P06=$row["P06"];
$P07=$row["P07"];
$P08=$row["P08"];
$P09=$row["P09"];
$P10=$row["P10"];
$P11=$row["P11"];
$P12=$row["P12"];
$P13=$row["P13"];
$P14=$row["P14"];
$P15=$row["P15"];
$P16=$row["P16"];
$P17=$row["P17"];
$P20=$row["P20"];
$P21=$row["P21"];
$P22=$row["P22"];
$P23=$row["P23"];
$P24=$row["P24"];
$P25=$row["P25"];
$P26=$row["P26"];
$P27=$row["P27"];
$P28=$row["P28"];
$P29=$row["P29"];
$P30=$row["P30"];
$P31=$row["P31"];
$P32=$row["P32"];
$P33=$row["P33"];
$P34=$row["P34"];
$P35=$row["P35"];
$P36=$row["P36"];
$P37=$row["P37"];
$P38=$row["P38"];
$P39=$row["P39"];
$P40=$row["P40"];
$P41=$row["P41"];
$P42=$row["P42"];
$P43=$row["P43"];
$P44=$row["P44"];
$P45=$row["P45"];
$P46=$row["P46"];
$P47=$row["P47"];
$PPE=$row["PPE"];
$PPG=$row["PPG"];


$D01=$row["D01"];
$D02=$row["D02"];
$D03=$row["D03"];
$D04=$row["D04"];
$D05=$row["D05"];
$D06=$row["D06"];
$D07=$row["D07"];
$D08=$row["D08"];
$D09=$row["D09"];
$D10=$row["D10"];
$D11=$row["D11"];
$D12=$row["D12"];
$D13=$row["D13"];
$D14=$row["D14"];
$D15=$row["D15"];
$D16=$row["D16"];
$D17=$row["D17"];
$D18=$row["D18"];
$D19=$row["D19"];
$D20=$row["D20"];
$D21=$row["D21"];
$D22=$row["D22"];
$D23=$row["D23"];
$D24=$row["D24"];
$D25=$row["D25"];
$D26=$row["D26"];
$D27=$row["D27"];
$D28=$row["D28"];
$D29=$row["D29"];
$D30=$row["D30"];
$D31=$row["D31"];
$D32=$row["D32"];
$D33=$row["D33"];
$D34=$row["D34"];
$D35=$row["D35"];
$D36=$row["D36"];
$D37=$row["D37"];
$D38=$row["D38"];
$D39=$row["D39"];
$D40=$row["D40"];
$D41=$row["D41"];
$D42=$row["D42"];
$DCB=$row["DCB"];



$worksheet->write(8,2,$P01,$decimal_format);
$worksheet->write(9,2,$P_01A,$decimal_format);
$worksheet->write(10,2,$P_01B,$decimal_format);
$worksheet->write(11,2,$P_01C,$decimal_format);
$worksheet->write(12,2,$P_01D,$decimal_format);
$worksheet->write(13,2,$P_01E,$decimal_format);
$worksheet->write(14,2,$P18,$decimal_format);
$worksheet->write(15,2,$P19,$decimal_format);
$worksheet->write(19,2,$P02,$decimal_format);
$worksheet->write(20,2,$P03,$decimal_format);
$worksheet->write(21,2,$P04,$decimal_format);
$worksheet->write(22,2,$P05,$decimal_format);
$worksheet->write(23,2,$P06,$decimal_format);
$worksheet->write(24,2,$P07,$decimal_format);
$worksheet->write(25,2,$P08,$decimal_format);
$worksheet->write(26,2,$P09,$decimal_format);
$worksheet->write(27,2,$P10,$decimal_format);
$worksheet->write(28,2,$P11,$decimal_format);
$worksheet->write(29,2,$P12,$decimal_format);
$worksheet->write(30,2,$P13,$decimal_format);
$worksheet->write(31,2,$P14,$decimal_format);
$worksheet->write(32,2,$P15,$decimal_format);
$worksheet->write(33,2,$P16,$decimal_format);
$worksheet->write(34,2,$P17,$decimal_format);
$worksheet->write(35,2,$P20,$decimal_format);
$worksheet->write(36,2,$P21,$decimal_format);
$worksheet->write(37,2,$P22,$decimal_format);
$worksheet->write(38,2,$P23,$decimal_format);
$worksheet->write(39,2,$P24,$decimal_format);
$worksheet->write(40,2,$P25,$decimal_format);
$worksheet->write(41,2,$P26,$decimal_format);
$worksheet->write(42,2,$P27,$decimal_format);
$worksheet->write(43,2,$P28,$decimal_format);
$worksheet->write(44,2,$P29,$decimal_format);
$worksheet->write(45,2,$P30,$decimal_format);
$worksheet->write(46,2,$P31,$decimal_format);
$worksheet->write(47,2,$P32,$decimal_format);
$worksheet->write(48,2,$P33,$decimal_format);
$worksheet->write(49,2,$P34,$decimal_format);
$worksheet->write(50,2,$P35,$decimal_format);
$worksheet->write(51,2,$P36,$decimal_format);
$worksheet->write(52,2,$P37,$decimal_format);
$worksheet->write(53,2,$P38,$decimal_format);
$worksheet->write(54,2,$P39,$decimal_format);
$worksheet->write(55,2,$P40,$decimal_format);
$worksheet->write(56,2,$P41,$decimal_format);
$worksheet->write(57,2,$P42,$decimal_format);
$worksheet->write(58,2,$P43,$decimal_format);
$worksheet->write(59,2,$P44,$decimal_format);
$worksheet->write(60,2,$P45,$decimal_format);
$worksheet->write(61,2,$P46,$decimal_format);
$worksheet->write(62,2,$P47,$decimal_format);
$worksheet->write(63,2,$PPE,$decimal_format);
$worksheet->write(64,2,$PPG,$decimal_format);
$worksheet->write(70,2,$D01,$decimal_format);
$worksheet->write(71,2,$D02,$decimal_format);
$worksheet->write(72,2,$D03,$decimal_format);
$worksheet->write(73,2,$D04,$decimal_format);
$worksheet->write(74,2,$D05,$decimal_format);
$worksheet->write(75,2,$D06,$decimal_format);
$worksheet->write(76,2,$D07,$decimal_format);
$worksheet->write(77,2,$D08,$decimal_format);
$worksheet->write(78,2,$D09,$decimal_format);
$worksheet->write(79,2,$D10,$decimal_format);
$worksheet->write(80,2,$D11,$decimal_format);
$worksheet->write(81,2,$D12,$decimal_format);
$worksheet->write(82,2,$D13,$decimal_format);
$worksheet->write(83,2,$D14,$decimal_format);
$worksheet->write(84,2,$D15,$decimal_format);
$worksheet->write(85,2,$D16,$decimal_format);
$worksheet->write(86,2,$D17,$decimal_format);
$worksheet->write(87,2,$D18,$decimal_format);
$worksheet->write(88,2,$D19,$decimal_format);
$worksheet->write(89,2,$D20,$decimal_format);
$worksheet->write(90,2,$D21,$decimal_format);
$worksheet->write(91,2,$D22,$decimal_format);
$worksheet->write(92,2,$D23,$decimal_format);
$worksheet->write(93,2,$D24,$decimal_format);
$worksheet->write(94,2,$D25,$decimal_format);
$worksheet->write(95,2,$D26,$decimal_format);
$worksheet->write(96,2,$D27,$decimal_format);
$worksheet->write(97,2,$D28,$decimal_format);
$worksheet->write(98,2,$D29,$decimal_format);
$worksheet->write(99,2,$D30,$decimal_format);
$worksheet->write(100,2,$D31,$decimal_format);
$worksheet->write(101,2,$D32,$decimal_format);
$worksheet->write(102,2,$D33,$decimal_format);
$worksheet->write(103,2,$D34,$decimal_format);
$worksheet->write(104,2,$D35,$decimal_format);
$worksheet->write(105,2,$D36,$decimal_format);
$worksheet->write(106,2,$D37,$decimal_format);
$worksheet->write(107,2,$D38,$decimal_format);
$worksheet->write(108,2,$D39,$decimal_format);
$worksheet->write(109,2,$D40,$decimal_format);
$worksheet->write(110,2,$D41,$decimal_format);
$worksheet->write(111,2,$D42,$decimal_format);
$worksheet->write(112,2,$DCB,$decimal_format);




}



$queEmpCooperacionCP = "SELECT SUM(P_01)   AS   P01,
SUM(P_01A)   AS   P_01A,
SUM(P_01B)   AS   P_01B,
SUM(P_01C)   AS   P_01C,
SUM(P_01D)   AS   P_01D,
SUM(P_01E)   AS   P_01E,
SUM(P_18)   AS   P18,
SUM(P_19)   AS   P19,
SUM(P_02)   AS   P02,
SUM(P_03)   AS   P03,
SUM(P_04)   AS   P04,
SUM(P_05)   AS   P05,
SUM(P_06)   AS   P06,
SUM(P_07)   AS   P07,
SUM(P_08)   AS   P08,
SUM(P_09)   AS   P09,
SUM(P_10)   AS   P10,
SUM(P_11)   AS   P11,
SUM(P_12)   AS   P12,
SUM(P_13)   AS   P13,
SUM(P_14)   AS   P14,
SUM(P_15)   AS   P15,
SUM(P_16)   AS   P16,
SUM(P_17)   AS   P17,
SUM(P_20)   AS   P20,
SUM(P_21)   AS   P21,
SUM(P_22)   AS   P22,
SUM(P_23)   AS   P23,
SUM(P_24)   AS   P24,
SUM(P_25)   AS   P25,
SUM(P_26)   AS   P26,
SUM(P_27)   AS   P27,
SUM(P_28)   AS   P28,
SUM(P_29)   AS   P29,
SUM(P_30)   AS   P30,
SUM(P_31)   AS   P31,
SUM(P_32)   AS   P32,
SUM(P_33)   AS   P33,
SUM(P_34)   AS   P34,
SUM(P_35)   AS   P35,
SUM(P_36)   AS   P36,
SUM(P_37)   AS   P37,
SUM(P_38)   AS   P38,
SUM(P_39)   AS   P39,
SUM(P_40)   AS   P40,
SUM(P_41)   AS   P41,
SUM(P_42)   AS   P42,
SUM(P_43)   AS   P43,
SUM(P_44)   AS   P44,
SUM(P_45)   AS   P45,
SUM(P_46)   AS   P46,
SUM(P_47)   AS   P47,
SUM(P_PE)   AS   PPE,
SUM(P_PG)   AS   PPG,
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
SUM(D_CB)   AS   DCB FROM hojaicp WHERE NUMEROQUINCENA = '$quincena' AND TPLANTEL = 'COOPERACION'";
        $resEmpCooperacionCP = @mysql_query($queEmpCooperacionCP,$conexion) or die(mysql_error());
        $totEmpCooperacionCP = @mysql_num_rows($resEmpCooperacionCP);
        $numfilasCooperacionCP = @mysql_affected_rows(); 



while($row = @mysql_fetch_array($resEmpCooperacionCP)) 
{ 



$P01=$row["P01"];
$P_01A=$row["P_01A"];
$P_01B=$row["P_01B"];
$P_01C=$row["P_01C"];
$P_01D=$row["P_01D"];
$P_01E=$row["P_01E"];
$P18=$row["P18"];
$P19=$row["P19"];
$P02=$row["P02"];
$P03=$row["P03"];
$P04=$row["P04"];
$P05=$row["P05"];
$P06=$row["P06"];
$P07=$row["P07"];
$P08=$row["P08"];
$P09=$row["P09"];
$P10=$row["P10"];
$P11=$row["P11"];
$P12=$row["P12"];
$P13=$row["P13"];
$P14=$row["P14"];
$P15=$row["P15"];
$P16=$row["P16"];
$P17=$row["P17"];
$P20=$row["P20"];
$P21=$row["P21"];
$P22=$row["P22"];
$P23=$row["P23"];
$P24=$row["P24"];
$P25=$row["P25"];
$P26=$row["P26"];
$P27=$row["P27"];
$P28=$row["P28"];
$P29=$row["P29"];
$P30=$row["P30"];
$P31=$row["P31"];
$P32=$row["P32"];
$P33=$row["P33"];
$P34=$row["P34"];
$P35=$row["P35"];
$P36=$row["P36"];
$P37=$row["P37"];
$P38=$row["P38"];
$P39=$row["P39"];
$P40=$row["P40"];
$P41=$row["P41"];
$P42=$row["P42"];
$P43=$row["P43"];
$P44=$row["P44"];
$P45=$row["P45"];
$P46=$row["P46"];
$P47=$row["P47"];
$PPE=$row["PPE"];
$PPG=$row["PPG"];


$D01=$row["D01"];
$D02=$row["D02"];
$D03=$row["D03"];
$D04=$row["D04"];
$D05=$row["D05"];
$D06=$row["D06"];
$D07=$row["D07"];
$D08=$row["D08"];
$D09=$row["D09"];
$D10=$row["D10"];
$D11=$row["D11"];
$D12=$row["D12"];
$D13=$row["D13"];
$D14=$row["D14"];
$D15=$row["D15"];
$D16=$row["D16"];
$D17=$row["D17"];
$D18=$row["D18"];
$D19=$row["D19"];
$D20=$row["D20"];
$D21=$row["D21"];
$D22=$row["D22"];
$D23=$row["D23"];
$D24=$row["D24"];
$D25=$row["D25"];
$D26=$row["D26"];
$D27=$row["D27"];
$D28=$row["D28"];
$D29=$row["D29"];
$D30=$row["D30"];
$D31=$row["D31"];
$D32=$row["D32"];
$D33=$row["D33"];
$D34=$row["D34"];
$D35=$row["D35"];
$D36=$row["D36"];
$D37=$row["D37"];
$D38=$row["D38"];
$D39=$row["D39"];
$D40=$row["D40"];
$D41=$row["D41"];
$D42=$row["D42"];
$DCB=$row["DCB"];



$worksheet->write(8,4,$P01,$decimal_format);
$worksheet->write(9,4,$P_01A,$decimal_format);
$worksheet->write(10,4,$P_01B,$decimal_format);
$worksheet->write(11,4,$P_01C,$decimal_format);
$worksheet->write(12,4,$P_01D,$decimal_format);
$worksheet->write(13,4,$P_01E,$decimal_format);
$worksheet->write(14,4,$P18,$decimal_format);
$worksheet->write(15,4,$P19,$decimal_format);
$worksheet->write(19,4,$P02,$decimal_format);
$worksheet->write(20,4,$P03,$decimal_format);
$worksheet->write(21,4,$P04,$decimal_format);
$worksheet->write(22,4,$P05,$decimal_format);
$worksheet->write(23,4,$P06,$decimal_format);
$worksheet->write(24,4,$P07,$decimal_format);
$worksheet->write(25,4,$P08,$decimal_format);
$worksheet->write(26,4,$P09,$decimal_format);
$worksheet->write(27,4,$P10,$decimal_format);
$worksheet->write(28,4,$P11,$decimal_format);
$worksheet->write(29,4,$P12,$decimal_format);
$worksheet->write(30,4,$P13,$decimal_format);
$worksheet->write(31,4,$P14,$decimal_format);
$worksheet->write(32,4,$P15,$decimal_format);
$worksheet->write(33,4,$P16,$decimal_format);
$worksheet->write(34,4,$P17,$decimal_format);
$worksheet->write(35,4,$P20,$decimal_format);
$worksheet->write(36,4,$P21,$decimal_format);
$worksheet->write(37,4,$P22,$decimal_format);
$worksheet->write(38,4,$P23,$decimal_format);
$worksheet->write(39,4,$P24,$decimal_format);
$worksheet->write(40,4,$P25,$decimal_format);
$worksheet->write(41,4,$P26,$decimal_format);
$worksheet->write(42,4,$P27,$decimal_format);
$worksheet->write(43,4,$P28,$decimal_format);
$worksheet->write(44,4,$P29,$decimal_format);
$worksheet->write(45,4,$P30,$decimal_format);
$worksheet->write(46,4,$P31,$decimal_format);
$worksheet->write(47,4,$P32,$decimal_format);
$worksheet->write(48,4,$P33,$decimal_format);
$worksheet->write(49,4,$P34,$decimal_format);
$worksheet->write(50,4,$P35,$decimal_format);
$worksheet->write(51,4,$P36,$decimal_format);
$worksheet->write(52,4,$P37,$decimal_format);
$worksheet->write(53,4,$P38,$decimal_format);
$worksheet->write(54,4,$P39,$decimal_format);
$worksheet->write(55,4,$P40,$decimal_format);
$worksheet->write(56,4,$P41,$decimal_format);
$worksheet->write(57,4,$P42,$decimal_format);
$worksheet->write(58,4,$P43,$decimal_format);
$worksheet->write(59,4,$P44,$decimal_format);
$worksheet->write(60,4,$P45,$decimal_format);
$worksheet->write(61,4,$P46,$decimal_format);
$worksheet->write(62,4,$P47,$decimal_format);
$worksheet->write(63,4,$PPE,$decimal_format);
$worksheet->write(64,4,$PPG,$decimal_format);
$worksheet->write(70,4,$D01,$decimal_format);
$worksheet->write(71,4,$D02,$decimal_format);
$worksheet->write(72,4,$D03,$decimal_format);
$worksheet->write(73,4,$D04,$decimal_format);
$worksheet->write(74,4,$D05,$decimal_format);
$worksheet->write(75,4,$D06,$decimal_format);
$worksheet->write(76,4,$D07,$decimal_format);
$worksheet->write(77,4,$D08,$decimal_format);
$worksheet->write(78,4,$D09,$decimal_format);
$worksheet->write(79,4,$D10,$decimal_format);
$worksheet->write(80,4,$D11,$decimal_format);
$worksheet->write(81,4,$D12,$decimal_format);
$worksheet->write(82,4,$D13,$decimal_format);
$worksheet->write(83,4,$D14,$decimal_format);
$worksheet->write(84,4,$D15,$decimal_format);
$worksheet->write(85,4,$D16,$decimal_format);
$worksheet->write(86,4,$D17,$decimal_format);
$worksheet->write(87,4,$D18,$decimal_format);
$worksheet->write(88,4,$D19,$decimal_format);
$worksheet->write(89,4,$D20,$decimal_format);
$worksheet->write(90,4,$D21,$decimal_format);
$worksheet->write(91,4,$D22,$decimal_format);
$worksheet->write(92,4,$D23,$decimal_format);
$worksheet->write(93,4,$D24,$decimal_format);
$worksheet->write(94,4,$D25,$decimal_format);
$worksheet->write(95,4,$D26,$decimal_format);
$worksheet->write(96,4,$D27,$decimal_format);
$worksheet->write(97,4,$D28,$decimal_format);
$worksheet->write(98,4,$D29,$decimal_format);
$worksheet->write(99,4,$D30,$decimal_format);
$worksheet->write(100,4,$D31,$decimal_format);
$worksheet->write(101,4,$D32,$decimal_format);
$worksheet->write(102,4,$D33,$decimal_format);
$worksheet->write(103,4,$D34,$decimal_format);
$worksheet->write(104,4,$D35,$decimal_format);
$worksheet->write(105,4,$D36,$decimal_format);
$worksheet->write(106,4,$D37,$decimal_format);
$worksheet->write(107,4,$D38,$decimal_format);
$worksheet->write(108,4,$D39,$decimal_format);
$worksheet->write(109,4,$D40,$decimal_format);
$worksheet->write(110,4,$D41,$decimal_format);
$worksheet->write(111,4,$D42,$decimal_format);
$worksheet->write(112,4,$DCB,$decimal_format);
}
		
	
$worksheet->writeFormula(16,2,  "=SUM(C9:C16)",$decimal_format);
$worksheet->writeFormula(16,4,  "=SUM(E9:E16)",$decimal_format);


$worksheet->writeFormula(66,2,  "=SUM(C18:C65)",$decimal_format);
$worksheet->writeFormula(66,4,  "=SUM(E18:E65)",$decimal_format);

$worksheet->writeFormula(67,2,  "=SUM(C17+C67)",$decimal_format);
$worksheet->writeFormula(67,4,  "=SUM(E17+E67)",$decimal_format);


$worksheet->writeFormula(113,2,  "=SUM(C71:C113)",$decimal_format);
$worksheet->writeFormula(113,4,  "=SUM(E71:E113)",$decimal_format);		

$worksheet->writeFormula(114,2,  "=C68-C114",$decimal_format);
$worksheet->writeFormula(114,4,  "=E68-E114",$decimal_format);				  
									





$worksheet =& $workbook->addWorksheet('COOPERACION2');
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.25);
$format_estadisticas =& $workbook->addFormat();
$format_estadisticas->setSize(13);
$format_estadisticas->setFontFamily('Calibri');
$format_estadisticas->setBold();
	 
$format_estadisticas2 =& $workbook->addFormat();
$format_estadisticas2 ->setSize(13);
$format_estadisticas2->setFontFamily('Calibri');
$format_estadisticas2->setBold();

$format_estadisticas3 =& $workbook->addFormat();
$format_estadisticas3->setSize(12);
$format_estadisticas3->setFontFamily('Calibri');
$format_estadisticas3->setBold();
$format_estadisticas3->setAlign('center');
$format_estadisticas3->setFgColor('gray');
	 
$decimal_format =& $workbook->addFormat();
$decimal_format->setNumFormat('_-\\'.$currency_symbol.'$ #,##0.00_-;"-'.$currency_symbol.'"$ #,##0.00_-;_-\\'.$currency_symbol.'$ -??_-;_-@_-');
$decimal_format->setBold();
	
	  
       $worksheet->setMerge(0, 1, 0, 3);
       $worksheet->setMerge(1, 1, 1, 3);
	   $worksheet->setMerge(2, 1, 2, 3);
	   $worksheet->setMerge(3, 1, 3, 3);
	   $worksheet->setMerge(4, 1, 4, 3);
	 
	   $worksheet->setColumn(0,0,59); 
	   $worksheet->setColumn(1,1,20);
       $worksheet->setColumn(2,2,24);
       $worksheet->setColumn(3,3,24);
       $worksheet->setColumn(4,4,23.14);	   
	 
	   $worksheet->insertBitmap(0,0,'Images/Sefi.bmp',0,0,.60,.60);
       $worksheet->write(0,1,'GOBIERNO DEL ESTADO DE GUERRERO',$format_estadisticas3);
	   $worksheet->write(1,1,'COLEGIO DE BACHILLERES',$format_estadisticas3);
	   $worksheet->write(2,1,'ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS',$format_estadisticas3);
	   $worksheet->write(3,1,$numeroquincenatexto.' '.$mes.' DEL '.$quincena2,$format_estadisticas3);
	   $worksheet->write(4,1,'PLANTELES COOPERACION',$format_estadisticas3);
	   $worksheet->write(6,1,'PRESUPUESTADO',$format_estadisticas3);
	   $worksheet->write(6,2,'EJERCIDO',$format_estadisticas3);
       $worksheet->write(6,3,'SUPERAVIT/DEFICIT',$format_estadisticas3);
         
	   $worksheet->write(9,0,'CONCEPTOS GRAVADOS ISSSTE',$format_estadisticas);
	   $worksheet->writeFormula(9,1,"=COOPERACION1!C17",$decimal_format);
       $worksheet->writeFormula(9,2,"=COOPERACION1!E17",$decimal_format);
       $worksheet->writeFormula(9,3,"=B10-C10",$decimal_format);	
	   $worksheet->write(11,0,' D-03  SEG. DE SALUD Y ACTIVOS  ISSSTE 7.375%',$format_estadisticas);
	   $worksheet->writeFormula(11,1,"=(B10*7.375)/100",$decimal_format);
       $worksheet->writeFormula(11,2,"=(C10*7.375)/100",$decimal_format);
       $worksheet->writeFormula(11,3,"=B12-C12",$decimal_format);


	  $worksheet->write(12,0,' D-21  SEG.DE SALUD PENSIONADOS  ISSSTE 0.72% ',$format_estadisticas);
      $worksheet->writeFormula(12,1,"=(B10*0.72)/100",$decimal_format);
      $worksheet->writeFormula(12,2,"=(C10*0.72)/100",$decimal_format);
      $worksheet->writeFormula(12,3,"=B13-C13",$decimal_format);
	

	   $worksheet->write(13,0,'          RIESGO DE TRABAJO 0.75% ',$format_estadisticas);
	   $worksheet->writeFormula(13,1,"=(B10*0.75)/100",$decimal_format);
       $worksheet->writeFormula(13,2,"=(C10*0.75)/100",$decimal_format);
       $worksheet->writeFormula(13,3,"=B14-C14",$decimal_format);
	
	   
	   $worksheet->write(14,0,' D-04  SEG. DE RET.CESANTIA EN EDAD AVANZADA 5.175% ',$format_estadisticas);
	   $worksheet->writeFormula(14,1,"=(B10*5.175)/100",$decimal_format);
       $worksheet->writeFormula(14,2,"=(C10*5.175)/100",$decimal_format);
       $worksheet->writeFormula(14,3,"=B15-C15",$decimal_format);
	  

	  $worksheet->write(15,0,' D-22  SEG. DE INVALIDEZ Y VIDA 0.625% ',$format_estadisticas);
       $worksheet->writeFormula(15,1,"=(B10*0.625)/100",$decimal_format);
       $worksheet->writeFormula(15,2,"=(C10*0.625)/100",$decimal_format);
       $worksheet->writeFormula(15,3,"=B16-C16",$decimal_format);
	

	  $worksheet->write(16,0,' D-23  SERV. SOC. Y CULTURALES ISSSTE 0.5 ',$format_estadisticas);
       $worksheet->writeFormula(16,1,"=(B10*0.5)/100",$decimal_format);
       $worksheet->writeFormula(16,2,"=(C10*0.5)/100",$decimal_format);
       $worksheet->writeFormula(16,3,"=B17-C17",$decimal_format);
	

	  $worksheet->write(17,0,'          FOVISSTE 5% ',$format_estadisticas);
       $worksheet->writeFormula(17,1,"=(B10*5)/100",$decimal_format);
       $worksheet->writeFormula(17,2,"=(C10*5)/100",$decimal_format);
       $worksheet->writeFormula(17,3,"=B18-C18",$decimal_format);
	  

	  $worksheet->write(19,0,' APORTACIÓN AL PROGRAMA ',$format_estadisticas);
	  
      $worksheet->writeFormula(19,3,"=SUM(D10:D19)",$decimal_format);
	  $worksheet->writeFormula(19,2,"=D20",$decimal_format);
	  
	  
	  
	   $worksheet->write(21,0,' TOTALES ',$format_estadisticas);
	   $worksheet->writeFormula(21,1,"=SUM(B10:B21)",$decimal_format);
       $worksheet->writeFormula(21,2,"=SUM(C10:C21)",$decimal_format);
       
	   
	   
	   
	   $worksheet->write(23,0,' APORTACIÓN A PREVISION SOCIAL ',$format_estadisticas);
	  $worksheet->writeFormula(23,1,"=D20",$decimal_format);
	   
	   
	   $worksheet->write(25,0,' PPE Y PPG ',$format_estadisticas);
	  $worksheet->writeFormula(25,1,"=COOPERACION1!E64+COOPERACION1!E65",$decimal_format);
	  

	  $worksheet->write(27,0,' PREV. SOCIAL CONTINGENTE ',$format_estadisticas);
	  $worksheet->writeFormula(27,1,"=B24-B26",$decimal_format);






/////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////		
		
     

////////////////////////////////////////////////
///////////////////////OFICIALES
$worksheet =& $workbook->addWorksheet('OFICIALES1');
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.5);

      $format_estadisticas =& $workbook->addFormat();
	  $format_estadisticas->setSize(12);
	  $format_estadisticas->setFontFamily('Calibri');
      $format_estadisticas->setBold();
	      
	  $format_estadisticas2 =& $workbook->addFormat();
	  $format_estadisticas2 ->setSize(12);
	  $format_estadisticas2->setFontFamily('Calibri');
	  $format_estadisticas2->setBold();
	  
	  $format_estadisticas3 =& $workbook->addFormat();
$format_estadisticas3->setSize(12);
$format_estadisticas3->setFontFamily('Calibri');
$format_estadisticas3->setBold();
$format_estadisticas3->setAlign('center');
$format_estadisticas3->setFgColor('gray');
	 
	  $decimal_format =& $workbook->addFormat();
      $decimal_format->setNumFormat('_-\\'.$currency_symbol.'$ #,##0.00_-;"-'.$currency_symbol.'"$ #,##0.00_-;_-\\'.$currency_symbol.'$ -??_-;_-@_-');
       $decimal_format->setBold();
	      
	  $worksheet->setMerge(0, 1, 0, 4);
       $worksheet->setMerge(1, 1, 1, 4);
	   $worksheet->setMerge(2, 1, 2, 4);
	   $worksheet->setMerge(3, 1, 3, 4);
	   $worksheet->setMerge(4, 1, 4, 4);
	 
	   $worksheet->setColumn(0,0,40.71); 
	   $worksheet->setColumn(1,1,14.14);
       $worksheet->setColumn(2,2,31.86);
       $worksheet->setColumn(3,3,10.71);
       $worksheet->setColumn(4,4,23.14);	   
	 
	   $worksheet->insertBitmap(0,0,'Images/Sefi.bmp',0,0,.60,.60);
       $worksheet->write(0,1,'GOBIERNO DEL ESTADO DE GUERRERO',$format_estadisticas3);
	   $worksheet->write(1,1,'COLEGIO DE BACHILLERES',$format_estadisticas3);
	   $worksheet->write(2,1,'ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS',$format_estadisticas3);
	   $worksheet->write(3,1,$numeroquincenatexto.' '.$mes.' DEL '.$quincena2,$format_estadisticas3);
	   $worksheet->write(4,1,'PLANTELES OFICIALES',$format_estadisticas3);
	   $worksheet->write(6,2,'PRESUPUESTADO',$format_estadisticas3);
	   $worksheet->write(6,4,'EJERCIDO',$format_estadisticas3);
	 
	 $worksheet->write(7,0,'CONCEPTOS GRAVABLES',$format_estadisticas);
	 $worksheet->write(7,1,'CLAVE',$format_estadisticas);
	 $worksheet->write(8,1,'P01',$format_estadisticas);
	 $worksheet->write(9,1,'P_01A',$format_estadisticas);
	 $worksheet->write(10,1,'P_01B',$format_estadisticas);
	 $worksheet->write(11,1,'P_01C',$format_estadisticas);
	 $worksheet->write(12,1,'P_01D',$format_estadisticas);
	 $worksheet->write(13,1,'P_01E',$format_estadisticas);
	 $worksheet->write(14,1,'P18',$format_estadisticas);
	 $worksheet->write(15,1,'P19',$format_estadisticas);
			  
	  
	 $worksheet->write(16,0,'SUMA',$format_estadisticas);
	 $worksheet->write(18,0,'CONCEPTOS NO GRAVABLES',$format_estadisticas);
	 
	 
	 $worksheet->write(18,1,'CLAVE',$format_estadisticas);
	 $worksheet->write(19,1,'P02',$format_estadisticas);
	 $worksheet->write(20,1,'P03',$format_estadisticas);
	 $worksheet->write(21,1,'P04',$format_estadisticas);
	 $worksheet->write(22,1,'P05',$format_estadisticas);
	 $worksheet->write(23,1,'P06',$format_estadisticas);
	 $worksheet->write(24,1,'P07',$format_estadisticas);
	 $worksheet->write(25,1,'P08',$format_estadisticas);
	 $worksheet->write(26,1,'P09',$format_estadisticas);
	 $worksheet->write(27,1,'P10',$format_estadisticas);
	 $worksheet->write(28,1,'P11',$format_estadisticas);
	 $worksheet->write(29,1,'P12',$format_estadisticas);
	 $worksheet->write(30,1,'P13',$format_estadisticas);
	 $worksheet->write(31,1,'P14',$format_estadisticas);
	 $worksheet->write(32,1,'P15',$format_estadisticas);
	 $worksheet->write(33,1,'P16',$format_estadisticas);
	 $worksheet->write(34,1,'P17',$format_estadisticas);
	 $worksheet->write(35,1,'P20',$format_estadisticas);
	 $worksheet->write(36,1,'P21',$format_estadisticas);
	 $worksheet->write(37,1,'P22',$format_estadisticas);
	 $worksheet->write(38,1,'P23',$format_estadisticas);
	 $worksheet->write(39,1,'P24',$format_estadisticas);
	 $worksheet->write(40,1,'P25',$format_estadisticas);
	 $worksheet->write(41,1,'P26',$format_estadisticas);
	 $worksheet->write(42,1,'P27',$format_estadisticas);
	 $worksheet->write(43,1,'P28',$format_estadisticas);
	 $worksheet->write(44,1,'P29',$format_estadisticas);
	 $worksheet->write(45,1,'P30',$format_estadisticas);
	 $worksheet->write(46,1,'P31',$format_estadisticas);
	 $worksheet->write(47,1,'P32',$format_estadisticas);
	 $worksheet->write(48,1,'P33',$format_estadisticas);
	 $worksheet->write(49,1,'P34',$format_estadisticas);
	 $worksheet->write(50,1,'P35',$format_estadisticas);
	 $worksheet->write(51,1,'P36',$format_estadisticas);
	 $worksheet->write(52,1,'P37',$format_estadisticas);
	 $worksheet->write(53,1,'P38',$format_estadisticas);
     $worksheet->write(54,1,'P39',$format_estadisticas);
	 $worksheet->write(55,1,'P40',$format_estadisticas);
	 $worksheet->write(56,1,'P41',$format_estadisticas);
	 $worksheet->write(57,1,'P42',$format_estadisticas);
	 $worksheet->write(58,1,'P43',$format_estadisticas);
	 $worksheet->write(59,1,'P44',$format_estadisticas);
	 $worksheet->write(60,1,'P45',$format_estadisticas);
	 $worksheet->write(61,1,'P46',$format_estadisticas);
	 $worksheet->write(62,1,'P47',$format_estadisticas);
	 $worksheet->write(63,1,'PPE',$format_estadisticas);
	 $worksheet->write(64,1,'PPG',$format_estadisticas);
	 $worksheet->write(66,0,'SUMA',$format_estadisticas);
	 $worksheet->write(67,0,'TOTAL PERCEPCIONES',$format_estadisticas);
	    $worksheet->write(69,0,'DEDUCCIONES',$format_estadisticas);
	    $worksheet->write(69,1,'CLAVE',$format_estadisticas);
		$worksheet->write(70,1,'D01',$format_estadisticas);
	    $worksheet->write(71,1,'D02',$format_estadisticas);
		$worksheet->write(72,1,'D03',$format_estadisticas);
		$worksheet->write(73,1,'D04',$format_estadisticas);
		$worksheet->write(74,1,'D05',$format_estadisticas);
		$worksheet->write(75,1,'D06',$format_estadisticas);
		$worksheet->write(76,1,'D07',$format_estadisticas);
		$worksheet->write(77,1,'D08',$format_estadisticas);
		$worksheet->write(78,1,'D09',$format_estadisticas);
		$worksheet->write(79,1,'D10',$format_estadisticas);
		$worksheet->write(80,1,'D11',$format_estadisticas);
		$worksheet->write(81,1,'D12',$format_estadisticas);
		$worksheet->write(82,1,'D13',$format_estadisticas);
		$worksheet->write(83,1,'D14',$format_estadisticas);
		$worksheet->write(84,1,'D15',$format_estadisticas);
		$worksheet->write(85,1,'D16',$format_estadisticas);
		$worksheet->write(86,1,'D17',$format_estadisticas);
		$worksheet->write(87,1,'D18',$format_estadisticas);
		$worksheet->write(88,1,'D19',$format_estadisticas);
		$worksheet->write(89,1,'D20',$format_estadisticas);
		$worksheet->write(90,1,'D21',$format_estadisticas);
		$worksheet->write(91,1,'D22',$format_estadisticas);
		$worksheet->write(92,1,'D23',$format_estadisticas);
		$worksheet->write(93,1,'D24',$format_estadisticas);
		$worksheet->write(94,1,'D25',$format_estadisticas);
		$worksheet->write(95,1,'D26',$format_estadisticas);
		$worksheet->write(96,1,'D27',$format_estadisticas);
		$worksheet->write(97,1,'D28',$format_estadisticas);
		$worksheet->write(98,1,'D29',$format_estadisticas);
		$worksheet->write(99,1,'D30',$format_estadisticas);
		$worksheet->write(100,1,'D31',$format_estadisticas);
		$worksheet->write(101,1,'D32',$format_estadisticas);
		$worksheet->write(102,1,'D33',$format_estadisticas);
		$worksheet->write(103,1,'D34',$format_estadisticas);
		$worksheet->write(104,1,'D35',$format_estadisticas);
		$worksheet->write(105,1,'D36',$format_estadisticas);
		$worksheet->write(106,1,'D37',$format_estadisticas);
		$worksheet->write(107,1,'D38',$format_estadisticas);
		$worksheet->write(108,1,'D39',$format_estadisticas);
		$worksheet->write(109,1,'D40',$format_estadisticas);
		$worksheet->write(110,1,'D41',$format_estadisticas);
		$worksheet->write(111,1,'D42',$format_estadisticas);
		$worksheet->write(112,1,'DCB',$format_estadisticas);
		



$worksheet->write(113,0,'TOTAL DEDUCCIONES',$format_estadisticas);
$worksheet->write(114,0,'NETO A RECIBIR',$format_estadisticas);
$queEmpOficiales = "SELECT SUM(P_01)   AS   P01,
SUM(P_01A)   AS   P_01A,
SUM(P_01B)   AS   P_01B,
SUM(P_01C)   AS   P_01C,
SUM(P_01D)   AS   P_01D,
SUM(P_01E)   AS   P_01E,
SUM(P_18)   AS   P18,
SUM(P_19)   AS   P19,
SUM(P_02)   AS   P02,
SUM(P_03)   AS   P03,
SUM(P_04)   AS   P04,
SUM(P_05)   AS   P05,
SUM(P_06)   AS   P06,
SUM(P_07)   AS   P07,
SUM(P_08)   AS   P08,
SUM(P_09)   AS   P09,
SUM(P_10)   AS   P10,
SUM(P_11)   AS   P11,
SUM(P_12)   AS   P12,
SUM(P_13)   AS   P13,
SUM(P_14)   AS   P14,
SUM(P_15)   AS   P15,
SUM(P_16)   AS   P16,
SUM(P_17)   AS   P17,
SUM(P_20)   AS   P20,
SUM(P_21)   AS   P21,
SUM(P_22)   AS   P22,
SUM(P_23)   AS   P23,
SUM(P_24)   AS   P24,
SUM(P_25)   AS   P25,
SUM(P_26)   AS   P26,
SUM(P_27)   AS   P27,
SUM(P_28)   AS   P28,
SUM(P_29)   AS   P29,
SUM(P_30)   AS   P30,
SUM(P_31)   AS   P31,
SUM(P_32)   AS   P32,
SUM(P_33)   AS   P33,
SUM(P_34)   AS   P34,
SUM(P_35)   AS   P35,
SUM(P_36)   AS   P36,
SUM(P_37)   AS   P37,
SUM(P_38)   AS   P38,
SUM(P_39)   AS   P39,
SUM(P_40)   AS   P40,
SUM(P_41)   AS   P41,
SUM(P_42)   AS   P42,
SUM(P_43)   AS   P43,
SUM(P_44)   AS   P44,
SUM(P_45)   AS   P45,
SUM(P_46)   AS   P46,
SUM(P_47)   AS   P47,
SUM(P_PE)   AS   PPE,
SUM(P_PG)   AS   PPG,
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
SUM(D_CB)   AS   DCB FROM hojai WHERE NUMEROQUINCENA = '$quincena' AND TPLANTEL = 'OFICIALES'";
        $resEmpOficiales = @mysql_query($queEmpOficiales,$conexion) or die(mysql_error());
        $totEmpOficiales = @mysql_num_rows($resEmpOficiales);
        $numfilasOficiales = @mysql_affected_rows();        						
	
 
    
	 



while($row = @mysql_fetch_array($resEmpOficiales)) 
{ 



$P01=$row["P01"];
$P_01A=$row["P_01A"];
$P_01B=$row["P_01B"];
$P_01C=$row["P_01C"];
$P_01D=$row["P_01D"];
$P_01E=$row["P_01E"];
$P18=$row["P18"];
$P19=$row["P19"];
$P02=$row["P02"];
$P03=$row["P03"];
$P04=$row["P04"];
$P05=$row["P05"];
$P06=$row["P06"];
$P07=$row["P07"];
$P08=$row["P08"];
$P09=$row["P09"];
$P10=$row["P10"];
$P11=$row["P11"];
$P12=$row["P12"];
$P13=$row["P13"];
$P14=$row["P14"];
$P15=$row["P15"];
$P16=$row["P16"];
$P17=$row["P17"];
$P20=$row["P20"];
$P21=$row["P21"];
$P22=$row["P22"];
$P23=$row["P23"];
$P24=$row["P24"];
$P25=$row["P25"];
$P26=$row["P26"];
$P27=$row["P27"];
$P28=$row["P28"];
$P29=$row["P29"];
$P30=$row["P30"];
$P31=$row["P31"];
$P32=$row["P32"];
$P33=$row["P33"];
$P34=$row["P34"];
$P35=$row["P35"];
$P36=$row["P36"];
$P37=$row["P37"];
$P38=$row["P38"];
$P39=$row["P39"];
$P40=$row["P40"];
$P41=$row["P41"];
$P42=$row["P42"];
$P43=$row["P43"];
$P44=$row["P44"];
$P45=$row["P45"];
$P46=$row["P46"];
$P47=$row["P47"];
$PPE=$row["PPE"];
$PPG=$row["PPG"];


$D01=$row["D01"];
$D02=$row["D02"];
$D03=$row["D03"];
$D04=$row["D04"];
$D05=$row["D05"];
$D06=$row["D06"];
$D07=$row["D07"];
$D08=$row["D08"];
$D09=$row["D09"];
$D10=$row["D10"];
$D11=$row["D11"];
$D12=$row["D12"];
$D13=$row["D13"];
$D14=$row["D14"];
$D15=$row["D15"];
$D16=$row["D16"];
$D17=$row["D17"];
$D18=$row["D18"];
$D19=$row["D19"];
$D20=$row["D20"];
$D21=$row["D21"];
$D22=$row["D22"];
$D23=$row["D23"];
$D24=$row["D24"];
$D25=$row["D25"];
$D26=$row["D26"];
$D27=$row["D27"];
$D28=$row["D28"];
$D29=$row["D29"];
$D30=$row["D30"];
$D31=$row["D31"];
$D32=$row["D32"];
$D33=$row["D33"];
$D34=$row["D34"];
$D35=$row["D35"];
$D36=$row["D36"];
$D37=$row["D37"];
$D38=$row["D38"];
$D39=$row["D39"];
$D40=$row["D40"];
$D41=$row["D41"];
$D42=$row["D42"];
$DCB=$row["DCB"];



$worksheet->write(8,2,$P01,$decimal_format);
$worksheet->write(9,2,$P_01A,$decimal_format);
$worksheet->write(10,2,$P_01B,$decimal_format);
$worksheet->write(11,2,$P_01C,$decimal_format);
$worksheet->write(12,2,$P_01D,$decimal_format);
$worksheet->write(13,2,$P_01E,$decimal_format);
$worksheet->write(14,2,$P18,$decimal_format);
$worksheet->write(15,2,$P19,$decimal_format);
$worksheet->write(19,2,$P02,$decimal_format);
$worksheet->write(20,2,$P03,$decimal_format);
$worksheet->write(21,2,$P04,$decimal_format);
$worksheet->write(22,2,$P05,$decimal_format);
$worksheet->write(23,2,$P06,$decimal_format);
$worksheet->write(24,2,$P07,$decimal_format);
$worksheet->write(25,2,$P08,$decimal_format);
$worksheet->write(26,2,$P09,$decimal_format);
$worksheet->write(27,2,$P10,$decimal_format);
$worksheet->write(28,2,$P11,$decimal_format);
$worksheet->write(29,2,$P12,$decimal_format);
$worksheet->write(30,2,$P13,$decimal_format);
$worksheet->write(31,2,$P14,$decimal_format);
$worksheet->write(32,2,$P15,$decimal_format);
$worksheet->write(33,2,$P16,$decimal_format);
$worksheet->write(34,2,$P17,$decimal_format);
$worksheet->write(35,2,$P20,$decimal_format);
$worksheet->write(36,2,$P21,$decimal_format);
$worksheet->write(37,2,$P22,$decimal_format);
$worksheet->write(38,2,$P23,$decimal_format);
$worksheet->write(39,2,$P24,$decimal_format);
$worksheet->write(40,2,$P25,$decimal_format);
$worksheet->write(41,2,$P26,$decimal_format);
$worksheet->write(42,2,$P27,$decimal_format);
$worksheet->write(43,2,$P28,$decimal_format);
$worksheet->write(44,2,$P29,$decimal_format);
$worksheet->write(45,2,$P30,$decimal_format);
$worksheet->write(46,2,$P31,$decimal_format);
$worksheet->write(47,2,$P32,$decimal_format);
$worksheet->write(48,2,$P33,$decimal_format);
$worksheet->write(49,2,$P34,$decimal_format);
$worksheet->write(50,2,$P35,$decimal_format);
$worksheet->write(51,2,$P36,$decimal_format);
$worksheet->write(52,2,$P37,$decimal_format);
$worksheet->write(53,2,$P38,$decimal_format);
$worksheet->write(54,2,$P39,$decimal_format);
$worksheet->write(55,2,$P40,$decimal_format);
$worksheet->write(56,2,$P41,$decimal_format);
$worksheet->write(57,2,$P42,$decimal_format);
$worksheet->write(58,2,$P43,$decimal_format);
$worksheet->write(59,2,$P44,$decimal_format);
$worksheet->write(60,2,$P45,$decimal_format);
$worksheet->write(61,2,$P46,$decimal_format);
$worksheet->write(62,2,$P47,$decimal_format);
$worksheet->write(63,2,$PPE,$decimal_format);
$worksheet->write(64,2,$PPG,$decimal_format);
$worksheet->write(70,2,$D01,$decimal_format);
$worksheet->write(71,2,$D02,$decimal_format);
$worksheet->write(72,2,$D03,$decimal_format);
$worksheet->write(73,2,$D04,$decimal_format);
$worksheet->write(74,2,$D05,$decimal_format);
$worksheet->write(75,2,$D06,$decimal_format);
$worksheet->write(76,2,$D07,$decimal_format);
$worksheet->write(77,2,$D08,$decimal_format);
$worksheet->write(78,2,$D09,$decimal_format);
$worksheet->write(79,2,$D10,$decimal_format);
$worksheet->write(80,2,$D11,$decimal_format);
$worksheet->write(81,2,$D12,$decimal_format);
$worksheet->write(82,2,$D13,$decimal_format);
$worksheet->write(83,2,$D14,$decimal_format);
$worksheet->write(84,2,$D15,$decimal_format);
$worksheet->write(85,2,$D16,$decimal_format);
$worksheet->write(86,2,$D17,$decimal_format);
$worksheet->write(87,2,$D18,$decimal_format);
$worksheet->write(88,2,$D19,$decimal_format);
$worksheet->write(89,2,$D20,$decimal_format);
$worksheet->write(90,2,$D21,$decimal_format);
$worksheet->write(91,2,$D22,$decimal_format);
$worksheet->write(92,2,$D23,$decimal_format);
$worksheet->write(93,2,$D24,$decimal_format);
$worksheet->write(94,2,$D25,$decimal_format);
$worksheet->write(95,2,$D26,$decimal_format);
$worksheet->write(96,2,$D27,$decimal_format);
$worksheet->write(97,2,$D28,$decimal_format);
$worksheet->write(98,2,$D29,$decimal_format);
$worksheet->write(99,2,$D30,$decimal_format);
$worksheet->write(100,2,$D31,$decimal_format);
$worksheet->write(101,2,$D32,$decimal_format);
$worksheet->write(102,2,$D33,$decimal_format);
$worksheet->write(103,2,$D34,$decimal_format);
$worksheet->write(104,2,$D35,$decimal_format);
$worksheet->write(105,2,$D36,$decimal_format);
$worksheet->write(106,2,$D37,$decimal_format);
$worksheet->write(107,2,$D38,$decimal_format);
$worksheet->write(108,2,$D39,$decimal_format);
$worksheet->write(109,2,$D40,$decimal_format);
$worksheet->write(110,2,$D41,$decimal_format);
$worksheet->write(111,2,$D42,$decimal_format);
$worksheet->write(112,2,$DCB,$decimal_format);




}



$queEmpOficialesCP = "SELECT SUM(P_01)   AS   P01,
SUM(P_01A)   AS   P_01A,
SUM(P_01B)   AS   P_01B,
SUM(P_01C)   AS   P_01C,
SUM(P_01D)   AS   P_01D,
SUM(P_01E)   AS   P_01E,
SUM(P_18)   AS   P18,
SUM(P_19)   AS   P19,
SUM(P_02)   AS   P02,
SUM(P_03)   AS   P03,
SUM(P_04)   AS   P04,
SUM(P_05)   AS   P05,
SUM(P_06)   AS   P06,
SUM(P_07)   AS   P07,
SUM(P_08)   AS   P08,
SUM(P_09)   AS   P09,
SUM(P_10)   AS   P10,
SUM(P_11)   AS   P11,
SUM(P_12)   AS   P12,
SUM(P_13)   AS   P13,
SUM(P_14)   AS   P14,
SUM(P_15)   AS   P15,
SUM(P_16)   AS   P16,
SUM(P_17)   AS   P17,
SUM(P_20)   AS   P20,
SUM(P_21)   AS   P21,
SUM(P_22)   AS   P22,
SUM(P_23)   AS   P23,
SUM(P_24)   AS   P24,
SUM(P_25)   AS   P25,
SUM(P_26)   AS   P26,
SUM(P_27)   AS   P27,
SUM(P_28)   AS   P28,
SUM(P_29)   AS   P29,
SUM(P_30)   AS   P30,
SUM(P_31)   AS   P31,
SUM(P_32)   AS   P32,
SUM(P_33)   AS   P33,
SUM(P_34)   AS   P34,
SUM(P_35)   AS   P35,
SUM(P_36)   AS   P36,
SUM(P_37)   AS   P37,
SUM(P_38)   AS   P38,
SUM(P_39)   AS   P39,
SUM(P_40)   AS   P40,
SUM(P_41)   AS   P41,
SUM(P_42)   AS   P42,
SUM(P_43)   AS   P43,
SUM(P_44)   AS   P44,
SUM(P_45)   AS   P45,
SUM(P_46)   AS   P46,
SUM(P_47)   AS   P47,
SUM(P_PE)   AS   PPE,
SUM(P_PG)   AS   PPG,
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
SUM(D_CB)   AS   DCB FROM hojaicp WHERE NUMEROQUINCENA = '$quincena' AND TPLANTEL = 'OFICIALES'";
        $resEmpOficialesCP = @mysql_query($queEmpOficialesCP,$conexion) or die(mysql_error());
        $totEmpOficialesCP = @mysql_num_rows($resEmpOficialesCP);
        $numfilasOficialesCP = @mysql_affected_rows(); 



while($row = @mysql_fetch_array($resEmpOficialesCP)) 
{ 



$P01=$row["P01"];
$P_01A=$row["P_01A"];
$P_01B=$row["P_01B"];
$P_01C=$row["P_01C"];
$P_01D=$row["P_01D"];
$P_01E=$row["P_01E"];
$P18=$row["P18"];
$P19=$row["P19"];
$P02=$row["P02"];
$P03=$row["P03"];
$P04=$row["P04"];
$P05=$row["P05"];
$P06=$row["P06"];
$P07=$row["P07"];
$P08=$row["P08"];
$P09=$row["P09"];
$P10=$row["P10"];
$P11=$row["P11"];
$P12=$row["P12"];
$P13=$row["P13"];
$P14=$row["P14"];
$P15=$row["P15"];
$P16=$row["P16"];
$P17=$row["P17"];
$P20=$row["P20"];
$P21=$row["P21"];
$P22=$row["P22"];
$P23=$row["P23"];
$P24=$row["P24"];
$P25=$row["P25"];
$P26=$row["P26"];
$P27=$row["P27"];
$P28=$row["P28"];
$P29=$row["P29"];
$P30=$row["P30"];
$P31=$row["P31"];
$P32=$row["P32"];
$P33=$row["P33"];
$P34=$row["P34"];
$P35=$row["P35"];
$P36=$row["P36"];
$P37=$row["P37"];
$P38=$row["P38"];
$P39=$row["P39"];
$P40=$row["P40"];
$P41=$row["P41"];
$P42=$row["P42"];
$P43=$row["P43"];
$P44=$row["P44"];
$P45=$row["P45"];
$P46=$row["P46"];
$P47=$row["P47"];
$PPE=$row["PPE"];
$PPG=$row["PPG"];


$D01=$row["D01"];
$D02=$row["D02"];
$D03=$row["D03"];
$D04=$row["D04"];
$D05=$row["D05"];
$D06=$row["D06"];
$D07=$row["D07"];
$D08=$row["D08"];
$D09=$row["D09"];
$D10=$row["D10"];
$D11=$row["D11"];
$D12=$row["D12"];
$D13=$row["D13"];
$D14=$row["D14"];
$D15=$row["D15"];
$D16=$row["D16"];
$D17=$row["D17"];
$D18=$row["D18"];
$D19=$row["D19"];
$D20=$row["D20"];
$D21=$row["D21"];
$D22=$row["D22"];
$D23=$row["D23"];
$D24=$row["D24"];
$D25=$row["D25"];
$D26=$row["D26"];
$D27=$row["D27"];
$D28=$row["D28"];
$D29=$row["D29"];
$D30=$row["D30"];
$D31=$row["D31"];
$D32=$row["D32"];
$D33=$row["D33"];
$D34=$row["D34"];
$D35=$row["D35"];
$D36=$row["D36"];
$D37=$row["D37"];
$D38=$row["D38"];
$D39=$row["D39"];
$D40=$row["D40"];
$D41=$row["D41"];
$D42=$row["D42"];
$DCB=$row["DCB"];



$worksheet->write(8,4,$P01,$decimal_format);
$worksheet->write(9,4,$P_01A,$decimal_format);
$worksheet->write(10,4,$P_01B,$decimal_format);
$worksheet->write(11,4,$P_01C,$decimal_format);
$worksheet->write(12,4,$P_01D,$decimal_format);
$worksheet->write(13,4,$P_01E,$decimal_format);
$worksheet->write(14,4,$P18,$decimal_format);
$worksheet->write(15,4,$P19,$decimal_format);
$worksheet->write(19,4,$P02,$decimal_format);
$worksheet->write(20,4,$P03,$decimal_format);
$worksheet->write(21,4,$P04,$decimal_format);
$worksheet->write(22,4,$P05,$decimal_format);
$worksheet->write(23,4,$P06,$decimal_format);
$worksheet->write(24,4,$P07,$decimal_format);
$worksheet->write(25,4,$P08,$decimal_format);
$worksheet->write(26,4,$P09,$decimal_format);
$worksheet->write(27,4,$P10,$decimal_format);
$worksheet->write(28,4,$P11,$decimal_format);
$worksheet->write(29,4,$P12,$decimal_format);
$worksheet->write(30,4,$P13,$decimal_format);
$worksheet->write(31,4,$P14,$decimal_format);
$worksheet->write(32,4,$P15,$decimal_format);
$worksheet->write(33,4,$P16,$decimal_format);
$worksheet->write(34,4,$P17,$decimal_format);
$worksheet->write(35,4,$P20,$decimal_format);
$worksheet->write(36,4,$P21,$decimal_format);
$worksheet->write(37,4,$P22,$decimal_format);
$worksheet->write(38,4,$P23,$decimal_format);
$worksheet->write(39,4,$P24,$decimal_format);
$worksheet->write(40,4,$P25,$decimal_format);
$worksheet->write(41,4,$P26,$decimal_format);
$worksheet->write(42,4,$P27,$decimal_format);
$worksheet->write(43,4,$P28,$decimal_format);
$worksheet->write(44,4,$P29,$decimal_format);
$worksheet->write(45,4,$P30,$decimal_format);
$worksheet->write(46,4,$P31,$decimal_format);
$worksheet->write(47,4,$P32,$decimal_format);
$worksheet->write(48,4,$P33,$decimal_format);
$worksheet->write(49,4,$P34,$decimal_format);
$worksheet->write(50,4,$P35,$decimal_format);
$worksheet->write(51,4,$P36,$decimal_format);
$worksheet->write(52,4,$P37,$decimal_format);
$worksheet->write(53,4,$P38,$decimal_format);
$worksheet->write(54,4,$P39,$decimal_format);
$worksheet->write(55,4,$P40,$decimal_format);
$worksheet->write(56,4,$P41,$decimal_format);
$worksheet->write(57,4,$P42,$decimal_format);
$worksheet->write(58,4,$P43,$decimal_format);
$worksheet->write(59,4,$P44,$decimal_format);
$worksheet->write(60,4,$P45,$decimal_format);
$worksheet->write(61,4,$P46,$decimal_format);
$worksheet->write(62,4,$P47,$decimal_format);
$worksheet->write(63,4,$PPE,$decimal_format);
$worksheet->write(64,4,$PPG,$decimal_format);
$worksheet->write(70,4,$D01,$decimal_format);
$worksheet->write(71,4,$D02,$decimal_format);
$worksheet->write(72,4,$D03,$decimal_format);
$worksheet->write(73,4,$D04,$decimal_format);
$worksheet->write(74,4,$D05,$decimal_format);
$worksheet->write(75,4,$D06,$decimal_format);
$worksheet->write(76,4,$D07,$decimal_format);
$worksheet->write(77,4,$D08,$decimal_format);
$worksheet->write(78,4,$D09,$decimal_format);
$worksheet->write(79,4,$D10,$decimal_format);
$worksheet->write(80,4,$D11,$decimal_format);
$worksheet->write(81,4,$D12,$decimal_format);
$worksheet->write(82,4,$D13,$decimal_format);
$worksheet->write(83,4,$D14,$decimal_format);
$worksheet->write(84,4,$D15,$decimal_format);
$worksheet->write(85,4,$D16,$decimal_format);
$worksheet->write(86,4,$D17,$decimal_format);
$worksheet->write(87,4,$D18,$decimal_format);
$worksheet->write(88,4,$D19,$decimal_format);
$worksheet->write(89,4,$D20,$decimal_format);
$worksheet->write(90,4,$D21,$decimal_format);
$worksheet->write(91,4,$D22,$decimal_format);
$worksheet->write(92,4,$D23,$decimal_format);
$worksheet->write(93,4,$D24,$decimal_format);
$worksheet->write(94,4,$D25,$decimal_format);
$worksheet->write(95,4,$D26,$decimal_format);
$worksheet->write(96,4,$D27,$decimal_format);
$worksheet->write(97,4,$D28,$decimal_format);
$worksheet->write(98,4,$D29,$decimal_format);
$worksheet->write(99,4,$D30,$decimal_format);
$worksheet->write(100,4,$D31,$decimal_format);
$worksheet->write(101,4,$D32,$decimal_format);
$worksheet->write(102,4,$D33,$decimal_format);
$worksheet->write(103,4,$D34,$decimal_format);
$worksheet->write(104,4,$D35,$decimal_format);
$worksheet->write(105,4,$D36,$decimal_format);
$worksheet->write(106,4,$D37,$decimal_format);
$worksheet->write(107,4,$D38,$decimal_format);
$worksheet->write(108,4,$D39,$decimal_format);
$worksheet->write(109,4,$D40,$decimal_format);
$worksheet->write(110,4,$D41,$decimal_format);
$worksheet->write(111,4,$D42,$decimal_format);
$worksheet->write(112,4,$DCB,$decimal_format);
}
		
	
$worksheet->writeFormula(16,2,  "=SUM(C9:C16)",$decimal_format);
$worksheet->writeFormula(16,4,  "=SUM(E9:E16)",$decimal_format);


$worksheet->writeFormula(66,2,  "=SUM(C18:C65)",$decimal_format);
$worksheet->writeFormula(66,4,  "=SUM(E18:E65)",$decimal_format);

$worksheet->writeFormula(67,2,  "=SUM(C17+C67)",$decimal_format);
$worksheet->writeFormula(67,4,  "=SUM(E17+E67)",$decimal_format);


$worksheet->writeFormula(113,2,  "=SUM(C71:C113)",$decimal_format);
$worksheet->writeFormula(113,4,  "=SUM(E71:E113)",$decimal_format);		

$worksheet->writeFormula(114,2,  "=C68-C114",$decimal_format);
$worksheet->writeFormula(114,4,  "=E68-E114",$decimal_format);				  
									





$worksheet =& $workbook->addWorksheet('OFICIALES2');
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.25);
$format_estadisticas =& $workbook->addFormat();
$format_estadisticas->setSize(13);
$format_estadisticas->setFontFamily('Calibri');
$format_estadisticas->setBold();
	 
$format_estadisticas2 =& $workbook->addFormat();
$format_estadisticas2 ->setSize(13);
$format_estadisticas2->setFontFamily('Calibri');
$format_estadisticas2->setBold();

$format_estadisticas3 =& $workbook->addFormat();
$format_estadisticas3->setSize(12);
$format_estadisticas3->setFontFamily('Calibri');
$format_estadisticas3->setBold();
$format_estadisticas3->setAlign('center');
$format_estadisticas3->setFgColor('gray');
	 
$decimal_format =& $workbook->addFormat();
$decimal_format->setNumFormat('_-\\'.$currency_symbol.'$ #,##0.00_-;"-'.$currency_symbol.'"$ #,##0.00_-;_-\\'.$currency_symbol.'$ -??_-;_-@_-');
$decimal_format->setBold();
	
	  
       $worksheet->setMerge(0, 1, 0, 3);
       $worksheet->setMerge(1, 1, 1, 3);
	   $worksheet->setMerge(2, 1, 2, 3);
	   $worksheet->setMerge(3, 1, 3, 3);
	   $worksheet->setMerge(4, 1, 4, 3);
	 
	   $worksheet->setColumn(0,0,59); 
	   $worksheet->setColumn(1,1,20);
       $worksheet->setColumn(2,2,24);
       $worksheet->setColumn(3,3,24);
       $worksheet->setColumn(4,4,23.14);	   
	 
	   $worksheet->insertBitmap(0,0,'Images/Sefi.bmp',0,0,.60,.60);
       $worksheet->write(0,1,'GOBIERNO DEL ESTADO DE GUERRERO',$format_estadisticas3);
	   $worksheet->write(1,1,'COLEGIO DE BACHILLERES',$format_estadisticas3);
	   $worksheet->write(2,1,'ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS',$format_estadisticas3);
	   $worksheet->write(3,1,$numeroquincenatexto.' '.$mes.' DEL '.$quincena2,$format_estadisticas3);
	   $worksheet->write(4,1,'PLANTELES OFICIALES',$format_estadisticas3);
	   $worksheet->write(6,1,'PRESUPUESTADO',$format_estadisticas3);
	   $worksheet->write(6,2,'EJERCIDO',$format_estadisticas3);
       $worksheet->write(6,3,'SUPERAVIT/DEFICIT',$format_estadisticas3);
         
	   $worksheet->write(9,0,'CONCEPTOS GRAVADOS ISSSTE',$format_estadisticas);
	   $worksheet->writeFormula(9,1,"=OFICIALES1!C17",$decimal_format);
       $worksheet->writeFormula(9,2,"=OFICIALES1!E17",$decimal_format);
       $worksheet->writeFormula(9,3,"=B10-C10",$decimal_format);	
	   $worksheet->write(11,0,' D-03  SEG. DE SALUD Y ACTIVOS  ISSSTE 7.375%',$format_estadisticas);
	   $worksheet->writeFormula(11,1,"=(B10*7.375)/100",$decimal_format);
       $worksheet->writeFormula(11,2,"=(C10*7.375)/100",$decimal_format);
       $worksheet->writeFormula(11,3,"=B12-C12",$decimal_format);


	  $worksheet->write(12,0,' D-21  SEG.DE SALUD PENSIONADOS  ISSSTE 0.72% ',$format_estadisticas);
      $worksheet->writeFormula(12,1,"=(B10*0.72)/100",$decimal_format);
      $worksheet->writeFormula(12,2,"=(C10*0.72)/100",$decimal_format);
      $worksheet->writeFormula(12,3,"=B13-C13",$decimal_format);
	

	   $worksheet->write(13,0,'          RIESGO DE TRABAJO 0.75% ',$format_estadisticas);
	   $worksheet->writeFormula(13,1,"=(B10*0.75)/100",$decimal_format);
       $worksheet->writeFormula(13,2,"=(C10*0.75)/100",$decimal_format);
       $worksheet->writeFormula(13,3,"=B14-C14",$decimal_format);
	
	   
	   $worksheet->write(14,0,' D-04  SEG. DE RET.CESANTIA EN EDAD AVANZADA 5.175% ',$format_estadisticas);
	   $worksheet->writeFormula(14,1,"=(B10*5.175)/100",$decimal_format);
       $worksheet->writeFormula(14,2,"=(C10*5.175)/100",$decimal_format);
       $worksheet->writeFormula(14,3,"=B15-C15",$decimal_format);
	  

	  $worksheet->write(15,0,' D-22  SEG. DE INVALIDEZ Y VIDA 0.625% ',$format_estadisticas);
       $worksheet->writeFormula(15,1,"=(B10*0.625)/100",$decimal_format);
       $worksheet->writeFormula(15,2,"=(C10*0.625)/100",$decimal_format);
       $worksheet->writeFormula(15,3,"=B16-C16",$decimal_format);
	

	  $worksheet->write(16,0,' D-23  SERV. SOC. Y CULTURALES ISSSTE 0.5 ',$format_estadisticas);
       $worksheet->writeFormula(16,1,"=(B10*0.5)/100",$decimal_format);
       $worksheet->writeFormula(16,2,"=(C10*0.5)/100",$decimal_format);
       $worksheet->writeFormula(16,3,"=B17-C17",$decimal_format);
	

	  $worksheet->write(17,0,'          FOVISSTE 5% ',$format_estadisticas);
       $worksheet->writeFormula(17,1,"=(B10*5)/100",$decimal_format);
       $worksheet->writeFormula(17,2,"=(C10*5)/100",$decimal_format);
       $worksheet->writeFormula(17,3,"=B18-C18",$decimal_format);
	  

	  $worksheet->write(19,0,' APORTACIÓN AL PROGRAMA ',$format_estadisticas);
	  
      $worksheet->writeFormula(19,3,"=SUM(D10:D19)",$decimal_format);
	  $worksheet->writeFormula(19,2,"=D20",$decimal_format);
	  
	  
	  
	   $worksheet->write(21,0,' TOTALES ',$format_estadisticas);
	   $worksheet->writeFormula(21,1,"=SUM(B10:B21)",$decimal_format);
       $worksheet->writeFormula(21,2,"=SUM(C10:C21)",$decimal_format);
       
	   
	   
	   
	   $worksheet->write(23,0,' APORTACIÓN A PREVISION SOCIAL ',$format_estadisticas);
	  $worksheet->writeFormula(23,1,"=D20",$decimal_format);
	   
	   
	   $worksheet->write(25,0,' PPE Y PPG ',$format_estadisticas);
	  $worksheet->writeFormula(25,1,"=OFICIALES1!E64+OFICIALES1!E65",$decimal_format);
	  

	  $worksheet->write(27,0,' PREV. SOCIAL CONTINGENTE ',$format_estadisticas);
	  $worksheet->writeFormula(27,1,"=B24-B26",$decimal_format);




////////////////////////////////////////////////////
////////////////////////////////////////////////////	 

//////////////////////////////////////////////////////
////////////////////////////////TOTALES

$worksheet =& $workbook->addWorksheet('TOTALES1');
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.5);

      $format_estadisticas =& $workbook->addFormat();
	  $format_estadisticas->setSize(12);
	  $format_estadisticas->setFontFamily('Calibri');
      $format_estadisticas->setBold();
	      
	  $format_estadisticas2 =& $workbook->addFormat();
	  $format_estadisticas2 ->setSize(12);
	  $format_estadisticas2->setFontFamily('Calibri');
	  $format_estadisticas2->setBold();
	  
	  $format_estadisticas3 =& $workbook->addFormat();
$format_estadisticas3->setSize(12);
$format_estadisticas3->setFontFamily('Calibri');
$format_estadisticas3->setBold();
$format_estadisticas3->setAlign('center');
$format_estadisticas3->setFgColor('gray');
	 
	  $decimal_format =& $workbook->addFormat();
      $decimal_format->setNumFormat('_-\\'.$currency_symbol.'$ #,##0.00_-;"-'.$currency_symbol.'"$ #,##0.00_-;_-\\'.$currency_symbol.'$ -??_-;_-@_-');
      $decimal_format->setBold();
	     
	 $worksheet->setMerge(0, 1, 0, 4);
       $worksheet->setMerge(1, 1, 1, 4);
	   $worksheet->setMerge(2, 1, 2, 4);
	   $worksheet->setMerge(3, 1, 3, 4);
	   $worksheet->setMerge(4, 1, 4, 4);
	 
	   $worksheet->setColumn(0,0,40.71); 
	   $worksheet->setColumn(1,1,14.14);
       $worksheet->setColumn(2,2,31.86);
       $worksheet->setColumn(3,3,10.71);
       $worksheet->setColumn(4,4,23.14);	   
	 
	   $worksheet->insertBitmap(0,0,'Images/Sefi.bmp',0,0,.60,.60);
       $worksheet->write(0,1,'GOBIERNO DEL ESTADO DE GUERRERO',$format_estadisticas3);
	   $worksheet->write(1,1,'COLEGIO DE BACHILLERES',$format_estadisticas3);
	   $worksheet->write(2,1,'ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS',$format_estadisticas3);
	   $worksheet->write(3,1,$numeroquincenatexto.' '.$mes.' DEL '.$quincena2,$format_estadisticas3);
	   $worksheet->write(4,1,'TOTALES',$format_estadisticas3);
	   $worksheet->write(6,2,'PRESUPUESTADO',$format_estadisticas3);
	   $worksheet->write(6,4,'EJERCIDO',$format_estadisticas3);
	 
	 $worksheet->write(7,0,'CONCEPTOS GRAVABLES',$format_estadisticas);
	 $worksheet->write(7,1,'CLAVE',$format_estadisticas);
	 $worksheet->write(8,1,'P01',$format_estadisticas);
	 $worksheet->write(9,1,'P_01A',$format_estadisticas);
	 $worksheet->write(10,1,'P_01B',$format_estadisticas);
	 $worksheet->write(11,1,'P_01C',$format_estadisticas);
	 $worksheet->write(12,1,'P_01D',$format_estadisticas);
	 $worksheet->write(13,1,'P_01E',$format_estadisticas);
	 $worksheet->write(14,1,'P18',$format_estadisticas);
	 $worksheet->write(15,1,'P19',$format_estadisticas);
			  
	  
	 $worksheet->write(16,0,'SUMA',$format_estadisticas);
	 $worksheet->write(18,0,'CONCEPTOS NO GRAVABLES',$format_estadisticas);
	 
	 
	 $worksheet->write(18,1,'CLAVE',$format_estadisticas);
	 $worksheet->write(19,1,'P02',$format_estadisticas);
	 $worksheet->write(20,1,'P03',$format_estadisticas);
	 $worksheet->write(21,1,'P04',$format_estadisticas);
	 $worksheet->write(22,1,'P05',$format_estadisticas);
	 $worksheet->write(23,1,'P06',$format_estadisticas);
	 $worksheet->write(24,1,'P07',$format_estadisticas);
	 $worksheet->write(25,1,'P08',$format_estadisticas);
	 $worksheet->write(26,1,'P09',$format_estadisticas);
	 $worksheet->write(27,1,'P10',$format_estadisticas);
	 $worksheet->write(28,1,'P11',$format_estadisticas);
	 $worksheet->write(29,1,'P12',$format_estadisticas);
	 $worksheet->write(30,1,'P13',$format_estadisticas);
	 $worksheet->write(31,1,'P14',$format_estadisticas);
	 $worksheet->write(32,1,'P15',$format_estadisticas);
	 $worksheet->write(33,1,'P16',$format_estadisticas);
	 $worksheet->write(34,1,'P17',$format_estadisticas);
	 $worksheet->write(35,1,'P20',$format_estadisticas);
	 $worksheet->write(36,1,'P21',$format_estadisticas);
	 $worksheet->write(37,1,'P22',$format_estadisticas);
	 $worksheet->write(38,1,'P23',$format_estadisticas);
	 $worksheet->write(39,1,'P24',$format_estadisticas);
	 $worksheet->write(40,1,'P25',$format_estadisticas);
	 $worksheet->write(41,1,'P26',$format_estadisticas);
	 $worksheet->write(42,1,'P27',$format_estadisticas);
	 $worksheet->write(43,1,'P28',$format_estadisticas);
	 $worksheet->write(44,1,'P29',$format_estadisticas);
	 $worksheet->write(45,1,'P30',$format_estadisticas);
	 $worksheet->write(46,1,'P31',$format_estadisticas);
	 $worksheet->write(47,1,'P32',$format_estadisticas);
	 $worksheet->write(48,1,'P33',$format_estadisticas);
	 $worksheet->write(49,1,'P34',$format_estadisticas);
	 $worksheet->write(50,1,'P35',$format_estadisticas);
	 $worksheet->write(51,1,'P36',$format_estadisticas);
	 $worksheet->write(52,1,'P37',$format_estadisticas);
	 $worksheet->write(53,1,'P38',$format_estadisticas);
     $worksheet->write(54,1,'P39',$format_estadisticas);
	 $worksheet->write(55,1,'P40',$format_estadisticas);
	 $worksheet->write(56,1,'P41',$format_estadisticas);
	 $worksheet->write(57,1,'P42',$format_estadisticas);
	 $worksheet->write(58,1,'P43',$format_estadisticas);
	 $worksheet->write(59,1,'P44',$format_estadisticas);
	 $worksheet->write(60,1,'P45',$format_estadisticas);
	 $worksheet->write(61,1,'P46',$format_estadisticas);
	 $worksheet->write(62,1,'P47',$format_estadisticas);
	 $worksheet->write(63,1,'PPE',$format_estadisticas);
	 $worksheet->write(64,1,'PPG',$format_estadisticas);
	 $worksheet->write(66,0,'SUMA',$format_estadisticas);
	 $worksheet->write(67,0,'TOTAL PERCEPCIONES',$format_estadisticas);
	    $worksheet->write(69,0,'DEDUCCIONES',$format_estadisticas);
	    $worksheet->write(69,1,'CLAVE',$format_estadisticas);
		$worksheet->write(70,1,'D01',$format_estadisticas);
	    $worksheet->write(71,1,'D02',$format_estadisticas);
		$worksheet->write(72,1,'D03',$format_estadisticas);
		$worksheet->write(73,1,'D04',$format_estadisticas);
		$worksheet->write(74,1,'D05',$format_estadisticas);
		$worksheet->write(75,1,'D06',$format_estadisticas);
		$worksheet->write(76,1,'D07',$format_estadisticas);
		$worksheet->write(77,1,'D08',$format_estadisticas);
		$worksheet->write(78,1,'D09',$format_estadisticas);
		$worksheet->write(79,1,'D10',$format_estadisticas);
		$worksheet->write(80,1,'D11',$format_estadisticas);
		$worksheet->write(81,1,'D12',$format_estadisticas);
		$worksheet->write(82,1,'D13',$format_estadisticas);
		$worksheet->write(83,1,'D14',$format_estadisticas);
		$worksheet->write(84,1,'D15',$format_estadisticas);
		$worksheet->write(85,1,'D16',$format_estadisticas);
		$worksheet->write(86,1,'D17',$format_estadisticas);
		$worksheet->write(87,1,'D18',$format_estadisticas);
		$worksheet->write(88,1,'D19',$format_estadisticas);
		$worksheet->write(89,1,'D20',$format_estadisticas);
		$worksheet->write(90,1,'D21',$format_estadisticas);
		$worksheet->write(91,1,'D22',$format_estadisticas);
		$worksheet->write(92,1,'D23',$format_estadisticas);
		$worksheet->write(93,1,'D24',$format_estadisticas);
		$worksheet->write(94,1,'D25',$format_estadisticas);
		$worksheet->write(95,1,'D26',$format_estadisticas);
		$worksheet->write(96,1,'D27',$format_estadisticas);
		$worksheet->write(97,1,'D28',$format_estadisticas);
		$worksheet->write(98,1,'D29',$format_estadisticas);
		$worksheet->write(99,1,'D30',$format_estadisticas);
		$worksheet->write(100,1,'D31',$format_estadisticas);
		$worksheet->write(101,1,'D32',$format_estadisticas);
		$worksheet->write(102,1,'D33',$format_estadisticas);
		$worksheet->write(103,1,'D34',$format_estadisticas);
		$worksheet->write(104,1,'D35',$format_estadisticas);
		$worksheet->write(105,1,'D36',$format_estadisticas);
		$worksheet->write(106,1,'D37',$format_estadisticas);
		$worksheet->write(107,1,'D38',$format_estadisticas);
		$worksheet->write(108,1,'D39',$format_estadisticas);
		$worksheet->write(109,1,'D40',$format_estadisticas);
		$worksheet->write(110,1,'D41',$format_estadisticas);
		$worksheet->write(111,1,'D42',$format_estadisticas);
		$worksheet->write(112,1,'DCB',$format_estadisticas);
		



$worksheet->write(113,0,'TOTAL DEDUCCIONES',$format_estadisticas);
$worksheet->write(114,0,'NETO A RECIBIR',$format_estadisticas);
$queEmpTotales = "SELECT SUM(P_01)   AS   P01,
SUM(P_01A)   AS   P_01A,
SUM(P_01B)   AS   P_01B,
SUM(P_01C)   AS   P_01C,
SUM(P_01D)   AS   P_01D,
SUM(P_01E)   AS   P_01E,
SUM(P_18)   AS   P18,
SUM(P_19)   AS   P19,
SUM(P_02)   AS   P02,
SUM(P_03)   AS   P03,
SUM(P_04)   AS   P04,
SUM(P_05)   AS   P05,
SUM(P_06)   AS   P06,
SUM(P_07)   AS   P07,
SUM(P_08)   AS   P08,
SUM(P_09)   AS   P09,
SUM(P_10)   AS   P10,
SUM(P_11)   AS   P11,
SUM(P_12)   AS   P12,
SUM(P_13)   AS   P13,
SUM(P_14)   AS   P14,
SUM(P_15)   AS   P15,
SUM(P_16)   AS   P16,
SUM(P_17)   AS   P17,
SUM(P_20)   AS   P20,
SUM(P_21)   AS   P21,
SUM(P_22)   AS   P22,
SUM(P_23)   AS   P23,
SUM(P_24)   AS   P24,
SUM(P_25)   AS   P25,
SUM(P_26)   AS   P26,
SUM(P_27)   AS   P27,
SUM(P_28)   AS   P28,
SUM(P_29)   AS   P29,
SUM(P_30)   AS   P30,
SUM(P_31)   AS   P31,
SUM(P_32)   AS   P32,
SUM(P_33)   AS   P33,
SUM(P_34)   AS   P34,
SUM(P_35)   AS   P35,
SUM(P_36)   AS   P36,
SUM(P_37)   AS   P37,
SUM(P_38)   AS   P38,
SUM(P_39)   AS   P39,
SUM(P_40)   AS   P40,
SUM(P_41)   AS   P41,
SUM(P_42)   AS   P42,
SUM(P_43)   AS   P43,
SUM(P_44)   AS   P44,
SUM(P_45)   AS   P45,
SUM(P_46)   AS   P46,
SUM(P_47)   AS   P47,
SUM(P_PE)   AS   PPE,
SUM(P_PG)   AS   PPG,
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
SUM(D_CB)   AS   DCB FROM hojai WHERE NUMEROQUINCENA = '$quincena' ";
        $resEmpTotales = @mysql_query($queEmpTotales,$conexion) or die(mysql_error());
        $totEmpTotales = @mysql_num_rows($resEmpTotales);
        $numfilasTotales = @mysql_affected_rows();        						
	
 
    
	 



while($row = @mysql_fetch_array($resEmpTotales)) 
{ 



$P01=$row["P01"];
$P_01A=$row["P_01A"];
$P_01B=$row["P_01B"];
$P_01C=$row["P_01C"];
$P_01D=$row["P_01D"];
$P_01E=$row["P_01E"];
$P18=$row["P18"];
$P19=$row["P19"];
$P02=$row["P02"];
$P03=$row["P03"];
$P04=$row["P04"];
$P05=$row["P05"];
$P06=$row["P06"];
$P07=$row["P07"];
$P08=$row["P08"];
$P09=$row["P09"];
$P10=$row["P10"];
$P11=$row["P11"];
$P12=$row["P12"];
$P13=$row["P13"];
$P14=$row["P14"];
$P15=$row["P15"];
$P16=$row["P16"];
$P17=$row["P17"];
$P20=$row["P20"];
$P21=$row["P21"];
$P22=$row["P22"];
$P23=$row["P23"];
$P24=$row["P24"];
$P25=$row["P25"];
$P26=$row["P26"];
$P27=$row["P27"];
$P28=$row["P28"];
$P29=$row["P29"];
$P30=$row["P30"];
$P31=$row["P31"];
$P32=$row["P32"];
$P33=$row["P33"];
$P34=$row["P34"];
$P35=$row["P35"];
$P36=$row["P36"];
$P37=$row["P37"];
$P38=$row["P38"];
$P39=$row["P39"];
$P40=$row["P40"];
$P41=$row["P41"];
$P42=$row["P42"];
$P43=$row["P43"];
$P44=$row["P44"];
$P45=$row["P45"];
$P46=$row["P46"];
$P47=$row["P47"];
$PPE=$row["PPE"];
$PPG=$row["PPG"];


$D01=$row["D01"];
$D02=$row["D02"];
$D03=$row["D03"];
$D04=$row["D04"];
$D05=$row["D05"];
$D06=$row["D06"];
$D07=$row["D07"];
$D08=$row["D08"];
$D09=$row["D09"];
$D10=$row["D10"];
$D11=$row["D11"];
$D12=$row["D12"];
$D13=$row["D13"];
$D14=$row["D14"];
$D15=$row["D15"];
$D16=$row["D16"];
$D17=$row["D17"];
$D18=$row["D18"];
$D19=$row["D19"];
$D20=$row["D20"];
$D21=$row["D21"];
$D22=$row["D22"];
$D23=$row["D23"];
$D24=$row["D24"];
$D25=$row["D25"];
$D26=$row["D26"];
$D27=$row["D27"];
$D28=$row["D28"];
$D29=$row["D29"];
$D30=$row["D30"];
$D31=$row["D31"];
$D32=$row["D32"];
$D33=$row["D33"];
$D34=$row["D34"];
$D35=$row["D35"];
$D36=$row["D36"];
$D37=$row["D37"];
$D38=$row["D38"];
$D39=$row["D39"];
$D40=$row["D40"];
$D41=$row["D41"];
$D42=$row["D42"];
$DCB=$row["DCB"];



$worksheet->write(8,2,$P01,$decimal_format);
$worksheet->write(9,2,$P_01A,$decimal_format);
$worksheet->write(10,2,$P_01B,$decimal_format);
$worksheet->write(11,2,$P_01C,$decimal_format);
$worksheet->write(12,2,$P_01D,$decimal_format);
$worksheet->write(13,2,$P_01E,$decimal_format);
$worksheet->write(14,2,$P18,$decimal_format);
$worksheet->write(15,2,$P19,$decimal_format);
$worksheet->write(19,2,$P02,$decimal_format);
$worksheet->write(20,2,$P03,$decimal_format);
$worksheet->write(21,2,$P04,$decimal_format);
$worksheet->write(22,2,$P05,$decimal_format);
$worksheet->write(23,2,$P06,$decimal_format);
$worksheet->write(24,2,$P07,$decimal_format);
$worksheet->write(25,2,$P08,$decimal_format);
$worksheet->write(26,2,$P09,$decimal_format);
$worksheet->write(27,2,$P10,$decimal_format);
$worksheet->write(28,2,$P11,$decimal_format);
$worksheet->write(29,2,$P12,$decimal_format);
$worksheet->write(30,2,$P13,$decimal_format);
$worksheet->write(31,2,$P14,$decimal_format);
$worksheet->write(32,2,$P15,$decimal_format);
$worksheet->write(33,2,$P16,$decimal_format);
$worksheet->write(34,2,$P17,$decimal_format);
$worksheet->write(35,2,$P20,$decimal_format);
$worksheet->write(36,2,$P21,$decimal_format);
$worksheet->write(37,2,$P22,$decimal_format);
$worksheet->write(38,2,$P23,$decimal_format);
$worksheet->write(39,2,$P24,$decimal_format);
$worksheet->write(40,2,$P25,$decimal_format);
$worksheet->write(41,2,$P26,$decimal_format);
$worksheet->write(42,2,$P27,$decimal_format);
$worksheet->write(43,2,$P28,$decimal_format);
$worksheet->write(44,2,$P29,$decimal_format);
$worksheet->write(45,2,$P30,$decimal_format);
$worksheet->write(46,2,$P31,$decimal_format);
$worksheet->write(47,2,$P32,$decimal_format);
$worksheet->write(48,2,$P33,$decimal_format);
$worksheet->write(49,2,$P34,$decimal_format);
$worksheet->write(50,2,$P35,$decimal_format);
$worksheet->write(51,2,$P36,$decimal_format);
$worksheet->write(52,2,$P37,$decimal_format);
$worksheet->write(53,2,$P38,$decimal_format);
$worksheet->write(54,2,$P39,$decimal_format);
$worksheet->write(55,2,$P40,$decimal_format);
$worksheet->write(56,2,$P41,$decimal_format);
$worksheet->write(57,2,$P42,$decimal_format);
$worksheet->write(58,2,$P43,$decimal_format);
$worksheet->write(59,2,$P44,$decimal_format);
$worksheet->write(60,2,$P45,$decimal_format);
$worksheet->write(61,2,$P46,$decimal_format);
$worksheet->write(62,2,$P47,$decimal_format);
$worksheet->write(63,2,$PPE,$decimal_format);
$worksheet->write(64,2,$PPG,$decimal_format);
$worksheet->write(70,2,$D01,$decimal_format);
$worksheet->write(71,2,$D02,$decimal_format);
$worksheet->write(72,2,$D03,$decimal_format);
$worksheet->write(73,2,$D04,$decimal_format);
$worksheet->write(74,2,$D05,$decimal_format);
$worksheet->write(75,2,$D06,$decimal_format);
$worksheet->write(76,2,$D07,$decimal_format);
$worksheet->write(77,2,$D08,$decimal_format);
$worksheet->write(78,2,$D09,$decimal_format);
$worksheet->write(79,2,$D10,$decimal_format);
$worksheet->write(80,2,$D11,$decimal_format);
$worksheet->write(81,2,$D12,$decimal_format);
$worksheet->write(82,2,$D13,$decimal_format);
$worksheet->write(83,2,$D14,$decimal_format);
$worksheet->write(84,2,$D15,$decimal_format);
$worksheet->write(85,2,$D16,$decimal_format);
$worksheet->write(86,2,$D17,$decimal_format);
$worksheet->write(87,2,$D18,$decimal_format);
$worksheet->write(88,2,$D19,$decimal_format);
$worksheet->write(89,2,$D20,$decimal_format);
$worksheet->write(90,2,$D21,$decimal_format);
$worksheet->write(91,2,$D22,$decimal_format);
$worksheet->write(92,2,$D23,$decimal_format);
$worksheet->write(93,2,$D24,$decimal_format);
$worksheet->write(94,2,$D25,$decimal_format);
$worksheet->write(95,2,$D26,$decimal_format);
$worksheet->write(96,2,$D27,$decimal_format);
$worksheet->write(97,2,$D28,$decimal_format);
$worksheet->write(98,2,$D29,$decimal_format);
$worksheet->write(99,2,$D30,$decimal_format);
$worksheet->write(100,2,$D31,$decimal_format);
$worksheet->write(101,2,$D32,$decimal_format);
$worksheet->write(102,2,$D33,$decimal_format);
$worksheet->write(103,2,$D34,$decimal_format);
$worksheet->write(104,2,$D35,$decimal_format);
$worksheet->write(105,2,$D36,$decimal_format);
$worksheet->write(106,2,$D37,$decimal_format);
$worksheet->write(107,2,$D38,$decimal_format);
$worksheet->write(108,2,$D39,$decimal_format);
$worksheet->write(109,2,$D40,$decimal_format);
$worksheet->write(110,2,$D41,$decimal_format);
$worksheet->write(111,2,$D42,$decimal_format);
$worksheet->write(112,2,$DCB,$decimal_format);




}



$queEmpTotalesCP = "SELECT SUM(P_01)   AS   P01,
SUM(P_01A)   AS   P_01A,
SUM(P_01B)   AS   P_01B,
SUM(P_01C)   AS   P_01C,
SUM(P_01D)   AS   P_01D,
SUM(P_01E)   AS   P_01E,
SUM(P_18)   AS   P18,
SUM(P_19)   AS   P19,
SUM(P_02)   AS   P02,
SUM(P_03)   AS   P03,
SUM(P_04)   AS   P04,
SUM(P_05)   AS   P05,
SUM(P_06)   AS   P06,
SUM(P_07)   AS   P07,
SUM(P_08)   AS   P08,
SUM(P_09)   AS   P09,
SUM(P_10)   AS   P10,
SUM(P_11)   AS   P11,
SUM(P_12)   AS   P12,
SUM(P_13)   AS   P13,
SUM(P_14)   AS   P14,
SUM(P_15)   AS   P15,
SUM(P_16)   AS   P16,
SUM(P_17)   AS   P17,
SUM(P_20)   AS   P20,
SUM(P_21)   AS   P21,
SUM(P_22)   AS   P22,
SUM(P_23)   AS   P23,
SUM(P_24)   AS   P24,
SUM(P_25)   AS   P25,
SUM(P_26)   AS   P26,
SUM(P_27)   AS   P27,
SUM(P_28)   AS   P28,
SUM(P_29)   AS   P29,
SUM(P_30)   AS   P30,
SUM(P_31)   AS   P31,
SUM(P_32)   AS   P32,
SUM(P_33)   AS   P33,
SUM(P_34)   AS   P34,
SUM(P_35)   AS   P35,
SUM(P_36)   AS   P36,
SUM(P_37)   AS   P37,
SUM(P_38)   AS   P38,
SUM(P_39)   AS   P39,
SUM(P_40)   AS   P40,
SUM(P_41)   AS   P41,
SUM(P_42)   AS   P42,
SUM(P_43)   AS   P43,
SUM(P_44)   AS   P44,
SUM(P_45)   AS   P45,
SUM(P_46)   AS   P46,
SUM(P_47)   AS   P47,
SUM(P_PE)   AS   PPE,
SUM(P_PG)   AS   PPG,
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
SUM(D_CB)   AS   DCB FROM hojaicp WHERE NUMEROQUINCENA = '$quincena' ";
        $resEmpTotalesCP = @mysql_query($queEmpTotalesCP,$conexion) or die(mysql_error());
        $totEmpTotalesCP = @mysql_num_rows($resEmpTotalesCP);
        $numfilasTotalesCP = @mysql_affected_rows(); 



while($row = @mysql_fetch_array($resEmpTotalesCP)) 
{ 



$P01=$row["P01"];
$P_01A=$row["P_01A"];
$P_01B=$row["P_01B"];
$P_01C=$row["P_01C"];
$P_01D=$row["P_01D"];
$P_01E=$row["P_01E"];
$P18=$row["P18"];
$P19=$row["P19"];
$P02=$row["P02"];
$P03=$row["P03"];
$P04=$row["P04"];
$P05=$row["P05"];
$P06=$row["P06"];
$P07=$row["P07"];
$P08=$row["P08"];
$P09=$row["P09"];
$P10=$row["P10"];
$P11=$row["P11"];
$P12=$row["P12"];
$P13=$row["P13"];
$P14=$row["P14"];
$P15=$row["P15"];
$P16=$row["P16"];
$P17=$row["P17"];
$P20=$row["P20"];
$P21=$row["P21"];
$P22=$row["P22"];
$P23=$row["P23"];
$P24=$row["P24"];
$P25=$row["P25"];
$P26=$row["P26"];
$P27=$row["P27"];
$P28=$row["P28"];
$P29=$row["P29"];
$P30=$row["P30"];
$P31=$row["P31"];
$P32=$row["P32"];
$P33=$row["P33"];
$P34=$row["P34"];
$P35=$row["P35"];
$P36=$row["P36"];
$P37=$row["P37"];
$P38=$row["P38"];
$P39=$row["P39"];
$P40=$row["P40"];
$P41=$row["P41"];
$P42=$row["P42"];
$P43=$row["P43"];
$P44=$row["P44"];
$P45=$row["P45"];
$P46=$row["P46"];
$P47=$row["P47"];
$PPE=$row["PPE"];
$PPG=$row["PPG"];


$D01=$row["D01"];
$D02=$row["D02"];
$D03=$row["D03"];
$D04=$row["D04"];
$D05=$row["D05"];
$D06=$row["D06"];
$D07=$row["D07"];
$D08=$row["D08"];
$D09=$row["D09"];
$D10=$row["D10"];
$D11=$row["D11"];
$D12=$row["D12"];
$D13=$row["D13"];
$D14=$row["D14"];
$D15=$row["D15"];
$D16=$row["D16"];
$D17=$row["D17"];
$D18=$row["D18"];
$D19=$row["D19"];
$D20=$row["D20"];
$D21=$row["D21"];
$D22=$row["D22"];
$D23=$row["D23"];
$D24=$row["D24"];
$D25=$row["D25"];
$D26=$row["D26"];
$D27=$row["D27"];
$D28=$row["D28"];
$D29=$row["D29"];
$D30=$row["D30"];
$D31=$row["D31"];
$D32=$row["D32"];
$D33=$row["D33"];
$D34=$row["D34"];
$D35=$row["D35"];
$D36=$row["D36"];
$D37=$row["D37"];
$D38=$row["D38"];
$D39=$row["D39"];
$D40=$row["D40"];
$D41=$row["D41"];
$D42=$row["D42"];
$DCB=$row["DCB"];



$worksheet->write(8,4,$P01,$decimal_format);
$worksheet->write(9,4,$P_01A,$decimal_format);
$worksheet->write(10,4,$P_01B,$decimal_format);
$worksheet->write(11,4,$P_01C,$decimal_format);
$worksheet->write(12,4,$P_01D,$decimal_format);
$worksheet->write(13,4,$P_01E,$decimal_format);
$worksheet->write(14,4,$P18,$decimal_format);
$worksheet->write(15,4,$P19,$decimal_format);
$worksheet->write(19,4,$P02,$decimal_format);
$worksheet->write(20,4,$P03,$decimal_format);
$worksheet->write(21,4,$P04,$decimal_format);
$worksheet->write(22,4,$P05,$decimal_format);
$worksheet->write(23,4,$P06,$decimal_format);
$worksheet->write(24,4,$P07,$decimal_format);
$worksheet->write(25,4,$P08,$decimal_format);
$worksheet->write(26,4,$P09,$decimal_format);
$worksheet->write(27,4,$P10,$decimal_format);
$worksheet->write(28,4,$P11,$decimal_format);
$worksheet->write(29,4,$P12,$decimal_format);
$worksheet->write(30,4,$P13,$decimal_format);
$worksheet->write(31,4,$P14,$decimal_format);
$worksheet->write(32,4,$P15,$decimal_format);
$worksheet->write(33,4,$P16,$decimal_format);
$worksheet->write(34,4,$P17,$decimal_format);
$worksheet->write(35,4,$P20,$decimal_format);
$worksheet->write(36,4,$P21,$decimal_format);
$worksheet->write(37,4,$P22,$decimal_format);
$worksheet->write(38,4,$P23,$decimal_format);
$worksheet->write(39,4,$P24,$decimal_format);
$worksheet->write(40,4,$P25,$decimal_format);
$worksheet->write(41,4,$P26,$decimal_format);
$worksheet->write(42,4,$P27,$decimal_format);
$worksheet->write(43,4,$P28,$decimal_format);
$worksheet->write(44,4,$P29,$decimal_format);
$worksheet->write(45,4,$P30,$decimal_format);
$worksheet->write(46,4,$P31,$decimal_format);
$worksheet->write(47,4,$P32,$decimal_format);
$worksheet->write(48,4,$P33,$decimal_format);
$worksheet->write(49,4,$P34,$decimal_format);
$worksheet->write(50,4,$P35,$decimal_format);
$worksheet->write(51,4,$P36,$decimal_format);
$worksheet->write(52,4,$P37,$decimal_format);
$worksheet->write(53,4,$P38,$decimal_format);
$worksheet->write(54,4,$P39,$decimal_format);
$worksheet->write(55,4,$P40,$decimal_format);
$worksheet->write(56,4,$P41,$decimal_format);
$worksheet->write(57,4,$P42,$decimal_format);
$worksheet->write(58,4,$P43,$decimal_format);
$worksheet->write(59,4,$P44,$decimal_format);
$worksheet->write(60,4,$P45,$decimal_format);
$worksheet->write(61,4,$P46,$decimal_format);
$worksheet->write(62,4,$P47,$decimal_format);
$worksheet->write(63,4,$PPE,$decimal_format);
$worksheet->write(64,4,$PPG,$decimal_format);
$worksheet->write(70,4,$D01,$decimal_format);
$worksheet->write(71,4,$D02,$decimal_format);
$worksheet->write(72,4,$D03,$decimal_format);
$worksheet->write(73,4,$D04,$decimal_format);
$worksheet->write(74,4,$D05,$decimal_format);
$worksheet->write(75,4,$D06,$decimal_format);
$worksheet->write(76,4,$D07,$decimal_format);
$worksheet->write(77,4,$D08,$decimal_format);
$worksheet->write(78,4,$D09,$decimal_format);
$worksheet->write(79,4,$D10,$decimal_format);
$worksheet->write(80,4,$D11,$decimal_format);
$worksheet->write(81,4,$D12,$decimal_format);
$worksheet->write(82,4,$D13,$decimal_format);
$worksheet->write(83,4,$D14,$decimal_format);
$worksheet->write(84,4,$D15,$decimal_format);
$worksheet->write(85,4,$D16,$decimal_format);
$worksheet->write(86,4,$D17,$decimal_format);
$worksheet->write(87,4,$D18,$decimal_format);
$worksheet->write(88,4,$D19,$decimal_format);
$worksheet->write(89,4,$D20,$decimal_format);
$worksheet->write(90,4,$D21,$decimal_format);
$worksheet->write(91,4,$D22,$decimal_format);
$worksheet->write(92,4,$D23,$decimal_format);
$worksheet->write(93,4,$D24,$decimal_format);
$worksheet->write(94,4,$D25,$decimal_format);
$worksheet->write(95,4,$D26,$decimal_format);
$worksheet->write(96,4,$D27,$decimal_format);
$worksheet->write(97,4,$D28,$decimal_format);
$worksheet->write(98,4,$D29,$decimal_format);
$worksheet->write(99,4,$D30,$decimal_format);
$worksheet->write(100,4,$D31,$decimal_format);
$worksheet->write(101,4,$D32,$decimal_format);
$worksheet->write(102,4,$D33,$decimal_format);
$worksheet->write(103,4,$D34,$decimal_format);
$worksheet->write(104,4,$D35,$decimal_format);
$worksheet->write(105,4,$D36,$decimal_format);
$worksheet->write(106,4,$D37,$decimal_format);
$worksheet->write(107,4,$D38,$decimal_format);
$worksheet->write(108,4,$D39,$decimal_format);
$worksheet->write(109,4,$D40,$decimal_format);
$worksheet->write(110,4,$D41,$decimal_format);
$worksheet->write(111,4,$D42,$decimal_format);
$worksheet->write(112,4,$DCB,$decimal_format);
}
		
	
$worksheet->writeFormula(16,2,  "=SUM(C9:C16)",$decimal_format);
$worksheet->writeFormula(16,4,  "=SUM(E9:E16)",$decimal_format);


$worksheet->writeFormula(66,2,  "=SUM(C18:C65)",$decimal_format);
$worksheet->writeFormula(66,4,  "=SUM(E18:E65)",$decimal_format);

$worksheet->writeFormula(67,2,  "=SUM(C17+C67)",$decimal_format);
$worksheet->writeFormula(67,4,  "=SUM(E17+E67)",$decimal_format);


$worksheet->writeFormula(113,2,  "=SUM(C71:C113)",$decimal_format);
$worksheet->writeFormula(113,4,  "=SUM(E71:E113)",$decimal_format);		

$worksheet->writeFormula(114,2,  "=C68-C114",$decimal_format);
$worksheet->writeFormula(114,4,  "=E68-E114",$decimal_format);				  
									





$worksheet =& $workbook->addWorksheet('TOTALES2');
$worksheet->setLandScape();
$worksheet->setMarginLeft(0.25);
$format_estadisticas =& $workbook->addFormat();
$format_estadisticas->setSize(13);
$format_estadisticas->setFontFamily('Calibri');
$format_estadisticas->setBold();
	 
$format_estadisticas2 =& $workbook->addFormat();
$format_estadisticas2 ->setSize(13);
$format_estadisticas2->setFontFamily('Calibri');
$format_estadisticas2->setBold();

$format_estadisticas3 =& $workbook->addFormat();
$format_estadisticas3->setSize(12);
$format_estadisticas3->setFontFamily('Calibri');
$format_estadisticas3->setBold();
$format_estadisticas3->setAlign('center');
$format_estadisticas3->setFgColor('gray');
	 
$decimal_format =& $workbook->addFormat();
$decimal_format->setNumFormat('_-\\'.$currency_symbol.'$ #,##0.00_-;"-'.$currency_symbol.'"$ #,##0.00_-;_-\\'.$currency_symbol.'$ -??_-;_-@_-');
$decimal_format->setBold();
	
	  
       $worksheet->setMerge(0, 1, 0, 3);
       $worksheet->setMerge(1, 1, 1, 3);
	   $worksheet->setMerge(2, 1, 2, 3);
	   $worksheet->setMerge(3, 1, 3, 3);
	   $worksheet->setMerge(4, 1, 4, 3);
	 
	   $worksheet->setColumn(0,0,59); 
	   $worksheet->setColumn(1,1,20);
       $worksheet->setColumn(2,2,24);
       $worksheet->setColumn(3,3,24);
       $worksheet->setColumn(4,4,23.14);	   
	 
	   $worksheet->insertBitmap(0,0,'Images/Sefi.bmp',0,0,.60,.60);
       $worksheet->write(0,1,'GOBIERNO DEL ESTADO DE GUERRERO',$format_estadisticas3);
	   $worksheet->write(1,1,'COLEGIO DE BACHILLERES',$format_estadisticas3);
	   $worksheet->write(2,1,'ESTADO DE ORIGEN Y APLICACIÓN  DE RECURSOS',$format_estadisticas3);
	   $worksheet->write(3,1,$numeroquincenatexto.' '.$mes.' DEL '.$quincena2,$format_estadisticas3);
	   $worksheet->write(4,1,'TOTALES',$format_estadisticas3);
	   $worksheet->write(6,1,'PRESUPUESTADO',$format_estadisticas3);
	   $worksheet->write(6,2,'EJERCIDO',$format_estadisticas3);
       $worksheet->write(6,3,'SUPERAVIT/DEFICIT',$format_estadisticas3);
         
	   $worksheet->write(9,0,'CONCEPTOS GRAVADOS ISSSTE',$format_estadisticas);
	   $worksheet->writeFormula(9,1,"=TOTALES1!C17",$decimal_format);
       $worksheet->writeFormula(9,2,"=TOTALES1!E17",$decimal_format);
       $worksheet->writeFormula(9,3,"=B10-C10",$decimal_format);	
	   $worksheet->write(11,0,' D-03  SEG. DE SALUD Y ACTIVOS  ISSSTE 7.375%',$format_estadisticas);
	   $worksheet->writeFormula(11,1,"=(B10*7.375)/100",$decimal_format);
       $worksheet->writeFormula(11,2,"=(C10*7.375)/100",$decimal_format);
       $worksheet->writeFormula(11,3,"=B12-C12",$decimal_format);


	  $worksheet->write(12,0,' D-21  SEG.DE SALUD PENSIONADOS  ISSSTE 0.72% ',$format_estadisticas);
      $worksheet->writeFormula(12,1,"=(B10*0.72)/100",$decimal_format);
      $worksheet->writeFormula(12,2,"=(C10*0.72)/100",$decimal_format);
      $worksheet->writeFormula(12,3,"=B13-C13",$decimal_format);
	

	   $worksheet->write(13,0,'          RIESGO DE TRABAJO 0.75% ',$format_estadisticas);
	   $worksheet->writeFormula(13,1,"=(B10*0.75)/100",$decimal_format);
       $worksheet->writeFormula(13,2,"=(C10*0.75)/100",$decimal_format);
       $worksheet->writeFormula(13,3,"=B14-C14",$decimal_format);
	
	   
	   $worksheet->write(14,0,' D-04  SEG. DE RET.CESANTIA EN EDAD AVANZADA 5.175% ',$format_estadisticas);
	   $worksheet->writeFormula(14,1,"=(B10*5.175)/100",$decimal_format);
       $worksheet->writeFormula(14,2,"=(C10*5.175)/100",$decimal_format);
       $worksheet->writeFormula(14,3,"=B15-C15",$decimal_format);
	  

	  $worksheet->write(15,0,' D-22  SEG. DE INVALIDEZ Y VIDA 0.625% ',$format_estadisticas);
       $worksheet->writeFormula(15,1,"=(B10*0.625)/100",$decimal_format);
       $worksheet->writeFormula(15,2,"=(C10*0.625)/100",$decimal_format);
       $worksheet->writeFormula(15,3,"=B16-C16",$decimal_format);
	

	  $worksheet->write(16,0,' D-23  SERV. SOC. Y CULTURALES ISSSTE 0.5 ',$format_estadisticas);
       $worksheet->writeFormula(16,1,"=(B10*0.5)/100",$decimal_format);
       $worksheet->writeFormula(16,2,"=(C10*0.5)/100",$decimal_format);
       $worksheet->writeFormula(16,3,"=B17-C17",$decimal_format);
	

	  $worksheet->write(17,0,'          FOVISSTE 5% ',$format_estadisticas);
       $worksheet->writeFormula(17,1,"=(B10*5)/100",$decimal_format);
       $worksheet->writeFormula(17,2,"=(C10*5)/100",$decimal_format);
       $worksheet->writeFormula(17,3,"=B18-C18",$decimal_format);
	  

	  $worksheet->write(19,0,' APORTACIÓN AL PROGRAMA ',$format_estadisticas);
	  
      $worksheet->writeFormula(19,3,"=SUM(D10:D19)",$decimal_format);
	  $worksheet->writeFormula(19,2,"=D20",$decimal_format);
	  
	  
	  
	   $worksheet->write(21,0,' TOTALES ',$format_estadisticas);
	   $worksheet->writeFormula(21,1,"=SUM(B10:B21)",$decimal_format);
       $worksheet->writeFormula(21,2,"=SUM(C10:C21)",$decimal_format);
       
	   
	   
	   
	   $worksheet->write(23,0,' APORTACIÓN A PREVISION SOCIAL ',$format_estadisticas);
	  $worksheet->writeFormula(23,1,"=D20",$decimal_format);
	   
	   
	   $worksheet->write(25,0,' PPE Y PPG ',$format_estadisticas);
	  $worksheet->writeFormula(25,1,"=TOTALES1!E64+TOTALES1!E65",$decimal_format);
	  

	  $worksheet->write(27,0,' PREV. SOCIAL CONTINGENTE ',$format_estadisticas);
	  $worksheet->writeFormula(27,1,"=B24-B26",$decimal_format);



////////////////////////////////////////////////////
////////////////////////////////////////////////////
/////////////////////////////////////////////////////
	 
	 
	 
$workbook->close();
?> 

 <?php
ob_end_flush();
?> 