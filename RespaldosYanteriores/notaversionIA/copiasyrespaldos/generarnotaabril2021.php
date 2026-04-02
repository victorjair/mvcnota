<?php
session_start();
error_reporting (0);
set_time_limit(0);
$numero = $_POST["numero"];
$anual  = $_POST["anual"];
$quincena = $anual . $numero; 
$quincena = 202107;
//$link = mysql_connect("localhost", "root","");
$link = mysql_connect("server", "administrador","chivas10");
mysql_select_db("notatecnica");
//$isrdatos = mysql_query("SELECT * FROM  salariominimo where ano = '$anual' ");
$isrdatos = mysql_query("SELECT * FROM  salariominimo where ano = 2019 ");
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
$sietesalariosa = (($salariozonaa*7)*15);
$unsalarioa = (($salariozonaa*1)*15);
$diezsalarios = ($unsalarioa * 10);
$unsalarioissste = $unsalarioa;
///control de hoja

$queryestadisticas = mysql_query("SELECT * FROM  hojai  where numeroquincena = 202109 and empleado = 1399 order by rfc ");
while($row = mysql_fetch_array($queryestadisticas)) 
{ 

	
$numerodeplazas = 0;$RFC = $row["RFC"];$empleado = $row["empleado"];$periodo = $row["periodo"];$clavemvto = $row["clavemvto"];
$P_01F = $row["P_01"];$P_01Fdobleplaza = $row["P_01"];$P_02 = $row["P_02"];$P_03 = $row["P_03"];$P_03dobleplaza = $row["P_03"];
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
$D_46= $row["D_46"];$D_47= $row["D_47"];$D_48= $row["D_48"];$D_49= $row["D_49"];$D_50= $row["D_50"];
$percepcionesdesdetabla = round($P_01F + $P_02 + $P_03 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 + $P_11 + $P_12 + $P_13 + $P_14 + $P_15
+ $P_16 + $P_17 + $P_18 + $P_19 + $P_20 + $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 +$P_DI + $P_C1
+ $P_C2 + $P_31 + $P_32 + $P_33 + $P_MC + $P_PG + $P_PE + $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 + $P_01A + $P_01B + $P_01C +
$P_01D + $P_01E + $P_34 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47,2);
$deduccionesdesdetabla = round($D_01 + $D_10 + $D_CB + $D_02 + $D_03 + $D_04 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15
+ $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_21 + $D_22 + $D_23 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32
+ $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42 + $D_01A + $D_43 + $D_44 + $D_45 + $D_46+ $D_47+ $D_48 + $D_49 + $D_50,2) ;
/*echo "percepciones".$percepcionesdesdetabla;
echo "<br>";
echo "deducciones".$deduccionesdesdetabla;
echo "<br>";*/
$netodesdetabla = $percepcionesdesdetabla - $deduccionesdesdetabla;
echo "netodetabla".$netodesdetabla;
/////////////////////////////////DOBLES PLAZAS///////////////////7
$queryestadisticascontar = mysql_query("SELECT sum(P_01) as p1,
sum(P_01A) AS P1A,sum(P_01B) AS P1B,sum(P_01C) AS P1C,
sum(P_01D) AS P1D,sum(P_01E) AS P1E,sum(P_18)  AS P118,
sum(P_19) AS P119,sum(P_03) AS P13,sum(D_03) AS D03suma,
sum(D_04) AS D04suma,sum(D_21) AS D21suma,sum(D_22) AS D22suma,
sum(D_23) AS D23suma,count(rfc) as contador 
FROM  hojai 
where rfc = '$RFC' and numeroquincena = '$quincena' 
order by empleado");
while($rowcontar = mysql_fetch_array($queryestadisticascontar)) 
{
$numerodeplazas = $rowcontar["contador"];
if ($RFC == 'GAMF-640129')
{
$numerodeplazas = 1;	
}


if ($RFC == 'MOAO-860625')
{
$numerodeplazas = 1;	
}
$sumap1 = $rowcontar["p1"];$sumap1A = $rowcontar["P1A"];$sumap1B = $rowcontar["P1B"];$sumap1C = $rowcontar["P1C"];
$sumap1D = $rowcontar["P1D"];$sumap1E = $rowcontar["P1E"];$sumap118 = $rowcontar["P118"];$sumap119 = $rowcontar["P119"];
$sumap113 = $rowcontar["P13"];$sumad03 = $rowcontar["D03suma"];$sumad04 = $rowcontar["D04suma"];$sumad21 = $rowcontar["D21suma"];
$sumad22 = $rowcontar["D22suma"];$sumad23 = $rowcontar["D23suma"];
if($numerodeplazas > 1)
{ 
$P_01F = $sumap1;    
$P_01A= $sumap1A;
$P_01B= $sumap1B;
$P_01C= $sumap1C;
$P_01D= $sumap1D;
$P_01E= $sumap1E;
$P_03 = $sumap113;
$P_18 = $sumap118;
$P_19 = $sumap119;
$D_03 = $sumad03;
$D_04 = $sumad04;
$D_21 = $sumad21;
$D_22 = $sumad22;
$D_23 = $sumad23;
$queryestadisticasnumeroempleadoisr = mysql_query("SELECT empleado from hojai where (D_01 > 0 or P_14 > 0)  and rfc = '$RFC' 
and numeroquincena = '$quincena' order by empleado");
while($rowempleado = mysql_fetch_array($queryestadisticasnumeroempleadoisr)) 
{ 
$empleadoisrdatos = $rowempleado["empleado"];
///echo "<br>";
///echo "el numerodeemplado para poner datos:  ".$empleadoisrdatos;
///echo "<br>";
}
$masdeunaplaza = 1;
}
}
////////////////////////////////////////////////FIN DOBLES PLAZAS
$TIPO = $row["TIPO"];$QUINCENA = $row["QUINCENA"];$LAPSO = $row["LAPSO"];$PLANTEL = $row["PLANTEL"];$NOPUESTO = $row["NOPUESTO"];
$LEIDO = $row["LEIDO"];$AP_PAT = $row["AP_PAT"];$AP_MAT = $row["AP_MAT"];$NOMBRE = $row["NOMBRE"];$CATEGORIA = $row["CATEGORIA"];
$HORAS = $row["HORAS"];$NIVEL = $row["NIVEL"];$FECHAOLD = $row["FECHAOLD"];$TIPOPER = $row["TIPOPER"];$ZONA = $row["ZONA"];
$SEMESTRE = $row["SEMESTRE"];$TPLANTEL = $row["TPLANTEL"];$TIPOSIN = $row["TIPOSIN"];$MUTUAL = $row["MUTUAL"];$FACORE = $row["FACORE"];
$CEDULAIMSS = $row["CEDULAIMSS"];$REGIMENPENSIONARIO = $row["REGIMENPENSIONARIO"];
if($ZONA == "" or $ZONA == "UNI")
{
$ZONA = 1;
}
$P_01   = ($P_01F +$P_01A + $P_01B +$P_01C + $P_01D + $P_01E);
echo "<br>";
echo "salariosinplan".$P_01;
$P_01dobleplaza   = ($P_01Fdobleplaza +$P_01Adobleplaza + $P_01Bdobleplaza +$P_01Cdobleplaza + $P_01Ddobleplaza + $P_01Edobleplaza);
if($P_01 < $unsalarioa)
{
$P_01CP = $P_01;
$P_01CPdobleplaza = $P_01dobleplaza;
$P_18CP = round($P_18,2);
$P_19CP = round($P_19,2);
///echo "<br>";
///echo "el salario no se divide entre el factor por ser menor a un salario";
///echo "<br>";
}
if($P_01 > $unsalarioa)
{
///echo "<br>";
///echo "el salario  se divide entre el factor por ser mayor a un salario".$P_01;
///echo "<br>";
$dividirentrefactor = $P_01/$factor;
$sedivideentrefactor = 1;
$dividirentrefactordobleplaza = $P_01dobleplaza/$factor;
$P_01F = $P_01F/$factor;
$P_01A = $P_01A/$factor;
$P_01B = $P_01B/$factor;
$P_01C = $P_01C/$factor;
$P_01D = $P_01D/$factor;
$P_01E = $P_01E/$factor;
$P_18CP = round($P_18/$factor,2);
$P_19CP = round($P_19/$factor,2);
$P_01Fmasdeunaplaza = $P_01Fdobleplaza/$factor;
$P_01Amasdeunaplaza = $P_01Adobleplaza/$factor;
$P_01Bmasdeunaplaza = $P_01Bdobleplaza/$factor;
$P_01Cmasdeunaplaza = $P_01Cdobleplaza/$factor;
$P_01Dmasdeunaplaza = $P_01Ddobleplaza/$factor;
$P_01Emasdeunaplaza = $P_01Edobleplaza/$factor;
$P_18CPmasdeunaplaza = round($P_18dobleplaza/$factor,2);
$P_19CPmasdeunaplaza = round($P_19dobleplaza/$factor,2);
if($dividirentrefactor < $unsalarioa)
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
}
}
$P_01CP = round($P_01CP,2);
//$P_18CP = round($P_18/$factor,2);
//$P_19CP = round($P_19/$factor,2);
echo "<br>";
echo "salarioconplan".$P_01CP;
echo "<br>";
echo "p18".$P_18CP;
echo "<br>";
echo "p19".$P_19CP;
echo "<br>";
echo "p03".$P_03;
$sumapercepcionesCP = $P_01CP+$P_03+$P_18CP+$P_19CP;
echo "<br>";
echo "percepcionesconplan".$sumapercepcionesCP;
$sumapercepcionestemporal = $P_01CP+$P_18CP+$P_19CP;
$sumapercepcionestemporalmensual = round(($sumapercepcionestemporal * 2),2);
echo "<br>";
echo "datosparaisrtemporal".$sumapercepcionestemporalmensual;
///		echo "<br>";
///		echo "<b>"."suma de percepciones para calculo de isr  ".$sumapercepcionestemporalmensual."</b>";
///		echo "<br>";
$isrtabla = mysql_query("SELECT round(($sumapercepcionestemporalmensual - LimiteInferior)*((PorCientoParaAplicarse)/100),2)+cuotafija as calculo 
FROM isr where $sumapercepcionestemporalmensual  between Limiteinferior and Limitesuperior ");
while($rowisrtabla = mysql_fetch_array($isrtabla)) 
{ 
$P_01CPMensualMenosLimiteInferiortemporal = $rowisrtabla["calculo"];
}
///echo "P_01CPMensualMenosLimiteInferiortemporal:".$P_01CPMensualMenosLimiteInferiortemporal;
///echo "<br>";
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$subsidiotabla = mysql_query("SELECT round(($P_01CPMensualMenosLimiteInferiortemporal - subsidio)/2,2) as calculosubsidiouno
FROM subsidio where $sumapercepcionestemporalmensual  between desde and hasta ");
while($rowsubsidiotabla = mysql_fetch_array($subsidiotabla)) 
{ 
$ISRQuincenalTemporal = $rowsubsidiotabla["calculosubsidiouno"];
}
//////////////////////////////////////////////
$ISRQuincenalTemporal = round($ISRQuincenalTemporal,2);
echo "<br>";
echo "ISRTemporal".$ISRQuincenalTemporal;
if($ISRQuincenalTemporal < 0)
{
$ISRQuincenalValorAbsolutoTemporalSubsidio = abs($ISRQuincenalTemporal);
}
else
{
$ISRQuincenalValorAbsolutoTemporalISR = abs($ISRQuincenalTemporal);
}
echo "<br>";
echo "Subsidio".$ISRQuincenalValorAbsolutoTemporalSubsidio;
echo "<br>";
echo "ISR".$ISRQuincenalValorAbsolutoTemporalISR;
$sumapercepcionesSP = $P_01+$P_03+$P_18+$P_19;
$sumapercepcionessincalculoSP = $P_02+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_14+$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_31+$P_32+$P_33+$P_34+$P_MC+$P_PG+$P_PE+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47;
if($ISRQuincenalTemporal < 0)
{
$sumapercepcionessincalculoCP = $P_02+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_31+
$P_32+$P_33+$P_34+$P_MC+$P_PG+$P_PE+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+$ISRQuincenalValorAbsolutoTemporalSubsidio;
}
else
{
$sumapercepcionessincalculoCP = $P_02+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_32+$P_33+$P_34+$P_MC+$P_PG+$P_PE+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47;
}
$sumapercepcionesCPmascomplemento = $sumapercepcionesCP + $sumapercepcionessincalculoCP;
echo "<br>";
echo "sumapercepciones".$sumapercepcionesCPmascomplemento;
echo "<br>";
echo "sumapercepcionessincalculo".$sumapercepcionessincalculoCP;
echo "<br>";
echo "sumapercepcionesconcalculo".$sumapercepcionesCP;
$sumapercepcionesSPmascomplemento = $sumapercepcionesSP + $sumapercepcionessincalculoSP;
///////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////CALCULO DE DEDUCCIONES////////////////////////////////////////////////////////
$baseSP = $P_01 + $P_03;
if($baseSP > $diezsalarios)
{
$baseSP = $diezsalarios;
}
//$P_03CPparacalculoissste = $P_03/$factor;
$baseCP = $P_01CP + $P_03;
if($baseCP < $unsalarioissste)
{
$baseCP = $unsalarioissste;	
}
if($baseCP > $diezsalarios)
{
$baseCP = $diezsalarios;
}
///////////se utiliza para sumas las deducciones sin plan
$D_03Calculo = $D_03;
$D_04Calculo = $D_04;
$D_21Calculo = $D_21;
$D_22Calculo = $D_22;
$D_23Calculo = $D_23;
////////////////////////////////////////////////
$D_03CalculoCP = round($baseCP * $d03porcentaje,2);
$D_04CalculoCP = round($baseCP * $d04porcentaje,2);
$D_21CalculoCP = round($baseCP * $d21porcentaje,2);
$D_22CalculoCP = round($baseCP * $d22porcentaje,2);
$D_23CalculoCP = round($baseCP * $d23porcentaje,2);

echo "<br>";
echo "D_03CalculoCP".$D_03CalculoCP;
echo "<br>";
echo "D_04CalculoCP".$D_04CalculoCP;
echo "<br>";
echo "D_21CalculoCP".$D_21CalculoCP;
echo "<br>";
echo "D_22CalculoCP".$D_22CalculoCP;
echo "<br>";
echo "D_23CalculoCP".$D_23CalculoCP;
echo "<br>";

/////////////////////////////////////////CONDICIONES ANTERIORES//////////////////
$sumadeduccionesSP = $D_01+$D_03Calculo+$D_04Calculo+$D_21Calculo+$D_22Calculo+$D_23Calculo;
$sumadeduccionessincalculoSP =$D_10+$D_CB+$D_02+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+
$D_20+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46+ $D_47 + $D_48 + $D_49 + $D_50;
if($ISRQuincenalTemporal <= 0)
{
$sumadeduccionessincalculoCP =$D_10+$D_CB+$D_02+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+
$D_20+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46+ $D_47+ $D_48 + $D_49 + $D_50;
///echo "<b><h1>"."este es el primero"."</b></h1>";
}
if($ISRQuincenalTemporal > 0)
{
$sumadeduccionessincalculoCP =$D_10+$D_CB+$D_02+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+
$D_20+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$ISRQuincenalValorAbsolutoTemporalISR+$D_43+$D_44+$D_45+$D_46+ $D_47+ $D_48 + $D_49 + $D_50;
///echo "<b><h1>"."este es el segundo"."</b></h1>";
}
$sumadeduccionesCP = $D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP;
$sumadeduccionesSPCompleto = $sumadeduccionessincalculoSP + $sumadeduccionesSP;
$sumadeduccionesCPCompleto = $sumadeduccionessincalculoCP + $sumadeduccionesCP;
echo "<br>";
echo "sumadeducccionesCP".$sumadeduccionesCPCompleto;
$netoSP = $sumapercepcionesSPmascomplemento - $sumadeduccionesSPCompleto;
if($numerodeplazas > 1)
{
$netoSP = $netodesdetabla;
}	
$netoCP = $sumapercepcionesCPmascomplemento - $sumadeduccionesCPCompleto;
$DiferenciaEnNetosCPySP = $netoSP - $netoCP;
echo "<br>";
echo "netoSP".$netoSP;
echo "<br>";
echo "netoCP".$netoCP;
echo "<br>";
echo "DiferenciaEnNetosCPySP".$DiferenciaEnNetosCPySP;
$ISRQuincenalValorAbsoluto = abs($ISRQuincenal);
//$Fec_Ingreso = date("y-m-d", $FECHAOLD); 
$dia = substr($FECHAOLD,0,2);
$mes = substr($FECHAOLD,3,2);
$ano = substr($FECHAOLD,6,4);
$fec_ingreso = $ano."/".$mes."/".$dia;
$sumaisrmasdeducciones = $ISRQuincenalTemporal+ $deduccionesdesdetablap;
$sumapercepcionesmasprevision = $sumapercepcionesCPmascomplemento + $DiferenciaEnNetosCPySP;
$sietesalarioscalculo = $sietesalariosa;
$unsalariocalculo = $unsalarioa;
echo "<br>";
echo "sumapercepcionesCPmascomplemento".$sumapercepcionesCPmascomplemento;
echo "<br>";
echo "sumapercepcionesmasprevisionqqqq".$sumapercepcionesmasprevision;
if(($sumapercepcionesmasprevision)< $sietesalarioscalculo)
{
///echo "<br>";
///echo "<b>"."si es menor a siete salarios la previson exenta es la diferencia en netos"."</b>";
///echo "<br>";
$P_PECP = $DiferenciaEnNetosCPySP;	
$P_PGCP = 0;
$previsiontotalestaexenta = 1;
$previsiontotalexenta = $P_PECP;
}
else
{
///echo "<br>";
///echo "<b>"."si es mayor a siete salarios la previson exenta es un salario minimo"."</b>";
///echo "<br>";
$salarioporfactor = $unsalariocalculo*$factor2;
echo "<br>";
echo "unsalariocalculo777".$unsalariocalculo;
echo "<br>";
echo "factor2".$factor2;
$P_PECP = round($salarioporfactor,2);
$P_PGCP = round($DiferenciaEnNetosCPySP - $salarioporfactor,2);
echo "<br>";
echo "P_PECP8080".$P_PECP;
echo "<br>";
echo "P_PGCP".$P_PGCP;

if($unsalariocalculo > $DiferenciaEnNetosCPySP)
{
$P_PECP = $DiferenciaEnNetosCPySP;	
$P_PGCP = 0;
//   $previsiontotalestaexenta = 1;
$previsiontotalexenta = $P_PECP;
echo "<br>";
echo "previsiontotalexenta8080".$previsiontotalexenta;

}
$sumapercepcionesmasprevisionexenta = $sumapercepcionesCPmascomplemento + $P_PECP;
echo "<br>";
echo "sumapercepcionesmasprevisionexenta8090".$sumapercepcionesmasprevisionexenta;
//$previsiontotalestaexenta = 1;
$previsiontotalexenta = $P_PECP;
echo "<br>";
echo "previsiontotalexenta7070".$previsiontotalexenta;


echo "<br>";
echo "sumapercepcionesmasprevisionexentaestaaqui".$sumapercepcionesmasprevisionexenta;
echo "<br>";
echo "sietesalarioscalculo1111".$sietesalarioscalculo;
///echo "<br>";
///echo "<b>"."la suma de las percepciones mas la prevision exenta es:  ".$sumapercepcionesmasprevisionexenta."</b>";
///echo "<br>";
if($sumapercepcionesmasprevisionexenta < $sietesalarioscalculo )
{

echo "<br>";
echo "sumapercepcionesmasprevisionexentaestaaquicul".$sumapercepcionesmasprevisionexenta;
echo "<br>";
echo "sietesalarioscalculo2222".$sietesalarioscalculo;
///echo "<br>";
///echo "<b>"."la suma de las percepciones mas la prevision exenta es menor a siete salarios:"."</b>";
///echo "<br>";
echo "<br>";
echo "sumapercepcionesCPmascomplemento555".$sumapercepcionesCPmascomplemento;
$P_PECP = $sietesalarioscalculo - $sumapercepcionesCPmascomplemento;
$P_PGCP = round($DiferenciaEnNetosCPySP - $P_PECP,2);
//$previsiontotalestaexenta = 1;
$previsiontotalexenta = $P_PECP;
}
}
echo "<br>"."previson exenta".$P_PECP."<br>";
echo "<br>";
echo "previson gravadaaqui".$P_PGCP."<br>";
$P_01CPMensual = ($P_01CP+$P_18CP+$P_19CP+$P_PGCP) * 2;

echo "<br>";
echo "segundoIsr".$P_01CPMensual."<br>";
///echo "<br>";
///echo "monto para calcular isr:  ".$P_01CPMensual;
///echo "<br>";
////////comparar el salario con las tablas isr///////////////////////////
///echo "mensual:".$P_01CPMensual;
///echo "<br>";
$isrtabla2 = mysql_query("SELECT round(($P_01CPMensual - LimiteInferior)*((PorCientoParaAplicarse)/100),2)+cuotafija as calculo 
FROM isr where $P_01CPMensual  between Limiteinferior and Limitesuperior ");
while($rowisrtabla2 = mysql_fetch_array($isrtabla2)) 
{ 
$P_01CPMensualMenosLimiteInferior = $rowisrtabla2["calculo"];
}
///echo "P_01CPMensualMenosLimiteInferior:".$P_01CPMensualMenosLimiteInferior;
///echo "<br>";
///////////////////Termina Comparacion Tablas ISR/////////////////////////////////////
$P_01CPMensualMenosLimiteInferior = round($P_01CPMensualMenosLimiteInferior,2);
///////////////////Comienza Comparación Tablas Subsidio al empleo////////////////////////
$subsidiotabla2 = mysql_query("SELECT round(($P_01CPMensualMenosLimiteInferior - subsidio)/2,2) as calculosubsidio 
FROM subsidio where $P_01CPMensual  between desde and hasta ");
while($rowsubsidiotabla2 = mysql_fetch_array($subsidiotabla2)) 
{ 
$ISRQuincenal = $rowsubsidiotabla2["calculosubsidio"];
}
///echo "ISRQuincenal:".$ISRQuincenal;
///echo "<br>";
$ISRQuincenal = round($ISRQuincenal,2);
echo "<br>";
echo "ISR(".$ISRQuincenal.")-------";
///echo "<br>";
///echo "este es el p01:  ".$P_01CP;
if ($ISRQuincenal > 0)
{
if($numerodeplazas > 1)
{
$P_01CPdobleplaza = round($P_01CPdobleplaza,2);
$sumapercepcionesCPfinal = $P_01CPdobleplaza+$P_03dobleplaza+$P_18CPmasdeunaplaza +$P_19CPmasdeunaplaza;  
}
else
{			
$sumapercepcionesCPfinal = $P_01CP+$P_03+$P_18CP+$P_19CP;
}					
$sumapercepcionessincalculoCPfinal = $P_02+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_32+$P_33+$P_34+$P_MC+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47;
$sumapercepcionesCPmascomplementofinal = $sumapercepcionesCPfinal + $sumapercepcionessincalculoCPfinal;
$previsionexentafinalpercepciones = round($sumapercepcionesCPmascomplementofinal + $P_PGCP,2);
$sumadeduccionessincalculoCPfinal= $D_10 + $D_CB + $D_02 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15
+ $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32
+ $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42 + $D_01A+ $ISRQuincenal+$D_43+$D_44+$D_45+$D_46+ $D_47+ $D_48 + $D_49 + $D_50;
$sumadeduccionesCPfinal = $D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP;
$previsionexentafinaldeducciones = $sumadeduccionessincalculoCPfinal +  $sumadeduccionesCPfinal;
$netofinal = $previsionexentafinalpercepciones - $previsionexentafinaldeducciones;
echo "<br>";
echo "previsionexentafinalpercepciones(".$previsionexentafinalpercepciones.")-------";
echo "<br>";
echo "NetoFinal1(".$netofinal.")-------";
$previsiontotalexenta = $netoSP - $netofinal;
echo "<br>";
echo "previsiontotalexenta1(".$previsiontotalexenta.")-------";
if($previsiontotalexenta < 0)
{
$previsiontotalexenta = abs($previsiontotalexenta);
if($P_PGCP > 0)
{						 
$P_PGCP = $P_PGCP - $previsiontotalexenta;					
$previsiontotalexenta = 0;
}
if($P_PGCP <= 0)
{
$subsidio = $subsidio - $previsiontotalexenta; 
$previsiontotalexenta = 0;
}
}
echo "<br>";
echo "previsiontotalexenta2(".$previsiontotalexenta.")-------";


}
if ($ISRQuincenal < 0 )
{
$subsidio = abs($ISRQuincenal);
echo "<br>";
echo "subsidio(".$subsidio.")-------";
if($numerodeplazas > 1)
{
$P_01CPdobleplaza = round($P_01CPdobleplaza,2);
$sumapercepcionesCPfinal = $P_01CPdobleplaza+$P_03dobleplaza+$P_18CPmasdeunaplaza +$P_19CPmasdeunaplaza;  
echo "<br>";
echo "P_01CPdobleplaza(".$P_01CPdobleplaza.")-------";
echo "<br>";
echo "P_03dobleplaza(".$P_03dobleplaza.")-------";
echo "<br>";
echo "P_18CPmasdeunaplaza(".$P_18CPmasdeunaplaza.")-------";
echo "<br>";
echo "P_19CPmasdeunaplaza(".$P_19CPmasdeunaplaza.")-------";
echo "<br>";
echo "sumapercepcionesfinal(".$sumapercepcionesCPfinal.")-------";
}
else
{
$sumapercepcionesCPfinal = $P_01CP+$P_03+$P_18CP+$P_19CP;
echo "<br>";
echo "sumapercepcionesfinal(".$sumapercepcionesCPfinal.")-------";
}
$sumapercepcionessincalculoCPfinal = $subsidio+$P_02+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+    
$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_32+$P_33+$P_34+$P_MC+$P_36+$P_37+$P_35+$P_38+$P_39
+$P_40+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47;
echo "<br>";
echo "sumapercepcionessincalculoCPfinal(".$sumapercepcionessincalculoCPfinal.")-------";

$sumapercepcionesCPmascomplementofinal = $sumapercepcionesCPfinal + $sumapercepcionessincalculoCPfinal;
echo "<br>";
echo "sumapercepcionesCPmascomplementofinal(".$sumapercepcionesCPmascomplementofinal.")-------";

$previsionexentafinalpercepciones = $sumapercepcionesCPmascomplementofinal + $P_PGCP ;
///echo "<br>";
///echo  "<b>"."suma de percepciones prevision exenta final D:   "."$previsionexentafinalpercepciones"."</b>";
///echo "<br>";
$sumadeduccionessincalculoCPfinal = $D_10 + $D_CB + $D_02 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + 
$D_13 + $D_14 + $D_15 + $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 
+ $D_31 + $D_32+ $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42 + $D_01A+$D_43+$D_44+$D_45+$D_46+ $D_47+ $D_48 + $D_49 + $D_50;
$sumadeduccionesCPfinal = $D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP;
$previsionexentafinaldeducciones = $sumadeduccionessincalculoCPfinal +  $sumadeduccionesCPfinal;
$netofinal = $previsionexentafinalpercepciones - $previsionexentafinaldeducciones;
echo "<br>";
echo "previsionexentafinaldeducciones(".$previsionexentafinaldeducciones.")-------";
///echo "<br>";
///echo  "<b>"."suma de deducciones prevision exenta final D:   "."$previsionexentafinaldeducciones"."</b>";
///echo "<br>";
echo "<br>";
echo "NetoFinal2(".$netofinal.")-------";

///echo "<br>";
///echo "neto final prevision exenta final CP:   "."$netofinal";
///echo "<br>";
$previsiontotalexenta = $netoSP - $netofinal;
echo "<br>";
echo "netoSP(".$netoSP.")-------";
echo "<br>";
echo "netofinal(".$netofinal.")-------";

echo "<br>";
echo "previsiontotalexenta(".$previsiontotalexenta.")-------";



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
$subsidio = $subsidio - $previsiontotalexenta; 
$previsiontotalexenta = 0;
///echo "<br>";
///echo "nuevo subsidio".$subsidio;
///echo "<br>";
if ($subsidio < 0)
{
$subsidio =  $subsidio + $previsiontotalestaexentasubsidio;
}	   
}
///echo "previsiontotalexenta:  ".$previsiontotalexenta;
$comparanetosfinales = ($netofinal + $previsiontotalexenta)- $netoSP;
echo "compara netos finales:  ".$comparanetosfinales;
//if()
}	
}

echo "<br>";
echo "previsiontotalexenta3(".$previsiontotalexenta.")-------";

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

///////////////////////DE AQUI EN ADELANTE///////////////////////////
////////////////////////////////////////ACTUALIZAR

echo "<br>";
echo "previsiontotalexenta777(".$previsiontotalexenta.")-------";

///echo "<br>";
///echo "se divide entre factor valor: ".$sedivideentrefactor;
///echo "<br>";
if($numerodeplazas > 1 and $empleado <> $empleadoisrdatos )
{
///echo "<br>";
///echo "numero de plazas: ".$numerodeplazas;
///echo "<br>";
///echo "el numero es diferente";
///echo "<br>";
	$subsidio = 0;
	$P_19CP = round($P_19dobleplaza/$factor,2);
	echo "<br>";
    echo "P_19CP666(".$P_19CP.")-------";
    echo "<br>";
    echo "P_19dobleplaza(".$P_19dobleplaza.")-------";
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
		{$P_18 = 0;}
		else
		{
		$P_18 = $P_18CP;}
		$P_19 = $P_19CP;
		$P_01A = round($P_01A,2);
		$P_01C = round($P_01C,2);	
		$P_01B = round($P_01B,2);	
		$P_01D = round($P_01D,2);	
		$P_01E = round($P_01E,2);
		$subsidio = round($subsidio,2);	


echo "<br>";
echo "previsiontotalexenta666(".$previsiontotalexenta.")-------";

$netoshojaicpequilibrar = ($P_01F+$P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$subsidio+$P_15+$P_16+$P_17+
$P_18+$P_19CP+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_31+$P_32+$P_33+$P_PGCP+$previsiontotalexenta+
$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47) -
($D_01+$D_10+$D_CB+$D_02+$D_03CalculoCP+$D_04CalculoCP+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17
+$D_18+$D_19+$D_20+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34
+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46 + $D_47 + $D_48 + $D_49 + $D_50);
$netoshojaicpequilibrar = round($netoshojaicpequilibrar,2);
echo "<br>";
echo "netoshojaicpequilibrar111(".$netoshojaicpequilibrar.")-------";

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
//echo "empleadoD_01:".$empleado;
//echo "<br>";
//echo "$diferenciaennetosprueba";
//echo "<br>";
echo "<br>";
echo "previsiontotalexenta44(".$previsiontotalexenta.")-------";

$import="INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24, D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, P_47, D_39, D_40, D_41,D_42,D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,numeroquincena)
values('$RFC','$empleado','$periodo','$clavemvto','$P_01F','$P_02','$P_03','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
'$P_13','$subsidio','$P_15','$P_16','$P_17','$P_18','$P_19CP','$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30',
'$D_01','$D_10','$P_DI','$P_C1','$P_C2','$P_31','$P_32','$P_33','$D_CB','$D_02','$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06',
'$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP',
'$D_23CalculoCP','$D_24','$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31'
,'$P_35','$P_38','$P_39','$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37','$P_01A','$P_01B','$P_01C','$P_01D','$P_01E','$P_34','$D_38',
'$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A','$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49','$D_50','$TIPO','$QUINCENA',
'$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO','$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$fec_ingreso','$TIPOPER',
'$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS','$REGIMENPENSIONARIO','$quincena')";
}
///echo "<br>";
///echo "subsidio:  "."$subsidio";
///echo "<br>";
///echo "P1888999:  "."$P_18CP";
///echo "<br>";
if($ISRQuincenal >= 0)
{
$P_14 = 0;	
///echo "<br>";
///echo "se divide entre factor valor: ".$sedivideentrefactor;
///echo "<br>";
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
$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47) -

($ISRQuincenal+$D_10+$D_CB+$D_02+$D_03CalculoCP+$D_04CalculoCP+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17
+$D_18+$D_19+$D_20+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34
+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46+ $D_47+ $D_48 + $D_49 + $D_50);
$netoshojaicpequilibrar = round($netoshojaicpequilibrar,2);
$percepcionesequilibrar = $P_01F+$P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_14+$P_15+$P_16+$P_17+
$P_18+$P_19CP+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30+$P_31+$P_32+$P_33+$P_PGCP+$previsiontotalexenta+
$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47;
echo "<br>";
echo "percepcionesequilibrar(".$percepcionesequilibrar.")-------";
echo "<br>";
echo "netoshojaicpequilibrar111(".$netoshojaicpequilibrar.")-------";
echo "<br>";
echo "netodesdetabla(".$netodesdetabla.")-------";
$diferenciaennetosprueba = round($netodesdetabla -$netoshojaicpequilibrar,2);
echo "<br>";
echo "diferenciaennetospruebasss(".$diferenciaennetosprueba.")-------";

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
echo "<br>";
echo "previsiontotalexentafinal(".$previsiontotalexenta.")-------";

//echo "empleadop_14:".$empleado;
//echo "<br>";
//echo "$diferenciaennetosprueba";
//echo "<br>";
$import="INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24, D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,numeroquincena)
values('$RFC','$empleado','$periodo','$clavemvto','$P_01F','$P_02','$P_03','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
'$P_13','$P_14','$P_15','$P_16','$P_17','$P_18','$P_19CP','$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30','$ISRQuincenal','$D_10','$P_DI','$P_C1','$P_C2','$P_31','$P_32','$P_33','$D_CB','$D_02','$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06',
'$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP',
'$D_23CalculoCP','$D_24','$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31','$P_35','$P_38','$P_39',
'$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37','$P_01A','$P_01B','$P_01C','$P_01D','$P_01E','$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A','$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49',$D_50,'$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO','$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$fec_ingreso','$TIPOPER',
'$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS','$REGIMENPENSIONARIO','$quincena')";
}
//mysql_query($import) or die(mysql_error());
//////////////////////////////////////////
////////////////////////////////////////////////////////////////////
//$hora= date ("h:i:s");
//echo "la hora de finalizacion es".$hora;
}
$borrarnomina = "Delete from hojaicp where numeroquincena = '$quincena' and empleado in (select Numero_Empleado from jubilados)";
$insertarnomina = "INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, 
P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, 
P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, 
D_21, D_22, D_23, D_24, D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, 
P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,
D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, 
SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,numeroquincena)
SELECT RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, P_15, P_16, P_17, 
P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, 
D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24, D_25, D_26, D_27, D_28, 
P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, 
D_38, P_41, P_42, P_43, P_44, P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, 
AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO,
numeroquincena FROM hojai where numeroquincena = '$quincena' and empleado in (select Numero_Empleado from jubilados)";
//mysql_query($borrarnomina) or die(mysql_error());
//mysql_query($insertarnomina) or die(mysql_error());
//print "<center><b>Nota Tecnica Generada Correctamente</b></center>";
ncurses_clear(); 
?>	