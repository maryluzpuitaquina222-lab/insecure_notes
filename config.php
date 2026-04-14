<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('session.cookie_httponly', 0);
ini_set('session.cookie_samesite', '');
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 0);

session_start();

$host = "localhost";
$dbname = "insecure_notes";
$user = "postgres";
$pass = "admin";

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");

if (!$conn) {
    die("Error de conexión");
}
?>