<?php
//GeneraPlantillaExcelXPersona
$conexionplanxper = @mysqli_connect('localhost', 'administrador' ,'chivas10', 'notatecnica');
//GeneraHojaiCPExcel
$conexion = @mysql_connect("localhost", "administrador", "chivas10");
@mysql_select_db("notatecnica", $conexion);
//GenerarNota
$link = mysql_connect("localhost", "administrador","chivas10");
mysql_select_db("notatecnica");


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