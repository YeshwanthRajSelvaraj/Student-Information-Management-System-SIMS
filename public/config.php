<?php
function escape_html($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$user = getenv('SIMS_DB_USER');
if (!$user) {
    http_response_code(500);
    exit('Set SIMS_DB_USER before starting the server.');
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(getenv('SIMS_DB_HOST') ?: '127.0.0.1', $user,
        getenv('SIMS_DB_PASSWORD'), getenv('SIMS_DB_NAME') ?: 'sims');
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Check the MySQL connection and local environment settings.');
}
