<?php
require_once "config/database.php";
require_once "includes/auth.php";
require_admin();

$id = max(0, (int)($_GET["id"] ?? 0));

if ($id <= 0) {
    header("Location: subjects.php?error=" . urlencode("Invalid subject record."));
    exit;
}

$check = safe_prepare($conn, "SELECT id FROM subjects WHERE id=? LIMIT 1");
if (!$check) {
    header("Location: subjects.php?error=" . urlencode("Unable to verify the subject record."));
    exit;
}

$check->bind_param("i", $id);

if (!$check->execute()) {
    $check->close();
    header("Location: subjects.php?error=" . urlencode("Unable to verify the subject record."));
    exit;
}

$found = $check->get_result();
$exists = $found && $found->num_rows > 0;
$check->close();

if (!$exists) {
    header("Location: subjects.php?error=" . urlencode("The subject record was not found or has already been deleted."));
    exit;
}

$st = safe_prepare($conn, "DELETE FROM subjects WHERE id=?");
if (!$st) {
    header("Location: subjects.php?error=" . urlencode("Unable to delete this record. Please try again."));
    exit;
}

$st->bind_param("i", $id);

if ($st->execute()) {
    $st->close();
    header("Location: subjects.php");
    exit;
}

$message = "Unable to delete this record. Please try again.";
if ((int)$st->errno === 1451) {
    $message = "This record cannot be deleted because other records depend on it.";
}

$st->close();
header("Location: subjects.php?error=" . urlencode($message));
exit;
?>
