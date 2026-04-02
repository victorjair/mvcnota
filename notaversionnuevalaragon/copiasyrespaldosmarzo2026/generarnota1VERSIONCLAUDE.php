<?php
/**
 * generarnota.php
 * 
 * Genera la Nota Técnica Quincenal (hojaicp) a partir de los datos de la hoja
 * de nómina (hojai). El proceso realiza:
 *
 *  1. Carga de parámetros fiscales: UMAs, salario mínimo 2017, porcentajes ISSSTE,
 *     factores de cálculo y tabla de ISR.
 *  2. Iteración por cada registro de `hojai` del periodo solicitado, ordenado por RFC.
 *  3. Detección de doble plaza: si un RFC tiene más de un registro en la quincena,
 *     los conceptos afectados (P_01, P_03, P_18, P_19, D_03, D_04, D_21-D_23) se
 *     suman para representar el total del trabajador.
 *  4. Cálculo del factor de salario (PLAN): si P_01SP supera un salario mínimo
 *     quincenalizado, se divide entre el factor configurado en la tabla `issste`.
 *  5. Cálculo de ISR provisional y definitivo usando la tabla `isr`, aplicando
 *     el subsidio al empleo cuando corresponde.
 *  6. Cálculo de deducciones ISSSTE (D_03, D_04, D_21, D_22, D_23) sobre la base
 *     topada entre un salario mínimo y diez salarios mínimos 2017.
 *  7. Cálculo de Previsión Social: determinación del monto exento (P_PE) y gravado
 *     (P_PG) según los tres casos normativos (< 7 SM, entre 1 y 7 SM, resto).
 *  8. Ajuste de equilibrio de neto: corrección centavera de la previsión exenta
 *     para que el neto calculado coincida con el neto de origen.
 *  9. Inserción del registro resultante en `hojaicp`.
 * 10. Post-proceso de jubilados: los empleados en la tabla `jubilados` se copianen
 *     `hojaicp` directamente desde `hojai`, eliminando la versión calculada, y se
 *     traspasa P_14 a P_PE.
 *
 * @param POST string $numero   Número de quincena (ej. "01")
 * @param POST string $anual    Año de la quincena (ej. "2025")
 *
 * @requires configdatababase.php  Conexión MySQLi en la variable $conexion
 */

// ============================================================
// HELPER: Ejecuta una consulta preparada y devuelve el result-set
// ============================================================

/**
 * Prepara y ejecuta una sentencia SQL con parámetros opcionales.
 *
 * @param mysqli $conexion  Conexión activa a la base de datos.
 * @param string $sql       Sentencia SQL con marcadores "?" si se usan params.
 * @param string $types     Cadena de tipos para bind_param (ej. "si").
 * @param array  $params    Valores a enlazar, en el mismo orden que los "?".
 *
 * @return mysqli_result|bool  Result-set del SELECT, o TRUE para DML.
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
// INICIALIZACIÓN
// ============================================================

session_start();
error_reporting(0);
set_time_limit(0);

// Parámetros de entrada
$numero   = $_POST['numero'];
$anual    = $_POST['anual'];
$quincena = $anual . $numero;   // Clave combinada de periodo, ej. "202501"

// Constantes fiscales fijas
const TOPE_SUBSIDIO          = 11492.66; // Tope mensual para aplicar subsidio al empleo
const SUBSIDIO_PARA_EMPLEO   = 536;      // Monto del subsidio al empleo (mensual)

// Indicador de empleado con previsión negativa ya insertado
$insertarempleado = 0;

// Conexión a la base de datos
include('configdatababase.php');

// ============================================================
// BLOQUE PRINCIPAL: sólo se ejecuta con MySQLi disponible
// ============================================================
if (!function_exists('mysql_query')) {

    // ----------------------------------------------------------
    // 1. CARGA DE PARÁMETROS FISCALES
    // ----------------------------------------------------------

    // 1a. UMA diaria vigente (periodo 2025)
    $resultUma = db_query($conexion, 'SELECT diario FROM umas WHERE periodo = 2025 LIMIT 1');
    $rowUma    = mysqli_fetch_assoc($resultUma);
    $umadiaria = (float) $rowUma['diario'];

    // Derivados de la UMA para topeo de ISSSTE
    $unauma    = $umadiaria * 15;    // UMA quincenalizada
    $diezumas  = $unauma * 10;
    $sieteumas = $unauma * 7;

    // 1b. Salario mínimo zona A 2017 (base normativa para cálculos de ISSSTE e ISR)
    // NOTA: se consulta una sola vez; las dos consultas originales eran idénticas.
    $resultSalMin = db_query($conexion, 'SELECT zonaa FROM salariominimo WHERE ano = 2017 LIMIT 1');
    $rowSalMin    = mysqli_fetch_assoc($resultSalMin);
    $salariozonaa2017 = (float) $rowSalMin['zonaa'];

    // Equivalentes quincenales del salario mínimo 2017
    $sietesalariosa2017 = $salariozonaa2017 * 7  * 15;
    $unsalarioa2017     = $salariozonaa2017 * 1  * 15;
    $diezsalarios2017   = $unsalarioa2017   * 10;
    $unsalarioissste2017 = $unsalarioa2017;

    // Alias usados internamente para los umbrales de plan de carrera
    $unsalarioa      = $unsalarioa2017;
    $unsalarioissste = $unsalarioa2017;

    // 1c. Porcentajes y factores ISSSTE
    $resultIssste = db_query($conexion, 'SELECT d03, d04, d21, d22, d23, factor, factor2 FROM issste LIMIT 1');
    $rowIssste    = mysqli_fetch_assoc($resultIssste);
    $d03porcentaje = (float) $rowIssste['d03'];
    $d04porcentaje = (float) $rowIssste['d04'];
    $d21porcentaje = (float) $rowIssste['d21'];
    $d22porcentaje = (float) $rowIssste['d22'];
    $d23porcentaje = (float) $rowIssste['d23'];
    $factor        = (float) $rowIssste['factor'];
    // $factor2    = (float) $rowIssste['factor2'];  // Reservado para uso futuro

    // ----------------------------------------------------------
    // 2. ITERACIÓN PRINCIPAL: un registro de hojai por vuelta
    //    Ordenado por RFC para agrupar dobles plazas de forma
    //    contigua y reutilizar variables de la primera plaza.
    // ----------------------------------------------------------
    $resultHojai = db_query(
        $conexion,
        "SELECT * FROM hojai WHERE numeroquincena = ? ORDER BY rfc",
        's',
        [$quincena]
    );

    while ($row = mysqli_fetch_assoc($resultHojai)) {

        // Reinicio del indicador de inserción negativa por empleado
        $insertarempleado = 0;

        // ------------------------------------------------------
        // 2a. EXTRACCIÓN DE CAMPOS DEL REGISTRO
        // ------------------------------------------------------

        // Identificadores del empleado
        $RFC      = $row['RFC'];
        $empleado = $row['empleado'];
        $periodo  = $row['periodo'];
        $clavemvto = $row['clavemvto'];

        // Percepciones (P_*)
        $P_01F  = $row['P_01'];   // Sueldo base (componente F)
        $P_01A  = $row['P_01A'];
        $P_01B  = $row['P_01B'];
        $P_01C  = $row['P_01C'];
        $P_01D  = $row['P_01D'];
        $P_01E  = $row['P_01E'];
        $P_02   = $row['P_02'];
        $P_03   = $row['P_03'];
        $P_04   = $row['P_04'];   $P_05 = $row['P_05'];   $P_06 = $row['P_06'];
        $P_07   = $row['P_07'];   $P_08 = $row['P_08'];   $P_09 = $row['P_09'];
        $P_10   = $row['P_10'];   $P_11 = $row['P_11'];   $P_12 = $row['P_12'];
        $P_13   = $row['P_13'];   $P_14 = $row['P_14'];   $P_15 = $row['P_15'];
        $P_16   = $row['P_16'];   $P_17 = $row['P_17'];
        $P_18   = $row['P_18'];   // Aguinaldo proporcional / prima vacacional quincenalizada
        $P_19   = $row['P_19'];   // Quinquenios / antigüedad
        $P_20   = $row['P_20'];   $P_21 = $row['P_21'];   $P_22 = $row['P_22'];
        $P_23   = $row['P_23'];   $P_24 = $row['P_24'];   $P_25 = $row['P_25'];
        $P_26   = $row['P_26'];   $P_27 = $row['P_27'];   $P_28 = $row['P_28'];
        $P_29   = $row['P_29'];   $P_30 = $row['P_30'];
        $P_31   = $row['P_31'];   $P_32 = $row['P_32'];   $P_33 = $row['P_33'];
        $P_34   = $row['P_34'];   $P_35 = $row['P_35'];   $P_36 = $row['P_36'];
        $P_37   = $row['P_37'];   $P_38 = $row['P_38'];   $P_39 = $row['P_39'];
        $P_40   = $row['P_40'];
        $P_41   = $row['P_41'];   $P_42 = $row['P_42'];   $P_43 = $row['P_43'];
        $P_44   = $row['P_44'];   $P_45 = $row['P_45'];   $P_46 = $row['P_46'];
        $P_47   = $row['P_47'];   $P_53 = $row['P_53'];   $P_54 = $row['P_54'];
        $P_DI   = $row['P_DI'];   $P_C1 = $row['P_C1'];   $P_C2 = $row['P_C2'];
        $P_MC   = $row['P_MC'];   $P_PG = $row['P_PG'];   $P_PE = $row['P_PE'];

        // Deducciones (D_*)
        $D_01   = $row['D_01'];   // ISR (en hoja de origen)
        $D_02   = $row['D_02'];   $D_03 = $row['D_03'];   $D_04 = $row['D_04'];
        $D_05   = $row['D_05'];   $D_06 = $row['D_06'];   $D_07 = $row['D_07'];
        $D_08   = $row['D_08'];   $D_09 = $row['D_09'];   $D_10 = $row['D_10'];
        $D_11   = $row['D_11'];   $D_12 = $row['D_12'];   $D_13 = $row['D_13'];
        $D_14   = $row['D_14'];   $D_15 = $row['D_15'];   $D_16 = $row['D_16'];
        $D_17   = $row['D_17'];   $D_18 = $row['D_18'];   $D_19 = $row['D_19'];
        $D_20   = $row['D_20'];   $D_21 = $row['D_21'];   $D_22 = $row['D_22'];
        $D_23   = $row['D_23'];   $D_24 = $row['D_24'];   $D_25 = $row['D_25'];
        $D_26   = $row['D_26'];   $D_27 = $row['D_27'];   $D_28 = $row['D_28'];
        $D_29   = $row['D_29'];   $D_30 = $row['D_30'];   $D_31 = $row['D_31'];
        $D_32   = $row['D_32'];   $D_33 = $row['D_33'];   $D_34 = $row['D_34'];
        $D_35   = $row['D_35'];   $D_36 = $row['D_36'];   $D_37 = $row['D_37'];
        $D_38   = $row['D_38'];   $D_39 = $row['D_39'];   $D_40 = $row['D_40'];
        $D_41   = $row['D_41'];   $D_42 = $row['D_42'];   $D_43 = $row['D_43'];
        $D_44   = $row['D_44'];   $D_45 = $row['D_45'];   $D_46 = $row['D_46'];
        $D_47   = $row['D_47'];   $D_48 = $row['D_48'];   $D_49 = $row['D_49'];
        $D_50   = $row['D_50'];   $D_51 = $row['D_51'];
        $D_CB   = $row['D_CB'];   $D_01A = $row['D_01A'];

        // Datos descriptivos del empleado
        $TIPO               = $row['TIPO'];
        $QUINCENA           = $row['QUINCENA'];
        $LAPSO              = $row['LAPSO'];
        $PLANTEL            = $row['PLANTEL'];
        $NOPUESTO           = $row['NOPUESTO'];
        $LEIDO              = $row['LEIDO'];
        $AP_PAT             = $row['AP_PAT'];
        $AP_MAT             = $row['AP_MAT'];
        $NOMBRE             = $row['NOMBRE'];
        $CATEGORIA          = $row['CATEGORIA'];
        $HORAS              = $row['HORAS'];
        $NIVEL              = $row['NIVEL'];
        $FECHAOLD           = $row['FECHAOLD'];
        $TIPOPER            = $row['TIPOPER'];
        $ZONA               = $row['ZONA'];
        $SEMESTRE           = $row['SEMESTRE'];
        $TPLANTEL           = $row['TPLANTEL'];
        $TIPOSIN            = $row['TIPOSIN'];
        $MUTUAL             = $row['MUTUAL'];
        $FACORE             = $row['FACORE'];
        $CEDULAIMSS         = $row['CEDULAIMSS'];
        $REGIMENPENSIONARIO = $row['REGIMENPENSIONARIO'];

        // Copias "doble plaza" con los valores individuales de este registro.
        // Si el trabajador tiene más de una plaza, estas variables se reemplazarán
        // por las sumas de todos sus registros (ver sección 3).
        $P_01Fdobleplaza = $P_01F;
        $P_01Adobleplaza = $P_01A;
        $P_01Bdobleplaza = $P_01B;
        $P_01Cdobleplaza = $P_01C;
        $P_01Ddobleplaza = $P_01D;
        $P_03dobleplaza  = $P_03;
        $P_18dobleplaza  = $P_18;
        $P_19dobleplaza  = $P_19;
        $D_03dobleplaza  = $D_03;
        $D_04dobleplaza  = $D_04;
        $D_21dobleplaza  = $D_21;
        $D_22dobleplaza  = $D_22;
        $D_23dobleplaza  = $D_23;
        $D_01dobleplaza  = $D_01;

        // Suma de todos los componentes de sueldo base para este registro individual
        $P_01SPdobleplaza = $P_01Fdobleplaza + $P_01Adobleplaza + $P_01Bdobleplaza
                          + $P_01Cdobleplaza + $P_01Ddobleplaza;

        // ----------------------------------------------------------
        // 2b. TOTALES "SIN PLAN" (tal como vienen de hojai)
        //     Usados para calcular el neto de referencia y la previsión social.
        // ----------------------------------------------------------

        $percepcionesdesdetabla = round(
            $P_01F  + $P_02  + $P_03  + $P_04  + $P_05  + $P_06  + $P_07  + $P_08  + $P_09
          + $P_10   + $P_11  + $P_12  + $P_13  + $P_14  + $P_15  + $P_16  + $P_17  + $P_18
          + $P_19   + $P_20  + $P_21  + $P_22  + $P_23  + $P_24  + $P_25  + $P_26  + $P_27
          + $P_28   + $P_29  + $P_30  + $P_DI  + $P_C1  + $P_C2  + $P_31  + $P_32  + $P_33
          + $P_MC   + $P_PG  + $P_PE  + $P_36  + $P_37  + $P_35  + $P_38  + $P_39  + $P_40
          + $P_01A  + $P_01B + $P_01C + $P_01D + $P_01E + $P_34  + $P_41  + $P_42  + $P_43
          + $P_44   + $P_45  + $P_46  + $P_47  + $P_53  + $P_54,
            2
        );

        // Percepciones complementarias (sin los conceptos de sueldo P_01x que se recalculan con plan)
        $percepcionesdesdetablacp = round(
            $P_02  + $P_03  + $P_04  + $P_05  + $P_06  + $P_07  + $P_08  + $P_09
          + $P_10  + $P_11  + $P_12  + $P_13  + $P_14  + $P_15  + $P_16  + $P_17
          + $P_20  + $P_21  + $P_22  + $P_23  + $P_24  + $P_25  + $P_26  + $P_27
          + $P_28  + $P_29  + $P_30  + $P_DI  + $P_C1  + $P_C2  + $P_31  + $P_32
          + $P_33  + $P_MC  + $P_PG  + $P_PE  + $P_36  + $P_37  + $P_35  + $P_38
          + $P_39  + $P_40  + $P_34  + $P_41  + $P_42  + $P_43  + $P_44  + $P_45
          + $P_46  + $P_47  + $P_53  + $P_54,
            2
        );

        $deduccionesdesdetabla = round(
            $D_01  + $D_10  + $D_CB  + $D_02  + $D_03  + $D_04  + $D_05  + $D_06
          + $D_07  + $D_08  + $D_09  + $D_11  + $D_12  + $D_13  + $D_14  + $D_15
          + $D_16  + $D_17  + $D_18  + $D_19  + $D_20  + $D_21  + $D_22  + $D_23
          + $D_24  + $D_25  + $D_26  + $D_27  + $D_28  + $D_29  + $D_30  + $D_31
          + $D_32  + $D_33  + $D_34  + $D_35  + $D_36  + $D_37  + $D_38  + $D_39
          + $D_40  + $D_41  + $D_42  + $D_01A + $D_43  + $D_44  + $D_45  + $D_46
          + $D_47  + $D_48  + $D_49  + $D_50  + $D_51,
            2
        );

        // Deducciones complementarias (sin ISR D_01, ni cuotas ISSSTE D_03,D_04,D_21-D_23
        // que se recalculan con plan)
        $deduccionesdesdetablacp = round(
            $D_10  + $D_CB  + $D_02  + $D_05  + $D_06  + $D_07  + $D_08  + $D_09
          + $D_11  + $D_12  + $D_13  + $D_14  + $D_15  + $D_16  + $D_17  + $D_18
          + $D_19  + $D_20  + $D_24  + $D_25  + $D_26  + $D_27  + $D_28  + $D_29
          + $D_30  + $D_31  + $D_32  + $D_33  + $D_34  + $D_35  + $D_36  + $D_37
          + $D_38  + $D_39  + $D_40  + $D_41  + $D_42  + $D_01A + $D_43  + $D_44
          + $D_45  + $D_46  + $D_47  + $D_48  + $D_49  + $D_50  + $D_51,
            2
        );

        // Neto de referencia: lo que el trabajador debería recibir (dato de origen)
        $netodesdetabla = $percepcionesdesdetabla - $deduccionesdesdetabla;

        // ----------------------------------------------------------
        // 3. DETECCIÓN Y PROCESAMIENTO DE DOBLE PLAZA
        //    Suma los conceptos clave de todas las plazas del RFC.
        //    La consulta ya calcula los totales en SQL para eficiencia.
        // ----------------------------------------------------------
        $numerodeplazas  = 0;
        $masdeunaplaza   = 0;
        $empleadoisrdatos = 0;

        $resultContar = db_query(
            $conexion,
            "SELECT
                count(rfc)        AS contador,
                SUM(P_01)         AS p1,
                SUM(P_01A)        AS P1A,
                SUM(P_01B)        AS P1B,
                SUM(P_01C)        AS P1C,
                SUM(P_01D)        AS P1D,
                SUM(P_01E)        AS P1E,
                SUM(P_18)         AS P118,
                SUM(P_19)         AS P119,
                SUM(P_03)         AS P13,
                SUM(D_03)         AS D03suma,
                SUM(D_04)         AS D04suma,
                SUM(D_21)         AS D21suma,
                SUM(D_22)         AS D22suma,
                SUM(D_23)         AS D23suma,
                (SUM(P_02) + SUM(P_03) + SUM(P_04) + SUM(P_05) + SUM(P_06) + SUM(P_07) +
                 SUM(P_08) + SUM(P_09) + SUM(P_10) + SUM(P_11) + SUM(P_12) + SUM(P_13) +
                 SUM(P_14) + SUM(P_15) + SUM(P_16) + SUM(P_17) + SUM(P_20) + SUM(P_21) +
                 SUM(P_22) + SUM(P_23) + SUM(P_24) + SUM(P_25) + SUM(P_26) + SUM(P_27) +
                 SUM(P_28) + SUM(P_29) + SUM(P_30) + SUM(P_DI) + SUM(P_C1) + SUM(P_C2) +
                 SUM(P_31) + SUM(P_32) + SUM(P_33) + SUM(P_MC) + SUM(P_PG) + SUM(P_PE) +
                 SUM(P_36) + SUM(P_37) + SUM(P_35) + SUM(P_38) + SUM(P_39) + SUM(P_40) +
                 SUM(P_34) + SUM(P_41) + SUM(P_42) + SUM(P_43) + SUM(P_44) + SUM(P_45) +
                 SUM(P_46) + SUM(P_47) + SUM(P_53) + SUM(P_54))   AS percepcionesdobleplaza,
                (SUM(D_10)  + SUM(D_CB)  + SUM(D_02)  + SUM(D_05)  + SUM(D_06)  +
                 SUM(D_07)  + SUM(D_08)  + SUM(D_09)  + SUM(D_11)  + SUM(D_12)  +
                 SUM(D_13)  + SUM(D_14)  + SUM(D_15)  + SUM(D_16)  + SUM(D_17)  +
                 SUM(D_18)  + SUM(D_19)  + SUM(D_20)  + SUM(D_24)  + SUM(D_25)  +
                 SUM(D_26)  + SUM(D_27)  + SUM(D_28)  + SUM(D_29)  + SUM(D_30)  +
                 SUM(D_31)  + SUM(D_32)  + SUM(D_33)  + SUM(D_34)  + SUM(D_35)  +
                 SUM(D_36)  + SUM(D_37)  + SUM(D_38)  + SUM(D_39)  + SUM(D_40)  +
                 SUM(D_41)  + SUM(D_42)  + SUM(D_01A) + SUM(D_43)  + SUM(D_44)  +
                 SUM(D_45)  + SUM(D_46)  + SUM(D_47)  + SUM(D_48)  + SUM(D_49)  +
                 SUM(D_50)  + SUM(D_51))  AS deduccionesdobleplaza
            FROM hojai
            WHERE rfc = ? AND numeroquincena = ?
            LIMIT 1",
            'ss',
            [$RFC, $quincena]
        );

        $rowContar     = mysqli_fetch_assoc($resultContar);
        $numerodeplazas = (int) $rowContar['contador'];

        if ($numerodeplazas > 1) {
            // El trabajador tiene más de una plaza: usar los totales agregados
            $P_01F = (float) $rowContar['p1'];
            $P_01A = (float) $rowContar['P1A'];
            $P_01B = (float) $rowContar['P1B'];
            $P_01C = (float) $rowContar['P1C'];
            $P_01D = (float) $rowContar['P1D'];
            $P_01E = (float) $rowContar['P1E'];
            $P_03  = (float) $rowContar['P13'];
            $P_18  = (float) $rowContar['P118'];
            $P_19  = (float) $rowContar['P119'];
            $D_03  = (float) $rowContar['D03suma'];
            $D_04  = (float) $rowContar['D04suma'];
            $D_21  = (float) $rowContar['D21suma'];
            $D_22  = (float) $rowContar['D22suma'];
            $D_23  = (float) $rowContar['D23suma'];

            // Obtener el número de empleado del registro que contiene ISR e ISSSTE
            $resultEmpleadoISR = db_query(
                $conexion,
                "SELECT empleado FROM hojai
                 WHERE (D_01 > 0 OR P_14 > 0 OR D_03 > 0)
                   AND rfc = ? AND numeroquincena = ?
                 ORDER BY empleado",
                'ss',
                [$RFC, $quincena]
            );
            while ($rowEmpleado = mysqli_fetch_assoc($resultEmpleadoISR)) {
                $empleadoisrdatos = $rowEmpleado['empleado'];
            }

            $masdeunaplaza = 1;
        }

        // ----------------------------------------------------------
        // 4. CÁLCULO DEL FACTOR DE SALARIO (PLAN DE CARRERA)
        //    Si el sueldo nominal supera 1 salario mínimo quincenal,
        //    se divide entre el factor para obtener la base gravable.
        // ----------------------------------------------------------

        // Sueldo nominal total (suma de todos los componentes P_01x)
        $P_01SP = $P_01F + $P_01A + $P_01B + $P_01C + $P_01D + $P_01E;

        if ($P_01SP <= $unsalarioa) {
            // El salario NO supera un SM: no aplica división por factor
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
            // El salario supera un SM: aplicar división entre factor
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

            // Piso mínimo: si después de dividir queda por debajo de 1 SM, se usa 1 SM
            if ($P_01CPfactor < $unsalarioa) {
                $P_01CPfactor      = $unsalarioa;
                $P_01CPfactordoble = $unsalarioa;
            }
        }

        // ----------------------------------------------------------
        // 5. CÁLCULO DE ISR PROVISIONAL
        //    Base mensualizada = (P_01CP + P_19CP) * 2 + P_18CP
        //    Se aplica subsidio al empleo si la base <= tope.
        //    El resultado se divide entre 2 para obtener el ISR quincenal.
        // ----------------------------------------------------------
        $P_01CPfactor = round($P_01CPfactor, 2);
        $baseISRMensual = round(($P_01CPfactor + $P_19CPfactor) * 2 + $P_18CPfactor, 2);

        $resultISRTemp = db_query(
            $conexion,
            "SELECT ROUND(
                (? - LimiteInferior) * (PorCientoParaAplicarse / 100), 2
             ) + cuotafija AS calculo
             FROM isr
             WHERE ? BETWEEN LimiteInferior AND LimiteSuperior
             LIMIT 1",
            'dd',
            [$baseISRMensual, $baseISRMensual]
        );
        $rowISRTemp = mysqli_fetch_assoc($resultISRTemp);
        $isrMensualTemp = (float) $rowISRTemp['calculo'];

        // Aplicar subsidio al empleo si corresponde
        if ($baseISRMensual <= TOPE_SUBSIDIO) {
            $isrMensualTemp = round($isrMensualTemp - SUBSIDIO_PARA_EMPLEO, 2);
        }

        // ISR quincenal provisional (puede resultar negativo → se redondea a 0)
        $ISRQuincenalTemporal = round($isrMensualTemp / 2, 2);
        if ($ISRQuincenalTemporal < 0) {
            $ISRQuincenalTemporal = 0;
        }

        // ----------------------------------------------------------
        // 6. CÁLCULO DE DEDUCCIONES ISSSTE
        //    Base topada: mínimo = 1 SM2017, máximo = 10 SM2017.
        //    Los porcentajes se obtienen de la tabla `issste`.
        // ----------------------------------------------------------
        $baseISSSTECP = $P_01CPfactor + $P_03;

        if ($baseISSSTECP < $unsalarioissste) {
            $baseISSSTECP = $unsalarioissste;
        }
        if ($baseISSSTECP > $diezsalarios2017) {
            $baseISSSTECP = $diezsalarios2017;
        }

        $D_03CalculoCP = round($baseISSSTECP * $d03porcentaje, 2);
        $D_04CalculoCP = round($baseISSSTECP * $d04porcentaje, 2);
        $D_21CalculoCP = round($baseISSSTECP * $d21porcentaje, 2);
        $D_22CalculoCP = round($baseISSSTECP * $d22porcentaje, 2);
        $D_23CalculoCP = round($baseISSSTECP * $d23porcentaje, 2);

        // ----------------------------------------------------------
        // 7. CÁLCULO DE PREVISIÓN SOCIAL
        //    Determina los netos "sin plan" y "con plan" para obtener
        //    la diferencia que se distribuye en P_PE (exenta) y P_PG (gravada).
        //    Existen tres casos según el artículo 93 LISR:
        //      Caso 1: suma de percepciones + previsión < 7 SM  → todo exento
        //      Caso 2: suma > 7 SM, exento = 1 SM               → resto gravado
        //      Caso 3: sueldo nominal + 1 SM < 7 SM             → ajuste proporcional
        // ----------------------------------------------------------

        if ($numerodeplazas > 1 && $empleado == $empleadoisrdatos) {
            // Doble plaza — registro con ISR e ISSSTE calculados
            $netoSPdobleplaza = ($percepcionesdesdetablacp + $P_01SPdobleplaza + $P_18dobleplaza + $P_19dobleplaza)
                              - ($deduccionesdesdetablacp  + $D_03dobleplaza   + $D_04dobleplaza + $D_21dobleplaza
                              +  $D_22dobleplaza           + $D_23dobleplaza   + $D_01dobleplaza);

            $netoCPdobleplaza = ($percepcionesdesdetablacp + $P_01CPfactordoble + $P_18CPfactordoble + $P_19CPfactordoble)
                              - ($deduccionesdesdetablacp  + $D_03CalculoCP     + $D_04CalculoCP    + $D_21CalculoCP
                              +  $D_22CalculoCP            + $D_23CalculoCP     + $ISRQuincenalTemporal);

            $DiferenciaEnNetosCPySP = $netoSPdobleplaza - $netoCPdobleplaza;

        } elseif ($numerodeplazas > 1 && $empleado != $empleadoisrdatos) {
            // Doble plaza — registro secundario (sin ISR ni ISSSTE propios)
            $netoSPdobleplaza = ($percepcionesdesdetablacp + $P_01SPdobleplaza + $P_18dobleplaza + $P_19dobleplaza)
                              - ($deduccionesdesdetablacp  + $D_03dobleplaza   + $D_04dobleplaza + $D_21dobleplaza
                              +  $D_22dobleplaza           + $D_23dobleplaza   + $D_01dobleplaza);

            $netoCPdobleplaza = ($percepcionesdesdetablacp + $P_01CPfactordoble + $P_18CPfactordoble + $P_19CPfactordoble)
                              - ($deduccionesdesdetablacp  + $D_03dobleplaza    + $D_04dobleplaza   + $D_21dobleplaza
                              +  $D_22dobleplaza           + $D_23dobleplaza);

            $DiferenciaEnNetosCPySP = $netodesdetabla - $netoCPdobleplaza;

        } else {
            // Plaza simple
            $netoCP = ($percepcionesdesdetablacp + $P_01CPfactordoble + $P_18CPfactordoble + $P_19CPfactordoble)
                    - ($deduccionesdesdetablacp  + $D_03CalculoCP     + $D_04CalculoCP    + $D_21CalculoCP
                    +  $D_22CalculoCP            + $D_23CalculoCP     + $ISRQuincenalTemporal);

            $DiferenciaEnNetosCPySP = $netodesdetabla - $netoCP;
        }

        // Percepciones totales con plan (base para comparar con 7 SM)
        $sueldonominal              = $percepcionesdesdetablacp + $P_01CPfactordoble + $P_18CPfactordoble + $P_19CPfactordoble;
        $sumapercepcionesmasprevision = $sueldonominal + $DiferenciaEnNetosCPySP;

        // Umbrales de previsión social (base normativa 2017)
        $sietesalarioscalculo = $sietesalariosa2017;
        $unsalariocalculo     = $unsalarioissste2017;

        // --- Aplicación de los tres casos normativos ---
        if ($sumapercepcionesmasprevision < $sietesalarioscalculo) {
            // CASO 1: toda la diferencia es exenta
            $P_PGCP               = 0;
            $previsiontotalexenta = $DiferenciaEnNetosCPySP;
            $P_PECP               = abs($DiferenciaEnNetosCPySP);

        } else {
            // CASO 2: exento = 1 SM, gravado = diferencia − 1 SM
            $P_PECP = round($unsalariocalculo, 2);
            $P_PGCP = round($DiferenciaEnNetosCPySP - $unsalariocalculo, 2);

            if ($unsalariocalculo > $DiferenciaEnNetosCPySP) {
                // La diferencia es menor que 1 SM: todo exento
                $P_PECP               = $DiferenciaEnNetosCPySP;
                $P_PGCP               = 0;
                $previsiontotalexenta = $P_PECP;
            }

            // CASO 3: sueldo nominal + 1 SM < 7 SM → ajuste proporcional
            if (($sueldonominal + $unsalariocalculo) < $sietesalarioscalculo) {
                $P_PGCP = round($sumapercepcionesmasprevision - $sietesalarioscalculo, 2);
                $P_PECP = round($DiferenciaEnNetosCPySP - $P_PGCP, 2);
            }
        }

        // ----------------------------------------------------------
        // 8. CÁLCULO DE ISR DEFINITIVO
        //    Incluye la previsión gravada (P_PGCP) en la base mensual.
        // ----------------------------------------------------------
        $baseISRMensualFinal = round(($P_01CPfactor + $P_19CPfactor + $P_PGCP) * 2 + $P_18CPfactor, 2);

        $resultISRFinal = db_query(
            $conexion,
            "SELECT ROUND(
                (? - LimiteInferior) * (PorCientoParaAplicarse / 100), 2
             ) + cuotafija AS calculo
             FROM isr
             WHERE ? BETWEEN LimiteInferior AND LimiteSuperior
             LIMIT 1",
            'dd',
            [$baseISRMensualFinal, $baseISRMensualFinal]
        );
        $rowISRFinal       = mysqli_fetch_assoc($resultISRFinal);
        $isrMensualFinal   = round((float) $rowISRFinal['calculo'], 2);

        // Aplicar subsidio al empleo si corresponde
        if ($baseISRMensualFinal <= TOPE_SUBSIDIO) {
            $isrMensualFinal = round($isrMensualFinal - SUBSIDIO_PARA_EMPLEO, 2);
        }

        // ISR quincenal definitivo (no puede ser negativo)
        $ISRQuincenal = round($isrMensualFinal / 2, 2);
        if ($ISRQuincenal < 0) {
            $ISRQuincenal = 0;
        }

        // ----------------------------------------------------------
        // 9. RECALCULO DE PERCEPCIONES/DEDUCCIONES FINALES Y
        //    DETERMINACIÓN DE LA PREVISIÓN EXENTA DEFINITIVA
        // ----------------------------------------------------------

        // Totales finales con plan para determinar neto final
        if ($numerodeplazas > 1 && $empleado == $empleadoisrdatos) {
            $sumapercepcionesCPmascomplementofinal = $sueldonominal;
            $previsionexentafinalpercepciones      = round($sumapercepcionesCPmascomplementofinal + $P_PGCP, 2);
            $sumadeduccionesCPfinal = $deduccionesdesdetablacp + $D_03CalculoCP + $D_04CalculoCP
                                    + $D_21CalculoCP + $D_22CalculoCP + $D_23CalculoCP + $ISRQuincenal;

        } elseif ($numerodeplazas > 1 && $empleado != $empleadoisrdatos) {
            $sumapercepcionesCPmascomplementofinal = $sueldonominal;
            $previsionexentafinalpercepciones      = round($sumapercepcionesCPmascomplementofinal + $P_PGCP, 2);
            $sumadeduccionesCPfinal = $deduccionesdesdetablacp + $D_03dobleplaza + $D_04dobleplaza
                                    + $D_21dobleplaza + $D_22dobleplaza + $D_23dobleplaza;

        } else {
            $sumapercepcionesCPmascomplementofinal = $sueldonominal;
            $previsionexentafinalpercepciones      = round($sumapercepcionesCPmascomplementofinal + $P_PGCP, 2);
            $sumadeduccionesCPfinal = $deduccionesdesdetablacp + $D_03CalculoCP + $D_04CalculoCP
                                    + $D_21CalculoCP + $D_22CalculoCP + $D_23CalculoCP + $ISRQuincenal;
        }

        $netofinal            = $previsionexentafinalpercepciones - $sumadeduccionesCPfinal;
        $previsiontotalexenta = $netodesdetabla - $netofinal;

        // ----------------------------------------------------------
        // 10. INSERCIÓN EN hojaicp
        //     Dependiendo del número de plazas y si es el registro
        //     principal o secundario, se aplican diferentes lógicas
        //     de ajuste de centavos y de datos de ISSSTE/ISR.
        // ----------------------------------------------------------

        /**
         * Recalcula el neto de la hojaicp con los valores calculados y ajusta
         * la previsión exenta para eliminar diferencias de centavos.
         *
         * @param float $netoorigen     Neto de referencia (de hojai)
         * @param float $perceps        Suma de percepciones calculadas con plan
         * @param float $deducciones    Suma de deducciones calculadas con plan
         * @param float &$prevision     Previsión exenta (se modifica por referencia)
         */
        $ajustarPrevision = function (
            float $netoOrigen,
            array $percepcionesItems,
            array $deduccionesItems,
            float &$prevision
        ) {
            $netocalc = round(array_sum($percepcionesItems), 2) - round(array_sum($deduccionesItems), 2);
            $diff     = round($netoOrigen - $netocalc, 2);
            $prevision += $diff; // suma o resta el desfase
        };

        // -------- CASO: Doble plaza — registro CON ISR e ISSSTE --------
        if ($numerodeplazas > 1 && $empleado == $empleadoisrdatos) {

            // Si la previsión es negativa se copia el registro original sin recalcular
            if ($previsiontotalexenta < 0) {
                $insertarempleado = 1;
                db_query($conexion,
                    "DELETE FROM hojaicp WHERE numeroquincena = ? AND empleado = ?",
                    'si', [$quincena, $empleado]
                );
                db_query($conexion,
                    "INSERT INTO hojaicp
                     SELECT *, ? AS numeroquincena FROM hojai
                     WHERE numeroquincena = ? AND empleado = ?",
                    'ssi', [$quincena, $quincena, $empleado]
                );
            }

            // Ajuste de equilibrio de neto (centavos)
            $percepItems = [
                $P_01Ffactordoble, $P_02, $P_03dobleplaza, $P_04, $P_05, $P_06, $P_07, $P_08, $P_09,
                $P_10, $P_11, $P_12, $P_13, $P_15, $P_16, $P_17,
                $P_18CPfactordoble, $P_19CPfactordoble,
                $P_20, $P_21, $P_22, $P_23, $P_24, $P_25, $P_26, $P_27, $P_28, $P_29, $P_30,
                $P_31, $P_32, $P_33, $P_PGCP, $previsiontotalexenta,
                $P_36, $P_37, $P_35, $P_38, $P_39, $P_40,
                $P_01Afactordoble, $P_01Bfactordoble, $P_01Cfactordoble, $P_01Dfactordoble, $P_01E,
                $P_34, $P_41, $P_42, $P_43, $P_44, $P_45, $P_46, $P_47, $P_53, $P_54,
            ];
            $dedItems = [
                $ISRQuincenal, $D_10, $D_CB, $D_02,
                $D_03CalculoCP, $D_04CalculoCP,
                $D_05, $D_06, $D_07, $D_08, $D_09,
                $D_11, $D_12, $D_13, $D_14, $D_15, $D_16, $D_17, $D_18, $D_19, $D_20,
                $D_21CalculoCP, $D_22CalculoCP, $D_23CalculoCP,
                $D_24, $D_25, $D_26, $D_27, $D_28, $D_29, $D_30, $D_31,
                $D_32, $D_33, $D_34, $D_35, $D_36, $D_37, $D_38,
                $D_39, $D_40, $D_41, $D_42, $D_43, $D_44, $D_45, $D_46, $D_47, $D_48, $D_49, $D_50, $D_51,
            ];
            $ajustarPrevision($netodesdetabla, $percepItems, $dedItems, $previsiontotalexenta);

            if ($insertarempleado == 0) {
                $sqlImport = "INSERT INTO hojaicp (
                    RFC, empleado, periodo, clavemvto,
                    P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12,
                    P_13, P_14, P_15, P_16, P_17, P_18, P_19,
                    P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30,
                    D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02,
                    D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15,
                    D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24,
                    D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31,
                    P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37,
                    P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44,
                    P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,
                    D_43, D_44, D_45, D_46, D_47, D_48, D_49, D_50,
                    TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO,
                    AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER,
                    ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS,
                    REGIMENPENSIONARIO, numeroquincena, D_51, P_53, P_54
                ) VALUES (
                    '$RFC','$empleado','$periodo','$clavemvto',
                    '$P_01Ffactordoble','$P_02','$P_03dobleplaza','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
                    '$P_13','$P_14','$P_15','$P_16','$P_17','$P_18CPfactordoble','$P_19CPfactordoble',
                    '$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30',
                    '$ISRQuincenal','$D_10','$P_DI','$P_C1','$P_C2','$P_31','$P_32','$P_33','$D_CB','$D_02',
                    '$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06','$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15',
                    '$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP','$D_23CalculoCP','$D_24',
                    '$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31',
                    '$P_35','$P_38','$P_39','$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37',
                    '$P_01Afactordoble','$P_01Bfactordoble','$P_01Cfactordoble','$P_01Dfactordoble','$P_01E',
                    '$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A',
                    '$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49',$D_50,
                    '$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO',
                    '$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$FECHAOLD','$TIPOPER',
                    '$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS',
                    '$REGIMENPENSIONARIO','$quincena','$D_51','$P_53','$P_54'
                )";
                db_query($conexion, $sqlImport);
            }

        // -------- CASO: Doble plaza — registro secundario (SIN ISR ni ISSSTE propios) --------
        } elseif ($numerodeplazas > 1 && $empleado != $empleadoisrdatos) {

            // Ajuste de equilibrio de neto (centavos)
            $percepItems = [
                $P_01Ffactordoble, $P_02, $P_03dobleplaza, $P_04, $P_05, $P_06, $P_07, $P_08, $P_09,
                $P_10, $P_11, $P_12, $P_13, $P_15, $P_16, $P_17,
                $P_18CPfactordoble, $P_19CPfactordoble,
                $P_20, $P_21, $P_22, $P_23, $P_24, $P_25, $P_26, $P_27, $P_28, $P_29, $P_30,
                $P_31, $P_32, $P_33, $P_PGCP, $previsiontotalexenta,
                $P_36, $P_37, $P_35, $P_38, $P_39, $P_40,
                $P_01Afactordoble, $P_01Bfactordoble, $P_01Cfactordoble, $P_01Dfactordoble, $P_01E,
                $P_34, $P_41, $P_42, $P_43, $P_44, $P_45, $P_46, $P_47, $P_53, $P_54,
            ];
            $dedItems = [
                $D_01, $D_10, $D_CB, $D_02,
                $D_03dobleplaza, $D_04dobleplaza,
                $D_05, $D_06, $D_07, $D_08, $D_09,
                $D_11, $D_12, $D_13, $D_14, $D_15, $D_16, $D_17, $D_18, $D_19, $D_20,
                $D_21dobleplaza, $D_22dobleplaza, $D_23dobleplaza,
                $D_24, $D_25, $D_26, $D_27, $D_28, $D_29, $D_30, $D_31,
                $D_32, $D_33, $D_34, $D_35, $D_36, $D_37, $D_38,
                $D_39, $D_40, $D_41, $D_42, $D_43, $D_44, $D_45, $D_46, $D_47, $D_48, $D_49, $D_50, $D_51,
            ];
            $ajustarPrevision($netodesdetabla, $percepItems, $dedItems, $previsiontotalexenta);

            $sqlImport = "INSERT INTO hojaicp (
                RFC, empleado, periodo, clavemvto,
                P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12,
                P_13, P_14, P_15, P_16, P_17, P_18, P_19,
                P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30,
                D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02,
                D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15,
                D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24,
                D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31,
                P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37,
                P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44,
                P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,
                D_43, D_44, D_45, D_46, D_47, D_48, D_49, D_50,
                TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO,
                AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER,
                ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS,
                REGIMENPENSIONARIO, numeroquincena, D_51, P_53, P_54
            ) VALUES (
                '$RFC','$empleado','$periodo','$clavemvto',
                '$P_01Ffactordoble','$P_02','$P_03dobleplaza','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
                '$P_13','$P_14','$P_15','$P_16','$P_17','$P_18CPfactordoble','$P_19CPfactordoble',
                '$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30',
                '$D_01','$D_10','$P_DI','$P_C1','$P_C2','$P_31','$P_32','$P_33','$D_CB','$D_02',
                '$D_03dobleplaza','$D_04dobleplaza','$D_05','$D_06','$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15',
                '$D_16','$D_17','$D_18','$D_19','$D_20','$D_21dobleplaza','$D_22dobleplaza','$D_23dobleplaza','$D_24',
                '$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31',
                '$P_35','$P_38','$P_39','$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37',
                '$P_01Afactordoble','$P_01Bfactordoble','$P_01Cfactordoble','$P_01Dfactordoble','$P_01E',
                '$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A',
                '$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49',$D_50,
                '$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO',
                '$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$FECHAOLD','$TIPOPER',
                '$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS',
                '$REGIMENPENSIONARIO','$quincena','$D_51','$P_53','$P_54'
            )";
            db_query($conexion, $sqlImport);

        // -------- CASO: Plaza simple --------
        } elseif ($numerodeplazas == 1) {

            // Ajuste de equilibrio de neto (centavos)
            $percepItems = [
                $P_01Ffactordoble, $P_02, $P_03dobleplaza, $P_04, $P_05, $P_06, $P_07, $P_08, $P_09,
                $P_10, $P_11, $P_12, $P_13, $P_15, $P_16, $P_17,
                $P_18CPfactordoble, $P_19CPfactordoble,
                $P_20, $P_21, $P_22, $P_23, $P_24, $P_25, $P_26, $P_27, $P_28, $P_29, $P_30,
                $P_31, $P_32, $P_33, $P_PGCP, $previsiontotalexenta,
                $P_36, $P_37, $P_35, $P_38, $P_39, $P_40,
                $P_01Afactordoble, $P_01Bfactordoble, $P_01Cfactordoble, $P_01Dfactordoble, $P_01E,
                $P_34, $P_41, $P_42, $P_43, $P_44, $P_45, $P_46, $P_47, $P_53, $P_54,
            ];
            $dedItems = [
                $ISRQuincenal, $D_10, $D_CB, $D_02,
                $D_03CalculoCP, $D_04CalculoCP,
                $D_05, $D_06, $D_07, $D_08, $D_09,
                $D_11, $D_12, $D_13, $D_14, $D_15, $D_16, $D_17, $D_18, $D_19, $D_20,
                $D_21CalculoCP, $D_22CalculoCP, $D_23CalculoCP,
                $D_24, $D_25, $D_26, $D_27, $D_28, $D_29, $D_30, $D_31,
                $D_32, $D_33, $D_34, $D_35, $D_36, $D_37, $D_38,
                $D_39, $D_40, $D_41, $D_42, $D_43, $D_44, $D_45, $D_46, $D_47, $D_48, $D_49, $D_50, $D_51,
            ];
            $ajustarPrevision($netodesdetabla, $percepItems, $dedItems, $previsiontotalexenta);

            $sqlImport = "INSERT INTO hojaicp (
                RFC, empleado, periodo, clavemvto,
                P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11, P_12,
                P_13, P_14, P_15, P_16, P_17, P_18, P_19,
                P_20, P_21, P_22, P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30,
                D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02,
                D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15,
                D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24,
                D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31,
                P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37,
                P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44,
                P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,
                D_43, D_44, D_45, D_46, D_47, D_48, D_49, D_50,
                TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO,
                AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER,
                ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS,
                REGIMENPENSIONARIO, numeroquincena, D_51, P_53, P_54
            ) VALUES (
                '$RFC','$empleado','$periodo','$clavemvto',
                '$P_01Ffactordoble','$P_02','$P_03dobleplaza','$P_04','$P_05','$P_06','$P_07','$P_08','$P_09','$P_10','$P_11','$P_12',
                '$P_13','$P_14','$P_15','$P_16','$P_17','$P_18CPfactordoble','$P_19CPfactordoble',
                '$P_20','$P_21','$P_22','$P_23','$P_24','$P_25','$P_26','$P_27','$P_28','$P_29','$P_30',
                '$ISRQuincenal','$D_10','$P_DI','$P_C1','$P_C2','$P_31','$P_32','$P_33','$D_CB','$D_02',
                '$D_03CalculoCP','$D_04CalculoCP','$D_05','$D_06','$D_07','$D_08','$D_09','$D_11','$D_12','$D_13','$D_14','$D_15',
                '$D_16','$D_17','$D_18','$D_19','$D_20','$D_21CalculoCP','$D_22CalculoCP','$D_23CalculoCP','$D_24',
                '$D_25','$D_26','$D_27','$D_28','$P_MC','$P_PGCP','$previsiontotalexenta','$P_36','$D_29','$P_37','$D_30','$D_31',
                '$P_35','$P_38','$P_39','$D_32','$D_33','$D_34','$D_35','$P_40','$D_36','$D_37',
                '$P_01Afactordoble','$P_01Bfactordoble','$P_01Cfactordoble','$P_01Dfactordoble','$P_01E',
                '$P_34','$D_38','$P_41','$P_42','$P_43','$P_44','$P_45','$P_46','$P_47','$D_39','$D_40','$D_41','$D_42','$D_01A',
                '$D_43','$D_44','$D_45','$D_46','$D_47','$D_48','$D_49',$D_50,
                '$TIPO','$QUINCENA','$LAPSO','$PLANTEL','$NOPUESTO','$LEIDO',
                '$AP_PAT','$AP_MAT','$NOMBRE','$CATEGORIA','$HORAS','$NIVEL','$FECHAOLD','$TIPOPER',
                '$ZONA','$SEMESTRE','$TPLANTEL','$TIPOSIN','$MUTUAL','$FACORE','$CEDULAIMSS',
                '$REGIMENPENSIONARIO','$quincena','$D_51','$P_53','$P_54'
            )";
            db_query($conexion, $sqlImport);
        }

    } // fin del while principal (iteración por registros de hojai)

    // ----------------------------------------------------------
    // 11. POST-PROCESO: JUBILADOS
    //     Los trabajadores en la tabla `jubilados` se sustituyen
    //     en hojaicp por una copia directa de hojai sin recálculo.
    //     Adicionalmente, el monto P_14 se acumula en P_PE y se pone en 0.
    // ----------------------------------------------------------

    // Eliminar los registros de jubilados que fueron calculados
    db_query(
        $conexion,
        "DELETE FROM hojaicp
         WHERE numeroquincena = ?
           AND empleado IN (SELECT CAST(Numero_Empleado AS UNSIGNED) FROM jubilados)",
        's',
        [$quincena]
    );

    // Reinsertar jubilados copiando directamente desde hojai
    db_query(
        $conexion,
        "INSERT INTO hojaicp (
            RFC, empleado, periodo, clavemvto,
            P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11,
            P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22,
            P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30,
            D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02,
            D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15,
            D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24,
            D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31,
            P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37,
            P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44,
            P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,
            D_43, D_44, D_45, D_46, D_47, D_48, D_49, D_50,
            TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO,
            AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER,
            ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS,
            REGIMENPENSIONARIO, numeroquincena, D_51, P_53, P_54
         )
         SELECT
            RFC, empleado, periodo, clavemvto,
            P_01, P_02, P_03, P_04, P_05, P_06, P_07, P_08, P_09, P_10, P_11,
            P_12, P_13, P_14, P_15, P_16, P_17, P_18, P_19, P_20, P_21, P_22,
            P_23, P_24, P_25, P_26, P_27, P_28, P_29, P_30,
            D_01, D_10, P_DI, P_C1, P_C2, P_31, P_32, P_33, D_CB, D_02,
            D_03, D_04, D_05, D_06, D_07, D_08, D_09, D_11, D_12, D_13, D_14, D_15,
            D_16, D_17, D_18, D_19, D_20, D_21, D_22, D_23, D_24,
            D_25, D_26, D_27, D_28, P_MC, P_PG, P_PE, P_36, D_29, P_37, D_30, D_31,
            P_35, P_38, P_39, D_32, D_33, D_34, D_35, P_40, D_36, D_37,
            P_01A, P_01B, P_01C, P_01D, P_01E, P_34, D_38, P_41, P_42, P_43, P_44,
            P_45, P_46, P_47, D_39, D_40, D_41, D_42, D_01A,
            D_43, D_44, D_45, D_46, D_47, D_48, D_49, D_50,
            TIPO, QUINCENA, LAPSO, PLANTEL, NOPUESTO, LEIDO,
            AP_PAT, AP_MAT, NOMBRE, CATEGORIA, HORAS, NIVEL, FECHAOLD, TIPOPER,
            ZONA, SEMESTRE, TPLANTEL, TIPOSIN, MUTUAL, FACORE, CEDULAIMSS,
            REGIMENPENSIONARIO, ? , D_51, P_53, P_54
         FROM hojai
         WHERE numeroquincena = ?
           AND empleado IN (SELECT CAST(Numero_Empleado AS UNSIGNED) FROM jubilados)",
        'ss',
        [$quincena, $quincena]
    );

    // Acumular P_14 en P_PE para jubilados y limpiar P_14
    db_query(
        $conexion,
        "UPDATE hojaicp SET P_PE = P_14 + P_PE WHERE numeroquincena = ? AND P_14 > 0",
        's',
        [$quincena]
    );
    db_query(
        $conexion,
        "UPDATE hojaicp SET P_14 = 0 WHERE numeroquincena = ? AND P_14 > 0",
        's',
        [$quincena]
    );

} // fin del bloque MySQLi

echo '<center><b>Nota Técnica Generada Correctamente</b></center>';