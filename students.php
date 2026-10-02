<?php
$page_title = "Students";
require_once "config/database.php";
require_once "includes/auth.php";
require_login();

$q = trim($_GET["q"] ?? "");
$error = trim($_GET["error"] ?? "");
$students = false;

if ($q !== "") {
    $stmt = safe_prepare(
        $conn,
        "SELECT * FROM students WHERE student_id LIKE ? OR name LIKE ? OR email LIKE ? ORDER BY id DESC"
    );

    if (!$stmt) {
        $error = "Unable to search students. Please try again.";
    } else {
        $like = "%{$q}%";
        $stmt->bind_param("sss", $like, $like, $like);
        if (!$stmt->execute()) {
            $error = "Unable to search students. Please try again.";
        } else {
            $students = $stmt->get_result();
        }
    }
} else {
    $students = safe_query($conn, "SELECT * FROM students ORDER BY id DESC");
    if ($students === false) {
        $error = "Unable to load students. Please try again.";
    }
}

require "includes/header.php";
?>
<section class="page-head">
    <div>
        <p class="eyebrow">Directory</p>
        <h1>Students</h1>
        <p class="muted">Create and manage student profiles.</p>
    </div>
    <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
        <a class="primary-btn" href="student_form.php">＋ Add Student</a>
    <?php endif; ?>
</section>

<?php if ($error): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<section class="panel">
    <div class="toolbar">
        <form class="search-form" method="get">
            <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search by ID, name or email…">
            <button type="submit" class="secondary-btn">Search</button>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Student</th><th>Email</th><th>Department</th><th>Semester</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($students && $students->num_rows > 0): ?>
                <?php while ($s = $students->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="avatar small"><?= htmlspecialchars(strtoupper(substr($s["name"], 0, 1))) ?></div>
                                <div><b><?= htmlspecialchars($s["name"]) ?></b><small><?= htmlspecialchars($s["student_id"]) ?></small></div>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($s["email"]) ?></td>
                        <td><?= htmlspecialchars($s["department"]) ?></td>
                        <td>Semester <?= (int)$s["semester"] ?></td>
                        <td class="actions">
                            <a href="student_view.php?id=<?= (int)$s["id"] ?>">View</a>
                            <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
                                <a href="student_form.php?id=<?= (int)$s["id"] ?>">Edit</a>
                                <a class="danger" data-confirm="Delete this student and all their results?" href="student_delete.php?id=<?= (int)$s["id"] ?>">Delete</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5"><div class="empty"><?= $q !== "" ? "No students matched your search." : "No students have been added yet." ?></div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require "includes/footer.php"; ?>
