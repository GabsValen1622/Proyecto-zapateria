<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Conexión PDO única (singleton) hacia PostgreSQL.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s;options=\'--client_encoding=UTF8\'',
            DB_HOST,
            DB_PORT,
            DB_NAME
        );

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit(
                '<h1>No fue posible conectar a PostgreSQL</h1>' .
                '<p>Revisa los datos en <code>config.php</code> y que el servicio esté encendido.</p>' .
                '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>'
            );
        }
    }

    return $pdo;
}
