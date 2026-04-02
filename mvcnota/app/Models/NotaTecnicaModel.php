<?php
require_once ROOT . '/app/Models/Model.php';

/**
 * NotaTecnicaModel
 *
 * Encapsula la generación de la Nota Técnica Quincenal (hojaicp).
 * Migrado de generarnota.php al patrón MVC:
 *  – Conexión centralizada vía Model::db() (PDO).
 *  – calcularISRQuincenal() es método estático privado.
 *  – Batch INSERT con transacciones PDO.
 *  – Post-proceso de jubilados encapsulado en procesarJubilados().
 *
 * El algoritmo de cálculo (ISR, ISSSTE, previsión social, doble plaza)
 * es idéntico al original para garantizar resultados correctos.
 */
class NotaTecnicaModel extends Model
{
    const TOPE_SUBSIDIO        = 11492.66;
    const SUBSIDIO_PARA_EMPLEO = 536.21;
    const BATCH_SIZE           = 200;

    const COLUMNAS_HOJAICP = 'RFC, empleado, periodo, clavemvto,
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

    // =========================================================================
    // PUNTO DE ENTRADA PÚBLICO
    // =========================================================================

    public static function generarNota(string $quincena): array
    {
        set_time_limit(0);

        // 1. Parámetros fiscales
        $salarioZonaa2017   = self::getSalarioMinimo2017();
        $unsalarioa2017     = $salarioZonaa2017 * 15;
        $sietesalariosa2017 = $salarioZonaa2017 * 7 * 15;
        $diezsalarios2017   = $unsalarioa2017 * 10;
        $unsalarioissste2017 = $unsalarioa2017;
        $unsalarioa          = $unsalarioa2017;

        $issste        = self::getParametrosISSSTe();
        $d03p          = (float)$issste['d03'];
        $d04p          = (float)$issste['d04'];
        $d21p          = (float)$issste['d21'];
        $d22p          = (float)$issste['d22'];
        $d23p          = (float)$issste['d23'];
        $factor        = (float)$issste['factor'];

        // 2. Tabla ISR en memoria
        $tablaISR = self::getTablaISR();

        // 3. Totales por RFC (doble plaza)
        [$totalesPorRFC, $empleadoISRMap] = self::precargarTotalesRFC($quincena);

        // 4. Iteración principal
        $insertBuffer = [];
        $filas = self::fetchAll(
            'SELECT * FROM hojai WHERE numeroquincena = ? ORDER BY rfc',
            [$quincena]
        );

        foreach ($filas as $row) {
            $calculado = self::calcularFila(
                $row, $totalesPorRFC, $empleadoISRMap, $tablaISR,
                $unsalarioa, $unsalarioissste2017, $sietesalariosa2017,
                $diezsalarios2017, $d03p, $d04p, $d21p, $d22p, $d23p, $factor
            );
            $insertBuffer[] = $calculado;

            if (count($insertBuffer) >= self::BATCH_SIZE) {
                self::flushBatch($insertBuffer, $quincena);
                $insertBuffer = [];
            }
        }
        if (!empty($insertBuffer)) {
            self::flushBatch($insertBuffer, $quincena);
        }

        // 5. Post-proceso jubilados
        self::procesarJubilados($quincena);

        return ['mensaje' => 'Nota Técnica Generada Correctamente'];
    }

    // =========================================================================
    // CÁLCULO DE UNA FILA
    // =========================================================================

    private static function calcularFila(
        array $row, array $totalesPorRFC, array $empleadoISRMap, array $tablaISR,
        float $unsalarioa, float $unsalarioissste2017, float $sietesalariosa2017,
        float $diezsalarios2017, float $d03p, float $d04p,
        float $d21p, float $d22p, float $d23p, float $factor
    ): array {

        $RFC=$row['RFC']; $empleado=$row['empleado']; $periodo=$row['periodo']; $clavemvto=$row['clavemvto'];

        $P_01F=(float)$row['P_01']; $P_01A=(float)$row['P_01A']; $P_01B=(float)$row['P_01B'];
        $P_01C=(float)$row['P_01C']; $P_01D=(float)$row['P_01D']; $P_01E=(float)$row['P_01E'];
        $P_02=(float)$row['P_02']; $P_03=(float)$row['P_03']; $P_04=(float)$row['P_04'];
        $P_05=(float)$row['P_05']; $P_06=(float)$row['P_06']; $P_07=(float)$row['P_07'];
        $P_08=(float)$row['P_08']; $P_09=(float)$row['P_09']; $P_10=(float)$row['P_10'];
        $P_11=(float)$row['P_11']; $P_12=(float)$row['P_12']; $P_13=(float)$row['P_13'];
        $P_14=(float)$row['P_14']; $P_15=(float)$row['P_15']; $P_16=(float)$row['P_16'];
        $P_17=(float)$row['P_17']; $P_18=(float)$row['P_18']; $P_19=(float)$row['P_19'];
        $P_20=(float)$row['P_20']; $P_21=(float)$row['P_21']; $P_22=(float)$row['P_22'];
        $P_23=(float)$row['P_23']; $P_24=(float)$row['P_24']; $P_25=(float)$row['P_25'];
        $P_26=(float)$row['P_26']; $P_27=(float)$row['P_27']; $P_28=(float)$row['P_28'];
        $P_29=(float)$row['P_29']; $P_30=(float)$row['P_30']; $P_31=(float)$row['P_31'];
        $P_32=(float)$row['P_32']; $P_33=(float)$row['P_33']; $P_34=(float)$row['P_34'];
        $P_35=(float)$row['P_35']; $P_36=(float)$row['P_36']; $P_37=(float)$row['P_37'];
        $P_38=(float)$row['P_38']; $P_39=(float)$row['P_39']; $P_40=(float)$row['P_40'];
        $P_41=(float)$row['P_41']; $P_42=(float)$row['P_42']; $P_43=(float)$row['P_43'];
        $P_44=(float)$row['P_44']; $P_45=(float)$row['P_45']; $P_46=(float)$row['P_46'];
        $P_47=(float)$row['P_47']; $P_53=(float)$row['P_53']; $P_54=(float)$row['P_54'];
        $P_DI=(float)$row['P_DI']; $P_C1=(float)$row['P_C1']; $P_C2=(float)$row['P_C2'];
        $P_MC=(float)$row['P_MC']; $P_PG=(float)$row['P_PG']; $P_PE=(float)$row['P_PE'];

        $D_01=(float)$row['D_01']; $D_02=(float)$row['D_02']; $D_03=(float)$row['D_03'];
        $D_04=(float)$row['D_04']; $D_05=(float)$row['D_05']; $D_06=(float)$row['D_06'];
        $D_07=(float)$row['D_07']; $D_08=(float)$row['D_08']; $D_09=(float)$row['D_09'];
        $D_10=(float)$row['D_10']; $D_11=(float)$row['D_11']; $D_12=(float)$row['D_12'];
        $D_13=(float)$row['D_13']; $D_14=(float)$row['D_14']; $D_15=(float)$row['D_15'];
        $D_16=(float)$row['D_16']; $D_17=(float)$row['D_17']; $D_18=(float)$row['D_18'];
        $D_19=(float)$row['D_19']; $D_20=(float)$row['D_20']; $D_21=(float)$row['D_21'];
        $D_22=(float)$row['D_22']; $D_23=(float)$row['D_23']; $D_24=(float)$row['D_24'];
        $D_25=(float)$row['D_25']; $D_26=(float)$row['D_26']; $D_27=(float)$row['D_27'];
        $D_28=(float)$row['D_28']; $D_29=(float)$row['D_29']; $D_30=(float)$row['D_30'];
        $D_31=(float)$row['D_31']; $D_32=(float)$row['D_32']; $D_33=(float)$row['D_33'];
        $D_34=(float)$row['D_34']; $D_35=(float)$row['D_35']; $D_36=(float)$row['D_36'];
        $D_37=(float)$row['D_37']; $D_38=(float)$row['D_38']; $D_39=(float)$row['D_39'];
        $D_40=(float)$row['D_40']; $D_41=(float)$row['D_41']; $D_42=(float)$row['D_42'];
        $D_43=(float)$row['D_43']; $D_44=(float)$row['D_44']; $D_45=(float)$row['D_45'];
        $D_46=(float)$row['D_46']; $D_47=(float)$row['D_47']; $D_48=(float)$row['D_48'];
        $D_49=(float)$row['D_49']; $D_50=(float)$row['D_50']; $D_51=(float)$row['D_51'];
        $D_CB=(float)$row['D_CB']; $D_01A=(float)$row['D_01A'];

        $TIPO=$row['TIPO']; $QUINCENA=$row['QUINCENA']; $LAPSO=$row['LAPSO'];
        $PLANTEL=$row['PLANTEL']; $NOPUESTO=$row['NOPUESTO']; $LEIDO=$row['LEIDO'];
        $AP_PAT=$row['AP_PAT']; $AP_MAT=$row['AP_MAT']; $NOMBRE=$row['NOMBRE'];
        $CATEGORIA=$row['CATEGORIA']; $HORAS=$row['HORAS']; $NIVEL=$row['NIVEL'];
        $FECHAOLD=$row['FECHAOLD']; $TIPOPER=$row['TIPOPER']; $ZONA=$row['ZONA'];
        $SEMESTRE=$row['SEMESTRE']; $TPLANTEL=$row['TPLANTEL']; $TIPOSIN=$row['TIPOSIN'];
        $MUTUAL=$row['MUTUAL']; $FACORE=$row['FACORE'];
        $CEDULAIMSS=$row['CEDULAIMSS']; $REGIMENPENSIONARIO=$row['REGIMENPENSIONARIO'];

        // Variables doble plaza (inician como valores individuales)
        $P_01Fdp=$P_01F; $P_01Adp=$P_01A; $P_01Bdp=$P_01B; $P_01Cdp=$P_01C; $P_01Ddp=$P_01D;
        $P_03dp=$P_03; $P_18dp=$P_18; $P_19dp=$P_19;
        $D_03dp=$D_03; $D_04dp=$D_04; $D_21dp=$D_21; $D_22dp=$D_22; $D_23dp=$D_23; $D_01dp=$D_01;
        $P_01SPdp = $P_01Fdp+$P_01Adp+$P_01Bdp+$P_01Cdp+$P_01Ddp;

        // Totales sin plan
        $percSP = round($P_01F+$P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13
           +$P_14+$P_15+$P_16+$P_17+$P_18+$P_19+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26
           +$P_27+$P_28+$P_29+$P_30+$P_DI+$P_C1+$P_C2+$P_31+$P_32+$P_33+$P_MC+$P_PG+$P_PE
           +$P_36+$P_37+$P_35+$P_38+$P_39+$P_40+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E
           +$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+$P_53+$P_54, 2);

        $percCP = round($P_02+$P_03+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10+$P_11+$P_12+$P_13+$P_14
           +$P_15+$P_16+$P_17+$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29
           +$P_30+$P_DI+$P_C1+$P_C2+$P_31+$P_32+$P_33+$P_MC+$P_PG+$P_PE+$P_36+$P_37+$P_35
           +$P_38+$P_39+$P_40+$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+$P_53+$P_54, 2);

        $dedSP = round($D_01+$D_10+$D_CB+$D_02+$D_03+$D_04+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12
           +$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+$D_20+$D_21+$D_22+$D_23+$D_24+$D_25
           +$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38
           +$D_39+$D_40+$D_41+$D_42+$D_01A+$D_43+$D_44+$D_45+$D_46+$D_47+$D_48+$D_49+$D_50+$D_51, 2);

        $dedCP = round($D_10+$D_CB+$D_02+$D_05+$D_06+$D_07+$D_08+$D_09+$D_11+$D_12+$D_13+$D_14+$D_15
           +$D_16+$D_17+$D_18+$D_19+$D_20+$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31
           +$D_32+$D_33+$D_34+$D_35+$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_01A
           +$D_43+$D_44+$D_45+$D_46+$D_47+$D_48+$D_49+$D_50+$D_51, 2);

        $netoSP = $percSP - $dedSP;

        // Doble plaza
        $totRFC          = $totalesPorRFC[$RFC] ?? null;
        $numerodeplazas  = $totRFC ? (int)$totRFC['contador'] : 1;
        $empleadoisrdatos = $empleadoISRMap[$RFC] ?? 0;

        if ($numerodeplazas > 1) {
            $P_01F=(float)$totRFC['p1']; $P_01A=(float)$totRFC['P1A']; $P_01B=(float)$totRFC['P1B'];
            $P_01C=(float)$totRFC['P1C']; $P_01D=(float)$totRFC['P1D']; $P_01E=(float)$totRFC['P1E'];
            $P_03=(float)$totRFC['P13']; $P_18=(float)$totRFC['P118']; $P_19=(float)$totRFC['P119'];
            $D_03=(float)$totRFC['D03s']; $D_04=(float)$totRFC['D04s'];
            $D_21=(float)$totRFC['D21s']; $D_22=(float)$totRFC['D22s']; $D_23=(float)$totRFC['D23s'];
        }

        // Factor Plan de Carrera
        $P_01SP = $P_01F+$P_01A+$P_01B+$P_01C+$P_01D+$P_01E;

        if ($P_01SP <= $unsalarioa) {
            $P_01CPf=$P_01SP; $P_01CPfdp=$P_01SPdp;
            $P_01Ffdp=round($P_01Fdp,2); $P_01Afdp=round($P_01Adp,2);
            $P_01Bfdp=round($P_01Bdp,2); $P_01Cfdp=round($P_01Cdp,2); $P_01Dfdp=round($P_01Ddp,2);
            $P_18CPf=round($P_18,2); $P_19CPf=round($P_19,2);
            $P_18CPfdp=round($P_18dp,2); $P_19CPfdp=round($P_19dp,2);
        } else {
            $P_01CPf=round($P_01SP/$factor,2);
            $P_01Ffdp=round($P_01Fdp/$factor,2); $P_01Afdp=round($P_01Adp/$factor,2);
            $P_01Bfdp=round($P_01Bdp/$factor,2); $P_01Cfdp=round($P_01Cdp/$factor,2);
            $P_01Dfdp=round($P_01Ddp/$factor,2);
            $P_18CPf=round($P_18/$factor,2); $P_19CPf=round($P_19/$factor,2);
            $P_01CPfdp=round($P_01SPdp/$factor,2);
            $P_18CPfdp=round($P_18dp/$factor,2); $P_19CPfdp=round($P_19dp/$factor,2);
            if ($P_01CPf < $unsalarioa) { $P_01CPf=$unsalarioa; $P_01CPfdp=$unsalarioa; }
        }

        // ISR provisional
        $P_01CPf = round($P_01CPf, 2);
        $baseISRtmp = round(($P_01CPf + $P_19CPf)*2 + $P_18CPf, 2);
        $ISRtmp = self::calcularISRQuincenal($baseISRtmp, $tablaISR);

        // Deducciones ISSSTE
        $baseISSSTECP = max($unsalarioa, min($P_01CPf + $P_03, $diezsalarios2017));
        $D_03c=round($baseISSSTECP*$d03p,2); $D_04c=round($baseISSSTECP*$d04p,2);
        $D_21c=round($baseISSSTECP*$d21p,2); $D_22c=round($baseISSSTECP*$d22p,2);
        $D_23c=round($baseISSSTECP*$d23p,2);

        // Previsión social — 3 casos
        if ($numerodeplazas > 1 && $empleado == $empleadoisrdatos) {
            $netoSPdp = ($percCP+$P_01SPdp+$P_18dp+$P_19dp) - ($dedCP+$D_03dp+$D_04dp+$D_21dp+$D_22dp+$D_23dp+$D_01dp);
            $netoCPdp = ($percCP+$P_01CPfdp+$P_18CPfdp+$P_19CPfdp) - ($dedCP+$D_03c+$D_04c+$D_21c+$D_22c+$D_23c+$ISRtmp);
            $difNetos = $netoSPdp - $netoCPdp;
        } elseif ($numerodeplazas > 1 && $empleado != $empleadoisrdatos) {
            $netoSPdp = ($percCP+$P_01SPdp+$P_18dp+$P_19dp) - ($dedCP+$D_03dp+$D_04dp+$D_21dp+$D_22dp+$D_23dp+$D_01dp);
            $netoCPdp = ($percCP+$P_01CPfdp+$P_18CPfdp+$P_19CPfdp) - ($dedCP+$D_03dp+$D_04dp+$D_21dp+$D_22dp+$D_23dp);
            $difNetos = $netoSP - $netoCPdp;
        } else {
            $netoCP = ($percCP+$P_01CPfdp+$P_18CPfdp+$P_19CPfdp) - ($dedCP+$D_03c+$D_04c+$D_21c+$D_22c+$D_23c+$ISRtmp);
            $difNetos = $netoSP - $netoCP;
        }

        $sueldonom = $percCP+$P_01CPfdp+$P_18CPfdp+$P_19CPfdp;
        $sumperc   = $sueldonom + $difNetos;
        $P_PGCP=0; $P_PECP=0; $prevExenta=0;

        if ($sumperc < $sietesalariosa2017) {
            $P_PGCP=0; $prevExenta=$difNetos; $P_PECP=abs($difNetos);
        } else {
            $P_PECP=round($unsalarioissste2017,2); $P_PGCP=round($difNetos-$unsalarioissste2017,2);
            if ($unsalarioissste2017 > $difNetos) { $P_PECP=$difNetos; $P_PGCP=0; $prevExenta=$P_PECP; }
            if (($sueldonom+$unsalarioissste2017) < $sietesalariosa2017) {
                $P_PGCP=round($sumperc-$sietesalariosa2017,2);
                $P_PECP=round($difNetos-$P_PGCP,2);
            }
        }

        // ISR definitivo
        $baseISRfin = round(($P_01CPf+$P_19CPf+$P_PGCP)*2+$P_18CPf,2);
        $ISRfin = self::calcularISRQuincenal($baseISRfin, $tablaISR);

        if ($numerodeplazas > 1 && $empleado == $empleadoisrdatos) {
            $sumdedCP = $dedCP+$D_03c+$D_04c+$D_21c+$D_22c+$D_23c+$ISRfin;
            $d03w=$D_03c; $d04w=$D_04c; $d21w=$D_21c; $d22w=$D_22c; $d23w=$D_23c; $isrW=$ISRfin;
        } elseif ($numerodeplazas > 1 && $empleado != $empleadoisrdatos) {
            $sumdedCP = $dedCP+$D_03dp+$D_04dp+$D_21dp+$D_22dp+$D_23dp;
            $d03w=$D_03dp; $d04w=$D_04dp; $d21w=$D_21dp; $d22w=$D_22dp; $d23w=$D_23dp; $isrW=$D_01;
        } else {
            $sumdedCP = $dedCP+$D_03c+$D_04c+$D_21c+$D_22c+$D_23c+$ISRfin;
            $d03w=$D_03c; $d04w=$D_04c; $d21w=$D_21c; $d22w=$D_22c; $d23w=$D_23c; $isrW=$ISRfin;
        }

        $percexenta = round($sueldonom+$P_PGCP,2);
        $netofin    = $percexenta - $sumdedCP;
        $prevExenta = $netoSP - $netofin;

        // Ajuste centavos equilibrio
        $equilibrar = round(
            ($P_01Ffdp+$P_02+$P_03dp+$P_04+$P_05+$P_06+$P_07+$P_08+$P_09+$P_10
            +$P_11+$P_12+$P_13+$P_15+$P_16+$P_17+$P_18CPfdp+$P_19CPfdp
            +$P_20+$P_21+$P_22+$P_23+$P_24+$P_25+$P_26+$P_27+$P_28+$P_29+$P_30
            +$P_31+$P_32+$P_33+$P_PGCP+$prevExenta+$P_36+$P_37+$P_35+$P_38+$P_39+$P_40
            +$P_01Afdp+$P_01Bfdp+$P_01Cfdp+$P_01Dfdp+$P_01E
            +$P_34+$P_41+$P_42+$P_43+$P_44+$P_45+$P_46+$P_47+$P_53+$P_54)
           -($isrW+$D_10+$D_CB+$D_02+$d03w+$d04w+$D_05+$D_06+$D_07+$D_08+$D_09
            +$D_11+$D_12+$D_13+$D_14+$D_15+$D_16+$D_17+$D_18+$D_19+$D_20+$d21w+$d22w+$d23w
            +$D_24+$D_25+$D_26+$D_27+$D_28+$D_29+$D_30+$D_31+$D_32+$D_33+$D_34+$D_35
            +$D_36+$D_37+$D_38+$D_39+$D_40+$D_41+$D_42+$D_43+$D_44+$D_45+$D_46
            +$D_47+$D_48+$D_49+$D_50+$D_51), 2);

        $prevExenta += round($netoSP - $equilibrar, 2);

        // P_PE negativo → devolver el row original de hojai sin recalcular
        if ($prevExenta < 0) {
            $row['_es_original'] = true;
            return $row;
        }

        return [
            '_es_original'=>false,
            'RFC'=>$RFC,'empleado'=>$empleado,'periodo'=>$periodo,'clavemvto'=>$clavemvto,
            'P_01Ffdp'=>$P_01Ffdp,'P_02'=>$P_02,'P_03dp'=>$P_03dp,'P_04'=>$P_04,'P_05'=>$P_05,'P_06'=>$P_06,
            'P_07'=>$P_07,'P_08'=>$P_08,'P_09'=>$P_09,'P_10'=>$P_10,'P_11'=>$P_11,'P_12'=>$P_12,
            'P_13'=>$P_13,'P_14'=>$P_14,'P_15'=>$P_15,'P_16'=>$P_16,'P_17'=>$P_17,
            'P_18CPfdp'=>$P_18CPfdp,'P_19CPfdp'=>$P_19CPfdp,
            'P_20'=>$P_20,'P_21'=>$P_21,'P_22'=>$P_22,'P_23'=>$P_23,'P_24'=>$P_24,
            'P_25'=>$P_25,'P_26'=>$P_26,'P_27'=>$P_27,'P_28'=>$P_28,'P_29'=>$P_29,'P_30'=>$P_30,
            'isrW'=>$isrW,'D_10'=>$D_10,'P_DI'=>$P_DI,'P_C1'=>$P_C1,'P_C2'=>$P_C2,
            'P_31'=>$P_31,'P_32'=>$P_32,'P_33'=>$P_33,'D_CB'=>$D_CB,'D_02'=>$D_02,
            'd03w'=>$d03w,'d04w'=>$d04w,'D_05'=>$D_05,'D_06'=>$D_06,'D_07'=>$D_07,
            'D_08'=>$D_08,'D_09'=>$D_09,'D_11'=>$D_11,'D_12'=>$D_12,'D_13'=>$D_13,
            'D_14'=>$D_14,'D_15'=>$D_15,'D_16'=>$D_16,'D_17'=>$D_17,'D_18'=>$D_18,
            'D_19'=>$D_19,'D_20'=>$D_20,'d21w'=>$d21w,'d22w'=>$d22w,'d23w'=>$d23w,
            'D_24'=>$D_24,'D_25'=>$D_25,'D_26'=>$D_26,'D_27'=>$D_27,'D_28'=>$D_28,
            'P_MC'=>$P_MC,'P_PGCP'=>$P_PGCP,'prevExenta'=>$prevExenta,
            'P_36'=>$P_36,'D_29'=>$D_29,'P_37'=>$P_37,'D_30'=>$D_30,'D_31'=>$D_31,
            'P_35'=>$P_35,'P_38'=>$P_38,'P_39'=>$P_39,'D_32'=>$D_32,'D_33'=>$D_33,
            'D_34'=>$D_34,'D_35'=>$D_35,'P_40'=>$P_40,'D_36'=>$D_36,'D_37'=>$D_37,
            'P_01Afdp'=>$P_01Afdp,'P_01Bfdp'=>$P_01Bfdp,'P_01Cfdp'=>$P_01Cfdp,'P_01Dfdp'=>$P_01Dfdp,'P_01E'=>$P_01E,
            'P_34'=>$P_34,'D_38'=>$D_38,'P_41'=>$P_41,'P_42'=>$P_42,'P_43'=>$P_43,
            'P_44'=>$P_44,'P_45'=>$P_45,'P_46'=>$P_46,'P_47'=>$P_47,
            'D_39'=>$D_39,'D_40'=>$D_40,'D_41'=>$D_41,'D_42'=>$D_42,'D_01A'=>$D_01A,
            'D_43'=>$D_43,'D_44'=>$D_44,'D_45'=>$D_45,'D_46'=>$D_46,'D_47'=>$D_47,'D_48'=>$D_48,'D_49'=>$D_49,'D_50'=>$D_50,
            'TIPO'=>$TIPO,'QUINCENA'=>$QUINCENA,'LAPSO'=>$LAPSO,'PLANTEL'=>$PLANTEL,'NOPUESTO'=>$NOPUESTO,'LEIDO'=>$LEIDO,
            'AP_PAT'=>$AP_PAT,'AP_MAT'=>$AP_MAT,'NOMBRE'=>$NOMBRE,'CATEGORIA'=>$CATEGORIA,
            'HORAS'=>$HORAS,'NIVEL'=>$NIVEL,'FECHAOLD'=>$FECHAOLD,'TIPOPER'=>$TIPOPER,
            'ZONA'=>$ZONA,'SEMESTRE'=>$SEMESTRE,'TPLANTEL'=>$TPLANTEL,'TIPOSIN'=>$TIPOSIN,
            'MUTUAL'=>$MUTUAL,'FACORE'=>$FACORE,'CEDULAIMSS'=>$CEDULAIMSS,
            'REGIMENPENSIONARIO'=>$REGIMENPENSIONARIO,'D_51'=>$D_51,'P_53'=>$P_53,'P_54'=>$P_54,
        ];
    }

    // =========================================================================
    // BATCH INSERT
    // =========================================================================

    private static function flushBatch(array $filas, string $quincena): void
    {
        $placeholders = [];
        $params = [];
        $n = 131; // número de columnas en COLUMNAS_HOJAICP

        foreach ($filas as $f) {
            $v = self::mapInsert($f, $quincena);
            $placeholders[] = '(' . implode(',', array_fill(0, count($v), '?')) . ')';
            array_push($params, ...$v);
        }

        $sql = 'INSERT INTO hojaicp (' . self::COLUMNAS_HOJAICP . ') VALUES '
             . implode(',', $placeholders);

        self::beginTransaction();
        try {
            self::execute($sql, $params);
            self::commit();
        } catch (Throwable $e) {
            self::rollBack();
            throw $e;
        }
    }

    private static function mapInsert(array $f, string $quincena): array
    {
        if (!empty($f['_es_original'])) {
            return [
                $f['RFC'],$f['empleado'],$f['periodo'],$f['clavemvto'],
                $f['P_01'],$f['P_02'],$f['P_03'],$f['P_04'],$f['P_05'],$f['P_06'],
                $f['P_07'],$f['P_08'],$f['P_09'],$f['P_10'],$f['P_11'],$f['P_12'],
                $f['P_13'],$f['P_14'],$f['P_15'],$f['P_16'],$f['P_17'],
                $f['P_18'],$f['P_19'],$f['P_20'],$f['P_21'],$f['P_22'],
                $f['P_23'],$f['P_24'],$f['P_25'],$f['P_26'],$f['P_27'],$f['P_28'],$f['P_29'],$f['P_30'],
                $f['D_01'],$f['D_10'],$f['P_DI'],$f['P_C1'],$f['P_C2'],
                $f['P_31'],$f['P_32'],$f['P_33'],$f['D_CB'],$f['D_02'],
                $f['D_03'],$f['D_04'],$f['D_05'],$f['D_06'],$f['D_07'],
                $f['D_08'],$f['D_09'],$f['D_11'],$f['D_12'],$f['D_13'],$f['D_14'],$f['D_15'],
                $f['D_16'],$f['D_17'],$f['D_18'],$f['D_19'],$f['D_20'],
                $f['D_21'],$f['D_22'],$f['D_23'],$f['D_24'],
                $f['D_25'],$f['D_26'],$f['D_27'],$f['D_28'],
                $f['P_MC'],$f['P_PG'],$f['P_PE'],$f['P_36'],$f['D_29'],
                $f['P_37'],$f['D_30'],$f['D_31'],$f['P_35'],$f['P_38'],$f['P_39'],
                $f['D_32'],$f['D_33'],$f['D_34'],$f['D_35'],$f['P_40'],$f['D_36'],$f['D_37'],
                $f['P_01A'],$f['P_01B'],$f['P_01C'],$f['P_01D'],$f['P_01E'],
                $f['P_34'],$f['D_38'],$f['P_41'],$f['P_42'],$f['P_43'],
                $f['P_44'],$f['P_45'],$f['P_46'],$f['P_47'],
                $f['D_39'],$f['D_40'],$f['D_41'],$f['D_42'],$f['D_01A'],
                $f['D_43'],$f['D_44'],$f['D_45'],$f['D_46'],$f['D_47'],$f['D_48'],$f['D_49'],$f['D_50'],
                $f['TIPO'],$f['QUINCENA'],$f['LAPSO'],$f['PLANTEL'],$f['NOPUESTO'],$f['LEIDO'],
                $f['AP_PAT'],$f['AP_MAT'],$f['NOMBRE'],$f['CATEGORIA'],
                $f['HORAS'],$f['NIVEL'],$f['FECHAOLD'],$f['TIPOPER'],$f['ZONA'],
                $f['SEMESTRE'],$f['TPLANTEL'],$f['TIPOSIN'],$f['MUTUAL'],$f['FACORE'],
                $f['CEDULAIMSS'],$f['REGIMENPENSIONARIO'],
                $quincena,$f['D_51'],$f['P_53'],$f['P_54'],
            ];
        }

        return [
            $f['RFC'],$f['empleado'],$f['periodo'],$f['clavemvto'],
            $f['P_01Ffdp'],$f['P_02'],$f['P_03dp'],$f['P_04'],$f['P_05'],$f['P_06'],
            $f['P_07'],$f['P_08'],$f['P_09'],$f['P_10'],$f['P_11'],$f['P_12'],
            $f['P_13'],$f['P_14'],$f['P_15'],$f['P_16'],$f['P_17'],
            $f['P_18CPfdp'],$f['P_19CPfdp'],
            $f['P_20'],$f['P_21'],$f['P_22'],$f['P_23'],$f['P_24'],
            $f['P_25'],$f['P_26'],$f['P_27'],$f['P_28'],$f['P_29'],$f['P_30'],
            $f['isrW'],$f['D_10'],$f['P_DI'],$f['P_C1'],$f['P_C2'],
            $f['P_31'],$f['P_32'],$f['P_33'],$f['D_CB'],$f['D_02'],
            $f['d03w'],$f['d04w'],$f['D_05'],$f['D_06'],$f['D_07'],
            $f['D_08'],$f['D_09'],$f['D_11'],$f['D_12'],$f['D_13'],
            $f['D_14'],$f['D_15'],$f['D_16'],$f['D_17'],$f['D_18'],
            $f['D_19'],$f['D_20'],$f['d21w'],$f['d22w'],$f['d23w'],
            $f['D_24'],$f['D_25'],$f['D_26'],$f['D_27'],$f['D_28'],
            $f['P_MC'],$f['P_PGCP'],$f['prevExenta'],$f['P_36'],$f['D_29'],
            $f['P_37'],$f['D_30'],$f['D_31'],$f['P_35'],$f['P_38'],$f['P_39'],
            $f['D_32'],$f['D_33'],$f['D_34'],$f['D_35'],$f['P_40'],$f['D_36'],$f['D_37'],
            $f['P_01Afdp'],$f['P_01Bfdp'],$f['P_01Cfdp'],$f['P_01Dfdp'],$f['P_01E'],
            $f['P_34'],$f['D_38'],$f['P_41'],$f['P_42'],$f['P_43'],
            $f['P_44'],$f['P_45'],$f['P_46'],$f['P_47'],
            $f['D_39'],$f['D_40'],$f['D_41'],$f['D_42'],$f['D_01A'],
            $f['D_43'],$f['D_44'],$f['D_45'],$f['D_46'],$f['D_47'],$f['D_48'],$f['D_49'],$f['D_50'],
            $f['TIPO'],$f['QUINCENA'],$f['LAPSO'],$f['PLANTEL'],$f['NOPUESTO'],$f['LEIDO'],
            $f['AP_PAT'],$f['AP_MAT'],$f['NOMBRE'],$f['CATEGORIA'],
            $f['HORAS'],$f['NIVEL'],$f['FECHAOLD'],$f['TIPOPER'],$f['ZONA'],
            $f['SEMESTRE'],$f['TPLANTEL'],$f['TIPOSIN'],$f['MUTUAL'],$f['FACORE'],
            $f['CEDULAIMSS'],$f['REGIMENPENSIONARIO'],
            $quincena,$f['D_51'],$f['P_53'],$f['P_54'],
        ];
    }

    // =========================================================================
    // POST-PROCESO JUBILADOS
    // =========================================================================

    private static function procesarJubilados(string $quincena): void
    {
        $cols = self::COLUMNAS_HOJAICP;
        self::execute(
            "DELETE FROM hojaicp WHERE numeroquincena=?
              AND empleado IN (SELECT CAST(Numero_Empleado AS UNSIGNED) FROM jubilados)",
            [$quincena]
        );
        self::execute(
            "INSERT INTO hojaicp ($cols)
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
             FROM hojai WHERE numeroquincena=?
               AND empleado IN (SELECT CAST(Numero_Empleado AS UNSIGNED) FROM jubilados)",
            [$quincena, $quincena]
        );
        self::execute("UPDATE hojaicp SET P_PE=P_14+P_PE WHERE numeroquincena=? AND P_14>0", [$quincena]);
        self::execute("UPDATE hojaicp SET P_14=0          WHERE numeroquincena=? AND P_14>0", [$quincena]);
    }

    // =========================================================================
    // PARÁMETROS FISCALES
    // =========================================================================

    private static function getSalarioMinimo2017(): float
    {
        $r = self::fetchOne('SELECT zonaa FROM salariominimo WHERE ano=2017 LIMIT 1');
        return $r ? (float)$r['zonaa'] : 0.0;
    }

    private static function getParametrosISSSTe(): array
    {
        return self::fetchOne('SELECT d03,d04,d21,d22,d23,factor FROM issste LIMIT 1') ?: [];
    }

    private static function getTablaISR(): array
    {
        return self::fetchAll(
            'SELECT LimiteInferior,LimiteSuperior,PorCientoParaAplicarse,cuotafija
               FROM isr ORDER BY LimiteInferior'
        );
    }

    private static function precargarTotalesRFC(string $quincena): array
    {
        $tot = []; $empMap = [];
        $rows = self::fetchAll(
            "SELECT rfc, COUNT(rfc) AS contador,
                SUM(P_01) AS p1, SUM(P_01A) AS P1A, SUM(P_01B) AS P1B,
                SUM(P_01C) AS P1C, SUM(P_01D) AS P1D, SUM(P_01E) AS P1E,
                SUM(P_18) AS P118, SUM(P_19) AS P119, SUM(P_03) AS P13,
                SUM(D_03) AS D03s, SUM(D_04) AS D04s,
                SUM(D_21) AS D21s, SUM(D_22) AS D22s, SUM(D_23) AS D23s
             FROM hojai WHERE numeroquincena=? GROUP BY rfc",
            [$quincena]
        );
        foreach ($rows as $r) { $tot[$r['rfc']] = $r; }

        $dobles = array_keys(array_filter($tot, fn($t) => (int)$t['contador'] > 1));
        if (!empty($dobles)) {
            $ph  = implode(',', array_fill(0, count($dobles), '?'));
            $emp = self::fetchAll(
                "SELECT rfc,empleado FROM hojai
                  WHERE (D_01>0 OR P_14>0 OR D_03>0)
                    AND numeroquincena=? AND rfc IN ($ph) ORDER BY empleado",
                array_merge([$quincena], $dobles)
            );
            foreach ($emp as $e) { $empMap[$e['rfc']] = $e['empleado']; }
        }
        return [$tot, $empMap];
    }

    // =========================================================================
    // ISR QUINCENAL
    // =========================================================================

    private static function calcularISRQuincenal(float $base, array $tabla): float
    {
        foreach ($tabla as $t) {
            if ($base >= (float)$t['LimiteInferior'] && $base <= (float)$t['LimiteSuperior']) {
                $isr = round(($base-(float)$t['LimiteInferior'])
                    *((float)$t['PorCientoParaAplicarse']/100)+(float)$t['cuotafija'], 2);
                if ($base <= self::TOPE_SUBSIDIO) {
                    $isr = round($isr - self::SUBSIDIO_PARA_EMPLEO, 2);
                }
                $q = round($isr/2, 2);
                return $q < 0 ? 0.0 : $q;
            }
        }
        return 0.0;
    }
}
