<?php
require_once ROOT . '/app/Models/Model.php';

/**
 * ImportarModel
 *
 * Encapsula toda la lógica de importación del archivo Excel de Hoja I
 * a la tabla `hojai` de la base de datos.
 */
class ImportarModel extends Model
{
    /**
     * Columnas destino en la tabla hojai (en el mismo orden que el Excel).
     */
    const COLUMNAS = "RFC,empleado,periodo,clavemvto,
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

    /**
     * Número mínimo de columnas que debe tener el Excel para ser válido.
     */
    const MIN_COLUMNAS = 128;

    /**
     * Importa el archivo Excel y lo inserta en la tabla hojai.
     *
     * @param  string $archivoTmp   Ruta al archivo temporal subido
     * @param  string $quincena     Clave de quincena, ej. "202501"
     * @return array  ['errores' => [...]]
     * @throws RuntimeException si el archivo no tiene el formato correcto
     *                          o si la quincena ya existe
     */
    public static function importarHojai(string $archivoTmp, string $quincena): array
    {
        // ── 1. Verificar duplicados ────────────────────────────
        if (self::existeQuincena($quincena)) {
            throw new RuntimeException("❌ Ya existe información para la quincena {$quincena}.");
        }

        // ── 2. Cargar Excel ───────────────────────────────────
        require_once ROOT . '/vendor/autoload.php';
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($archivoTmp);
        $sheet       = $spreadsheet->getActiveSheet();
        $rows        = $sheet->toArray(null, true, true, true);

        // ── 3. Validar formato ────────────────────────────────
        $primeraFila = array_values(reset($rows));
        if (count($primeraFila) < self::MIN_COLUMNAS) {
            throw new RuntimeException('❌ El Excel no tiene el formato correcto (menos de ' . self::MIN_COLUMNAS . ' columnas).');
        }

        // ── 4. Insertar filas ─────────────────────────────────
        $errores = [];
        $fila    = 0;
        $placeholders = '(' . implode(',', array_fill(0, self::MIN_COLUMNAS, '?')) . ',?,0,0,0,0,0,0,0)';

        foreach ($rows as $row) {
            $fila++;
            if ($fila === 1) {
                continue; // Saltar encabezado
            }

            $data = array_values($row);

            // Validar campos mínimos
            if (empty($data[0]) || empty($data[1])) {
                $errores[] = "Fila {$fila}: RFC o empleado vacío.";
                continue;
            }

            // Preparar los primeros 128 valores + quincena
            $valores = array_slice($data, 0, self::MIN_COLUMNAS);
            $valores = array_map(fn($v) => $v ?? 0, $valores);
            $valores[] = $quincena;

            try {
                self::execute(
                    'INSERT INTO hojai (' . self::COLUMNAS . ') VALUES ' . $placeholders,
                    $valores
                );
            } catch (Throwable $e) {
                $errores[] = "Fila {$fila}: " . $e->getMessage();
            }
        }

        // ── 5. Post-procesamiento ─────────────────────────────
        if (empty($errores)) {
            self::execute(
                "UPDATE hojai SET plantel = LPAD(plantel, 2, '0') WHERE numeroquincena = ?",
                [$quincena]
            );
            self::execute(
                "UPDATE hojai SET p_42 = 0 WHERE numeroquincena = ?",
                [$quincena]
            );
        }

        return ['errores' => $errores];
    }

    /**
     * Verifica si ya existe data para la quincena indicada en hojai.
     */
    public static function existeQuincena(string $quincena): bool
    {
        $row = self::fetchOne(
            "SELECT COUNT(*) total FROM hojai WHERE numeroquincena = ?",
            [$quincena]
        );
        return $row && (int) $row['total'] > 0;
    }
}
