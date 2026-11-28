<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS')
{
    http_response_code(200);
    exit();
}

/* ================= DB CONFIG (from environment) ================= */

$host = getenv("DB_HOST");
$user = getenv("DB_USER");
$pass = getenv("DB_PASS");
$db   = getenv("DB_NAME");
$port = intval(getenv("DB_PORT") ?: 3306);
$ssl  = getenv("DB_SSL") === "true";

/* ================= CONNECTION ================= */

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_init();

if ($ssl)
{
    $conn->ssl_set(null, null, "/etc/ssl/certs/ca-certificates.crt", null, null);
}

$ok = @$conn->real_connect($host, $user, $pass, $db, $port, null, $ssl ? MYSQLI_CLIENT_SSL : 0);

if (!$ok)
{
    header("Content-Type: application/json");
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ]);
    error_log("DB connect error: " . mysqli_connect_error());
    exit();
}

/* ================= CHARSET ================= */

$conn->set_charset("utf8mb4");

?>
