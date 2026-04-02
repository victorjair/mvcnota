<?php
session_start();
if ($_SESSION["autentificadouser"] != "SI") {
	header("Location:index.php");
	exit();
	}
$usuario = $_SESSION["miusuariouser"];
?>
<html><title>Menu Principal</title>
</html>
