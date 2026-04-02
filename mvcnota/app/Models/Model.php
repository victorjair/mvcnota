<?php
/**
 * Clase base para todos los modelos.
 * Proporciona una conexión PDO compartida (singleton) y métodos de utilidad.
 */
class Model
{
    private static ?PDO $instance = null;

    /**
     * Devuelve la conexión PDO (crea una nueva sólo la primera vez).
     */
    protected static function db(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );

            self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }

        return self::$instance;
    }

    /**
     * Ejecuta una consulta preparada y devuelve todos los resultados.
     *
     * @param string $sql
     * @param array  $params
     * @return array
     */
    protected static function fetchAll(string $sql, array $params = []): array
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Ejecuta una consulta preparada y devuelve el primer resultado.
     *
     * @param string $sql
     * @param array  $params
     * @return array|false
     */
    protected static function fetchOne(string $sql, array $params = []): array|false
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /**
     * Ejecuta una sentencia DML (INSERT / UPDATE / DELETE).
     * Devuelve el número de filas afectadas.
     *
     * @param string $sql
     * @param array  $params
     * @return int
     */
    protected static function execute(string $sql, array $params = []): int
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Devuelve el último ID insertado.
     */
    protected static function lastInsertId(): string
    {
        return self::db()->lastInsertId();
    }

    /**
     * Inicia una transacción.
     */
    protected static function beginTransaction(): void
    {
        self::db()->beginTransaction();
    }

    /**
     * Confirma la transacción actual.
     */
    protected static function commit(): void
    {
        self::db()->commit();
    }

    /**
     * Revierte la transacción actual.
     */
    protected static function rollBack(): void
    {
        self::db()->rollBack();
    }
}
