<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reports</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fontawesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body{
    background:#070d14;
    color:#fff;
    font-family:'Segoe UI',sans-serif;
}

/* Page */

.page-title{
    font-size:32px;
    font-weight:700;
    color:#fff;
}

.page-subtitle{
    color:#9ca3af;
    margin-bottom:35px;
}

/* Statistic Cards */

.summary-card{
    background:#101b2b;
    border:1px solid #1c2c42;
    border-radius:18px;
    padding:25px;
    transition:.35s;
    height:100%;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,.25);
}

.summary-card:hover{
    transform:translateY(-8px);
    border-color:#f0b429;
}

.summary-icon{
    width:70px;
    height:70px;
    margin:auto;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:28px;
    color:#f0b429;
    background:rgba(240,180,41,.12);
}

.summary-card h6{
    margin-top:18px;
    color:#b9c4d0;
    font-size:15px;
}

.summary-card h3{
    margin-top:10px;
    font-size:28px;
    font-weight:bold;
    color:#fff;
}

/* Report Cards */

.report-card{
    background:#101b2b;
    border:1px solid #1c2c42;
    border-radius:20px;
    transition:.35s;
    overflow:hidden;
    height:100%;
    box-shadow:0 10px 25px rgba(0,0,0,.25);
}

.report-card:hover{
    transform:translateY(-8px);
    border-color:#f0b429;
}

.report-card .card-body{
    padding:35px;
}

.report-card i{
    width:90px;
    height:90px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:auto;
    margin-bottom:20px;
    background:#18273c;
    color:#f0b429;
    font-size:38px;
}

.report-card h5{
    color:#fff;
    font-weight:700;
    margin-bottom:12px;
}

.report-card p{
    color:#a8aeb6;
    min-height:55px;
}

/* Buttons */

.btn-report{
    background:#f0b429;
    color:#000;
    border:none;
    border-radius:10px;
    padding:10px 25px;
    font-weight:600;
    transition:.3s;
}

.btn-report:hover{
    background:#ffc94a;
    transform:scale(1.05);
}

/* Report Header */

.report-header{

    background:linear-gradient(135deg,#101b2b,#070d14);

    border:1px solid #1c2c42;

    border-radius:20px;

    padding:35px 40px;

    margin-bottom:35px;

    box-shadow:0 10px 30px rgba(0,0,0,.4);

    position:relative;

    overflow:hidden;

}


/* Blue line effect */

.report-header::before{

    content:"";

    position:absolute;

    left:0;

    top:0;

    width:6px;

    height:100%;

    background:#f0b429;

}



/* Title */

.report-header h2{

    color:#ffffff;

    font-size:30px;

    font-weight:800;

    margin-bottom:10px;

    display:flex;

    align-items:center;

    gap:12px;

}


.report-header h2 i{

    color:#f0b429;

    font-size:32px;

}



/* Description */

.report-header p{

    color:#9ca3af;

    margin:0;

    font-size:16px;

}



/* Back Button */

.report-header .btn{

    padding:12px 25px;

    border-radius:12px;

    font-weight:600;

    transition:.3s;

}



.report-header .btn:hover{

    background:#f0b429;

    color:#000;

    border-color:#f0b429;

    transform:translateY(-3px);

}


/* Mobile Responsive */

@media(max-width:768px){

    .report-header{

        flex-direction:column;

        align-items:flex-start!important;

        gap:20px;

    }


    .report-header h2{

        font-size:24px;

    }

}

/* Card Colors */

.bg-green{
    background:#103822!important;
}

.bg-blue{
    background:#112c48!important;
}

.bg-orange{
    background:#4b3112!important;
}

.bg-red{
    background:#441919!important;
}

.bg-purple{
    background:#31204b!important;
}

.bg-cyan{
    background:#163640!important;
}

/* Report Icons */

.icon-green{
    color:#32d583!important;
}

.icon-blue{
    color:#4ea8ff!important;
}

.icon-orange{
    color:#ffb020!important;
}

.icon-red{
    color:#ff6b6b!important;
}

.icon-purple{
    color:#b388ff!important;
}

.icon-cyan{
    color:#4dd0e1!important;
}

/* Responsive */

@media(max-width:768px){

.summary-card{
    margin-bottom:20px;
}

.report-card{
    margin-bottom:25px;
}

}
</style>

</head>
<body>

<div class="report-header d-flex justify-content-between align-items-center">

    <div>
        <h2>
            <i class="fa fa-chart-line"></i>
            Business Analytics Dashboard
        </h2>

        <p>
            Monitor revenue, customers, services, inventory and garage performance
        </p>
    </div>


    <div>

        <a href="/admin" class="btn btn-outline-light">
            <i class="fa fa-arrow-left"></i>
            Back Dashboard
        </a>

    </div>


</div>

<!--card-->

<div class="row g-4 mt-4">

    <!-- Revenue -->
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa fa-dollar-sign"></i>
            </div>

            <h6>Total Revenue</h6>

            <h3>
                Rs. {{ number_format($totalRevenue,2) }}
            </h3>
        </div>
    </div>

    <!-- Customers -->
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa fa-users"></i>
            </div>

            <h6>Customers</h6>

            <h3>{{ $customerCount }}</h3>
        </div>
    </div>

    <!-- Vehicles -->
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa fa-car"></i>
            </div>

            <h6>Vehicles</h6>

            <h3>{{ $vehicleCount }}</h3>
        </div>
    </div>

    <!-- Services -->
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa fa-wrench"></i>
            </div>

            <h6>Services</h6>

            <h3>{{ $serviceCount }}</h3>
        </div>
    </div>

    <!-- Appointments -->
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa fa-calendar"></i>
            </div>

            <h6>Appointments</h6>

            <h3>{{ $appointmentCount }}</h3>
        </div>
    </div>

    <!-- Inventory -->
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fa fa-box"></i>
            </div>

            <h6>Inventory</h6>

            <h3>{{ $inventoryCount }}</h3>
        </div>
    </div>

</div>

<!--report cards-->
<div class="row g-4 mt-5">

 <!--revenue-->

 <div class="col-lg-4 mb-4">

<div class="report-card">

<div class="card-body text-center">

<i class="fa fa-chart-line icon-green"></i>

<h5>
Revenue Report
</h5>

<p>
View daily, monthly and yearly garage income with charts and statistics.
</p>

<a href="{{ route('reports.revenue') }}"
class="btn btn-success">

View Report

</a>

</div>

</div>

</div>

<!--customer-->
<div class="col-md-4 mb-4">

<div class="report-card">

<div class="card-body text-center">

<i class="fa fa-users fa-3x text-primary mb-3"></i>

<h5>
Customer Report
</h5>

<p>
Customer statistics and details.
</p>

<a href="{{ route('reports.customer') }}"
class="btn btn-primary">

View Report

</a>

</div>

</div>

</div>

<!--service-->

<div class="col-md-4 mb-4">

<div class="report-card">

<div class="card-body text-center">

<i class="fa fa-wrench fa-3x text-danger mb-3"></i>

<h5>
Service Report
</h5>

<p>
Completed and pending services.
</p>

<a href="{{ route('reports.service') }}"
class="btn btn-danger">

View Report

</a>

</div>

</div>

</div>

<!--Inventory-->

<div class="col-md-4 mb-4">

<div class="report-card">

<div class="card-body text-center">

<i class="fa fa-box fa-3x text-warning mb-3"></i>

<h5>
Inventory Report
</h5>

<p>
Stock quantities and low stock alerts.
</p>

<a href="{{ route('reports.inventory') }}"
class="btn btn-warning">

View Report

</a>

</div>

</div>

</div>

<!--mechanic-->

<div class="col-md-4 mb-4">

<div class="report-card">

<div class="card-body text-center">

<i class="fa fa-user-gear fa-3x text-info mb-3"></i>

<h5>
Mechanic Performance
</h5>

<p>
Completed jobs by mechanic.
</p>

<a href="{{ route('reports.mechanics') }}"
class="btn btn-info">

View Report

</a>

</div>

</div>

</div>

<!--appointment-->

<div class="col-md-4 mb-4">

<div class="report-card">

<div class="card-body text-center">

<i class="fa fa-calendar-check fa-3x text-secondary mb-3"></i>

<h5>
Appointment Report
</h5>

<p>
Daily and monthly bookings.
</p>

<a href="{{ route('reports.appointments') }}"
class="btn btn-secondary">

View Report

</a>

</div>

</div>

</div>

</div>
</div>


</body>
</html>