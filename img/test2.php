<?php
// Include the database connection file
include('db_connection.php');

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    // Insert form data into the database
    $sql = "INSERT INTO contact_responses (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    // Close the database connection
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="Rajvardhan Naik" content="">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>PrimeMediaFlow</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-digimedia-v3.css">
    <link rel="stylesheet" href="assets/css/animated.css">
    <link rel="stylesheet" href="assets/css/owl.css">

  </head>

  

<body>
  <style>
    .heading-container {
    text-align: center; /* Centers the heading */
    margin-bottom: 20px; /* Adds some space below the heading */
}

.heading-container h1 {
    font-size: 2.5em;
    font-weight: bold;
}

.about-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
    margin: 20px;
    background-color: #f8f9fa; /* Optional background color */
    border-radius: 8px; /* Optional rounded corners */
}

.text-content {
    width: 60%;
    padding-right: 20px;
}

.image-content {
    width: 35%;
}

.image-content img {
    width: 100%;
    border-radius: 8px; /* Adds a slight border radius for aesthetics */
}

p {
    font-size: 1.1em;
    line-height: 1.6;
    color: #333;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .about-section {
        flex-direction: column;
        text-align: center;
    }

    .text-content, .image-content {
        width: 100%;
        padding: 0;
    }

    .image-content img {
        margin-top: 20px;
    }
}

.team-section {
    text-align: center;
    padding: 40px 20px;
}

.team-section h2 {
    font-size: 2.5em;
    margin-bottom: 40px;
}

.team-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 20px;
}

.team-member {
    flex: 1 1 calc(25% - 20px); /* Reduced size, now fits 4 cards per row on larger screens */
    max-width: calc(25% - 20px); /* Reduced max width */
    padding: 15px; /* Reduced padding */
    background-color: #f9f9f9;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.team-member img {
    max-width: 80%; /* Slightly smaller images */
    height: auto;
    border-radius: 50%;
    margin-bottom: 10px;
}

.team-member h3 {
    font-size: 1.2em; /* Reduced font size */
    margin-bottom: 10px;
}

.team-member p {
    font-size: 0.9em; /* Reduced font size */
    color: #666;
}

/* For smaller screens (mobile) */
@media (max-width: 768px) {
    .team-container {
        flex-direction: column;
        align-items: center;
    }

    .team-member {
        max-width: 100%;
    }

    .team-section h2 {
        font-size: 2em;
    }
}

/* For larger screens (desktop) */
@media (min-width: 992px) {
    .team-container {
        justify-content: center;
    }

    .team-member {
        flex: 1 1 calc(33.33% - 40px); /* Still fits 3 cards per row, but smaller */
        max-width: calc(33.33% - 40px);
    }
}

</style>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- Pre-header Starts -->
  <div class="pre-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-sm-8 col-7">
          <ul class="info">
            <li><a href="mailto:rajpnaik3@gmail.com"><i class="fa fa-envelope"></i>rajpnaik3@gmail.com</a></li>
            <li><a href="https://wa.me/917517357000"><i class="fa fa-phone"></i>7517357000</a></li>
          </ul>
        </div>
        <div class="col-lg-4 col-sm-4 col-5">
    <ul class="social-media">
        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
        <li><a href="#"><i class="fa fa-instagram"></i></a></li>
        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
    </ul>
</div>

      </div>
    </div>
  </div>
  <!-- Pre-header End -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky wow slideInDown" data-wow-duration="0.75s" data-wow-delay="0s">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="index.php" class="logo">
              <img src="assets/images/PMF-logo.jpg" alt="" >
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li class="scroll-to-section"><a href="#top" class="active">Home</a></li>
              <li class="scroll-to-section"><a href="#about">About</a></li>
              <li class="scroll-to-section"><a href="#services">Services</a></li>
              <li class="scroll-to-section"><a href="#portfolio">Projects</a></li>
              <li class="scroll-to-section"><a href="#blog">Blog</a></li>
              <li class="scroll-to-section"><a href="#contact">Contact</a></li> 
              <li class="scroll-to-section"><div class="border-first-button"><a href="#contact">Iquire Us</a></div></li> 
            </ul>        
            <a class='menu-trigger'>
                <span>Menu</span>
            </a>
            <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->
   <br>
   <br>
   <br>
   <br>
   <br>
   
   <!-- <br> -->

  
    <!-- About Us Section -->
    <div class="heading-container">
    <h1>About PrimeMediaFlow</h1>
</div>

<div class="about-section">
    <div class="text-content">
        
        <p>
            In 2023, while I was in the middle of my MBA, I began an internship that would change my life. During this time, I had the privilege of meeting Nitin Kale, a mentor who shared my vision. Together, we recognized a significant gap in the market: many students struggled to secure internships simply because they lacked experience. We saw this as an opportunity to make a difference.<br><br>

            We decided to take a chance on these "misfits" — talented individuals whom others had overlooked. By investing in them, nurturing their skills, and providing them with real-world experience, we helped them grow into their best selves. This journey led to the creation of PrimeMediaFlow, a company born from the belief that everyone has the potential to become their prime self when given the right opportunities.<br><br>

            At PrimeMediaFlow, our mission is clear: to improve students' skills, support clients in growing their businesses, and, in turn, help both succeed. PrimeMediaFlow is not just a name; it represents my commitment to excellence and the belief that with the right guidance and opportunities, everyone can achieve greatness.
        </p>
    </div>
    <div class="image-content">
        <img src="assets/images/Founder.jpeg" alt="PrimeMediaFlow">
    </div>
</div>


<div class="team-section">
    <h2>Meet Our Team</h2>
    <div class="team-container">
        <!-- Staff -->
        <div class="team-member">
            <img src="assets/images/Technical Head.jpeg" alt="Pratikraj Pawar">
            <h3>Pratikraj Pawar</h3>
            <p>Technical Head, IIT Guwahati</p>
        </div>
        <div class="team-member">
            <img src="assets/images/lalit.jpeg" alt="Lalit Badgujar">
            <h3>Lalit Badgujar</h3>
            <p>Social Media Specialist</p>
        </div>
        <!-- Developer Team -->
        <div class="team-member">
            <img src="assets/images/priyanka.jpeg" alt="Priyanka Khnadagale">
            <h3>Priyanka Khandagale</h3>
            <p>Web Development Head</p>
        </div>
        <div class="team-member">
            <img src="assets/images/lalit.jpeg" alt="Shivratna Dhoble">
            <h3>Shivratna Dhoble</h3>
            <p>Jr. Web Developer</p>
        </div>
        <div class="team-member">
            <img src="assets/images/lalit.jpeg" alt="Prithaviraj Hake">
            <h3>Prithaviraj Hake</h3>
            <p>Facebook Ads Specialist</p>
        </div>
    </div>
</div>

  <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <p>Copyright © 2022 DigiMedia Co., Ltd. All Rights Reserved. 
          <br>Design: <a href="https://templatemo.com" target="_parent" title="free css templates">TemplateMo</a></p>
        </div>
      </div>
    </div>
  </footer>


  <!-- Scripts -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/animation.js"></script>
  <script src="assets/js/imagesloaded.js"></script>
  <script src="assets/js/custom.js"></script>

</body>
</html>