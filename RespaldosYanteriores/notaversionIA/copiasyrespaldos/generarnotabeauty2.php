<?php
session_start();
error_reporting(0);
set_time_limit(0);

$numero   = $_POST["numero"];
$anual    = $_POST["anual"];
$quincena = $anual . $numero;

$link = mysql_connect("localhost", "root", "");
mysql_select_db("notatecnica");


//$isrdatos = mysql_query("SELECT * FROM  salariominimo where ano = '$anual' ");
$isrdatos = mysql_query("SELECT * FROM  salariominimo where ano = 2015 ");
while ($rowisr = mysql_fetch_array($isrdatos)) {
    
    $ano          = $rowisr["ano"];
    $salariozonaa = $rowisr["zonaa"];
    $salariozonab = $rowisr["zonab"];
    $salariozonac = $rowisr["zonac"];
    echo "<br>";
    echo "Salario minimo Zonaa: " . $salariozonaa;
    echo "<br>";
    echo "Salario minimo Zonab: " . $salariozonab;
    echo "<br>";
    echo " Salario minimo Zonac: " . $salariozonac;
    echo "<br>";
}

$issstedatos = mysql_query("SELECT * FROM  issste ");
while ($rowissste = mysql_fetch_array($issstedatos)) {
    $d03porcentaje = $rowissste["d03"];
    $d04porcentaje = $rowissste["d04"];
    $d21porcentaje = $rowissste["d21"];
    $d22porcentaje = $rowissste["d22"];
    $d23porcentaje = $rowissste["d23"];
    $factor        = $rowissste["factor"];
    $factor2       = $rowissste["factor2"];
    
    
    echo "<br>";
    echo "d03porcentaje " . $d03porcentaje;
    echo "<br>";
    echo "d04porcentaje: " . $d04porcentaje;
    echo "<br>";
    echo "d21porcentaje" . $d21porcentaje;
    echo "<br>";
    echo "d22porcentaje" . $d22porcentaje;
    echo "<br>";
    echo "d23porcentaje" . $d23porcentaje;
    echo "<br>";
    echo "factor" . $factor;
    echo "<br>";
    echo "factor2" . $factor2;
    echo "<br>";
}


$sietesalariosa = (($salariozonaa * 7) * 15);
$sietesalariosb = (($salariozonab * 7) * 15);
$sietesalariosc = (($salariozonac * 7) * 15);


echo "<br>";
echo "sietesalariosa " . $sietesalariosa;
echo "<br>";
echo "sietesalariosb: " . $sietesalariosb;
echo "<br>";
echo "sietesalariosc" . $sietesalariosc;
echo "<br>";


$unsalarioa = (($salariozonaa * 1) * 15);
$unsalariob = (($salariozonab * 1) * 15);
$unsalarioc = (($salariozonac * 1) * 15);


echo "<br>";
echo "unsalarioa " . $unsalarioa;
echo "<br>";
echo "unsalariob: " . $unsalariob;
echo "<br>";
echo "unsalarioc" . $unsalarioc;
echo "<br>";
$diezsalarios = ($unsalarioa * 10);

//////////////////////
////////////////////
/////////////////////
$queryestadisticasprueba = mysql_query("SELECT * FROM  hojaicp_prueba where rfc = 'CIJL-621018' order by empleado");
//$queryestadisticasprueba = mysql_query("SELECT * FROM  hojaicp_prueba order by empleado");

while ($row = mysql_fetch_array($queryestadisticasprueba)) {
    
    $RFCp       = $row["RFC"];
    $empleadop  = $row["empleado"];
    $periodop   = $row["periodo"];
    $clavemvtop = $row["clavemvto"];
    
    $P_01Fp = $row["P_01"];
    $P_02p  = $row["P_02"];
    $P_03p  = $row["P_03"];
    $P_04p  = $row["P_04"];
    $P_05p  = $row["P_05"];
    $P_06p  = $row["P_06"];
    $P_07p  = $row["P_07"];
    $P_08p  = $row["P_08"];
    $P_09p  = $row["P_09"];
    $P_10p  = $row["P_10"];
    $P_11p  = $row["P_11"];
    $P_12p  = $row["P_12"];
    $P_13p  = $row["P_13"];
    $P_14p  = $row["P_14"];
    $P_15p  = $row["P_15"];
    $P_16p  = $row["P_16"];
    $P_17p  = $row["P_17"];
    $P_18p  = $row["P_18"];
    $P_19p  = $row["P_19"];
    $P_20p  = $row["P_20"];
    $P_21p  = $row["P_21"];
    $P_22p  = $row["P_22"];
    $P_23p  = $row["P_23"];
    $P_24p  = $row["P_24"];
    $P_25p  = $row["P_25"];
    $P_26p  = $row["P_26"];
    $P_27p  = $row["P_27"];
    $P_28p  = $row["P_28"];
    $P_29p  = $row["P_29"];
    $P_30p  = $row["P_30"];
    
    $D_01p = $row["D_01"];
    $D_10p = $row["D_10"];
    
    
    
    $P_DIp = $row["P_DI"];
    $P_C1p = $row["P_C1"];
    $P_C2p = $row["P_C2"];
    $P_31p = $row["P_31"];
    $P_32p = $row["P_32"];
    $P_33p = $row["P_33"];
    $D_CBp = $row["D_CB"];
    $D_02p = $row["D_02"];
    $D_03p = $row["D_03"];
    $D_04p = $row["D_04"];
    $D_05p = $row["D_05"];
    $D_06p = $row["D_06"];
    $D_07p = $row["D_07"];
    $D_08p = $row["D_08"];
    $D_09p = $row["D_09"];
    
    $D_11p = $row["D_11"];
    $D_12p = $row["D_12"];
    $D_13p = $row["D_13"];
    $D_14p = $row["D_14"];
    $D_15p = $row["D_15"];
    $D_16p = $row["D_16"];
    $D_17p = $row["D_17"];
    $D_18p = $row["D_18"];
    $D_19p = $row["D_19"];
    $D_20p = $row["D_20"];
    $D_21p = $row["D_21"];
    $D_22p = $row["D_22"];
    $D_23p = $row["D_23"];
    $D_24p = $row["D_24"];
    $D_25p = $row["D_25"];
    $D_26p = $row["D_26"];
    $D_27p = $row["D_27"];
    $D_28p = $row["D_28"];
    
    
    
    $P_MCp  = $row["P_MC"];
    $P_PGp  = $row["P_PG"];
    $P_PEp  = $row["P_PE"];
    $P_36p  = $row["P_36"];
    $D_29p  = $row["D_29"];
    $P_37p  = $row["P_37"];
    $D_30p  = $row["D_30"];
    $D_31p  = $row["D_31"];
    $P_35p  = $row["P_35"];
    $P_38p  = $row["P_38"];
    $P_39p  = $row["P_39"];
    $D_32p  = $row["D_32"];
    $D_33p  = $row["D_33"];
    $D_34p  = $row["D_34"];
    $D_35p  = $row["D_35"];
    $P_40p  = $row["P_40"];
    $D_36p  = $row["D_36"];
    $D_37p  = $row["D_37"];
    $P_01Ap = $row["P_01A"];
    $P_01Bp = $row["P_01B"];
    $P_01Cp = $row["P_01C"];
    $P_01Dp = $row["P_01D"];
    $P_01Ep = $row["P_01E"];
    $P_34p  = $row["P_34"];
    $D_38p  = $row["D_38"];
    $P_41p  = $row["P_41"];
    $P_42p  = $row["P_42"];
    $P_43p  = $row["P_43"];
    $P_44p  = $row["P_44"];
    $P_45p  = $row["P_45"];
    $P_46p  = $row["P_46"];
    $P_47p  = $row["P_47"];
    $D_39p  = $row["D_39"];
    $D_40p  = $row["D_40"];
    $D_41p  = $row["D_41"];
    $D_42p  = $row["D_42"];
    $D_01Ap = $row["D_01A"];
    
    $percepcionesdesdetablap = $P_01Fp + $P_02p + $P_03p + $P_04p + $P_05p + $P_06p + $P_07p + $P_08p + $P_09p + $P_10p + $P_11p + $P_12p + $P_13p + $P_15p + $P_16p + $P_17p + $P_18p + $P_19p + $P_20p + $P_21p + $P_22p + $P_23p + $P_24p + $P_25p + $P_26p + $P_27p + $P_28p + $P_29p + $P_30p + $P_DIp + $P_C1p + $P_C2p + $P_31p + $P_32p + $P_33p + $P_MCp + $P_36p + $P_37p + $P_35p + $P_38p + $P_39p + $P_40p + $P_01Ap + $P_01Bp + $P_01Cp + $P_01Dp + $P_01Ep + $P_34p + $P_41p + $P_42p + $P_43p + $P_44p + $P_45p + $P_46p + $P_47p;
    
    $deduccionesdesdetablap = $D_10p + $D_CBp + $D_02p + $D_03p + $D_04p + $D_05p + $D_06p + $D_07p + $D_08p + $D_09p + $D_11p + $D_12p + $D_13p + $D_14p + $D_15p + $D_16p + $D_17p + $D_18p + $D_19p + $D_20p + $D_21p + $D_22p + $D_23p + $D_24p + $D_25p + $D_26p + $D_27p + $D_28p + $D_29p + $D_30p + $D_31p + $D_32p + $D_33p + $D_34p + $D_35p + $D_36p + $D_37p + $D_38p + $D_39p + $D_40p + $D_41p + $D_42p + $D_01Ap;
    
    $netodesdetablap = $percepcionesdesdetablap - $deduccionesdesdetablap;
    
    $TIPOp     = $row["TIPO"];
    $QUINCENAp = $row["QUINCENA"];
    $LAPSOp    = $row["LAPSO"];
    $PLANTELp  = $row["PLANTEL"];
    $NOPUESTOp = $row["NOPUESTO"];
    $LEIDOp    = $row["LEIDO"];
    $AP_PATp   = $row["AP_PAT"];
    $AP_MATp   = $row["AP_MAT"];
    
    $NOMBREp             = $row["NOMBRE"];
    $CATEGORIAp          = $row["CATEGORIA"];
    $HORASp              = $row["HORAS"];
    $NIVELp              = $row["NIVEL"];
    $FECHAOLDp           = $row["FECHAOLD"];
    $TIPOPERp            = $row["TIPOPER"];
    $ZONAp               = $row["ZONA"];
    $SEMESTREp           = $row["SEMESTRE"];
    $TPLANTELp           = $row["TPLANTEL"];
    $TIPOSINp            = $row["TIPOSIN"];
    $MUTUALp             = $row["MUTUAL"];
    $FACOREp             = $row["FACORE"];
    $CEDULAIMSSp         = $row["CEDULAIMSS"];
    $REGIMENPENSIONARIOp = $row["REGIMENPENSIONARIO"];
}




///control de hoja
$queryestadisticas = mysql_query("SELECT * FROM  hojai  order by rfc");
/*$queryestadisticas = mysql_query("SELECT * FROM  hojai where rfc in ('MACL-720321',
'GAMF-640129',
'RACC-560311',
'VIHO-690429',
'MORM-670529',
'LAAG-650525',
'SUPN-730812',
'GAMF-640129') order by rfc");*/
while ($row = mysql_fetch_array($queryestadisticas)) {
    $numerodeplazas = 0;
    $RFC            = $row["RFC"];
    $empleado       = $row["empleado"];
    echo "<h1>" . "numero de empleado: " . $empleado . "</h1>";
    $periodo         = $row["periodo"];
    $clavemvto       = $row["clavemvto"];
    $P_01F           = $row["P_01"];
    $P_01Fdobleplaza = $row["P_01"];
    $P_02            = $row["P_02"];
    $P_03            = $row["P_03"];
    $P_03dobleplaza  = $row["P_03"];
    $P_04            = $row["P_04"];
    $P_05            = $row["P_05"];
    $P_06            = $row["P_06"];
    $P_07            = $row["P_07"];
    $P_08            = $row["P_08"];
    $P_09            = $row["P_09"];
    $P_10            = $row["P_10"];
    $P_11            = $row["P_11"];
    $P_12            = $row["P_12"];
    $P_13            = $row["P_13"];
    $P_14            = $row["P_14"];
    $P_15            = $row["P_15"];
    $P_16            = $row["P_16"];
    $P_17            = $row["P_17"];
    $P_18            = $row["P_18"];
    $P_18dobleplaza  = $row["P_18"];
    $P_19dobleplaza  = $row["P_19"];
    echo "<br>";
    echo "p18 doble plaza:  " . $P_18dobleplaza;
    echo "<br>";
    
    $P_19 = $row["P_19"];
    echo "<br>";
    echo "p19 doble plaza:  " . $P_19dobleplaza;
    echo "<br>";
    
    $P_20  = $row["P_20"];
    $P_21  = $row["P_21"];
    $P_22  = $row["P_22"];
    $P_23  = $row["P_23"];
    $P_24  = $row["P_24"];
    $P_25  = $row["P_25"];
    $P_26  = $row["P_26"];
    $P_27  = $row["P_27"];
    $P_28  = $row["P_28"];
    $P_29  = $row["P_29"];
    $P_30  = $row["P_30"];
    $D_01  = $row["D_01"];
    $D_10  = $row["D_10"];
    $P_DI  = $row["P_DI"];
    $P_C1  = $row["P_C1"];
    $P_C2  = $row["P_C2"];
    $P_31  = $row["P_31"];
    $P_32  = $row["P_32"];
    $P_33  = $row["P_33"];
    $D_CB  = $row["D_CB"];
    $D_02  = $row["D_02"];
    $D_03  = $row["D_03"];
    $D_04  = $row["D_04"];
    $D_05  = $row["D_05"];
    $D_06  = $row["D_06"];
    $D_07  = $row["D_07"];
    $D_08  = $row["D_08"];
    $D_09  = $row["D_09"];
    $D_11  = $row["D_11"];
    $D_12  = $row["D_12"];
    $D_13  = $row["D_13"];
    $D_14  = $row["D_14"];
    $D_15  = $row["D_15"];
    $D_16  = $row["D_16"];
    $D_17  = $row["D_17"];
    $D_18  = $row["D_18"];
    $D_19  = $row["D_19"];
    $D_20  = $row["D_20"];
    $D_21  = $row["D_21"];
    $D_22  = $row["D_22"];
    $D_23  = $row["D_23"];
    $D_24  = $row["D_24"];
    $D_25  = $row["D_25"];
    $D_26  = $row["D_26"];
    $D_27  = $row["D_27"];
    $D_28  = $row["D_28"];
    $P_MC  = $row["P_MC"];
    $P_PG  = $row["P_PG"];
    $P_PE  = $row["P_PE"];
    $P_36  = $row["P_36"];
    $D_29  = $row["D_29"];
    $P_37  = $row["P_37"];
    $D_30  = $row["D_30"];
    $D_31  = $row["D_31"];
    $P_35  = $row["P_35"];
    $P_38  = $row["P_38"];
    $P_39  = $row["P_39"];
    $D_32  = $row["D_32"];
    $D_33  = $row["D_33"];
    $D_34  = $row["D_34"];
    $D_35  = $row["D_35"];
    $P_40  = $row["P_40"];
    $D_36  = $row["D_36"];
    $D_37  = $row["D_37"];
    $P_01A = $row["P_01A"];
    $P_01B = $row["P_01B"];
    $P_01C = $row["P_01C"];
    $P_01D = $row["P_01D"];
    $P_01E = $row["P_01E"];
    
    $P_01Adobleplaza = $row["P_01A"];
    $P_01Bdobleplaza = $row["P_01B"];
    $P_01Cdobleplaza = $row["P_01C"];
    $P_01Ddobleplaza = $row["P_01D"];
    $P_01Edobleplaza = $row["P_01E"];
    
    $P_34  = $row["P_34"];
    $D_38  = $row["D_38"];
    $P_41  = $row["P_41"];
    $P_42  = $row["P_42"];
    $P_43  = $row["P_43"];
    $P_44  = $row["P_44"];
    $P_45  = $row["P_45"];
    $P_46  = $row["P_46"];
    $P_47  = $row["P_47"];
    $D_39  = $row["D_39"];
    $D_40  = $row["D_40"];
    $D_41  = $row["D_41"];
    $D_42  = $row["D_42"];
    $D_01A = $row["D_01A"];
    
    $percepcionesdesdetabla = $P_01F + $P_02 + $P_03 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 + $P_11 + $P_12 + $P_13 + $P_14 + $P_15 + $P_16 + $P_17 + $P_18 + $P_19 + $P_20 + $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 + $P_DI + $P_C1 + $P_C2 + $P_31 + $P_32 + $P_33 + $P_MC + $P_PG + $P_PE + $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 + $P_01A + $P_01B + $P_01C + $P_01D + $P_01E + $P_34 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47;
    
    $deduccionesdesdetabla = $D_01 + $D_10 + $D_CB + $D_02 + $D_03 + $D_04 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15 + $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_21 + $D_22 + $D_23 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32 + $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42 + $D_01A;
    
    $netodesdetabla = $percepcionesdesdetabla - $deduccionesdesdetabla;
    
    /////////////////////////////////DOBLES PLAZAS///////////////////7
    $queryestadisticascontar = mysql_query("SELECT sum(P_01) as p1,
sum(P_01A) AS P1A,
sum(P_01B) AS P1B,
sum(P_01C) AS P1C,
sum(P_01D) AS P1D,
sum(P_01E) AS P1E,
sum(P_18)  AS P118,
sum(P_19) AS P119,
sum(P_03) AS P13,
sum(D_03) AS D03suma,
sum(D_04) AS D04suma,
sum(D_21) AS D21suma,
sum(D_22) AS D22suma,
sum(D_23) AS D23suma,
count(rfc) as contador 
FROM  hojai 
where rfc = '$RFC' 
order by empleado");
    while ($rowcontar = mysql_fetch_array($queryestadisticascontar)) {
        
        $numerodeplazas = $rowcontar["contador"];
        if ($RFC == 'GAMF-640129') {
            $numerodeplazas = 1;
        }
        $sumap1   = $rowcontar["p1"];
        $sumap1A  = $rowcontar["P1A"];
        $sumap1B  = $rowcontar["P1B"];
        $sumap1C  = $rowcontar["P1C"];
        $sumap1D  = $rowcontar["P1D"];
        $sumap1E  = $rowcontar["P1E"];
        $sumap118 = $rowcontar["P118"];
        $sumap119 = $rowcontar["P119"];
        $sumap113 = $rowcontar["P13"];
        $sumad03  = $rowcontar["D03suma"];
        $sumad04  = $rowcontar["D04suma"];
        $sumad21  = $rowcontar["D21suma"];
        $sumad22  = $rowcontar["D22suma"];
        $sumad23  = $rowcontar["D23suma"];
        
        
        echo "<br>";
        echo "suma p1: " . $sumap1;
        echo "<br>";
        echo "suma sumap1A: " . $sumap1A;
        echo "<br>";
        echo "suma sumap1B: " . $sumap1B;
        echo "<br>";
        echo "suma sumap1C: " . $sumap1C;
        echo "<br>";
        echo "suma sumap1D: " . $sumap1D;
        echo "<br>";
        echo "suma sumap1E: " . $sumap1E;
        echo "<br>";
        echo "suma sumap118: " . $sumap118;
        echo "<br>";
        echo "suma sumap119: " . $sumap119;
        echo "<br>";
        echo "suma sumap113: " . $sumap113;
        echo "<br>";
        echo "suma sumad03: " . $sumad03;
        echo "<br>";
        echo "suma sumad04: " . $sumad04;
        echo "<br>";
        echo "suma sumad21: " . $sumad21;
        echo "<br>";
        echo "suma sumad22: " . $sumad22;
        echo "<br>";
        echo "suma sumad23: " . $sumad23;
        echo "<br>";
        
        if ($numerodeplazas > 1) {
            $P_01F                              = $sumap1;
            $P_01A                              = $sumap1A;
            $P_01B                              = $sumap1B;
            $P_01C                              = $sumap1C;
            $P_01D                              = $sumap1D;
            $P_01E                              = $sumap1E;
            $P_03                               = $sumap113;
            $P_18                               = $sumap118;
            $P_19                               = $sumap119;
            $D_03                               = $sumad03;
            $D_04                               = $sumad04;
            $D_21                               = $sumad21;
            $D_22                               = $sumad22;
            $D_23                               = $sumad23;
            $queryestadisticasnumeroempleadoisr = mysql_query("SELECT empleado from hojai where (D_01 > 0 or P_14 > 0)  and rfc = '$RFC' order by empleado");
            while ($rowempleado = mysql_fetch_array($queryestadisticasnumeroempleadoisr)) {
                $empleadoisrdatos = $rowempleado["empleado"];
                echo "<br>";
                echo "el numerodeemplado para poner datos:  " . $empleadoisrdatos;
                echo "<br>";
            }
            $masdeunaplaza = 1;
        }
    }
    echo "<br>";
    echo "El trabajador con el rfc $RFC tiene $numerodeplazas plazas en colegio de bachilleres";
    echo "<br>";
    
    
    
    ////////////////////////////////////////////////FIN DOBLES PLAZAS
    
    
    
    
    
    $TIPO     = $row["TIPO"];
    $QUINCENA = $row["QUINCENA"];
    $LAPSO    = $row["LAPSO"];
    $PLANTEL  = $row["PLANTEL"];
    $NOPUESTO = $row["NOPUESTO"];
    $LEIDO    = $row["LEIDO"];
    $AP_PAT   = $row["AP_PAT"];
    $AP_MAT   = $row["AP_MAT"];
    
    $NOMBRE             = $row["NOMBRE"];
    $CATEGORIA          = $row["CATEGORIA"];
    $HORAS              = $row["HORAS"];
    $NIVEL              = $row["NIVEL"];
    $FECHAOLD           = $row["FECHAOLD"];
    $TIPOPER            = $row["TIPOPER"];
    $ZONA               = $row["ZONA"];
    $SEMESTRE           = $row["SEMESTRE"];
    $TPLANTEL           = $row["TPLANTEL"];
    $TIPOSIN            = $row["TIPOSIN"];
    $MUTUAL             = $row["MUTUAL"];
    $FACORE             = $row["FACORE"];
    $CEDULAIMSS         = $row["CEDULAIMSS"];
    $REGIMENPENSIONARIO = $row["REGIMENPENSIONARIO"];
    if ($ZONA == "") {
        $ZONA = 1;
    }
    
    
    $P_01           = ($P_01F + $P_01A + $P_01B + $P_01C + $P_01D + $P_01E);
    $P_01dobleplaza = ($P_01Fdobleplaza + $P_01Adobleplaza + $P_01Bdobleplaza + $P_01Cdobleplaza + $P_01Ddobleplaza + $P_01Edobleplaza);
    
    if ($ZONA == 1) {
        if ($P_01 < $unsalarioa) {
            $P_01CP           = $P_01;
            $P_01CPdobleplaza = $P_01dobleplaza;
            $P_18CP           = round($P_18, 2);
            $P_19CP           = round($P_19, 2);
            echo "<br>";
            echo "el salario no se divide entre el factor por ser menor a un salario";
            echo "<br>";
            
        }
        
        if ($P_01 > $unsalarioa) {
            
            echo "<br>";
            echo "el salario  se divide entre el factor por ser mayor a un salario" . $P_01;
            echo "<br>";
            
            
            $dividirentrefactor           = $P_01 / $factor;
            $sedivideentrefactor          = 1;
            $dividirentrefactordobleplaza = $P_01dobleplaza / $factor;
            
            $P_01F = $P_01F / $factor;
            $P_01A = $P_01A / $factor;
            $P_01B = $P_01B / $factor;
            $P_01C = $P_01C / $factor;
            $P_01D = $P_01D / $factor;
            $P_01E = $P_01E / $factor;
            
            $P_18CP = round($P_18 / $factor, 2);
            $P_19CP = round($P_19 / $factor, 2);
            
            $P_01Fmasdeunaplaza  = $P_01Fdobleplaza / $factor;
            $P_01Amasdeunaplaza  = $P_01Adobleplaza / $factor;
            $P_01Bmasdeunaplaza  = $P_01Bdobleplaza / $factor;
            $P_01Cmasdeunaplaza  = $P_01Cdobleplaza / $factor;
            $P_01Dmasdeunaplaza  = $P_01Ddobleplaza / $factor;
            $P_01Emasdeunaplaza  = $P_01Edobleplaza / $factor;
            $P_18CPmasdeunaplaza = round($P_18dobleplaza / $factor, 2);
            $P_19CPmasdeunaplaza = round($P_19dobleplaza / $factor, 2);
            
            
            
            if ($dividirentrefactor < $unsalarioa) {
                echo "<br>";
                echo "el salario  se divide entre el factor por ser mayor a un salario pero al dividirlo entre el factor ya es menor a un salario";
                echo "<br>";
                
                
                
                $P_01CP               = $unsalarioa;
                $P_01CPdobleplaza     = $unsalarioa;
                $dividirmenorasalario = 1;
            }
            if ($dividirentrefactor > $unsalarioa) {
                echo "<br>";
                echo "el salario  se divide entre el factor por ser mayor a un salario pero al dividirlo entre el factor sigue manteniendose mayor a un salario";
                echo "<br>";
                
                $P_01CP               = $dividirentrefactor;
                $P_01CPdobleplaza     = $dividirentrefactordobleplaza;
                $dividirmayorasalario = 1;
                
            }
        }
    }
    
    
    if ($ZONA == 2) {
        if ($P_01 < $unsalariob) {
            $P_01CP           = $P_01;
            $P_01CPdobleplaza = $P_01dobleplaza;
            $P_18CP           = round($P_18, 2);
            $P_19CP           = round($P_19, 2);
            echo "<br>";
            echo "el salario no se divide entre el factor por ser menor a un salario";
            echo "<br>";
            
        }
        
        if ($P_01 > $unsalariob) {
            
            echo "<br>";
            echo "el salario  se divide entre el factor por ser mayor a un salario";
            echo "<br>";
            
            $dividirentrefactor  = $P_01 / $factor;
            $sedivideentrefactor = 1;
            
            $dividirentrefactordobleplaza = $P_01dobleplaza / $factor;
            
            $P_01F               = $P_01F / $factor;
            $P_01A               = $P_01A / $factor;
            $P_01B               = $P_01B / $factor;
            $P_01C               = $P_01C / $factor;
            $P_01D               = $P_01D / $factor;
            $P_01E               = $P_01E / $factor;
            $P_18CP              = round($P_18 / $factor, 2);
            $P_19CP              = round($P_19 / $factor, 2);
            $P_01Fmasdeunaplaza  = $P_01Fdobleplaza / $factor;
            $P_01Amasdeunaplaza  = $P_01Adobleplaza / $factor;
            $P_01Bmasdeunaplaza  = $P_01Bdobleplaza / $factor;
            $P_01Cmasdeunaplaza  = $P_01Cdobleplaza / $factor;
            $P_01Dmasdeunaplaza  = $P_01Ddobleplaza / $factor;
            $P_01Emasdeunaplaza  = $P_01Edobleplaza / $factor;
            $P_18CPmasdeunaplaza = round($P_18dobleplaza / $factor, 2);
            $P_19CPmasdeunaplaza = round($P_19dobleplaza / $factor, 2);
            
            if ($dividirentrefactor < $unsalariob) {
                
                echo "<br>";
                echo "el salario  se divide entre el factor por ser mayor a un salario pero al dividirlo entre el factor ya es menor a un salario";
                echo "<br>";
                $P_01CP               = $unsalariob;
                $P_01CPdobleplaza     = $unsalariob;
                $dividirmenorasalario = 1;
            }
            if ($dividirentrefactor > $unsalariob) {
                echo "<br>";
                echo "el salario  se divide entre el factor por ser mayor a un salario pero al dividirlo entre el factor sigue manteniendose mayor a un salario";
                echo "<br>";
                
                $P_01CP               = $dividirentrefactor;
                $P_01CPdobleplaza     = $dividirentrefactordobleplaza;
                $dividirmayorasalario = 1;
                
            }
        }
    }
    
    if ($ZONA == 3) {
        if ($P_01 < $unsalarioc) {
            $P_01CP           = $P_01;
            $P_01CPdobleplaza = $P_01dobleplaza;
            $P_18CP           = round($P_18, 2);
            $P_19CP           = round($P_19, 2);
            echo "<br>";
            echo "el salario no se divide entre el factor por ser menor a un salario";
            echo "<br>";
            
        }
        
        if ($P_01 > $unsalarioc) {
            echo "<br>";
            echo "el salario  se divide entre el factor por ser mayor a un salario";
            echo "<br>";
            
            
            $dividirentrefactor           = $P_01 / $factor;
            $sedivideentrefactor          = 1;
            $dividirentrefactordobleplaza = $P_01dobleplaza / $factor;
            
            $P_01F               = $P_01F / $factor;
            $P_01A               = $P_01A / $factor;
            $P_01B               = $P_01B / $factor;
            $P_01C               = $P_01C / $factor;
            $P_01D               = $P_01D / $factor;
            $P_01E               = $P_01E / $factor;
            $P_18CP              = round($P_18 / $factor, 2);
            $P_19CP              = round($P_19 / $factor, 2);
            $P_01Fmasdeunaplaza  = $P_01Fdobleplaza / $factor;
            $P_01Amasdeunaplaza  = $P_01Adobleplaza / $factor;
            $P_01Bmasdeunaplaza  = $P_01Bdobleplaza / $factor;
            $P_01Cmasdeunaplaza  = $P_01Cdobleplaza / $factor;
            $P_01Dmasdeunaplaza  = $P_01Ddobleplaza / $factor;
            $P_01Emasdeunaplaza  = $P_01Edobleplaza / $factor;
            $P_18CPmasdeunaplaza = round($P_18dobleplaza / $factor, 2);
            $P_19CPmasdeunaplaza = round($P_19dobleplaza / $factor, 2);
            if ($dividirentrefactor < $unsalarioc) {
                echo "<br>";
                echo "el salario  se divide entre el factor por ser mayor a un salario pero al dividirlo entre el factor ya es menor a un salario";
                echo "<br>";
                
                $P_01CP               = $unsalarioc;
                $P_01CPdobleplaza     = $unsalarioc;
                $dividirmenorasalario = 1;
            }
            if ($dividirentrefactor > $unsalarioc) {
                
                echo "<br>";
                echo "el salario  se divide entre el factor por ser mayor a un salario pero al dividirlo entre el factor sigue manteniendose mayor a un salario";
                echo "<br>";
                
                $P_01CP               = $dividirentrefactor;
                $P_01CPdobleplaza     = $dividirentrefactordobleplaza;
                $dividirmayorasalario = 1;
                
            }
        }
    }
    
    
    $P_01CP = round($P_01CP, 2);
    //$P_18CP = round($P_18/$factor,2);
    //$P_19CP = round($P_19/$factor,2);
    
    
    
    
    
    $sumapercepcionesCP              = $P_01CP + $P_03 + $P_18CP + $P_19CP;
    $sumapercepcionestemporal        = $P_01CP + $P_18CP + $P_19CP;
    $sumapercepcionestemporalmensual = round(($sumapercepcionestemporal * 2), 2);
    echo "<br>";
    echo "<b>" . "suma de percepciones para calculo de isr  " . $sumapercepcionestemporalmensual . "</b>";
    echo "<br>";
    
    $isrtabla = mysql_query("SELECT * FROM  isr where numero = 1 ");
    while ($rowisrtabla = mysql_fetch_array($isrtabla)) {
        
        $LimiteInferior         = $rowisrtabla["LimiteInferior"];
        $LimiteSuperior         = $rowisrtabla["LimiteSuperior"];
        $CuotaFija              = $rowisrtabla["CuotaFija"];
        $PorCientoParaAplicarse = $rowisrtabla["PorCientoParaAplicarse"];
        $numero                 = $rowisrtabla["numero"];
        /*echo "<br>";
        echo "LimiteInferior ".$LimiteInferior;
        echo "<br>";
        echo "LimiteSuperior: ".$LimiteSuperior;
        echo "<br>";
        echo "CuotaFija ".$CuotaFija;
        echo "<br>";
        echo "PorCientoParaAplicarse: ".$PorCientoParaAplicarse;
        echo "<br>";
        echo "numero ".$numero;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $LimiteInferior and $sumapercepcionestemporalmensual <= $LimiteSuperior) {
            $P_01CPMensualMenosLimiteInferiortemporal = ($sumapercepcionestemporalmensual - $LimiteInferior) * (($PorCientoParaAplicarse) / 100);
        }
        
        
    }
    
    
    $isrtabla2 = mysql_query("SELECT * FROM  isr where numero = 2 ");
    while ($rowisrtabla2 = mysql_fetch_array($isrtabla2)) {
        
        $LimiteInferior2         = $rowisrtabla2["LimiteInferior"];
        $LimiteSuperior2         = $rowisrtabla2["LimiteSuperior"];
        $CuotaFija2              = $rowisrtabla2["CuotaFija"];
        $PorCientoParaAplicarse2 = $rowisrtabla2["PorCientoParaAplicarse"];
        $numero2                 = $rowisrtabla2["numero"];
        /*echo "<br>";
        echo "LimiteInferior ".$LimiteInferior2;
        echo "<br>";
        echo "LimiteSuperior: ".$LimiteSuperior2;
        echo "<br>";
        echo "CuotaFija ".$CuotaFija2;
        echo "<br>";
        echo "PorCientoParaAplicarse: ".$PorCientoParaAplicarse2;
        echo "<br>";
        echo "numero ".$numero2;
        echo "<br>";*/
        if ($sumapercepcionestemporalmensual >= $LimiteInferior2 and $sumapercepcionestemporalmensual <= $LimiteSuperior2) {
            $P_01CPMensualMenosLimiteInferiortemporal = (($sumapercepcionestemporalmensual - $LimiteInferior2) * (($PorCientoParaAplicarse2) / 100)) + $CuotaFija2;
        }
    }
    
    
    
    
    $isrtabla3 = mysql_query("SELECT * FROM  isr where numero = 3 ");
    while ($rowisrtabla3 = mysql_fetch_array($isrtabla3)) {
        
        $LimiteInferior3         = $rowisrtabla3["LimiteInferior"];
        $LimiteSuperior3         = $rowisrtabla3["LimiteSuperior"];
        $CuotaFija3              = $rowisrtabla3["CuotaFija"];
        $PorCientoParaAplicarse3 = $rowisrtabla3["PorCientoParaAplicarse"];
        $numero3                 = $rowisrtabla3["numero"];
        /*echo "<br>";
        echo "LimiteInferior ".$LimiteInferior3;
        echo "<br>";
        echo "LimiteSuperior: ".$LimiteSuperior3;
        echo "<br>";
        echo "CuotaFija ".$CuotaFija3;
        echo "<br>";
        echo "PorCientoParaAplicarse: ".$PorCientoParaAplicarse3;
        echo "<br>";
        echo "numero ".$numero3;
        echo "<br>";*/
        if ($sumapercepcionestemporalmensual >= $LimiteInferior3 and $sumapercepcionestemporalmensual <= $LimiteSuperior3) {
            $P_01CPMensualMenosLimiteInferiortemporal = (($sumapercepcionestemporalmensual - $LimiteInferior3) * (($PorCientoParaAplicarse3) / 100)) + $CuotaFija3;
        }
    }
    
    
    $isrtabla4 = mysql_query("SELECT * FROM  isr where numero = 4 ");
    while ($rowisrtabla4 = mysql_fetch_array($isrtabla4)) {
        
        $LimiteInferior4         = $rowisrtabla4["LimiteInferior"];
        $LimiteSuperior4         = $rowisrtabla4["LimiteSuperior"];
        $CuotaFija4              = $rowisrtabla4["CuotaFija"];
        $PorCientoParaAplicarse4 = $rowisrtabla4["PorCientoParaAplicarse"];
        $numero4                 = $rowisrtabla4["numero"];
        /*echo "<br>";
        echo "LimiteInferior ".$LimiteInferior4;
        echo "<br>";
        echo "LimiteSuperior: ".$LimiteSuperior4;
        echo "<br>";
        echo "CuotaFija ".$CuotaFija4;
        echo "<br>";
        echo "PorCientoParaAplicarse: ".$PorCientoParaAplicarse4;
        echo "<br>";
        echo "numero ".$numero4;
        echo "<br>";*/
        if ($sumapercepcionestemporalmensual >= $LimiteInferior4 and $sumapercepcionestemporalmensual <= $LimiteSuperior4) {
            $P_01CPMensualMenosLimiteInferiortemporal = (($sumapercepcionestemporalmensual - $LimiteInferior4) * (($PorCientoParaAplicarse4) / 100)) + $CuotaFija4;
        }
    }
    
    
    $isrtabla5 = mysql_query("SELECT * FROM  isr where numero = 5 ");
    while ($rowisrtabla5 = mysql_fetch_array($isrtabla5)) {
        
        $LimiteInferior5         = $rowisrtabla5["LimiteInferior"];
        $LimiteSuperior5         = $rowisrtabla5["LimiteSuperior"];
        $CuotaFija5              = $rowisrtabla5["CuotaFija"];
        $PorCientoParaAplicarse5 = $rowisrtabla5["PorCientoParaAplicarse"];
        $numero5                 = $rowisrtabla5["numero"];
        /*echo "<br>";
        echo "LimiteInferior ".$LimiteInferior5;
        echo "<br>";
        echo "LimiteSuperior: ".$LimiteSuperior5;
        echo "<br>";
        echo "CuotaFija ".$CuotaFija5;
        echo "<br>";
        echo "PorCientoParaAplicarse: ".$PorCientoParaAplicarse5;
        echo "<br>";
        echo "numero ".$numero5;
        echo "<br>";*/
        if ($sumapercepcionestemporalmensual >= $LimiteInferior5 and $sumapercepcionestemporalmensual <= $LimiteSuperior5) {
            $P_01CPMensualMenosLimiteInferiortemporal = (($sumapercepcionestemporalmensual - $LimiteInferior5) * (($PorCientoParaAplicarse5) / 100)) + $CuotaFija5;
        }
    }
    
    
    
    $isrtabla6 = mysql_query("SELECT * FROM  isr where numero = 6 ");
    while ($rowisrtabla6 = mysql_fetch_array($isrtabla6)) {
        
        $LimiteInferior6         = $rowisrtabla6["LimiteInferior"];
        $LimiteSuperior6         = $rowisrtabla6["LimiteSuperior"];
        $CuotaFija6              = $rowisrtabla6["CuotaFija"];
        $PorCientoParaAplicarse6 = $rowisrtabla6["PorCientoParaAplicarse"];
        $numero6                 = $rowisrtabla6["numero"];
        /*echo "<br>";
        echo "LimiteInferior ".$LimiteInferior6;
        echo "<br>";
        echo "LimiteSuperior: ".$LimiteSuperior6;
        echo "<br>";
        echo "CuotaFija ".$CuotaFija6;
        echo "<br>";
        echo "PorCientoParaAplicarse: ".$PorCientoParaAplicarse6;
        echo "<br>";
        echo "numero ".$numero6;
        echo "<br>";*/
        if ($sumapercepcionestemporalmensual >= $LimiteInferior6 and $sumapercepcionestemporalmensual <= $LimiteSuperior6) {
            $P_01CPMensualMenosLimiteInferiortemporal = (($sumapercepcionestemporalmensual - $LimiteInferior6) * (($PorCientoParaAplicarse6) / 100)) + $CuotaFija6;
        }
    }
    
    
    $isrtabla7 = mysql_query("SELECT * FROM  isr where numero = 7 ");
    while ($rowisrtabla7 = mysql_fetch_array($isrtabla7)) {
        
        $LimiteInferior7         = $rowisrtabla7["LimiteInferior"];
        $LimiteSuperior7         = $rowisrtabla7["LimiteSuperior"];
        $CuotaFija7              = $rowisrtabla7["CuotaFija"];
        $PorCientoParaAplicarse7 = $rowisrtabla7["PorCientoParaAplicarse"];
        $numero7                 = $rowisrtabla7["numero"];
        /*echo "<br>";
        echo "LimiteInferior ".$LimiteInferior7;
        echo "<br>";
        echo "LimiteSuperior: ".$LimiteSuperior7;
        echo "<br>";
        echo "CuotaFija ".$CuotaFija7;
        echo "<br>";
        echo "PorCientoParaAplicarse: ".$PorCientoParaAplicarse7;
        echo "<br>";
        echo "numero ".$numero7;
        echo "<br>";*/
        if ($sumapercepcionestemporalmensual >= $LimiteInferior7 and $sumapercepcionestemporalmensual <= $LimiteSuperior7) {
            $P_01CPMensualMenosLimiteInferiortemporal = (($sumapercepcionestemporalmensual - $LimiteInferior7) * (($PorCientoParaAplicarse7) / 100)) + $CuotaFija7;
        }
    }
    
    
    
    $isrtabla8 = mysql_query("SELECT * FROM  isr where numero = 8 ");
    while ($rowisrtabla8 = mysql_fetch_array($isrtabla8)) {
        
        $LimiteInferior8         = $rowisrtabla8["LimiteInferior"];
        $LimiteSuperior8         = $rowisrtabla8["LimiteSuperior"];
        $CuotaFija8              = $rowisrtabla8["CuotaFija"];
        $PorCientoParaAplicarse8 = $rowisrtabla8["PorCientoParaAplicarse"];
        $numero8                 = $rowisrtabla8["numero"];
        /*echo "<br>";
        echo "LimiteInferior ".$LimiteInferior8;
        echo "<br>";
        echo "LimiteSuperior: ".$LimiteSuperior8;
        echo "<br>";
        echo "CuotaFija ".$CuotaFija8;
        echo "<br>";
        echo "PorCientoParaAplicarse: ".$PorCientoParaAplicarse8;
        echo "<br>";
        echo "numero ".$numero8;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $LimiteInferior8) {
            $P_01CPMensualMenosLimiteInferiortemporal = (($sumapercepcionestemporalmensual - $LimiteInferior8) * (($PorCientoParaAplicarse8) / 100)) + $CuotaFija8;
        }
        
        
    }
    
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    
    /////////////////////////////////////////////TABLAS SUBSIDIO//////////////////////////////////////////////////////////
    $isrsubsidio = mysql_query("SELECT * FROM  subsidio where numero = 1 ");
    while ($rowisrsubsidio = mysql_fetch_array($isrsubsidio)) {
        
        $desde    = $rowisrsubsidio["desde"];
        $hasta    = $rowisrsubsidio["hasta"];
        $subsidio = $rowisrsubsidio["subsidio"];
        $numero   = $rowisrsubsidio["numero"];
        /*echo "<br>";
        echo "desde ".$desde;
        echo "<br>";
        echo "hasta: ".$hasta;
        echo "<br>";
        echo "subsidio ".$subsidio;
        echo "<br>";
        echo "numero: ".$numero;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde and $sumapercepcionestemporalmensual <= $hasta) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
        
        
    }
    
    
    
    $isrsubsidio2 = mysql_query("SELECT * FROM  subsidio where numero = 2 ");
    while ($rowisrsubsidio2 = mysql_fetch_array($isrsubsidio2)) {
        
        $desde2    = $rowisrsubsidio2["desde"];
        $hasta2    = $rowisrsubsidio2["hasta"];
        $subsidio2 = $rowisrsubsidio2["subsidio"];
        $numero2   = $rowisrsubsidio2["numero"];
        /*echo "<br>";
        echo "desde ".$desde2;
        echo "<br>";
        echo "hasta: ".$hasta2;
        echo "<br>";
        echo "subsidio ".$subsidio2;
        echo "<br>";
        echo "numero: ".$numero2;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde2 and $sumapercepcionestemporalmensual <= $hasta2) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio2;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
        
        
    }
    
    
    
    
    
    $isrsubsidio3 = mysql_query("SELECT * FROM  subsidio where numero = 3 ");
    while ($rowisrsubsidio3 = mysql_fetch_array($isrsubsidio3)) {
        
        $desde3    = $rowisrsubsidio3["desde"];
        $hasta3    = $rowisrsubsidio3["hasta"];
        $subsidio3 = $rowisrsubsidio3["subsidio"];
        $numero3   = $rowisrsubsidio3["numero"];
        /*echo "<br>";
        echo "desde ".$desde3;
        echo "<br>";
        echo "hasta: ".$hasta3;
        echo "<br>";
        echo "subsidio ".$subsidio3;
        echo "<br>";
        echo "numero: ".$numero3;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde3 and $sumapercepcionestemporalmensual <= $hasta3) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio3;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
    }
    
    
    $isrsubsidio4 = mysql_query("SELECT * FROM  subsidio where numero = 4 ");
    while ($rowisrsubsidio4 = mysql_fetch_array($isrsubsidio4)) {
        
        $desde4    = $rowisrsubsidio4["desde"];
        $hasta4    = $rowisrsubsidio4["hasta"];
        $subsidio4 = $rowisrsubsidio4["subsidio"];
        $numero4   = $rowisrsubsidio4["numero"];
        /*echo "<br>";
        echo "desde ".$desde4;
        echo "<br>";
        echo "hasta: ".$hasta4;
        echo "<br>";
        echo "subsidio ".$subsidio4;
        echo "<br>";
        echo "numero: ".$numero4;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde4 and $sumapercepcionestemporalmensual <= $hasta4) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio4;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
    }
    
    $isrsubsidio5 = mysql_query("SELECT * FROM  subsidio where numero = 5 ");
    while ($rowisrsubsidio5 = mysql_fetch_array($isrsubsidio5)) {
        
        $desde5    = $rowisrsubsidio5["desde"];
        $hasta5    = $rowisrsubsidio5["hasta"];
        $subsidio5 = $rowisrsubsidio5["subsidio"];
        $numero5   = $rowisrsubsidio5["numero"];
        /*echo "<br>";
        echo "desde ".$desde5;
        echo "<br>";
        echo "hasta: ".$hasta5;
        echo "<br>";
        echo "subsidio ".$subsidio5;
        echo "<br>";
        echo "numero: ".$numero5;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde5 and $sumapercepcionestemporalmensual <= $hasta5) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio5;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
    }
    
    $isrsubsidio6 = mysql_query("SELECT * FROM  subsidio where numero = 6 ");
    while ($rowisrsubsidio6 = mysql_fetch_array($isrsubsidio6)) {
        
        $desde6    = $rowisrsubsidio6["desde"];
        $hasta6    = $rowisrsubsidio6["hasta"];
        $subsidio6 = $rowisrsubsidio6["subsidio"];
        $numero6   = $rowisrsubsidio6["numero"];
        /*echo "<br>";
        echo "desde ".$desde6;
        echo "<br>";
        echo "hasta: ".$hasta6;
        echo "<br>";
        echo "subsidio ".$subsidio6;
        echo "<br>";
        echo "numero: ".$numero6;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde6 and $sumapercepcionestemporalmensual <= $hasta6) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio6;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
    }
    
    $isrsubsidio7 = mysql_query("SELECT * FROM  subsidio where numero = 7 ");
    while ($rowisrsubsidio7 = mysql_fetch_array($isrsubsidio7)) {
        
        $desde7    = $rowisrsubsidio7["desde"];
        $hasta7    = $rowisrsubsidio7["hasta"];
        $subsidio7 = $rowisrsubsidio7["subsidio"];
        $numero7   = $rowisrsubsidio7["numero"];
        /*echo "<br>";
        echo "desde ".$desde7;
        echo "<br>";
        echo "hasta: ".$hasta7;
        echo "<br>";
        echo "subsidio ".$subsidio7;
        echo "<br>";
        echo "numero: ".$numero7;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde7 and $sumapercepcionestemporalmensual <= $hasta7) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio7;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
    }
    
    $isrsubsidio8 = mysql_query("SELECT * FROM  subsidio where numero = 8 ");
    while ($rowisrsubsidio8 = mysql_fetch_array($isrsubsidio8)) {
        
        $desde8    = $rowisrsubsidio8["desde"];
        $hasta8    = $rowisrsubsidio8["hasta"];
        $subsidio8 = $rowisrsubsidio8["subsidio"];
        $numero8   = $rowisrsubsidio8["numero"];
        /*echo "<br>";
        echo "desde ".$desde8;
        echo "<br>";
        echo "hasta: ".$hasta8;
        echo "<br>";
        echo "subsidio ".$subsidio8;
        echo "<br>";
        echo "numero: ".$numero8;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde8 and $sumapercepcionestemporalmensual <= $hasta8) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio8;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
    }
    
    
    $isrsubsidio9 = mysql_query("SELECT * FROM  subsidio where numero = 9 ");
    while ($rowisrsubsidio9 = mysql_fetch_array($isrsubsidio9)) {
        
        $desde9    = $rowisrsubsidio9["desde"];
        $hasta9    = $rowisrsubsidio9["hasta"];
        $subsidio9 = $rowisrsubsidio9["subsidio"];
        $numero9   = $rowisrsubsidio9["numero"];
        /*echo "<br>";
        echo "desde ".$desde9;
        echo "<br>";
        echo "hasta: ".$hasta9;
        echo "<br>";
        echo "subsidio ".$subsidio9;
        echo "<br>";
        echo "numero: ".$numero9;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde9 and $sumapercepcionestemporalmensual <= $hasta9) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio9;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
    }
    
    $isrsubsidio10 = mysql_query("SELECT * FROM  subsidio where numero = 10 ");
    while ($rowisrsubsidio10 = mysql_fetch_array($isrsubsidio10)) {
        
        $desde10    = $rowisrsubsidio10["desde"];
        $hasta10    = $rowisrsubsidio10["hasta"];
        $subsidio10 = $rowisrsubsidio10["subsidio"];
        $numero10   = $rowisrsubsidio10["numero"];
        /*echo "<br>";
        echo "desde ".$desde10;
        echo "<br>";
        echo "hasta: ".$hasta10;
        echo "<br>";
        echo "subsidio ".$subsidio10;
        echo "<br>";
        echo "numero: ".$numero10;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde10 and $sumapercepcionestemporalmensual <= $hasta10) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal - $subsidio10;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
    }
    
    $isrsubsidio11 = mysql_query("SELECT * FROM  subsidio where numero = 11 ");
    while ($rowisrsubsidio11 = mysql_fetch_array($isrsubsidio11)) {
        
        $desde11    = $rowisrsubsidio11["desde"];
        $hasta11    = $rowisrsubsidio11["hasta"];
        $subsidio11 = $rowisrsubsidio11["subsidio"];
        $numero11   = $rowisrsubsidio11["numero"];
        /*echo "<br>";
        echo "desde ".$desde11;
        echo "<br>";
        echo "hasta: ".$hasta11;
        echo "<br>";
        echo "subsidio ".$subsidio11;
        echo "<br>";
        echo "numero: ".$numero11;
        echo "<br>";*/
        
        if ($sumapercepcionestemporalmensual >= $desde11) {
            $P_01CPMensualSubsidioTemporal = $P_01CPMensualMenosLimiteInferiortemporal;
            $ISRQuincenalTemporal          = $P_01CPMensualSubsidioTemporal / 2;
        }
    }
    
    
    //////////////////////////////////////////////
    
    $ISRQuincenalTemporal = round($ISRQuincenalTemporal, 2);
    echo "<br>";
    echo "<b>" . "ISRTEmporal Primero    " . $ISRQuincenalTemporal . "-------" . "</b>";
    echo "<br>";
    
    if ($ISRQuincenalTemporal < 0) {
        $ISRQuincenalValorAbsolutoTemporalSubsidio = abs($ISRQuincenalTemporal);
    } else {
        $ISRQuincenalValorAbsolutoTemporalISR = abs($ISRQuincenalTemporal);
        
    }
    
    ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    echo "<br>";
    echo "se revisa el p14 :" . $P_14;
    echo "<br>";
    //$sumapercepcionesCP = $P_01CP+$P_03+$P_18+$P_19;
    $sumapercepcionesSP = $P_01 + $P_03 + $P_18 + $P_19;
    
    $sumapercepcionessincalculoSP = $P_02 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 + $P_11 + $P_12 + $P_13 + $P_14 + $P_15 + $P_16 + $P_17 + $P_20 + $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 + $P_DI + $P_C1 + $P_C2 + P_31 + $P_32 + $P_33 + $P_MC + $P_PG + $P_PE + $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47;
    
    if ($ISRQuincenalTemporal < 0) {
        $sumapercepcionessincalculoCP = $P_02 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 + $P_11 + $P_12 + $P_13 + $P_15 + $P_16 + $P_17 + $P_20 + $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 + $P_DI + $P_C1 + $P_C2 + P_31 + $P_32 + $P_33 + $P_MC + $P_PG + $P_PE + $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47 + $ISRQuincenalValorAbsolutoTemporalSubsidio;
    } else {
        $sumapercepcionessincalculoCP = $P_02 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 + $P_11 + $P_12 + $P_13 + $P_15 + $P_16 + $P_17 + $P_20 + $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 + $P_DI + $P_C1 + $P_C2 + $P_32 + $P_33 + $P_MC + $P_PG + $P_PE + $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47;
    }
    
    $sumapercepcionesCPmascomplemento = $sumapercepcionesCP + $sumapercepcionessincalculoCP;
    $sumapercepcionesSPmascomplemento = $sumapercepcionesSP + $sumapercepcionessincalculoSP;
    //$sumapercepcionesCPmascomplementomaISRQuincenal = $sumapercepcionesCPmascomplemento - $ISRQuincenal ;
    /////////////////////////////////////////////////////////TERMINA CALCULO DE PERCEPCIONES
    //echo "-------".$unsalarioa."-------";
    echo "<br>" . "P_01SinPLan--" . $P_01 . "-------" . "<br>";
    echo "<br>" . "P_03SinPLan--" . $P_03 . "-------" . "<br>";
    echo "<br>" . "P_18SinPLan--" . $P_18 . "-------" . "<br>";
    echo "<br>" . "P_19SinPLan--" . $P_19 . "-------" . "<br>";
    echo "<br>" . "demasSP--" . $sumapercepcionessincalculoSP . "-------" . "<br>";
    echo "<br>" . "suma--(" . $sumapercepcionesSPmascomplemento . ")-------" . "<br>";
    
    echo "<br>" . "P_01ConPLan--" . $P_01CP . "-------" . "<br>";
    echo "<br>" . "P_03ConPLan--" . $P_03 . "-------" . "<br>";
    echo "<br>" . "P_18ConPLan--" . $P_18CP . "-------" . "<br>";
    echo "<br>" . "P_19ConPLan--" . $P_19CP . "-------" . "<br>";
    echo "<br>" . "demasCP--" . $sumapercepcionessincalculoCP . "-------" . "<br>";
    echo "<br>" . "suma--(" . $sumapercepcionesCPmascomplemento . ")-------" . "<br>";
    
    ///////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////CALCULO DE DEDUCCIONES////////////////////////////////////////////////////////
    $baseSP = $P_01 + $P_03;
    if ($baseSP > $diezsalarios) {
        $baseSP = $diezsalarios;
    }
    $baseCP = $P_01CP + $P_03;
    if ($baseCP > $diezsalarios) {
        $baseCP = $diezsalarios;
    }
    echo "<br>";
    echo "<b>" . "baseSP aqui esta:   " . "$baseSP" . "</b>";
    echo "<br>";
    echo "<b>" . "baseCP aqui esta:   " . "$baseCP" . "</b>";
    echo "<br>";
    echo "<b>" . "Diez Salarios aqui esta:   " . "($diezsalarios)" . "</b>";
    echo "<br>";
    echo "<b>" . "Valor de P_14:   " . $P_14 . "</b>";
    echo "<br>";
    echo "<b>" . "D_01SP:    " . $D_01 . "</b>";
    echo "<br>";
    echo "<b>" . "D_03SP:    " . $D_03 . "</b>";
    echo "<br>";
    echo "<b>" . "D_04SP:    " . $D_04 . "</b>";
    echo "<br>";
    echo "<b>" . "D_21SP:    " . $D_21 . "</b>";
    echo "<br>";
    echo "<b>" . "D_22SP:    " . $D_22 . "</b>";
    echo "<br>";
    echo "<b>" . "D_23SP:    " . $D_23 . "</b>";
    echo "<br>";
    
    
    
    $D_03Calculo = $D_03;
    $D_04Calculo = $D_04;
    $D_21Calculo = $D_21;
    $D_22Calculo = $D_22;
    $D_23Calculo = $D_23;
    
    if ($ISRQuincenalTemporal < 0) {
        $D_03CalculoCP = round($baseCP * $d03porcentaje, 2);
        $D_04CalculoCP = round($baseCP * $d04porcentaje, 2);
        $D_21CalculoCP = round($baseCP * $d21porcentaje, 2);
        $D_22CalculoCP = round($baseCP * $d22porcentaje, 2);
        $D_23CalculoCP = round($baseCP * $d23porcentaje, 2);
    } else {
        $D_03CalculoCP = $D_03;
        $D_04CalculoCP = $D_04;
        $D_21CalculoCP = $D_21;
        $D_22CalculoCP = $D_22;
        $D_23CalculoCP = $D_23;
    }
    
    
    $sumadeduccionesSP = $D_01 + $D_03Calculo + $D_04Calculo + $D_21Calculo + $D_22Calculo + $D_23Calculo;
    
    $sumadeduccionessincalculoSP = $D_10 + $D_CB + $D_02 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15 + $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32 + $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42;
    
    if ($ISRQuincenalTemporal <= 0) {
        $sumadeduccionessincalculoCP = $D_10 + $D_CB + $D_02 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15 + $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32 + $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42;
        echo "<b><h1>" . "este es el primero" . "</b></h1>";
    }
    
    if ($ISRQuincenalTemporal > 0) {
        $sumadeduccionessincalculoCP = $D_10 + $D_CB + $D_02 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15 + $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32 + $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42 + $ISRQuincenalValorAbsolutoTemporalISR;
        echo "<b><h1>" . "este es el segundo" . "</b></h1>";
        
    }
    
    
    
    $sumadeduccionesCP = $D_03CalculoCP + $D_04CalculoCP + $D_21CalculoCP + $D_22CalculoCP + $D_23CalculoCP;
    
    $sumadeduccionesSPCompleto = $sumadeduccionessincalculoSP + $sumadeduccionesSP;
    $sumadeduccionesCPCompleto = $sumadeduccionessincalculoCP + $sumadeduccionesCP;
    
    $netoSP = $sumapercepcionesSPmascomplemento - $sumadeduccionesSPCompleto;
    if ($numerodeplazas > 1) {
        $netoSP = $netodesdetabla;
    }
    $netoCP                    = $sumapercepcionesCPmascomplemento - $sumadeduccionesCPCompleto;
    $DiferenciaEnNetosCPySP    = $netoSP - $netoCP;
    $ISRQuincenalValorAbsoluto = abs($ISRQuincenal);
    //$Fec_Ingreso = date("y-m-d", $FECHAOLD); 
    $dia                       = substr($FECHAOLD, 0, 2);
    $mes                       = substr($FECHAOLD, 3, 2);
    $ano                       = substr($FECHAOLD, 6, 4);
    $fec_ingreso               = $ano . "/" . $mes . "/" . $dia;
    
    echo "<br>" . "D_01SinPLan--" . $D_01 . "-------" . "<br>";
    echo "<br>" . "D_03SinPLan--" . $D_03Calculo . "-------" . "<br>";
    echo "<br>" . "D_04SinPLan--" . $D_04Calculo . "-------" . "<br>";
    echo "<br>" . "D_21SinPLan--" . $D_21Calculo . "-------" . "<br>";
    echo "<br>" . "D_22SinPLan--" . $D_22Calculo . "-------" . "<br>";
    echo "<br>" . "D_23SinPLan--" . $D_23Calculo . "-------" . "<br>";
    echo "<br>" . "sumademasdeduccionesCP--(" . $sumadeduccionesCP . ")-------" . "<br>";
    echo "<br>" . "sumademasdeduccionesSP--(" . $sumadeduccionesSP . ")-------" . "<br>";
    echo "<br>" . "sumademasdeduccionessincalculoSP--(" . $sumadeduccionessincalculoSP . ")-------" . "<br>";
    echo "<br>" . "sumademasdeduccionessincalculoCP--(" . $sumadeduccionessincalculoCP . ")-------" . "<br>";
    echo "<br>" . "sumadeduccionessinplanconcalculoysincalculo--(" . $sumadeduccionesSPCompleto . ")-------" . "<br>";
    echo "<br>" . "sumadeduccionesconplanconcalculoysincalculo--(" . $sumadeduccionesCPCompleto . ")-------" . "<br>";
    echo "<br>" . "BASE--" . $baseCP . "-------" . "<br>";
    echo "<br>" . "D_01ConPLan--" . $D_01CP . "-------" . "<br>";
    echo "<br>" . "D_03ConPLan--" . $D_03CalculoCP . "-------" . "<br>";
    echo "<br>" . "D_04ConPLan--" . $D_04CalculoCP . "-------" . "<br>";
    echo "<br>" . "D_21ConPLan--" . $D_21CalculoCP . "-------" . "<br>";
    echo "<br>" . "D_22ConPLan--" . $D_22CalculoCP . "-------" . "<br>";
    echo "<br>" . "D_23ConPLan--" . $D_23CalculoCP . "-------" . "<br>";
    echo "<br>" . "sumademasdeducciones--(" . $sumadeduccionessincalculo . ")-------" . "<br>";
    echo "<br>" . "sumadeduccionesconplan--(" . $sumadeduccionesCPCompleto . ")-------" . "<br>";
    echo "<b>" . "<br>" . "percepcionesdetablacp--(" . $percepcionesdesdetablap . ")-------" . "<br>" . "</b>";
    echo "<b>" . "<br>" . "deduccionesdetablacp--(" . $deduccionesdesdetablap . ")-------" . "<br>" . "</b>";
    echo "<b>" . "<br>" . "isr temporal--(" . $ISRQuincenalTemporal . ")-------" . "<br>" . "</b>";
    $sumaisrmasdeducciones = $ISRQuincenalTemporal + $deduccionesdesdetablap;
    echo "<b>" . "<br>" . "deducciones mas ISR(" . $sumaisrmasdeducciones . ")-------" . "<br>" . "</b>";
    echo "<b>" . "<br>" . "netoSPdesdetabla--(" . $netodesdetabla . ")-------" . "<br>" . "</b>";
    echo "<b>" . "<br>" . "netoCPdesdetabla--(" . $netodesdetablap . ")-------" . "<br>" . "</b>";
    echo "<b>" . "<br>" . "netoSP--(" . $netoSP . ")-------" . "<br>" . "</b>";
    echo "<b>" . "<br>" . "netoCP--(" . $netoCP . ")-------" . "<br>" . "</b>";
    echo "<b>" . "<br>" . "DiferenciaEnNetos--(" . $DiferenciaEnNetosCPySP . ")-------" . "<br>" . "</b>";
    /////////////////////*******************************************************************************************
    /////////////////////////////////////////**********************************************************************
    ////////////////////////****************************************************************************************
    /////////////////////////////////////////////////
    echo "<br>";
    echo "<b>" . "DE ACA HACIA ABAJO REVISAR" . "</b>";
    echo "<br>";
    
    $sumapercepcionesmasprevision = $sumapercepcionesCPmascomplemento + $DiferenciaEnNetosCPySP;
    echo "<br>";
    
    echo "<b>" . "suma percepcion mas prevision para calculo: " . "$sumapercepcionesmasprevision" . "</b>";
    echo "<br>";
    
    echo "<br>";
    echo "sietes salarios" . "($sietesalariosa)";
    echo "<br>";
    echo "<br>";
    echo "sietes salarios" . "($sietesalariosb)";
    echo "<br>";
    echo "<br>";
    echo "ZONA" . "$ZONA";
    echo "<br>";
    
    if ($ZONA == 1) {
        $sietesalarioscalculo = $sietesalariosa;
        $unsalariocalculo     = $unsalarioa;
    }
    if ($ZONA == 2) {
        $sietesalarioscalculo = $sietesalariosb;
        $unsalariocalculo     = $unsalariob;
    }
    if ($ZONA == 3) {
        $sietesalarioscalculo = $sietesalariosc;
        $unsalariocalculo     = $unsalarioc;
    }
    
    
    
    
    
    
    if ($ZONA == 1 or $ZONA == 2 or $ZONA == 3) {
        
        
        
        
        if (($sumapercepcionesmasprevision) < $sietesalarioscalculo) {
            echo "<br>";
            echo "<b>" . "si es menor a siete salarios la previson exenta es la diferencia en netos" . "</b>";
            echo "<br>";
            $P_PECP                   = $DiferenciaEnNetosCPySP;
            $P_PGCP                   = 0;
            $previsiontotalestaexenta = 1;
            $previsiontotalexenta     = $P_PECP;
        } else {
            echo "<br>";
            echo "<b>" . "si es mayor a siete salarios la previson exenta es un salario minimo" . "</b>";
            echo "<br>";
            $salarioporfactor = $unsalariocalculo * $factor2;
            $P_PECP           = round($salarioporfactor, 2);
            $P_PGCP           = round($DiferenciaEnNetosCPySP - $salarioporfactor, 2);
            
            if ($unsalariocalculo > $DiferenciaEnNetosCPySP) {
                $P_PECP               = $DiferenciaEnNetosCPySP;
                $P_PGCP               = 0;
                //   $previsiontotalestaexenta = 1;
                $previsiontotalexenta = $P_PECP;
                
            }
            $sumapercepcionesmasprevisionexenta = $sumapercepcionesCPmascomplemento + $P_PECP;
            //$previsiontotalestaexenta = 1;
            $previsiontotalexenta               = $P_PECP;
            echo "<br>";
            echo "<b>" . "la suma de las percepciones mas la prevision exenta es:  " . $sumapercepcionesmasprevisionexenta . "</b>";
            echo "<br>";
            
            
            if ($sumapercepcionesmasprevisionexenta < $sietesalarioscalculo) {
                echo "<br>";
                echo "<b>" . "la suma de las percepciones mas la prevision exenta es menor a siete salarios:" . "</b>";
                echo "<br>";
                $P_PECP               = $sietesalarioscalculo - $sumapercepcionesCPmascomplemento;
                $P_PGCP               = round($DiferenciaEnNetosCPySP - $P_PECP, 2);
                //$previsiontotalestaexenta = 1;
                $previsiontotalexenta = $P_PECP;
                
            }
            
            
        }
        
        
        
        echo "<br>" . "previson exenta" . $P_PECP . "<br>";
        echo "<br>";
        echo "previson gravada" . $P_PGCP . "<br>";
        $P_01CPMensual = ($P_01CP + $P_18CP + $P_19CP + $P_PGCP) * 2;
        echo "<br>";
        echo "monto para calcular isr:  " . $P_01CPMensual;
        echo "<br>";
        
        
    }
    
    
    ////////comparar el salario con las tablas isr///////////////////////////
    
    
    
    
    if ($P_01CPMensual >= $LimiteInferior and $P_01CPMensual <= $LimiteSuperior) {
        $P_01CPMensualMenosLimiteInferior = ($P_01CPMensual - $LimiteInferior) * (($PorCientoParaAplicarse) / 100);
    }
    
    
    if ($P_01CPMensual >= $LimiteInferior2 and $P_01CPMensual <= $LimiteSuperior2) {
        $P_01CPMensualMenosLimiteInferior = (($P_01CPMensual - $LimiteInferior2) * (($PorCientoParaAplicarse2) / 100)) + $CuotaFija2;
    }
    
    
    if ($P_01CPMensual >= $LimiteInferior3 and $P_01CPMensual <= $LimiteSuperior3) {
        $P_01CPMensualMenosLimiteInferior = (($P_01CPMensual - $LimiteInferior3) * (($PorCientoParaAplicarse3) / 100)) + $CuotaFija3;
    }
    
    
    if ($P_01CPMensual >= $LimiteInferior4 and $P_01CPMensual <= $LimiteSuperior4) {
        $P_01CPMensualMenosLimiteInferior = (($P_01CPMensual - $LimiteInferior4) * (($PorCientoParaAplicarse4) / 100)) + $CuotaFija4;
    }
    
    
    if ($P_01CPMensual >= $LimiteInferior5 and $P_01CPMensual <= $LimiteSuperior5) {
        $P_01CPMensualMenosLimiteInferior = (($P_01CPMensual - $LimiteInferior5) * (($PorCientoParaAplicarse5) / 100)) + $CuotaFija5;
    }
    
    
    
    if ($P_01CPMensual >= $LimiteInferior6 and $P_01CPMensual <= $LimiteSuperior6) {
        $P_01CPMensualMenosLimiteInferior = (($P_01CPMensual - $LimiteInferior6) * (($PorCientoParaAplicarse6) / 100)) + $CuotaFija6;
    }
    
    
    if ($P_01CPMensual >= $LimiteInferior7 and $P_01CPMensual <= $LimiteSuperior7) {
        $P_01CPMensualMenosLimiteInferior = (($P_01CPMensual - $LimiteInferior7) * (($PorCientoParaAplicarse7) / 100)) + $CuotaFija7;
    }
    
    
    if ($P_01CPMensual >= $LimiteInferior8) {
        $P_01CPMensualMenosLimiteInferior = (($P_01CPMensual - $LimiteInferior8) * (($PorCientoParaAplicarse8) / 100)) + $CuotaFija8;
    }
    
    ///////////////////Termina Comparacion Tablas ISR/////////////////////////////////////
    
    
    
    $P_01CPMensualMenosLimiteInferior = round($P_01CPMensualMenosLimiteInferior, 2);
    
    ///////////////////Comienza Comparación Tablas Subsidio al empleo////////////////////////
    
    
    if ($P_01CPMensual >= $desde and $P_01CPMensual <= $hasta) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde2 and $P_01CPMensual <= $hasta2) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio2;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde3 and $P_01CPMensual <= $hasta3) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio3;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde4 and $P_01CPMensual <= $hasta4) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio4;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde5 and $P_01CPMensual <= $hasta5) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio5;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde6 and $P_01CPMensual <= $hasta6) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio6;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde7 and $P_01CPMensual <= $hasta7) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio7;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde8 and $P_01CPMensual <= $hasta8) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio8;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde9 and $P_01CPMensual <= $hasta9) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio9;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde10 and $P_01CPMensual <= $hasta10) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior - $subsidio10;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    if ($P_01CPMensual >= $desde11) {
        $P_01CPMensualSubsidio = $P_01CPMensualMenosLimiteInferior;
        $ISRQuincenal          = $P_01CPMensualSubsidio / 2;
    }
    
    $ISRQuincenal = round($ISRQuincenal, 2);
    echo "<br>";
    echo "ISR(" . $ISRQuincenal . ")-------";
    echo "<br>";
    echo "este es el p01:  " . $P_01CP;
    
    if ($ISRQuincenal > 0) {
        
        
        if ($numerodeplazas > 1) {
            $P_01CPdobleplaza        = round($P_01CPdobleplaza, 2);
            $sumapercepcionesCPfinal = $P_01CPdobleplaza + $P_03dobleplaza + $P_18CPmasdeunaplaza + $P_19CPmasdeunaplaza;
            echo "<br>";
            echo "p-01 doble plaza" . $P_01CPdobleplaza;
            echo "<br>";
            echo "p-03 doble plaza" . $P_03dobleplaza;
            echo "<br>";
            echo "P_18CPmasdeunaplaza" . $P_18CPmasdeunaplaza;
            echo "<br>";
            echo "P_19CPmasdeunaplaza" . $P_19CPmasdeunaplaza;
        } else {
            
            $sumapercepcionesCPfinal = $P_01CP + $P_03 + $P_18CP + $P_19CP;
            echo "<br>";
            echo "<b>" . "P_01CPestaesta :  " . $P_01CP . "</b>";
            echo "<br>";
            echo "<br>";
            echo "<b>" . "P_03:    " . $P_03 . "</b>";
            echo "<br>";
            echo "<br>";
            echo "<b>" . "P_18:    " . $P_18CP . "</b>";
            echo "<br>";
            echo "<b>" . "P_19:    " . $P_19CP . "</b>";
            echo "<br>";
            echo "<b>" . "suma de percepciones prevision exenta final D:   " . "$previsionexentafinalpercepciones" . "</b>";
            echo "<br>";
            
            /* if($dividirmayorasalario == 1 or $dividirmenorasalario == 1)
            {
            echo "<br>";
            echo "Se dividio entre el factor y se tomo un salario como p01";
            echo "<br>";
            
            $P_01CPunsalario = $P_01/$factor;
            $sumapercepcionesCPfinal = $P_01CPunsalario+$P_03+$P_18CP+$P_19CP;
            
            }*/
            
            
        }
        
        $sumapercepcionessincalculoCPfinal     = $P_02 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 + $P_11 + $P_12 + $P_13 + $P_15 + $P_16 + $P_17 + $P_20 + $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 + $P_DI + $P_C1 + $P_C2 + $P_32 + $P_33 + $P_MC + $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47;
        $sumapercepcionesCPmascomplementofinal = $sumapercepcionesCPfinal + $sumapercepcionessincalculoCPfinal;
        
        
        $previsionexentafinalpercepciones = round($sumapercepcionesCPmascomplementofinal + $P_PGCP, 2);
        echo "<br>";
        echo "suma de percepciones totales isr mayor a cero:    " . "$previsionexentafinalpercepciones";
        echo "<br>";
        
        
        $sumadeduccionessincalculoCPfinal = $D_10 + $D_CB + $D_02 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15 + $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32 + $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42 + $D_01A + $ISRQuincenal;
        
        
        $sumadeduccionesCPfinal = $D_03CalculoCP + $D_04CalculoCP + $D_21CalculoCP + $D_22CalculoCP + $D_23CalculoCP;
        
        
        $previsionexentafinaldeducciones = $sumadeduccionessincalculoCPfinal + $sumadeduccionesCPfinal;
        
        echo "<br>";
        echo "<b>" . "suma de deducciones prevision exenta final isr mayor a cero:   " . "$previsionexentafinaldeducciones" . "</b>";
        echo "<br>";
        
        $netofinal = $previsionexentafinalpercepciones - $previsionexentafinaldeducciones;
        
        
        echo "<br>";
        echo "<b>" . "neto final isr mayor a cero:    " . "$netofinal" . "</b>";
        echo "<br>";
        
        $previsiontotalexenta = $netoSP - $netofinal;
        if ($previsiontotalexenta < 0) {
            echo "<br>";
            echo "La prevision total exenta es negativa";
            echo "<br>";
            $previsiontotalexenta = abs($previsiontotalexenta);
            echo "esta es la primera previson negativa:  " . $previsiontotalexenta;
            echo "<br>";
            if ($P_PGCP > 0) {
                $P_PGCP               = $P_PGCP - $previsiontotalexenta;
                $previsiontotalexenta = 0;
            }
            if ($P_PGCP <= 0) {
                $subsidio             = $subsidio - $previsiontotalexenta;
                $previsiontotalexenta = 0;
                echo "<br>";
                echo "nuevo subsidio" . $subsidio;
                echo "<br>";
            }
        }
        echo "<br>";
        echo "prevision exenta final " . "$previsiontotalexenta";
        echo "<br>";
        echo "<br>";
        
    }
    
    if ($ISRQuincenal < 0) {
        $subsidio = abs($ISRQuincenal);
        echo "<br>";
        echo "primer subsidio:  " . $subsidio;
        echo "<br>";
        
        if ($numerodeplazas > 1) {
            $P_01CPdobleplaza        = round($P_01CPdobleplaza, 2);
            $sumapercepcionesCPfinal = $P_01CPdobleplaza + $P_03dobleplaza + $P_18CPmasdeunaplaza + $P_19CPmasdeunaplaza;
            echo "<br>";
            echo "p-01 doble plaza" . $P_01CPdobleplaza;
            echo "<br>";
            echo "p-03 doble plaza" . $P_03dobleplaza;
            echo "<br>";
            echo "P_18CPmasdeunaplaza" . $P_18CPmasdeunaplaza;
            echo "<br>";
            echo "P_19CPmasdeunaplaza" . $P_19CPmasdeunaplaza;
        } else {
            
            $sumapercepcionesCPfinal = $P_01CP + $P_03 + $P_18CP + $P_19CP;
            echo "<br>";
            echo "<b>" . "P_01CP " . "P_01" . "</b>";
            echo "<br>";
            echo "<br>";
            echo "<b>" . "suma de percepciones prevision exenta final D:   " . "$previsionexentafinalpercepciones" . "</b>";
            echo "<br>";
            echo "<br>";
            echo "<b>" . "suma de percepciones prevision exenta final D:   " . "$previsionexentafinalpercepciones" . "</b>";
            echo "<br>";
            echo "<br>";
            echo "<b>" . "suma de percepciones prevision exenta final D:   " . "$previsionexentafinalpercepciones" . "</b>";
            echo "<br>";
            
            
        }
        
        $sumapercepcionessincalculoCPfinal     = $subsidio + $P_02 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 + $P_11 + $P_12 + $P_13 + $P_15 + $P_16 + $P_17 + $P_20 + $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 + $P_DI + $P_C1 + $P_C2 + $P_32 + $P_33 + $P_MC + $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47;
        $sumapercepcionesCPmascomplementofinal = $sumapercepcionesCPfinal + $sumapercepcionessincalculoCPfinal;
        
        
        $previsionexentafinalpercepciones = $sumapercepcionesCPmascomplementofinal + $P_PGCP;
        echo "<br>";
        echo "<b>" . "suma de percepciones prevision exenta final D:   " . "$previsionexentafinalpercepciones" . "</b>";
        echo "<br>";
        
        $sumadeduccionessincalculoCPfinal = $D_10 + $D_CB + $D_02 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 + $D_11 + $D_12 + $D_13 + $D_14 + $D_15 + $D_16 + $D_17 + $D_18 + $D_19 + $D_20 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 + $D_31 + $D_32 + $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 + $D_41 + $D_42 + $D_01A;
        
        $sumadeduccionesCPfinal = $D_03CalculoCP + $D_04CalculoCP + $D_21CalculoCP + $D_22CalculoCP + $D_23CalculoCP;
        
        $previsionexentafinaldeducciones = $sumadeduccionessincalculoCPfinal + $sumadeduccionesCPfinal;
        
        echo "<br>";
        echo "<b>" . "suma de deducciones prevision exenta final D:   " . "$previsionexentafinaldeducciones" . "</b>";
        echo "<br>";
        
        $netofinal = $previsionexentafinalpercepciones - $previsionexentafinaldeducciones;
        
        
        echo "<br>";
        echo "neto final prevision exenta final CP:   " . "$netofinal";
        echo "<br>";
        
        $previsiontotalexenta = $netoSP - $netofinal;
        
        if ($previsiontotalexenta < 0) {
            echo "<br>";
            echo "La prevision total exenta es negativa";
            echo "<br>";
            $previsiontotalexenta = abs($previsiontotalexenta);
            echo "esta es la primera previson negativa:  " . $previsiontotalexenta;
            echo "<br>";
            if ($P_PGCP > 0) {
                $P_PGCP               = $P_PGCP - $previsiontotalexenta;
                $previsiontotalexenta = 0;
            }
            if ($P_PGCP <= 0) {
                $subsidio             = $subsidio - $previsiontotalexenta;
                $previsiontotalexenta = 0;
                echo "<br>";
                echo "nuevo subsidio" . $subsidio;
                echo "<br>";
            }
            
            echo "previsiontotalexenta:  " . $previsiontotalexenta;
            
            $comparanetosfinales = ($netofinal + $previsiontotalexenta) - $netoSP;
            echo "compara netos finales:  " . $comparanetosfinales;
            //if()
            
            
            
            
        }
        
        echo "<br>";
        echo "prevision exenta final:   " . "$previsiontotalexenta";
        
        
        echo "<br>";
        echo "suma de percepciones:  " . $sumapercepcionesCPmascomplemento;
        echo "<br>";
        echo "conceptop prevision gravada:  " . $P_PGCP;
        echo "<br>";
        echo "ISR o Subsidio:    " . $subsidio;
        echo "<br>";
        echo "<b>" . "suma de percepciones prevision exenta final P:   " . "$previsionexentafinalpercepciones" . "</b>";
        echo "<br>";
        
        
        
        
        
    }
    
    
    
    
    
    
    ///////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////////////////////
    echo "<br>";
    echo "ISR QUINCENAL LINEA FINAl:" . $ISRQuincenal;
    echo "<br>";
    if ($DiferenciaEnNetosCPySP == 0) {
        $P_PGCP               = 0;
        $previsiontotalexenta = 0;
    }
    
    
    if ($ISRQuincenal < 0) {
        
        $D_01 = 0;
        echo "<br>";
        echo "se divide entre factor valor: " . $sedivideentrefactor;
        echo "<br>";
        
        
        if ($numerodeplazas > 1 and $empleado <> $empleadoisrdatos) {
            echo "<br>";
            echo "numero de plazas: " . $numerodeplazas;
            echo "<br>";
            echo "el numero es diferente";
            echo "<br>";
            
            $subsidio             = 0;
            $P_19CP               = round($P_19dobleplaza / $factor, 2);
            $previsiontotalexenta = $P_19dobleplaza - $P_19CP;
            $P_PGCP               = 0;
            $D_21CalculoCP        = 0;
            $D_22CalculoCP        = 0;
            $D_23CalculoCP        = 0;
            $D_03CalculoCP        = 0;
            $D_04CalculoCP        = 0;
            
            
            $P_01F = $P_01Fdobleplaza;
            $P_01A = $P_01Adobleplaza;
            $P_01B = $P_01Bdobleplaza;
            $P_01C = $P_01Cdobleplaza;
            $P_01D = $P_01Ddobleplaza;
            $P_01E = $P_01Edobleplaza;
            $P_18  = $P_18dobleplaza;
            $P_03  = $P_03dobleplaza;
            
        }
        if ($numerodeplazas > 1 and $empleado == $empleadoisrdatos) {
            
            
            if ($sedivideentrefactor == 1) {
                $P_19CP = round($P_19dobleplaza / $factor, 2);
                $P_01F  = $P_01Fdobleplaza / $factor;
                $P_01A  = $P_01Adobleplaza / $factor;
                $P_01B  = $P_01Bdobleplaza / $factor;
                $P_01C  = $P_01Cdobleplaza / $factor;
                $P_01D  = $P_01Ddobleplaza / $factor;
                $P_01E  = $P_01Edobleplaza / $factor;
                $P_18   = $P_18dobleplaza / $factor;
                $P_03   = $P_03dobleplaza;
                echo "<br>";
                echo "P18 divide entrefactor = 1: " . $P_18;
                echo "<br>";
                
            } else {
                
                $P_01F = $P_01Fdobleplaza;
                $P_01A = $P_01Adobleplaza;
                $P_01B = $P_01Bdobleplaza;
                $P_01C = $P_01Cdobleplaza;
                $P_01D = $P_01Ddobleplaza;
                $P_01E = $P_01Edobleplaza;
                $P_18  = $P_18dobleplaza;
                $P_03  = $P_03dobleplaza;
                $P_19  = $P_19dobleplaza;
                
            }
            
            
            
            
            
        }
        
        if ($sedivideentrefactor == 1) {
            echo "empleadoisrdatos:   " . $empleadoisrdatos;
            
            $P_19CP = round($P_19dobleplaza / $factor, 2);
            $P_01F  = $P_01Fdobleplaza / $factor;
            $P_01A  = $P_01Adobleplaza / $factor;
            $P_01B  = $P_01Bdobleplaza / $factor;
            $P_01C  = $P_01Cdobleplaza / $factor;
            $P_01D  = $P_01Ddobleplaza / $factor;
            $P_01E  = $P_01Edobleplaza / $factor;
            $P_18   = $P_18dobleplaza / $factor;
            $P_03   = $P_03dobleplaza;
            echo "<br>";
            echo "P18 divide entrefactor = 1: " . $P_18;
            echo "<br>";
        } else {
            
            $P_01F  = $P_01Fdobleplaza;
            $P_01A  = $P_01Adobleplaza;
            $P_01B  = $P_01Bdobleplaza;
            $P_01C  = $P_01Cdobleplaza;
            $P_01D  = $P_01Ddobleplaza;
            $P_01E  = $P_01Edobleplaza;
            $P_18   = $P_18dobleplaza;
            $P_03   = $P_03dobleplaza;
            $P_19CP = round($P_19dobleplaza / $factor, 2);
            echo "<br>";
            echo "P18: " . $P_18;
            echo "<br>";
            
        }
        if ($P_18dobleplaza == 0) {
            $P_18 = 0;
        } else {
            $P_18 = $P_18CP;
        }
        
        $P_19 = $P_19CP;
        
        $import = "INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24, D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A, TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO)


values('$RFC','$empleado','$periodo','$clavemvto','$P_01F','$P_02','$P_03','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
'$P_13','$subsidio','$P_15','$P_16','$P_17','$P_18','$P_19CP','$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30','$D_01','$D_10','$P_DI','$P_C1','$P_C2','$P_31','$P_32','$P_33','$D_CB','$D_02','$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06',
'$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP',
'$D_23CalculoCP','$D_24','$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31','$P_35','$P_38','$P_39',
'$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37','$P_01A','$P_01B','$P_01C','$P_01D','$P_01E','$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A','$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO','$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$fec_ingreso','$TIPOPER',
'$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS','$REGIMENPENSIONARIO')";
    }
    
    
    echo "<br>";
    echo "P1888999" . "$P_18CP";
    echo "<br>";
    
    
    if ($ISRQuincenal >= 0) {
        
        echo "<br>";
        echo "se divide entre factor valor: " . $sedivideentrefactor;
        echo "<br>";
        if ($numerodeplazas > 1 and $empleado <> $empleadoisrdatos) {
            echo "<br>";
            echo "numero de plazas: " . $numerodeplazas;
            echo "<br>";
            echo "el numero es diferente";
            echo "<br>";
            $ISRQuincenal = 0;
            echo "<br>";
            echo "p_19DOBLEPLAZA:  " . $P_19dobleplaza;
            echo "<br>";
            $P_19CP = round($P_19dobleplaza / $factor, 2);
            echo "<br>";
            echo "p_19DOBLEPLAZACP:  " . $P_19CP;
            echo "<br>";
            $previsiontotalexenta = $P_19dobleplaza - $P_19CP;
            $P_PGCP               = 0;
            $D_21CalculoCP        = 0;
            $D_22CalculoCP        = 0;
            $D_23CalculoCP        = 0;
            $D_03CalculoCP        = 0;
            $D_04CalculoCP        = 0;
            $P_01F                = $P_01Fdobleplaza;
            $P_01A                = $P_01Adobleplaza;
            $P_01B                = $P_01Bdobleplaza;
            $P_01C                = $P_01Cdobleplaza;
            $P_01D                = $P_01Ddobleplaza;
            $P_01E                = $P_01Edobleplaza;
            $P_18                 = $P_18dobleplaza;
            $P_03                 = $P_03dobleplaza;
            
        }
        
        
        if ($numerodeplazas > 1 and $empleado == $empleadoisrdatos) {
            
            echo "<br>";
            echo "numero de plazas: " . $numerodeplazas;
            echo "<br>";
            echo "el numero es igual";
            echo "<br>";
            
            $P_19CP = round($P_19dobleplaza / $factor, 2);
            echo "<br>";
            echo "p_19DOBLEPLAZA:  " . $P_19dobleplaza;
            echo "<br>";
            $P_19CP = round($P_19dobleplaza / $factor, 2);
            echo "<br>";
            $P_01F = $P_01Fdobleplaza / $factor;
            $P_01A = $P_01Adobleplaza / $factor;
            $P_01B = $P_01Bdobleplaza / $factor;
            $P_01C = $P_01Cdobleplaza / $factor;
            $P_01D = $P_01Ddobleplaza / $factor;
            $P_01E = $P_01Edobleplaza / $factor;
            $P_18  = $P_18dobleplaza;
            echo "<br>";
            echo "P18: " . $P_18;
            echo "<br>";
            
            $P_03 = $P_03dobleplaza;
            
            
            if ($sedivideentrefactor == 1) {
                echo "empleadoisrdatos:   " . $empleadoisrdatos;
                
                $P_19CP = round($P_19dobleplaza / $factor, 2);
                $P_01F  = $P_01Fdobleplaza / $factor;
                $P_01A  = $P_01Adobleplaza / $factor;
                $P_01B  = $P_01Bdobleplaza / $factor;
                $P_01C  = $P_01Cdobleplaza / $factor;
                $P_01D  = $P_01Ddobleplaza / $factor;
                $P_01E  = $P_01Edobleplaza / $factor;
                $P_18   = $P_18dobleplaza / $factor;
                $P_03   = $P_03dobleplaza;
                echo "<br>";
                echo "P18 divide entrefactor = 1: " . $P_18;
                echo "<br>";
            } else {
                
                $P_01F  = $P_01Fdobleplaza;
                $P_01A  = $P_01Adobleplaza;
                $P_01B  = $P_01Bdobleplaza;
                $P_01C  = $P_01Cdobleplaza;
                $P_01D  = $P_01Ddobleplaza;
                $P_01E  = $P_01Edobleplaza;
                $P_18   = $P_18dobleplaza;
                $P_03   = $P_03dobleplaza;
                $P_19CP = round($P_19dobleplaza / $factor, 2);
                echo "<br>";
                echo "P18: " . $P_18;
                echo "<br>";
                
            }
            
            
            
            
        }
        
        
        if ($sedivideentrefactor == 1) {
            echo "empleadoisrdatos:   " . $empleadoisrdatos;
            
            $P_19CP = round($P_19dobleplaza / $factor, 2);
            $P_01F  = $P_01Fdobleplaza / $factor;
            $P_01A  = $P_01Adobleplaza / $factor;
            $P_01B  = $P_01Bdobleplaza / $factor;
            $P_01C  = $P_01Cdobleplaza / $factor;
            $P_01D  = $P_01Ddobleplaza / $factor;
            $P_01E  = $P_01Edobleplaza / $factor;
            $P_18   = $P_18dobleplaza / $factor;
            $P_03   = $P_03dobleplaza;
            echo "<br>";
            echo "P18 divide entrefactor = 1: " . $P_18;
            echo "<br>";
        } else {
            
            $P_01F  = $P_01Fdobleplaza;
            $P_01A  = $P_01Adobleplaza;
            $P_01B  = $P_01Bdobleplaza;
            $P_01C  = $P_01Cdobleplaza;
            $P_01D  = $P_01Ddobleplaza;
            $P_01E  = $P_01Edobleplaza;
            $P_18   = $P_18dobleplaza;
            $P_03   = $P_03dobleplaza;
            $P_19CP = round($P_19dobleplaza / $factor, 2);
            echo "<br>";
            echo "P18: " . $P_18;
            echo "<br>";
            
        }
        
        $import = "INSERT into hojaicp(RFC, empleado, periodo, clavemvto, P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30, D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02, D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15, D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24, D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31, P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37, P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44, P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A, TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO, AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER, ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS, REGIMENPENSIONARIO)


values('$RFC','$empleado','$periodo','$clavemvto','$P_01F','$P_02','$P_03','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
'$P_13','$P_14','$P_15','$P_16','$P_17','$P_18','$P_19CP','$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30','$ISRQuincenal','$D_10','$P_DI','$P_C1','$P_C2','$P_31','$P_32','$P_33','$D_CB','$D_02','$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06',
'$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP',
'$D_23CalculoCP','$D_24','$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31','$P_35','$P_38','$P_39',
'$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37','$P_01A','$P_01B','$P_01C','$P_01D','$P_01E','$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A','$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO','$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$fec_ingreso','$TIPOPER',
'$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS','$REGIMENPENSIONARIO')";
        
        
    }
    
    mysql_query($import) or die(mysql_error());
    
    
    
    ///////////////////////////////CUADRAR NETOS
    $netohojai = mysql_query("select rfc,empleado,(P_01 + P_02 + P_03 + P_04 + P_05 + P_06 + P_07 + P_08 + P_09 + P_10 + P_11 + P_12 + P_13 + P_14 + P_15
+ P_16 + P_17 + P_18 + P_19 + P_20 + P_21 + P_22 + P_23 + P_24 + P_25 + P_26 + P_27 + P_28 + P_29 + P_30 +P_DI + P_C1
+ P_C2 + P_31 + P_32 + P_33 + P_MC + P_PG + P_PE + P_36 + P_37 + P_35 + P_38 + P_39 + P_40 + P_01A + P_01B + P_01C +
P_01D + P_01E + P_34 + P_41 + P_42 + P_43 + P_44 + P_45 + P_46 + P_47)as percepciones,(D_01 + D_10 + D_CB + D_02 + D_03 + D_04 + D_05 + D_06 + D_07 + D_08 + D_09 + D_11 + D_12 + D_13 + D_14 + D_15
+ D_16 + D_17 + D_18 + D_19 + D_20 + D_21 + D_22 + D_23 + D_24 + D_25 + D_26 + D_27 + D_28 + D_29 + D_30 + D_31 + D_32
+ D_33 + D_34 + D_35 + D_36 + D_37 + D_38 + D_39 + D_40 + D_41 + D_42 + D_01A)as deducciones from hojai where empleado = '$empleado'   order by empleado ");
    
    
    while ($rowhojai = mysql_fetch_array($netohojai)) {
        $percepcioneshojai = $rowhojai["percepciones"];
        $deduccioneshojai  = $rowhojai["deducciones"];
        
        
    }
    $netohojai = $percepcioneshojai - $deduccioneshojai;
    echo "<br>";
    echo "Percepcioneshojai: " . $percepcioneshojai;
    echo "<br>";
    echo "Deduccioneshojai: " . $deduccioneshojai;
    echo "<br>";
    echo "NetoHojai: " . $netohojai;
    echo "<br>";
    
    ///////////////////////////////CUADRAR NETOS
    $netohojaicp = mysql_query("select P_PE,rfc,empleado,(P_01 + P_02 + P_03 + P_04 + P_05 + P_06 + P_07 + P_08 + P_09 + P_10 + P_11 + P_12 + P_13 + P_14 + P_15
+ P_16 + P_17 + P_18 + P_19 + P_20 + P_21 + P_22 + P_23 + P_24 + P_25 + P_26 + P_27 + P_28 + P_29 + P_30 +P_DI + P_C1
+ P_C2 + P_31 + P_32 + P_33 + P_MC + P_PG + P_PE + P_36 + P_37 + P_35 + P_38 + P_39 + P_40 + P_01A + P_01B + P_01C +
P_01D + P_01E + P_34 + P_41 + P_42 + P_43 + P_44 + P_45 + P_46 + P_47)as percepciones,(D_01 + D_10 + D_CB + D_02 + D_03 + D_04 + D_05 + D_06 + D_07 + D_08 + D_09 + D_11 + D_12 + D_13 + D_14 + D_15
+ D_16 + D_17 + D_18 + D_19 + D_20 + D_21 + D_22 + D_23 + D_24 + D_25 + D_26 + D_27 + D_28 + D_29 + D_30 + D_31 + D_32
+ D_33 + D_34 + D_35 + D_36 + D_37 + D_38 + D_39 + D_40 + D_41 + D_42 + D_01A)as deducciones from hojaicp where empleado = '$empleado'   order by empleado ");
    
    
    while ($rowhojaicp = mysql_fetch_array($netohojaicp)) {
        $percepcioneshojaicp = $rowhojaicp["percepciones"];
        $deduccioneshojaicp  = $rowhojaicp["deducciones"];
        $P_PEhojaicp         = $rowhojaicp["P_PE"];
        
    }
    $netohojaicp = $percepcioneshojaicp - $deduccioneshojaicp;
    echo "<br>";
    echo "Percepcioneshojaicp: " . $percepcioneshojaicp;
    echo "<br>";
    echo "Deduccioneshojaicp: " . $deduccioneshojaicp;
    echo "<br>";
    echo "<br>";
    echo "NetoHojaicp: " . $netohojaicp;
    echo "<br>";
    
    $diferencianetoshojas = $netohojai - $netohojaicp;
    
    echo "NetoHojas diferencia: " . $diferencianetoshojas;
    echo "<br>";
    
    if ($diferencianetoshojas > 0) {
        $P_PEhojaicp           = $P_PEhojaicp + $diferencianetoshojas;
        $cuadrarnetospositivos = mysql_query("UPDATE hojaicp set P_PE = '$P_PEhojaicp' where empleado = '$empleado'   order by empleado ");
        
    }
    
    if ($diferencianetoshojas < 0 and $diferencianetoshojas > -0.2) {
        $P_PEhojaicp           = $P_PEhojaicp + $diferencianetoshojas;
        $cuadrarnetospositivos = mysql_query("UPDATE hojaicp set P_PE = '$P_PEhojaicp' where empleado = '$empleado'   order by empleado ");
        
    }
    
    //////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////
    
    
    
    
    
}
?>