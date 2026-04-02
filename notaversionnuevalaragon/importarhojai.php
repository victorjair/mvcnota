<?php
include('configdatababase.php');
include('encabezadoimportar.php');

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

set_time_limit(0);

// ================= PROCESO =================
if(isset($_POST['submit']))
{
    $archivo = $_FILES['filename']['tmp_name'];
    $anual  = $_POST["anual"];
    $numero = $_POST["numero"];
    $qna = $anual.$numero;

    if(!$archivo){
        die("<center><b style='color:red'>❌ No se seleccionó archivo</b></center>");
    }

    // ================= CONEXION =================
    $conexion = mysqli_connect('localhost','administrador','chivas10','notatecnica');
    mysqli_set_charset($conexion,"utf8mb4");

    echo "<center><h3>Procesando archivo...</h3></center>";

    // ================= BARRA =================
    echo "<div style='width:80%;margin:auto;background:#ccc'>
            <div id='barra' style='width:0%;background:#28a745;color:#fff;text-align:center'>0%</div>
          </div><br>";

    // ================= VALIDAR DUPLICADOS =================
    $check = mysqli_query($conexion,"SELECT COUNT(*) total FROM hojai WHERE numeroquincena='$qna'");
    $rowCheck = mysqli_fetch_assoc($check);

    if($rowCheck['total'] > 0){
        die("<center><b style='color:red'>❌ Ya existe información para esta quincena</b></center>");
    }

    // ================= LEER EXCEL =================
    $spreadsheet = IOFactory::load($archivo);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray(null, true, true, true);

    $total = count($rows);
    $fila = 0;
    $errores = [];

    foreach($rows as $row){

        $fila++;

        if($fila == 1){
            // VALIDACION COLUMNAS
            if(count($row) < 128){
                die("<center><b style='color:red'>❌ El Excel no tiene el formato correcto</b></center>");
            }
            continue;
        }

        $data = array_values($row);

        // VALIDACION CAMPOS
        if(empty($data[0]) || empty($data[1])){
            $errores[] = "Fila $fila: RFC o empleado vacío";
            continue;
        }

        // ================= INSERT =================
        $valores = [];

        for($i=0;$i<128;$i++){
            $valores[] = "'".mysqli_real_escape_string($conexion,$data[$i] ?? 0)."'";
        }

        $valores[] = "'$qna'";
        $valores[] = "0,0,0,0,0,0,0";
		
		
		$columnas = "RFC,empleado,periodo,clavemvto,
		P_01,P_02,P_03,P_04,P_05,P_06,P_07,P_08,P_09,P_10,P_11,P_12,P_13,P_14,P_15,P_16,
		P_17,P_18,P_19,P_20,P_21,P_22,P_23,P_24,P_25,P_26,P_27,P_28,P_29,
		D_01,D_10,P_32,P_33,D_CB,D_02,D_03,D_04,D_05,D_06,D_07,D_08,D_09,
		D_11,D_12,D_13,D_14,D_15,D_16,D_17,D_18,D_19,D_20,D_21,D_22,D_23,D_24,
		D_25,D_26,D_27,D_28,P_PG,P_PE,P_36,D_29,P_37,D_30,D_31,P_35,P_38,P_39,
		D_32,D_33,D_34,D_35,P_40,D_36,D_37,P_01A,P_01B,P_01C,P_01D,P_34,
		D_38,P_41,P_42,P_43,P_44,P_45,P_46,P_47,D_39,D_40,D_41,D_42,D_01A,
		D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,D_51,P_53,P_54,
		TIPO,QUINCENA,LAPSO,PLANTEL,NOPUESTO,LEIDO,NOMBRE,CATEGORIA,HORAS,NIVEL,
		FECHAOLD,TIPOPER,ZONA,SEMESTRE,TPLANTEL,TIPOSIN,MUTUAL,FACORE,numeroquincena,
		P_30,P_DI,P_C1,P_C2,P_31,P_MC,P_01E";
		
		
		$sql = "INSERT INTO hojai ($columnas) VALUES(".implode(",",$valores).")";

        //$sql = "INSERT INTO hojai VALUES(".implode(",",$valores).")";

        if(!mysqli_query($conexion,$sql)){
            $errores[] = "Fila $fila: ".mysqli_error($conexion);
        }

        // ================= PROGRESO =================
        $porcentaje = intval(($fila/$total)*100);

        echo "<script>
                document.getElementById('barra').style.width = '$porcentaje%';
                document.getElementById('barra').innerHTML = '$porcentaje%';
              </script>";

        ob_flush();
        flush();
    }

    // ================= ACTUALIZACIONES ORIGINALES =================
    mysqli_query($conexion,"UPDATE hojai SET plantel = LPAD(plantel,2,'0') WHERE numeroquincena='$qna'");
    mysqli_query($conexion,"UPDATE hojai SET p_42 = 0 WHERE numeroquincena='$qna'");

    // ================= RESULTADO =================
    if(count($errores) > 0){
        echo "<center><h3 style='color:red'>Errores encontrados:</h3></center>";
        foreach($errores as $e){
            echo "<center>$e</center>";
        }
    } else {
        echo "<center><b style='color:green'>✅ Hoja I Importada Correctamente</b></center>";
    }
}
else
{
?>
<!-- ================= FORM ORIGINAL ================= -->
<form action="" method="post" enctype="multipart/form-data" style="text-align:center" class="form">

<fieldset>
<legend><b>Importar Hoja I</b></legend>

<h1>Seleccione el archivo Excel (.xlsx):</h1>

<input type="file" name="filename" accept=".xlsx,.xls" required><br><br>

<?php include('select.php'); ?>

<br>
<input type="submit" name="submit" value="Subir hoja i"><br><br>

</fieldset>
</form>

<?php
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