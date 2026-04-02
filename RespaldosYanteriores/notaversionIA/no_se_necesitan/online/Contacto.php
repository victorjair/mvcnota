<?php
$insertado = $_GET["insertado"];
if($insertado == 1)
{
  echo(' <body onload ="aviso()"> '); 
  

}
$insertado = 0;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	cargar_paises();
	$("#pais").change(function(){dependencia_estado();});
	$("#estado").change(function(){dependencia_ciudad();});
	$("#estado").attr("disabled",true);
	$("#ciudad").attr("disabled",true);
});

function cargar_paises()
{
	$.get("scripts/cargar-paises.php", function(resultado){
		if(resultado == false)
		{
			alert("Error");
		}
		else
		{
			$('#pais').append(resultado);			
		}
	});	
}
function dependencia_estado()
{
	var code = $("#pais").val();
	$.get("scripts/dependencia-estado.php", { code: code },
		function(resultado)
		{
			if(resultado == false)
			{
				alert("Error");
			}
			else
			{
				$("#estado").attr("disabled",false);
				document.getElementById("estado").options.length=1;
				$('#estado').append(resultado);			
			}
		}

	);
}

function dependencia_ciudad()
{
	var code = $("#estado").val();
	$.get("scripts/dependencia-ciudades.php?", { code: code }, function(resultado){
		if(resultado == false)
		{
			alert("Error");
		}
		else
		{
			$("#ciudad").attr("disabled",false);
			document.getElementById("ciudad").options.length=1;
			$('#ciudad').append(resultado);			
		}
	});	
	
}
</script>
<script>
function mostrar(select)
{
    if(select.value == 5)
	{
	document.getElementById('sud').style.display='block'; 
	//document.getElementById('accion2').style.display='none'; 
	}
	else
	{
	document.getElementById('sud').style.display='none'; 
	}
	//document.getElementById('accion2').style.display='block'; 
	//document.getElementById('ventanas').style.display='none'; 
    //}

}

function comprobarClave(){ 
   	//clave1 = document.f1.clave1.value 
   	//clave2 = document.f1.clave2.value 
    clave1 = document.getElementById('email').value;
   	clave2 = document.getElementById('email2').value;
   	
	if (clave1 == clave2)
	   {} 
      	// alert("Las dos claves son iguales...\nRealizaríamos las acciones del caso positivo") 
   	else 
      	 alert("Las dos claves son distintas por favor corrija") 
} 

function aviso(){ 
  
      	// alert("Las dos claves son iguales...\nRealizaríamos las acciones del caso positivo") 
      	 alert("Los datos fueron introducidos correctamente en breve nos comunicaremos contigo y te llegara un correo") 
} 
</script>
</head>



<link href="Contacto.css" rel="stylesheet" type="text/css" />
<div class="form-style-2">
<div class="form-style-2-heading">Introduce tu información</div>
<form action="GuardaDatos.php" method="post" id="formdatos"  >
<label for="nombre"><span>Nombre <span class="required">*  </span></span>
  <input name="nombre" type="text" class="input-field" id="nombre" value="" style="width:20%"  />
  <strong>Apellidos</strong>
<input name="apellidos" type="text" class="input-field" id="apellidos" value="" style="width:20%"  />
</label>
 <label for="nombre"><span>Pais <span class="required">*  </span></span>
   <select name="pais" id="pais" class="select-field">
   </select>
   <?php for($i=0;$i<12;$i++) {echo "&nbsp;";}?>
   <strong>Estado</strong>
   <select name="estado" id="estado" class="select-field">
   </select>
   <strong>Ciudad</strong>
   <select name="ciudad" id="ciudad" class="select-field">
   </select>
 </label>
 <label for="nombre"><span>Telefono <span class="required">*  </span></span>  
   <input type="text" class="input-field" name="telefono" value="" id="telefono" style="width:15%" /> 
  <strong>
  <?php for($i=0;$i<19;$i++) {echo "&nbsp;";}?>
  Celular</strong>
  <input type="text" class="input-field" name="celular" value="" id="celular" style="width:15%" />
</label>
<label for="nombre"><span>Email<span class="required">*  </span></span>
  <input type="text" class="input-field" name="email" value="" id="email" style="width:15%" />
  <strong>
  <?php for($i=0;$i<20;$i++) {echo "&nbsp;";}?>
  </strong>  <strong>Email</strong>* 
  <input type="text" class="input-field" name="email2" value="" id="email2" style="width:15%" onClick="comprobarClave()" />
</label>

<label for="field2"><span> Como se entero</span></label>
<label>
  <select name="comoseentero" class="select-field" id="comoseentero" onchange="mostrar(this)" >
    <option value="1">Vi publicidad en Facebook</option>
    <option value="2">Por un amigo o conocido</option>
    <option value="3">Me llegó info por Email</option>
    <option value="4">Por TV</option>
    <option value="5">Soy SUD</option>
    <option value="6">Otro</option>
  </select>
  </label>
  
  <label  id="sud" style="display:none;">
  <span>Barrio<span class="required">*  </span></span>
  <input type="text" class="input-field" name="barrio" value="" id="barrio" style="width:15%"/>
  <strong>
  <?php for($i=0;$i<20;$i++) {echo "&nbsp;";}?>
  </strong>  <strong>Estaca</strong>
  <input type="text" class="input-field" name="estaca" value="" id="estaca" style="width:15%"/>
  </label>
   
<label for="comoseentero"></label>
<label for="field4"><span>Ocupacion <span class="required">*  </span></span> 
  <input type="text" class="input-field" name="ocupacion" value="" id="ocupacion" style="width:15%" />
  <strong>  
  <?php for($i=0;$i<2;$i++) {echo "&nbsp;";}?>
  Fecha de clase DEMO</strong>
  <input type="date" name="fechacita" id="fechacita" class="input-field" style="width:12.5%" />
</label>
<label for="insertado"></label>
<label for="mensaje"><span>Mensaje <span class="required">*</span></span>
  <textarea name="mensaje" class="textarea-field" id="mensaje"></textarea>
  <br />
</label>

<label>
  <input type="checkbox" name="checkbox" id="checkbox" />
  Acepto los términos del aviso de privacidad y estoy de acuerdo<br />
  <br />
  <span>&nbsp;</span><input type="submit" value="Enviar" /></label>
</form>
</div>

</html>