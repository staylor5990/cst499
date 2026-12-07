<?php require_once "auth.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Online Course Enrollment System</title>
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
<div class="container mt-5" style="max-width:720px">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="mb-3">Welcome, <?= htmlspecialchars($_SESSION["first_name"]) ?>!</h2>
            <p>You are logged in. Choose a semester to browse courses and register for classes.</p>
            <a class="btn btn-primary me-2" href="courses.php">Register for Classes</a>
      <a class="btn btn-outline-primary" href="schedule.php">My Schedule</a>
    </div>
  </div>
</div>
</body>
</html>