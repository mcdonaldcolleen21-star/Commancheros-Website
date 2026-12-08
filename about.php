<?php
include "includes/auth.php";

require_login();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About us | Co-op Bank Commancheros</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/script.js" defer></script>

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
        <a class="active" href="about.html">About Us</a>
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
        <p class="eyebrow">About Us</p>
        <h1>About <span>Commancheros</span></h1>
        <p> music, culture, community and the joy of playing together</p>
    </section>

    <section class=" about-layout section">
        <div class="about-image">
            <img src="https://th.bing.com/th/id/OIP.tOSAXtC9YNPAKluCOxRtVAAAAA?pid=ImgDet&rs=1" alt="Commancheros Band">
        </div>

        <div class="about-copy">
            <p class="eyebrow"> Who We Are</p>
            <h2> A band with a shared passion for music and community</h2>

            <p>Co-op Bank Commancheros is a steel pan group with one of the best vibes that people love. We are not just a band, we are a family that comes together to have a wonderful time, share memories and enjoy fun activities apart from performing on stage. We welcome each and every one of you to join us and be apart of our family.</p>
            <p>We are a group of passionate musicians who come together to create beautiful music and unforgettable experiences. Our mission is to spread joy and positivity through our performances, and we believe that music has the power to bring people together.</p>
            <p>Whether you're a seasoned musician or just starting out, we welcome you to join our community and be a part of our journey. We offer a variety of opportunities for musicians of all skill levels, from performing in our band to participating in workshops and events.</p>     
        </div>
    </section>

    <section class="section vaues-section">

        <div class="section-heading">
            <p class="eyebrow">What to Expect</p>
            <h2> Come and Experience the Joy</h2>
        </div>

        <div class="value grid">

            <article class="value-card">
                <span class="value-icon">🎶</span>
                <h3> Learning</h3>
                <p>We offer a variety of learning opportunities for musicians of all skill levels, from beginners to experienced players. Our workshops and events are designed to help you improve your skills and learn new techniques.</p>   
            </article>

            <article class="value-card">
                <span class="value-icon">🤝</span>
                <h3> Community</h3>
                <p>We are a community of musicians who share a passion for music and a love of performing. We welcome musicians of all backgrounds and skill levels to join us and be a part of our family.</p>
            </article>

            <article class="value-card">
                <span class="value-icon">🎉</span>
                <h3> Fun</h3>
                <p>We believe that music should be fun and enjoyable for everyone. We strive to create a positive and supportive environment where musicians can have fun, make new friends, and enjoy the joy of playing together.</p>
            </article>

            <article class="value-card">
                <span class="value-icon">🌟</span>
                <h3> Performance</h3>
                <p>We perform at a variety of events and venues.</p>
            </article>

            <article class="value-card">
                <span class="value-icon">🎵</span>
                <h3> Teamwork</h3>
                <p>We believe in the power of collaboration and work together to create something greater than the sum of its parts. Our team spirit is reflected in every performance and practice session.</p>
            </article>
        </div>

    </section>

    <section class="join-banner">
        <div>
            <p class="eyebrow">Ready to Join?</p>
            <h2>Become a part of our musical family</h2>
            <p>We welcome musicians of all skill levels to join us and be a part of our journey. Whether you're a seasoned musician or just starting out, we have a place for you in our community.</p>
        </div>
        <a class="button button-white" href="join.html">Go to Registration</a>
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





