<?php
//GeneraPlantillaExcelXPersona
$conexionplanxper = @mysqli_connect('localhost', 'administrador' ,'chivas10', 'notatecnica');
//GeneraHojaiCPExcel

//conexion para probar
//$conexion = @mysqli_connect('localhost', 'administrador' ,'chivas10', 'notatecnica');
//GenerarNota
$link = @mysqli_connect('localhost', 'administrador' ,'chivas10', 'notatecnica');


//mysqli_set_charset($conexion, "utf8mb4");
//mysqli_set_charset($link, "utf8mb4");
//mysqli_set_charset($conexionplanxper, "utf8mb4");



$conexion = new mysqli("localhost","administrador","chivas10","notatecnica");

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

// charset correcto
if (!$conexion->set_charset("utf8mb4")) {
    die("❌ Error charset: " . $conexion->error);
}
$conexion->set_charset("utf8mb4");


/*GeneraHojaiCPExcel
$conexion = @mysql_connect("localhost", "administrador", "chivas10");
@mysql_select_db("notatecnica", $conexion);
//GenerarNota
$link = mysql_connect("localhost", "administrador","chivas10");
mysql_select_db("notatecnica");*/


/*
//GeneraHojaiNetosCPExcel
$conexion = @mysql_connect("localhost", "administrador", "chivas10");
@mysql_select_db("notatecnica", $conexion);


//GeneraHojaiFonsarCPExcel
$conexion = mysql_connect("localhost", "administrador", "chivas10");
mysql_select_db("notatecnica", $conexion);


//GeneraCaratulaExcel
$conexion = @mysql_connect("localhost", "administrador", "chivas10");
@mysql_select_db("notatecnica", $conexion);

//GeneraPlantillaExcelXPersona
$conexion = @mysqli_connect('localhost', 'administrador' ,'chivas10', 'notatecnica');


//GeneraHojaiSPExcel
$conexion = @mysql_connect("localhost", "administrador", "chivas10");
@mysql_select_db("notatecnica", $conexion);

//GeneraValidacionesExcel
$conexion = @mysql_connect("localhost", "administrador", "chivas10");
@mysql_select_db("notatecnica", $conexion);


//GeneraOrigenExcel
$conexion = mysql_connect("localhost", "administrador", "chivas10");
mysql_select_db("notatecnica", $conexion);


//GeneraPlantillaExcelFaltan
$conexion = @mysql_connect("localhost", "administrador", "chivas10");
@mysql_select_db("notatecnica", $conexion);
*/


?>