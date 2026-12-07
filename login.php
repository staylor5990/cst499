<?php
session_start();
require_once "Database.php";

$error = "";
$user_id = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id  = trim($_POST["user_id"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($user_id === "" || $password === "") {
        $error = "Invalid User ID or password.";
    } else {
        $db = new Database();
        $conn = $db->getConnection();
        $stmt = $conn->prepare(
            "SELECT id, user_id, first_name, password_hash, role FROM users WHERE user_id = ?"
        );
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $db->close();

        if ($row && password_verify($password, $row["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["uid"] = $row["id"];
            $_SESSION["user_id"] = $row["user_id"];
            $_SESSION["first_name"] = $row["first_name"];
            $_SESSION["role"] = $row["role"];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid User ID or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log In - Online Course Enrollment System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="index.php">Online Course Enrollment System</a>
  <a class="btn btn-outline-light" href="register.php">Register</a>
</nav>
<div class="container mt-5" style="max-width:420px">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="mb-3">Log In</h2>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="post" action="login.php">
        <div class="mb-3">
          <label for="user_id" class="form-label">User ID</label>
          <input class="form-control" id="user_id" name="user_id" value="<?= htmlspecialchars($user_id) ?>" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input class="form-control" type="password" id="password" name="password" required>
        </div>
        <button class="btn btn-primary w-100" type="submit">Log In</button>
      </form>
      <p class="mt-3 mb-0">New student? <a href="register.php">Create an account</a></p>
    </div>
  </div>
</div>
</body>
</html>