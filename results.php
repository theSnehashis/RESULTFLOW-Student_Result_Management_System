<?php
$page_title = "Results";
require_once "config/database.php";
require_once "includes/auth.php";
require_login();

$q = trim($_GET["q"] ?? "");
$error = trim($_GET["error"] ?? "");
$rows = false;

$sql = "SELECT r.id,r.marks,r.created_at,s.student_id,s.name AS student,sub.name AS subject,sub.max_marks
        FROM results r
        JOIN students s ON s.id=r.student_id
        JOIN subjects sub ON sub.id=r.subject_id";

if ($q !== "") {
    $stmt = safe_prepare(
        $conn,
        $sql . " WHERE s.student_id LIKE ? OR s.name LIKE ? OR sub.name LIKE ? ORDER BY r.id DESC"
    );

    if (!$stmt) {
        $error = "Unable to search results. Please try again.";
    } else {
        $like = "%{$q}%";
        $stmt->bind_param("sss", $like, $like, $like);
        if (!$stmt->execute()) {
            $error = "Unable to search results. Please try again.";
        } else {
            $rows = $stmt->get_result();
        }
    }
} else {
    $rows = safe_query($conn, $sql . " ORDER BY r.id DESC");
    if ($rows === false) {
        $error = "Unable to load results. Please try again.";
    }
}

require "includes/header.php";
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Academic records</p>
        <h1>Results</h1>
        <p class="muted">Review and record subject-level marks.</p>
    </div>
    <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
        <a class="primary-btn" href="result_form.php">＋ Record Result</a>
    <?php endif; ?>
</section>

<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<section class="panel">
    <div class="toolbar">
        <form class="search-form" method="get">
            <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search student or subject…">
            <button type="submit" class="secondary-btn">Search</button>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Student</th><th>Subject</th><th>Marks</th><th>Percentage</th><th>Recorded</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($rows && $rows->num_rows > 0): ?>
                <?php while ($r = $rows->fetch_assoc()):
                    $max = (float)$r["max_marks"];
                    $marks = (float)$r["marks"];
                    $pct = $max > 0 ? ($marks / $max) * 100 : 0;
                ?>
                    <tr>
                        <td><b><?= htmlspecialchars($r["student"]) ?></b><small><?= htmlspecialchars($r["student_id"]) ?></small></td>
                        <td><?= htmlspecialchars($r["subject"]) ?></td>
                        <td><b><?= rtrim(rtrim(number_format($marks, 2, ".", ""), "0"), ".") ?></b> / <?= (int)$r["max_marks"] ?></td>
                        <td><span class="grade-pill"><?= number_format($pct, 1) ?>%</span></td>
                        <td><?= !empty($r["created_at"]) ? htmlspecialchars(date("d M Y", strtotime($r["created_at"]))) : "—" ?></td>
                        <td class="actions">
                            <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
                                <a href="result_form.php?id=<?= (int)$r["id"] ?>">Edit</a>
                                <a class="danger" data-confirm="Delete this result?" href="result_delete.php?id=<?= (int)$r["id"] ?>">Delete</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6"><div class="empty"><?= $q !== "" ? "No results matched your search." : "No results have been recorded yet." ?></div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require "includes/footer.php"; ?>
