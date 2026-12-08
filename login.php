
<?php
require_once "includes/auth.php";
require_once "includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
        $error = "Please refresh the page and try again.";
    } else {
        $email = trim($_POST["email"]);
        $password = $_POST["password"];

        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["is_admin"] = $user["is_admin"];

            header("Location: index.php");
            exit();
        } else {
            $error = "The email or password is incorrect.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Coop Bank Commancheros</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>

  <header class="site-header">
    <a class="brand" href="login.php">
      <span class="brand-mark">C</span>
      <span>COOP BANK<br><strong>COMMANCHEROS</strong></span>
    </a>
    <span class="eyebrow">MEMBER LOGIN</span>
  </header>

  <main class="section form-section auth-section">

    <div class="form-side-copy">
      <p class="eyebrow">WELCOME BACK</p>
      <h1>Good to have you <span>here.</span></h1>
      <p>Log in to explore the Commancheros website and access the member pages.</p>
    </div>

    <form class="registration-form" method="POST" action="login.php">
      <h2>Login</h2>

      <?php if ($error != ""): ?>
        <p class="form-error"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>

      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

      <div class="form-row">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-row">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>

      <button class="button button-primary submit-button" type="submit">Log In</button>

      <p class="form-subtitle">Don't have an account? <a href="register.php">Create one here</a>.</p>
    </form>

  </main>

</body>
</html>
