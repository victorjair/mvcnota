<?php

function Conectarse() 
{ 
   if (!($link=@mysql_connect("localhost","root",""))) 
   { 
      echo "Error conectando a la base de datos."; 
      exit(); 
   } 
   if (!@mysql_select_db("enrm",$link)) 
   { 
   echo "<br>";   
   echo "Sitio Temporalmente fuera De Servicio, Disculpe Las Molestias."; 
      exit(); 
   } 
   return $link; 
} 



?>