<?php
include('configdatababase.php');

?>
<?php
include('encabezadoimportar.php')
?>


<?php
	
set_time_limit(920);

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



$import="INSERT into hojai
(
RFC,
empleado,
periodo,
clavemvto,
P_01,
P_02,
P_03,
P_04,
P_05,
P_06,
P_07,
P_08,
P_09,
P_10,
P_11,
P_12,
P_13,
P_14,
P_15,
P_16,
P_17,
P_18,
P_19,
P_20,
P_21,
P_22,
P_23,
P_24,
P_25,
P_26,
P_27,
P_28,
P_29,
D_01,
D_10,
P_32,
P_33,
D_CB,
D_02,
D_03,
D_04,
D_05,
D_06,
D_07,
D_08,
D_09,
D_11,
D_12,
D_13,
D_14,
D_15,
D_16,
D_17,
D_18,
D_19,
D_20,
D_21,
D_22,
D_23,
D_24,
D_25,
D_26,
D_27,
D_28,
P_PG,
P_PE,
P_36,
D_29,
P_37,
D_30,
D_31,
P_35,
P_38,
P_39,
D_32,
D_33,
D_34,
D_35,
P_40,
D_36,
D_37,
P_01A,
P_01B,
P_01C,
P_01D,
P_34,
D_38,
P_41,
P_42,
P_43,
P_44,
P_45,
P_46,
P_47,
D_39,
D_40,
D_41,
D_42,
D_01A,
D_43,
D_44,
D_45,
D_46,
D_47,
D_48,
D_49,
D_50,
D_51,
P_53,
P_54,
TIPO,
QUINCENA,
LAPSO,
PLANTEL,
NOPUESTO,
LEIDO,
NOMBRE,
CATEGORIA,
HORAS,
NIVEL,
FECHAOLD,
TIPOPER,
ZONA,
SEMESTRE,
TPLANTEL,
TIPOSIN,
MUTUAL,
FACORE,
numeroquincena,
P_30,
P_DI,
P_C1,
P_C2,
P_31,
P_MC,
P_01E
)
	   
values('$data[0]','$data[1]','$data[2]','$data[3]','$data[4]','$data[5]','$data[6]','$data[7]','$data[8]','$data[9]','$data[10]',
'$data[11]','$data[12]','$data[13]','$data[14]','$data[15]','$data[16]','$data[17]','$data[18]','$data[19]','$data[20]','$data[21]',
'$data[22]','$data[23]','$data[24]','$data[25]','$data[26]','$data[27]','$data[28]','$data[29]','$data[30]','$data[31]','$data[32]',
'$data[33]','$data[34]','$data[35]','$data[36]','$data[37]','$data[38]','$data[39]','$data[40]','$data[41]','$data[42]','$data[43]',
'$data[44]','$data[45]','$data[46]','$data[47]','$data[48]','$data[49]','$data[50]','$data[51]','$data[52]','$data[53]','$data[54]',
'$data[55]','$data[56]','$data[57]','$data[58]','$data[59]','$data[60]','$data[61]','$data[62]','$data[63]','$data[64]','$data[65]',
'$data[66]','$data[67]','$data[68]','$data[69]','$data[70]','$data[71]','$data[72]','$data[73]','$data[74]','$data[75]','$data[76]',
'$data[77]','$data[78]','$data[79]','$data[80]','$data[81]','$data[82]','$data[83]','$data[84]','$data[85]','$data[86]','$data[87]',
'$data[88]','$data[89]','$data[90]','$data[91]','$data[92]','$data[93]','$data[94]','$data[95]','$data[96]','$data[97]','$data[98]',
'$data[99]','$data[100]','$data[101]','$data[102]','$data[103]','$data[104]','$data[105]','$data[106]','$data[107]','$data[108]','$data[109]',
'$data[110]','$data[111]','$data[112]','$data[113]','$data[114]','$data[115]','$data[116]','$data[117]','$data[118]','$data[119]','$data[120]',
'$data[121]','$data[122]','$data[123]','$data[124]','$data[125]','$data[126]','$data[127]','$qna',0,0,0,0,0,0,0)";
  
	   

	   @mysql_query($import) or die(mysql_error());
	 }
	 
	 // cambia los datos del plantel le aumenta un cero al principio
	 $cambiadatos =  "UPDATE hojai SET plantel = '00'   WHERE plantel = '0' and numeroquincena = '$qna' ";
  	 $cambiadatos2 = "UPDATE hojai SET plantel = '01'   WHERE plantel = '1' and numeroquincena = '$qna'";
 	 $cambiadatos3 = "UPDATE hojai SET plantel = '02'   WHERE plantel = '2' and numeroquincena = '$qna' ";
	 $cambiadatos4 = "UPDATE hojai SET plantel = '03'   WHERE plantel = '3' and numeroquincena = '$qna' ";
	 $cambiadatos5 = "UPDATE hojai SET plantel = '04'   WHERE plantel = '4' and numeroquincena = '$qna' ";
	 $cambiadatos6 = "UPDATE hojai SET plantel = '05'   WHERE plantel = '5' and numeroquincena = '$qna' ";
	 $cambiadatos7 = "UPDATE hojai SET plantel = '06'   WHERE plantel = '6' and numeroquincena = '$qna' ";
	 $cambiadatos8 = "UPDATE hojai SET plantel = '07'   WHERE plantel = '7' and numeroquincena = '$qna' ";
	 $cambiadatos9 = "UPDATE hojai SET plantel = '08'   WHERE plantel = '8' and numeroquincena = '$qna' ";
	 $cambiadatos10 ="UPDATE hojai SET plantel = '09'   WHERE plantel = '9' and numeroquincena = '$qna' ";
	 $cambiadatos11 ="UPDATE hojai SET p_42 = 0 WHERE numeroquincena = '$qna' ";
	 
	 
	 
     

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
     mysql_query($cambiadatos11) or die(mysql_error());
     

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
     

       include('select.php');
	 
     
	  print "<br><input type='submit' name='submit' value='subir hoja i'><br><br>
	  </fieldset></form>";
      

   }

?>
    

    <div id="intro">
      <h1>&nbsp;</h1>
    </div>
    <div id="content"></div>
  </div>
  
</div>
</body>
</html>
