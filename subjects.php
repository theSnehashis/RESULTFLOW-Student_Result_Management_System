<?php
$page_title = "Subjects";
require_once "config/database.php";
require_once "includes/auth.php";
require_admin();

$error = trim($_GET["error"] ?? "");
$subjects = safe_query(
    $conn,
    "SELECT sub.*, COUNT(r.id) AS result_count
     FROM subjects sub
     LEFT JOIN results r ON r.subject_id=sub.id
     GROUP BY sub.id
     ORDER BY sub.name"
);

if ($subjects === false) {
    $error = "Unable to load subjects. Please try again.";
}

require "includes/header.php";
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Curriculum</p>
        <h1>Subjects</h1>
        <p class="muted">Manage subjects available for result entry.</p>
    </div>
    <a class="primary-btn" href="subject_form.php">＋ Add Subject</a>
</section>

<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Subject</th><th>Code</th><th>Maximum marks</th><th>Results</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($subjects && $subjects->num_rows > 0): ?>
                <?php while ($s = $subjects->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= htmlspecialchars($s["name"]) ?></b></td>
                        <td><?= htmlspecialchars($s["code"]) ?></td>
                        <td><?= (int)$s["max_marks"] ?></td>
                        <td><?= (int)$s["result_count"] ?></td>
                        <td class="actions">
                            <a href="subject_form.php?id=<?= (int)$s["id"] ?>">Edit</a>
                            <a class="danger" data-confirm="Delete this subject and its results?" href="subject_delete.php?id=<?= (int)$s["id"] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5"><div class="empty">No subjects have been added yet.</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require "includes/footer.php"; ?>
