
<?php
require_once "includes/auth.php";
require_login();
require_once "includes/db.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
        $error = "Please refresh the page and try again.";
    } else {
        $name = trim($_POST["name"]);
        $email = trim($_POST["email"]);
        $subject = trim($_POST["subject"]);
        $body = trim($_POST["message"]);

        if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject == "" || $body == "") {
            $error = "Please complete all the fields.";
        } else {
            $sql = "INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $body);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Your message has been sent.";
            } else {
                $error = "Your message could not be saved.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | Coop Bank Commancheros</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>

<header class="site-header">
  <a class="brand" href="index.php">
    <span class="brand-mark">C</span>
    <span>COOP BANK<br><strong>COMMANCHEROS</strong></span>
  </a>

  <button class="menu-button" id="menuButton" aria-label="Open navigation" aria-expanded="false">☰</button>

  <nav class="main-nav" id="mainNav">
    <a href="index.php">Home</a>
    <a href="about.php">About Us</a>
    <a href="instruments.php">Instruments</a>
    <a href="join.php">Join Us</a>
    <a class="active" href="contact.php">Contact</a>
  </nav>

  <div class="header-tools">
    <span class="clock" id="digitalClock">--:--:--</span>
    <button class="theme-toggle" id="themeToggle" type="button" aria-label="Switch colour theme">☾</button>
    <a class="logout-link" href="logout.php">Log out</a>
  </div>
</header>

<main>
  <section class="page-banner">
    <p class="eyebrow">GET IN TOUCH</p>
    <h1>Contact <span>Commancheros.</span></h1>
    <p>Send a message or ask us a question.</p>
  </section>

  <section class="section form-section">

    <div class="form-side-copy">
      <p class="eyebrow">WE WOULD LOVE TO HEAR FROM YOU</p>
      <h2>Have a <span>question?</span></h2>
      <p>Use the form to send a message to the website administrator.</p>
    </div>

    <form class="registration-form" method="POST" action="contact.php">
      <h2>Contact Form</h2>

      <?php if ($message != ""): ?>
        <p class="form-message"><?php echo htmlspecialchars($message); ?></p>
      <?php endif; ?>

      <?php if ($error != ""): ?>
        <p class="form-error"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>

      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

      <div class="form-row">
        <label for="name">Name</label>
        <input id="name" name="name" required>
      </div>

      <div class="form-row">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>
      </div>

      <div class="form-row">
        <label for="subject">Subject</label>
        <input id="subject" name="subject" required>
      </div>

      <div class="form-row">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required></textarea>
      </div>

      <button class="button button-primary submit-button" type="submit">Send Message</button>
    </form>
  </section>
</main>

<footer class="site-footer">
  <a class="brand brand-footer" href="index.php">
    <span class="brand-mark">C</span>
    <span>COOP BANK<br><strong>COMMANCHEROS</strong></span>
  </a>

  <p>Feel the rhythm. Be part of the family.</p>
  <small>© <span id="year"></span> Coop Bank Commancheros · Student website project</small>
</footer>

<button class="back-to-top" id="backToTop" type="button" aria-label="Back to top">↑</button>

</body>
</html>
