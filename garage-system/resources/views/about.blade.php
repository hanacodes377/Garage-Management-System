<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    color:white;
    background:#0a0a0a;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 60px;
    background:rgba(0,0,0,0.6);
    position:fixed;
    width:100%;
    top:0;
    z-index:1000;
    backdrop-filter: blur(10px);
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-left:20px;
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
/* HERO BACKGROUND */
.hero{
    height:30vh;
    background:linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
    url('{{ asset("images/about.webp") }}');
    background-size:cover;
    background-position:center;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding-top:60px;
}

.hero h1{
    font-size:60px;
    color:#38bdf8;
}

/* ABOUT CONTENT */
.about-page{
    padding:30px 60px;
    text-align:left;
}
.about-page h2{
    color:rgb(21, 145, 208);
    line-height:1.8;
    font-size: 40px;
}

.about-page p{
    color:#cbd5e1;
    line-height:1.8;
}

/* BOXES */
.about-boxes{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
    margin-top:50px;
}

.box{
    background:rgba(17,24,39,0.9);
    padding:25px;
    border-radius:12px;
    border:1px solid #1f2937;
    transition:0.3s;
    align-items: center;
}

.box:hover{
    transform:translateY(-8px);
    border-color:#1994c9;
}

.box-icon{
    font-size: 50px;
    color: #6c0606;
    margin-bottom: 15px;
    margin-left: 80px;
    display:block;
    align-items: center;
}

/* TEAM */
.team{
    margin-top:80px;
}

.team h2{
    color:#1994c9;
    margin-bottom:30px;
    margin-left:460px;
}

.team-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
}

.team-card{
    background:rgba(17,24,39,0.9);
    padding:20px;
    border-radius:12px;
    border:1px solid #1f2937;
    transition:0.3s;
}

.team-card:hover{
    transform:scale(1.05);
    border-color:#0ea5e9;
}

.team-card img{
    width:100%;
    height: 60%;
    border-radius:10px;
    margin-bottom:10px;
}

.team-card h4{
    color:white;
}

.team-card p{
    color:#9ca3db;
    font-size:14px;
}

/* SPACING FIX */
section{
    padding-top:120px;
}

/* RESPONSIVE */
@media(max-width:900px){
    .navbar{
        flex-direction:column;
        text-align:center;
    }

    .hero h1{
        font-size:30px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">
        <img src="{{ asset('images/OIP.jpg') }}" alt="logo">
        <span>Merit Motronic</span>
    </div>

    <div>
        <a href="/">Home</a>
        <a href="/about">AboutUs</a>
        <a href="/service">Services</a>
        <a href="/contactus">Contact</a>
        <a href="/login">Login</a>

    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>WHO WE ARE?</h1>
</div>

<!-- ABOUT CONTENT -->
<section class="about-page">
    <h2>About us</h2>

    <p>
        Merit Motronic Garage is a professional vehicle service center dedicated to
        providing high-quality repair, diagnostics, and maintenance solutions for all types of vehicles.
    </p>

    <p>
        We use modern tools and skilled technicians to ensure safety, reliability,
        and excellent customer satisfaction.
    </p>

    <p>
        Our goal is to become the most trusted garage service provider with
        quality work and long-term customer relationships.
    </p>
            <h2>Why Choose Us</h2>
    <!-- WHY CHOOSE US -->
    <div class="about-boxes">
          
        <div class="box">
            <i class="bi bi-tools box-icon"></i>
            <h3>Expert Mechanics</h3>
            <p>Highly trained professionals in vehicle repair.</p>
        </div>

        <div class="box">
            <i class="bi bi-cpu box-icon"></i>
            <h3>Modern Equipment</h3>
            <p>Advanced tools for accurate diagnostics.</p>
        </div>

        <div class="box">
            <i class="bi bi-shield-check box-icon"></i>
            <h3>Trusted Service</h3>
            <p>Honest and reliable customer service.</p>
        </div>

        <div class="box">
            <i class="bi bi-cash-stack box-icon"></i>
            <h3>Affordable Pricing</h3>
            <p>Quality service at fair prices.</p>
        </div>

    </div>

    <!-- TEAM -->
    <div class="team">

        <h2 >Our Expert Team</h2>

        <div class="team-grid">

            <div class="team-card">
                <img src="{{ asset('images/team4.jpeg') }}">
                <h4>Administrator</h4>
                <p>System Management & Reports</p>
            </div>

               <div class="team-card">
                <img src="{{ asset('images/team5.webp') }}">
                <h4>Senior Mechanic</h4>
                <p>Engine & Repair Specialist</p>
            </div>



            <div class="team-card">
                <img src="{{ asset('images/team2.webp') }}">
                <h4>Receptionist</h4>
                <p>Customer Booking & Support</p>
            </div>

            <div class="team-card">
                <img src="{{ asset('images/team3.avif') }}">
                <h4>Service Advisor</h4>
                <p>Vehicle Service Coordination</p>
            </div>

        </div>

    </div>

</section>

</body>
</html>