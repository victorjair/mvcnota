<?php
@session_start();
@error_reporting (0);
@set_time_limit(0);
$numero = $_POST["numero"];
$anual  = $_POST["anual"];
$quincena = $anual . $numero; 
$topesubsidio = 10171.00;
$subsidioparaelempleo = 475;
//$link = mysql_connect("localhost", "root","");
$link = mysql_connect("localhost", "administrador","chivas10");
mysql_select_db("notatecnica");
//$isrdatos = mysql_query("SELECT * FROM  salariominimo where ano = '$anual' ");


$umaddatos = mysql_query("SELECT * FROM  umas where periodo = 2025 ");
while($rowumas = mysql_fetch_array($umaddatos)) 
{ 
$periodoumas = $rowumas["periodo"];
$umadiaria = $rowumas["diario"];
}

$isrdatos2017 = mysql_query("SELECT * FROM  salariominimo where ano = 2017 ");
while($rowisr2017 = mysql_fetch_array($isrdatos2017)) 
{ 
$ano2017 = $rowisr2017["ano"];
$salariozonaa2017 = $rowisr2017["zonaa"];
}


$isrdatos = mysql_query("SELECT * FROM  salariominimo where ano = 2025 ");
while($rowisr = mysql_fetch_array($isrdatos)) 
{ 
$ano = $rowisr["ano"];
$salariozonaa = $rowisr["zonaa"];
}
$issstedatos = mysql_query("SELECT * FROM  issste ");
while($rowissste = mysql_fetch_array($issstedatos)) 
{ 
$d03porcentaje = $rowissste["d03"];
$d04porcentaje = $rowissste["d04"];
$d21porcentaje = $rowissste["d21"];
$d22porcentaje = $rowissste["d22"];
$d23porcentaje = $rowissste["d23"];
$factor = $rowissste["factor"];
$factor2 = $rowissste["factor2"];
}

$sietesalariosa2017 = (($salariozonaa2017*7)*15);
$unsalarioa2017 = (($salariozonaa2017*1)*15);
$diezsalarios2017 = ($unsalarioa2017 * 10);
$unsalarioissste2017 = $unsalarioa2017;



$sietesalariosa = (($salariozonaa2017*7)*15);
$unsalarioa = (($salariozonaa2017*1)*15);
$diezsalarios = ($unsalarioa2017 * 10);
//$unsalarioissste = $unsalarioa2017;


/*$sietesalariosa = (($salariozonaa*3)*15);
$unsalarioa = (($salariozonaa*1)*15);
$diezsalarios = ($unsalarioa * 10);
$unsalarioissste = $unsalarioa;*/

$unsalarioissste = (($salariozonaa*1)*15);
$unauma = (($umadiaria*1)*15);
$diezumas = ($unauma * 10);

/* negativos en calculo de prevision social
MOGI970604QH8
POBL820220G65
IAAA920511L58
VAVA8209196U3
AAAA710403PH3
*/


//echo "un salario issste".$unsalarioissste;
//echo "<br>";
//echo "diez umas".$diezumas;
///control de hoja
//CAPJ670626SM4
//AAAA710403PH3
//SOMA6402062U1
//AACH6508186A1
$queryestadisticas = mysql_query("SELECT * FROM  hojai  where numeroquincena = '$quincena' and rfc = 'AACH6508186A1' order by rfc  ");
while($row = mysql_fetch_array($queryestadisticas)) 
{ 
		$numerodeplazas = 0;$RFC = $row["RFC"];$empleado = $row["empleado"];$periodo = $row["periodo"];$clavemvto = $row["clavemvto"];
		$P_01F = $row["P_01"];$P_02 = $row["P_02"];$P_03 = $row["P_03"];$P_03dobleplaza = $row["P_03"];
		$P_04 = $row["P_04"];$P_05 = $row["P_05"];$P_06 = $row["P_06"];$P_07 = $row["P_07"];$P_08 = $row["P_08"];$P_09 = $row["P_09"];
		$P_10 = $row["P_10"];$P_11 = $row["P_11"];$P_12 = $row["P_12"];$P_13 = $row["P_13"];$P_14 = $row["P_14"];$P_15 = $row["P_15"];
		$P_16 = $row["P_16"];$P_17 = $row["P_17"];$P_18 = $row["P_18"];$P_18dobleplaza = $row["P_18"];$P_19dobleplaza = $row["P_19"];
		$P_19 = $row["P_19"];$P_20 = $row["P_20"];$P_21 = $row["P_21"];$P_22 = $row["P_22"];$P_23 = $row["P_23"];$P_24 = $row["P_24"];
		$P_25 = $row["P_25"];$P_26 = $row["P_26"];$P_27 = $row["P_27"];$P_28 = $row["P_28"];$P_29 = $row["P_29"];$P_30 = $row["P_30"];
		$D_01 = $row["D_01"];$D_10 = $row["D_10"];$P_DI = $row["P_DI"];$P_C1 = $row["P_C1"];$P_C2 = $row["P_C2"];$P_31 = $row["P_31"];
		$P_32 = $row["P_32"];$P_33 = $row["P_33"];$D_CB = $row["D_CB"];$D_02 = $row["D_02"];$D_03 = $row["D_03"];$D_04 = $row["D_04"];
		$D_05 = $row["D_05"];$D_06 = $row["D_06"];$D_07 = $row["D_07"];$D_08 = $row["D_08"];$D_09 = $row["D_09"];$D_11 = $row["D_11"];
		$D_12 = $row["D_12"];$D_13 = $row["D_13"];$D_14 = $row["D_14"];$D_15 = $row["D_15"];$D_16 = $row["D_16"];$D_17 = $row["D_17"];
		$D_18 = $row["D_18"];$D_19 = $row["D_19"];$D_20 = $row["D_20"];$D_21 = $row["D_21"];$D_22 = $row["D_22"];$D_23 = $row["D_23"];
		$D_24 = $row["D_24"];$D_25 = $row["D_25"];$D_26 = $row["D_26"];$D_27 = $row["D_27"];$D_28 = $row["D_28"];$P_MC = $row["P_MC"];
		$P_PG = $row["P_PG"];$P_PE = $row["P_PE"];$P_36 = $row["P_36"];$D_29 = $row["D_29"];$P_37 = $row["P_37"];$D_30 = $row["D_30"];
		$D_31 = $row["D_31"];$P_35 = $row["P_35"];$P_38 = $row["P_38"];$P_39 = $row["P_39"];$D_32 = $row["D_32"];$D_33 = $row["D_33"];
		$D_34 = $row["D_34"];$D_35 = $row["D_35"];$P_40 = $row["P_40"];$D_36 = $row["D_36"];$D_37 = $row["D_37"];$P_01A= $row["P_01A"];
		$P_01B= $row["P_01B"];$P_01C= $row["P_01C"];$P_01D= $row["P_01D"];$P_01E= $row["P_01E"];
		$P_01Adobleplaza= $row["P_01A"];$P_01Bdobleplaza= $row["P_01B"];$P_01Cdobleplaza= $row["P_01C"];$P_01Ddobleplaza= $row["P_01D"];
		$P_01Edobleplaza= $row["P_01E"];$P_34 = $row["P_34"];$D_38= $row["D_38"];$P_41= $row["P_41"];$P_42= $row["P_42"];$P_43= $row["P_43"];
		$P_44= $row["P_44"];$P_45= $row["P_45"];$P_46= $row["P_46"];$P_47= $row["P_47"];$D_39= $row["D_39"];$D_40= $row["D_40"];
		$D_41= $row["D_41"];$D_42= $row["D_42"];$D_01A= $row["D_01A"];$D_43= $row["D_43"];$D_44= $row["D_44"];$D_45= $row["D_45"];
		$D_46= $row["D_46"];$D_47= $row["D_47"];$D_48= $row["D_48"];$D_49= $row["D_49"];$D_50= $row["D_50"];$D_51= $row["D_51"];$P_53= $row["P_53"];$P_54= $row["P_54"];
        
		$TIPO = $row["TIPO"];$QUINCENA = $row["QUINCENA"];$LAPSO = $row["LAPSO"];$PLANTEL = $row["PLANTEL"];$NOPUESTO = $row["NOPUESTO"];
		$LEIDO = $row["LEIDO"];$AP_PAT = $row["AP_PAT"];$AP_MAT = $row["AP_MAT"];$NOMBRE = $row["NOMBRE"];$CATEGORIA = $row["CATEGORIA"];
		$HORAS = $row["HORAS"];$NIVEL = $row["NIVEL"];$FECHAOLD = $row["FECHAOLD"];$TIPOPER = $row["TIPOPER"];$ZONA = $row["ZONA"];
		$SEMESTRE = $row["SEMESTRE"];$TPLANTEL = $row["TPLANTEL"];$TIPOSIN = $row["TIPOSIN"];$MUTUAL = $row["MUTUAL"];$FACORE = $row["FACORE"];
		$CEDULAIMSS = $row["CEDULAIMSS"];$REGIMENPENSIONARIO = $row["REGIMENPENSIONARIO"];


		$P_01Fdobleplaza = $row["P_01"];
		$P_01Adobleplaza = $row["P_01A"];
		$P_01Bdobleplaza = $row["P_01B"];
		$P_01Cdobleplaza = $row["P_01C"];
		$P_01Ddobleplaza = $row["P_01D"];
		$P_03dobleplaza = $row["P_03"];
		$P_18dobleplaza = $row["P_18"];
		$P_19dobleplaza = $row["P_19"];
		$D_03dobleplaza = $row["D_03"];
		$D_04dobleplaza = $row["D_04"];
		$D_21dobleplaza = $row["D_21"];
		$D_22dobleplaza = $row["D_22"];
		$D_23dobleplaza = $row["D_23"];
        $D_01dobleplaza = $row["D_01"];
		$P_01SPdobleplaza   = ($P_01Fdobleplaza +$P_01Adobleplaza + $P_01Bdobleplaza +$P_01Cdobleplaza + $P_01Ddobleplaza);
		
		$percepcionesdesdetabla = round($P_01F + $P_02 + $P_03 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 + $P_11 + $P_12 + $P_13 + $P_14 + $P_15
		+ $P_16 + $P_17 + $P_18 + $P_19 + $P_20 + $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 +$P_DI + $P_C1
		+ $P_C2 + $P_31 + $P_32 + $P_33 + $P_MC + $P_PG + $P_PE + $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 + $P_01A + $P_01B + $P_01C +
		$P_01D + $P_01E + $P_34 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47 + $P_53 + $P_54,2);

        $percepcionesdesdetablacp = round($P_02 + $P_03 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 + $P_11 + $P_12 + $P_13 + $P_14 + $P_15
		+ $P_16 + $P_17 + $P_20 + $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 +$P_DI + $P_C1
		+ $P_C2 + $P_31 + $P_32 + $P_33 + $P_MC + $P_PG + $P_PE + $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 + $P_34 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47 + $P_53 + $P_54,2);
		
		
		
		$deduccionesdesdetabla = round($D_01 + $D_10 + $D_CB + $D_02 + $D_03 + $D_04 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15
		+ $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_21 + $D_22 + $D_23 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32
		+ $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42 + $D_01A + $D_43 + $D_44 + $D_45 + $D_46+ $D_47+ $D_48 + $D_49 + $D_50+ $D_51,2) ;
		
		$deduccionesdesdetablacp = round($D_10 + $D_CB + $D_02 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15
		+ $D_16 + $D_17 + $D_18 + $D_19 + $D_20  + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32
		+ $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42 + $D_01A + $D_43 + $D_44 + $D_45 + $D_46+ $D_47+ $D_48 + $D_49 + $D_50+ $D_51,2) ;
		echo "<div style='color: blue;'>Inicia Ejecucion</div>";
		echo "<br>";
		echo "--------------------------------------------";
		echo "<br>";
		echo "<br>";
		echo "empleado".$empleado;
		echo "<br>";
		echo "<br>";
		echo "rfc: ".$RFC;
		echo "<br>";
		echo "<br>";
		echo "percepciones totales sin plan: ".$percepcionesdesdetabla;
		echo "<br>";
		echo "deducciones totales sin plan: ".$deduccionesdesdetabla;
		echo "<br>";
		echo "<br>";
		echo "percepcionescp sin calculo: ".$percepcionesdesdetablacp;
		echo "<br>";
		echo "deduccionescp sin calculo: ".$deduccionesdesdetablacp;
		echo "<br>";
		
		$netodesdetabla = $percepcionesdesdetabla - $deduccionesdesdetabla;
        echo "<br>";
		echo "neto sin plan:  ".$netodesdetabla;
		echo "<br>";
		



        /////////////////////////////////DOBLES PLAZAS///////////////////7
		$queryestadisticascontar = mysql_query("SELECT sum(P_01) as p1,
		sum(P_01A) AS P1A,sum(P_01B) AS P1B,sum(P_01C) AS P1C,
		sum(P_01D) AS P1D,sum(P_01E) AS P1E,sum(P_18)  AS P118,
		sum(P_19) AS P119,sum(P_03) AS P13,sum(D_03) AS D03suma,
		sum(D_04) AS D04suma,sum(D_21) AS D21suma,sum(D_22) AS D22suma,
		sum(D_23) AS D23suma,count(rfc) as contador,
        (SUM(P_02) + SUM(P_03) + SUM(P_04) + SUM(P_05) + SUM(P_06) + SUM(P_07) + SUM(P_08) + SUM(P_09) + SUM(P_10) + SUM(P_11) + SUM(P_12) + SUM(P_13) + SUM(P_14) + SUM(P_15)
		+ SUM(P_16) + SUM(P_17) + SUM(P_20) + SUM(P_21) + SUM(P_22) + SUM(P_23) + SUM(P_24) + SUM(P_25) + SUM(P_26) + SUM(P_27) + SUM(P_28) + SUM(P_29) + SUM(P_30) +SUM(P_DI) + SUM(P_C1)
		+ SUM(P_C2) + SUM(P_31) + SUM(P_32) + SUM(P_33) + SUM(P_MC) + SUM(P_PG) + SUM(P_PE) + SUM(P_36) + SUM(P_37) + SUM(P_35) + SUM(P_38) + SUM(P_39) + SUM(P_40) + SUM(P_34) + SUM(P_41) + 
		SUM(P_42) + SUM(P_43) + SUM(P_44) + SUM(P_45) + SUM(P_46) + SUM(P_47) + SUM(P_53) + SUM(P_54))as percepcionesdobleplaza,
		
        (sum(D_10 ) + sum(D_CB ) + sum(D_02 ) + sum(D_05 ) + sum(D_06 ) + sum(D_07 ) + sum(D_08 ) + sum(D_09 ) + sum(D_11 ) + sum(D_12 ) + sum(D_13 ) + sum(D_14 ) + sum(D_15)
		+ sum(D_16 ) + sum(D_17 ) + sum(D_18 ) + sum(D_19 ) + sum(D_20  ) + sum(D_24 ) + sum(D_25 ) + sum(D_26 ) + sum(D_27 ) + sum(D_28 ) + sum(D_29 ) + sum(D_30 ) + sum(D_31 ) + sum(D_32)
		+ sum(D_33 ) + sum(D_34 ) + sum(D_35 ) + sum(D_36 ) + sum(D_37 ) + sum(D_38 ) + sum(D_39 ) + sum(D_40 ) + sum(D_41 ) + sum(D_42 ) + sum(D_01A ) + sum(D_43 ) + sum(D_44 ) + sum(D_45 ) + 
		sum(D_46) + sum(D_47)+ sum(D_48 ) + sum(D_49 ) + sum(D_50)+ sum(D_51))as deduccionesdobleplaza
		
		FROM  hojai 
		where rfc = '$RFC' and numeroquincena = '$quincena' 
		order by empleado limit 1");


            //////////////se revisa la cantidad de plazas de cada trabajador
			while($rowcontar = mysql_fetch_array($queryestadisticascontar)) 
				{
				   $numerodeplazas = $rowcontar["contador"];
					
					$sumap1 = $rowcontar["p1"];
					$sumap1A = $rowcontar["P1A"];
					$sumap1B = $rowcontar["P1B"];
					$sumap1C = $rowcontar["P1C"];
					$sumap1D = $rowcontar["P1D"];
					$sumap1E = $rowcontar["P1E"];
					
					$sumap18 = $rowcontar["P118"];
					$sumap19 = $rowcontar["P119"];
					$sumap03 = $rowcontar["P03"];
					
					$sumad03 = $rowcontar["D03suma"];
					$sumad04 = $rowcontar["D04suma"];
					$sumad21 = $rowcontar["D21suma"];
					$sumad22 = $rowcontar["D22suma"];
					$sumad23 = $rowcontar["D23suma"];
				if($numerodeplazas > 1)
				{ 
			
			        echo "<br>";
					echo "el trabajador tiene doble plaza: ".$numerodeplazas;
					echo "<br>";
					$P_01F = $sumap1;    
					$P_01A= $sumap1A;
					$P_01B= $sumap1B;
					$P_01C= $sumap1C;
					$P_01D= $sumap1D;
					$P_01E= $sumap1E;
					
					$P_03 = $sumap03;
					$P_18 = $sumap18;
					$P_19 = $sumap19;
					
					$D_03 = $sumad03;
					$D_04 = $sumad04;
					$D_21 = $sumad21;
					$D_22 = $sumad22;
					$D_23 = $sumad23;
					$percepcionesdobleplaza = $rowcontar["percepcionesdobleplaza"];
					$deduccionesdobleplaza = $rowcontar["deduccionesdobleplaza"];
				
					
					//echo "<br>";
					//echo "percepciones doble plaza: ".$percepcionesdesdetabla;
					//echo "<br>";
					//echo "deducciones doble plaza: ".$deduccionesdesdetabla;
					//echo "<br>";
					echo "suma percepciones doble plaza sin calculo: ".$percepcionesdobleplaza;
					echo "<br>";
					echo "<br>";
					echo "suma deducciones doble plaza sin calculo: ".$deduccionesdobleplaza;
					echo "<br>";
					
					/*$netodesdetabla = $percepcionesdesdetabla - $deduccionesdesdetabla;
					echo "<br>";
					echo "neto sin plan doble plaza:  ".$netodesdetabla;
					echo "<br>";*/
					
					
					$queryestadisticasnumeroempleadoisr = mysql_query("SELECT empleado from hojai where (D_01 > 0 or P_14 > 0 OR D_03 > 0)  and rfc = '$RFC' 
					and numeroquincena = '$quincena' order by empleado");
						while($rowempleado = mysql_fetch_array($queryestadisticasnumeroempleadoisr)) 
						{ 
						$empleadoisrdatos = $rowempleado["empleado"];
						echo "<br>";
						echo "empleado donde se ponen los datos de isste e isr:  ".$empleadoisrdatos;
						echo "<br>";
						}
				         $masdeunaplaza = 1;
				}
			}
			
			        echo "<br>";
					echo "plazas del trabajador: ".$numerodeplazas;
					echo "<br>";
			
           ///////////////////////////////////////////////FIN DOBLES PLAZAS

         ////salario 
        // $P_01CP   = ($P_01F +$P_01A + $P_01B +$P_01C + $P_01D + $P_01E);
         $P_01SP   = ($P_01F +$P_01A + $P_01B +$P_01C + $P_01D + $P_01E);
		 
		 echo "<br>";
		 echo "salario sin PLAN:  ".$P_01SP;
		 echo "<br>";
		 echo "<br>";
		 echo "p_18 sin PLAN:  ".$P_18;
		 echo "<br>";
		 echo "<br>";
		 echo "p_19 sin PLAN:  ".$P_19;
		 echo "<br>";

			$P_01CPfactor = round($P_01SP/$factor,2);
			$P_01Ffactor = round($P_01F/$factor,2);
			$P_01Afactor = round($P_01A/$factor,2);
			$P_01Bfactor = round($P_01B/$factor,2);
			$P_01Cfactor = round($P_01C/$factor,2);
			$P_01Dfactor = round($P_01D/$factor,2);
			$P_01Efactor = round($P_01E/$factor,2);
			$P_18CPfactor = round($P_18/$factor,2);
			$P_19CPfactor = round($P_19/$factor,2);
			
			
			$P_01CPfactordoble = round($P_01SPdobleplaza/$factor,2);
			$P_01Ffactordoble = round($P_01Fdobleplaza/$factor,2);
			$P_01Afactordoble = round($P_01Adobleplaza/$factor,2);
			$P_01Bfactordoble = round($P_01Bdobleplaza/$factor,2);
			$P_01Cfactordoble = round($P_01Cdobleplaza/$factor,2);
			$P_01Dfactordoble = round($P_01Ddobleplaza/$factor,2);
			$P_18CPfactordoble = round($P_18dobleplaza/$factor,2);
			$P_19CPfactordoble = round($P_19dobleplaza/$factor,2);
			
			
			
		
			
			$P_18CPmasdeunaplaza = round($P_18dobleplaza/$factor,2);
			$P_19CPmasdeunaplaza = round($P_19dobleplaza/$factor,2);
			
			
			 echo "<br>";
			 echo "salario con PLAN:  ".$P_01CPfactor;
			 echo "<br>";
			 echo "<br>";
			 echo "p_18 con PLAN:  ".$P_18CPfactor;
			 echo "<br>";
			 echo "<br>";
			 echo "p_19 con PLAN:  ".$P_19CPfactor;
			 echo "<br>";
			 echo "<br>";
			 echo "------------TERMINA PRIMERA PARTE SALARIO";
			 echo "<br>";

            ///bloque comentado posiblemente se reactive
			/*if($dividirentrefactor < $unsalarioa)
				{
				///echo "<br>";
				///echo "el salario  se divide entre el factor por ser mayor a un salario pero al dividirlo entre el factor ya es menor a un salario";
				///echo "<br>";
				$P_01CP = $unsalarioa;
				$P_01CPdobleplaza = $unsalarioa;
				$dividirmenorasalario = 1;
				}
					if($dividirentrefactor > $unsalarioa)
					{
					///echo "<br>";
					///echo "el salario  se divide entre el factor por ser mayor a un salario pero al dividirlo entre el factor sigue manteniendose mayor a un salario";
					///echo "<br>";
					$P_01CP = $dividirentrefactor;
					$P_01CPdobleplaza = $dividirentrefactordobleplaza;
					$dividirmayorasalario = 1;
					}*/
		





        ///////////////////////////////////INICIA CALCULO DE ISR
        $P_01CPfactor = round($P_01CPfactor,2);
		//$P_18CP = round($P_18/$factor,2);
		//$P_19CP = round($P_19/$factor,2);
		//$sumapercepcionesCP = $P_01CPfactor+$P_03+$P_18CPfactor+$P_19CPfactor;
		$sumapercepcionestemporal = $P_01CPfactor+$P_19CPfactor;
		$sumapercepcionestemporalmensual = round(($sumapercepcionestemporal * 2),2)+$P_18CPfactor;
		
		
		     echo "<br>";
			 echo "------------INICIA CALCULO DE ISR";
			 echo "<br>";
		     echo "<br>";
			 echo "percepcion gravable para calculo de ISR:  ".$sumapercepcionestemporalmensual;
			 echo "<br>";
			 


		$isrtabla = mysql_query("SELECT round(($sumapercepcionestemporalmensual - LimiteInferior)*((PorCientoParaAplicarse)/100),2)+cuotafija as calculo 
		FROM isr where $sumapercepcionestemporalmensual  between Limiteinferior and Limitesuperior ");
			while($rowisrtabla = mysql_fetch_array($isrtabla)) 
			{ 
			$P_01CPMensualMenosLimiteInferiortemporal = $rowisrtabla["calculo"];
			$ISRtemp = $P_01CPMensualMenosLimiteInferiortemporal;
			 echo "<br>";
			 echo "ISR:  ".$P_01CPMensualMenosLimiteInferiortemporal;
			 echo "<br>";
			}

				if($sumapercepcionestemporalmensual <= $topesubsidio)
				{
					
					
					 echo "<br>";
					 echo "se compara si:  ".$sumapercepcionestemporalmensual."  es menor a ".$topesubsidio;
					 echo "<br>";
					
					$P_01CPMensualMenosLimiteInferiortemporal = round($P_01CPMensualMenosLimiteInferiortemporal - $subsidioparaelempleo,2);
					
					 echo "<br>";
					 echo "si es verdadero se resta al ISR:  ".$ISRtemp." la cantidad de ".$subsidioparaelempleo;
					 echo "<br>";
					 echo "<br>";
					 echo "el resultado es:  ".$P_01CPMensualMenosLimiteInferiortemporal;
					 echo "<br>";
					
				}	



                     $ISRQuincenalTemporal = round($P_01CPMensualMenosLimiteInferiortemporal/2,2);
		             echo "<br>";
					 echo "el resultado se divide entres dos para sacar el ISR quincenal:  ".$ISRQuincenalTemporal;
					 echo "<br>";
		   
		   
		   
		   if($ISRQuincenalTemporal < 0)
		   {
			   
			         $ISRQuincenalTemporal = 0;
			         echo "<br>";
					 echo "si el ISR es negativo pasa a ser cero:  ".$ISRQuincenalTemporal;
					 echo "<br>";
		   }
		   
		   
		     echo "<br>";
			 echo "------------TERMINA CALCULO DE ISR";
			 echo "<br>";
		   
			/*if($ISRQuincenalTemporal < 0)
			{
			$ISRQuincenalValorAbsolutoTemporalSubsidio = abs($ISRQuincenalTemporal);
			}
				else
				{
				$ISRQuincenalValorAbsolutoTemporalISR = abs($ISRQuincenalTemporal);
				}
				$sumapercepcionesSP = $P_01+$P_03+$P_18+$P_19;
				$sumapercepcionessincalculoSP = $P_02+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_14+$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25
				+$P_26+$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_31+$P_32+$P_33+$P_34+$P_MC+$P_PG+$P_PE+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+ $P_53 + $P_54;
				if($ISRQuincenalTemporal < 0)
				{
				$sumapercepcionessincalculoCP = $P_02+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_31+
				$P_32+$P_33+$P_34+$P_MC+$P_PG+$P_PE+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47 + $P_53 + $P_54 ;
				}
				else
				{
				$sumapercepcionessincalculoCP = $P_02+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25
				+$P_26+$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_32+$P_33+$P_34+$P_MC+$P_PG+$P_PE+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+ $P_53 + $P_54;
				}
				$sumapercepcionesCPmascomplemento = $sumapercepcionesCP + $sumapercepcionessincalculoCP;
				$sumapercepcionesSPmascomplemento = $sumapercepcionesSP + $sumapercepcionessincalculoSP;*/
////////////////////////////////////////FIN DE CALCULO DE ISR TEMPORAL/////////////////////////////////////////////////				
				
				
				
				
///////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////CALCULO DE DEDUCCIONES ISSSTE////////////////////////////////////////////////////////


                   echo "<br>";
				   echo "------------INICIA CALCULO DE ISSSTE";
				   echo "<br>";
					
					$baseCP = $P_01CPfactor + $P_03;
					
					echo "<br>";
				    echo "Base para calculo de issste: ".$baseCP;
				    echo "<br>";
					if($baseCP < $unsalarioissste)
					{
					$baseCP = $unsalarioissste;	
					echo "<br>";
				    echo "si la Base para calculo de issste es  menor a un salario se toma como base un salario: ".$baseCP;
				    echo "<br>";
					}
					if($baseCP > $diezumas)
					{
					$baseCP = $diezumas;
					echo "<br>";
				    echo "si la Base para calculo de issste es  mayor a diez umas se toma como base diez umas: ".$baseCP;
				    echo "<br>";
					}
					////////////////////////////////////////////////
					$D_03CalculoCP = round($baseCP * $d03porcentaje,2);
					$D_04CalculoCP = round($baseCP * $d04porcentaje,2);
					$D_21CalculoCP = round($baseCP * $d21porcentaje,2);
					$D_22CalculoCP = round($baseCP * $d22porcentaje,2);
					$D_23CalculoCP = round($baseCP * $d23porcentaje,2);
					
					
					echo "<br>";
				    echo "calculos del issste sin plan ".$D_03." ".$D_04." ".$D_21." ".$D_22." ".$D_23." ";
				    echo "<br>";
					echo "<br>";
				    echo "calculos del issste con plan ".$D_03CalculoCP." ".$D_04CalculoCP." ".$D_21CalculoCP." ".$D_22CalculoCP." ".$D_23CalculoCP." ";
				    echo "<br>";
					
					echo "<br>";
					echo "------------TERMINA CALCULO DE ISSSTE";
					echo "<br>";
					
/////////////////////////////////////////CONDICIONES ANTERIORES//////////////////
                   
//////////////////////////////////////TERMINA CALCULO DEL ISSSTE//////////////////////////////////////////////////////////////////





					/*if($ISRQuincenalTemporal <= 0)
					{
					$sumadeduccionessincalculoCP =$D_10+$D_CB+$D_02+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+
					$D_20+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46+ $D_47+ $D_48 + $D_49 + $D_50+ $D_51;
					///echo "<b><h1>"."este es el primero"."</b></h1>";
					}
					if($ISRQuincenalTemporal > 0)
					{
					$sumadeduccionessincalculoCP =$D_10+$D_CB+$D_02+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+
					$D_20+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$ISRQuincenalValorAbsolutoTemporalISR+$D_43+$D_44+$D_45+$D_46+ $D_47+ $D_48 + $D_49 + $D_50+ $D_51;
					///echo "<b><h1>"."este es el segundo"."</b></h1>";
					}
					$sumadeduccionesCP = $D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP;
					$sumadeduccionesSPCompleto = $sumadeduccionessincalculoSP + $sumadeduccionesSP;
					$sumadeduccionesCPCompleto = $sumadeduccionessincalculoCP + $sumadeduccionesCP;
					$netoSP = $sumapercepcionesSPmascomplemento - $sumadeduccionesSPCompleto;*/
					//$percepcionesdesdetablacp
					//$deduccionesdesdetablacp
					
					
					////////////////////////////de aqui en adelante revisar 02 nov 2025
					echo "<br>";
					echo "------------INICIA PROCESO DE PREVISON SOCIAL ISR";
					echo "<br>";
					
					
					
				
					
					if($numerodeplazas > 1 and $empleado == $empleadoisrdatos )
						
					
					
					
					{
						//$netoSP = $netodesdetabla;
					    echo "<br>";
						echo "empleado actual ".$empleado;
						echo "<br>";
						echo "<br>";
						echo "empleado donde se ponen datos de ISR e ISSSTE ".$empleadoisrdatos;
						echo "<br>";

   					    $netoSPdobleplaza = ($percepcionesdesdetablacp+$P_01SPdobleplaza+$P_18dobleplaza+$P_19dobleplaza) - 
						($deduccionesdesdetablacp+$D_03dobleplaza+$D_04dobleplaza+$D_21dobleplaza+$D_22dobleplaza+$D_23dobleplaza+$D_01dobleplaza);
						
						echo "<br>";
						echo "percepcionesdesdetablacp ".$percepcionesdesdetablacp;
						echo "<br>";
						echo "<br>";
						echo "P_01SPdobleplaza ".$P_01SPdobleplaza;
						echo "<br>";
						echo "<br>";
						echo "P_18dobleplaza ".$P_18dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "P_19dobleplaza ".$P_19dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "deduccionesdesdetablacp ".$deduccionesdesdetablacp;
						echo "<br>";
						echo "<br>";
						echo "D_03dobleplaza ".$D_03dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_04dobleplaza ".$D_04dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_21dobleplaza ".$D_21dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_22dobleplaza ".$D_22dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_23dobleplaza ".$D_23dobleplaza;
						echo "<br>";
						
						
									
						echo "<br>";
						echo "neto doble plaza  sin plan ".$netoSPdobleplaza;
						echo "<br>";
						$netoCPdobleplaza = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble) - 
						($deduccionesdesdetablacp+$D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$ISRQuincenalTemporal);
						
						echo "<br>";
						echo "percepcionesdesdetablacp ".$percepcionesdesdetablacp;
						echo "<br>";
						echo "<br>";
						echo "P_01CPfactordoble ".$P_01CPfactordoble;
						echo "<br>";
						echo "<br>";
						echo "P_18CPfactordoble ".$P_18CPfactordoble;
						echo "<br>";
						echo "<br>";
						echo "P_19CPfactordoble ".$P_19CPfactordoble;
						echo "<br>";
						echo "<br>";
						echo "deduccionesdesdetablacp ".$deduccionesdesdetablacp;
						echo "<br>";
						echo "<br>";
						echo "D_03CalculoCP ".$D_03CalculoCP;
						echo "<br>";
						echo "<br>";
						echo "D_04CalculoCP ".$D_04CalculoCP;
						echo "<br>";
						echo "<br>";
						echo "D_21CalculoCP ".$D_21CalculoCP;
						echo "<br>";
						echo "<br>";
						echo "D_22CalculoCP ".$D_22CalculoCP;
						echo "<br>";
						echo "<br>";
						echo "D_23CalculoCP ".$D_23CalculoCP;
						echo "<br>";
						echo "<br>";
						echo "ISRQuincenalTemporal ".$ISRQuincenalTemporal;
						echo "<br>";
						
						
						echo "<br>";
						echo "neto con plan dobleplaza ".$netoCPdobleplaza;
						echo "<br>";
						
						$DiferenciaEnNetosCPySPdobleplaza = $netoSPdobleplaza - $netoCPdobleplaza;
						$DiferenciaEnNetosCPySP = $DiferenciaEnNetosCPySPdobleplaza;
						
						$sumapercepcionesmasprevision = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble) + $DiferenciaEnNetosCPySP;
					    $sueldonominal = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble);
					
					   echo "<br>";
				       echo "sumapercepcionesmasprevision doble plaza tiene los datos: ".$sumapercepcionesmasprevision;
				       echo "<br>";
						
						echo "<br>";
						echo "diferencia en netos doble plaza tiene los datos: ".$DiferenciaEnNetosCPySPdobleplaza;
						echo "<br>";
					
					}
                    
					
					
					
					if($numerodeplazas > 1 and $empleado <> $empleadoisrdatos)
					
					
					
					{
						
					echo "<br>";
				    echo "NETO PARA EMPLEADO QUE NO TIENE LOS DATOS ISR E ISSSTE";
				    echo "<br>";
					
					    $netoSPdobleplaza = ($percepcionesdesdetablacp+$P_01SPdobleplaza+$P_18dobleplaza+$P_19dobleplaza) - 
						($deduccionesdesdetablacp+$D_03dobleplaza+$D_04dobleplaza+$D_21dobleplaza+$D_22dobleplaza+$D_23dobleplaza+$D_01dobleplaza);
						
						echo "<br>";
						echo "percepcionesdesdetablacp ".$percepcionesdesdetablacp;
						echo "<br>";
						echo "<br>";
						echo "P_01SPdobleplaza ".$P_01SPdobleplaza;
						echo "<br>";
						echo "<br>";
						echo "P_18dobleplaza ".$P_18dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "P_19dobleplaza ".$P_19dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "deduccionesdesdetablacp ".$deduccionesdesdetablacp;
						echo "<br>";
						echo "<br>";
						echo "D_03dobleplaza ".$D_03dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_04dobleplaza ".$D_04dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_21dobleplaza ".$D_21dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_22dobleplaza ".$D_22dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_23dobleplaza ".$D_23dobleplaza;
						echo "<br>";
						
					echo "<br>";
				    echo "calculos del issste con plan ".$D_03dobleplaza." ".$D_04dobleplaza." ".$D_21dobleplaza." ".$D_22dobleplaza." ".$D_23dobleplaza." ";
				    echo "<br>";			
					
                     					
					$netoCPdobleplaza = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble) - ($deduccionesdesdetablacp+$D_03dobleplaza+$D_04dobleplaza+$D_21dobleplaza+$D_22dobleplaza+$D_23dobleplaza);
					
					    echo "<br>";
						echo "percepcionesdesdetablacp ".$percepcionesdesdetablacp;
						echo "<br>";
						echo "<br>";
						echo "P_01CPfactordoble ".$P_01CPfactordoble;
						echo "<br>";
						echo "<br>";
						echo "P_18CPfactordoble ".$P_18CPfactordoble;
						echo "<br>";
						echo "<br>";
						echo "P_19CPfactordoble ".$P_19CPfactordoble;
						echo "<br>";
						echo "<br>";
						echo "deduccionesdesdetablacp ".$deduccionesdesdetablacp;
						echo "<br>";
						echo "<br>";
						echo "D_03CalculoCP ".$D_03dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_04CalculoCP ".$D_04dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_21CalculoCP ".$D_21dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_22CalculoCP ".$D_22dobleplaza;
						echo "<br>";
						echo "<br>";
						echo "D_23CalculoCP ".$D_23dobleplaza;
						echo "<br>";
						
						
						
						echo "<br>";
						echo "neto con plan dobleplaza ".$netoCPdobleplaza;
						echo "<br>";
					
					
					echo "<br>";
				    echo "neto sin plan dos plazas no tiene datos ".$netodesdetabla;
				    echo "<br>";
					echo "<br>";
				    echo "neto con plan dos plazas no tiene datos ".$netoCPdobleplaza;
				    echo "<br>";
					
					$DiferenciaEnNetosCPySP = $netodesdetabla - $netoCPdobleplaza;
					
					echo "<br>";
				    echo "diferencia en netos dos plazas no tiene datos: ".$DiferenciaEnNetosCPySP;
				    echo "<br>";
					
						$sumapercepcionesmasprevision = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble) + $DiferenciaEnNetosCPySP;
					    $sueldonominal = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble);
						
						
					echo "<br>";
				    echo "sumapercepcionesmasprevision dos plazas no tiene datos: ".$sumapercepcionesmasprevision;
				    echo "<br>";;
					
					
					}
					
					if($numerodeplazas == 1 )
					{						
					echo "<br>";
				    echo "NETO PARA UNA PLAZA";
				    echo "<br>";			
				
				
					echo "<br>";
				    echo "calculos del issste con plan ".$D_03dobleplaza." ".$D_04dobleplaza." ".$D_21dobleplaza." ".$D_22dobleplaza." ".$D_23dobleplaza." ";
				    echo "<br>";			
									
					$netoCP = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble) - ($deduccionesdesdetablacp+$D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$ISRQuincenalTemporal);
					echo "<br>";
				    echo "neto sin plan ".$netodesdetabla;
				    echo "<br>";
					echo "<br>";
				    echo "neto con plan ".$netoCP;
				    echo "<br>";
					
					$DiferenciaEnNetosCPySP = $netodesdetabla - $netoCP;
					
					$sumapercepcionesmasprevision = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble) + $DiferenciaEnNetosCPySP;
					$sueldonominal = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble);
				
					
					echo "<br>";
				    echo "diferencia en netos una plaza: ".$DiferenciaEnNetosCPySP;
				    echo "<br>";
					
					echo "<br>";
				    echo "sumapercepcionesmasprevision una plaza: ".$sumapercepcionesmasprevision;
				    echo "<br>";;
						
					}
					
					
					//$ISRQuincenalValorAbsoluto = abs($ISRQuincenal);
					
					

					
					
					/*$sumapercepcionesmasprevision = ($percepcionesdesdetablacp+$P_01CPfactor+$P_18CPfactor+$P_19CPfactor) + $DiferenciaEnNetosCPySP;
					$sueldonominal = ($percepcionesdesdetablacp+$P_01CPfactor+$P_18CPfactor+$P_19CPfactor);
					echo "<br>";
				    echo "percepcionesdesdetablacp: ".$percepcionesdesdetablacp;
				    echo "<br>";
					echo "<br>";
				    echo "P_01CPfactor: ".$P_01CPfactor;
				    echo "<br>";
					echo "<br>";
				    echo "P_18CPfactor: ".$P_18CPfactor;
				    echo "<br>";
					echo "<br>";
				    echo "P_19CPfactor: ".$P_19CPfactor;
				    echo "<br>";
					echo "<br>";
				    echo "DiferenciaEnNetosCPySP: ".$DiferenciaEnNetosCPySP;
				    echo "<br>";*/
					
					
					
					
					
					
					$sietesalarioscalculo = $sietesalariosa;
					echo "<br>";
				    echo "siete salarios: ".$sietesalarioscalculo;
				    echo "<br>";
					$unsalariocalculo = $unsalarioa;
                    echo "<br>";
				    echo "un salario: ".$unsalariocalculo;
				    echo "<br>";


                     //////////////////////////////INICIA CALCULO DE PREVISION SOCIAL/////////////////////////////////////////////
						///caso uno si la diferencia de netos mas la suma de las percepciones es menor a siete salarios minimos toda la prevision es exenta
						if(($sumapercepcionesmasprevision)< $sietesalarioscalculo)
						{
							echo "<br>";
							echo "CAE EN EL PRIMER CASO";
							echo "<br>";
							echo "<br>";
							echo "se compara si el salario nomimal mas la prevision social es menos a siete salarios: "."salario + prevision: ".$sumapercepcionesmasprevision." es menor a: ".$sietesalarioscalculo;
							echo "<br>";
							$P_PECP = $DiferenciaEnNetosCPySP;	
							$P_PGCP = 0;
							$previsiontotalestaexenta = 1;
							$previsiontotalexenta = $P_PECP;
							$P_PECP = abs($P_PECP);
							echo "<br>";
							echo "si es menor entonces la prevision exenta es toda la prevision social ".$P_PECP;
							echo "<br>";
							echo "<br>";
							echo "la prevision gravada es ".$P_PGCP;
							echo "<br>";
						}
						else
						{
							////CASO DOS
							///echo "<br>";
							///echo "<b>"."si es mayor a siete salarios la previson exenta es un salario minimo"."</b>";
							///echo "<br>";
							$salarioporfactor = $unsalariocalculo;
							$P_PECP = round($salarioporfactor,2);
							$P_PGCP = round($DiferenciaEnNetosCPySP - $salarioporfactor,2);
							echo "<br>";
							echo "CAE EN EL SEGUNDO CASO";
							echo "<br>";	
							echo "<br>";
							echo "se compara si el salario nomimal mas la prevision social es mayor a siete salarios: "."salario + prevision: ".$sumapercepcionesmasprevision." es mayor a: ".$sietesalarioscalculo;
							echo "<br>";
                            echo "<br>";
							echo "si es mayor entonces la prevision exenta es un salario ".$P_PECP;
							echo "<br>";
							echo "<br>";
							echo "la prevision gravada es ".$P_PGCP;
							echo "<br>";							
								
								
								 ///caso dos segunda parte
								if($unsalariocalculo > $DiferenciaEnNetosCPySP)
								{
									$P_PECP = $DiferenciaEnNetosCPySP;	
									$P_PGCP = 0;
									//   $previsiontotalestaexenta = 1;
									$previsiontotalexenta = $P_PECP;
									echo "<br>";
									echo "si un salario es mayor a la diferencia en netos entonces la prevision exenta es un la diferencia en netos ".$P_PECP;
									echo "<br>";
									echo "<br>";
									echo "la prevision gravada es ".$P_PGCP;
									echo "<br>";
								}
								
								
								
								//////////tercer caso
								if( ($sueldonominal+$unsalariocalculo) < $sietesalarioscalculo)
								{
								
								echo "<br>";
								echo "CAE EN EL TERCER CASO";
								echo "<br>";	
								echo "<br>";
								echo "se compara si el salario nomimal mas un salario es menor a siete salarios: "."salario + prevision: ".($sueldonominal+$unsalariocalculo)." es menor a: ".$sietesalarioscalculo;
								echo "<br>";
									
								    $P_PGCP = round($sumapercepcionesmasprevision - $sietesalarioscalculo,2);
									$P_PECP = round($DiferenciaEnNetosCPySP - $P_PGCP,2);
								}
							  
                                 /*
							       $sumapercepcionesmasprevisionexenta = $sumapercepcionesCPmascomplemento + $P_PECP;
								  $previsiontotalexenta = $P_PECP;
									if($sumapercepcionesmasprevisionexenta < $sietesalarioscalculo )
									{
									$P_PECP = $sietesalarioscalculo - $sumapercepcionesCPmascomplemento;
									$P_PGCP = round($DiferenciaEnNetosCPySP - $P_PECP,2);
									$previsiontotalexenta = $P_PECP;
									}*/
						}

///////////////////////////////////////CALCULO DE ISR FINAL///////////////////////////////////////////////////////////
                        echo "<br>";
						echo "INICIA CALCULO ISR FINAL";
						echo "<br>";
                        $P_01CPMensual = (($P_01CPfactor+$P_19CPfactor+$P_PGCP) * 2)+$P_18CPfactor;
						
						echo "<br>";
						echo "Monto para calculo de ISR FINAL ".$P_01CPMensual;
						echo "<br>";
						
						$isrtabla2 = mysql_query("SELECT round(($P_01CPMensual - LimiteInferior)*((PorCientoParaAplicarse)/100),2)+cuotafija as calculo 
						FROM isr where $P_01CPMensual  between Limiteinferior and Limitesuperior ");
						while($rowisrtabla2 = mysql_fetch_array($isrtabla2)) 
						{ 
						$P_01CPMensualMenosLimiteInferior = $rowisrtabla2["calculo"];
						echo "<br>";
						echo "ISR FINAL TEMP sin subsidio ".$P_01CPMensualMenosLimiteInferior;
						echo "<br>";
						
						}
						///echo "P_01CPMensualMenosLimiteInferior:".$P_01CPMensualMenosLimiteInferior;
						///echo "<br>";
						///////////////////Termina Comparacion Tablas ISR/////////////////////////////////////
                         $P_01CPMensualMenosLimiteInferior = round($P_01CPMensualMenosLimiteInferior,2);
                        ///////////////////Comienza Comparación Tablas Subsidio al empleo////////////////////////
							if($P_01CPMensual <= $topesubsidio)
							{
								
								$P_01CPMensualMenosLimiteInferior = round($P_01CPMensualMenosLimiteInferior - $subsidioparaelempleo,2);
								echo "<br>";
								echo "ISR FINAL TEMP menos subsidio ".$P_01CPMensualMenosLimiteInferior;
								echo "<br>";
									}	

						
						$ISRQuincenal = round($P_01CPMensualMenosLimiteInferior/2,2);
						echo "<br>";
						echo "ISR FINAL Quincenal: ".$ISRQuincenal;
						echo "<br>";
					



   					   if ($ISRQuincenal < 0)
						{
							$ISRQuincenal = 0;
						}
							
							
							echo "<br>";
							echo "si el ISR FINAL Quincenal es positivo: ".$ISRQuincenal;
							echo "<br>";
								if($numerodeplazas > 1 and $empleado == $empleadoisrdatos)
									{
										
									echo "<br>";
									echo "numero de plazas es mayor a 1 tiene datos: ".$numerodeplazas;
									echo "<br>";	
									/*$P_01CPdobleplaza = round($P_01CPdobleplaza,2);*/
								-	$sumapercepcionesCPfinal = $P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble;

                            		 echo "<br>";
									echo "suma de percepciones con plan: ".$sumapercepcionesCPfinal;
									echo "<br>";	
                                    $sumapercepcionesCPmascomplementofinal = $percepcionesdesdetablacp +$sumapercepcionesCPfinal ;
								    echo "<br>";
									echo "suma de percepciones con plan completo: ".$sumapercepcionesCPmascomplementofinal;
									echo "<br>";
									$previsionexentafinalpercepciones = round($sumapercepcionesCPmascomplementofinal + $P_PGCP ,2);
								
								    echo "<br>";
									echo "suma de percepciones con plan completo mas prevision gravada: ".$previsionexentafinalpercepciones;
									echo "<br>";
									
								  $sumadeduccionesCPfinal = $deduccionesdesdetablacp+$D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$ISRQuincenal;
								
								    echo "<br>";
									echo "suma de deducciones con plan completo2: ".$sumadeduccionesCPfinal;
									echo "<br>";
									
									
																						
									}
								
								if($numerodeplazas > 1 and $empleado <> $empleadoisrdatos)
								{
									echo "<br>";
									echo "numero de plazas es mayor a 1 no tiene datos: ".$numerodeplazas;
									echo "<br>";	
									/*$P_01CPdobleplaza = round($P_01CPdobleplaza,2);*/
								-	$sumapercepcionesCPfinal = $P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble;

                            		 echo "<br>";
									echo "suma de percepciones con plan: ".$sumapercepcionesCPfinal;
									echo "<br>";
									$sumapercepcionesCPmascomplementofinal = $percepcionesdesdetablacp +$sumapercepcionesCPfinal ;
								    echo "<br>";
									echo "suma de percepciones con plan completo: ".$sumapercepcionesCPmascomplementofinal;
									echo "<br>";
									$previsionexentafinalpercepciones = round($sumapercepcionesCPmascomplementofinal + $P_PGCP ,2);
								
								    echo "<br>";
									echo "suma de percepciones con plan completo mas prevision gravada: ".$previsionexentafinalpercepciones;
									echo "<br>";
									$sumadeduccionesCPfinal = $deduccionesdesdetablacp+$D_03dobleplaza+$D_04dobleplaza+$D_21dobleplaza+$D_22dobleplaza+$D_23dobleplaza;
								
								
								    echo "<br>";
									echo "suma de deducciones con plan completo2: ".$sumadeduccionesCPfinal;
									echo "<br>";
									
								}
								
								if($numerodeplazas == 1)
								{
									echo "<br>";
									echo "numero de plazas es igual a uno: ".$numerodeplazas;
									echo "<br>";	
									/*$P_01CPdobleplaza = round($P_01CPdobleplaza,2);*/
								-	$sumapercepcionesCPfinal = $P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble;

                            		echo "<br>";
									echo "suma de percepciones con plan: ".$sumapercepcionesCPfinal;
									echo "<br>";
									$sumapercepcionesCPmascomplementofinal = $percepcionesdesdetablacp +$sumapercepcionesCPfinal ;
								    echo "<br>";
									echo "suma de percepciones con plan completo: ".$sumapercepcionesCPmascomplementofinal;
									echo "<br>";
									$previsionexentafinalpercepciones = round($sumapercepcionesCPmascomplementofinal + $P_PGCP ,2);
								
								    echo "<br>";
									echo "suma de percepciones con plan completo mas prevision gravada: ".$previsionexentafinalpercepciones;
									echo "<br>";
									
									$sumadeduccionesCPfinal = $deduccionesdesdetablacp+$D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$ISRQuincenal;
								
								    echo "<br>";
									echo "suma de deducciones con plan completo2: ".$sumadeduccionesCPfinal;
									echo "<br>";
									
								}
								
								/*else
									{	
                                    echo "<br>";
									echo "numer de plazas es igual a 1: ".$numerodeplazas;
									echo "<br>";								
									$sumapercepcionesCPfinal = $P_01CPfactor+$P_18CPfactor+$P_19CPfactor;
									echo "<br>";
									echo "suma de percepciones con plan: ".$sumapercepcionesCPfinal;
									echo "<br>";
									
									}*/					
								
								/*
								$sumapercepcionessincalculoCPfinal = $P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25
								+$P_26+$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_32+$P_33+$P_34+$P_MC+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+ $P_53 + $P_54;
								$sumapercepcionesCPmascomplementofinal = $sumapercepcionesCPfinal + $sumapercepcionessincalculoCPfinal;*/
								
								  
								
								
								
								
								
								
								
								  $netofinal = $previsionexentafinalpercepciones - $sumadeduccionesCPfinal;
								
								
								    echo "<br>";
									echo "neto sin plan: ".$netodesdetabla;
									echo "<br>";
								    echo "<br>";
									echo "neto final: ".$netofinal;
									echo "<br>";
								
								
								   $previsiontotalexenta = $netodesdetabla - $netofinal;

								    echo "<br>";
									echo "diferencia entre neto sin plan y el neto final: ".$previsiontotalexenta;
									echo "<br>";
									
									echo "<br>";
									echo "neto final mas prevision exenta debe ser igual a neto sin plan: ".($netofinal + $previsiontotalexenta);
									echo "<br>";
								
								
								if($previsiontotalexenta < 0)
								{
									if($P_01Afactordoble > 0)
									{
										echo "<br>";
										echo "resta P_01A : ".$P_01Afactordoble."-".$previsiontotalexenta;
										echo "<br>";
										$P_01Afactordoble = $P_01Afactordoble + $previsiontotalexenta;
										$previsiontotalexenta = 0;
										echo "<br>";
										echo "nuevo valor: ".$P_01Afactordoble;
										echo "<br>";
										
									}else if($P_01Bfactordoble > 0 && $previsiontotalexenta < 0)
									{
										echo "<br>";
										echo "resta:P_01B ".$P_01Bfactordoble."-".$previsiontotalexenta;
										echo "<br>";
										$P_01Bfactordoble = $P_01Bfactordoble + $previsiontotalexenta;
										$previsiontotalexenta = 0;
										echo "<br>";
										echo "nuevo valor: ".$P_01Bfactordoble;
										echo "<br>";
									}
									else if($P_01Cfactordoble > 0 && $previsiontotalexenta < 0)
									{
										echo "<br>";
										echo "resta:P_01C ".$P_01Cfactordoble."-".$previsiontotalexenta;
										echo "<br>";
										$P_01Cfactordoble = $P_01Cfactordoble + $previsiontotalexenta;
										$previsiontotalexenta = 0;
										echo "<br>";
										echo "nuevo valor: ".$P_01Cfactordoble;
										echo "<br>";
									}
									else if($P_01Dfactordoble > 0 && $previsiontotalexenta < 0)
									{
										echo "<br>";
										echo "resta:P_01D ".$P_01Dfactordoble."-".$previsiontotalexenta;
										echo "<br>";
										$P_01Dfactordoble = $P_01Dfactordoble + $previsiontotalexenta;
										$previsiontotalexenta = 0;
										echo "<br>";
										echo "nuevo valor: ".$P_01Dfactordoble;
										echo "<br>";
									}
									else if($P_01CPfactordoble > 0 && $previsiontotalexenta < 0)
									{
										echo "<br>";
										echo "resta:P_01 ".$P_01CPfactordoble."-".$previsiontotalexenta;
										echo "<br>";
										$P_01CPfactordoble = $P_01CPfactordoble + $previsiontotalexenta;
										$previsionexenta = 0;
										echo "<br>";
										echo "nuevo valor: ".$P_01CPfactordoble;
										echo "<br>";
									}
									
								}
								
								    echo "<br>";
									echo "nueva prevision exenta: ".$previsiontotalexenta;
									echo "<br>";
								
							
							
							
							        if($numerodeplazas > 1 and $empleado == $empleadoisrdatos)
									{
										
										
										$netoshojaicpequilibrar = ($P_01Ffactordoble+$P_02+$P_03dobleplaza+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+
										$P_18CPfactordoble+$P_19CPfactordoble+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_31+$P_32+$P_33+$P_PGCP+$previsiontotalexenta+
										$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01Afactordoble+$P_01Bfactordoble+$P_01Cfactordoble+$P_01Dfactordoble+$P_01E+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+ $P_53 + $P_54) -
										($ISRQuincenal+$D_10+$D_CB+$D_02+$D_03CalculoCP+$D_04CalculoCP+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17
										+$D_18+$D_19+$D_20+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34
										+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46 + $D_47 + $D_48 + $D_49 + $D_50+ $D_51);
										$netoshojaicpequilibrar = round($netoshojaicpequilibrar,2);
										$diferenciaennetosprueba = round($netodesdetabla -$netoshojaicpequilibrar,2);
										echo "diferencia en netos ultima comparacion doble plaza tiene datos: ".$diferenciaennetosprueba;
										if($diferenciaennetosprueba > 0)
										{
										   $previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
										}
										//if($diferenciaennetosprueba < 0 and $diferenciaennetosprueba > -0.2 )
										//{
										//$previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
										//}
										if($diferenciaennetosprueba < 0)
										{
										   $previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
										}

										$import="INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, 
										P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, 
										P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, 
										D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, 
										D_21, D_22, D_23, D_24, 
										D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, 
										P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, 
										P_47, D_39, D_40, D_41, D_42, D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, 
										AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL,
										 TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,numeroquincena,D_51,P_53,P_54)
										 
									 
										 values('$RFC','$empleado','$periodo','$clavemvto','$P_01Ffactordoble','$P_02','$P_03dobleplaza','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
										'$P_13','$P_14','$P_15','$P_16','$P_17','$P_18CPfactordoble','$P_19CPfactordoble','$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30',
										'$ISRQuincenal','$D_10','$P_DI','$P_C1','$P_C2','$P_31',
										'$P_32','$P_33','$D_CB','$D_02','$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06',
										'$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP',
										'$D_23CalculoCP','$D_24','$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31',
										'$P_35','$P_38','$P_39',
										'$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37','$P_01Afactordoble','$P_01Bfactordoble','$P_01Cfactordoble','$P_01Dfactordoble','$P_01E',
										'$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A',
										'$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49',$D_50,'$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO','$AP_PAT','$AP_MAT','$NOMBRE',
										'$CATEGORIA','$HORAS','$NIVEL','$fec_ingreso','$TIPOPER',
										'$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS','$REGIMENPENSIONARIO','$quincena','$D_51','$P_53','$P_54')";
									
									
									}
									
									if($numerodeplazas > 1 and $empleado <> $empleadoisrdatos)
								   {
									
											$netoshojaicpequilibrar = ($P_01Ffactordoble+$P_02+$P_03dobleplaza+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+
											$P_18CPfactordoble+$P_19CPfactordoble+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_31+$P_32+$P_33+$P_PGCP+$previsiontotalexenta+
											$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01Afactordoble+$P_01Bfactordoble+$P_01Cfactordoble+$P_01Dfactordoble+$P_01E+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+ $P_53 + $P_54) -
											($D_01+$D_10+$D_CB+$D_02+$D_03dobleplaza+$D_04dobleplaza+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17
											+$D_18+$D_19+$D_20+$D_21dobleplaza+$D_22dobleplaza+$D_23dobleplaza+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34
											+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46 + $D_47 + $D_48 + $D_49 + $D_50+ $D_51);
											$netoshojaicpequilibrar = round($netoshojaicpequilibrar,2);
											$diferenciaennetosprueba = round($netodesdetabla -$netoshojaicpequilibrar,2);
											echo "diferencia en netos ultima comparacion doble plaza no tiene datos: ".$diferenciaennetosprueba;
											if($diferenciaennetosprueba > 0)
											{
											   $previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
											}
											//if($diferenciaennetosprueba < 0 and $diferenciaennetosprueba > -0.2 )
											//{
											//$previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
											//}
											if($diferenciaennetosprueba < 0)
											{
											   $previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
											}

									
											$import="INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, 
											P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, 
											P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, 
											D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, 
											D_21, D_22, D_23, D_24, 
											D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, 
											P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, 
											P_47, D_39, D_40, D_41, D_42, D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, 
											AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL,
											 TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,numeroquincena,D_51,P_53,P_54)
											 
											 
											 values('$RFC','$empleado','$periodo','$clavemvto','$P_01Ffactordoble','$P_02','$P_03dobleplaza','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
											'$P_13','$P_14','$P_15','$P_16','$P_17','$P_18CPfactordoble','$P_19CPfactordoble','$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30',
											'$D_01','$D_10','$P_DI','$P_C1','$P_C2','$P_31',
											'$P_32','$P_33','$D_CB','$D_02','$D_03dobleplaza','$D_04dobleplaza','$D_05','$D_06',
											'$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20','$D_21dobleplaza','$D_22dobleplaza',
											'$D_23dobleplaza','$D_24','$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31',
											'$P_35','$P_38','$P_39',
											'$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37','$P_01Afactordoble','$P_01Bfactordoble','$P_01Cfactordoble','$P_01Dfactordoble','$P_01E',
											'$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A',
											'$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49',$D_50,'$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO','$AP_PAT','$AP_MAT','$NOMBRE',
											'$CATEGORIA','$HORAS','$NIVEL','$fec_ingreso','$TIPOPER',
											'$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS','$REGIMENPENSIONARIO','$quincena','$D_51','$P_53','$P_54')";
									
									//mysql_query($import) or die(mysql_error());
									
								   }
                                 if($numerodeplazas == 1)
								{
									
										$netoshojaicpequilibrar = ($P_01Ffactordoble+$P_02+$P_03dobleplaza+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+
										$P_18CPfactordoble+$P_19CPfactordoble+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_31+$P_32+$P_33+$P_PGCP+$previsiontotalexenta+
										$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01Afactordoble+$P_01Bfactordoble+$P_01Cfactordoble+$P_01Dfactordoble+$P_01E+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+ $P_53 + $P_54) -
										($ISRQuincenal+$D_10+$D_CB+$D_02+$D_03CalculoCP+$D_04CalculoCP+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17
										+$D_18+$D_19+$D_20+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34
										+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46 + $D_47 + $D_48 + $D_49 + $D_50+ $D_51);
										$netoshojaicpequilibrar = round($netoshojaicpequilibrar,2);
										$diferenciaennetosprueba = round($netodesdetabla -$netoshojaicpequilibrar,2);
										echo "diferencia en netos ultima comparacion una plaza: ".$diferenciaennetosprueba;
									
										if($diferenciaennetosprueba > 0)
										{
										   $previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
										}
										//if($diferenciaennetosprueba < 0 and $diferenciaennetosprueba > -0.2 )
										//{
										//$previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
										//}
										if($diferenciaennetosprueba < 0)
										{
										   $previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
										}
									
									
										$import="INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, 
										P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, 
										P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, 
										D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, 
										D_21, D_22, D_23, D_24, 
										D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, 
										P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, 
										P_47, D_39, D_40, D_41, D_42, D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, 
										AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL,
										 TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,numeroquincena,D_51,P_53,P_54)
										 
										 
										 values('$RFC','$empleado','$periodo','$clavemvto','$P_01Ffactordoble','$P_02','$P_03dobleplaza','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
										'$P_13','$P_14','$P_15','$P_16','$P_17','$P_18CPfactordoble','$P_19CPfactordoble','$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30',
										'$ISRQuincenal','$D_10','$P_DI','$P_C1','$P_C2','$P_31',
										'$P_32','$P_33','$D_CB','$D_02','$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06',
										'$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP',
										'$D_23CalculoCP','$D_24','$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31',
										'$P_35','$P_38','$P_39',
										'$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37','$P_01Afactordoble','$P_01Bfactordoble','$P_01Cfactordoble','$P_01Dfactordoble','$P_01E',
										'$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A',
										'$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49',$D_50,'$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO','$AP_PAT','$AP_MAT','$NOMBRE',
										'$CATEGORIA','$HORAS','$NIVEL','$fec_ingreso','$TIPOPER',
										'$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS','$REGIMENPENSIONARIO','$quincena','$D_51','$P_53','$P_54')";
									
								 //mysql_query($import) or die(mysql_error());
								
								}


                                   echo "<div style='color: blue;'>Termina Ejecucion</div>";

                                






							/*
								$P_01CPfactordoble = round($P_01SPdobleplaza/$factor,2);
								$P_01Ffactordoble = round($P_01Fdobleplaza/$factor,2);/
								$P_01Afactordoble = round($P_01Adobleplaza/$factor,2);
								$P_01Bfactordoble = round($P_01Bdobleplaza/$factor,2);
								$P_01Cfactordoble = round($P_01Cdobleplaza/$factor,2);
								$P_01Dfactordoble = round($P_01Ddobleplaza/$factor,2);
								$P_18CPfactordoble = round($P_18dobleplaza/$factor,2);
								$P_19CPfactordoble = round($P_19dobleplaza/$factor,2);*/
								/*if($previsiontotalexenta < 0)
								{
										$previsiontotalexenta = abs($previsiontotalexenta);
										if($P_PGCP > 0)
										{						 
										$P_PGCP = $P_PGCP - $previsiontotalexenta;					
										$previsiontotalexenta = 0;
										}
										if($P_PGCP <= 0)
										{
										//$subsidio = $subsidio - $previsiontotalexenta; 
										$previsiontotalexenta = 0;
								        }
								}*/
						
						
						
						
						
						/*if ($ISRQuincenal < 0 )
						{
							
							
							  echo "<br>";
							  echo "si el ISR FINAL Quincenal es negativo: ".$ISRQuincenal;
							  echo "<br>";
								//$subsidio = abs($ISRQuincenal);
								$subsidio = 0;
								if($numerodeplazas > 1 and $empleado == $empleadoisrdatos)
								{
								    echo "<br>";
									echo "numero de plazas es mayor a 1: ".$numerodeplazas;
									echo "<br>";	
									$P_01CPdobleplaza = round($P_01CPdobleplaza,2);
									$sumapercepcionesCPfinal = $P_01CPfactor+$P_18CPfactor+$P_19CPfactor;

                            	    echo "<br>";
									echo "suma de percepciones con plan: ".$sumapercepcionesCPfinal;
									echo "<br>";	 
								}
								
								
								
								
								else
								
								
								{
								   echo "<br>";
									echo "numer de plazas es igual a 1: ".$numerodeplazas;
									echo "<br>";								
									$sumapercepcionesCPfinal = $P_01CPfactor+$P_18CPfactor+$P_19CPfactor;
									echo "<br>";
									echo "suma de percepciones con plan: ".$sumapercepcionesCPfinal;
									echo "<br>";	
								
								}
								
								
								
								 $sumapercepcionesCPmascomplementofinal = $percepcionesdesdetablacp +$sumapercepcionesCPfinal ;
								    echo "<br>";
									echo "suma de percepciones con plan completo2: ".$sumapercepcionesCPmascomplementofinal;
									echo "<br>";
								
								  $previsionexentafinalpercepciones = $sumapercepcionesCPmascomplementofinal + $P_PGCP ;
								
								    echo "<br>";
									echo "suma de percepciones con plan completo mas prevision gravada: ".$previsionexentafinalpercepciones;
									echo "<br>";
								
								 
								$sumadeduccionesCPfinal = $deduccionesdesdetablacp + $D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP;
								
								    
									
									echo "<br>";
									echo "suma de deducciones con plan completo2: ".$sumadeduccionesCPfinal;
									echo "<br>";
								

								$netofinal = $previsionexentafinalpercepciones - $sumadeduccionesCPfinal;
								    echo "<br>";
									echo "neto sin plan: ".$netodesdetabla;
									echo "<br>";
								    echo "<br>";
									echo "neto final: ".$netofinal;
									echo "<br>";
									
									
								   $previsiontotalexenta = $netodesdetabla - $netofinal;
								
								    echo "<br>";
									echo "diferencia entre neto sin plan y el neto final: ".$previsiontotalexenta;
									echo "<br>";
									
									echo "<br>";
									echo "neto final mas prevision exenta debe ser igual a neto sin plan: ".($netofinal + $previsiontotalexenta);
									echo "<br>";
								
								
								
								if($previsiontotalexenta < 0)
								{
										///echo "<br>";	
										///echo "La prevision total exenta es negativa";	
										///echo "<br>";	
										$previsiontotalexenta = abs($previsiontotalexenta);
										///echo "esta es la primera previson negativa:  ".$previsiontotalexenta;  
										///echo "<br>";					
										if($P_PGCP > 0)
										{						 
											$P_PGCP = $P_PGCP - $previsiontotalexenta;					
											$previsiontotalexenta = 0;
										}
										if($P_PGCP <= 0)
										{
											$previsiontotalestaexentasubsidio = $previsiontotalexenta;
											//$subsidio = $subsidio - $previsiontotalexenta; 
											$previsiontotalexenta = 0;
											///echo "<br>";
											///echo "nuevo subsidio".$subsidio;
											///echo "<br>";

											  
										}
										///echo "previsiontotalexenta:  ".$previsiontotalexenta;
										$comparanetosfinales = ($netofinal + $previsiontotalexenta)- $netoSP;
										///echo "compara netos finales:  ".$comparanetosfinales;
										//if()
								}
						}*/
						
						
						
/*
///////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////////////
///echo "<br>";
///echo "ISR QUINCENAL LINEA FINAl:".$ISRQuincenal;
///echo "<br>";
						if($DiferenciaEnNetosCPySP == 0)
						{
						$P_PGCP = 0;
						$previsiontotalexenta = 0;	
						}	
			if($ISRQuincenal < 0)
			{
						$D_01 = 0;
						///echo "<br>";
						///echo "se divide entre factor valor: ".$sedivideentrefactor;
						///echo "<br>";
						if($numerodeplazas > 1 and $empleado <> $empleadoisrdatos )
						{
							$P_19CP = round($P_19dobleplaza/$factor,2);
							$previsiontotalexenta = $P_19dobleplaza - $P_19CP;
							$P_PGCP = 0;
							$D_21CalculoCP = 0;
							$D_22CalculoCP = 0;
							$D_23CalculoCP = 0;
							$D_03CalculoCP = 0;
							$D_04CalculoCP = 0;
							$P_01F = $P_01Fdobleplaza;
							$P_01A = $P_01Adobleplaza;
							$P_01B = $P_01Bdobleplaza;
							$P_01C = $P_01Cdobleplaza;
							$P_01D = $P_01Ddobleplaza;
							$P_01E = $P_01Edobleplaza;
							$P_18  = $P_18dobleplaza;
							$P_03  = $P_03dobleplaza;
						}
						if($numerodeplazas > 1 and $empleado == $empleadoisrdatos)
						{
								if($sedivideentrefactor == 1)
								{
									$P_19CP = round($P_19dobleplaza/$factor,2);
									$P_01F = $P_01Fdobleplaza/$factor;
									$P_01A = $P_01Adobleplaza/$factor;
									$P_01B = $P_01Bdobleplaza/$factor;
									$P_01C = $P_01Cdobleplaza/$factor;
									$P_01D = $P_01Ddobleplaza/$factor;
									$P_01E = $P_01Edobleplaza/$factor;
									$P_18 =  $P_18dobleplaza/$factor;
									$P_03  = $P_03dobleplaza;
									///echo "<br>";	
									///echo "P18 divide entrefactor = 1: ".$P_18;
									///echo "<br>";
								}
								else
								{
									$P_01F = $P_01Fdobleplaza;
									$P_01A = $P_01Adobleplaza;
									$P_01B = $P_01Bdobleplaza;
									$P_01C = $P_01Cdobleplaza;
									$P_01D = $P_01Ddobleplaza;
									$P_01E = $P_01Edobleplaza;
									$P_18  = $P_18dobleplaza;
									$P_03  = $P_03dobleplaza;
									$P_19 =  $P_19dobleplaza;
								}
						}	
						if($sedivideentrefactor == 1)
						{
							///echo "empleadoisrdatos:   ".$empleadoisrdatos;
							$P_19CP = round($P_19dobleplaza/$factor,2);
							$P_01F = $P_01Fdobleplaza/$factor;
							$P_01A = $P_01Adobleplaza/$factor;
							$P_01B = $P_01Bdobleplaza/$factor;
							$P_01C = $P_01Cdobleplaza/$factor;
							$P_01D = $P_01Ddobleplaza/$factor;
							$P_01E = $P_01Edobleplaza/$factor;
							$P_18 =  $P_18dobleplaza/$factor;
							$P_03  = $P_03dobleplaza;
							///echo "<br>";	
							///echo "P18 divide entrefactor = 1: ".$P_18;
							///echo "<br>";
						}
						else
						{
							$P_01F = $P_01Fdobleplaza;
							$P_01A = $P_01Adobleplaza;
							$P_01B = $P_01Bdobleplaza;
							$P_01C = $P_01Cdobleplaza;
							$P_01D = $P_01Ddobleplaza;
							$P_01E = $P_01Edobleplaza;
							$P_18  = $P_18dobleplaza;
							$P_03  = $P_03dobleplaza;
							$P_19CP = round($P_19dobleplaza/$factor,2);
							///echo "<br>";	
							///echo "P18: ".$P_18;
							///echo "<br>";
						}
						
						if ($P_18dobleplaza == 0)
						{
						   $P_18 = 0;
					    }
						else
						{
							$P_18 = $P_18CP;
					    }
							$P_19 = $P_19CP;
							$P_01A = round($P_01A,2);
							$P_01C = round($P_01C,2);	
							$P_01B = round($P_01B,2);	
							$P_01D = round($P_01D,2);	
							$P_01E = round($P_01E,2);
						//$subsidio = round($subsidio,2);	
						//$subsidio = 0;
						
						$netoshojaicpequilibrar = ($P_01F+$P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+
						$P_18+$P_19CP+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_31+$P_32+$P_33+$P_PGCP+$previsiontotalexenta+
						$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+ $P_53 + $P_54) -
						($D_01+$D_10+$D_CB+$D_02+$D_03CalculoCP+$D_04CalculoCP+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17
						+$D_18+$D_19+$D_20+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34
						+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46 + $D_47 + $D_48 + $D_49 + $D_50+ $D_51);
						$netoshojaicpequilibrar = round($netoshojaicpequilibrar,2);
						$diferenciaennetosprueba = round($netodesdetabla -$netoshojaicpequilibrar,2);
						if($diferenciaennetosprueba > 0)
						{
						   $previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
						}
						//if($diferenciaennetosprueba < 0 and $diferenciaennetosprueba > -0.2 )
						//{
						//$previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
						//}
						if($diferenciaennetosprueba < 0)
						{
						   $previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
						}

					$import="INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20,
					 P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14,
					 D_15, D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24, D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37, 
					 P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, P_47, D_39, D_40, D_41,D_42,D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, 
					 LEIDO, AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,numeroquincena,D_51,P_53,P_54)
					values('$RFC','$empleado','$periodo','$clavemvto','$P_01F','$P_02','$P_03','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
					'$P_13','$subsidio','$P_15','$P_16','$P_17','$P_18','$P_19CP','$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30',
					'$D_01','$D_10','$P_DI','$P_C1','$P_C2','$P_31','$P_32','$P_33','$D_CB','$D_02','$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06',
					'$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP',
					'$D_23CalculoCP','$D_24','$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31'
					,'$P_35','$P_38','$P_39','$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37','$P_01A','$P_01B','$P_01C','$P_01D','$P_01E','$P_34','$D_38',
					'$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A','$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49','$D_50','$TIPO','$QUINCENA',
					'$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO','$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$fec_ingreso','$TIPOPER',
					'$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS','$REGIMENPENSIONARIO','$quincena','$D_51','$P_53','$P_54')";
            }

if($ISRQuincenal >= 0)
{
				$P_14 = 0;	
			    
				
				if($numerodeplazas > 1 and $empleado <> $empleadoisrdatos )
				{
					///echo "<br>";	
					///echo "numero de plazas: ".$numerodeplazas;
					///echo "<br>";
					///echo "el numero es diferente";
					///echo "<br>";
					$ISRQuincenal = 0;
					///echo "<br>";
					///echo "p_19DOBLEPLAZA:  ".$P_19dobleplaza;
					///echo "<br>";
					$P_19CP = round($P_19dobleplaza/$factor,2);
					///echo "<br>";
					///echo "p_19DOBLEPLAZACP:  ".$P_19CP;
					///echo "<br>";
					$previsiontotalexenta = $P_19dobleplaza - $P_19CP;
					$P_PGCP = 0;
					$D_21CalculoCP = 0;
					$D_22CalculoCP = 0;
					$D_23CalculoCP = 0;
					$D_03CalculoCP = 0;
					$D_04CalculoCP = 0;
					$P_01F = $P_01Fdobleplaza;
					$P_01A = $P_01Adobleplaza;
					$P_01B = $P_01Bdobleplaza;
					$P_01C = $P_01Cdobleplaza;
					$P_01D = $P_01Ddobleplaza;
					$P_01E = $P_01Edobleplaza;
					$P_18 =  $P_18dobleplaza;
					$P_03  = $P_03dobleplaza;
				}
				if($numerodeplazas > 1 and $empleado == $empleadoisrdatos)
				{
						///echo "<br>";	
						///echo "numero de plazas: ".$numerodeplazas;
						///echo "<br>";
						///echo "el numero es igual";
						///echo "<br>";
						$P_19CP = round($P_19dobleplaza/$factor,2);
						///echo "<br>";
						///echo "p_19DOBLEPLAZA:  ".$P_19dobleplaza;
						///echo "<br>";
						$P_19CP = round($P_19dobleplaza/$factor,2);
						///echo "<br>";
						$P_01F = $P_01Fdobleplaza/$factor;
						$P_01A = $P_01Adobleplaza/$factor;
						$P_01B = $P_01Bdobleplaza/$factor;
						$P_01C = $P_01Cdobleplaza/$factor;
						$P_01D = $P_01Ddobleplaza/$factor;
						$P_01E = $P_01Edobleplaza/$factor;
						$P_18 =  $P_18dobleplaza;
						///echo "<br>";	
						///echo "P18: ".$P_18;
						///echo "<br>";
						$P_03  = $P_03dobleplaza;	
						if($sedivideentrefactor == 1)
						{
								///echo "empleadoisrdatos:   ".$empleadoisrdatos;
								$P_19CP = round($P_19dobleplaza/$factor,2);
								$P_01F = $P_01Fdobleplaza/$factor;
								$P_01A = $P_01Adobleplaza/$factor;
								$P_01B = $P_01Bdobleplaza/$factor;
								$P_01C = $P_01Cdobleplaza/$factor;
								$P_01D = $P_01Ddobleplaza/$factor;
								$P_01E = $P_01Edobleplaza/$factor;
								$P_18 =  $P_18dobleplaza/$factor;
								$P_03  = $P_03dobleplaza;
								///echo "<br>";	
								///echo "P18 divide entrefactor = 1: ".$P_18;
								///echo "<br>";
						}
						else
						{
								$P_01F = $P_01Fdobleplaza;
								$P_01A = $P_01Adobleplaza;
								$P_01B = $P_01Bdobleplaza;
								$P_01C = $P_01Cdobleplaza;
								$P_01D = $P_01Ddobleplaza;
								$P_01E = $P_01Edobleplaza;
								$P_18  = $P_18dobleplaza;
								$P_03  = $P_03dobleplaza;
								$P_19CP = round($P_19dobleplaza/$factor,2);
								///echo "<br>";	
								///echo "P18: ".$P_18;
								///echo "<br>";
						} 
				}
				if($sedivideentrefactor == 1)
				{
						///echo "empleadoisrdatos:   ".$empleadoisrdatos;
						$P_19CP = round($P_19dobleplaza/$factor,2);
						$P_01F = $P_01Fdobleplaza/$factor;
						$P_01A = $P_01Adobleplaza/$factor;
						$P_01B = $P_01Bdobleplaza/$factor;
						$P_01C = $P_01Cdobleplaza/$factor;
						$P_01D = $P_01Ddobleplaza/$factor;
						$P_01E = $P_01Edobleplaza/$factor;
						$P_18 =  $P_18dobleplaza/$factor;
						$P_03  = $P_03dobleplaza;
						///echo "<br>";	
						///echo "P18 divide entrefactor = 1: ".$P_18;
						///echo "<br>";
				}
				else
				{
						$P_01F = $P_01Fdobleplaza;
						$P_01A = $P_01Adobleplaza;
						$P_01B = $P_01Bdobleplaza;
						$P_01C = $P_01Cdobleplaza;
						$P_01D = $P_01Ddobleplaza;
						$P_01E = $P_01Edobleplaza;
						$P_18  = $P_18dobleplaza;
						$P_03  = $P_03dobleplaza;
						$P_19CP = round($P_19dobleplaza/$factor,2);
						///echo "<br>";	
						///echo "P18: ".$P_18;
						///echo "<br>";
				} 
				
				
				$P_01A = round($P_01A,2);
				$P_01C = round($P_01C,2);	
				$P_01B = round($P_01B,2);	
				$P_01D = round($P_01D,2);	
				$P_01E = round($P_01E,2);	
				$ISRQuincenal = round($ISRQuincenal,2);	
				$netoshojaicpequilibrar = ($P_01F+$P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_14+$P_15+$P_16+$P_17+
				$P_18+$P_19CP+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_31+$P_32+$P_33+$P_PGCP+$previsiontotalexenta+
				$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+ $P_53 + $P_54) -
				($ISRQuincenal+$D_10+$D_CB+$D_02+$D_03CalculoCP+$D_04CalculoCP+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17
				+$D_18+$D_19+$D_20+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34
				+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46+ $D_47+ $D_48 + $D_49 + $D_50+ $D_51);
				$netoshojaicpequilibrar = round($netoshojaicpequilibrar,2);
				$diferenciaennetosprueba = round($netodesdetabla -$netoshojaicpequilibrar,2);
				if($diferenciaennetosprueba > 0)
				{
				$previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
				}
				//if($diferenciaennetosprueba < 0 and $diferenciaennetosprueba > -0.2 )
				//{
				//$previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
				//}
				if($diferenciaennetosprueba < 0)
				{
				$previsiontotalexenta =  $previsiontotalexenta + $diferenciaennetosprueba;
								 
                }


                	$import="INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, 
					P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24, 
					D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, 
					P_47, D_39, D_40, D_41, D_42, D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL,
					 TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,numeroquincena,D_51,P_53,P_54)
					values('$RFC','$empleado','$periodo','$clavemvto','$P_01F','$P_02','$P_03','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
					'$P_13','$P_14','$P_15','$P_16','$P_17','$P_18','$P_19CP','$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30','$ISRQuincenal','$D_10','$P_DI','$P_C1','$P_C2','$P_31',
					'$P_32','$P_33','$D_CB','$D_02','$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06',
					'$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP',
					'$D_23CalculoCP','$D_24','$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31','$P_35','$P_38','$P_39',
					'$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37','$P_01A','$P_01B','$P_01C','$P_01D','$P_01E','$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A',
					'$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49',$D_50,'$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO','$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$fec_ingreso','$TIPOPER',
					'$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS','$REGIMENPENSIONARIO','$quincena','$D_51','$P_53','$P_54')";
}*/


                   /* mysql_query($import) or die(mysql_error());*/
//////////////////////////////////////////
////////////////////////////////////////////////////////////////////
//$hora= date ("h:i:s");
//echo "la hora de finalizacion es".$hora;
}////fin del while principal



					/*$borrarnomina = "Delete from hojaicp where numeroquincena = '$quincena' and empleado in (SELECT cast(Numero_Empleado AS UNSIGNED) from jubilados)";
					$insertarnomina = "INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, 
					P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, 
					P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, 
					D_21, D_22, D_23, D_24, D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, 
					P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,
					D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, 
					SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,numeroquincena,D_51, P_53, P_54)
					SELECT RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, P_15, P_16, P_17, 
					P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, 
					D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24, D_25, D_26, D_27, D_28, 
					P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, 
					D_38, P_41, P_42, P_43, P_44, P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, 
					AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,
					numeroquincena,D_51,P_53,P_54 FROM hojai where numeroquincena = '$quincena' and empleado in (select cast(Numero_Empleado AS UNSIGNED) from jubilados)";
					$actualizarP_14Global = "update hojaicp set P_PE = P_14 + P_PE  WHERE numeroquincena = '$quincena' AND P_14 > 0";
					$actualizarP_14GlobalSegundoPaso = "update hojaicp set P_14 = 0  WHERE numeroquincena = '$quincena' AND P_14 > 0";

					@mysql_query($borrarnomina) or die(mysql_error());
					@mysql_query($insertarnomina) or die(mysql_error());
					@mysql_query($actualizarP_14Global) or die(mysql_error());
					@mysql_query($actualizarP_14GlobalSegundoPaso) or die(mysql_error());




					print "<center><b>Nota Tecnica Generada Correctamente</b></center>";
					@ncurses_clear(); */
?>	