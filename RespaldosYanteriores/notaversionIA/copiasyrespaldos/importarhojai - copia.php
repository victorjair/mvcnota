<?php
/*session_start();
if ($_SESSION["autentificadoadministrador"] != "SI") {
	header("Location:Administradorlogin.php");
	exit();
	}

$usuarioadministrador = $_SESSION["miusuarioadministrador"];
$autentificadoadministrador = $_SESSION["autentificadoadministrador"];
echo "$usuarioadministrador"."--";
echo "$autentificadoadministrador";*/

$link = mysql_connect("localhost", "root","");
mysql_select_db("notatecnica");

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en" >
<head>
<title>Importar Hoja I</title>

<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<link rel="stylesheet" href="../style.css" type="text/css" />


<link href="css/dropdown/dropdown.css" media="screen" rel="stylesheet" type="text/css" />
<link href="css/dropdown/themes/nvidia.com/default.advanced.css" media="screen" rel="stylesheet" type="text/css" />


<script type="text/javascript" src="js/jquery/jquery.js"></script>
<script type="text/javascript" src="js/jquery/jquery.dropdown.js"></script>


<script language="Javascript">
function mi_alerta()
{
alert("La persona que busca no se encuentra afiliada o esta dado de baja, por favor primero realize la afiliacion o vuelva a darlo de alta");
}

</script>




</head>
<body>
<div id="body-margin">
  <div id="header">
    <div id="logo"></div>
  </div>
 
 
   <div id="navcontainerMenu">
   <ul class="dropdown dropdown-horizontal">
   <li style="background:#0007ea url(menuPrincipal/gradient.gif) repeat-x;"><a href="index.php">Menu Nota Tecnica</a></li>
   </li>
    </ul>
  </div>
  
  <div id="container">
    
    <p>
      <label></label>
    </p>
    <p>&nbsp;</p>
    <p>
      <?php
	
set_time_limit(920);

$link = mysql_connect("localhost", "root","");
mysql_select_db("notatecnica");
     


if(isset($_POST['submit']))

   {
      
      // borra la anterior nomina
	  //$borra="truncate hojai";
	  //mysql_query($borra);
	  
	 
	  //obtine el nombre del archivo
	   //$filename=$_POST['filename'];
	  // $filename= $_POST['filename'];
	   $filename= $HTTP_POST_FILES['filename']['tmp_name'];
	   $anual  = $_POST["anual"];
	   $numero = $_POST["numero"];
	   $qna = $anual . $numero;  
	 //abre el archivo para lectura 
	 //$handle = @fopen("nomina/$filename", "r");
	  $handle = @fopen("$filename", "r");
	 // echo "$filename"."hola";
      //echo "$filename";
     
	 // inserta los datos en la tabla nomina
	 while (($data = @fgetcsv($handle, 1000, ",")) !== FALSE)

     {
//ISRANTES,BASEGRAVAB,LIMITEINFE,CUOTAFIJA1,PORCEXCEDE,CREDITOSAL,IMMARGINAL,
$import="INSERT into hojai(RFC,empleado,periodo,clavemvto,P_01,P_02,P_03,P_04,P_05,P_06,P_07,P_08,P_09,P_10,P_11,P_12,P_13,P_14,P_15,P_16,P_17,P_18,	P_19,P_20,P_21,P_22,P_23,P_24,P_25,P_26,P_27,P_28,P_29,P_30,D_01,D_10,P_DI,P_C1,P_C2,P_31,P_32,P_33,D_CB,D_02,D_03,D_04,D_05,D_06,D_07,D_08,D_09,	D_11,D_12,D_13,D_14,D_15,D_16,D_17,D_18,D_19,D_20,D_21,D_22,D_23,D_24,D_25,D_26,D_27,D_28,P_MC,P_PG,P_PE,P_36,D_29,P_37,D_30,D_31,P_35,P_38,P_39,D_32,D_33,D_34,D_35,P_40,D_36,D_37,P_01A,P_01B,P_01C,P_01D,P_01E,P_34,D_38,P_41,P_42,P_43,P_44,P_45,P_46,P_47,D_39,D_40,D_41,D_42,D_01A,D_43,D_44,D_45,D_46,TIPO,QUINCENA,LAPSO,PLANTEL,NOPUESTO,	LEIDO,AP_PAT,AP_MAT,NOMBRE,CATEGORIA,HORAS,NIVEL,FECHAOLD,TIPOPER,ZONA,SEMESTRE,TPLANTEL,TIPOSIN,MUTUAL,FACORE,CEDULAIMSS,REGIMENPENSIONARIO,numeroquincena)
	   
	   

	   

values('$data[0]','$data[1]','$data[2]','$data[3]','$data[4]','$data[5]','$data[6]','$data[7]','$data[8]','$data[9]','$data[10]',
'$data[11]','$data[12]','$data[13]','$data[14]','$data[15]','$data[16]','$data[17]','$data[18]','$data[19]','$data[20]','$data[21]',
'$data[22]','$data[23]','$data[24]','$data[25]','$data[26]','$data[27]','$data[28]','$data[29]','$data[30]','$data[31]','$data[32]',
'$data[33]','$data[34]','$data[35]','$data[36]','$data[37]','$data[38]','$data[39]','$data[40]','$data[41]','$data[42]','$data[43]',
'$data[44]','$data[45]','$data[46]','$data[47]','$data[48]','$data[49]','$data[50]','$data[51]','$data[52]','$data[53]','$data[54]',
'$data[55]','$data[56]','$data[57]','$data[58]','$data[59]','$data[60]','$data[61]','$data[62]','$data[63]','$data[64]','$data[65]',
'$data[66]','$data[67]','$data[68]','$data[69]','$data[70]','$data[71]','$data[72]','$data[73]','$data[74]','$data[75]','$data[76]',
'$data[77]','$data[78]','$data[79]','$data[80]','$data[81]','$data[82]','$data[83]','$data[84]','$data[85]','$data[86]','$data[87]',
'$data[88]','$data[89]','$data[90]','$data[91]','$data[92]','$data[93]','$data[94]','$data[95]','$data[96]','$data[97]','$data[98]',
'$data[99]','$data[100]','$data[101]','$data[102]','$data[103]','$data[104]','$data[105]','$data[106]','$data[107]','$data[108]','$data[109]','$data[110]','$data[111]','$data[112]','$data[113]','$data[114]','$data[115]','$data[116]','$data[117]','$data[118]','$data[119]','$data[120]','$data[121]','$data[122]','$data[123]','$data[124]','$data[125]','$data[126]','$data[127]','$data[128]','$data[129]','$data[130]','$data[131]','$qna')";
  


//,'$data[126]','$data[127]','$data[128]','$data[129]','$data[130]','$data[131]','$data[132]'
	   
	   mysql_query($import) or die(mysql_error());
	 }
	 
	 // cambia los datos del plantel le aumenta un cero al principio
	 $cambiadatos =  "UPDATE hojai SET plantel = '00'   WHERE plantel = '0'  ";
  	 $cambiadatos2 = "UPDATE hojai SET plantel = '01'   WHERE plantel = '1'  ";
 	 $cambiadatos3 = "UPDATE hojai SET plantel = '02'   WHERE plantel = '2'  ";
	 $cambiadatos4 = "UPDATE hojai SET plantel = '03'   WHERE plantel = '3'  ";
	 $cambiadatos5 = "UPDATE hojai SET plantel = '04'   WHERE plantel = '4'  ";
	 $cambiadatos6 = "UPDATE hojai SET plantel = '05'   WHERE plantel = '5'  ";
	 $cambiadatos7 = "UPDATE hojai SET plantel = '06'   WHERE plantel = '6'  ";
	 $cambiadatos8 = "UPDATE hojai SET plantel = '07'   WHERE plantel = '7'  ";
	 $cambiadatos9 = "UPDATE hojai SET plantel = '08'   WHERE plantel = '8'  ";
	 $cambiadatos10 ="UPDATE hojai SET plantel = '09'   WHERE plantel = '9'  ";
     

    //ejecuta las consultas para actualizar los datos de plantel
     mysql_query($cambiadatos)  or die(mysql_error());
     mysql_query($cambiadatos2) or die(mysql_error());
     mysql_query($cambiadatos3) or die(mysql_error());
     mysql_query($cambiadatos4) or die(mysql_error());
     mysql_query($cambiadatos5) or die(mysql_error());
     mysql_query($cambiadatos6) or die(mysql_error());
     mysql_query($cambiadatos7) or die(mysql_error());
     mysql_query($cambiadatos8) or die(mysql_error());
     mysql_query($cambiadatos9) or die(mysql_error());
     mysql_query($cambiadatos10) or die(mysql_error());
     

    // se cierra el archivo
     fclose($handle);
   // nos dice si la nomina se inserto correctamente
     print "<center><b>Hoja I Importada Correctamente</b></center>";
   
 

   }


  else

   {

      
      
      print "<form action='$PHP_SELF' method='post'  enctype='multipart/form-data' style='text-align:center' class='form'>";

      print "<fieldset>
		    <legend><b>Importar Hoja I</b></legend>";
			
      print "<h1>Seleccione el archivo a importar con extension csv:<br></h1>";

      print "<input type='file' name='filename'>";
      echo "<h1>Año:";
	  print "<select name='anual' id='anual'>
            <option>2009</option>
            <option>2010</option>
            <option>2011</option>
            <option>2012</option>
            <option>2013</option>
            <option>2014</option>
            <option>2015</option>
			<option>2016</option>
			<option>2017</option>
			<option>2018</option>
			<option>2019</option>
			<option>2020</option>
          </select>";
		  
		echo "Numero:";  
		print "  <select name='numero' id='numero' >
            <option>01</option>
            <option>02</option>
            <option>03</option>
            <option>04</option>
            <option>05</option>
            <option>06</option>
            <option>07</option>
            <option>08</option>
            <option>09</option>
            <option>10</option>
            <option>11</option>
            <option>12</option>
            <option>13</option>
            <option>14</option>
            <option>15</option>
            <option>16</option>
            <option>17</option>
            <option>18</option>
            <option>19</option>
            <option>20</option>
            <option>21</option>
            <option>22</option>
            <option>23</option>
            <option>24</option>
          </select> </h1>";
     
	  print "<br><input type='submit' name='submit' value='subir hoja i'><br><br>
	  </fieldset></form>";
      

   }

?>
    </p>
    <p>&nbsp; </p>
    <div id="intro">
      <h1>&nbsp;</h1>
    </div>
    <div id="content"></div>
  </div>
  <div id="footer">
    <div id="footertextleft"> <a href="../index.php">Inicio</a> | <a href="../AcercaDe.php">Acerca de nosotros </a> | <a href="#">Sistema - FIAR </a> | <a href="../Servicios.php">Servicios</a> | <a href="../Clientes.php">Clientes</a> | <a href="../Ubicacion.php">Ubicación</a> | <a href="../Contacto.php">Contactanos</a> </div>
    <div id="footertextright">
      <p>Copyright © 2010 SEFI previsión social<br />
        Diseñado por Victor Jair Salmeron <a href="http://www.richlyn.co.uk"></a></p>
    </div>
  </div>
</div>
</body>
</html>

<?php

if($noexiste == 1)


?>