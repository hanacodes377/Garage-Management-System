<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>contact us</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
      
<style>
.custom-navbar{
    background: transparent;
    transition: 0.3s ease;
}
.logo{
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo img{
    width: 50px;
    height: 50px;
    border-radius: 50%;
}

.logo span{
    color: white;
    font-size: 22px;
    font-weight: bold;
}

.navbar-nav .nav-link{
    color: white !important;
    font-weight: 500;
    margin-left: 15px;
}

.navbar-nav .nav-link:hover{
    color: #38bdf8 !important;
}

.navbar-brand{
    color: white !important;
}

.login-btn{
    background: linear-gradient(135deg, #0b2e4a, #098dc2);
    color: white !important;
    padding: 10px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.login-btn:hover{
    background: linear-gradient(135deg, #174f7d, #11759d);
    transform: translateY(-2px);
}

     body{
    background:#0f172a;
    color:white;
    font-family:'Segoe UI',sans-serif;
}


.banner{
    background:
    linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
    url('/images/banner.webp');

    background-size:cover;
    background-position:center;

    height:350px;

    position:relative;
}

.banner-content{
    position:absolute;
    top:25%;
    left:50%;
    transform:translate(-50%,-50%);
    text-align:center;
    color:white;
}


.banner h1{
    font-size:55px;
    font-weight:bold;
    
}

.banner p{
    font-size:20px;
}

/* Sections */

.section-box{
    background:#1e293b;
    border-radius:15px;
    padding:30px;
    margin-top:30px;
    box-shadow:0 0 15px rgba(0,0,0,.4);
}

/* Contact Intro */

.contact-img{
    width:100%;
    border-radius:15px;
}

/* Cards */

.social-icons a{
    width: 40px;
    height: 40px;
    background: #2563eb;
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin-left: 10px;
    text-decoration: none;
    transition: 0.3s ease;
}

.social-icons a:hover{
    background: white;
    color: #2563eb;
    transform: translateY(-3px);
}


.info-card{
    background:#1e293b;
    border-radius:25px;
    padding:15px;
    text-align:center;
    height:100%;
    box-shadow:0 0 10px rgba(0,0,0,.3);
}


.info-card h4{
    color:#38bdf8;
}

.contact-icon{
    color: rgb(116, 110, 110);
    font-size: 40px;
}

/* Hours Table */

.hours-table td{
    padding:10px;
    border-bottom:1px solid #3d4249;
    
}
</style>

</head>
<body>
 

    <!--banner-->
    <section class="banner">
        
<nav class="navbar navbar-expand-lg navbar-dark  px-4 custom-navbar">
        <div class="container-fluid">
<div class="logo">
        <img src="{{ asset('images/OIP.jpg') }}" alt="logo">
        <span>Merit Motronic</span>
    </div>
            
            
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

      <li class="nav-item">
     <a class= "nav-link active" href="/">Home</a>
      </li>
                
    <li class="nav-item">
    <a class= "nav-link active" href="/">Features</a>
    </li>
         <li class="nav-item">
     <a class= "nav-link active" href="#">About Us</a>
      </li>

      <li class="nav-item">
     <a class= "nav-link active" href="/service">Services</a>
      </li>
       
        <li class="nav-item">
     <a class= "nav-link active" href="/contactus">Contact us</a>
      </li>

       <li class="nav-item">
     <a class= "login-btn" href="\login">login</a>

      </li>
    </ul>

    </div>
</div>
    </nav>
</section>


        <div class="banner-content">
            <h1>Contact Yet!</h1>
            <p>We're Here to Help with your Vehicle Needs</p>
        </div>
    

    <div class="container">

        <!--contact intro-->
        <div class="section-box">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="{{ asset('images/contact.webp') }}" class="contact-img">
                </div>

                <div class="col-md-6">
                    <h2 class="mb-4 text-info">
                        Contact Us
                    </h2>
                    <p>
                        At Smart Garage Services Center,We are commited to providing reliable vehicle Miantanance and repair services.
                    </p>

                    <p>
                        Our experienced team is ready to assist you with appointment request,service inquiries,vehicle inspections and general customer suppoort.
                    </p>

                    <p>
                        Feel free to contact us during our bussiness hours.
                    </p>
                </div>
            </div>
        </div>

        <!--contact cards-->
        <div class="row mt-4">
            <div class="col-md-4 mb-3">
                <div class="info-card">
                      
                     <i class="bi bi-envelope-fill fs-1 contact-icon"></i>
                    <h4 class="mt-3"> Email</h4>
                    <p>musharaf@gmail.com</p>
                    <div class="social-icons">
    <a href="#"><i class="bi bi-facebook"></i></a>
    <a href="#"><i class="bi bi-twitter"></i></a>

</div>
                </div>
            </div>
        
            <div class="col-md-4 mb-3">
                <div class="info-card">

                     <i class="bi bi-telephone-fill fs-1 contact-icon"></i>
                    <h4 class="mt-3">Phone</h4>
                    <p>+94 773491926</p>
                    <p>+94 773050207</p>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="info-card">

                    <i class="bi bi-geo-alt-fill fs-1 contact-icon"></i>
                    <h4 class="mt-3">Address</h4>
                    <p>Merit Motronic</p>
                    <p>19/b Kahatapitiya </p>
                    <p>Gampola,Sri Lanka</p>
                </div>
            </div>
        </div>

        <div class="section-box">
            <h2 class="text-info mb-3">
                Submit Inquiries
            </h2>
            <p>
                Need assistance with vehicle servicing,maintenance,repairs,inspections or appointment scheduling?
            </p>
            <p>
                Please contact our team throught the phone numbers or email addresses provided above.
            </p>
            <p>
                We will respond as soon as possible during bussiness hours
            </p>
        </div>

        <div class="section-box">
            <h2 class="text-info mb-4">
                Opening Hours
            </h2>
            <table class="table table-dark hours-table">
                <tr>
                    <td>Monday - thuresday</td>
                    <td>8:00 AM - 5:00 PM</td>
                </tr>
                <tr>
                    <td>Friday</td>
                    <td>8:00 AM - 12:00 PM</td>
                </tr>
                <tr>
                    <td>Satuarday</td>
                    <td>8:00 AM - 5:00 PM</td>
                </tr>
                <tr>
                    <td>Sunday</td>
                    <td>Closed</td>
                </tr>
            </table>
        </div>
        
        <div class="section-box">
            <h2 class="text-info mb-4">
                Visit Our Location
            </h2>
            <p>Merit Motronic<br>
            19/b Kahatapitiya<br>
            Gampola,Sri Lanka</p>

           <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7917.220785442626!2d80.57235854085978!3d7.170955471335301!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae36e2880aa66db%3A0xfed6dc74b3a71ef1!2sBothalapitiya!5e0!3m2!1sen!2slk!4v1780585068147!5m2!1sen!2slk" width="800" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>








    
</body>
</html>