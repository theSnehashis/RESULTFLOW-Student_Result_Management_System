<?php
$page_title = "Subject";
require_once "config/database.php";
require_once "includes/auth.php";
require_admin();

$id = max(0, (int)($_GET["id"] ?? 0));
$error = "";
$data = ["name" => "", "code" => "", "max_marks" => 100];

if ($id > 0) {
    $st = safe_prepare($conn, "SELECT * FROM subjects WHERE id=? LIMIT 1");
    if (!$st) {
        $error = "Unable to load the subject record. Please try again.";
    } else {
        $st->bind_param("i", $id);
        if (!$st->execute()) {
            $error = "Unable to load the subject record. Please try again.";
        } else {
            $result = $st->get_result();
            $loaded = $result ? $result->fetch_assoc() : null;
            if (!$loaded) {
                $error = "Subject record not found.";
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
        "name" => trim($_POST["name"] ?? ""),
        "code" => strtoupper(trim($_POST["code"] ?? "")),
        "max_marks" => (int)($_POST["max_marks"] ?? 0)
    ];

    if (
        $data["name"] === "" ||
        $data["code"] === "" ||
        strlen($data["code"]) > 30 ||
        $data["max_marks"] < 1 ||
        $data["max_marks"] > 1000
    ) {
        $error = "Please enter valid subject details. Maximum marks must be between 1 and 1000.";
    } else {
        $check = safe_prepare($conn, "SELECT id FROM subjects WHERE code=? AND id<>? LIMIT 1");

        if (!$check) {
            $error = "Unable to validate the Subject Code. Please try again.";
        } else {
            $check->bind_param("si", $data["code"], $id);
            if (!$check->execute()) {
                $error = "Unable to validate the Subject Code. Please try again.";
            } else {
                $existing = $check->get_result();
                if ($existing && $existing->num_rows > 0) {
                    $error = 'Subject Code "' . $data["code"] . '" already exists. Please use a different code.';
                }
            }
            $check->close();
        }

        // Do not allow an existing result to become larger than its subject maximum.
        if ($error === "" && $id > 0) {
            $check_marks = safe_prepare(
                $conn,
                "SELECT COUNT(*) AS invalid_count FROM results WHERE subject_id=? AND marks>?"
            );

            if (!$check_marks) {
                $error = "Unable to validate existing results for this subject.";
            } else {
                $check_marks->bind_param("id", $id, $data["max_marks"]);
                if (!$check_marks->execute()) {
                    $error = "Unable to validate existing results for this subject.";
                } else {
                    $row = $check_marks->get_result()->fetch_assoc();
                    if ((int)($row["invalid_count"] ?? 0) > 0) {
                        $error = "Maximum marks cannot be reduced below marks already recorded for this subject.";
                    }
                }
                $check_marks->close();
            }
        }

        if ($error === "") {
            if ($id > 0) {
                $st = safe_prepare($conn, "UPDATE subjects SET name=?,code=?,max_marks=? WHERE id=?");
                if (!$st) {
                    $error = "Unable to prepare the subject update. Please try again.";
                } else {
                    $st->bind_param("ssii", $data["name"], $data["code"], $data["max_marks"], $id);
                }
            } else {
                $st = safe_prepare($conn, "INSERT INTO subjects(name,code,max_marks) VALUES(?,?,?)");
                if (!$st) {
                    $error = "Unable to prepare the subject record. Please try again.";
                } else {
                    $st->bind_param("ssi", $data["name"], $data["code"], $data["max_marks"]);
                }
            }

            if ($error === "" && $st->execute()) {
                $st->close();
                header("Location: subjects.php");
                exit;
            }

            if ($error === "") {
                $error = database_error_message(
                    $st,
                    "Unable to save the subject. Please check the details and try again."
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
        <p class="eyebrow"><?= $id ? "Edit subject" : "New subject" ?></p>
        <h1><?= $id ? "Edit subject" : "Add subject" ?></h1>
        <p class="muted">Create subjects that can be used for academic results.</p>
    </div>
</section>

<section class="panel form-panel">
    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <label>Subject name
            <input name="name" required maxlength="120" value="<?= htmlspecialchars($data["name"]) ?>" placeholder="Object Oriented Programming">
        </label>

        <label>Subject code
            <input name="code" required maxlength="30" value="<?= htmlspecialchars($data["code"]) ?>" placeholder="OOP">
        </label>

        <label>Maximum marks
            <input type="number" name="max_marks" min="1" max="1000" required value="<?= (int)$data["max_marks"] ?>">
        </label>

        <div class="form-actions">
            <a class="secondary-btn" href="subjects.php">Cancel</a>
            <button type="submit" class="primary-btn">Save subject</button>
        </div>
    </form>
</section>
<?php require "includes/footer.php"; ?>
