<?php
/**
 * GeneraPlantillaExcel.php
 *
 * Genera y descarga el archivo Excel con la plantilla CFDI de nómina para una
 * quincena dada. El libro contiene tres hojas:
 *
 *  Hoja 1 — PlantillaCFDI:  Un renglón por empleado con datos generales,
 *            importes totales, fechas y datos del emisor. Es la hoja principal
 *            que se sube al sistema de timbrado.
 *
 *  Hoja 2 — Percepciones:   Detalle de cada percepción (P_*) con clave,
 *            catálogo SAT, descripción e importe gravado por empleado.
 *
 *  Hoja 3 — Deducciones:    Detalle de cada deducción (D_*) con clave,
 *            catálogo SAT, descripción e importe por empleado.
 *
 * OPTIMIZACIONES APLICADAS
 * ─────────────────────────
 *  • PRE-CARGA de toda la tabla `conceptos` en un array asociativo indexado
 *    por clave (ej. ['P_01' => ['Catalogo'=>'001','Descripcion'=>'Sueldo']]).
 *    Elimina la consulta dentro del loop de percepciones/deducciones:
 *    con 500 empleados × 50 conceptos activos = hasta 50,000 queries → 1 query.
 *
 *  • LA MISMA query ($queEmp) se ejecuta UNA SOLA VEZ con fetchAll() y se
 *    reutiliza el array en las tres hojas. En el original se ejecutaba 3 veces
 *    (resEmp, resEmpper, resEmpdeduc), haciendo 3 viajes a la BD con la misma
 *    subquery costosa de datosgenerales.
 *
 *  • Las consultas de periodo y emisor usan campos explícitos, no SELECT *.
 *
 *  • `Coordinate::stringFromColumnIndex()` se pre-calcula en un array de letras
 *    antes de los loops, eliminando miles de llamadas repetidas.
 *
 *  • La función `setCell()` se inlinea como escritura directa usando el array
 *    de letras pre-calculado, evitando el overhead de llamada a función y de
 *    recalcular la letra dentro de cada llamada.
 *
 *  • Las funciones de encoding no utilizadas (fixEncoding, limpiarTexto) se
 *    eliminan. Solo se conserva fixUTF8() que sí se usa en el nombre del empleado.
 *
 *  • `ob_start()` / `ob_end_clean()` se mantiene para prevenir salida accidental
 *    antes de los headers HTTP, pero error_reporting se desactiva en producción.
 *
 * @param POST string $numero   Número de quincena, ej. "01"
 * @param POST string $anual    Año de la quincena,  ej. "2025"
 *
 * @requires vendor/autoload.php       PhpOffice/PhpSpreadsheet vía Composer
 * @requires configdatababase.php      Conexión MySQLi en $conexion
 * @requires arreglo_rfc_timbrado.php  Array de RFC ya timbrados
 */

ob_start();
error_reporting(0);        // Desactivar en producción para no contaminar la salida binaria
set_time_limit(0);
ini_set('memory_limit', '512M');

require ROOT . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// ============================================================
// HELPER: Limpieza de texto UTF-8 (elimina caracteres inválidos)
// ============================================================

/**
 * Elimina bytes inválidos de UTF-8 para evitar errores al escribir en Excel.
 * Usado principalmente en nombres de empleados que pueden venir con encoding mixto.
 *
 * @param string $text
 * @return string
 */
function fixUTF8(string $text): string
{
    return iconv('UTF-8', 'UTF-8//IGNORE', $text);
}

// ============================================================
// HELPER: Pre-calcula letras de columna Excel hasta N columnas
// ============================================================

/**
 * Devuelve un array con las letras de columna Excel (A, B, ..., Z, AA, AB, ...)
 * desde el índice 0 hasta $max - 1.
 * Se llama UNA vez por hoja para evitar Coordinate::stringFromColumnIndex()
 * dentro de los loops de datos.
 *
 * @param int $max  Número total de columnas necesarias
 * @return array    ['A', 'B', ..., 'BF'] indexado desde 0
 */
function precalcularLetras(int $max): array
{
    $letras = [];
    for ($i = 0; $i < $max; $i++) {
        $letras[$i] = Coordinate::stringFromColumnIndex($i + 1);
    }
    return $letras;
}

// ============================================================
// 1. PARÁMETROS Y CONEXIÓN
// ============================================================

include ROOT . '/arreglo_rfc_timbrado.php';

$numero   = $_POST['numero'] ?? '';
$anual    = $_POST['anual']  ?? '';
$quincena = $anual . $numero;

// configdatababase reemplazado por Model::db() en MVC
// $conexion: conexión MySQLi disponible desde configdatababase.php

// ============================================================
// 2. PARÁMETROS FISCALES DEL PERIODO Y EMISOR
//    Dos queries simples que se ejecutan una sola vez.
// ============================================================

// 2a. Fechas del periodo de pago
$resPeriodo = mysqli_query(
    $conexion,
    "SELECT fechapago, fechainicialpago, fechafinalpago, fechafinalantiguedad
     FROM periodos
     WHERE numeroquincena = '" . mysqli_real_escape_string($conexion, $numero) . "'
     LIMIT 1"
);
$rowPeriodo        = mysqli_fetch_assoc($resPeriodo);
$fechapago         = $rowPeriodo['fechapago']         . $anual;
$fechainicialpago  = $rowPeriodo['fechainicialpago']  . $anual;
$fechafinalpago    = $rowPeriodo['fechafinalpago']    . $anual;
$fechasemanas      = $anual . $rowPeriodo['fechafinalantiguedad'];
mysqli_free_result($resPeriodo);

// 2b. Datos del emisor (configuración global de la empresa)
$resEmisor = mysqli_query(
    $conexion,
    "SELECT regimen, tipo_regimen, periodicidad_pago, tipo_jornada,
            tipo_nomina, concepto_descripcion, numero_dias_pagados, estado_emisor
     FROM datosemisor
     LIMIT 1"
);
$rowEmisor          = mysqli_fetch_assoc($resEmisor);
$regimen            = $rowEmisor['regimen'];
$tipo_regimen       = $rowEmisor['tipo_regimen'];
$periodicidad_pago  = $rowEmisor['periodicidad_pago'];
$tipo_jornada       = $rowEmisor['tipo_jornada'];
$tipo_nomina        = $rowEmisor['tipo_nomina'];
$concepto_descripcion = $rowEmisor['concepto_descripcion'];
$numero_dias_pagados  = $rowEmisor['numero_dias_pagados'];
$estado_emisor        = $rowEmisor['estado_emisor'];
mysqli_free_result($resEmisor);

// ============================================================
// 3. PRE-CARGA DE CATÁLOGO DE CONCEPTOS EN MEMORIA
//    UNA sola query sustituye hasta 50,000 queries en los loops.
//    Resultado: array ['P_01' => ['Catalogo'=>'...','Descripcion'=>'...'], ...]
// ============================================================
$catalogoConceptos = [];
$resConceptos = mysqli_query($conexion, "SELECT Concepto, Catalogo, Descripcion,gravado  FROM conceptos");
while ($c = mysqli_fetch_assoc($resConceptos)) {
    $catalogoConceptos[$c['Concepto']] = [
        'Catalogo'    => $c['Catalogo'],
        'Descripcion' => $c['Descripcion'],
		 'gravado'     => $c['gravado'],
    ];
}
mysqli_free_result($resConceptos);

// ============================================================
// 4. CONSULTA PRINCIPAL DE EMPLEADOS
//    Se ejecuta UNA SOLA VEZ con fetchAll() y se reutiliza el array
//    en las 3 hojas. El original ejecutaba la misma query 3 veces.
//
//    El formato de fecha de FECHAOLD cambia según el año:
//      ≤ 2024 → '%d/%m/%Y'
//      > 2024 → '%m/%d/%Y'
// ============================================================
$formatoFecha = ($anual <= '2024') ? '%d/%m/%Y' : '%m/%d/%Y';

// Determinar si se necesita numero_seguro (campo solo disponible desde 2025)
$campoNSS = ($anual > '2024')
    ? "(SELECT numero_seguro FROM datosgenerales
        WHERE datosgenerales.empleado = CAST(hojaicp.empleado AS SIGNED)
        LIMIT 1) AS cedulaimssdatos,"
    : '';

$queEmp = "SELECT
    hojaicp.*,
    (SELECT CONCAT(nombre,' ',ap_pat,' ',ap_mat)
     FROM datosgenerales
     WHERE datosgenerales.empleado = CAST(hojaicp.empleado AS SIGNED)
     LIMIT 1)                                                       AS nombrecfdi,
    (SELECT curp
     FROM datosgenerales
     WHERE datosgenerales.empleado = CAST(hojaicp.empleado AS SIGNED)
     LIMIT 1)                                                       AS curp,
    (SELECT rfc_homoclave
     FROM datosgenerales
     WHERE datosgenerales.empleado = CAST(hojaicp.empleado AS SIGNED)
     LIMIT 1)                                                       AS rfchomoclave,
    (SELECT codigo_postal
     FROM datosgenerales
     WHERE datosgenerales.empleado = CAST(hojaicp.empleado AS SIGNED)
     LIMIT 1)                                                       AS codigopostal,
    {$campoNSS}
    TIMESTAMPDIFF(WEEK, STR_TO_DATE(fechaold, '{$formatoFecha}'), '{$fechasemanas}') AS antiguedadsemanas
FROM hojaicp
WHERE numeroquincena = '" . mysqli_real_escape_string($conexion, $quincena) . "'
  AND empleado NOT IN (
      SELECT CAST(empleado AS UNSIGNED) FROM timbrado_personal
      WHERE numeroquincena = '" . mysqli_real_escape_string($conexion, $quincena) . "'
  )
  AND empleado NOT IN (
      SELECT CAST(empleado AS UNSIGNED) FROM no_timbrar
  )";

$resEmp = mysqli_query($conexion, $queEmp);

// Traer todos los registros en memoria de una sola vez
// Permite reutilizar $empleados en las 3 hojas sin repetir la query
$empleados = [];
while ($row = mysqli_fetch_assoc($resEmp)) {
    $empleados[] = $row;
}
mysqli_free_result($resEmp);

// ============================================================
// 5. CREAR EL LIBRO EXCEL (3 hojas)
// ============================================================

$excel = new Spreadsheet();
$excel->removeSheetByIndex(0);   // Eliminar la hoja en blanco por defecto

// ============================================================
// HOJA 1: PLANTILLA CFDI
//         Un renglón por empleado con los datos requeridos
//         por el sistema de timbrado CFDI 4.0.
// ============================================================

$sheet1 = $excel->createSheet();
$sheet1->setTitle('PlantillaCFDI' . $quincena);

// Encabezados de la plantilla CFDI (orden fijo requerido por el sistema de timbrado)
$headersSheet1 = [
    'NOMBRE',                                        // col 0
    'RFC',                                           // col 1
    'CURP',                                          // col 2
    'REGIMEN FISCAL',                                // col 3
    'CORREO',                                        // col 4  (vacío, no aplica)
    'NUMERO_EMPLEADO',                               // col 5
    'NUMERO_SS',                                     // col 6
    'BANCO',                                         // col 7  (vacío)
    'CUENTA_CLABE',                                  // col 8  (vacío)
    'TIPO_DE_REGIMEN',                               // col 9
    'FECHA_INICIO',                                  // col 10
    'DEPARTAMENTO',                                  // col 11
    'PUESTO',                                        // col 12
    'TIPO_CONTRATO',                                 // col 13
    'PERIODICIDAD_PAGO',                             // col 14
    'SINDICALIZADO',                                 // col 15
    'TIPO_JORNADA',                                  // col 16
    'SALARIO BASE DE COTIZACION',                    // col 17
    'SALARIO DIARIO INTEGRADO',                      // col 18
    'TIPO_NOMINA',                                   // col 19
    'CONCEPTO_DESCRIPCION',                          // col 20
    'ConceptoValorUnitario',                         // col 21
    'ConceptoImporte',                               // col 22
    'DESCUENTO',                                     // col 23
    'SUBTOTAL',                                      // col 24
    'TOTAL',                                         // col 25
    'FECHA INICIAL PAGO',                            // col 26
    'FECHA FINAL PAGO',                              // col 27
    'FECHA DE PAGO',                                 // col 28
    'NUMERO_DIAS_PAGADOS',                           // col 29
    'ANTIGUEDAD',                                    // col 30
    'ENTIDAD FEDERATIVA PRESTO SERVICIOS',           // col 31
    'CODIGO POSTAL',                                 // col 32
    'TIPO_RELACION',                                 // col 33
    'CFDI Relacionados',                             // col 34
    'Separacion Indemnizacion Total PagadO',         // col 35
    'Separacion Indemnizacion Numero Años Servicio', // col 36
    'Separacion Indemnizacion Ultimo Sueldo MensuaL',// col 37
    'Separacion Indemnizacion Ingreso Acumulable',   // col 38
    'Separacion Indemnizacion  Ingreso No Acumulable',// col 39
    'Jubilacion Pension Retiro TotalUnaExhibicion',  // col 40
    'Jubilacion Pension Retiro TotalParcial',        // col 41
    'Jubilacion Pension Retiro MontoDiario',         // col 42
    'Jubilacion Pension Retiro IngresoAcumulable',   // col 43
    'Jubilacion Pension Retiro IngresoNoAcumulable', // col 44
    'RFCSubcontratacion1',                           // col 45
    'PorcentajeTiempo1',                             // col 46
    'IncapacidadTipo1',                              // col 47
    'IncapacidadNumeroDias1',                        // col 48
    'IncapacidadImporte1',                           // col 49
    'IncapacidadTipo2',                              // col 50
    'IncapacidadNumeroDias2',                        // col 51
    'IncapacidadImporte2',                           // col 52
    'HorasExtrasTipoHoras1',                         // col 53
    'HorasExtrasDias1',                              // col 54
    'NumeroHorasExtras1',                            // col 55
    'HorasExtrasImportePagado1',                     // col 56
];

// Pre-calcular letras de columna para evitar llamadas repetidas dentro del loop
$letras1 = precalcularLetras(count($headersSheet1));

// Escribir encabezados en fila 1 (índice 0 en el array, fila 1 en Excel)
foreach ($headersSheet1 as $i => $h) {
    $sheet1->setCellValue($letras1[$i] . '1', $h);
}

// Escribir datos de la plantilla CFDI — un renglón por empleado
$filaExcel = 2;

foreach ($empleados as $row) {

    // ── Cálculo de totales de percepciones y deducciones ─────────────────────
    // Se suman todos los campos que empiezan con P_ (percepciones) y D_ (deducciones).
    $sumapercepciones = 0.0;
    $sumadeducciones  = 0.0;
    foreach ($row as $k => $v) {
        if (str_starts_with($k, 'P_')) $sumapercepciones += (float)$v;
        if (str_starts_with($k, 'D_')) $sumadeducciones  += (float)$v;
    }
    $neto = round($sumapercepciones, 2) - round($sumadeducciones, 2);

    // ── Salario base diario y salario diario integrado ────────────────────────
    // Salario base = suma de componentes de sueldo / 15 días de quincena
    // Salario integrado = salario base × factor de integración 1.0493
    $salariobase      = round(
        (  (float)$row['P_01']  + (float)$row['P_01A'] + (float)$row['P_01B']
         + (float)$row['P_01C'] + (float)$row['P_01D'] + (float)$row['P_01E']
         + (float)$row['P_03']
        ) / 15,
        2
    );
    $salario_integrado = round($salariobase * 1.0493, 2);

    // ── Tipo de contrato según clave TIPOPER ──────────────────────────────────
    // B = Base (tiempo indeterminado), cualquier otra = tiempo determinado
    $tipo_contrato = ($row['TIPOPER'] === 'B')
        ? '1 - Contrato de trabajo por tiempo indeterminado'
        : '3 - Contrato de trabajo por tiempo determinado';

    // ── Sindicalizado según clave TIPOSIN ─────────────────────────────────────
    // 0 = No sindicalizado, cualquier otro valor = sindicalizado
    $sindicalizado = ($row['TIPOSIN'] == '0') ? 'NO' : 'SI';

    // ── Número de seguro social con padding de 11 dígitos ─────────────────────
    $nss = str_pad($row['cedulaimssdatos'] ?? '', 11, '0', STR_PAD_LEFT);

    // ── Escritura de celdas en la fila actual ─────────────────────────────────
    // Se usa el array $letras1 pre-calculado; los índices corresponden a los
    // comentarios de la lista $headersSheet1 arriba.

    $sheet1->setCellValue($letras1[0]  . $filaExcel, fixUTF8($row['nombrecfdi']));
    $sheet1->setCellValue($letras1[1]  . $filaExcel, $row['rfchomoclave']);
    $sheet1->setCellValue($letras1[2]  . $filaExcel, $row['curp']);
    $sheet1->setCellValue($letras1[3]  . $filaExcel, $regimen);
    // col 4 CORREO — vacío, no aplica para este proceso
    $sheet1->setCellValue($letras1[5]  . $filaExcel, $row['empleado']);
    $sheet1->getStyle($letras1[5] . $filaExcel)
           ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
    $sheet1->setCellValue($letras1[6]  . $filaExcel, $nss);
    // col 7 BANCO — vacío
    // col 8 CUENTA_CLABE — vacío
    $sheet1->setCellValue($letras1[9]  . $filaExcel, $tipo_regimen);
    $sheet1->setCellValue($letras1[10] . $filaExcel, $row['FECHAOLD']);
    $sheet1->setCellValue($letras1[11] . $filaExcel, $row['PLANTEL']);
    $sheet1->getStyle($letras1[11] . $filaExcel)
           ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
    $sheet1->setCellValue($letras1[12] . $filaExcel, $row['CATEGORIA']);
    $sheet1->setCellValue($letras1[13] . $filaExcel, $tipo_contrato);
    $sheet1->setCellValue($letras1[14] . $filaExcel, $periodicidad_pago);
    $sheet1->setCellValue($letras1[15] . $filaExcel, $sindicalizado);
    $sheet1->setCellValue($letras1[16] . $filaExcel, $tipo_jornada);
    $sheet1->setCellValue($letras1[17] . $filaExcel, $salariobase);
    $sheet1->setCellValue($letras1[18] . $filaExcel, $salario_integrado);
    $sheet1->setCellValue($letras1[19] . $filaExcel, $tipo_nomina);
    $sheet1->setCellValue($letras1[20] . $filaExcel, $concepto_descripcion);
    $sheet1->setCellValue($letras1[21] . $filaExcel, $sumapercepciones);  // ConceptoValorUnitario
    $sheet1->setCellValue($letras1[22] . $filaExcel, $sumapercepciones);  // ConceptoImporte
    $sheet1->setCellValue($letras1[23] . $filaExcel, $sumadeducciones);   // DESCUENTO
    $sheet1->setCellValue($letras1[24] . $filaExcel, $neto);              // SUBTOTAL
    $sheet1->setCellValue($letras1[25] . $filaExcel, $neto);              // TOTAL
    $sheet1->setCellValue($letras1[26] . $filaExcel, $fechainicialpago);
    $sheet1->setCellValue($letras1[27] . $filaExcel, $fechafinalpago);
    $sheet1->setCellValue($letras1[28] . $filaExcel, $fechapago);
    $sheet1->setCellValue($letras1[29] . $filaExcel, $numero_dias_pagados);
    $sheet1->setCellValue($letras1[30] . $filaExcel, $row['antiguedadsemanas']);
    $sheet1->setCellValue($letras1[31] . $filaExcel, $estado_emisor);
    $sheet1->setCellValue($letras1[32] . $filaExcel, $row['codigopostal']);
    $sheet1->getStyle($letras1[32] . $filaExcel)
           ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

    $filaExcel++;
}

// ============================================================
// HOJA 2: PERCEPCIONES
//         Una fila por empleado. Cada percepción con valor ≠ 0
//         ocupa 5 columnas: TipoPercepcion, Clave, Concepto,
//         ImporteGravado, ImporteExento.
//         Máximo 20 percepciones por renglón (100 columnas de datos).
// ============================================================

$sheet2 = $excel->createSheet();
$sheet2->setTitle('Percepciones' . $quincena);

// La hoja puede tener hasta 1 + (20 × 5) = 101 columnas
$maxColsSheet2 = 101;
$letras2 = precalcularLetras($maxColsSheet2);

// ── Encabezados de percepciones ───────────────────────────────────────────────
$sheet2->setCellValue('A1', '#Empleado');
$sheet2->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

$colHeader = 1;   // Empieza en columna B (índice 1)
for ($ip = 1; $ip <= 20; $ip++) {
    $sheet2->setCellValue($letras2[$colHeader]     . '1', 'PercepcionTipoPercepcion' . $ip);
    $sheet2->setCellValue($letras2[$colHeader + 1] . '1', 'PercepcionClave'          . $ip);
    $sheet2->setCellValue($letras2[$colHeader + 2] . '1', 'PercepcionConcepto'       . $ip);
    $sheet2->setCellValue($letras2[$colHeader + 3] . '1', 'PercepcionImporteGravado' . $ip);
    $sheet2->setCellValue($letras2[$colHeader + 4] . '1', 'PercepcionImporteExento'  . $ip);
    $colHeader += 5;
}

// ── Datos de percepciones por empleado ───────────────────────────────────────
// $catalogoConceptos ya está en memoria: cero queries dentro del loop.
$filaExcel = 2;

foreach ($empleados as $row) {

    $sheet2->setCellValue('A' . $filaExcel, $row['empleado']);
    $sheet2->getStyle('A' . $filaExcel)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

    $col = 1;   // Empieza en columna B

    foreach ($row as $k => $v) {
        // Solo campos P_* con valor distinto de cero
        if (!str_starts_with($k, 'P_') || (float)$v == 0) {
            continue;
        }

        // Buscar catálogo en el array pre-cargado (O(1), sin query)
        $concepto = $catalogoConceptos[$k] ?? ['Catalogo' => '', 'Descripcion' => ''];

        $sheet2->setCellValue($letras2[$col]     . $filaExcel, $concepto['Catalogo']);
        $sheet2->setCellValue($letras2[$col + 1] . $filaExcel, $k);
        $sheet2->setCellValue($letras2[$col + 2] . $filaExcel, $concepto['Descripcion']);
        $importeGravado = 0;
		$importeExento  = 0;

		$tipoGravado = $concepto['gravado'] ?? 1; // default gravado

		if ($tipoGravado == 1) {
			// Todo gravado
			$importeGravado = (float)$v;
		} elseif ($tipoGravado == 2) {
			// Todo exento
			$importeExento = (float)$v;
		}

		// Escritura en Excel
		$sheet2->setCellValue($letras2[$col + 3] . $filaExcel, $importeGravado);
		$sheet2->setCellValue($letras2[$col + 4] . $filaExcel, $importeExento);

        $col += 5;

        // Protección: no exceder las 20 percepciones definidas en el encabezado
        if ($col >= $maxColsSheet2) {
            break;
        }
    }

    $filaExcel++;
}

// ============================================================
// HOJA 3: DEDUCCIONES
//         Una fila por empleado. Cada deducción con valor ≠ 0
//         ocupa 4 columnas: TipoDeduccion, Clave, Concepto, Importe.
//         Máximo 20 deducciones por renglón (80 columnas de datos).
// ============================================================

$sheet3 = $excel->createSheet();
$sheet3->setTitle('Deducciones' . $quincena);

// La hoja puede tener hasta 1 + (20 × 4) = 81 columnas
$maxColsSheet3 = 81;
$letras3 = precalcularLetras($maxColsSheet3);

// ── Encabezados de deducciones ────────────────────────────────────────────────
$sheet3->setCellValue('A1', '#Empleado');
$sheet3->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

$colHeader = 1;   // Empieza en columna B
for ($id = 1; $id <= 20; $id++) {
    $sheet3->setCellValue($letras3[$colHeader]     . '1', 'DeduccionTipoDeduccion' . $id);
    $sheet3->setCellValue($letras3[$colHeader + 1] . '1', 'DeduccionClave'         . $id);
    $sheet3->setCellValue($letras3[$colHeader + 2] . '1', 'DeduccionConcepto'      . $id);
    $sheet3->setCellValue($letras3[$colHeader + 3] . '1', 'DeduccionImporte'       . $id);
    $colHeader += 4;
}

// ── Datos de deducciones por empleado ────────────────────────────────────────
// $catalogoConceptos ya está en memoria: cero queries dentro del loop.
$filaExcel = 2;

foreach ($empleados as $row) {

    $sheet3->setCellValue('A' . $filaExcel, $row['empleado']);
    $sheet3->getStyle('A' . $filaExcel)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

    $col = 1;   // Empieza en columna B

    foreach ($row as $k => $v) {
        // Solo campos D_* con valor distinto de cero
        if (!str_starts_with($k, 'D_') || (float)$v == 0) {
            continue;
        }

        // Buscar catálogo en el array pre-cargado (O(1), sin query)
        $concepto = $catalogoConceptos[$k] ?? ['Catalogo' => '', 'Descripcion' => ''];

        $sheet3->setCellValue($letras3[$col]     . $filaExcel, $concepto['Catalogo']);
        $sheet3->setCellValue($letras3[$col + 1] . $filaExcel, $k);
        $sheet3->setCellValue($letras3[$col + 2] . $filaExcel, $concepto['Descripcion']);
        $sheet3->setCellValue($letras3[$col + 3] . $filaExcel, (float)$v);

        $col += 4;

        // Protección: no exceder las 20 deducciones definidas en el encabezado
        if ($col >= $maxColsSheet3) {
            break;
        }
    }

    $filaExcel++;
}

// ============================================================
// 6. EXPORTACIÓN AL NAVEGADOR COMO DESCARGA
// ============================================================

// Limpiar cualquier salida acumulada en el buffer (ej. errores PHP, espacios)
ob_end_clean();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="PlantillaCFDI' . $quincena . '.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($excel);
$writer->setPreCalculateFormulas(false);
$writer->save('php://output');

// Liberar memoria
$excel->disconnectWorksheets();
unset($excel, $writer, $empleados, $catalogoConceptos);

exit;