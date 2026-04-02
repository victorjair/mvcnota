<?php
/*session_start();
if ($_SESSION["autentificadoadministrador"] != "SI") {
	header("Location:Administradorlogin.php");
	exit();
	}

$usuarioadministrador = $_SESSION["miusuarioadministrador"];
$autentificadoadministrador = $_SESSION["autentificadoadministrador"];
echo "$usuarioadministrador"."--";
echo "$autentificadoadministrador";*/
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" >
<head>
<title>Administrador</title>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<link rel="stylesheet" href="frontcss/style.css" type="text/css" />
<link href="css/dropdown/dropdown.css" media="screen" rel="stylesheet" type="text/css" />
<link href="css/dropdown/themes/nvidia.com/default.advanced.css" media="screen" rel="stylesheet" type="text/css" />

</head>
<body>
<div id="body-margin">
		  <div id="header">
			<div id="logo"></div>
		  </div>
		  <div id="navcontainerMenu">
			  <ul class="dropdown dropdown-horizontal">
			  <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="importarhojai.php">SubirHojaISP</a></li>
			  <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="NotaXqna.php">GenHojaiCP</a></li>
			 <!-- <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="NotaXqnaUnEmpleado.php">GenHojaiCP1emp</a></li>-->
			  <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarNotaXqna.php" class="dir">ExpHojaiCP</a>
			  <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarNotaXqnaSP.php" class="dir">ExpHojaiSP</a>
			  <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarOrigenXqna.php" class="dir">ExpEdoOR</a>
			  <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarNetosXqna.php" class="dir">ExpNetos</a>
			 <!--<li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarFonsarXqna.php" class="dir">ExpFonsar</a>--> 
			  <!--<li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="NotaXqnaPrueba.php" class="dir">PruebaNota</a>-->
			 <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarPlantillaXqna.php" class="dir">Plantilla</a>
			 <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarPlantillaXPersona.php" class="dir">PlantillaXPer</a>
			<!-- <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarPlantillaXqnaFaltan.php" class="dir">PlantillaFaltan</a>-->
			 <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarCaratulaXqna.php" class="dir">Caratula</a>
			 <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="ExportarValidaXQna.php" class="dir">Valida</a>
			<!--<li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="CerrarSesion.php" class="dir">CerrarSesion</a>-->
			  
			   <li></li>
			</ul>
		  </div>
				  <div id="container">
					<div id="intro">
					  <h1>&nbsp;</h1>
					</div>
					<div id="content"></div>
				  </div>
   
 
  </div>

</body>
</html>
