<!DOCTYPE html>
<html>

<head>

<title>Manage Appointment</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    color:#fff;
}

/* ================= LOGO STYLE ================= */

.logo{
    text-align:center;
    margin-bottom:15px;
}

.logo img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:50%;
    border:3px solid #22c55e;
    padding:5px;
    background:#ffffff;
    box-shadow:0 0 20px rgba(34,197,94,0.5);
    transition:0.3s ease;
}


/* Logo hover effect */

.logo img:hover{
    transform:scale(1.08);
    box-shadow:0 0 30px rgba(34,197,94,0.8);
}

.card{
    width:100%;
    max-width:420px;
    border-radius:0;
    background:rgba(30,41,59,.95);
    border-radius:20px;
    padding:25px;
    box-shadow:0 15px 35px rgba(0,0,0,.45);
    border:1px solid rgba(255,255,255,.08);
    animation:fadeIn .5s ease;
    overflow-y:auto;
}

/* Appointment Details Heading */

.card h3{
    text-align:center;
    color:#ffffff;
    font-size:22px;
    font-weight:700;
    margin-top:20px;
    margin-bottom:10px;
    letter-spacing:0.5px;
    position:relative;
}


/* Small green line under heading */

.card h3::after{
    content:"";
    display:block;
    width:60px;
    height:3px;
    background:#22c55e;
    border-radius:10px;
    margin:10px auto 0;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.logo{
    text-align:center;
    font-size:28px;
    margin-bottom:10px;
}

h2{
    text-align:center;
    color:#22c55e;
    font-size:26px;
    margin-bottom:5px;
}

.subtitle{
    text-align:center;
    color:#94a3b8;
    font-size:14px;
    margin-top:-5px;
    margin-bottom:20px;
}

.info{
    background:#334155;
    padding:14px;
    border-radius:12px;
    margin-bottom:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.info span{
    color:#cbd5e1;
    font-size:14px;
}

.info strong{
    color:#fff;
    text-align:right;
}

.status{
    text-align:center;
    margin:20px 0;
    font-size:18px;
    font-weight:bold;
    color:#22c55e;
}

textarea{
    width:100%;
    min-height:110px;
    padding:14px;
    border:none;
    border-radius:12px;
    resize:none;
    background:#475569;
    color:#fff;
    outline:none;
    font-size:15px;
}

textarea::placeholder{
    color:#cbd5e1;
}

button{
    width:100%;
    margin-top:18px;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#ef4444;
    color:#fff;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#dc2626;
    transform:translateY(-2px);
}

button:active{
    transform:scale(.98);
}

.footer{
    text-align:center;
    margin-top:20px;
    color:#94a3b8;
    font-size:13px;
}

@media(max-width:480px){

.card{
    padding:20px;
}

h2{
    font-size:22px;
}

.info{
    flex-direction:column;
    align-items:flex-start;
    gap:6px;
}

button{
    padding:13px;
}

}

</style>


</head>


<body>

<form method="POST"
action="{{ config('app.url') }}/appointments/cancel/{{ $appointment->token }}">
@csrf
<div class="card">
 <div class="logo">
        <img src="{{ asset('images/OIP.jpg') }}" alt="logo"></div>
<h2>Merit Motronic</h2>

<h3>Appointment Details</h3>

<p class="subtitle">
Manage Your Appointment
</p>


<div class="info">
<span>Customer</span>
<strong>{{ $appointment->customer_name }}</strong>
</div>

<div class="info">
<span>Vehicle</span>
<strong>{{ $appointment->vehicle_number }}</strong>
</div>

<div class="info">
<span>Service</span>
<strong>{{ $appointment->service_type }}</strong>
</div>

<div class="info">
<span>Date</span>
<strong>{{ $appointment->preferred_date }}</strong>
</div>

<div class="info">
<span>Time</span>
<strong>{{ $appointment->preferred_time }}</strong>
</div>

<div class="status">
Status : {{ $appointment->status }}
</div>

@if($appointment->status == 'Pending' || $appointment->status == 'Confirmed')

<textarea
name="reason"
placeholder="Please tell us why you want to cancel this appointment..."
required></textarea>

<button type="submit">
❌ Cancel Appointment
</button>

@endif

<div class="footer">
Thank you for choosing Merit Motronic.
</div>

</div>


</body>

</html>