<?php
ob_start();
?>
<?php
$usuario = $_POST["usuario"];
$pass = $_POST["contrasena"];


include_once('conecta.php');
$link = Conectarse();
$ssql = "SELECT * FROM administrador WHERE usuario = '$usuario' and password = '$pass' ";
$rs = mysql_query($ssql,$link);

session_start();
   if (mysql_fetch_row($rs))
   {
	$_SESSION['miusuariouser'] = $usuario;
	$_SESSION['autentificadouser'] = 'SI';
	
	header ("Location:MENUPRINCIPAL.php");
	}
	
	else 
	{
	
	header("Location:index.php");
	}

mysql_free_result($rs);
mysql_close($link);
?>

<?php
ob_end_flush();
?> 