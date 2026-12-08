<?php
//Check if the user is logged in
include "includes/auth.php";

require_login();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Co-op Bank Commancheros</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>


  <header>
    <h1>Welcome to Co-op Bank Commancheros</h1>
    <nav>

      <ul>
        <li><a href="#Home">Home</a></li>
        <li><a href="#About">About Us</a></li>
        <li><a href="#instruments">Instruments</a></li>
        <li><a href="#Join us">Join Us</a></li>
      </ul>
</nav>


      <button id="theme-button">Dark Mode</button>
  </header>

  <section id="Home" class="hero">
    <div class="hero-content">
      <h2>Welcome to the Co-op Bank Commancheros Website</h2>
      <p> Feel the rhythm and join our community of Commancheros music lovers!</p>
      <a href="#Join us" class="btn">Join Us</a>
    </div>
    <img src="https://th.bing.com/th/id/OIP.tOSAXtC9YNPAKluCOxRtVAAAAA?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Commancheros Band" class="hero-image">
  </section>

  <section id="About" class="about">
    <h2>About Us</h2>
    <p>Co-op Bank Commancheros is a steel pan group with one of the best vibes that people love. We are not just a band, we are a family that comes together to have a wonderful time, share memories and enjoy fun activities apart from performing on stage. We welcome each and every one of you to join us and be apart of our family.</p>
    <p>We are a group of passionate musicians who come together to create beautiful music and unforgettable experiences. Our mission is to spread joy and positivity through our performances, and we believe that music has the power to bring people together.</p>
    <p>Whether you're a seasoned musician or just starting out, we welcome you to join our community and be a part of our journey. We offer a variety of opportunities for musicians of all skill levels, from performing in our band to participating in workshops and events.</p>
  </section>

  <section id="instruments" class="instruments">
    <h2>Our Instruments</h2>
    <p class="intro"> Move your mouse over an instrument to learn more about it!</p>

    <div class="instrument-list">
      <div class="instrument" id="tenor">
        <img src="https://tse2.mm.bing.net/th/id/OIP.024rJHUv-H3CbYN2vLJHVwHaFj?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Tenor Pan">
        <div class="hover-info">
          <h3>Tenor Pan</h3>
          <p class="description">The Tenor Pan is the highest-pitched steel pan and is often the lead instrument in a steel band. It has a bright, melodic sound and is played with two sticks.</p>
        </div>
      </div>

      <div class="instrument" id="double-tenor">
        <img src="https://danosislandsounds.com/panshop/images/Dano's%20Pan%20Shop%20D-Tenor.jpg" alt="Double Tenor Pan">
        <div class="hover-info">
          <h3>Double Tenor Pan</h3>
          <p class="description">The Double Tenor Pan consists of two pans and is played by one musician. It has a rich, full sound and is often used for harmony and accompaniment.</p>
        </div>
      </div>
      <div class="instrument" id="guitar">
        <img src="https://i.ebayimg.com/images/g/H5QAAOSwrklVS9Gt/s-l400.jpg" alt="Guitar Pan">
        <div class="hover-info">
          <h3>Guitar Pan</h3>
          <p class="description">The Guitar Pan consists of two pans and is played by one musician. It has a warm, mellow sound and is often used for rhythm and accompaniment.</p>
        </div>
      </div>
      <div class="instrument" id="Cello">
        <img src="https://tse1.mm.bing.net/th/id/OIP.Tu7Mua1dbLf58fu3SG0aAgHaDy?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Cello">
        <div class="hover-info">
          <h3>Cello</h3>
          <p class="description">The Cello is a large, bowed string instrument that is often used in classical music. It has a rich, warm sound and is played with a bow.</p>
        </div>
      </div>
      <div class="instrument" id="bass">
        <img src="https://tse2.mm.bing.net/th/id/OIP.d8Cq8_nFO3VC80Kh06ghPwHaHk?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Bass Pan">
        <div class="hover-info">
          <h3>Bass Pan</h3>
          <p class="description">The Bass Pan is the lowest-pitched steel pan and provides the foundation for the steel band. It has a deep, resonant sound and is played with two sticks.</p>
        </div>
      </div>
      <div class="instrument" id="Quads">
        <img src="https://handpan-portal.de/wp-content/uploads/2022/03/Quadrophonic-Steel-Pan.webp" alt="Quads">
        <div class="hover-info">
          <h3>Quads</h3>
          <p class="description">The Quads consist of four pans and are played by one musician. They have a bright, melodic sound and are often used for harmony and accompaniment.</p>
        </div>
      </div>
    <div class="instrument" id="Double Seconds">
      <img src="https://user-assets.sharetribe.com/images/listing_images/images/5855277/big/img_2247.jpeg?1732037821" alt="Double Seconds">
      <div class="hover-info">
        <h3>Double Seconds</h3>
        <p class="description">The Double Seconds consist of two pans and are played by one musician. They have a bright, melodic sound and are often used for harmony and accompaniment.</p>
      </div>
    </div>
  </section>

  <section id="Join-us" class="join-us">
    <h2>Join Us</h2>
    <p>If you're interested in joining our band, please fill out the form below and we'll get back to you as soon as possible.</p>
    
    <form id="joinform" action="" method="post">

      <label for="name"> Full Name:</label>
      <input type="text" id="name" name="name" required placeholder="Please enter your name">

      <label for="email">Email Address:</label>
      <input type="email" id="email" name="email" required placeholder="Please enter your email">

      <label for="phone">Phone Number:</label>
      <input type="tel" id="phone" name="phone" required placeholder="Please enter your phone number">

      <label for="age">Age:</label>
      <input type="number" id="age" name="age" min="7" max="75" required placeholder="Please enter your age">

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

      <label for="experience"> Previous Experience:</label>
      <select id="experience" name="experience" required>
        <option value="">Select an option</option>
        <option value="beginner">Beginner</option>
        <option value="some-experience">Some Experience</option>
        <option value="experienced">Experienced</option>
      </select>

      <button type="submit">Submit Registration</button>
    </form>

  </section>

  <footer>
    <p>Co-op Bank Commancheros. All rights reserved.</p>
    <p> current time: <span id="clock"></span></p>
    <p id="greeting"></p>
  </footer>

<button id="back-to-top" title="Back to Top">↑</button>

  <script src="js/script.js"></script>
</body>
</html>