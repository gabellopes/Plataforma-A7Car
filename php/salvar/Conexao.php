<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $sql = new mysqli(
        'srv806.hstgr.io',
        'u766176731_if0_42899475',
        'Sdawdasdaw123123!',
        'u766176731_consecionaria',
        3306
    );

    $sql->set_charset('utf8mb4');

} catch (mysqli_sql_exception $e) {
    error_log('Falha na conexão MySQL: ' . $e->getMessage());

    http_response_code(500);
    exit('Falha interna na conexão com o banco de dados.');
}

// Proteção CSP
// header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline';");
// header("Content-Security-Policy: default-src 'self'; script-src 'self';");
