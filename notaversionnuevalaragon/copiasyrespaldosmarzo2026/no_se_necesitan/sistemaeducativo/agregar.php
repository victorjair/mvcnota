<?php

if(!empty($_POST)){
	if(
	isset($_POST["nombre"]) 
    &&isset($_POST["ap"]) 
    &&isset($_POST["am"]) 
    &&isset($_POST["grupo"]) 
	&&isset($_POST["m1"])
	&&isset($_POST["matricula"])
	&&isset($_POST["password"])       ){
		
	if($_POST["nombre"]!=""&& $_POST["matricula"]!=""&&$_POST["password"]!=""){
			include "conecta.php";
		    $link = Conectarse();
		    $ssql = "insert into docente(nombre,ap,am,IdGrupo,IdMateria,IdDocente,password) value (\"$_POST[nombre]\",\"$_POST[ap]\",\"$_POST[am]\",\"$_POST[grupo]\",\"$_POST[m1]\",\"$_POST[matricula]\",\"$_POST[password]\"   )";
			$rs = mysql_query($ssql,$link);
			
			
			if($rs!=null){
				print "<script>alert(\"Agregado exitosamente.\");window.location='MenuDocentes.php';</script>";
			}else{
				print "<script>alert(\"No se pudo agregar.\");window.location='MenuDocentes.php';</script>";

			}
		}
	}
}



?>