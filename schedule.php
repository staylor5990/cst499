<?php
require_once "auth.php";
require_once "Database.php";

$db = new Database();
$conn = $db->getConnection();
$student = (int)$_SESSION["uid"];

// Handle a confirmed drop request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enrollment_id = (int)($_POST["enrollment_id"] ?? 0);
    $flash = ["danger", "That enrollment could not be found."];

    // Only look at enrollments that belong to the logged-in student
    $stmt = $conn->prepare(
        "SELECT c.code, co.semester
         FROM enrollments e
         JOIN course_offerings co ON co.id = e.offering_id
         JOIN courses c ON c.id = co.course_id
         WHERE e.id = ? AND e.student_id = ?"
    );
    $stmt->bind_param("ii", $enrollment_id, $student);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($found) {
        $stmt = $conn->prepare("DELETE FROM enrollments WHERE id = ? AND student_id = ?");
        $stmt->bind_param("ii", $enrollment_id, $student);
        $stmt->execute();
        $stmt->close();
        $flash = ["success", "You have dropped " . $found["code"] . " for " . $found["semester"] . "."];
    }

    $_SESSION["flash"] = $flash;
    header("Location: schedule.php");
    exit;
}

// Load this student's enrollments
$stmt = $conn->prepare(
    "SELECT e.id, e.enrolled_at, co.semester, c.code, c.title
     FROM enrollments e
     JOIN course_offerings co ON co.id = e.offering_id
     JOIN courses c ON c.id = co.course_id
     WHERE e.student_id = ?
     ORDER BY FIELD(co.semester, 'spring', 'summer', 'fall'), c.code"
);
$stmt->bind_param("i", $student);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$db->close();

// Group the enrollments by semester
$bySemester = ["spring" => [], "summer" => [], "fall" => []];
foreach ($rows as $r) {
    $bySemester[$r["semester"]][] = $r;
}

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Schedule - Online Course Enrollment System</title>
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
    <h2 class="mb-0">My Schedule</h2>
    <div>
      <a class="btn btn-primary me-2" href="courses.php">Register for Classes</a>
      <a class="btn btn-outline-secondary" href="dashboard.php">&larr; Back to Dashboard</a>
    </div>
  </div>

  <?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash[0]) ?>"><?= htmlspecialchars($flash[1]) ?></div>
  <?php endif; ?>

  <?php if (empty($rows)): ?>
    <div class="alert alert-info">You are not registered for any classes yet.</div>
  <?php else: ?>
    <?php foreach ($bySemester as $semester => $list): ?>
      <?php if (empty($list)) continue; ?>
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <h5 class="mb-3"><?= ucfirst($semester) ?></h5>
          <table class="table align-middle mb-0">
            <thead>
              <tr><th>Course</th><th>Title</th><th>Enrolled On</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($list as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r["code"]) ?></td>
                <td><?= htmlspecialchars($r["title"]) ?></td>
                <td><?= htmlspecialchars(date("M j, Y g:i A", strtotime($r["enrolled_at"]))) ?></td>
                <td class="text-end">
                  <button type="button" class="btn btn-outline-danger btn-sm"
                          data-bs-toggle="modal" data-bs-target="#dropModal"
                          data-id="<?= (int)$r["id"] ?>"
                          data-label="<?= htmlspecialchars($r["code"] . " - " . $r["title"] . " (" . ucfirst($semester) . ")") ?>">
                    Drop
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- Confirmation popup (REQ-24) -->
<div class="modal fade" id="dropModal" tabindex="-1" aria-labelledby="dropModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="schedule.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="dropModalLabel">Drop this class?</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Are you sure you want to drop <strong id="dropLabel"></strong>? This will remove it from your schedule.</p>
        <input type="hidden" name="enrollment_id" id="dropId" value="">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Class</button>
        <button type="submit" class="btn btn-danger">Yes, Drop Class</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById('dropModal').addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    document.getElementById('dropId').value = button.getAttribute('data-id');
    document.getElementById('dropLabel').textContent = button.getAttribute('data-label');
  });
</script>
</body>
</html>