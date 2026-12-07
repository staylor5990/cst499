<?php
require_once "Database.php";

$errors = [];
$success = false;
$user_id = $first_name = $last_name = $phone = $email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id    = trim($_POST["user_id"] ?? "");
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name  = trim($_POST["last_name"] ?? "");
    $phone      = trim($_POST["phone"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $confirm    = $_POST["confirm"] ?? "";

    // Server-side validation
    if ($user_id === "" || $first_name === "" || $last_name === "" ||
        $phone === "" || $email === "" || $password === "") {
        $errors[] = "All fields are required.";
    }
    if ($user_id !== "" && !preg_match('/^[A-Za-z0-9_]{4,30}$/', $user_id)) {
        $errors[] = "User ID must be 4-30 characters: letters, numbers, or underscores.";
    }
    if ($phone !== "" && !preg_match('/^[0-9 ()+-]{7,20}$/', $phone)) {
        $errors[] = "Please enter a valid phone number.";
    }
    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if ($password !== "" && strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // Save the user if everything is valid
    if (empty($errors)) {
        $db = new Database();
        $conn = $db->getConnection();
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $conn->prepare(
                "INSERT INTO users (user_id, first_name, last_name, phone, email, password_hash)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("ssssss", $user_id, $first_name, $last_name, $phone, $email, $hash);
            $stmt->execute();
            $stmt->close();
            $success = true;
            $user_id = $first_name = $last_name = $phone = $email = "";
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                if (strpos($e->getMessage(), "user_id") !== false) {
                    $errors[] = "That User ID is already taken. Please choose a different one.";
                } else {
                    $errors[] = "An account with that email address already exists.";
                }
                        } else {
                error_log("OCES registration error: " . $e->getMessage());
                $errors[] = "Something went wrong. Please try again.";
            }
        }
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Online Course Enrollment System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="index.php">Online Course Enrollment System</a>
  <a class="btn btn-outline-light" href="login.php">Log In</a>
</nav>
<div class="container my-5" style="max-width:520px">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="mb-3">Create an Account</h2>

      <?php if ($success): ?>
        <div class="alert alert-success">
          Registration successful! You can now <a href="login.php">log in</a>.
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach ($errors as $err): ?>
            <div><?= htmlspecialchars($err) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="post" action="register.php">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="first_name" class="form-label">First name</label>
            <input class="form-control" id="first_name" name="first_name" value="<?= htmlspecialchars($first_name) ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="last_name" class="form-label">Last name</label>
            <input class="form-control" id="last_name" name="last_name" value="<?= htmlspecialchars($last_name) ?>" required>
          </div>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <div class="mb-3">
          <label for="phone" class="form-label">Phone</label>
          <input class="form-control" type="tel" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>" required>
        </div>
        <div class="mb-3">
          <label for="user_id" class="form-label">User ID</label>
          <input class="form-control" id="user_id" name="user_id" value="<?= htmlspecialchars($user_id) ?>" required>
          <div class="form-text">4-30 characters: letters, numbers, or underscores.</div>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input class="form-control" type="password" id="password" name="password" required>
          <div class="form-text">At least 8 characters.</div>
        </div>
        <div class="mb-3">
          <label for="confirm" class="form-label">Confirm password</label>
          <input class="form-control" type="password" id="confirm" name="confirm" required>
        </div>
        <button class="btn btn-primary w-100" type="submit">Register</button>
      </form>
      <p class="mt-3 mb-0">Already registered? <a href="login.php">Log in</a></p>
    </div>
  </div>
</div>
</body>
</html>