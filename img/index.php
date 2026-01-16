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

  <div class="main-banner wow fadeIn" id="top" data-wow-duration="1s" data-wow-delay="0.5s">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-6 align-self-center">
              <div class="left-content show-up header-text wow fadeInLeft" data-wow-duration="1s" data-wow-delay="1s">
                <div class="row">
                  <div class="col-lg-12">
                    <h6>Welcome to PrimeMediaFlow</h6>
                    <h2>We Boost Your Website Traffic</h2>
                    <p>At PrimeMediaFlow, we're dedicated to helping your business grow by expertly managing your presence across multiple digital platforms. We specialize in creating and enhancing your brand's footprint on social media, ensuring that your business not only thrives online but stands out in the crowded digital marketplace. Let us take your online presence to the next level.</p>
                  </div>
                  <div class="col-lg-12">
                    <div class="border-first-button scroll-to-section">
                      <a href="#contact">Inquire Us</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="right-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                <img src="assets/images/SEO.jpg" alt="">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="about" class="about section">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-6">
              <div class="about-left-image  wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.5s">
                <img src="assets/images/About-Us.jpg" alt="">
              </div>
            </div>
            <div class="col-lg-6 align-self-center  wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
              <div class="about-right-content">
                <div class="section-heading">
                  <h6>About Us</h6>
                  <h4>Who is <em>PrimeMediaFlow</em></h4>
                  <div class="line-dec"></div>
                </div>
                <p>PrimeMediaFlow was founded in 2023 with a clear vision: to provide exceptional services to businesses. We recognized an opportunity to support and empower entrepreneurs, helping them navigate the digital landscape and grow their brands. Our journey began with a commitment to revolutionize the way businesses in India connect with their audiences, and this passion has shaped who we are today. By consistently delivering results and fostering growth, we've established ourselves as a trusted partner in the digital marketing space.</p>
                <!-- <div class="row">
                  <div class="col-lg-4 col-sm-4">
                    <div class="skill-item first-skill-item wow fadeIn" data-wow-duration="1s" data-wow-delay="0s">
                      <div class="progress" data-percentage="90">
                        <span class="progress-left">
                          <span class="progress-bar"></span>
                        </span>
                        <span class="progress-right">
                          <span class="progress-bar"></span>
                        </span>
                        <div class="progress-value">
                          <div>
                            90%<br>
                            <span>Coding</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-4">
                    <div class="skill-item second-skill-item wow fadeIn" data-wow-duration="1s" data-wow-delay="0s">
                      <div class="progress" data-percentage="80">
                        <span class="progress-left">
                          <span class="progress-bar"></span>
                        </span>
                        <span class="progress-right">
                          <span class="progress-bar"></span>
                        </span>
                        <div class="progress-value">
                          <div>
                            80%<br>
                            <span>Photoshop</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-sm-4">
                    <div class="skill-item third-skill-item wow fadeIn" data-wow-duration="1s" data-wow-delay="0s">
                      <div class="progress" data-percentage="80">
                        <span class="progress-left">
                          <span class="progress-bar"></span>
                        </span>
                        <span class="progress-right">
                          <span class="progress-bar"></span>
                        </span>
                        <div class="progress-value">
                          <div>
                            80%<br>
                            <span>Animation</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>  -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>
  <br>

  <div id="why-choose-us" class="why-choose-us section">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-6 align-self-center wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.5s">
              <div class="why-choose-content">
                <div class="section-heading">
                  <h6>Why Choose Us</h6>
                  <h4>Expertise Across <em>Platforms</em></h4>
                  <div class="line-dec"></div>
                </div>
                <p>Our team has extensive experience in managing and optimizing social media and digital marketing strategies across all major platforms. We understand that every business is unique, which is why we create customized strategies to meet your specific goals and target audience. We focus on delivering measurable results that contribute to your business's growth and success. From content creation to platform management, we handle every aspect of your digital presence, allowing you to focus on what you do best.</p>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="why-choose-image wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
                <img src="assets/images/Why-Us.jpg" alt="Why Choose Us">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  

  <div id="services" class="services section">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading  wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.5s">
            <h6>Our Services</h6>
            <h4>What Our Agency <em>Provides</em></h4>
            <div class="line-dec"></div>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="naccs">
            <div class="grid">
              <div class="row">
                <div class="col-lg-12">
                  <div class="menu">
                    <div class="first-thumb active">
                      <div class="thumb" style="border: 1px solid #b6ecf0;">
                        <span class="icon"><img src="assets/images/seo-logo.png" alt=""></span>
                        SEO
                      </div>
                    </div>
                    <div>
                      <div class="thumb" style="border: 1px solid #b6ecf0;">                 
                        <span class="icon"><img src="assets/images/smm-logo.jpg" alt=""></span>
                        SMM
                      </div>
                    </div>
                    <div>
                      <div class="thumb" style="border: 1px solid #b6ecf0;">                 
                        <span class="icon"><img src="assets/images/smo-logo.jpg" alt=""></span>
                        SMO
                      </div>
                    </div>
                    <div>
                      <div class="thumb" style="border: 1px solid #b6ecf0;">                 
                        <span class="icon"><img src="assets/images/sem-logo.jpg" alt=""></span>
                        SEM
                      </div>
                    </div>
                    <div class="last-thumb">
                      <div class="thumb" style="border: 1px solid #b6ecf0;">                 
                        <span class="icon"><img src="assets/images/ppc-logo.jpg" alt=""></span>
                        PPC
                      </div>
                    </div>
                  </div>
                </div> 
                <div class="col-lg-12">
                  <ul class="nacc">
                    <li class="active">
                      <div>
                      <div class="thumb">
  <div class="row">
    <div class="col-lg-6 align-self-center">
      <div class="left-text">
        <h4>SEO Services</h4>
        <p>Boost your website's visibility with our expert SEO strategies. We optimize your site to rank higher and attract organic traffic.</p>
        <div class="ticks-list">
          <span><i class="fa fa-check"></i> On-Page SEO</span> 
          <span><i class="fa fa-check"></i> Keyword Research</span>
          <span><i class="fa fa-check"></i> Technical Audits</span>
          <span><i class="fa fa-check"></i> Backlink Building</span> 
          <span><i class="fa fa-check"></i> Content Optimization</span> 
          <span><i class="fa fa-check"></i> Local SEO</span>
        </div>
        <p>Stay ahead with tailored SEO solutions for ongoing success.</p>
      </div>
    </div>
    <div class="col-lg-6 align-self-center">
      <div class="right-image">
        <img src="assets/images/Comprehensive SEO Services.jpg" alt="SEO Services">
      </div>
    </div>
  </div>
</div>

                        
                        
                      </div>
                    </li>
                    <li>
                      <div>
                      <div class="thumb">
  <div class="row">
    <div class="col-lg-6 align-self-center">
      <div class="left-text">
        <h4>Social Media Marketing (SMM)</h4>
        <p>We develop data-driven strategies to connect with your audience on platforms like Facebook, Instagram, LinkedIn, and Twitter.</p>
        <div class="ticks-list">
          <span><i class="fa fa-check"></i> Strategy Development</span>
          <span><i class="fa fa-check"></i> Content Creation</span>
          <span><i class="fa fa-check"></i> Paid Advertising</span>
          <span><i class="fa fa-check"></i> Community Management</span>
          <span><i class="fa fa-check"></i> Analytics & Reporting</span>
          <span><i class="fa fa-check"></i> Influencer Marketing</span>
        </div>
        <p>From content to campaigns, we manage your social media for top brand visibility.</p>
      </div>
    </div>
    <div class="col-lg-6 align-self-center">
      <div class="right-image">
        <img src="assets/images/smm-services.jpg" alt="SMM Services">
      </div>
    </div>
  </div>
</div>

                        
                      </div>
                    </li>
                    <li>
                      <div>
                      <div class="thumb">
  <div class="row">
    <div class="col-lg-6 align-self-center">
      <div class="left-text">
        <h4>SMO Services & Optimization</h4>
        <p>We optimize your social media profiles to increase visibility, engagement, and brand awareness across platforms.</p>
        <div class="ticks-list">
          <span><i class="fa fa-check"></i> Profile Optimization</span>
          <span><i class="fa fa-check"></i> Social Media Strategy</span>
          <span><i class="fa fa-check"></i> Content Curation</span>
          <span><i class="fa fa-check"></i> Engagement Boosting</span>
          <span><i class="fa fa-check"></i> Analytics & Reporting</span>
          <span><i class="fa fa-check"></i> Cross-Platform Integration</span>
        </div>
        <p>Our SMO services help your brand reach more people and drive engagement through optimized social media strategies.</p>
      </div>
    </div>
    <div class="col-lg-6 align-self-center">
      <div class="right-image">
        <img src="assets/images/smo-services-image.png" alt="SMO Services">
      </div>
    </div>
  </div>
</div>

                        
                      </div>
                    </li>
                    <li>
                      <div>
                      <div class="thumb">
  <div class="row">
    <div class="col-lg-6 align-self-center">
      <div class="left-text">
        <h4>Search Engine Marketing (SEM)</h4>
        <p>Increase your brand’s visibility and drive targeted traffic with our tailored SEM services. We create data-driven ad campaigns that generate leads and maximize ROI.</p>
        <div class="ticks-list">
          <span><i class="fa fa-check"></i> Campaign Strategy & Setup</span> 
          <span><i class="fa fa-check"></i> PPC Management</span> 
          <span><i class="fa fa-check"></i> Keyword Targeting</span>
          <span><i class="fa fa-check"></i> Ad Copy Optimization</span>
          <span><i class="fa fa-check"></i> Performance Tracking</span>
          <span><i class="fa fa-check"></i> Budget Optimization</span>
        </div>
        <p>Our SEM services help your business capture more leads and grow through efficient, targeted ad campaigns on platforms like Google and Bing.</p>
      </div>
    </div>
    <div class="col-lg-6 align-self-center">
      <div class="right-image">
        <img src="assets/images/sem-services-image.png" alt="SEM Services">
      </div>
    </div>
  </div>
</div>

                        
                      </div>
                    </li>
                    <li>
                      <div>
                      <div class="thumb">
  <div class="row">
    <div class="col-lg-6 align-self-center">
      <div class="left-text">
        <h4>Pay-Per-Click (PPC) Advertising</h4>
        <p>We run targeted campaigns on Google, Bing, and social media, optimizing your marketing spend for maximum ROI.</p>
        <div class="ticks-list">
          <span><i class="fa fa-check"></i> Keyword Strategy</span> 
          <span><i class="fa fa-check"></i> Google & Bing Ads Management</span> 
          <span><i class="fa fa-check"></i> Remarketing Campaigns</span>
          <span><i class="fa fa-check"></i> A/B Testing</span>
          <span><i class="fa fa-check"></i> Conversion Optimization</span>
          <span><i class="fa fa-check"></i> Analytics & Reporting</span>
        </div>
        <p>Our PPC services drive immediate traffic, generating leads and boosting sales with measurable results.</p>
      </div>
    </div>
    <div class="col-lg-6 align-self-center">
      <div class="right-image">
        <img src="assets/images/ppc-services-image.png" alt="PPC Services">
      </div>
    </div>
  </div>
</div>

                        
                      </div>
                    </li>
                  </ul>
                </div>          
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="portfolio" class="our-portfolio section">
    <div class="container">
      <div class="row">
        <div class="col-lg-5">
          <div class="section-heading wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.3s">
            <h6>Our Portofolio</h6>
            <h4>See Our Recent <em>Clients</em></h4>
            <div class="line-dec"></div>
          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid wow fadeIn" data-wow-duration="1s" data-wow-delay="0.7s">
      <div class="row">
        <div class="col-lg-12">
          <div class="loop owl-carousel">
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Naadbramha-idli.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Naadbramha Idli</h4>
                  <span>SEO</span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Hardward-infotech-solution.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Hardward Infotech Solutions</h4>
                  <span></span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Servit.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Servit</h4>
                  <span>Marketing</span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Omraj-24-associates.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>OmRaj 24 associates</h4>
                  <span>SMM</span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Bend-the-trend.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Bend The Trend</h4>
                  <span>Marketing</span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Samrt-tech-Services.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Smart Tech Servises</h4>
                  <span>SMM</span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Skills-Studio.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Skills Stodio</h4>
                  <span>Web Devlopment</span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Kaivalya-classes.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Kaivalya Classes</h4>
                  <span>SMM</span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Twinkle-twist.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Twinkle Twist</h4>
                  <span>Marketing</span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Classis-Computer-services.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Classis Computer Services</h4>
                  <span></span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Puneri-Painter.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Puneri Painter</h4>
                  <span>SMM</span>
                </div>
              </div>
              </a>  
            </div>
            <div class="item">
              <a href="#">
                <div class="portfolio-item">
                <div class="thumb">
                  <img src="assets/images/Omraj-24-associates.jpeg" alt="">
                </div>
                <div class="down-content">
                  <h4>Rathore Brand - Deep Sagar </h4>
                  <span></span>
                </div>
              </div>
              </a>  
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- <div id="blog" class="blog">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4  wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.3s">
          <div class="section-heading">
            <h6>Recent News</h6>
            <h4>Check Our Blog <em>Posts</em></h4>
            <div class="line-dec"></div>
          </div>
        </div>
        <div class="col-lg-6 show-up wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
          <div class="blog-post">
            <div class="thumb">
              <a href="#"><img src="assets/images/blog-post-01.jpg" alt=""></a>
            </div>
            <div class="down-content">
              <span class="category">SEO Analysis</span>
              <span class="date">03 August 2021</span>
              <a href="#"><h4>Lorem Ipsum Dolor Sit Amet, Consectetur Adelore
                Eiusmod Tempor Incididunt</h4></a>
              <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed doers itii eiumod deis tempor incididunt ut labore.</p>
              <span class="author"><img src="assets/images/author-post.jpg" alt="">By: Andrea Mentuzi</span>
              <div class="border-first-button"><a href="#">Discover More</a></div>
            </div>
          </div>
        </div>
        <div class="col-lg-6 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.3s">
          <div class="blog-posts">
            <div class="row">
              <div class="col-lg-12">
                <div class="post-item">
                  <div class="thumb">
                    <a href="#"><img src="assets/images/blog-post-02.jpg" alt=""></a>
                  </div>
                  <div class="right-content">
                    <span class="category">SEO Analysis</span>
                    <span class="date">24 September 2021</span>
                    <a href="#"><h4>Lorem Ipsum Dolor Sit Amei Eiusmod Tempor</h4></a>
                    <p>Lorem ipsum dolor sit amet, cocteturi adipiscing eliterski.</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="post-item">
                  <div class="thumb">
                    <a href="#"><img src="assets/images/blog-post-03.jpg" alt=""></a>
                  </div>
                  <div class="right-content">
                    <span class="category">SEO Analysis</span>
                    <span class="date">24 September 2021</span>
                    <a href="#"><h4>Lorem Ipsum Dolor Sit Amei Eiusmod Tempor</h4></a>
                    <p>Lorem ipsum dolor sit amet, cocteturi adipiscing eliterski.</p>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="post-item last-post-item">
                  <div class="thumb">
                    <a href="#"><img src="assets/images/blog-post-04.jpg" alt=""></a>
                  </div>
                  <div class="right-content">
                    <span class="category">SEO Analysis</span>
                    <span class="date">24 September 2021</span>
                    <a href="#"><h4>Lorem Ipsum Dolor Sit Amei Eiusmod Tempor</h4></a>
                    <p>Lorem ipsum dolor sit amet, cocteturi adipiscing eliterski.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>   -->


  <!-- <form id="contact" action="send_mail.php" method="post"> -->


  

  <div id="contact" class="contact-us section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3">
                <div class="section-heading wow fadeIn" data-wow-duration="1s" data-wow-delay="0.5s">
                    <h6>Contact Us</h6>
                    <h4>Get In Touch With Us <em>Now</em></h4>
                    <div class="line-dec"></div>
                </div>
            </div>
            <div class="col-lg-12 wow fadeInUp" data-wow-duration="0.5s" data-wow-delay="0.25s">
                <form id="contact" action="" method="post">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="contact-dec">
                                <img src="assets/images/contact-dec-v3.png" alt="">
                            </div>
                        </div>
                        <div class="col-lg-5">
    <div id="map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15133.789379649314!2d73.81084871994436!3d18.50867613301354!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bfb9600423ed%3A0x23e0efbe250a7a0c!2sSalokha%20Apartment%2C%20Paud%20Rd%2C%20Gururaj%20Society%2C%20Kothrud%2C%20Pune%2C%20Maharashtra%20411038!5e0!3m2!1sen!2sin!4v1725264975960!5m2!1sen!2sin" width="100%" height="636px" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>

                        <div class="col-lg-7">
                            <div class="fill-form">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="info-post">
                                        <div class="icon">
    <img src="assets/images/phone-icon.png" alt="">
    <a href="https://wa.me/917517357000" target="_blank">+91 7517357000</a>
</div>

                                            
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="info-post">
                                        <div class="icon">
    <img src="assets/images/email-icon.png" alt="">
    <a href="mailto:rajpnaik3@gmail.com">rajpnaik3@gmail.com</a>
</div>

                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="info-post">
                                        <div class="icon">
    <img src="assets/images/location-icon.png" alt="">
    <a href="https://www.google.com/maps/place/Salokha+Apartment,+Paud+Rd,+Gururaj+Society,+Kothrud,+Pune,+Maharashtra+411038/@18.5086761,73.8108487,15z/data=!4m16!1m9!3m8!1s0x3bc2bfb9600423ed:0x23e0efbe250a7a0c!2sSalokha+Apartment,+Paud+Rd,+Gururaj+Society,+Kothrud,+Pune,+Maharashtra+411038!3b1!8m2!3d18.5085486!4d73.8110049!10e5!16s%2Fg%2F12hmw5srq!3m5!1s0x3bc2bfb9600423ed:0x23e0efbe250a7a0c!8m2!3d18.5085486!4d73.8110049!16s%2Fg%2F12hmw5srq?entry=ttu&g_ep=EgoyMDI0MDgyOC4wIKXMDSoASAFQAw%3D%3D" target="_blank">Salokha Apartment</a>
</div>

                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <fieldset>
                                            <input type="text" name="name" id="name" placeholder="Name" autocomplete="on" required>
                                        </fieldset>
                                        <fieldset>
                                            <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your Email" required="">
                                        </fieldset>
                                        <fieldset>
                                            <input type="text" name="subject" id="subject" placeholder="Subject" autocomplete="on">
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-6">
                                        <fieldset>
                                            <textarea name="message" class="form-control" id="message" placeholder="Message" required=""></textarea>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-12">
                                        <fieldset>
                                            <button type="submit" id="form-submit" class="main-button">Send Message Now</button>
                                        </fieldset>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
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