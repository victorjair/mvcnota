<?php
/**
 * QuincenaHelper
 *
 * Utilidades relacionadas con el cálculo y presentación de quincenas.
 * Extrae y encapsula la lógica del archivo original quincena.php.
 */
class QuincenaHelper
{
    /** Mapa número de quincena → nombre del mes */
    const MESES = [
        '01' => 'ENERO',   '02' => 'ENERO',
        '03' => 'FEBRERO', '04' => 'FEBRERO',
        '05' => 'MARZO',   '06' => 'MARZO',
        '07' => 'ABRIL',   '08' => 'ABRIL',
        '09' => 'MAYO',    '10' => 'MAYO',
        '11' => 'JUNIO',   '12' => 'JUNIO',
        '13' => 'JULIO',   '14' => 'JULIO',
        '15' => 'AGOSTO',  '16' => 'AGOSTO',
        '17' => 'SEPTIEMBRE', '18' => 'SEPTIEMBRE',
        '19' => 'OCTUBRE', '20' => 'OCTUBRE',
        '21' => 'NOVIEMBRE','22' => 'NOVIEMBRE',
        '23' => 'DICIEMBRE','24' => 'DICIEMBRE',
    ];

    /**
     * Devuelve el número de quincena correspondiente a la fecha actual.
     * Lógica idéntica al archivo original quincena.php.
     *
     * @return string Número de quincena con cero a la izquierda, ej. "06"
     */
    public static function quincenaActual(): string
    {
        $mes = (int) date('m');
        $dia = (int) date('d');

        // Cada mes tiene dos quincenas; la primera quincena del mes es impar
        $base = ($mes - 1) * 2 + 1;

        return str_pad($dia <= 15 ? $base : $base + 1, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Devuelve el nombre del mes para un número de quincena dado.
     *
     * @param  string $numero  Número de quincena, ej. "05"
     * @return string          Nombre del mes en mayúsculas, ej. "MARZO"
     */
    public static function mes(string $numero): string
    {
        return self::MESES[$numero] ?? '';
    }

    /**
     * Devuelve el texto descriptivo de la quincena (1A o 2DA).
     *
     * @param  string $numero
     * @return string
     */
    public static function textoQuincena(string $numero): string
    {
        $impares = ['01','03','05','07','09','11','13','15','17','19','21','23'];
        return in_array($numero, $impares, true)
            ? '1A QUINCENA DE'
            : '2DA QUINCENA DE';
    }

    /**
     * Genera la clave completa de quincena: año + número, ej. "202506".
     *
     * @param  string $anual   Año de cuatro dígitos
     * @param  string $numero  Número de quincena con cero inicial
     * @return string
     */
    public static function clave(string $anual, string $numero): string
    {
        return $anual . $numero;
    }
}
