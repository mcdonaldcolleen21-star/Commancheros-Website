
<?php
require_once "includes/auth.php";
require_once "includes/db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
        $error = "Please refresh the page and try again.";
    } else {
        $email = trim($_POST["email"]);
        $password = $_POST["password"];
        $confirm = $_POST["confirm_password"];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email.";
        } elseif (strlen($password) < 8) {
            $error = "Password must have at least 8 characters.";
        } elseif ($password != $confirm) {
            $error = "Passwords do not match.";
        } else {
            $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
            mysqli_stmt_bind_param($check, "s", $email);
            mysqli_stmt_execute($check);
            $result = mysqli_stmt_get_result($check);

            if (mysqli_num_rows($result) > 0) {
                $error = "This email already has an account.";
            } else {
                $password = password_hash($password, PASSWORD_DEFAULT);

                $stmt = mysqli_prepare($conn, "INSERT INTO users (email, password) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, "ss", $email, $password);

                if (mysqli_stmt_execute($stmt)) {
                    $success = "Account created! You can now log in.";
                } else {
                    $error = "Account could not be created.";
                }

                mysqli_stmt_close($stmt);
            }

            mysqli_stmt_close($check);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account | Coop Bank Commancheros</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>

  <header class="site-header">
    <a class="brand" href="login.php">
      <span class="brand-mark">C</span>
      <span>COOP BANK<br><strong>COMMANCHEROS</strong></span>
    </a>
    <span class="eyebrow">CREATE ACCOUNT</span>
  </header>

  <main class="section form-section auth-section">

    <div class="form-side-copy">
      <p class="eyebrow">BECOME A MEMBER</p>
      <h1>Create your <span>account.</span></h1>
      <p>Set up an account to access the Commancheros website.</p>
    </div>

    <form class="registration-form" method="POST" action="register.php">
      <h2>Register</h2>

      <?php if ($error != ""): ?>
        <p class="form-error"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>

      <?php if ($success != ""): ?>
        <p class="form-message"><?php echo htmlspecialchars($success); ?></p>
      <?php endif; ?>

      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

      <div class="form-row">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-row">
        <label for="password">Password (at least 8 characters)</label>
        <input type="password" id="password" name="password" minlength="8" required>
      </div>

      <div class="form-row">
        <label for="confirm_password">Confirm password</label>
        <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>
      </div>

      <button class="button button-primary submit-button" type="submit">Create Account</button>

      <p class="form-subtitle">Already have an account? <a href="login.php">Log in here</a>.</p>
    </form>

  </main>

</body>
</html>
