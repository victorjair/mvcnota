<?php
session_start();
error_reporting(0);
set_time_limit(0);

include('configdatababase.php');

$numero = $_POST["numero"] ?? '';
$anual  = $_POST["anual"] ?? '';
$quincena = $anual . $numero;

$topesubsidio = 11492.66;
$subsidioparaelempleo = 536;

$insertarempleado = 0;

// ================== UMA ==================
$stmt = $conexion->prepare("SELECT * FROM umas WHERE periodo = ?");
$periodo = 2025;
$stmt->bind_param("i", $periodo);
$stmt->execute();
$umaddatos = $stmt->get_result();

while($rowumas = $umaddatos->fetch_assoc()) 
{ 
    $periodoumas = $rowumas["periodo"] ?? 0;
    $umadiaria = $rowumas["diario"] ?? 0;
}

// ================== SALARIO 2017 ==================
$stmt = $conexion->prepare("SELECT * FROM salariominimo WHERE ano = ?");
$ano2017q = 2017;
$stmt->bind_param("i", $ano2017q);
$stmt->execute();
$isrdatos2017 = $stmt->get_result();

while($rowisr2017 = $isrdatos2017->fetch_assoc()) 
{ 
   $ano2017 = $rowisr2017["ano"] ?? 0;
   $salariozonaa2017 = $rowisr2017["zonaa"] ?? 0;
}

// ================== SALARIO ==================
$stmt = $conexion->prepare("SELECT * FROM salariominimo WHERE ano = ?");
$stmt->bind_param("i", $ano2017q);
$stmt->execute();
$isrdatos = $stmt->get_result();

while($rowisr = $isrdatos->fetch_assoc()) 
{ 
   $ano = $rowisr["ano"] ?? 0;
   $salariozonaa = $rowisr["zonaa"] ?? 0;
}

// ================== ISSSTE ==================
$stmt = $conexion->prepare("SELECT * FROM issste");
$stmt->execute();
$issstedatos = $stmt->get_result();

while($rowissste = $issstedatos->fetch_assoc()) 
{ 
    $d03porcentaje = $rowissste["d03"] ?? 0;
    $d04porcentaje = $rowissste["d04"] ?? 0;
    $d21porcentaje = $rowissste["d21"] ?? 0;
    $d22porcentaje = $rowissste["d22"] ?? 0;
    $d23porcentaje = $rowissste["d23"] ?? 0;
    $factor = $rowissste["factor"] ?? 0;
    $factor2 = $rowissste["factor2"] ?? 0;
}

// ================== CALCULOS BASE ==================
$sietesalariosa2017 = (($salariozonaa2017*7)*15);
$unsalarioa2017 = (($salariozonaa2017*1)*15);
$diezsalarios2017 = ($unsalarioa2017 * 10);
$unsalarioissste2017 = $unsalarioa2017;

$sietesalariosa = (($salariozonaa2017*7)*15);
$unsalarioa = (($salariozonaa2017*1)*15);
$diezsalarios = ($unsalarioa2017 * 10);

$unsalarioissste = (($salariozonaa*1)*15);
$unauma = (($umadiaria*1)*15);
$diezumas = ($unauma * 10);
$sieteumas = ($unauma * 7);

// ================== QUERY PRINCIPAL ==================
$stmt = $conexion->prepare("
SELECT * FROM hojai 
WHERE numeroquincena = ? 
ORDER BY rfc
");

$stmt->bind_param("s", $quincena);
$stmt->execute();
$queryestadisticas = $stmt->get_result();

while($row = $queryestadisticas->fetch_assoc()) 
{
        // ================= VARIABLES ORIGINALES =================
        $numerodeplazas = 0;

        $RFC = $row["RFC"] ?? '';
        $empleado = $row["empleado"] ?? '';
        $periodo = $row["periodo"] ?? '';
        $clavemvto = $row["clavemvto"] ?? '';

        // ===== PERCEPCIONES =====
        $P_01F = $row["P_01"] ?? 0;
        $P_02 = $row["P_02"] ?? 0;
        $P_03 = $row["P_03"] ?? 0;
        $P_03dobleplaza = $row["P_03"] ?? 0;
        $P_04 = $row["P_04"] ?? 0;
        $P_05 = $row["P_05"] ?? 0;
        $P_06 = $row["P_06"] ?? 0;
        $P_07 = $row["P_07"] ?? 0;
        $P_08 = $row["P_08"] ?? 0;
        $P_09 = $row["P_09"] ?? 0;
        $P_10 = $row["P_10"] ?? 0;
        $P_11 = $row["P_11"] ?? 0;
        $P_12 = $row["P_12"] ?? 0;
        $P_13 = $row["P_13"] ?? 0;
        $P_14 = $row["P_14"] ?? 0;
        $P_15 = $row["P_15"] ?? 0;
        $P_16 = $row["P_16"] ?? 0;
        $P_17 = $row["P_17"] ?? 0;
        $P_18 = $row["P_18"] ?? 0;
        $P_18dobleplaza = $row["P_18"] ?? 0;
        $P_19 = $row["P_19"] ?? 0;
        $P_19dobleplaza = $row["P_19"] ?? 0;
        $P_20 = $row["P_20"] ?? 0;
        $P_21 = $row["P_21"] ?? 0;
        $P_22 = $row["P_22"] ?? 0;
        $P_23 = $row["P_23"] ?? 0;
        $P_24 = $row["P_24"] ?? 0;
        $P_25 = $row["P_25"] ?? 0;
        $P_26 = $row["P_26"] ?? 0;
        $P_27 = $row["P_27"] ?? 0;
        $P_28 = $row["P_28"] ?? 0;
        $P_29 = $row["P_29"] ?? 0;
        $P_30 = $row["P_30"] ?? 0;

        $P_DI = $row["P_DI"] ?? 0;
        $P_C1 = $row["P_C1"] ?? 0;
        $P_C2 = $row["P_C2"] ?? 0;

        $P_31 = $row["P_31"] ?? 0;
        $P_32 = $row["P_32"] ?? 0;
        $P_33 = $row["P_33"] ?? 0;
        $P_MC = $row["P_MC"] ?? 0;
        $P_PG = $row["P_PG"] ?? 0;
        $P_PE = $row["P_PE"] ?? 0;

        $P_34 = $row["P_34"] ?? 0;
        $P_35 = $row["P_35"] ?? 0;
        $P_36 = $row["P_36"] ?? 0;
        $P_37 = $row["P_37"] ?? 0;
        $P_38 = $row["P_38"] ?? 0;
        $P_39 = $row["P_39"] ?? 0;
        $P_40 = $row["P_40"] ?? 0;

        $P_41 = $row["P_41"] ?? 0;
        $P_42 = $row["P_42"] ?? 0;
        $P_43 = $row["P_43"] ?? 0;
        $P_44 = $row["P_44"] ?? 0;
        $P_45 = $row["P_45"] ?? 0;
        $P_46 = $row["P_46"] ?? 0;
        $P_47 = $row["P_47"] ?? 0;

        $P_53 = $row["P_53"] ?? 0;
        $P_54 = $row["P_54"] ?? 0;

        // ===== PERCEPCIONES EXTRA =====
        $P_01A = $row["P_01A"] ?? 0;
        $P_01B = $row["P_01B"] ?? 0;
        $P_01C = $row["P_01C"] ?? 0;
        $P_01D = $row["P_01D"] ?? 0;
        $P_01E = $row["P_01E"] ?? 0;

        // ===== DEDUCCIONES =====
        $D_01 = $row["D_01"] ?? 0;
        $D_01A = $row["D_01A"] ?? 0;
        $D_02 = $row["D_02"] ?? 0;
        $D_03 = $row["D_03"] ?? 0;
        $D_04 = $row["D_04"] ?? 0;
        $D_05 = $row["D_05"] ?? 0;
        $D_06 = $row["D_06"] ?? 0;
        $D_07 = $row["D_07"] ?? 0;
        $D_08 = $row["D_08"] ?? 0;
        $D_09 = $row["D_09"] ?? 0;
        $D_10 = $row["D_10"] ?? 0;

        $D_11 = $row["D_11"] ?? 0;
        $D_12 = $row["D_12"] ?? 0;
        $D_13 = $row["D_13"] ?? 0;
        $D_14 = $row["D_14"] ?? 0;
        $D_15 = $row["D_15"] ?? 0;
        $D_16 = $row["D_16"] ?? 0;
        $D_17 = $row["D_17"] ?? 0;
        $D_18 = $row["D_18"] ?? 0;
        $D_19 = $row["D_19"] ?? 0;
        $D_20 = $row["D_20"] ?? 0;

        $D_21 = $row["D_21"] ?? 0;
        $D_22 = $row["D_22"] ?? 0;
        $D_23 = $row["D_23"] ?? 0;
        $D_24 = $row["D_24"] ?? 0;
        $D_25 = $row["D_25"] ?? 0;
        $D_26 = $row["D_26"] ?? 0;
        $D_27 = $row["D_27"] ?? 0;
        $D_28 = $row["D_28"] ?? 0;
        $D_29 = $row["D_29"] ?? 0;
        $D_30 = $row["D_30"] ?? 0;

        $D_31 = $row["D_31"] ?? 0;
        $D_32 = $row["D_32"] ?? 0;
        $D_33 = $row["D_33"] ?? 0;
        $D_34 = $row["D_34"] ?? 0;
        $D_35 = $row["D_35"] ?? 0;
        $D_36 = $row["D_36"] ?? 0;
        $D_37 = $row["D_37"] ?? 0;
        $D_38 = $row["D_38"] ?? 0;
        $D_39 = $row["D_39"] ?? 0;
        $D_40 = $row["D_40"] ?? 0;

        $D_41 = $row["D_41"] ?? 0;
        $D_42 = $row["D_42"] ?? 0;
        $D_43 = $row["D_43"] ?? 0;
        $D_44 = $row["D_44"] ?? 0;
        $D_45 = $row["D_45"] ?? 0;
        $D_46 = $row["D_46"] ?? 0;
        $D_47 = $row["D_47"] ?? 0;
        $D_48 = $row["D_48"] ?? 0;
        $D_49 = $row["D_49"] ?? 0;
        $D_50 = $row["D_50"] ?? 0;
        $D_51 = $row["D_51"] ?? 0;

        // ================= CALCULOS =================

        $percepcionesdesdetabla = round(
            $P_01F + $P_02 + $P_03 + $P_04 + $P_05 + $P_06 + $P_07 + $P_08 + $P_09 + $P_10 +
            $P_11 + $P_12 + $P_13 + $P_14 + $P_15 + $P_16 + $P_17 + $P_18 + $P_19 + $P_20 +
            $P_21 + $P_22 + $P_23 + $P_24 + $P_25 + $P_26 + $P_27 + $P_28 + $P_29 + $P_30 +
            $P_DI + $P_C1 + $P_C2 + $P_31 + $P_32 + $P_33 + $P_MC + $P_PG + $P_PE +
            $P_36 + $P_37 + $P_35 + $P_38 + $P_39 + $P_40 +
            $P_01A + $P_01B + $P_01C + $P_01D + $P_01E +
            $P_34 + $P_41 + $P_42 + $P_43 + $P_44 + $P_45 + $P_46 + $P_47 + $P_53 + $P_54
        ,2);

        $deduccionesdesdetabla = round(
            $D_01 + $D_10 + $D_02 + $D_03 + $D_04 + $D_05 + $D_06 + $D_07 + $D_08 + $D_09 +
            $D_11 + $D_12 + $D_13 + $D_14 + $D_15 + $D_16 + $D_17 + $D_18 + $D_19 + $D_20 +
            $D_21 + $D_22 + $D_23 + $D_24 + $D_25 + $D_26 + $D_27 + $D_28 + $D_29 + $D_30 +
            $D_31 + $D_32 + $D_33 + $D_34 + $D_35 + $D_36 + $D_37 + $D_38 + $D_39 + $D_40 +
            $D_41 + $D_42 + $D_01A + $D_43 + $D_44 + $D_45 + $D_46 + $D_47 + $D_48 + $D_49 + $D_50 + $D_51
        ,2);

        $netodesdetabla = $percepcionesdesdetabla - $deduccionesdesdetabla;
		
        // ================= DOBLE PLAZA =================
        $stmt = $conexion->prepare("
        SELECT 
        sum(P_01) as p1,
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
        FROM hojai 
        WHERE rfc = ? AND numeroquincena = ?
        ");

        $stmt->bind_param("ss", $RFC, $quincena);
        $stmt->execute();
        $queryestadisticascontar = $stmt->get_result();

        while($rowcontar = $queryestadisticascontar->fetch_assoc()) 
        {
            $numerodeplazas = $rowcontar["contador"] ?? 0;

            $sumap1 = $rowcontar["p1"] ?? 0;
            $sumap1A = $rowcontar["P1A"] ?? 0;
            $sumap1B = $rowcontar["P1B"] ?? 0;
            $sumap1C = $rowcontar["P1C"] ?? 0;
            $sumap1D = $rowcontar["P1D"] ?? 0;
            $sumap1E = $rowcontar["P1E"] ?? 0;

            $sumap18 = $rowcontar["P118"] ?? 0;
            $sumap19 = $rowcontar["P119"] ?? 0;
            $sumap03 = $rowcontar["P13"] ?? 0;

            $sumad03 = $rowcontar["D03suma"] ?? 0;
            $sumad04 = $rowcontar["D04suma"] ?? 0;
            $sumad21 = $rowcontar["D21suma"] ?? 0;
            $sumad22 = $rowcontar["D22suma"] ?? 0;
            $sumad23 = $rowcontar["D23suma"] ?? 0;

            if($numerodeplazas > 1)
            {
                $P_01F = $sumap1;
                $P_01A = $sumap1A;
                $P_01B = $sumap1B;
                $P_01C = $sumap1C;
                $P_01D = $sumap1D;
                $P_01E = $sumap1E;

                $P_03 = $sumap03;
                $P_18 = $sumap18;
                $P_19 = $sumap19;

                $D_03 = $sumad03;
                $D_04 = $sumad04;
                $D_21 = $sumad21;
                $D_22 = $sumad22;
                $D_23 = $sumad23;

                // detectar empleado ISR
                $stmt2 = $conexion->prepare("
                SELECT empleado 
                FROM hojai 
                WHERE (D_01 > 0 OR P_14 > 0 OR D_03 > 0)
                AND rfc = ? AND numeroquincena = ?
                ORDER BY empleado
                ");
                $stmt2->bind_param("ss", $RFC, $quincena);
                $stmt2->execute();
                $resEmp = $stmt2->get_result();

                while($rowempleado = $resEmp->fetch_assoc()) {
                    $empleadoisrdatos = $rowempleado["empleado"] ?? '';
                }

                $masdeunaplaza = 1;
            }
        }

        // ================= SALARIO =================
        $P_01SP = ($P_01F + $P_01A + $P_01B + $P_01C + $P_01D + $P_01E);

        if($P_01SP <= $unsalarioa)
        {
            $P_01CPfactor = $P_01SP;

            $P_01Ffactor = round($P_01F,2);
            $P_01Afactor = round($P_01A,2);
            $P_01Bfactor = round($P_01B,2);
            $P_01Cfactor = round($P_01C,2);
            $P_01Dfactor = round($P_01D,2);
            $P_01Efactor = round($P_01E,2);

            $P_18CPfactor = round($P_18,2);
            $P_19CPfactor = round($P_19,2);
        }
        else
        {
            $P_01CPfactor = round($P_01SP/$factor,2);

            $P_01Ffactor = round($P_01F/$factor,2);
            $P_01Afactor = round($P_01A/$factor,2);
            $P_01Bfactor = round($P_01B/$factor,2);
            $P_01Cfactor = round($P_01C/$factor,2);
            $P_01Dfactor = round($P_01D/$factor,2);
            $P_01Efactor = round($P_01E/$factor,2);

            $P_18CPfactor = round($P_18/$factor,2);
            $P_19CPfactor = round($P_19/$factor,2);

            if($P_01CPfactor < $unsalarioa)
            {
                $P_01CPfactor = $unsalarioa;
            }
        }

        // ================= ISR INICIAL =================
        $sumapercepcionestemporal = $P_01CPfactor + $P_19CPfactor;
        $sumapercepcionestemporalmensual = round(($sumapercepcionestemporal * 2),2) + $P_18CPfactor;

        $stmt = $conexion->prepare("
        SELECT 
        round((? - LimiteInferior)*((PorCientoParaAplicarse)/100),2)+cuotafija as calculo 
        FROM isr 
        WHERE ? BETWEEN LimiteInferior AND Limitesuperior
        ");

        $stmt->bind_param("dd", $sumapercepcionestemporalmensual, $sumapercepcionestemporalmensual);
        $stmt->execute();
        $isrtabla = $stmt->get_result();

        while($rowisrtabla = $isrtabla->fetch_assoc()) 
        { 
            $ISRtemp = $rowisrtabla["calculo"] ?? 0;
        }

        if($sumapercepcionestemporalmensual <= $topesubsidio)
        {
            $ISRtemp = round($ISRtemp - $subsidioparaelempleo,2);
        }

        $ISRQuincenalTemporal = round($ISRtemp/2,2);

        if($ISRQuincenalTemporal < 0)
        {
            $ISRQuincenalTemporal = 0;
        }
		
        // ================= ISSSTE =================
        $baseCP = $P_01CPfactor + $P_03;

        if($baseCP < $unsalarioissste)
        {
            $baseCP = $unsalarioissste;
        }

        if($baseCP > $diezsalarios2017)
        {
            $baseCP = $diezsalarios2017;
        }

        $D_03CalculoCP = round($baseCP * $d03porcentaje,2);
        $D_04CalculoCP = round($baseCP * $d04porcentaje,2);
        $D_21CalculoCP = round($baseCP * $d21porcentaje,2);
        $D_22CalculoCP = round($baseCP * $d22porcentaje,2);
        $D_23CalculoCP = round($baseCP * $d23porcentaje,2);

        // ================= NETO CON PLAN =================
        $netoCP = ($percepcionesdesdetabla) - 
        ($deduccionesdesdetabla + $D_03CalculoCP + $D_04CalculoCP + $D_21CalculoCP + $D_22CalculoCP + $D_23CalculoCP + $ISRQuincenalTemporal);

        $DiferenciaEnNetosCPySP = $netodesdetabla - $netoCP;

        $sumapercepcionesmasprevision = $percepcionesdesdetabla + $DiferenciaEnNetosCPySP;
        $sueldonominal = $percepcionesdesdetabla;

        // ================= PREVISIÓN SOCIAL =================
        if($sumapercepcionesmasprevision < $sietesalariosa2017)
        {
            $P_PECP = $DiferenciaEnNetosCPySP;
            $P_PGCP = 0;
        }
        else
        {
            $P_PECP = $unsalarioissste2017;
            $P_PGCP = $DiferenciaEnNetosCPySP - $unsalarioissste2017;

            if($unsalarioissste2017 > $DiferenciaEnNetosCPySP)
            {
                $P_PECP = $DiferenciaEnNetosCPySP;
                $P_PGCP = 0;
            }

            if(($sueldonominal + $unsalarioissste2017) < $sietesalariosa2017)
            {
                $P_PGCP = round($sumapercepcionesmasprevision - $sietesalariosa2017,2);
                $P_PECP = round($DiferenciaEnNetosCPySP - $P_PGCP,2);
            }
        }

        // ================= ISR FINAL =================
        $P_01CPMensual = (($P_01CPfactor + $P_19CPfactor + $P_PGCP) * 2) + $P_18CPfactor;

        $stmt = $conexion->prepare("
        SELECT 
        round((? - LimiteInferior)*((PorCientoParaAplicarse)/100),2)+cuotafija as calculo 
        FROM isr 
        WHERE ? BETWEEN LimiteInferior AND Limitesuperior
        ");

        $stmt->bind_param("dd", $P_01CPMensual, $P_01CPMensual);
        $stmt->execute();
        $isrtabla2 = $stmt->get_result();

        while($rowisrtabla2 = $isrtabla2->fetch_assoc()) 
        { 
            $ISRFinal = $rowisrtabla2["calculo"] ?? 0;
        }

        if($P_01CPMensual <= $topesubsidio)
        {
            $ISRFinal = round($ISRFinal - $subsidioparaelempleo,2);
        }

        $ISRQuincenal = round($ISRFinal/2,2);

        if($ISRQuincenal < 0)
        {
            $ISRQuincenal = 0;
        }

        // ================= RESULTADOS FINALES =================
        $sumapercepcionesfinal = $percepcionesdesdetabla + $P_PGCP;

        $sumadeduccionesfinal = $deduccionesdesdetabla + 
        $D_03CalculoCP + $D_04CalculoCP + $D_21CalculoCP + $D_22CalculoCP + $D_23CalculoCP +
        $ISRQuincenal;

        $netofinal = $sumapercepcionesfinal - $sumadeduccionesfinal;

        $previsiontotalexenta = $netodesdetabla - $netofinal;

        // ================= OUTPUT =================
        echo "<pre>";
        echo "Empleado: $empleado\n";
        echo "RFC: $RFC\n";
        echo "Neto sin plan: $netodesdetabla\n";
        echo "Neto final: $netofinal\n";
        echo "Previsión exenta: $previsiontotalexenta\n";
        echo "-----------------------------\n";
        echo "</pre>";
    } // FIN WHILE PRINCIPAL