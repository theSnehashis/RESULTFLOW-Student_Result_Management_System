<?php
require_once "config/database.php";
require_once "includes/auth.php";
require_admin();

$id = max(0, (int)($_GET["id"] ?? 0));

if ($id <= 0) {
    header("Location: results.php?error=" . urlencode("Invalid result record."));
    exit;
}

$check = safe_prepare($conn, "SELECT id FROM results WHERE id=? LIMIT 1");
if (!$check) {
    header("Location: results.php?error=" . urlencode("Unable to verify the result record."));
    exit;
}

$check->bind_param("i", $id);

if (!$check->execute()) {
    $check->close();
    header("Location: results.php?error=" . urlencode("Unable to verify the result record."));
    exit;
}

$found = $check->get_result();
$exists = $found && $found->num_rows > 0;
$check->close();

if (!$exists) {
    header("Location: results.php?error=" . urlencode("The result record was not found or has already been deleted."));
    exit;
}

$st = safe_prepare($conn, "DELETE FROM results WHERE id=?");
if (!$st) {
    header("Location: results.php?error=" . urlencode("Unable to delete this record. Please try again."));
    exit;
}

$st->bind_param("i", $id);

if ($st->execute()) {
    $st->close();
    header("Location: results.php");
    exit;
}

$message = "Unable to delete this record. Please try again.";
if ((int)$st->errno === 1451) {
    $message = "This record cannot be deleted because other records depend on it.";
}

$st->close();
header("Location: results.php?error=" . urlencode($message));
exit;
?>
