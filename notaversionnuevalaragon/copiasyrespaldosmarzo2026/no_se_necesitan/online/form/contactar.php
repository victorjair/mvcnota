<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>.Contactar.</title>
<link href="images/estilo.css" rel="stylesheet" type="text/css" />
</head>
<link href="estilo.css" rel="stylesheet" type="text/css">
<body background="images/Fondo.png">

<body>
    <center>	
    <center><div class='titulo'><h1><img alt="" class='fotoTitulo' src="images/titulo.gif" />ESTAMOS RECLUTANDO</h1></div></center>
    <center><div class='titulo'><h1><img alt="" class='fotoTitulo' src="images/titulo.gif" />Contactar mediante correo electr&oacute;nico</h1></div></center>
    <center><div class='titulo'><img alt="" class='fotoTitulo' src="images/titulo.gif" />Es imprescindible rellenar todos los campos para que el envio del correo sea correcto</div></center>
    <br />
    <br />
    <?php 

    //Ip cliente: 
    @$pfw_ip= $_SERVER['REMOTE_ADDR'];

    //SI SE HA PULSADO ENVIAR, SE COMPRUEBAN LOS DATOS INSERTADOS Y DESPUES SE ENVIA EL CORREO
    if(isset($_POST['enviarCorreo'])){
        //se muestra el formulario de nuevo
		$nombre=filter_input(INPUT_POST,"nombre",FILTER_SANITIZE_STRING);
		if($nombre=="")
			$errores[]="El campo nombre no puede estar vacio";

		if(!$correo=filter_input(INPUT_POST,"correo",FILTER_VALIDATE_EMAIL))
			$errores[]="El correo introducido no es v&aacute;lido.";

		$mensaje=filter_input(INPUT_POST,"mensaje",FILTER_SANITIZE_STRING);
		if($mensaje=="")
			$errores[]="El campo mensaje no puede estar vacio";
		if(isset($errores)){
			?>
			<br /><b><span class='rojo'>El correo no puede enviarse debido a los siguientes errores:  </span></b>
			<?php	
			echo "<ul class='errores'>";
			foreach($errores as $error)
				echo '<li>'.$error.'</li>';
			echo '</ul>';
			
			
			?>
			<form name="formularioContacto" action="contactar.php" method="post">
                <table class="formulario">
                    <tr><td class="izquierda">Tu nombre:</td>
                    <td><input type="text"  name="nombre" value="<?php echo $nombre;?>" size="50"/></td></tr>
                    <tr><td class="izquierda">Tu correo:</td><td><input type="text" value="<?php echo $correo;?>"  name="correo"  size="50"/></td></tr>
                    <tr><td class="izquierda">Mensaje:</td><td><textarea name="mensaje"  rows="10" cols="39"><?php echo $mensaje; ?></textarea></td></tr>
                    <tr><td class="izquierda"></td><td><input type="submit" name="enviarCorreo" value="Enviar correo" /></td></tr>
			
                </table>
            </form>
		<?php
		}
		//SI NO HAY ERRORES Y SE HA PULSADO EN ENVIAR, SE ENVIA EL MENSAJE
		else{
		
			$to= "victorjair@gmail.com";
			
			$subject = 'Información: '.$_POST['nombre'];
			$message = 'Nombre: '.$nombre."\n".'Mensaje: '.$mensaje."\n".'IP del visitante: '.$pfw_ip."\n";
			$headers = "From: $correo\r\n" .
				'Reply-To:'.$correo."\r\n" .
				'X-Mailer: PHP/' . phpversion();
			$resultado=mail($to, $subject, $message, $headers);
			//echo "El resultado es ".$resultado;
			if($resultado)
				echo "<br /><b><span class='blanco'>Correo enviado correctamente</span></b>";
			else 
				echo "<br /><b><span class='blanco'>El correo no ha podido enviarse. Contacta a trav&eacute;s del nuestro e-mail: tucorreo@mail.com. </span></b>";
				
			//Enviando auto respuesta.
$pfw_header = "From: victorjair@gmail.com\n"
. "Reply-To: victorjair@gmail.com\n";
$pfw_subject = "Mensaje recibido";
$pfw_email_to = "$correo";
$pfw_message = "Muchas Gracias $nombre, por su mensaje: $mensaje\n"
. "Su mensaje ha sido recibido satisfactoriamente. \n"
. "Nos pondremos en contanto contigo lo antes posible en su e-mail: $correo \n"
. " \n"
. " \n"
. "--------------------------------------------------------------------------\n"
. "Favor de NO responder este E-mail ya que es generado Automaticamente.\n"
. "Atte. Clan Soldados Rasos.\n"
. "www.cod4.soldadosrasos.com";
@mail($pfw_email_to, $pfw_subject ,$pfw_message ,$pfw_header ) ;

				
		}
	}


	
    //SI NO SE HA PULSADO ENVIAR SE MUESTRA EL FORMULARIO 
    else{?>
        <form name="formularioContacto" action="contactar.php" method="post">
        <table class="formulario">
            <tr><td class="izquierda">Tu nombre:</td>
            <td><input type="text" value="" name="nombre" size="50"/></td></tr>
            <tr><td class="izquierda">Tu correo:</td><td><input type="text" value="" name="correo"  size="50"/></td></tr>
            <tr><td class="izquierda">Mensaje:</td><td><textarea name="mensaje"  rows="10" cols="39"></textarea></td></tr>
            <tr><td class="izquierda"></td><td><input type="submit" name="enviarCorreo" value="Enviar correo" /></td></tr>
        </table>
        </form>
        <?php
    }


	
?>

</body>
</html>
