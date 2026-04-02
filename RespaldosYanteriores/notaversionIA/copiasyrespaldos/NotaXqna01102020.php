
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" >
	<head>
		<title>Nota Tecnica</title>
		
		<meta http-equiv="content-type" content="text/html;charset=utf-8" />
	<link rel="stylesheet" href="../style.css" type="text/css" />
	
	
	<link href="css/dropdown/dropdown.css" media="screen" rel="stylesheet" type="text/css" />
	<link href="css/dropdown/themes/nvidia.com/default.advanced.css" media="screen" rel="stylesheet" type="text/css" />
	
	
	<script type="text/javascript" src="js/jquery/jquery.js"></script>
	<script type="text/javascript" src="js/jquery/jquery.dropdown.js"></script>
	
	<script language="javascript">
	
	function validarquincena()
	
	{
	alert("se requiere introducir la quincena anterior, por favor introduzca la información faltante");
	}
	
	</script>
	<style type="text/css">
	</style>
	</head>
	<body>
	<div id="body-margin">
	<div id="header">
    <div id="logo"></div>
	</div>
	
	
	<div id="navcontainerMenu">
    <ul class="dropdown dropdown-horizontal">
	<li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="index.php" class="dir">Menu Nota Tecnica</a> </li>
    </ul>
	</div>
	<div id="container">
    <div id="intro">
	<form id="form1" method="post" action="generarnota.php" class="form">
	<h1 align="left">NUMERO DE QUINCENA PARA CALCULO DE NOTA TECNICA</h1>
	<h1 align="left">AÑO 
	<label>
	<select name="anual" id="anual">
	<option selected="selected">2009</option>
	<option>2010</option>
	<option>2011</option>
	<option>2012</option>
	<option>2013</option>
	<option>2014</option>
	<option>2015</option>
	<option>2016</option>
	<option>2017</option>
	<option>2018</option>
	<option>2019</option>
	<option>2020</option>
	</select>
	</label>
	NUMERO
	<select name="numero" id="numero" >
	<option>01</option>
	<option>02</option>
	<option>03</option>
	<option>04</option>
	<option>05</option>
	<option>06</option>
	<option>07</option>
	<option>08</option>
	<option>09</option>
	<option>10</option>
	<option>11</option>
	<option>12</option>
	<option>13</option>
	<option>14</option>
	<option>15</option>
	<option>16</option>
	<option>17</option>
	<option>18</option>
	<option>19</option>
	<option>20</option>
	<option>21</option>
	<option>22</option>
	<option>23</option>
	<option>24</option>
	</select>
	</h1>
	<div align="center">
	<input type="submit" name="Submit" value="GenerarNota" />
	</form>
	<p>&nbsp;</p>
	<p>
	
	</p>
	</div>
    <div id="content"></div>
	</div>
	<div id="footer">
    <div id="footertextleft"> <a href="../index.php">Inicio</a> | <a href="../AcercaDe.php">Acerca de nosotros </a> | <a href="#">Sistema - FIAR </a> | <a href="../Servicios.php">Servicios</a> | <a href="../Clientes.php">Clientes</a> | <a href="../Ubicacion.php">Ubicación</a> | <a href="../Contacto.php">Contactanos</a> </div>
    <div id="footertextright">
	<p>Copyright © 2010 SEFI previsión social<br />
	Diseñado por Victor Jair Salmeron <a href="http://www.richlyn.co.uk"></a></p>
    </div>
	</div>
	</div>
	</body>
	</html>
	
	
	<?php
	
	if($inexistente == '1')
	{
	
	echo"<script languaje='javascript'>
	validarquincena();
	</script>";
	unset($inexistente);
	
	}
	
	unset($inexistente);
	
	?>	