<?php
require_once "auth.php";
require_once "Database.php";

$semesters = ["spring", "summer", "fall"];
$semester = $_GET["semester"] ?? "spring";
if (!in_array($semester, $semesters, true)) {
    $semester = "spring";
}

$db = new Database();
$conn = $db->getConnection();
$student = (int)$_SESSION["uid"];

// Handle an enrollment request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $offering_id = (int)($_POST["offering_id"] ?? 0);
    $flash = ["danger", "Unable to complete the enrollment."];

    try {
        $conn->begin_transaction();

        // Lock the offering so two students cannot take the last seat at once
        $stmt = $conn->prepare(
            "SELECT co.semester, c.code, c.max_enrollment
             FROM course_offerings co JOIN courses c ON c.id = co.course_id
             WHERE co.id = ? FOR UPDATE"
        );
        $stmt->bind_param("i", $offering_id);
        $stmt->execute();
        $offering = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$offering) {
            $conn->rollback();
            $flash = ["danger", "That course offering was not found."];
        } else {
            $semester = $offering["semester"];

            $stmt = $conn->prepare("SELECT COUNT(*) AS n FROM enrollments WHERE offering_id = ?");
            $stmt->bind_param("i", $offering_id);
            $stmt->execute();
            $enrolled = (int)$stmt->get_result()->fetch_assoc()["n"];
            $stmt->close();

            if ($enrolled >= (int)$offering["max_enrollment"]) {
                $conn->rollback();
                $flash = ["danger", $offering["code"] . " is full for " . $semester . "."];
            } else {
                $stmt = $conn->prepare("INSERT INTO enrollments (student_id, offering_id) VALUES (?, ?)");
                $stmt->bind_param("ii", $student, $offering_id);
                $stmt->execute();
                $stmt->close();
                $conn->commit();
                $flash = ["success", "You are now enrolled in " . $offering["code"] . " for " . $semester . "."];
            }
        }
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
                if ($e->getCode() === 1062) {
            $flash = ["warning", "You are already enrolled in this course for this semester."];
        } else {
            error_log("OCES enrollment error: " . $e->getMessage());
            $flash = ["danger", "We could not complete your enrollment. Please try again."];
        }
    }

    $_SESSION["flash"] = $flash;
    header("Location: courses.php?semester=" . urlencode($semester));
    exit;
}

// Load the courses offered in the selected semester
$stmt = $conn->prepare(
    "SELECT co.id, c.code, c.title, c.max_enrollment,
            (SELECT COUNT(*) FROM enrollments e WHERE e.offering_id = co.id) AS enrolled,
            (SELECT COUNT(*) FROM enrollments e WHERE e.offering_id = co.id AND e.student_id = ?) AS mine
     FROM course_offerings co JOIN courses c ON c.id = co.course_id
     WHERE co.semester = ?
     ORDER BY c.code"
);
$stmt->bind_param("is", $student, $semester);
$stmt->execute();
$courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$db->close();

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register for Classes - Online Course Enrollment System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="dashboard.php">Online Course Enrollment System</a>
  <div>
    <span class="text-light me-3">Signed in as <?= htmlspecialchars($_SESSION["user_id"]) ?></span>
    <a class="btn btn-outline-light" href="logout.php">Log Out</a>
  </div>
</nav>
<div class="container my-5" style="max-width:900px">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Register for Classes</h2>
        <div>
      <a class="btn btn-outline-primary me-2" href="schedule.php">My Schedule</a>
      <a class="btn btn-outline-secondary" href="dashboard.php">&larr; Back to Dashboard</a>
    </div>
  </div>

  <ul class="nav nav-pills mb-3">
    <?php foreach ($semesters as $s): ?>
      <li class="nav-item">
        <a class="nav-link <?= $s === $semester ? 'active' : '' ?>" href="courses.php?semester=<?= $s ?>"><?= ucfirst($s) ?></a>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash[0]) ?>"><?= htmlspecialchars($flash[1]) ?></div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="mb-3">Courses offered in <?= ucfirst($semester) ?></h5>
      <table class="table align-middle mb-0">
        <thead>
          <tr><th>Course</th><th>Title</th><th>Seats Remaining</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($courses as $c):
            $remaining = max(0, (int)$c["max_enrollment"] - (int)$c["enrolled"]); ?>
          <tr>
            <td><?= htmlspecialchars($c["code"]) ?></td>
            <td><?= htmlspecialchars($c["title"]) ?></td>
            <td><?= $remaining ?> of <?= (int)$c["max_enrollment"] ?></td>
            <td class="text-end">
              <?php if ((int)$c["mine"] > 0): ?>
                <span class="badge text-bg-success">Enrolled</span>
              <?php elseif ($remaining === 0): ?>
                <span class="badge text-bg-secondary">Full</span>
              <?php else: ?>
                <form method="post" action="courses.php?semester=<?= $semester ?>" class="d-inline">
                  <input type="hidden" name="offering_id" value="<?= (int)$c["id"] ?>">
                  <button class="btn btn-primary btn-sm" type="submit">Enroll</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>