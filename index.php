<?php

session_start();
include('server/connection.php');
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paper Trade</title>
    <link rel="stylesheet" href="index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    
    <section class = "header">
        <nav>
            <a href ="index.php"><img src="IMAGES/Paper_Trade-removebg-preview (1).png"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="index.php">HOME</a></li>
                    <li><a href="campus_shelf.php">CAMPUS SHELF</a></li>
                    <?php if (isset($_SESSION['logged_in'])): ?>
                        <li><a href="barter_buddy.php">BARTER BUDDY</a></li>
                        <li><a href="acc.php">MY ACC</a></li>
                        <li><a href="my_library.php">MY LIBRARY</a></li>
                    <?php endif; ?>

                    <?php if (!isset($_SESSION['logged_in'])): ?>
                        <a href="signup.php" class="hero-btn">SIGN UP</a>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['logged_in'])): ?>
                        <a href="logout.php" class="hero-btn">Logout</a>
                    <?php endif; ?>

                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <div class="text-box">
            <h1>About Us</h1>
            <p>Welcome to Paper Trade, your one-stop destination for all things paper at an affordable price!</p>
        <p>Our platform was created to empower university students to buy, sell, and trade textbooks with one another. Built by students, for students, our platform offers secure payments, a barter option, and private messaging-so you can exchange books without sharing personal information or paying high fees. Whether you're clearing your shelf or preparing for a new semester, we make textbook trading simple, safe, and smart.</p>
        <p>Ready? Explore our wide range of products and find the perfect paper for your needs.</p>
        </div>
    </section>

    
<!-----JavaScript for the menu toggle------->
<script>
    var navLinks = document.getElementById("navLinks");

    function showMenu() {
        navLinks.style.right = "0";
    }

    function hideMenu() {
        navLinks.style.right = "-200px";
    }

</script>


<!-----stats------>
<section class="trader-stats" id="stats">
    <h1>Trader Stats</h1>
    <p>Join our growing community and start trading the smarter way.</p>  

    <div class="row">
        <div class="stat-column">
            <span class="number" data-target="75000">0</span>
            <p>USERS</p>
        </div>
        <div class="stat-column">
            <span class="number" data-target="100000">0</span>
            <p>BOOKS SOLD</p>
        </div>
        <div class="stat-column">
            <span class="number" data-target="50">0</span>
            <p>INSTITUTIONS</p>
        </div>
    </div>
</section>

<section class="user-manuel">
    <h2>How Paper Trade Works</h2>
    <p class="subtitle">Our platform makes textbook exchange simple, safe and affordable. Follow these easy steps to get started.</p>

    <div class="steps">
      <div class="step-card">
        <div class="step-number">1</div>
        <h3>List Your Books</h3>
        <p>Upload the textbooks you no longer need. Add details about condition and course.</p>
      </div>
      <div class="step-card">
        <div class="step-number">2</div>
        <h3>Make Connections</h3>
        <p>Browse for books you need or wait for interested students to contact you.</p>
      </div>
      <div class="step-card">
        <div class="step-number">3</div>
        <h3>Exchange Safely</h3>
        <p>Our courier service handles pickup and delivery, so you never need to meet strangers.</p>
      </div>
    </div>

    <button class="start-btn">Start Trading Books <span class="arrow">&#x25BC;</span></button>
</section>


<!-----Javascript stat counter------->
    <script>
  function animateCount(el, target) {
        const duration = 2000;
        const startTime = performance.now();
    
        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const value = Math.floor(progress * target);
    
            if (target >= 1000) {
                el.innerText = `${Math.floor(value / 1000)}K+`;
            } else {
                el.innerText = `${value}+`;
            }
    
            if (progress < 1) {
                requestAnimationFrame(update);
            }
        }
    
        requestAnimationFrame(update);
    }
    
    function handleScrollAnimation() {
        const statsSection = document.getElementById('stats');
        const numbers = document.querySelectorAll('.number');
    
        let hasAnimated = false;
    
        function onScroll() {
            const sectionTop = statsSection.getBoundingClientRect().top;
            const sectionBottom = statsSection.getBoundingClientRect().bottom;
            const windowHeight = window.innerHeight;
    
            if (sectionTop < windowHeight && sectionBottom > 0 && !hasAnimated) {
                numbers.forEach((el) => {
                    const target = parseInt(el.getAttribute('data-target'));
                    animateCount(el, target);
                });
                hasAnimated = true;
                window.removeEventListener('scroll', onScroll);
            }
        }
    
        window.addEventListener('scroll', onScroll);
    }
    
    handleScrollAnimation();

    </script>

    

<!---------Faculty section-------->
    <section>
        <h2>Explore our Faculties</h2>

<div class="faculties-container">
  <div class="row">
    <div class="faculty-box">HUMANITIES</div>
    <div class="faculty-box">HEALTH SCIENCE</div>
    <div class="faculty-box">ENGINEERING & THE BUILT ENVIRONMENT</div>
  </div>
  <div class="row">
    <div class="faculty-box">LAW</div>
    <div class="faculty-box">COMMERCE</div>
    <div class="faculty-box">SCIENCE</div>
    <div class="faculty-box">EDUCATION</div>
  </div>
</div>
    </section>

<!-------Javacript faculty boxes interactivity------>
    <script>
    const facultyBoxes = document.querySelectorAll('.faculty-box');

facultyBoxes.forEach(box => {
  box.addEventListener('click', () => {
    // Toggle the class to make it expand on click
    box.classList.toggle('active');
  });
});
    </script>
</section>


<div class="text-block">
    <h1>Ready to Save on Textbooks?</h1>
    <p>Thousands of students are already trading textbooks the easy, secure way—why not join them?</p>
    <a href="campus_shelf.php" class="hero-btn">Browse Campus Shelf</a>
    <a href="barter-b.php" class="hero-btn">Try Barter Buddy</a>
</div>

<footer class="site-footer">
    <p>Connect with us on social media:</p>
    <div class="social-icons"> 
        <i class="fa fa-instagram" aria-hidden="true"></i>
        <i class="fa fa-facebook" aria-hidden="true"></i>
        <i class="fa fa-twitter" aria-hidden="true"></i>
        <i class="fa fa-linkedin" aria-hidden="true"></i>
    </div>
      <a href="https://www.facebook.com" target="_blank">Facebook</a>
      <a href="https://www.twitter.com" target="_blank">Twitter</a>
      <a href="https://www.instagram.com" target="_blank">Instagram</a>
      <a href="https://www.linkedin.com" target="_blank">LinkedIn</a>
    </div>
    <p>&copy; 2025 Textbook Trading. All rights reserved.</p>
</footer>
</body>
</html>