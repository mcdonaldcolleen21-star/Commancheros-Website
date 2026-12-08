<?php
require_once "includes/auth.php";
require_login() "includes/dp.php";


$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (!isset($_POST["csrf_token"]) || $_POST["csrf_token"] != $_SESSION["csrf_token"]) {
        $error = "Please refresh the page.";
    } else {
        $name = trim($_POST["Fullname"]);
        $email = trim($_POST["email"]);
        $phone = trim($_POST["phone"]);
        $age = (int) $_POST["age"];
        $instrument = $_POST["instrument"];
        $experience = $_POST["experience"];
        $comments = trim($_POST["comments"]);

        if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone == "" || $age < 7 || $age > 75) {
            $error = "Please complete the form correctly.";
        } else {
            $sql = "INSERT INTO registrations (full_name, email, phone, age, instrument, experience, comments) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param($stmt, "sssisss", $name, $email, $phone, $age, $instrument, $experience, $comments);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Registration submitted successfully!";
            } else {
                $error = "Registration could not be saved.";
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
  <title>Join Us | Co-op Bank Commancheros</title>
</head>
<body>

  <header class="site-header">
    <a class="brand" href="index.html">
        <span class="brand-mark">C</span>
        <span class="brand-name">Co-op Bank Commancheros</span>
    </a>

    <button class="menu-button" id="menuButton"></button>

    <nav class="main-nav" id="mainNav">
        <a href="index.html">Home</a>
        <a href="about.html">About Us</a>
        <a href="instruments.html">Instruments</a>
        <a class="nav-join" href="join.html">Join Us</a>
    </nav>

    <div class="header-tools">
        <span class="clock" id="digitalClock">--:--:--</span>
        <button class="theme-toggle" id="themeToggle" type="button"></button>
    </div>
  </header>

  <main>
    <section class="page-banner">
      <p class="eyebrow">Join Us</p>
      <h1>Become a <span>Commanchero</span></h1>
      <p>Fill out the form below to register your interest in joining our steel pan group.</p>
    </section>

    <form class="registration form" id="registrationForm">
      <h2>Registration Form</h2>
      <p>Please fill out the form below to register your interest in joining our steel pan group. We look forward to welcoming you to our community!</p>


      <?phpif ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
      <?php endif; ?>

      <?php if ($error != ""): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>

      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">
      
      <div class=" form row">
        <label for="Fullname">Full Name:</label>
        <input type="text" id="Fullname" name="Fullname" placeholder="Enter your full name" required>

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email address" required>

        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age" min="7" max="75" placeholder="Enter your age" required>
      </div>

      <div class="form row">
        <label for="instrument">Instrument Interested In:</label>
        <select id="instrument" name="instrument" required>
          <option value="">Select an instrument</option>
          <option value="tenor">tenor</option>
          <option value="double-tenor">double-tenor</option>
          <option value="guitar">guitar</option>
          <option value="cello">cello</option>
          <option value="bass">bass</option>
          <option value="quads">quads</option>
          <option value="double-seconds">double-seconds</option>
        </select>

        <label for="experience">Previous Experience:</label>
        <select id="experience" name="experience" required>
          <option value="">Select an option</option>
          <option value="beginner">Beginner</option>
          <option value="some-experience">Some Experience</option>
          <option value="experienced">Experienced</option>
        </select>
      </div>

      <div class="form row">
        <label for="comments">Additional Comments:</label>
        <textarea id="comments" name="comments" placeholder="Enter any additional comments or questions here"></textarea>
      </div>

      <div class="form row">
        <label for="confirmInfo">
          <input type="checkbox" id="confirmInfo" name="confirmInfo" required>
          I confirm that the information provided is accurate and complete.
        </label>
      </div>

      <button type="submit">Submit Registration</button>

    </form>

    </section>

  </main>

  <footer class="site-footer">
    <a class="brand brand-footer" href="index.html">
        <span class="brand-mark">C</span>
        <span class="brand-name">Co-op Bank Commancheros</span>
    </a>
    <p>Feel the rhythm. Be part of the family.</p>

    <small>© <span id="year"></span> Co-op Bank Commancheros · Student website project</small>

  </footer>

  <button class="back-to-top" id="backToTop" type="button">↑</button>


</body>
</html>
