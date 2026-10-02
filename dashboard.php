<?php
$page_title = "Dashboard";
require_once "config/database.php";
require_once "includes/auth.php";
require_login();

$error = "";
$student_count = $subject_count = $result_count = 0;
$avg = 0.0;
$pass_students = 0;
$recent = false;

function scalar_count(mysqli $conn, string $sql): ?int {
    $result = safe_query($conn, $sql);
    if (!$result) return null;
    $row = $result->fetch_assoc();
    return (int)($row["c"] ?? 0);
}

$student_count = scalar_count($conn, "SELECT COUNT(*) c FROM students");
$subject_count = scalar_count($conn, "SELECT COUNT(*) c FROM subjects");
$result_count = scalar_count($conn, "SELECT COUNT(*) c FROM results");

if ($student_count === null || $subject_count === null || $result_count === null) {
    $error = "Some dashboard statistics could not be loaded. Please check that MySQL is running.";
    $student_count = $student_count ?? 0;
    $subject_count = $subject_count ?? 0;
    $result_count = $result_count ?? 0;
}

$avg_result = safe_query(
    $conn,
    "SELECT COALESCE((SUM(r.marks) / NULLIF(SUM(sub.max_marks),0))*100,0) AS average_pct
     FROM results r
     JOIN subjects sub ON sub.id=r.subject_id"
);
if ($avg_result) {
    $avg = (float)($avg_result->fetch_assoc()["average_pct"] ?? 0);
}

$pass_result = safe_query(
    $conn,
    "SELECT COUNT(*) c
     FROM (
        SELECT r.student_id,
               (SUM(r.marks) / NULLIF(SUM(sub.max_marks),0))*100 AS pct
        FROM results r
        JOIN subjects sub ON sub.id=r.subject_id
        GROUP BY r.student_id
     ) x
     WHERE x.pct >= 40"
);
if ($pass_result) {
    $pass_students = (int)($pass_result->fetch_assoc()["c"] ?? 0);
}

$recent = safe_query(
    $conn,
    "SELECT r.id,r.marks,r.created_at,s.student_id,s.name,sub.name subject,sub.max_marks
     FROM results r
     JOIN students s ON s.id=r.student_id
     JOIN subjects sub ON sub.id=r.subject_id
     ORDER BY r.id DESC LIMIT 6"
);

require "includes/header.php";
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Overview</p>
        <h1>Good to see you, <?= htmlspecialchars($_SESSION["user_name"] ?? "Administrator") ?>.</h1>
        <p class="muted">A clear view of your academic records and performance.</p>
    </div>
    <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
        <a class="primary-btn" href="student_form.php">＋ Add Student</a>
    <?php endif; ?>
</section>

<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="stats-grid">
    <div class="stat"><span class="stat-icon purple">◉</span><div><small>Students</small><strong><?= $student_count ?></strong></div><em>Active records</em></div>
    <div class="stat"><span class="stat-icon blue">▤</span><div><small>Subjects</small><strong><?= $subject_count ?></strong></div><em>Available subjects</em></div>
    <div class="stat"><span class="stat-icon green">✓</span><div><small>Results</small><strong><?= $result_count ?></strong></div><em>Marks recorded</em></div>
    <div class="stat"><span class="stat-icon orange">↗</span><div><small>Average Percentage</small><strong><?= number_format($avg, 1) ?>%</strong></div><em><?= $pass_students ?> students at 40%+ overall</em></div>
</div>

<div class="grid-2">
<section class="panel">
    <div class="panel-head"><div><h2>Recent results</h2><p>Latest marks entered into the system.</p></div><a class="text-link" href="results.php">View all</a></div>
    <div class="compact-list">
        <?php if ($recent && $recent->num_rows > 0): ?>
            <?php while ($r = $recent->fetch_assoc()):
                $pct = (float)$r["max_marks"] > 0 ? ((float)$r["marks"] / (float)$r["max_marks"]) * 100 : 0;
            ?>
                <div class="list-row">
                    <div class="avatar small"><?= htmlspecialchars(strtoupper(substr($r["name"], 0, 1))) ?></div>
                    <div class="grow">
                        <b><?= htmlspecialchars($r["name"]) ?></b>
                        <small><?= htmlspecialchars($r["student_id"]) ?> · <?= htmlspecialchars($r["subject"]) ?></small>
                    </div>
                    <strong><?= number_format($pct, 1) ?>%</strong>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty">No results yet. Add a result to populate the dashboard.</div>
        <?php endif; ?>
    </div>
</section>

<section class="panel">
    <div class="panel-head"><div><h2>Quick actions</h2><p>Common administrative tasks.</p></div></div>
    <div class="quick-grid">
        <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
            <a href="student_form.php"><b>＋</b><span><strong>Add student</strong><small>Create a new student profile.</small></span></a>
            <a href="subject_form.php"><b>＋</b><span><strong>Add subject</strong><small>Create a subject for results.</small></span></a>
            <a href="result_form.php"><b>✓</b><span><strong>Record result</strong><small>Enter marks for a student.</small></span></a>
        <?php endif; ?>
        <a href="analytics.php"><b>◒</b><span><strong>View analytics</strong><small>Explore academic performance.</small></span></a>
    </div>
</section>
</div>
<?php require "includes/footer.php"; ?>
