<?php
$page_title = "Student profile";
require_once "config/database.php";
require_once "includes/auth.php";
require_login();

$id = max(0, (int)($_GET["id"] ?? 0));
$error = "";
$s = null;

if ($id <= 0) {
    $error = "Invalid student record.";
} else {
    $st = safe_prepare($conn, "SELECT * FROM students WHERE id=? LIMIT 1");
    if (!$st) {
        $error = "Unable to load the student profile. Please try again.";
    } else {
        $st->bind_param("i", $id);
        if (!$st->execute()) {
            $error = "Unable to load the student profile. Please try again.";
        } else {
            $result = $st->get_result();
            $s = $result ? $result->fetch_assoc() : null;
            if (!$s) {
                $error = "Student not found.";
            }
        }
        $st->close();
    }
}

$results = false;
$result_rows = [];
$total_marks = 0.0;
$total_max = 0.0;
$average_pct = 0.0;

if ($s) {
    $results = safe_prepare(
        $conn,
        "SELECT r.id,r.marks,sub.name AS subject,sub.max_marks
         FROM results r
         JOIN subjects sub ON sub.id=r.subject_id
         WHERE r.student_id=?
         ORDER BY sub.name"
    );

    if (!$results) {
        $error = "Unable to load this student's results. Please try again.";
        $results = false;
    } else {
        $results->bind_param("i", $id);
        if (!$results->execute()) {
            $error = "Unable to load this student's results. Please try again.";
            $results->close();
            $results = false;
        } else {
            $results = $results->get_result();
            if ($results) {
                while ($row = $results->fetch_assoc()) {
                    $total_marks += (float)$row["marks"];
                    $total_max += (float)$row["max_marks"];
                    $row["percentage"] = (float)$row["max_marks"] > 0
                        ? ((float)$row["marks"] / (float)$row["max_marks"]) * 100
                        : 0;
                    $result_rows[] = $row;
                }
            }
            $average_pct = $total_max > 0 ? ($total_marks / $total_max) * 100 : 0;
        }
    }
} else {
    $result_rows = [];
}

require "includes/header.php";
?>
<section class="page-head">
    <div>
        <?php if ($s): ?>
            <p class="eyebrow">Student profile</p>
            <h1><?= htmlspecialchars($s["name"]) ?></h1>
            <p class="muted"><?= htmlspecialchars($s["student_id"]) ?> · <?= htmlspecialchars($s["department"]) ?> · Semester <?= (int)$s["semester"] ?></p>
        <?php else: ?>
            <p class="eyebrow">Student profile</p>
            <h1>Student unavailable</h1>
        <?php endif; ?>
    </div>

    <?php if ($s): ?>
        <div class="head-actions">
            <a class="secondary-btn" href="students.php">Back</a>
            <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
                <a class="primary-btn" href="student_form.php?id=<?= $id ?>">Edit</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<?php if ($error): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($s): ?>
<div class="profile-grid">
    <section class="panel profile-card">
        <div class="profile-top">
            <div class="avatar large"><?= htmlspecialchars(strtoupper(substr($s["name"], 0, 1))) ?></div>
            <div>
                <h2><?= htmlspecialchars($s["name"]) ?></h2>
                <p><?= htmlspecialchars($s["email"]) ?></p>
            </div>
        </div>

        <div class="profile-meta">
            <div><small>Student ID</small><b><?= htmlspecialchars($s["student_id"]) ?></b></div>
            <div><small>Department</small><b><?= htmlspecialchars($s["department"]) ?></b></div>
            <div><small>Semester</small><b><?= (int)$s["semester"] ?></b></div>
            <div><small>Overall percentage</small><b><?= number_format($average_pct, 1) ?>%</b></div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div><h2>Results</h2><p>Recorded subject marks.</p></div>
            <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
                <a class="text-link" href="result_form.php?student_id=<?= $id ?>">＋ Add result</a>
            <?php endif; ?>
        </div>

        <div class="compact-list">
            <?php if ($result_rows): ?>
                <?php foreach ($result_rows as $r): ?>
                    <div class="list-row">
                        <div class="grow">
                            <b><?= htmlspecialchars($r["subject"]) ?></b>
                            <small>
                                <?= rtrim(rtrim(number_format((float)$r["marks"], 2, ".", ""), "0"), ".") ?>
                                / <?= (int)$r["max_marks"] ?>
                                · <?= number_format($r["percentage"], 1) ?>%
                            </small>
                        </div>
                        <strong><?= number_format($r["percentage"], 1) ?>%</strong>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty">No results recorded for this student.</div>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php endif; ?>

<?php require "includes/footer.php"; ?>
