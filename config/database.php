<?php
declare(strict_types=1);

/** Abre conexão mysqli com charset consistente com o esquema do banco. */
function database(): mysqli
{
    static $connection;
    if ($connection instanceof mysqli) {
        return $connection;
    }
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = new mysqli(
        getenv('DB_HOST') ?: '127.0.0.1',
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASSWORD') ?: '',
        getenv('DB_NAME') ?: 'mulheres_inspiram',
        (int) (getenv('DB_PORT') ?: 3306)
    );
    $connection->set_charset('utf8mb4');
    return $connection;
}
