<?php
$fecha_actual = date("d/m/Y");
$mesactual = date("m");
$diaactual = date("d");
//echo "mes actual ".$mesactual;
//echo "<br>";
//echo "dia actual ".$diaactual;
//echo "<br>";

if($mesactual == '01')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '01';	
	}
    if($diaactual >= 16 and $diaactual<= 31)
	{
	$quincena_automatizada = '02';	
	}	
}
if($mesactual == '02')
{
    if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '03';	
	}
    if($diaactual >= 16 and $diaactual<= 29)
	{
	$quincena_automatizada = '04';	
	}		
}
if($mesactual == '03')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '05';	
	}
    if($diaactual >= 16 and $diaactual<= 31)
	{
	$quincena_automatizada = '06';	
	}	
}
if($mesactual == '04')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '07';	
	}
    if($diaactual >= 16 and $diaactual<= 30)
	{
	$quincena_automatizada = '08';	
	}	
}
if($mesactual == '05')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '09';	
	}
    if($diaactual >= 16 and $diaactual<= 31)
	{
	$quincena_automatizada = '10';	
	}	
}
if($mesactual == '06')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '11';	
	}
    if($diaactual >= 16 and $diaactual<= 30)
	{
	$quincena_automatizada = '12';	
	}	
}
if($mesactual == '07')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '13';	
	}
    if($diaactual >= 16 and $diaactual<= 31)
	{
	$quincena_automatizada = '14';	
	}	
}
if($mesactual == '08')
{
	
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '15';	
	}
    if($diaactual >= 16 and $diaactual<= 31)
	{
	$quincena_automatizada = '16';	
	}	
}
if($mesactual == '09')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '17';	
	}
    if($diaactual >= 16 and $diaactual<= 30)
	{
	$quincena_automatizada = '18';	
	}	
}
if($mesactual == '10')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '19';	
	}
    if($diaactual >= 16 and $diaactual<= 31)
	{
	$quincena_automatizada = '20';	
	}	
}
if($mesactual == '11')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '21';	
	}
    if($diaactual >= 16 and $diaactual<= 30)
	{
	$quincena_automatizada = '22';	
	}	
}
if($mesactual == '12')
{
	if($diaactual >= 01 and $diaactual<= 15)
	{
	$quincena_automatizada = '23';	
	}
    if($diaactual >= 16 and $diaactual<= 31)
	{
	$quincena_automatizada = '24';	
	}	
}	

//echo "El numero de quincena es: ".$quincena_automatizada; 


?>