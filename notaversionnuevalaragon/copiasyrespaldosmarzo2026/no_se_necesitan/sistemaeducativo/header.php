
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="css/styleplantilla.css" type="text/css" />
<link href="css/dropdown/dropdown.css" media="screen" rel="stylesheet" type="text/css" />
<link href="css/dropdown/themes/nvidia.com/default.advanced.css" media="screen" rel="stylesheet" type="text/css" />
</head>

<body >
<div id="body-margin">
  <div id="header">
        <div id="logo"></div>
    </div>
	<strong>NOMBRE DEL AMINISTRADOR:</strong><?php echo $usuario;?>
</div>

	<div id="navcontainerMenu">
	<ul class="dropdown dropdown-horizontal">
	
	
		<?php    
				
		   if($usuario == "admin")
		   {
			echo "
			<li><a href='#' class='dir'>ALTA USUARIOS</a>
		     <ul>
				 <li><a href='MenuDocentes.php'>
					 DOCENTES</a>
				 </li>
				 <li><a href='#'>
					 ALUMNOS</a>
				 </li>
			 </ul>
		    
		    </li>
		
			<li><a href='#'>GRUPOS</a></li>
			<li><a href='#'>MATERIAS</a></li>
		   <li><a href='CerrarSesionAdministrador.php'>CERRAR SESION</a></li>";
		   }
		
		?>
	    			
	
	</ul>
	
	</div>

	
</body>
</html>
