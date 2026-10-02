<?php
$page_title = "Analytics";
require_once "config/database.php";
require_once "includes/auth.php";
require_login();

$error = "";

$subject_stats = safe_query(
    $conn,
    "SELECT sub.name,
            ROUND(COALESCE((SUM(r.marks)/NULLIF(SUM(sub.max_marks),0))*100,0),1) AS avg_pct,
            COUNT(r.id) AS attempts
     FROM subjects sub
     LEFT JOIN results r ON r.subject_id=sub.id
     GROUP BY sub.id
     ORDER BY avg_pct DESC, sub.name"
);

if ($subject_stats === false) {
    $error = "Unable to load subject analytics. Please try again.";
}

$grade_stats = [
    "aplus" => 0,
    "a" => 0,
    "b" => 0,
    "c" => 0,
    "below" => 0
];

$grade_result = safe_query(
    $conn,
    "SELECT
        COALESCE(SUM(CASE WHEN pct >= 90 THEN 1 ELSE 0 END),0) AS aplus,
        COALESCE(SUM(CASE WHEN pct >= 80 AND pct < 90 THEN 1 ELSE 0 END),0) AS a,
        COALESCE(SUM(CASE WHEN pct >= 70 AND pct < 80 THEN 1 ELSE 0 END),0) AS b,
        COALESCE(SUM(CASE WHEN pct >= 60 AND pct < 70 THEN 1 ELSE 0 END),0) AS c,
        COALESCE(SUM(CASE WHEN pct < 60 THEN 1 ELSE 0 END),0) AS below
     FROM (
        SELECT (r.marks / NULLIF(sub.max_marks,0))*100 AS pct
        FROM results r
        JOIN subjects sub ON sub.id=r.subject_id
     ) x"
);
if ($grade_result) {
    $grade_stats = $grade_result->fetch_assoc() ?: $grade_stats;
}

$top = safe_query(
    $conn,
    "SELECT s.name,s.student_id,
            ROUND((SUM(r.marks)/NULLIF(SUM(sub.max_marks),0))*100,1) AS avg_pct
     FROM students s
     JOIN results r ON r.student_id=s.id
     JOIN subjects sub ON sub.id=r.subject_id
     GROUP BY s.id
     ORDER BY avg_pct DESC, s.name
     LIMIT 5"
);

if ($top === false) {
    $error = $error ?: "Unable to load top performers. Please try again.";
}

require "includes/header.php";
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Insights</p>
        <h1>Analytics</h1>
        <p class="muted">A simple view of performance across the result dataset.</p>
    </div>
</section>

<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="grid-2">
<section class="panel">
    <div class="panel-head"><div><h2>Subject performance</h2><p>Weighted percentage by subject.</p></div></div>
    <div class="bars">
        <?php if ($subject_stats && $subject_stats->num_rows > 0): ?>
            <?php while ($s = $subject_stats->fetch_assoc()): ?>
                <div class="bar-row">
                    <div><span><?= htmlspecialchars($s["name"]) ?></span><b><?= number_format((float)$s["avg_pct"], 1) ?>%</b></div>
                    <div class="bar"><i style="width:<?= min(100, max(0, (float)$s["avg_pct"])) ?>%"></i></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty">Add results to generate subject analytics.</div>
        <?php endif; ?>
    </div>
</section>

<section class="panel">
    <div class="panel-head"><div><h2>Grade distribution</h2><p>Based on percentage of maximum marks.</p></div></div>
    <div class="distribution">
        <div><b><?= (int)$grade_stats["aplus"] ?></b><span>A+ (90+)</span></div>
        <div><b><?= (int)$grade_stats["a"] ?></b><span>A (80–89)</span></div>
        <div><b><?= (int)$grade_stats["b"] ?></b><span>B (70–79)</span></div>
        <div><b><?= (int)$grade_stats["c"] ?></b><span>C (60–69)</span></div>
        <div><b><?= (int)$grade_stats["below"] ?></b><span>Below 60</span></div>
    </div>
</section>
</div>

<section class="panel">
    <div class="panel-head"><div><h2>Top performers</h2><p>Students with the highest overall percentage across their recorded results.</p></div></div>
    <div class="compact-list">
        <?php if ($top && $top->num_rows > 0): ?>
            <?php $rank = 1; while ($s = $top->fetch_assoc()): ?>
                <div class="list-row">
                    <span class="rank"><?= $rank++ ?></span>
                    <div class="avatar small"><?= htmlspecialchars(strtoupper(substr($s["name"], 0, 1))) ?></div>
                    <div class="grow"><b><?= htmlspecialchars($s["name"]) ?></b><small><?= htmlspecialchars($s["student_id"]) ?></small></div>
                    <strong><?= number_format((float)$s["avg_pct"], 1) ?>%</strong>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty">Add results to generate analytics.</div>
        <?php endif; ?>
    </div>
</section>
<?php require "includes/footer.php"; ?>
