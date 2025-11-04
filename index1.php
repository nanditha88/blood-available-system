<?php
?>
<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
 
 
    <!-- website font  -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
        integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
 
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/swiper.min.css">
    <link rel="stylesheet" type="text/css" href="css/animate.css" />
    <link rel="stylesheet" type="text/css" href="css/style.css" />
 
    <title>Blood Bank</title>
</head>
 
<body>
 
 
    <!-- Navbar 2 Start -->
    <section id="Nav2">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <a class="navbar-brand" href="index.html"><img src="logo.png" width="140" height="auto" alt="Logo"></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
    
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link selected" href="login.php">login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="doner.php">Donors</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="search.php">Search</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="read.php">Blood bank Availability</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact-us.html">Contact Us</a>
                    </li>
                </ul>
            </div>
        </nav>
    </section>
    <!-- Navbar 2 End -->
 <!-- Sub Header Start -->
 <section id="sub-header">
    <div class="container">
                </div>
</section>
<!-- Sub Header End -->
   

     

    <!-- Guide start -->
    <section id="Guide">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="box text-center">
                    <h2>New to Blood Donation?</h2>
                    <p style="color: black;">Discover the facts about blood donation myths and find out how you can make a difference for patients in need.</p>
                    <h2>Get Your Guide.</h2>
                    <button type="submit" onclick="window.location.href = 'imgs/guide.pdf'">DOWNLOAD NOW</button>
                </div>
            </div>
        </div>
    </div>
</section>
<br><br>

    
    
    <section id="testimonials" style="background-color: #f8f9fa; padding: 50px 0;">
        <div class="container">
            <h2 class="text-center mb-5" style="color: darkred;">What our Donors Say</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="testimonial text-center p-4 bg-white shadow-sm rounded" style="border-bottom: 2px solid darkred;">
                        <h3 class="mb-4">Jason Bourne</h3>
                        <p class="testimonial-text mb-0">"I've been donating blood for years, and it's incredibly rewarding to know that I'm making a difference in someone's life."</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial text-center p-4 bg-white shadow-sm rounded" style="border-bottom: 2px solid darkred;">
                        <h3 class="mb-4">Ethan Hunt</h3>
                        <p class="testimonial-text mb-0">"After learning about the importance of blood donation, I started donating regularly. It's a small act that can have a big impact."</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial text-center p-4 bg-white shadow-sm rounded" style="border-bottom: 2px solid darkred;">
                        <h3 class="mb-4">James Bond</h3>
                        <p class="testimonial-text mb-0">"Donating blood is not just about giving, it's also about receiving a sense of fulfillment knowing that you're helping others in need."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

     <!-- Header Start -->
     <section id="header">
        <div class="container">
            <!-- <h1>We are seeking for a better community health.</h1>
            <h4>Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora repellat inventore nemo repudiandae
                ipsum quos.</h4>
            <button class="btn more" onclick= "window.location.href = 'About-us.html';">More</button> -->
        </div>
    </section>
    <!-- Header End -->
    
 
    <section id="sub-footer"></section>
 
 
 <!-- Footer Start -->
 <section id="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="foot-info">
                    <img src="imgs/logo.png" alt="">
                </div>
            </div>
            <div class="col-md-6 col-lg-8 footer-menu">
                <div class="row">
                    <div class="col-sm-6 col-md-3">
                        <ul class="menu">
                            <li><a href="index.html">Home</a></li>
                            <li><a href="donor.html">Donors</a></li>
                        </ul>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <ul class="menu">
                            <li><a href="About-us.html">About Us</a></li>
                            <li><a href="Recipients.html">Recipients</a></li>
                        </ul>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <ul class="menu">
                            <li><a href="article.html">Articles</a></li>
                            <li><a href="bloodBag.html">Availability</a></li>
                            
                        </ul>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <ul class="menu">
                            <li><a href="dashboard.html">Dashboard</a></li>
                            <li><a href="contact-us.html">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
 
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script type="text/javascript" src="js/swiper.min.js"></script>
    <script type="text/javascript" src="js/wow.min.js"></script>
    <script type="text/javascript" src="js/main.js"></script>
</body>
 
</html>