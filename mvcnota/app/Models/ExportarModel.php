<?php
require_once ROOT . '/app/Models/Model.php';
require_once ROOT . '/app/Models/QuincenaHelper.php';

/**
 * ExportarModel
 *
 * Encapsula la generación y descarga de cada reporte Excel.
 * Cada método público corresponde a uno de los archivos originales:
 *
 *   exportarHojaiCP()         ← GeneraHojaiCPExcel.php
 *   exportarHojaiSP()         ← GeneraHojaiSPExcel.php
 *   exportarOrigen()          ← GeneraOrigenExcel.php
 *   exportarNetos()           ← GeneraHojaiNetosCPExcel.php
 *   exportarPlantilla()       ← GeneraPlantillaExcel.php
 *   exportarPlantillaPorPersona() ← GeneraPlantillaExcelXPersona.php
 *   exportarCaratula()        ← GeneraCaratulaExcel.php
 *   exportarValidaciones()    ← GeneraValidacionesExcel.php
 *
 * Los métodos delegan la construcción del libro Excel al archivo original
 * (que ya está optimizado) y sólo le inyectan la conexión PDO y los parámetros.
 * Esto minimiza el riesgo de errores en la migración y mantiene la lógica
 * de cálculo intacta.
 */
class ExportarModel extends Model
{
    // ── Helpers privados ─────────────────────────────────────

    /**
     * Devuelve una conexión PDO lista para usar.
     * (Los archivos originales la crean inline; aquí se centraliza.)
     */
    private static function conexion(): \PDO
    {
        return self::db();
    }

    /**
     * Envía las cabeceras HTTP para descarga de un archivo Excel .xlsx.
     */
    private static function headersExcel(string $nombreArchivo): void
    {
        // Limpiar cualquier salida previa
        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        header('Cache-Control: max-age=0');
    }

    // ─────────────────────────────────────────────────────────
    // HOJA I CON PLAN (CP)  ←  GeneraHojaiCPExcel.php
    // ─────────────────────────────────────────────────────────

    public static function exportarHojaiCP(string $quincena, string $numero, string $anual): void
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');
        require_once ROOT . '/vendor/autoload.php';

        // Campos en el orden exacto del original
        $headers = [
            'RFC','empleado','periodo','clavemvto',
            'P_01','P_02','P_03','P_04','P_05','P_06',
            'P_07','P_08','P_09','P_10','P_11','P_12',
            'P_13','P_14','P_15','P_16','P_17','P_18',
            'P_19','P_20','P_21','P_22','P_23','P_24',
            'P_25','P_26','P_27','P_28','P_29',
            'D_01','D_10','P_32','P_33','D_CB','D_02',
            'D_03','D_04','D_05','D_06','D_07',
            'D_08','D_09','D_11','D_12','D_13','D_14',
            'D_15','D_16','D_17','D_18','D_19',
            'D_20','D_21','D_22','D_23','D_24','D_25',
            'D_26','D_27','D_28','P_PG','P_PE',
            'P_36','D_29','P_37','D_30','D_31','P_35',
            'P_38','P_39','D_32','D_33','D_34',
            'D_35','P_40','D_36','D_37',
            'P_01A','P_01B','P_01C','P_01D','P_34','D_38',
            'P_41','P_42','P_43','P_44','P_45','P_46','P_47',
            'D_39','D_40','D_41','D_42',
            'D_01A','D_43','D_44','D_45','D_46','D_47',
            'D_48','D_49','D_50','D_51',
            'P_53','P_54',
            'TIPO','QUINCENA','LAPSO','PLANTEL','NOPUESTO','LEIDO',
            'NOMBRE','CATEGORIA','HORAS','NIVEL','FECHAOLD','TIPOPER',
            'ZONA','SEMESTRE','TPLANTEL','TIPOSIN','MUTUAL','FACORE',
        ];

        // Campos con decimales (formato 0.00)
        $camposNumericos = array_fill_keys([
            'P_01','P_02','P_03','P_04','P_05','P_06','P_07','P_08',
            'P_09','P_10','P_11','P_12','P_13','P_14','P_15','P_16',
            'P_17','P_18','P_19','P_20','P_21','P_22','P_23','P_24',
            'P_25','P_26','P_27','P_28','P_29','P_32','P_33','P_34',
            'P_35','P_36','P_37','P_38','P_39','P_40','P_41','P_42',
            'P_43','P_44','P_45','P_46','P_47','P_53','P_54',
            'P_01A','P_01B','P_01C','P_01D','P_PG','P_PE',
            'D_01','D_01A','D_02','D_03','D_04','D_05','D_06','D_07',
            'D_08','D_09','D_10','D_11','D_12','D_13','D_14','D_15',
            'D_16','D_17','D_18','D_19','D_20','D_21','D_22','D_23',
            'D_24','D_25','D_26','D_27','D_28','D_29','D_30','D_31',
            'D_32','D_33','D_34','D_35','D_36','D_37','D_38','D_39',
            'D_40','D_41','D_42','D_43','D_44','D_45','D_46','D_47',
            'D_48','D_49','D_50','D_51','D_CB',
        ], true);

        // Campos enteros sin decimales (formato 0)
        $camposEnteros = array_fill_keys([
            'QUINCENA','NOPUESTO','HORAS','NIVEL','ZONA','SEMESTRE','TIPOSIN',
        ], true);

        // Consulta solo los campos necesarios
        $camposSQL = implode(', ', $headers);
        $filas = self::fetchAll(
            "SELECT {$camposSQL} FROM hojaicp WHERE numeroquincena = ?",
            [$quincena]
        );

        // Construir Excel
        $excel = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $excel->getActiveSheet();
        $sheet->setTitle('HojaiCP' . $quincena);

        // Encabezados en fila 2 (fila 1 vacía, igual que original)
        $totalColumnas = count($headers);
        $sheet->fromArray($headers, null, 'A2');

        // Estilo encabezado: negrita + fondo gris
        $ultimaLetra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalColumnas);
        $rangoHeader = "A2:{$ultimaLetra}2";
        $sheet->getStyle($rangoHeader)->getFont()->setBold(true);
        $sheet->getStyle($rangoHeader)
              ->getFill()
              ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setRGB('D9D9D9');

        // Pre-calcular metadatos por columna (letra + tipo)
        $metaColumnas = [];
        foreach ($headers as $idx => $campo) {
            $letra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx + 1);
            if (isset($camposNumericos[$campo])) {
                $tipo = 'decimal';
            } elseif (isset($camposEnteros[$campo])) {
                $tipo = 'entero';
            } else {
                $tipo = 'texto';
            }
            $metaColumnas[$idx] = ['letra' => $letra, 'tipo' => $tipo, 'campo' => $campo];
        }

        // Escribir datos desde fila 3
        $filaExcel = 3;
        foreach ($filas as $row) {
            foreach ($metaColumnas as $meta) {
                $celda = $meta['letra'] . $filaExcel;
                switch ($meta['tipo']) {
                    case 'decimal':
                        $sheet->setCellValue($celda, (float)($row[$meta['campo']] ?? 0));
                        break;
                    case 'entero':
                        $sheet->setCellValue($celda, (int)($row[$meta['campo']] ?? 0));
                        break;
                    default:
                        $valor = ($meta['campo'] === 'empleado')
                            ? str_pad((string)($row[$meta['campo']] ?? ''), 4, '0', STR_PAD_LEFT)
                            : (string)($row[$meta['campo']] ?? '');
                        $sheet->setCellValueExplicit(
                            $celda, $valor,
                            \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                        );
                        break;
                }
            }
            $filaExcel++;
        }

        // Formato numérico por rango de columna completa (más eficiente que celda a celda)
        $ultimaFila = $filaExcel - 1;
        foreach ($metaColumnas as $meta) {
            if ($meta['tipo'] === 'texto') continue;
            $formatCode = ($meta['tipo'] === 'decimal') ? '0.00' : '0';
            $sheet->getStyle($meta['letra'] . '3:' . $meta['letra'] . $ultimaFila)
                  ->getNumberFormat()->setFormatCode($formatCode);
        }

        // Enviar al navegador
		setcookie('descarga_lista', '1', time() + 60, '/');
        if (ob_get_level()) ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="HojaiCP' . $quincena . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($excel);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');

        $excel->disconnectWorksheets();
        unset($excel, $writer, $filas);
		
        exit;
    }

    // ─────────────────────────────────────────────────────────
    // HOJA I SIN PLAN (SP)  ←  GeneraHojaiSPExcel.php
    // ─────────────────────────────────────────────────────────

    public static function exportarHojaiSP(string $quincena, string $numero, string $anual): void
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');
        require_once ROOT . '/vendor/autoload.php';

        // Campos de hojai — mismo orden y formato que HojaiCP
        $headers = [
            'RFC','empleado','periodo','clavemvto',
            'P_01','P_02','P_03','P_04','P_05','P_06',
            'P_07','P_08','P_09','P_10','P_11','P_12',
            'P_13','P_14','P_15','P_16','P_17','P_18',
            'P_19','P_20','P_21','P_22','P_23','P_24',
            'P_25','P_26','P_27','P_28','P_29',
            'D_01','D_10','P_32','P_33','D_CB','D_02',
            'D_03','D_04','D_05','D_06','D_07',
            'D_08','D_09','D_11','D_12','D_13','D_14',
            'D_15','D_16','D_17','D_18','D_19',
            'D_20','D_21','D_22','D_23','D_24','D_25',
            'D_26','D_27','D_28','P_PG','P_PE',
            'P_36','D_29','P_37','D_30','D_31','P_35',
            'P_38','P_39','D_32','D_33','D_34',
            'D_35','P_40','D_36','D_37',
            'P_01A','P_01B','P_01C','P_01D','P_34','D_38',
            'P_41','P_42','P_43','P_44','P_45','P_46','P_47',
            'D_39','D_40','D_41','D_42',
            'D_01A','D_43','D_44','D_45','D_46','D_47',
            'D_48','D_49','D_50','D_51',
            'P_53','P_54',
            'TIPO','QUINCENA','LAPSO','PLANTEL','NOPUESTO','LEIDO',
            'NOMBRE','CATEGORIA','HORAS','NIVEL','FECHAOLD','TIPOPER',
            'ZONA','SEMESTRE','TPLANTEL','TIPOSIN','MUTUAL','FACORE',
        ];

        // Campos con decimales (formato 0.00)
        $camposNumericos = array_fill_keys([
            'P_01','P_02','P_03','P_04','P_05','P_06','P_07','P_08',
            'P_09','P_10','P_11','P_12','P_13','P_14','P_15','P_16',
            'P_17','P_18','P_19','P_20','P_21','P_22','P_23','P_24',
            'P_25','P_26','P_27','P_28','P_29','P_32','P_33','P_34',
            'P_35','P_36','P_37','P_38','P_39','P_40','P_41','P_42',
            'P_43','P_44','P_45','P_46','P_47','P_53','P_54',
            'P_01A','P_01B','P_01C','P_01D','P_PG','P_PE',
            'D_01','D_01A','D_02','D_03','D_04','D_05','D_06','D_07',
            'D_08','D_09','D_10','D_11','D_12','D_13','D_14','D_15',
            'D_16','D_17','D_18','D_19','D_20','D_21','D_22','D_23',
            'D_24','D_25','D_26','D_27','D_28','D_29','D_30','D_31',
            'D_32','D_33','D_34','D_35','D_36','D_37','D_38','D_39',
            'D_40','D_41','D_42','D_43','D_44','D_45','D_46','D_47',
            'D_48','D_49','D_50','D_51','D_CB',
        ], true);

        // Campos enteros sin decimales (formato 0)
        $camposEnteros = array_fill_keys([
            'QUINCENA','NOPUESTO','HORAS','NIVEL','ZONA','SEMESTRE','TIPOSIN',
        ], true);

        // Consulta solo los campos necesarios desde hojai
        $camposSQL = implode(', ', $headers);
        $filas = self::fetchAll(
            "SELECT {$camposSQL} FROM hojai WHERE numeroquincena = ?",
            [$quincena]
        );

        // Construir Excel
        $excel = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $excel->getActiveSheet();
        $sheet->setTitle('HojaiSP' . $quincena);

        // Encabezados en fila 2 (fila 1 vacía)
        $totalColumnas = count($headers);
        $sheet->fromArray($headers, null, 'A2');

        // Estilo encabezado: negrita + fondo gris
        $ultimaLetra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalColumnas);
        $rangoHeader = "A2:{$ultimaLetra}2";
        $sheet->getStyle($rangoHeader)->getFont()->setBold(true);
        $sheet->getStyle($rangoHeader)
              ->getFill()
              ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setRGB('D9D9D9');

        // Pre-calcular metadatos por columna (letra + tipo)
        $metaColumnas = [];
        foreach ($headers as $idx => $campo) {
            $letra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx + 1);
            if (isset($camposNumericos[$campo])) {
                $tipo = 'decimal';
            } elseif (isset($camposEnteros[$campo])) {
                $tipo = 'entero';
            } else {
                $tipo = 'texto';
            }
            $metaColumnas[$idx] = ['letra' => $letra, 'tipo' => $tipo, 'campo' => $campo];
        }

        // Escribir datos desde fila 3
        $filaExcel = 3;
        foreach ($filas as $row) {
            foreach ($metaColumnas as $meta) {
                $celda = $meta['letra'] . $filaExcel;
                switch ($meta['tipo']) {
                    case 'decimal':
                        $sheet->setCellValue($celda, (float)($row[$meta['campo']] ?? 0));
                        break;
                    case 'entero':
                        $sheet->setCellValue($celda, (int)($row[$meta['campo']] ?? 0));
                        break;
                    default:
                        $valor = ($meta['campo'] === 'empleado')
                            ? str_pad((string)($row[$meta['campo']] ?? ''), 4, '0', STR_PAD_LEFT)
                            : (string)($row[$meta['campo']] ?? '');
                        $sheet->setCellValueExplicit(
                            $celda, $valor,
                            \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                        );
                        break;
                }
            }
            $filaExcel++;
        }

        // Formato numérico por rango de columna completa
        $ultimaFila = $filaExcel - 1;
        foreach ($metaColumnas as $meta) {
            if ($meta['tipo'] === 'texto') continue;
            $formatCode = ($meta['tipo'] === 'decimal') ? '0.00' : '0';
            $sheet->getStyle($meta['letra'] . '3:' . $meta['letra'] . $ultimaFila)
                  ->getNumberFormat()->setFormatCode($formatCode);
        }

        // Enviar al navegador
		setcookie('descarga_lista', '1', time() + 60, '/');
        if (ob_get_level()) ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="HojaiSP' . $quincena . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($excel);
        $writer->setPreCalculateFormulas(false);
        $writer->save('php://output');

        $excel->disconnectWorksheets();
        unset($excel, $writer, $filas);
		
        exit;
    }

    // ─────────────────────────────────────────────────────────
    // ESTADO DE ORIGEN  ←  GeneraOrigenExcel.php
    // ─────────────────────────────────────────────────────────

    public static function exportarOrigen(string $quincena, string $numero, string $anual): void
    {
        set_time_limit(0);
        require_once ROOT . '/vendor/autoload.php';

        // Delegamos al archivo original inyectando los parámetros via $_POST
        // para no duplicar la lógica compleja de formato de celdas.
        $_POST['numero'] = $numero;
        $_POST['anual']  = $anual;

        ob_start();
        // El archivo original usa $conexion (mysqli); proporcionamos compatibilidad
        // a través de una conexión mysqli separada
        require ROOT . '/app/Services/GeneraOrigenExcel.php';
        ob_end_flush();
        exit;
    }

    // ─────────────────────────────────────────────────────────
    // NETOS  ←  GeneraHojaiNetosCPExcel.php
    // ─────────────────────────────────────────────────────────

    public static function exportarNetos(string $quincena, string $numero, string $anual): void
    {
        set_time_limit(0);
        require_once ROOT . '/vendor/autoload.php';

        // SQL idéntico al original GeneraHojaiNetosCPExcel.php
        $sqlBase = "
            SELECT rfc, nombre, empleado,
            (P_01 + P_02 + P_03 + P_04 + P_05 + P_06 + P_07 + P_08 + P_09 + P_10 +
             P_11 + P_12 + P_13 + P_14 + P_15 + P_16 + P_17 + P_18 + P_19 + P_20 +
             P_21 + P_22 + P_23 + P_24 + P_25 + P_26 + P_27 + P_28 + P_29 + P_30 +
             P_DI + P_C1 + P_C2 + P_31 + P_32 + P_33 + P_MC + P_PG + P_PE +
             P_36 + P_37 + P_35 + P_38 + P_39 + P_40 +
             P_01A + P_01B + P_01C + P_01D + P_01E +
             P_34 + P_41 + P_42 + P_43 + P_44 + P_45 + P_46 + P_47 +
             IFNULL(P_53,0) + IFNULL(P_54,0)
            ) as percepciones,
            (D_01 + D_10 + D_CB + D_02 + D_03 + D_04 + D_05 + D_06 +
             D_07 + D_08 + D_09 + D_11 + D_12 + D_13 + D_14 + D_15 +
             D_16 + D_17 + D_18 + D_19 + D_20 + D_21 + D_22 + D_23 +
             D_24 + D_25 + D_26 + D_27 + D_28 + D_29 + D_30 + D_31 +
             D_32 + D_33 + D_34 + D_35 + D_36 + D_37 + D_38 + D_39 +
             D_40 + D_41 + D_42 + D_01A + D_43 + D_44 + D_45 + D_46 +
             D_47 + D_48 + D_49 + D_50 + D_51
            ) as deducciones,
            plantel, d_25, d_26
            FROM %s
            WHERE numeroquincena = :quincena
            ORDER BY empleado";

        $dataSP = self::fetchAll(sprintf($sqlBase, 'hojai'),   [':quincena' => $quincena]);
        $dataCP = self::fetchAll(sprintf($sqlBase, 'hojaicp'), [':quincena' => $quincena]);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

        // ── Hoja 1: NetosHojai (sin plan) ────────────────────
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle("NetosHojai{$quincena}");
        $headers1 = ['RFC','NOMBRE','EMPLEADO','PERCEPCIONES','DEDUCCIONES','NETO','PLANTEL','D25','D26'];
        $sheet1->fromArray($headers1, null, 'A2');
        $sheet1->getStyle('A2:I2')->getFont()->setBold(true);

        $fila = 3;
        foreach ($dataSP as $row) {
            $neto = round($row['percepciones'] - $row['deducciones'], 2);
            $sheet1->fromArray([
                $row['rfc'], $row['nombre'], $row['empleado'],
                $row['percepciones'], $row['deducciones'], $neto,
                $row['plantel'], $row['d_25'], $row['d_26']
            ], null, "A{$fila}");
            $fila++;
        }
        $sheet1->getStyle("D3:F{$fila}")->getNumberFormat()
               ->setFormatCode('"$"#,##0.00');
        $sheet1->getStyle("H3:I{$fila}")->getNumberFormat()
               ->setFormatCode('"$"#,##0.00');

        // ── Hoja 2: NetosHojaiCP (con plan) ──────────────────
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle("NetosHojaiCP{$quincena}");
        $headers2 = ['RFC','NOMBRE','EMPLEADO','PERCEPCIONES','DEDUCCIONES','NETO CP','NETO SP','DIFERENCIA','PLANTEL','D25','D26'];
        $sheet2->fromArray($headers2, null, 'A2');
        $sheet2->getStyle('A2:K2')->getFont()->setBold(true);

        $fila = 3;
        $ref  = 3;
        foreach ($dataCP as $row) {
            $neto = round($row['percepciones'] - $row['deducciones'], 2);
            $sheet2->fromArray([
                $row['rfc'], $row['nombre'], $row['empleado'],
                $row['percepciones'], $row['deducciones'], $neto
            ], null, "A{$fila}");
            $sheet2->setCellValue("G{$fila}", "=NetosHojai{$quincena}!F{$ref}");
            $sheet2->setCellValue("H{$fila}", "=F{$fila}-G{$fila}");
            $sheet2->setCellValue("I{$fila}", $row['plantel']);
            $sheet2->setCellValue("J{$fila}", $row['d_25']);
            $sheet2->setCellValue("K{$fila}", $row['d_26']);
            $fila++;
            $ref++;
        }
        $sheet2->getStyle("D3:H{$fila}")->getNumberFormat()
               ->setFormatCode('"$"#,##0.00');
        $sheet2->getStyle("J3:K{$fila}")->getNumberFormat()
               ->setFormatCode('"$"#,##0.00');

        // ── Autosize ambas hojas ──────────────────────────────
        foreach (range('A', 'K') as $col) {
            $sheet1->getColumnDimension($col)->setAutoSize(true);
            $sheet2->getColumnDimension($col)->setAutoSize(true);
        }
        setcookie('descarga_lista', '1', time() + 60, '/');
        self::headersExcel("NETOS_{$quincena}.xlsx");
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
		
        exit;
    }

    // ─────────────────────────────────────────────────────────
    // PLANTILLA CFDI  ←  GeneraPlantillaExcel.php
    // ─────────────────────────────────────────────────────────

    public static function exportarPlantilla(string $quincena, string $numero, string $anual): void
    {
        set_time_limit(0);
        $_POST['numero'] = $numero;
        $_POST['anual']  = $anual;
        $conexion = self::mysqliConexion();
        require ROOT . '/app/Services/GeneraPlantillaExcel.php';
        exit;
    }

     public static function exportarPlantillaPorPersona(string $quincena, string $numero, string $anual, string $rfc = ''): void
    {
        set_time_limit(0);
        $_POST['numero']       = $numero;
        $_POST['anual']        = $anual;
        $_POST['rfc']          = $rfc;
        $_POST['rfchomoclave'] = $rfc;
        $conexion = self::mysqliConexion();
        require ROOT . '/app/Services/GeneraPlantillaExcelXPersona.php';
        exit;
    }

    public static function exportarCaratula(string $quincena, string $numero, string $anual): void
    {
        set_time_limit(0);
        $_POST['numero'] = $numero;
        $_POST['anual']  = $anual;
        $conexion = self::mysqliConexion();
        require ROOT . '/app/Services/GeneraCaratulaExcel.php';
        exit;
    }

    public static function exportarValidaciones(string $quincena, string $numero, string $anual): void
    {
        set_time_limit(0);
        $_POST['numero'] = $numero;
        $_POST['anual']  = $anual;
        $conexion = self::mysqliConexion();
        require ROOT . '/app/Services/GeneraValidacionesExcel.php';
        exit;
    }

    // Helper: conexion mysqli para los Services legacy
    private static function mysqliConexion(): \mysqli
    {
        $c = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if (!$c) {
            die('Error de conexion mysqli: ' . mysqli_connect_error());
        }
        mysqli_set_charset($c, DB_CHARSET);
        return $c;
    }
	
	
	
			public static function exportarIssste(string $quincena, string $numero, string $anual): void
		{
			set_time_limit(0);
			ini_set('memory_limit', '512M');
			require_once ROOT . '/vendor/autoload.php';

			$sql = "
				SELECT
					RFC,
					BASE,
					D_03,
					ROUND(BASE * 0.0275, 2)          AS VALD3,
					ROUND(D_03 - (BASE * 0.0275), 2) AS DIF_D03,
					D_04,
					ROUND(BASE * 0.06125, 2)          AS VALD4,
					ROUND(D_04 - (BASE * 0.06125), 2) AS DIF_D04,
					D_21,
					ROUND(BASE * 0.00625, 2)          AS VALD21,
					ROUND(D_21 - (BASE * 0.00625), 2) AS DIF_D21,
					D_22,
					ROUND(BASE * 0.00625, 2)          AS VALD22,
					ROUND(D_22 - (BASE * 0.00625), 2) AS DIF_D22,
					D_23,
					ROUND(BASE * 0.005, 2)            AS VALD23,
					ROUND(D_23 - (BASE * 0.005), 2)   AS DIF_D23
				FROM (
					SELECT
						RFC,
						SUM(D_03) AS D_03,
						SUM(D_04) AS D_04,
						SUM(D_21) AS D_21,
						SUM(D_22) AS D_22,
						SUM(D_23) AS D_23,
						LEAST(
							GREATEST(
								SUM(
									COALESCE(P_01,0)+COALESCE(P_01A,0)+COALESCE(P_01B,0)+
									COALESCE(P_01C,0)+COALESCE(P_01D,0)+COALESCE(P_01E,0)+
									COALESCE(P_03,0)
								),
								1200.6
							),
							12006
						) AS BASE
					FROM hojaicp
					WHERE numeroquincena = ?
					GROUP BY RFC
				) t
			";

			$filas = self::fetchAll($sql, [$quincena]);

			$headers = [
				'RFC',
				'BASE',
				'D_03',   'VALD3',  'DIF_D03',
				'D_04',   'VALD4',  'DIF_D04',
				'D_21',   'VALD21', 'DIF_D21',
				'D_22',   'VALD22', 'DIF_D22',
				'D_23',   'VALD23', 'DIF_D23',
			];

			$excel  = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
			$sheet  = $excel->getActiveSheet();
			$sheet->setTitle('ISSSTE_' . $quincena);

			// Encabezados
			$sheet->fromArray($headers, null, 'A1');
			$ultimaLetra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers));
			$sheet->getStyle('A1:' . $ultimaLetra . '1')->getFont()->setBold(true);
			$sheet->getStyle('A1:' . $ultimaLetra . '1')
				  ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
				  ->getStartColor()->setRGB('D9D9D9');

			// Datos
			$fila = 2;
			foreach ($filas as $row) {
				$sheet->fromArray(array_values($row), null, 'A' . $fila);
				$fila++;
			}

			// Colorear columnas DIF en rojo si valor != 0
			$colsDif = ['E' => 'DIF_D03', 'I' => 'DIF_D04', 'M' => 'DIF_D21', 'P' => 'DIF_D22', 'Q' => 'DIF_D23'];
			$difCols = ['E', 'I', 'M', 'P', 'Q'];
			$ultimaFila = $fila - 1;
			foreach ($difCols as $col) {
				for ($f = 2; $f <= $ultimaFila; $f++) {
					$val = $sheet->getCell($col . $f)->getValue();
					if ($val != 0) {
						$sheet->getStyle($col . $f)
							  ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
							  ->getStartColor()->setRGB('FFCCCC');
					}
				}
			}

			// Autosize
			foreach (range('A', $ultimaLetra) as $col) {
				$sheet->getColumnDimension($col)->setAutoSize(true);
			}

			// Formato numérico
			$sheet->getStyle('B2:Q' . $ultimaFila)->getNumberFormat()->setFormatCode('0.00');

			session_start();
			$_SESSION['descarga_lista'] = true;
			if (ob_get_level()) ob_end_clean();
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment; filename="ISSSTE_' . $quincena . '.xlsx"');
			header('Cache-Control: max-age=0');

			$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($excel);
			$writer->setPreCalculateFormulas(false);
			$writer->save('php://output');

			$excel->disconnectWorksheets();
			unset($excel, $writer, $filas);
			exit;
		}
		
		
		// ─────────────────────────────────────────────────────────
// VALIDAR ISR
// ─────────────────────────────────────────────────────────

public static function exportarIsr(string $quincena, string $numero, string $anual): void
{
    set_time_limit(0);
    ini_set('memory_limit', '512M');
    require_once ROOT . '/vendor/autoload.php';

    $filas = self::fetchAll(
        "SELECT
            t.rfc,
            t.salario                                                          AS base_gravable,
            tar.LimiteInferior,
            tar.CuotaFija,
            tar.PorCientoParaAplicarse,
            IFNULL(sub.subsidio, 0)                                            AS subsidio,
            ROUND(
                ((t.salario - tar.LimiteInferior) * (tar.PorCientoParaAplicarse / 100))
                + tar.CuotaFija,
            2)                                                                 AS isr_mensual,
            ROUND(
                GREATEST(
                    ((t.salario - tar.LimiteInferior) * (tar.PorCientoParaAplicarse / 100))
                    + tar.CuotaFija - IFNULL(sub.subsidio, 0),
                    0
                ),
            2)                                                                 AS isr_neto,
            ROUND(
                GREATEST(
                    ((t.salario - tar.LimiteInferior) * (tar.PorCientoParaAplicarse / 100))
                    + tar.CuotaFija - IFNULL(sub.subsidio, 0),
                    0
                ) / 2,
            2)                                                                 AS isr_quincenal,
            t.isrhoja,
            ROUND(
                t.isrhoja - (
                    GREATEST(
                        ((t.salario - tar.LimiteInferior) * (tar.PorCientoParaAplicarse / 100))
                        + tar.CuotaFija - IFNULL(sub.subsidio, 0),
                        0
                    ) / 2
                ),
            2)                                                                 AS diferencia
        FROM (
            SELECT
                rfc,
                SUM(D_01) AS isrhoja,
                (
                    (SUM(
                        COALESCE(P_01,0)+COALESCE(P_01A,0)+COALESCE(P_01B,0)+
                        COALESCE(P_01C,0)+COALESCE(P_01D,0)+COALESCE(P_01E,0)+
                        COALESCE(P_19,0)+COALESCE(P_PG,0)
                    ) * 2)
                    +
                    SUM(COALESCE(P_18,0))
                ) AS salario
            FROM hojaicp
            WHERE numeroquincena = ?
            GROUP BY rfc
        ) t
        JOIN isr tar
            ON t.salario BETWEEN tar.LimiteInferior AND tar.LimiteSuperior
        LEFT JOIN subsidio_2026 sub
            ON t.salario BETWEEN sub.limite_inferior AND sub.limite_superior",
        [$quincena]
    );

    $headers = [
        'RFC', 'BASE_GRAVABLE', 'LIMITE_INFERIOR', 'CUOTA_FIJA',
        'PORCENTAJE', 'SUBSIDIO', 'ISR_MENSUAL', 'ISR_NETO',
        'ISR_QUINCENAL', 'ISR_HOJA', 'DIFERENCIA',
    ];

    $camposSQL = [
        'rfc', 'base_gravable', 'LimiteInferior', 'CuotaFija',
        'PorCientoParaAplicarse', 'subsidio', 'isr_mensual', 'isr_neto',
        'isr_quincenal', 'isrhoja', 'diferencia',
    ];

    $excel = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $excel->getActiveSheet();
    $sheet->setTitle('ISR_' . $quincena);

    // Encabezados fila 1 con fondo azul claro
    foreach ($headers as $i => $h) {
        $letra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
        $sheet->setCellValue($letra . '1', $h);
    }
    $ultimaLetra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers));
    $sheet->getStyle("A1:{$ultimaLetra}1")->getFont()->setBold(true);
    $sheet->getStyle("A1:{$ultimaLetra}1")
          ->getFill()
          ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
          ->getStartColor()->setRGB('DDEBF7');

    // Datos desde fila 2
    $fila = 2;
    foreach ($filas as $row) {
        foreach ($camposSQL as $i => $campo) {
            $letra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
            $sheet->setCellValue($letra . $fila, $row[$campo] ?? '');
        }

        // Colorear DIFERENCIA en rojo si != 0
        $idxDif  = array_search('diferencia', $camposSQL) + 1;
        $letraDif = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idxDif);
        if ((float)($row['diferencia'] ?? 0) != 0) {
            $sheet->getStyle("{$letraDif}{$fila}")
                  ->getFill()
                  ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                  ->getStartColor()->setRGB('FFC7CE');
        }

        $fila++;
    }

    // Formato numérico 0.00 para columnas numéricas
    $ultimaFila = $fila - 1;
    foreach (range(2, count($headers)) as $i) {
        $letra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
        $sheet->getStyle("{$letra}2:{$letra}{$ultimaFila}")
              ->getNumberFormat()->setFormatCode('0.00');
    }

    // Autosize
    foreach (range(1, count($headers)) as $i) {
        $sheet->getColumnDimension(
            \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i)
        )->setAutoSize(true);
    }

    session_start();
    $_SESSION['descarga_lista'] = true;
    if (ob_get_level()) ob_end_clean();

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="ISR_' . $quincena . '.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($excel);
    $writer->setPreCalculateFormulas(false);
    $writer->save('php://output');

    $excel->disconnectWorksheets();
    unset($excel, $writer, $filas);
    exit;
}
}