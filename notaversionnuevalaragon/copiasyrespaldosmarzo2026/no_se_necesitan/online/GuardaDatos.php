<?php
$link = mysql_connect("localhost","root","");
mysql_select_db("datosonline");


$nombre = $_POST["nombre"];
$apellidos = $_POST["apellidos"];
$pais = $_POST["pais"];
$estado = $_POST["estado"];
$ciudad = $_POST["ciudad"];
$telefono = $_POST["telefono"];
$celular = $_POST["celular"];
$email = $_POST["email"];
$comoseentero = $_POST["comoseentero"];
$ocupacion = $_POST["ocupacion"];
$fechacita = $_POST["fechacita"];
$mensaje = $_POST["mensaje"];
$barrio = $_POST["barrio"];
$estaca = $_POST["estaca"];

$sql2 = "INSERT INTO datos(nombre,apellidos,pais,estado,ciudad,telefono,celular,email,comoseentero,ocupacion,fechacita,mensaje,barrio,estaca) VALUES 
('$nombre','$apellidos','$pais','$estado','$ciudad','$telefono','$celular','$email','$comoseentero','$ocupacion','$fechacita','$mensaje','$barrio','$estaca')";

$resp = mysql_query($sql2,$link);
$resultadoinsertar=mysql_affected_rows();
if($resultadoinsertar > 0)
{

//header ("Location: Contacto.php?insertado=1");

//<script src="PHPMailer-FE_v4.11/_lib/class.phpmailer.php">
//require_once( 'PHPMailer-FE_v4.11/_lib/PHPMailerAutoload.php');
//require_once('PHPMailer-FE_v4.11/_lib/class.phpmailer.php');
//require_once('PHPMailer-FE_v4.11/_lib/class.smtp.php');
require_once('PHPMailer-master/src/PHPMailer.php');
require_once('PHPMailer-master/src/class.smtp.php');


$mail = new PHPMailer();
 
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->Host = "smtp-relay.gmail.com	";
$mail->Username = "victorjair@gmail.com";
$mail->Password = "naybi1002";
$mail->AddrAppend("victorjair@gmail.com","victor");//tu corrreo
$mail->AddAddress("victorjair@gmail.com","victorjair@gmail.com");//mail destino
$mail->Subject = "hola como estas";//asunto
$mail->MsgHTML("hola desde aqui");//mensaje o cupor del mail
 
if(!$mail->Send()) {
  echo "Hubo un error: " . $mail->ErrorInfo;
} else {
  echo "Mensaje enviado con exito.";
}


}

else
{
header ("Location: Contacto.php?insertado=2 ");
}

?>