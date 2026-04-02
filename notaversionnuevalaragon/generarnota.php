<?php
/**
 * generarnota.php  — Versión optimizada
 *
 * Genera la Nota Técnica Quincenal (hojaicp) a partir de los datos de la hoja
 * de nómina (hojai).  El proceso realiza:
 *
 *  1.  Carga de parámetros fiscales: UMAs, salario mínimo 2017, porcentajes ISSSTE
 *      y factores de cálculo.
 *  2.  PRE-CARGA de la tabla ISR completa en un array PHP (elimina 2 queries por empleado).
 *  3.  PRE-CARGA de los totales por RFC (doble plaza) en un array indexado por RFC
 *      (elimina 1-2 queries por empleado).
 *  4.  Iteración por cada registro de `hojai` del periodo, haciendo todos los cálculos
 *      en PHP puro sin tocar la base de datos.
 *  5.  Acumulación de los VALUES en un buffer de BATCH INSERT (máx. 200 filas por lote)
 *      ejecutado dentro de una transacción → reduce escrituras de N a N/200.
 *  6.  Post-proceso de jubilados: DELETE + INSERT SELECT + 2 UPDATEs.
 *
 * OPTIMIZACIONES APLICADAS
 * ─────────────────────────
 *  • Tabla ISR en memoria   : 0 queries vs 2 queries por empleado.
 *  • Totales RFC pre-cargados: 0 queries vs 1-2 queries por empleado.
 *  • Batch INSERT (200 filas): 1 query cada 200 empleados vs 1 query por empleado.
 *  • Transacción única       : flush a disco al final, no en cada INSERT.
 *  • Consultas DML parametrizadas para los jubilados.
 *
 * @param POST string $numero   Número de quincena (ej. "01")
 * @param POST string $anual    Año de la quincena  (ej. "2025")
 * @requires configdatababase.php  Conexión MySQLi en $conexion
 */

// ============================================================
// HELPER: Prepara, enlaza y ejecuta una sentencia SQL
// ============================================================

/**
 * Ejecuta una sentencia SQL preparada y devuelve el result-set.
 *
 * @param mysqli $conexion
 * @param string $sql
 * @param string $types    Cadena de tipos para bind_param, vacía si no hay params.
 * @param array  $params   Valores a enlazar.
 * @return mysqli_result|bool
 */
function db_query(mysqli $conexion, string $sql, string $types = '', array $params = [])
{
    $stmt = $conexion->prepare($sql);
    if ($stmt === false) {
        die('Prepare failed: ' . $conexion->error . ' | SQL: ' . $sql);
    }
    if ($types !== '' && count($params) > 0) {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        die('Execute failed: ' . $stmt->error);
    }
    return $stmt->get_result();
}

// ============================================================
// HELPER: Calcula el ISR quincenal usando la tabla en memoria
// ============================================================

/**
 * Busca el tramo ISR en el array pre-cargado, aplica subsidio al empleo
 * si corresponde y devuelve el ISR quincenal (minimo 0).
 *
 * @param float $baseMensual   Monto mensual gravable.
 * @param array $tablaISR      Array precargado: [{LimiteInferior, LimiteSuperior,
 *                              PorCientoParaAplicarse, cuotafija}, ...]
 * @return float               ISR quincenal calculado.
 */
function calcularISRQuincenal(float $baseMensual, array $tablaISR): float
{
    foreach ($tablaISR as $tramo) {
        if ($baseMensual >= $tramo['LimiteInferior'] && $baseMensual <= $tramo['LimiteSuperior']) {
            $isr = round(
                ($baseMensual - $tramo['LimiteInferior']) * ($tramo['PorCientoParaAplicarse'] / 100)
                + $tramo['cuotafija'],
                2
            );
            if ($baseMensual <= TOPE_SUBSIDIO) {
                $isr = round($isr - SUBSIDIO_PARA_EMPLEO, 2);
            }
            $quincenal = round($isr / 2, 2);
            return $quincenal < 0 ? 0.0 : $quincenal;
        }
    }
    return 0.0;
}

// ============================================================
// INICIALIZACIÓN
// ============================================================

session_start();
error_reporting(0);
set_time_limit(0);

$numero   = $_POST['numero'];
$anual    = $_POST['anual'];
$quincena = $anual . $numero;

const TOPE_SUBSIDIO        = 11492.66;
const SUBSIDIO_PARA_EMPLEO = 536.21;
const BATCH_SIZE           = 200;

include('configdatababase.php');

// ============================================================
// BLOQUE PRINCIPAL
// ============================================================
if (!function_exists('mysql_query')) {

    // ----------------------------------------------------------
    // 1. PARÁMETROS FISCALES (4 queries únicas)
    // ----------------------------------------------------------
    $r = db_query($conexion, 'SELECT diario FROM umas WHERE periodo = 2025 LIMIT 1');
    $umadiaria = (float) mysqli_fetch_assoc($r)['diario'];

    $r = db_query($conexion, 'SELECT zonaa FROM salariominimo WHERE ano = 2017 LIMIT 1');
    $salariozonaa2017 = (float) mysqli_fetch_assoc($r)['zonaa'];

    $unsalarioa2017      = $salariozonaa2017 * 15;
    $sietesalariosa2017  = $salariozonaa2017 * 7 * 15;
    $diezsalarios2017    = $unsalarioa2017 * 10;
    $unsalarioissste2017 = $unsalarioa2017;
    $unsalarioa          = $unsalarioa2017;
    $unsalarioissste     = $unsalarioa2017;

    $r = db_query($conexion, 'SELECT d03,d04,d21,d22,d23,factor FROM issste LIMIT 1');
    $ri = mysqli_fetch_assoc($r);
    $d03porcentaje = (float)$ri['d03'];
    $d04porcentaje = (float)$ri['d04'];
    $d21porcentaje = (float)$ri['d21'];
    $d22porcentaje = (float)$ri['d22'];
    $d23porcentaje = (float)$ri['d23'];
    $factor        = (float)$ri['factor'];

    // ----------------------------------------------------------
    // 2. PRE-CARGA DE TABLA ISR EN MEMORIA
    //    Elimina 2 queries a la BD por cada empleado procesado.
    // ----------------------------------------------------------
    $tablaISR = [];
    $rISR = db_query($conexion, 'SELECT LimiteInferior, LimiteSuperior, PorCientoParaAplicarse, cuotafija FROM isr ORDER BY LimiteInferior');
    while ($fila = mysqli_fetch_assoc($rISR)) {
        $tablaISR[] = [
            'LimiteInferior'         => (float)$fila['LimiteInferior'],
            'LimiteSuperior'         => (float)$fila['LimiteSuperior'],
            'PorCientoParaAplicarse' => (float)$fila['PorCientoParaAplicarse'],
            'cuotafija'              => (float)$fila['cuotafija'],
        ];
    }

    // ----------------------------------------------------------
    // 3. PRE-CARGA DE TOTALES POR RFC (DOBLE PLAZA)
    //    Una sola query agrupa todos los RFC de la quincena.
    //    Elimina 1-2 queries por empleado.
    // ----------------------------------------------------------
    $totalesPorRFC  = [];
    $empleadoISRMap = [];

    $rTotales = db_query(
        $conexion,
        "SELECT rfc,
            COUNT(rfc)  AS contador,
            SUM(P_01)   AS p1,   SUM(P_01A) AS P1A, SUM(P_01B) AS P1B,
            SUM(P_01C)  AS P1C,  SUM(P_01D) AS P1D, SUM(P_01E) AS P1E,
            SUM(P_18)   AS P118, SUM(P_19)  AS P119,SUM(P_03)  AS P13,
            SUM(D_03)   AS D03s, SUM(D_04)  AS D04s,
            SUM(D_21)   AS D21s, SUM(D_22)  AS D22s, SUM(D_23) AS D23s
         FROM hojai
         WHERE numeroquincena = ?
         GROUP BY rfc",
        's', [$quincena]
    );
    while ($fila = mysqli_fetch_assoc($rTotales)) {
        $totalesPorRFC[$fila['rfc']] = $fila;
    }

    // Pre-cargar qué empleado de cada RFC con doble plaza tiene los datos de ISR/ISSSTE
    $rfcsDobles = array_keys(array_filter($totalesPorRFC, fn($t) => (int)$t['contador'] > 1));
    if (count($rfcsDobles) > 0) {
        $placeholders = implode(',', array_fill(0, count($rfcsDobles), '?'));
        $rEmpleados = db_query(
            $conexion,
            "SELECT rfc, empleado
             FROM hojai
             WHERE (D_01 > 0 OR P_14 > 0 OR D_03 > 0)
               AND numeroquincena = ?
               AND rfc IN ($placeholders)
             ORDER BY empleado",
            's' . str_repeat('s', count($rfcsDobles)),
            array_merge([$quincena], $rfcsDobles)
        );
        while ($fila = mysqli_fetch_assoc($rEmpleados)) {
            $empleadoISRMap[$fila['rfc']] = $fila['empleado'];
        }
    }

    // ----------------------------------------------------------
    // 4. ITERACIÓN PRINCIPAL — cero queries a BD por empleado
    // ----------------------------------------------------------

    // Columnas de hojaicp usadas en todos los INSERTs
    $columnasHojaicp = 'RFC, empleado, periodo, clavemvto,
        P_01,  P_02,  P_03,  P_04,  P_05,  P_06,  P_07,  P_08,  P_09,  P_10,  P_11,  P_12,
        P_13,  P_14,  P_15,  P_16,  P_17,  P_18,  P_19,
        P_20,  P_21,  P_22,  P_23,  P_24,  P_25,  P_26,  P_27,  P_28,  P_29,  P_30,
        D_01,  D_10,  P_DI,  P_C1,  P_C2,  P_31,  P_32,  P_33,  D_CB,  D_02,
        D_03,  D_04,  D_05,  D_06,  D_07,  D_08,  D_09,  D_11,  D_12,  D_13,  D_14,  D_15,
        D_16,  D_17,  D_18,  D_19,  D_20,  D_21,  D_22,  D_23,  D_24,
        D_25,  D_26,  D_27,  D_28,  P_MC,  P_PG,  P_PE,  P_36,  D_29,  P_37,  D_30,  D_31,
        P_35,  P_38,  P_39,  D_32,  D_33,  D_34,  D_35,  P_40,  D_36,  D_37,
        P_01A, P_01B, P_01C, P_01D, P_01E, P_34,  D_38,  P_41,  P_42,  P_43,  P_44,
        P_45,  P_46,  P_47,  D_39,  D_40,  D_41,  D_42,  D_01A,
        D_43,  D_44,  D_45,  D_46,  D_47,  D_48,  D_49,  D_50,
        TIPO,  QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO,
        AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER,
        ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS,
        REGIMENPENSIONARIO, numeroquincena, D_51, P_53, P_54';

    // Vacía el buffer ejecutando un batch INSERT dentro de transacción
    $flushInsertBuffer = function (mysqli $con, string $cols, array &$buffer) {
        if (empty($buffer)) return;
        $sql = "INSERT INTO hojaicp ($cols) VALUES " . implode(',', $buffer);
        $con->begin_transaction();
        if (!$con->query($sql)) {
            $con->rollback();
            die('Batch INSERT failed: ' . $con->error);
        }
        $con->commit();
        $buffer = [];
    };

    $insertBuffer = [];

    $resultHojai = db_query(
        $conexion,
        'SELECT * FROM hojai WHERE numeroquincena = ? ORDER BY rfc',
        's', [$quincena]
    );

    while ($row = mysqli_fetch_assoc($resultHojai)) {

        // ── Extraer campos ───────────────────────────────────────────────────────
        $RFC       = $row['RFC'];
        $empleado  = $row['empleado'];
        $periodo   = $row['periodo'];
        $clavemvto = $row['clavemvto'];

        $P_01F=(float)$row['P_01']; $P_01A=(float)$row['P_01A']; $P_01B=(float)$row['P_01B'];
        $P_01C=(float)$row['P_01C'];$P_01D=(float)$row['P_01D']; $P_01E=(float)$row['P_01E'];
        $P_02=(float)$row['P_02'];  $P_03=(float)$row['P_03'];   $P_04=(float)$row['P_04'];
        $P_05=(float)$row['P_05'];  $P_06=(float)$row['P_06'];   $P_07=(float)$row['P_07'];
        $P_08=(float)$row['P_08'];  $P_09=(float)$row['P_09'];   $P_10=(float)$row['P_10'];
        $P_11=(float)$row['P_11'];  $P_12=(float)$row['P_12'];   $P_13=(float)$row['P_13'];
        $P_14=(float)$row['P_14'];  $P_15=(float)$row['P_15'];   $P_16=(float)$row['P_16'];
        $P_17=(float)$row['P_17'];  $P_18=(float)$row['P_18'];   $P_19=(float)$row['P_19'];
        $P_20=(float)$row['P_20'];  $P_21=(float)$row['P_21'];   $P_22=(float)$row['P_22'];
        $P_23=(float)$row['P_23'];  $P_24=(float)$row['P_24'];   $P_25=(float)$row['P_25'];
        $P_26=(float)$row['P_26'];  $P_27=(float)$row['P_27'];   $P_28=(float)$row['P_28'];
        $P_29=(float)$row['P_29'];  $P_30=(float)$row['P_30'];   $P_31=(float)$row['P_31'];
        $P_32=(float)$row['P_32'];  $P_33=(float)$row['P_33'];   $P_34=(float)$row['P_34'];
        $P_35=(float)$row['P_35'];  $P_36=(float)$row['P_36'];   $P_37=(float)$row['P_37'];
        $P_38=(float)$row['P_38'];  $P_39=(float)$row['P_39'];   $P_40=(float)$row['P_40'];
        $P_41=(float)$row['P_41'];  $P_42=(float)$row['P_42'];   $P_43=(float)$row['P_43'];
        $P_44=(float)$row['P_44'];  $P_45=(float)$row['P_45'];   $P_46=(float)$row['P_46'];
        $P_47=(float)$row['P_47'];  $P_53=(float)$row['P_53'];   $P_54=(float)$row['P_54'];
        $P_DI=(float)$row['P_DI'];  $P_C1=(float)$row['P_C1'];   $P_C2=(float)$row['P_C2'];
        $P_MC=(float)$row['P_MC'];  $P_PG=(float)$row['P_PG'];   $P_PE=(float)$row['P_PE'];

        $D_01=(float)$row['D_01'];  $D_02=(float)$row['D_02'];   $D_03=(float)$row['D_03'];
        $D_04=(float)$row['D_04'];  $D_05=(float)$row['D_05'];   $D_06=(float)$row['D_06'];
        $D_07=(float)$row['D_07'];  $D_08=(float)$row['D_08'];   $D_09=(float)$row['D_09'];
        $D_10=(float)$row['D_10'];  $D_11=(float)$row['D_11'];   $D_12=(float)$row['D_12'];
        $D_13=(float)$row['D_13'];  $D_14=(float)$row['D_14'];   $D_15=(float)$row['D_15'];
        $D_16=(float)$row['D_16'];  $D_17=(float)$row['D_17'];   $D_18=(float)$row['D_18'];
        $D_19=(float)$row['D_19'];  $D_20=(float)$row['D_20'];   $D_21=(float)$row['D_21'];
        $D_22=(float)$row['D_22'];  $D_23=(float)$row['D_23'];   $D_24=(float)$row['D_24'];
        $D_25=(float)$row['D_25'];  $D_26=(float)$row['D_26'];   $D_27=(float)$row['D_27'];
        $D_28=(float)$row['D_28'];  $D_29=(float)$row['D_29'];   $D_30=(float)$row['D_30'];
        $D_31=(float)$row['D_31'];  $D_32=(float)$row['D_32'];   $D_33=(float)$row['D_33'];
        $D_34=(float)$row['D_34'];  $D_35=(float)$row['D_35'];   $D_36=(float)$row['D_36'];
        $D_37=(float)$row['D_37'];  $D_38=(float)$row['D_38'];   $D_39=(float)$row['D_39'];
        $D_40=(float)$row['D_40'];  $D_41=(float)$row['D_41'];   $D_42=(float)$row['D_42'];
        $D_43=(float)$row['D_43'];  $D_44=(float)$row['D_44'];   $D_45=(float)$row['D_45'];
        $D_46=(float)$row['D_46'];  $D_47=(float)$row['D_47'];   $D_48=(float)$row['D_48'];
        $D_49=(float)$row['D_49'];  $D_50=(float)$row['D_50'];   $D_51=(float)$row['D_51'];
        $D_CB=(float)$row['D_CB'];  $D_01A=(float)$row['D_01A'];

        $TIPO=$row['TIPO'];         $QUINCENA=$row['QUINCENA'];  $LAPSO=$row['LAPSO'];
        $PLANTEL=$row['PLANTEL'];   $NOPUESTO=$row['NOPUESTO'];  $LEIDO=$row['LEIDO'];
        $AP_PAT=$row['AP_PAT'];     $AP_MAT=$row['AP_MAT'];      $NOMBRE=$row['NOMBRE'];
        $CATEGORIA=$row['CATEGORIA'];$HORAS=$row['HORAS'];       $NIVEL=$row['NIVEL'];
        $FECHAOLD=$row['FECHAOLD']; $TIPOPER=$row['TIPOPER'];    $ZONA=$row['ZONA'];
        $SEMESTRE=$row['SEMESTRE']; $TPLANTEL=$row['TPLANTEL'];  $TIPOSIN=$row['TIPOSIN'];
        $MUTUAL=$row['MUTUAL'];     $FACORE=$row['FACORE'];
        $CEDULAIMSS=$row['CEDULAIMSS'];
        $REGIMENPENSIONARIO=$row['REGIMENPENSIONARIO'];

        // ── Inicializar variables doble plaza con valores individuales ────────────
        $P_01Fdobleplaza=$P_01F; $P_01Adobleplaza=$P_01A; $P_01Bdobleplaza=$P_01B;
        $P_01Cdobleplaza=$P_01C; $P_01Ddobleplaza=$P_01D;
        $P_03dobleplaza=$P_03;   $P_18dobleplaza=$P_18;   $P_19dobleplaza=$P_19;
        $D_03dobleplaza=$D_03;   $D_04dobleplaza=$D_04;
        $D_21dobleplaza=$D_21;   $D_22dobleplaza=$D_22;   $D_23dobleplaza=$D_23;
        $D_01dobleplaza=$D_01;
        $P_01SPdobleplaza = $P_01Fdobleplaza + $P_01Adobleplaza + $P_01Bdobleplaza
                          + $P_01Cdobleplaza + $P_01Ddobleplaza;

        // ── Totales sin plan ─────────────────────────────────────────────────────
        $percepcionesdesdetabla = round(
            $P_01F+$P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13
           +$P_14+$P_15+$P_16+$P_17+$P_18+$P_19+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26
           +$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_31+$P_32+$P_33+$P_MC+$P_PG+$P_PE
           +$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E
           +$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+$P_53+$P_54, 2);

        $percepcionesdesdetablacp = round(
            $P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_14
           +$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29
           +$P_30+$P_DI+$P_C1+$P_C2+$P_31+$P_32+$P_33+$P_MC+$P_PG+$P_PE+$P_36+$P_37+$P_35
           +$P_38+$P_39+$P_40+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+$P_53+$P_54, 2);

        $deduccionesdesdetabla = round(
            $D_01+$D_10+$D_CB+$D_02+$D_03+$D_04+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12
           +$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+$D_20+$D_21+$D_22+$D_23+$D_24+$D_25
           +$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38
           +$D_39+$D_40+$D_41+$D_42+$D_01A+$D_43+$D_44+$D_45+$D_46+$D_47+$D_48+$D_49+$D_50+$D_51, 2);

        $deduccionesdesdetablacp = round(
            $D_10+$D_CB+$D_02+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15
           +$D_16+$D_17+$D_18+$D_19+$D_20+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31
           +$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_01A
           +$D_43+$D_44+$D_45+$D_46+$D_47+$D_48+$D_49+$D_50+$D_51, 2);

        $netodesdetabla = $percepcionesdesdetabla - $deduccionesdesdetabla;

        // ── Doble plaza: usar array pre-cargado (sin query) ──────────────────────
        $totRFC          = $totalesPorRFC[$RFC] ?? null;
        $numerodeplazas  = $totRFC ? (int)$totRFC['contador'] : 1;
        $empleadoisrdatos = $empleadoISRMap[$RFC] ?? 0;

        if ($numerodeplazas > 1) {
            $P_01F=(float)$totRFC['p1'];   $P_01A=(float)$totRFC['P1A'];
            $P_01B=(float)$totRFC['P1B'];  $P_01C=(float)$totRFC['P1C'];
            $P_01D=(float)$totRFC['P1D'];  $P_01E=(float)$totRFC['P1E'];
            $P_03=(float)$totRFC['P13'];   $P_18=(float)$totRFC['P118'];
            $P_19=(float)$totRFC['P119'];
            $D_03=(float)$totRFC['D03s'];  $D_04=(float)$totRFC['D04s'];
            $D_21=(float)$totRFC['D21s'];  $D_22=(float)$totRFC['D22s'];
            $D_23=(float)$totRFC['D23s'];
        }

        // ── Factor de salario (Plan de Carrera) ───────────────────────────────────
        $P_01SP = $P_01F + $P_01A + $P_01B + $P_01C + $P_01D + $P_01E;

        if ($P_01SP <= $unsalarioa) {
            $P_01CPfactor      = $P_01SP;
            $P_01CPfactordoble = $P_01SPdobleplaza;
            $P_01Ffactordoble  = round($P_01Fdobleplaza, 2);
            $P_01Afactordoble  = round($P_01Adobleplaza, 2);
            $P_01Bfactordoble  = round($P_01Bdobleplaza, 2);
            $P_01Cfactordoble  = round($P_01Cdobleplaza, 2);
            $P_01Dfactordoble  = round($P_01Ddobleplaza, 2);
            $P_18CPfactor      = round($P_18, 2);
            $P_19CPfactor      = round($P_19, 2);
            $P_18CPfactordoble = round($P_18dobleplaza, 2);
            $P_19CPfactordoble = round($P_19dobleplaza, 2);
        } else {
            $P_01CPfactor      = round($P_01SP / $factor, 2);
            $P_01Ffactordoble  = round($P_01Fdobleplaza / $factor, 2);
            $P_01Afactordoble  = round($P_01Adobleplaza / $factor, 2);
            $P_01Bfactordoble  = round($P_01Bdobleplaza / $factor, 2);
            $P_01Cfactordoble  = round($P_01Cdobleplaza / $factor, 2);
            $P_01Dfactordoble  = round($P_01Ddobleplaza / $factor, 2);
            $P_18CPfactor      = round($P_18 / $factor, 2);
            $P_19CPfactor      = round($P_19 / $factor, 2);
            $P_01CPfactordoble = round($P_01SPdobleplaza / $factor, 2);
            $P_18CPfactordoble = round($P_18dobleplaza / $factor, 2);
            $P_19CPfactordoble = round($P_19dobleplaza / $factor, 2);
            if ($P_01CPfactor < $unsalarioa) {
                $P_01CPfactor      = $unsalarioa;
                $P_01CPfactordoble = $unsalarioa;
            }
        }

        // ── ISR provisional (array en memoria, sin query) ─────────────────────────
        $P_01CPfactor   = round($P_01CPfactor, 2);
        $baseISRMensual = round(($P_01CPfactor + $P_19CPfactor) * 2 + $P_18CPfactor, 2);
        $ISRQuincenalTemporal = calcularISRQuincenal($baseISRMensual, $tablaISR);

        // ── Deducciones ISSSTE ────────────────────────────────────────────────────
        $baseISSSTECP  = max($unsalarioissste, min($P_01CPfactor + $P_03, $diezsalarios2017));
        $D_03CalculoCP = round($baseISSSTECP * $d03porcentaje, 2);
        $D_04CalculoCP = round($baseISSSTECP * $d04porcentaje, 2);
        $D_21CalculoCP = round($baseISSSTECP * $d21porcentaje, 2);
        $D_22CalculoCP = round($baseISSSTECP * $d22porcentaje, 2);
        $D_23CalculoCP = round($baseISSSTECP * $d23porcentaje, 2);

        // ── Previsión social (3 casos normativos) ─────────────────────────────────
        if ($numerodeplazas > 1 && $empleado == $empleadoisrdatos) {
            $netoSPdobleplaza = ($percepcionesdesdetablacp+$P_01SPdobleplaza+$P_18dobleplaza+$P_19dobleplaza)
                              - ($deduccionesdesdetablacp+$D_03dobleplaza+$D_04dobleplaza+$D_21dobleplaza+$D_22dobleplaza+$D_23dobleplaza+$D_01dobleplaza);
            $netoCPdobleplaza = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble)
                              - ($deduccionesdesdetablacp+$D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$ISRQuincenalTemporal);
            $DiferenciaEnNetosCPySP = $netoSPdobleplaza - $netoCPdobleplaza;

        } elseif ($numerodeplazas > 1 && $empleado != $empleadoisrdatos) {
            $netoSPdobleplaza = ($percepcionesdesdetablacp+$P_01SPdobleplaza+$P_18dobleplaza+$P_19dobleplaza)
                              - ($deduccionesdesdetablacp+$D_03dobleplaza+$D_04dobleplaza+$D_21dobleplaza+$D_22dobleplaza+$D_23dobleplaza+$D_01dobleplaza);
            $netoCPdobleplaza = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble)
                              - ($deduccionesdesdetablacp+$D_03dobleplaza+$D_04dobleplaza+$D_21dobleplaza+$D_22dobleplaza+$D_23dobleplaza);
            $DiferenciaEnNetosCPySP = $netodesdetabla - $netoCPdobleplaza;

        } else {
            $netoCP = ($percepcionesdesdetablacp+$P_01CPfactordoble+$P_18CPfactordoble+$P_19CPfactordoble)
                    - ($deduccionesdesdetablacp+$D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$ISRQuincenalTemporal);
            $DiferenciaEnNetosCPySP = $netodesdetabla - $netoCP;
        }

        $sueldonominal              = $percepcionesdesdetablacp + $P_01CPfactordoble + $P_18CPfactordoble + $P_19CPfactordoble;
        $sumapercepcionesmasprevision = $sueldonominal + $DiferenciaEnNetosCPySP;

        if ($sumapercepcionesmasprevision < $sietesalariosa2017) {
            // Caso 1: toda la diferencia es exenta
            $P_PGCP               = 0;
            $previsiontotalexenta = $DiferenciaEnNetosCPySP;
            $P_PECP               = abs($DiferenciaEnNetosCPySP);
        } else {
            // Caso 2: exento = 1 SM
            $P_PECP = round($unsalarioissste2017, 2);
            $P_PGCP = round($DiferenciaEnNetosCPySP - $unsalarioissste2017, 2);
            if ($unsalarioissste2017 > $DiferenciaEnNetosCPySP) {
                $P_PECP               = $DiferenciaEnNetosCPySP;
                $P_PGCP               = 0;
                $previsiontotalexenta = $P_PECP;
            }
            // Caso 3: ajuste proporcional
            if (($sueldonominal + $unsalarioissste2017) < $sietesalariosa2017) {
                $P_PGCP = round($sumapercepcionesmasprevision - $sietesalariosa2017, 2);
                $P_PECP = round($DiferenciaEnNetosCPySP - $P_PGCP, 2);
            }
        }

        // ── ISR definitivo (array en memoria, sin query) ──────────────────────────
        $baseISRMensualFinal = round(($P_01CPfactor + $P_19CPfactor + $P_PGCP) * 2 + $P_18CPfactor, 2);
        $ISRQuincenal        = calcularISRQuincenal($baseISRMensualFinal, $tablaISR);

        // ── Neto final y previsión exenta definitiva ──────────────────────────────
        if ($numerodeplazas > 1 && $empleado == $empleadoisrdatos) {
            $sumadeduccionesCPfinal = $deduccionesdesdetablacp+$D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$ISRQuincenal;
            $d03c=$D_03CalculoCP; $d04c=$D_04CalculoCP; $d21c=$D_21CalculoCP; $d22c=$D_22CalculoCP; $d23c=$D_23CalculoCP;
            $isrAEscribir = $ISRQuincenal;
        } elseif ($numerodeplazas > 1 && $empleado != $empleadoisrdatos) {
            $sumadeduccionesCPfinal = $deduccionesdesdetablacp+$D_03dobleplaza+$D_04dobleplaza+$D_21dobleplaza+$D_22dobleplaza+$D_23dobleplaza;
            $d03c=$D_03dobleplaza; $d04c=$D_04dobleplaza; $d21c=$D_21dobleplaza; $d22c=$D_22dobleplaza; $d23c=$D_23dobleplaza;
            $isrAEscribir = $D_01;
        } else {
            $sumadeduccionesCPfinal = $deduccionesdesdetablacp+$D_03CalculoCP+$D_04CalculoCP+$D_21CalculoCP+$D_22CalculoCP+$D_23CalculoCP+$ISRQuincenal;
            $d03c=$D_03CalculoCP; $d04c=$D_04CalculoCP; $d21c=$D_21CalculoCP; $d22c=$D_22CalculoCP; $d23c=$D_23CalculoCP;
            $isrAEscribir = $ISRQuincenal;
        }

        $previsionexentafinalpercepciones = round($sueldonominal + $P_PGCP, 2);
        $netofinal            = $previsionexentafinalpercepciones - $sumadeduccionesCPfinal;
        $previsiontotalexenta = $netodesdetabla - $netofinal;

        // ── Ajuste de equilibrio de centavos ──────────────────────────────────────
        $netoshojaicpequilibrar = round(
            ($P_01Ffactordoble+$P_02+$P_03dobleplaza+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10
            +$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+$P_18CPfactordoble+$P_19CPfactordoble
            +$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30
            +$P_31+$P_32+$P_33+$P_PGCP+$previsiontotalexenta+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40
            +$P_01Afactordoble+$P_01Bfactordoble+$P_01Cfactordoble+$P_01Dfactordoble+$P_01E
            +$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+$P_53+$P_54)
           -($isrAEscribir+$D_10+$D_CB+$D_02+$d03c+$d04c+$D_05+$D_06+$D_07+$D_08+$D_09
            +$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+$D_20+$d21c+$d22c+$d23c
            +$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34+$D_35
            +$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46
            +$D_47+$D_48+$D_49+$D_50+$D_51),
            2
        );

        $previsiontotalexenta += round($netodesdetabla - $netoshojaicpequilibrar, 2);

        // ── Manejo de P_PE negativo: copiar registro original de hojai ────────────
        // Cuando la previsión exenta resulta negativa significa que el recálculo
        // con plan genera un neto mayor al original, lo que produce una diferencia
        // que no tiene sentido fiscal registrar como P_PE negativo.
        // En ese caso se descarta todo el cálculo y se inserta el registro
        // exactamente como viene de hojai, garantizando que los datos cuadren.
        //
        // Causas comunes del negativo:
        //   1. ISR con plan menor al ISR original (deducciones altas reducen base).
        //   2. Deducciones ISSSTE recalculadas menores a las originales (base topada).
        //   3. Doble plaza: neto combinado supera al neto individual de referencia.
        //   4. Acumulación de diferencias de centavos en el ajuste de equilibrio.
        if ($previsiontotalexenta < 0) {
            // Usar los valores originales de hojai sin ningún recálculo
            $ro = $row; // $row sigue apuntando al registro actual del while
            $insertBuffer[] = "(
                '{$ro['RFC']}','{$ro['empleado']}','{$ro['periodo']}','{$ro['clavemvto']}',
                '{$ro['P_01']}','{$ro['P_02']}','{$ro['P_03']}','{$ro['P_04']}','{$ro['P_05']}','{$ro['P_06']}',
                '{$ro['P_07']}','{$ro['P_08']}','{$ro['P_09']}','{$ro['P_10']}','{$ro['P_11']}','{$ro['P_12']}',
                '{$ro['P_13']}','{$ro['P_14']}','{$ro['P_15']}','{$ro['P_16']}','{$ro['P_17']}',
                '{$ro['P_18']}','{$ro['P_19']}','{$ro['P_20']}','{$ro['P_21']}','{$ro['P_22']}',
                '{$ro['P_23']}','{$ro['P_24']}','{$ro['P_25']}','{$ro['P_26']}','{$ro['P_27']}',
                '{$ro['P_28']}','{$ro['P_29']}','{$ro['P_30']}',
                '{$ro['D_01']}','{$ro['D_10']}','{$ro['P_DI']}','{$ro['P_C1']}','{$ro['P_C2']}',
                '{$ro['P_31']}','{$ro['P_32']}','{$ro['P_33']}','{$ro['D_CB']}','{$ro['D_02']}',
                '{$ro['D_03']}','{$ro['D_04']}','{$ro['D_05']}','{$ro['D_06']}','{$ro['D_07']}',
                '{$ro['D_08']}','{$ro['D_09']}','{$ro['D_11']}','{$ro['D_12']}','{$ro['D_13']}',
                '{$ro['D_14']}','{$ro['D_15']}','{$ro['D_16']}','{$ro['D_17']}','{$ro['D_18']}',
                '{$ro['D_19']}','{$ro['D_20']}','{$ro['D_21']}','{$ro['D_22']}','{$ro['D_23']}','{$ro['D_24']}',
                '{$ro['D_25']}','{$ro['D_26']}','{$ro['D_27']}','{$ro['D_28']}',
                '{$ro['P_MC']}','{$ro['P_PG']}','{$ro['P_PE']}','{$ro['P_36']}','{$ro['D_29']}',
                '{$ro['P_37']}','{$ro['D_30']}','{$ro['D_31']}','{$ro['P_35']}','{$ro['P_38']}',
                '{$ro['P_39']}','{$ro['D_32']}','{$ro['D_33']}','{$ro['D_34']}','{$ro['D_35']}',
                '{$ro['P_40']}','{$ro['D_36']}','{$ro['D_37']}',
                '{$ro['P_01A']}','{$ro['P_01B']}','{$ro['P_01C']}','{$ro['P_01D']}','{$ro['P_01E']}',
                '{$ro['P_34']}','{$ro['D_38']}','{$ro['P_41']}','{$ro['P_42']}','{$ro['P_43']}',
                '{$ro['P_44']}','{$ro['P_45']}','{$ro['P_46']}','{$ro['P_47']}',
                '{$ro['D_39']}','{$ro['D_40']}','{$ro['D_41']}','{$ro['D_42']}','{$ro['D_01A']}',
                '{$ro['D_43']}','{$ro['D_44']}','{$ro['D_45']}','{$ro['D_46']}','{$ro['D_47']}',
                '{$ro['D_48']}','{$ro['D_49']}',{$ro['D_50']},
                '{$ro['TIPO']}','{$ro['QUINCENA']}','{$ro['LAPSO']}','{$ro['PLANTEL']}',
                '{$ro['NOPUESTO']}','{$ro['LEIDO']}','{$ro['AP_PAT']}','{$ro['AP_MAT']}',
                '{$ro['NOMBRE']}','{$ro['CATEGORIA']}','{$ro['HORAS']}','{$ro['NIVEL']}',
                '{$ro['FECHAOLD']}','{$ro['TIPOPER']}','{$ro['ZONA']}','{$ro['SEMESTRE']}',
                '{$ro['TPLANTEL']}','{$ro['TIPOSIN']}','{$ro['MUTUAL']}','{$ro['FACORE']}',
                '{$ro['CEDULAIMSS']}','{$ro['REGIMENPENSIONARIO']}',
                '$quincena','{$ro['D_51']}','{$ro['P_53']}','{$ro['P_54']}'
            )";
        } else {
        // ── P_PE positivo: insertar con valores recalculados ──────────────────────
        $insertBuffer[] = "(
            '$RFC','$empleado','$periodo','$clavemvto',
            '$P_01Ffactordoble','$P_02','$P_03dobleplaza','$P_04','$P_05','$P_06',
            '$P_07','$P_08','$P_09','$P_10','$P_11','$P_12','$P_13','$P_14','$P_15',
            '$P_16','$P_17','$P_18CPfactordoble','$P_19CPfactordoble','$P_20','$P_21',
            '$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30',
            '$isrAEscribir','$D_10','$P_DI','$P_C1','$P_C2','$P_31','$P_32','$P_33','$D_CB','$D_02',
            '$d03c','$d04c','$D_05','$D_06','$D_07','$D_08','$D_09','$D_11','$D_12',
            '$D_13','$D_14','$D_15','$D_16','$D_17','$D_18','$D_19','$D_20',
            '$d21c','$d22c','$d23c','$D_24','$D_25','$D_26','$D_27','$D_28',
            '$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31',
            '$P_35','$P_38','$P_39','$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37',
            '$P_01Afactordoble','$P_01Bfactordoble','$P_01Cfactordoble','$P_01Dfactordoble','$P_01E',
            '$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47',
            '$D_39','$D_40','$D_41','$D_42','$D_01A',
            '$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49',$D_50,
            '$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO',
            '$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$FECHAOLD','$TIPOPER',
            '$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS',
            '$REGIMENPENSIONARIO','$quincena','$D_51','$P_53','$P_54'
        )";
        } // fin if previsiontotalexenta < 0

        // Vaciar buffer cada BATCH_SIZE filas
        if (count($insertBuffer) >= BATCH_SIZE) {
            $flushInsertBuffer($conexion, $columnasHojaicp, $insertBuffer);
        }

    } // fin while

    // Ultimo lote (puede tener < BATCH_SIZE filas)
    $flushInsertBuffer($conexion, $columnasHojaicp, $insertBuffer);

    // ----------------------------------------------------------
    // 5. POST-PROCESO: JUBILADOS (4 queries, se ejecutan una sola vez)
    // ----------------------------------------------------------
    db_query($conexion,
        "DELETE FROM hojaicp WHERE numeroquincena = ?
         AND empleado IN (SELECT CAST(Numero_Empleado AS UNSIGNED) FROM jubilados)",
        's', [$quincena]
    );

    db_query($conexion,
        "INSERT INTO hojaicp ($columnasHojaicp)
         SELECT RFC,empleado,periodo,clavemvto,
            P_01,P_02,P_03,P_04,P_05,P_06,P_07,P_08,P_09,P_10,P_11,P_12,
            P_13,P_14,P_15,P_16,P_17,P_18,P_19,P_20,P_21,P_22,P_23,P_24,P_25,P_26,
            P_27,P_28,P_29,P_30,D_01,D_10,P_DI,P_C1,P_C2,P_31,P_32,P_33,D_CB,D_02,
            D_03,D_04,D_05,D_06,D_07,D_08,D_09,D_11,D_12,D_13,D_14,D_15,D_16,D_17,
            D_18,D_19,D_20,D_21,D_22,D_23,D_24,D_25,D_26,D_27,D_28,P_MC,P_PG,P_PE,
            P_36,D_29,P_37,D_30,D_31,P_35,P_38,P_39,D_32,D_33,D_34,D_35,P_40,D_36,D_37,
            P_01A,P_01B,P_01C,P_01D,P_01E,P_34,D_38,P_41,P_42,P_43,P_44,P_45,P_46,P_47,
            D_39,D_40,D_41,D_42,D_01A,D_43,D_44,D_45,D_46,D_47,D_48,D_49,D_50,
            TIPO,QUINCENA,LAPSO,PLANTEL,NOPUESTO,LEIDO,AP_PAT,AP_MAT,NOMBRE,CATEGORIA,
            HORAS,NIVEL,FECHAOLD,TIPOPER,ZONA,SEMESTRE,TPLANTEL,TIPOSIN,MUTUAL,FACORE,
            CEDULAIMSS,REGIMENPENSIONARIO,?,D_51,P_53,P_54
         FROM hojai WHERE numeroquincena = ?
           AND empleado IN (SELECT CAST(Numero_Empleado AS UNSIGNED) FROM jubilados)",
        'ss', [$quincena, $quincena]
    );

    db_query($conexion,
        "UPDATE hojaicp SET P_PE = P_14 + P_PE WHERE numeroquincena = ? AND P_14 > 0",
        's', [$quincena]
    );
    db_query($conexion,
        "UPDATE hojaicp SET P_14 = 0 WHERE numeroquincena = ? AND P_14 > 0",
        's', [$quincena]
    );

} // fin bloque MySQLi

echo '<center><b>Nota Técnica Generada Correctamente</b></center>';