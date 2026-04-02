<?php
session_start();
if ($_SESSION["autentificadouser"] == "SI") {
	header ("Location:MENUPRINCIPAL.php");

	exit();
	}
$usuario = $_SESSION["miusuariouser"];
echo "$usuario";
echo "<br>";
?>