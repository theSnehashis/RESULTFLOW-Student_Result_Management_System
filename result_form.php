<?php
$page_title = "Result";
require_once "config/database.php";
require_once "includes/auth.php";
require_admin();

$id = max(0, (int)($_GET["id"] ?? 0));
$student_id = max(0, (int)($_GET["student_id"] ?? 0));
$error = "";
$existing_result_id = 0;

$data = [
    "student_id" => $student_id,
    "subject_id" => "",
    "marks" => ""
];

if ($id > 0) {
    $st = safe_prepare($conn, "SELECT * FROM results WHERE id=? LIMIT 1");
    if (!$st) {
        $error = "Unable to load the result record. Please try again.";
    } else {
        $st->bind_param("i", $id);
        if (!$st->execute()) {
            $error = "Unable to load the result record. Please try again.";
        } else {
            $result = $st->get_result();
            $loaded = $result ? $result->fetch_assoc() : null;
            if (!$loaded) {
                $error = "Result record not found.";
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
        "student_id" => max(0, (int)($_POST["student_id"] ?? 0)),
        "subject_id" => max(0, (int)($_POST["subject_id"] ?? 0)),
        "marks" => trim($_POST["marks"] ?? "")
    ];

    if (
        $data["student_id"] <= 0 ||
        $data["subject_id"] <= 0 ||
        $data["marks"] === "" ||
        !is_numeric($data["marks"]) ||
        (float)$data["marks"] < 0
    ) {
        $error = "Please select a student, select a subject, and enter valid marks.";
    } elseif ((float)$data["marks"] > 999999) {
        $error = "The entered marks value is too large.";
    } else {
        $marks = (float)$data["marks"];

        // Verify that the student still exists.
        $check_student = safe_prepare($conn, "SELECT id FROM students WHERE id=? LIMIT 1");
        if (!$check_student) {
            $error = "Unable to validate the selected student. Please try again.";
        } else {
            $check_student->bind_param("i", $data["student_id"]);
            if (!$check_student->execute()) {
                $error = "Unable to validate the selected student. Please try again.";
            } else {
                $student_result = $check_student->get_result();
                if (!$student_result || $student_result->num_rows === 0) {
                    $error = "The selected student no longer exists.";
                }
            }
            $check_student->close();
        }

        // Verify the subject and maximum marks.
        $subject = null;
        if ($error === "") {
            $check_subject = safe_prepare($conn, "SELECT id,name,max_marks FROM subjects WHERE id=? LIMIT 1");
            if (!$check_subject) {
                $error = "Unable to validate the selected subject. Please try again.";
            } else {
                $check_subject->bind_param("i", $data["subject_id"]);
                if (!$check_subject->execute()) {
                    $error = "Unable to validate the selected subject. Please try again.";
                } else {
                    $subject_result = $check_subject->get_result();
                    $subject = $subject_result ? $subject_result->fetch_assoc() : null;
                    if (!$subject) {
                        $error = "The selected subject no longer exists.";
                    } elseif ($marks > (float)$subject["max_marks"]) {
                        $error = "Marks cannot be greater than the maximum of " . (int)$subject["max_marks"] . ".";
                    }
                }
                $check_subject->close();
            }
        }

        // A student can have only one current result for each subject.
        if ($error === "") {
            $check = safe_prepare(
                $conn,
                "SELECT id FROM results WHERE student_id=? AND subject_id=? AND id<>? LIMIT 1"
            );

            if (!$check) {
                $error = "Unable to check for an existing result. Please try again.";
            } else {
                $check->bind_param("iii", $data["student_id"], $data["subject_id"], $id);

                if (!$check->execute()) {
                    $error = "Unable to check for an existing result. Please try again.";
                } else {
                    $existing = $check->get_result();
                    $existing_row = $existing ? $existing->fetch_assoc() : null;

                    if ($existing_row) {
                        $existing_result_id = (int)$existing_row["id"];
                        $error = "A result for this student and subject already exists. Edit the existing result instead.";
                    }
                }
                $check->close();
            }
        }

        if ($error === "") {
            if ($id > 0) {
                $st = safe_prepare(
                    $conn,
                    "UPDATE results SET student_id=?,subject_id=?,marks=? WHERE id=?"
                );
                if (!$st) {
                    $error = "Unable to prepare the result update. Please try again.";
                } else {
                    $st->bind_param("iidi", $data["student_id"], $data["subject_id"], $marks, $id);
                }
            } else {
                $st = safe_prepare(
                    $conn,
                    "INSERT INTO results(student_id,subject_id,marks) VALUES(?,?,?)"
                );
                if (!$st) {
                    $error = "Unable to prepare the result record. Please try again.";
                } else {
                    $st->bind_param("iid", $data["student_id"], $data["subject_id"], $marks);
                }
            }

            if ($error === "" && $st->execute()) {
                $st->close();
                header("Location: results.php");
                exit;
            }

            if ($error === "") {
                $error = database_error_message(
                    $st,
                    "Could not save the result. Please check the selected student, subject and marks."
                );
            }
            if (isset($st) && $st instanceof mysqli_stmt) {
                $st->close();
            }
        }
    }
}

$students = safe_query($conn, "SELECT id,student_id,name FROM students ORDER BY name");
$subjects = safe_query($conn, "SELECT id,name,max_marks FROM subjects ORDER BY name");

if ($students === false || $subjects === false) {
    $error = $error ?: "Unable to load students or subjects. Please make sure the database is available.";
}

require "includes/header.php";
?>
<section class="page-head">
    <div>
        <p class="eyebrow"><?= $id ? "Edit result" : "New result" ?></p>
        <h1><?= $id ? "Edit result" : "Record result" ?></h1>
        <p class="muted">Enter marks for one student and subject.</p>
    </div>
</section>

<section class="panel form-panel">
    <?php if ($error): ?>
        <div class="alert error">
            <?= htmlspecialchars($error) ?>
            <?php if ($existing_result_id > 0): ?>
                <a href="result_form.php?id=<?= $existing_result_id ?>" style="font-weight:700;margin-left:6px;">Edit existing result →</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <label>Student
            <select name="student_id" required>
                <option value="">Select student</option>
                <?php if ($students): while ($s = $students->fetch_assoc()): ?>
                    <option value="<?= (int)$s["id"] ?>" <?= (int)$data["student_id"] === (int)$s["id"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($s["name"]) ?> · <?= htmlspecialchars($s["student_id"]) ?>
                    </option>
                <?php endwhile; endif; ?>
            </select>
        </label>

        <label>Subject
            <select name="subject_id" required>
                <option value="">Select subject</option>
                <?php if ($subjects): while ($s = $subjects->fetch_assoc()): ?>
                    <option value="<?= (int)$s["id"] ?>" <?= (int)$data["subject_id"] === (int)$s["id"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($s["name"]) ?> (<?= (int)$s["max_marks"] ?>)
                    </option>
                <?php endwhile; endif; ?>
            </select>
        </label>

        <label>Marks
            <input type="number" name="marks" min="0" step="0.01" required value="<?= htmlspecialchars((string)$data["marks"]) ?>" placeholder="0–100">
        </label>

        <div class="form-actions">
            <a class="secondary-btn" href="results.php">Cancel</a>
            <button type="submit" class="primary-btn">Save result</button>
        </div>
    </form>
</section>
<?php require "includes/footer.php"; ?>
