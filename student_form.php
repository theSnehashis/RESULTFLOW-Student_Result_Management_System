<?php
$page_title = "Student";
require_once "config/database.php";
require_once "includes/auth.php";
require_admin();

$id = max(0, (int)($_GET["id"] ?? 0));
$error = "";
$data = [
    "student_id" => "",
    "name" => "",
    "email" => "",
    "department" => "BCA",
    "semester" => 1
];

if ($id > 0) {
    $st = safe_prepare($conn, "SELECT * FROM students WHERE id=? LIMIT 1");
    if (!$st) {
        $error = "Unable to load the student record. Please try again.";
    } else {
        $st->bind_param("i", $id);
        if (!$st->execute()) {
            $error = "Unable to load the student record. Please try again.";
        } else {
            $result = $st->get_result();
            $loaded = $result ? $result->fetch_assoc() : null;
            if (!$loaded) {
                $error = "Student record not found.";
                $id = 0;
            } else {
                $data = $loaded;
            }
        }
        $st->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = [
        "student_id" => trim($_POST["student_id"] ?? ""),
        "name" => trim($_POST["name"] ?? ""),
        "email" => trim($_POST["email"] ?? ""),
        "department" => trim($_POST["department"] ?? ""),
        "semester" => (int)($_POST["semester"] ?? 0)
    ];

    if (
        $data["student_id"] === "" ||
        $data["name"] === "" ||
        !filter_var($data["email"], FILTER_VALIDATE_EMAIL) ||
        $data["department"] === "" ||
        $data["semester"] < 1 ||
        $data["semester"] > 8
    ) {
        $error = "Please enter valid student details.";
    } else {
        $check = safe_prepare($conn, "SELECT id FROM students WHERE student_id=? AND id<>? LIMIT 1");

        if (!$check) {
            $error = "Unable to validate the Student ID. Please try again.";
        } else {
            $check->bind_param("si", $data["student_id"], $id);
            if (!$check->execute()) {
                $error = "Unable to validate the Student ID. Please try again.";
            } else {
                $existing = $check->get_result();
                if ($existing && $existing->num_rows > 0) {
                    $error = 'Student ID "' . $data["student_id"] . '" already exists. Please use a different Student ID.';
                }
            }
            $check->close();
        }

        if ($error === "") {
            if ($id > 0) {
                $st = safe_prepare($conn, "UPDATE students SET student_id=?,name=?,email=?,department=?,semester=? WHERE id=?");
                if (!$st) {
                    $error = "Unable to prepare the student update. Please try again.";
                } else {
                    $st->bind_param(
                        "ssssii",
                        $data["student_id"],
                        $data["name"],
                        $data["email"],
                        $data["department"],
                        $data["semester"],
                        $id
                    );
                }
            } else {
                $st = safe_prepare($conn, "INSERT INTO students(student_id,name,email,department,semester) VALUES(?,?,?,?,?)");
                if (!$st) {
                    $error = "Unable to prepare the student record. Please try again.";
                } else {
                    $st->bind_param(
                        "ssssi",
                        $data["student_id"],
                        $data["name"],
                        $data["email"],
                        $data["department"],
                        $data["semester"]
                    );
                }
            }

            if ($error === "" && $st->execute()) {
                $saved_id = $id > 0 ? $id : (int)$conn->insert_id;
                $st->close();
                header("Location: student_view.php?id=" . $saved_id);
                exit;
            }

            if ($error === "") {
                $error = database_error_message(
                    $st,
                    "Unable to save the student. Please check the details and try again."
                );
            }
            if (isset($st) && $st instanceof mysqli_stmt) {
                $st->close();
            }
        }
    }
}

require "includes/header.php";
?>
<section class="page-head">
    <div>
        <p class="eyebrow"><?= $id ? "Edit record" : "New record" ?></p>
        <h1><?= $id ? "Edit student" : "Add student" ?></h1>
        <p class="muted">Maintain accurate student profile information.</p>
    </div>
</section>

<section class="panel form-panel">
    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid" novalidate>
        <label>Student ID
            <input name="student_id" required maxlength="50" value="<?= htmlspecialchars($data["student_id"]) ?>" placeholder="BCA2026-001">
        </label>

        <label>Full name
            <input name="name" required maxlength="100" value="<?= htmlspecialchars($data["name"]) ?>" placeholder="Student name">
        </label>

        <label>Email
            <input type="email" name="email" required maxlength="150" value="<?= htmlspecialchars($data["email"]) ?>" placeholder="student@example.com">
        </label>

        <label>Department
            <input name="department" required maxlength="100" value="<?= htmlspecialchars($data["department"]) ?>">
        </label>

        <label>Semester
            <select name="semester" required>
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <option value="<?= $i ?>" <?= (int)$data["semester"] === $i ? "selected" : "" ?>>Semester <?= $i ?></option>
                <?php endfor; ?>
            </select>
        </label>

        <div class="form-actions">
            <a class="secondary-btn" href="students.php">Cancel</a>
            <button type="submit" class="primary-btn">Save student</button>
        </div>
    </form>
</section>
<?php require "includes/footer.php"; ?>
