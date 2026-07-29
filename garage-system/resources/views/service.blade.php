<!DOCTYPE html>
<html>
<head>
    <title>Services Page</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #0a0a0a;
            color: white;
        }

/* NAVBAR */
.navbar {
    position: absolute;
    top: 0;
    left: 0;
    width: 95%;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: transparent;
    z-index: 1000;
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
.nav-links {
    display: flex;
    list-style: none;
    gap: 25px;
}

.nav-links a {
    text-decoration: none;
    color: white;
    font-weight: 500;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #0ea5e9;
}

.login-btn {
    background: #035e88;
    padding: 8px 18px;
    border-radius: 8px;
}

.login-btn:hover {
    background: #0272aa;
}

/* HERO SECTION */
.hero {
  display: flex;
 justify-content: space-between;
 align-items: center;
 padding: 60px;
 background: linear-gradient(to right, #0a0a0a, #111827);
 }

 .hero-text {
   max-width: 50%;
 }

 .hero-text h1 {
    font-size: 42px;
 }

 .hero-text p {
  color: #9ca3af;
  line-height: 1.6;
}

 .book-btn {
   margin-top: 40px;
  padding: 10px 20px;
  background: #035e88;
  border: none;
  color: white;
font-weight: bold;
border-radius: 8px;
cursor: pointer;
text-decoration: none;
        }

        .book-btn:hover {
            background: #0272aa;
        }

        .service-img {
            width: 620px;
            border-radius: 12px;
            margin-top: 28px;
        }

/*serrvice title*/
 .section-title{
    text-align:center;
    margin-bottom:40px;
}

.section-title h2{
    font-size:36px;
    color:#fff;
    margin-bottom:10px;
}

.section-title p{
    color:#9ca3af;
    max-width:700px;
    margin:auto;
}

        /* SERVICES GRID */
        .services {
            padding: 50px;
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            gap: 20px;
        }
        .card-img{
            width: 320px;
            border-radius: 12px;
            margin-top: 28px;

        }

        .card {
            background: #111827;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #1f2937;
            transition: 0.3s;
            width:50vh;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #0ea5e9;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            color: #9ca3af;
            font-size: 16px;
        }

        .read {
            color: #0ea5e9;
            font-weight: bold;
            cursor: pointer;
            display: inline-block;
            margin-top: 10px;
        }

        .read:hover {
            color: #38bdf8;
        }

        /* hidden details */
        .details {
            display: none;
            margin-top: 10px;
            color: #d1d5db;
            font-size: 16px;
            line-height: 1.5;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-text {
                max-width: 100%;
            }

            .services {
                grid-template-columns: 1fr;
            }

            .hero img {
                width: 100%;
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
    <div class="logo">
        <img src="{{ asset('images/OIP.jpg') }}" alt="logo">
        <span>Merit Motronic</span>
    </div>

    <ul class="nav-links">
        <li><a href="/">Home</a></li>
        <li><a href="/service">Services</a></li>
        <li><a href="#">About Us</a></li>
        <li><a href="/contactus">Contact</a></li>
        <li><a href="/login" class="login-btn">Login</a></li>
    </ul>
</nav>

<!-- HERO -->
<div class="hero">
    <div class="hero-text">
        <h1>Professional Vehicle Repair & Maintenance Services</h1>
        <p>
           At Merit Motronic Garage, we provide expert vehicle diagnostics,
repair, and maintenance services using modern equipment and skilled technicians.
From engine repairs and brake servicing to electrical diagnostics and preventive maintenance,
we are committed to keeping your vehicle safe, reliable, and performing at its best.
        </p>

        <a class="book-btn" href="/appointments">Book Now</a>

    </div>

    <img src="{{ asset('images/new2.webp') }}" class="service-img">
</div>

<!-- SERVICES -->

<div class="section-title">
    <h2>Our Garage Services</h2>
    <p>Comprehensive vehicle repair and maintenance solutions for all makes and models.</p>
</div>


<div class="services">

    <!-- CARD 1 -->
    <div class="card">
        <img src="{{ asset('images/steering.webp') }}" class="card-img">
        <div class="card-content">
        <h3>Steering Calibration</h3>
        <p>Improve driving comfort and vehicle safety.</p>

        <span class="read" onclick="toggle('s1')">Read More →</span>

        <div class="details" id="s1">
            Steering calibration ensures your vehicle responds correctly to driver input.
            It improves safety, control, and driving stability using advanced tools.
        </div>
    </div>
    </div>

<!--card 2-->
     <div class="card">
        <img src="{{ asset('images/scan.jpg') }}" class="card-img">
        <div class="card-content">
        <h3>Scanning & diagnostics</h3>
        <p>Advanced computer-based scanning to detect engine, transmission,
            electrical, and sensor faults quickly and accurately.</p>

        <span class="read" onclick="toggle('s2')">Read More →</span>

        <div class="details" id="s2">
             Our diagnostic scanning service uses modern OBD diagnostic equipment
            to identify fault codes, monitor vehicle performance, and detect
            issues before they become major repairs. This helps reduce repair
            time and improves maintenance accuracy.
        </div>
    </div>
    </div>

    <!-- CARD 3 -->
    <div class="card">
       <img src="{{ asset('images/engine.webp') }}" class="card-img">
        <div class="card-content">
        <h3>Engine Repair</h3>
        <p>Complete engine diagnosis, repair, and performance restoration services.</p>

        <span class="read" onclick="toggle('s3')">Read More →</span>

        <div class="details" id="s3">
             Our engine repair service includes engine diagnostics, component replacement,
    performance tuning, overheating repair, and complete engine restoration to
    ensure optimal vehicle performance.
        </div>
    </div>
    </div>

    <!-- CARD 4 -->
    <div class="card">
        <img src="{{ asset('images/brake.webp') }}" class="card-img">
        <div class="card-content">
        <h3>Brake Inspection</h3>
        <p>Full brake system check for safety.</p>

        <span class="read" onclick="toggle('s4')">Read More →</span>

        <div class="details" id="s4">
            Comprehensive brake inspection and repair services including brake pads,
    discs, calipers, and hydraulic systems to ensure maximum vehicle safety.
        </div>
    </div>
    </div>

    <!-- CARD 5 -->
   <div class="card">
        <img src="{{ asset('images/oilchange.webp') }}" class="card-img">
        <div class="card-content">
        <h3>Oil Change</h3>
        <p>High quality engine oil replacement.</p>

        <span class="read" onclick="toggle('s5')">Read More →</span>

        <div class="details" id="s5">
            Regular oil and filter replacement helps maintain engine efficiency,
    reduces wear, and extends the lifespan of your vehicle's engine.
        </div>
    </div>

</div>

<!--card 6-->
 <div class="card">
        <img src="{{ asset('images/cool.webp') }}" class="card-img">
        <div class="card-content">
        <h3>Cooling System Service</h3>
        <p>Radiator, coolant, and water pump inspection and repair.</p>

        <span class="read" onclick="toggle('s6')">Read More →</span>

        <div class="details" id="s6">
         Inspection and servicing of radiators, water pumps, coolant systems,
    and cooling fans to prevent engine overheating.

        </div>
    </div>

</div>
</div>
<script>
function toggle(id) {
    var element = document.getElementById(id);

    if (element.style.display === "block") {
        element.style.display = "none";
    } else {
        element.style.display = "block";
    }
}
</script>

</body>
</html>