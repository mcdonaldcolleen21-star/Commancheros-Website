<?php
require_once "includes/auth.php";
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instruments | Coop Bank Commancheros</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php"><span class="brand-mark">C</span><span>COOP BANK<br><strong>COMMANCHEROS</strong></span></a>
    <button class="menu-button" id="menuButton" aria-label="Open navigation" aria-expanded="false">☰</button>
    <nav class="main-nav" id="mainNav"><a href="index.php">Home</a><a href="about.php">About Us</a><a class="active" href="instruments.php">Instruments</a><a class="nav-join" href="join.php">Join Us</a><a href="contact.php">Contact</a></nav>
    <div class="header-tools"><span class="clock" id="digitalClock">--:--:--</span><button class="theme-toggle" id="themeToggle" type="button" aria-label="Switch colour theme">☾</button><a class="logout-link" href="logout.php">Log out</a></div>
  </header>

  <main>
    <section class="page-banner">
      <p class="eyebrow">MEET THE INSTRUMENTS</p>
      <h1>Find your <span>sound.</span></h1>
      <p>Every pan has its own sound and part to play in the orchestra.</p>
    </section>

    <section class="section instruments-intro">
      <p>Browse the instruments below. Move your mouse over a picture to see more information, or tap the card on a phone. When you find one you like, select it to carry your choice into the registration form.</p>
      <div class="stick-note"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Trinidadian_Steel_Pan_in_the_Horniman_Museum.jpg/500px-Trinidadian_Steel_Pan_in_the_Horniman_Museum.jpg" alt="Trinidadian steelpan with playing sticks"><div><strong>About the pan sticks</strong><p>Steelpan sticks are usually wooden or metal shafts with rubber tips. Their length and tip size can vary depending on the type of pan and the player.</p></div></div>
    </section>

    <section class="section instrument-grid-section">
      <div class="instrument-grid">
        <article class="instrument-card">
          <div class="instrument-photo"><img src="https://assets.zyrosite.com/cdn-cgi/image/format%3Dauto%2Cw%3D400%2Ch%3D288%2Cfit%3Dcrop/YrDXN21VLOi8kblO/lead-pan-YD0v4gO1Dxcr9oBJ.jpg" alt="Tenor steelpan"><div class="hover-info"><h3>Tenor Pan</h3><p>Often carries the main melody and plays higher notes.</p></div></div>
          <div class="instrument-details"><div><h2>Tenor Pan</h2><p>Bright, high notes and lead melodies.</p></div><a class="select-link" href="join.php?instrument=Tenor%20Pan">Choose this pan →</a></div>
          <div class="stick-caption"><span class="stick-icon">〰</span><span>Pan sticks: shorter pair with small rubber tips (example)</span></div>
        </article>
        <article class="instrument-card">
          <div class="instrument-photo"><img src="https://assets.zyrosite.com/cdn-cgi/image/format%3Dauto%2Cw%3D400%2Ch%3D352%2Cfit%3Dcrop/YrDXN21VLOi8kblO/double-seconds-from-f-3-AzGD70RQRaSXGa0r.JPG" alt="Double seconds steelpan"><div class="hover-info"><h3>Double Seconds</h3><p>Often plays harmonies and supporting melodic lines.</p></div></div>
          <div class="instrument-details"><div><h2>Double Seconds</h2><p>Helps fill out the melody and harmony.</p></div><a class="select-link" href="join.php?instrument=Double%20Seconds">Choose this pan →</a></div>
          <div class="stick-caption"><span class="stick-icon">〰</span><span>Pan sticks: medium pair with rubber tips (example)</span></div>
        </article>
        <article class="instrument-card">
          <div class="instrument-photo"><img src="https://assets.zyrosite.com/cdn-cgi/image/format%3Dauto%2Cw%3D400%2Ch%3D456%2Cfit%3Dcrop/YrDXN21VLOi8kblO/ready-for-tuning-AQEVpj0NZ8hvZ5pR.jpg" alt="Guitar steelpan"><div class="hover-info"><h3>Guitar Pan</h3><p>Provides chord patterns and harmonic accompaniment.</p></div></div>
          <div class="instrument-details"><div><h2>Guitar Pan</h2><p>Supports the music with chords.</p></div><a class="select-link" href="join.php?instrument=Guitar%20Pan">Choose this pan →</a></div>
          <div class="stick-caption"><span class="stick-icon">〰</span><span>Pan sticks: medium pair with rubber tips (example)</span></div>
        </article>
        <article class="instrument-card">
          <div class="instrument-photo"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4b/Steelpan.jpeg/500px-Steelpan.jpeg" alt="Steelpan instrument example"><div class="hover-info"><h3>Cello Pan</h3><p>Plays lower supporting notes and rhythmic patterns.</p></div></div>
          <div class="instrument-details"><div><h2>Cello Pan</h2><p>Provides lower musical support.</p></div><a class="select-link" href="join.php?instrument=Cello%20Pan">Choose this pan →</a></div>
          <div class="stick-caption"><span class="stick-icon">〰</span><span>Pan sticks: medium pair with rubber tips (example)</span></div>
        </article>
        <article class="instrument-card">
          <div class="instrument-photo"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Trinidadian_Steel_Pan_in_the_Horniman_Museum.jpg/500px-Trinidadian_Steel_Pan_in_the_Horniman_Museum.jpg" alt="Trinidadian steelpan"><div class="hover-info"><h3>Bass Pan</h3><p>Provides the deep bass notes and foundation of the music.</p></div></div>
          <div class="instrument-details"><div><h2>Bass Pan</h2><p>Gives the orchestra its low notes.</p></div><a class="select-link" href="join.php?instrument=Bass%20Pan">Choose this pan →</a></div>
          <div class="stick-caption"><span class="stick-icon">〰</span><span>Pan sticks: longer pair with larger rubber tips (example)</span></div>
        </article>
      </div>
      <p class="small-note">Note: These are general instrument examples. Pan designs and stick styles can differ between makers and players.</p>
    </section>
    <section class="join-banner"><div><p class="eyebrow">HAVE YOU FOUND YOUR INSTRUMENT?</p><h2>Make your choice and sign up.</h2><p>You can also choose “Not sure yet” on the form.</p></div><a class="button button-white" href="join.php">Go to Registration</a></section>
  </main>
  <footer class="site-footer"><a class="brand brand-footer" href="index.php"><span class="brand-mark">C</span><span>COOP BANK<br><strong>COMMANCHEROS</strong></span></a><p>Feel the rhythm. Be part of the family.</p><small>© <span id="year"></span> Coop Bank Commancheros · Student website project</small></footer>
  <button class="back-to-top" id="backToTop" type="button" aria-label="Back to top">↑</button>
</body>
</html>