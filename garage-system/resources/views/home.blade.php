<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Garage Management System</title>

   
   @vite('resources/css/app.css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    

</head>
 
<body>

    <div class="top-container-bar">
        <span>◷ Mon - Sat: 8:00 AM - 6:00 PM</span>
        <span>☏ +94 773491929 / +94 773050207</span>
        
    </div>
    
    <!-- nav -->

    
    <nav class="custom-navbar">

    <div class="logo">
        <img src="{{ asset('images/OIP.jpg') }}" alt="logo">
        <span>Merit Motronic</span>
    </div>

    <ul class="nav-links">
        <li><a href="/">Home</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#about">About Us</a></li>
        <li><a href="/service">Services</a></li>
        <li><a href="/contactus">Contact Us</a></li>
        <li><a href="/login" class="loginn-btn">Login</a></li>
    </ul>

</nav>

<!-- hero section -->

<section 
class="text-white text-center d-flex align-items-center"
style="
background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
url('{{ asset('images/image.jpg.jpg') }}');

background-size:cover;
background-position:center;
min-height:90vh;

">

     <div class="container py-5">
        <h1 class="display-4 fw-bold title-gradient"> Automobile Service Operations Platform</h1>

         <p class="lead mt-4 title-p">
    An integrated automobile service platform that enhances workshop efficiency by<br> managing customers, vehicles, repair workflows, appointments, and service records in a centralized system.
</p></p>
    
    <a href="/appointments" class="btn-info ">  Book an Appointment </a>
     



<!-- stats --> 
<!-- <section class="bg-dark text-white py-5"> -->
    <div class=" container">
        <div class="stats-box mt-5">
        <div class="row text-center">
        
            <div class="col-md-3 stats-item">
    <i class="bi bi-chat-square-heart-fill stats-icon me-3"></i>
    <h4>4.8 / 5</h4>
    <p>Customer Reviews</p>
</div>
    



     <div class="col-md-3 stats-item">
        <i class="bi bi-car-front-fill stats-icon me-3"></i>
     <h4> 1200+</h4>
    <p>Vehicle Registered</p>
    </div>

      <div class="col-md-3 stats-item">
        <i class="bi bi-tools stats-icon me-3"></i>
      <h4>2500+</h4>
        <p>Service Completed</p>
    </div>

     <div class="col-md-3 stats-item">
        <i class="bi bi-bar-chart-fill stats-icon me-3"></i>
      <h4> 98% </h4>
        <p>Customer Statisfaction</p>
    </div>
</div>
    </div>
     </div>
</div>

</section>

 <!--about-->

<section class="about-section" id="about">

    <div class="about-container">

        <div class="about-image">
            <img src="{{ asset('images/aboutt.webp') }}" alt="Garage">
        </div>

        <div class="about-text">
            <h2>About Our Garage</h2>

            <p>
                We provide professional vehicle repair, diagnostics, and maintenance services
                using modern tools and expert technicians.
            </p>

            <p>
                Our goal is to ensure safety, reliability, and high performance for every vehicle.
            </p>

            <a href="/about" class="about-btn">Read More</a>
        </div>

    </div>

</section>

<!-- feature -->

<section class="container py-5" id="features">
    <h2 class="text-center mb-5 fw-bold">Our Features</h2>

    <div class="row g-4">

        <!-- card 1 -->
        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people-fill "></i>
            <h3>Customer Management</h3>

            <p class="mt-3"> Manage customer details and service history easily.</p>
        </div>
    </div>
</div>
 
      <!-- card 2 -->
        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-car-front-fill"></i>
                <h3>Vehicle Management</h3>
                <p class="mt-3"> Search vehicles using vehicle number or chassis number. </p>
            </div>
             </div>
              </div>


            <!-- card 3 -->
        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                     <i class="bi bi-tools"></i>
                <h3>Job & Service Management</h3>
                <p class="mt-3"> Create jobs,assign mechanics and track the status of each service. </p>
            </div>
            </div>
            </div>

        <!-- card 4 -->
        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-person-workspace"></i>
                <h3>Mechanic Management</h3>
                 <p class="mt-3"> Manage our mechanic team and monitoring their performance easily. </p>
            </div>
            </div>
            </div>



           <!-- card 5 -->
        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-receipt"></i>
                <h3> Billing & Invoicing</h3>
                 <p class="mt-3"> Generate invoices,manage payment and keep financial records </p>
            </div>
            </div>
            </div>

             <!-- card 5 -->
        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body text-center">
                  <i class=" bi bi-bar-chart"></i> 
                <h3>Reports & Analytics</h3>
                <p class="mt-3"> Get powerful insights and reports to grow your bussiness. </p>
            </div>
            </div>
            </div>

        </div>
</section>

<footer class="bg-black text-white text-center p-3">

   <div class="container">

    <div class="row text-center text-md-start align-items-center">

<!-- item1 -->
<div class="col-md-3 m-3">
    <div class="d-flex align-items-center justify-content-center justify-content-md-start">
        <div class="footer-icon me-3 ">
            <i class="bi bi-shield-check"></i>
        </div>
    <div>
        <h5 class="mb-1">Secure & Reliable</h5>
        <p class="mb-0 small">Your data is safe with us</p>
    </div>
    </div>
</div>

<!-- item2 -->
<div class="col-md-3 m-3">
    <div class="d-flex align-items-center justify-content-center justify-content-md-start">
        <div class="footer-icon me-3">
            <i class="bi bi-speedometer2"></i>
        </div>
    <div>
        <h5 class="mb-1">Fast & Efficient</h5>
        <p class="mb-0 small">Save time and increse productivity</p>
    </div>
    </div>
</div>

<!-- item3 -->
<div class="col-md-3 m-3">
    <div class="d-flex align-items-center justify-content-center justify-content-md-start">
        <div class="footer-icon me-3">
            <i class="bi bi-cloud"></i>
        </div>
    <div>
        <h5 class="mb-1">Cloud Based</h5>
        <p class="mb-0 small">Access your system anywhere </p>
    </div>
    </div>
</div>


<!-- item4 -->
<div class="col-md-3 m-3">
    <div class="d-flex align-items-center justify-content-center justify-content-md-start">
        <div class="footer-icon me-3">
            <i class="bi bi-headset"></i>
        </div>
    <div>
        <h5 class="mb-1">24/7 Support</h5>
        <p class="mb-0 small">We're always here to help</p>
    </div>
    </div>
</div>

<hr class="border-secondary">

<div class="d-flex flex-column flex-md-row justify-content-between align-items-center pb-3">

<p class="mb-2 mb-md-0"> © 2026 Merit Motronic Garage Management System. All rights reserved. </p>
<div class="social-icons">
    <a href="#"><i class="bi bi-facebook"></i></a>
    <a href="#"><i class="bi bi-twitter"></i></a>

</div>
</div>
</div>
    
</footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> 


    
</body>
</html>
