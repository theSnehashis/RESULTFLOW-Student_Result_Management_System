<?php
/*
 * ResultFlow database configuration and safe database helpers.
 * MySQLi exceptions are disabled so application code can handle errors
 * gracefully without exposing raw SQL/PHP errors to users.
 */
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$db   = "student_result_db";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_errno) {
    http_response_code(500);
    exit("Unable to connect to the database. Please make sure MySQL is running.");
}

$conn->set_charset("utf8mb4");

function is_duplicate_error($stmt): bool {
    return $stmt && (int)$stmt->errno === 1062;
}

function database_error_message($stmt, string $fallback = "Something went wrong while saving your data. Please try again."): string {
    if (is_duplicate_error($stmt)) {
        return "A record with the same unique value already exists. Please use a different value.";
    }
    return $fallback;
}

function safe_prepare(mysqli $conn, string $sql) {
    return $conn->prepare($sql);
}

function safe_query(mysqli $conn, string $sql) {
    return $conn->query($sql);
}

function safe_execute($stmt): bool {
    return $stmt && $stmt->execute();
}

function query_error_message(mysqli $conn, string $fallback = "Unable to load the requested data. Please try again."): string {
    return $fallback;
}
?>
