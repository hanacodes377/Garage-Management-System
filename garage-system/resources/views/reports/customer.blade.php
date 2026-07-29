<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Customer Report</title>

     <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fontawesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

 <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}


body{

    background:#050b14;
    color:#ffffff;

}


/* MAIN */

.container-fluid{

    padding:30px;

}



/* HEADER */

h2{

    color:#ffffff;
    font-weight:700;

}


.text-muted{

    color:#94a3b8!important;

}



/* ==============================
    REPORT SUMMARY CARDS
================================*/


.report-card{

    height:130px;

    display:flex;

    align-items:center;

    gap:20px;

    padding:25px;

    border-radius:18px;

    background:#0f172a;

    border:1px solid #1e3a8a;

    box-shadow:
    0 10px 30px rgba(0,0,0,.5);

    transition:.3s;

}
.report-card:hover{

    transform:translateY(-7px);

    box-shadow:
    0 15px 40px rgba(37,99,235,.35);

}
.report-card h3{

    font-size:32px;

    font-weight:700;

    margin:0;

}



.report-card p{

    margin-top:8px;

    color:#cbd5e1;

}



/* ICON */


.card-icon{

    width:70px;

    height:70px;

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    background:#1d4ed8;

    font-size:30px;

    color:white;

}



/* CARD COLORS */


.bg-primary{

    background:
    linear-gradient(135deg,#2563eb,#172554)!important;

}


.bg-success{

    background:
    linear-gradient(135deg,#0284c7,#0c4a6e)!important;

}


.bg-warning{

    background:
    linear-gradient(135deg,#2563eb,#1e40af)!important;

}


.bg-danger{

    background:
    linear-gradient(135deg,#1d4ed8,#172554)!important;

}





/* ==============================
        NORMAL CARDS
================================*/


.card{

    background:#0b1220!important;

    border:1px solid #1e293b!important;

    border-radius:20px!important;

    overflow:hidden;

    box-shadow:
    0 10px 30px rgba(0,0,0,.4);

}



.card-header{

    background:#111827!important;

    color:#ffffff;

    border-bottom:1px solid #1e40af;

    padding:18px;

    font-weight:600;

}



.card-body{

    padding:25px;

}





/* ==============================
        FILTER AREA
================================*/


.form-control,
.form-select{


    background:#111827;

    color:white;

    border:1px solid #334155;

    border-radius:12px;

    padding:12px;


}



.form-control::placeholder{

    color:#64748b;

}



.form-control:focus,
.form-select:focus{


    background:#111827;

    color:white;

    border-color:#2563eb;

    box-shadow:
    0 0 10px rgba(37,99,235,.5);

}



label{

    color:#cbd5e1;

    font-weight:500;

}





/* ==============================
        BUTTONS
================================*/


.btn{

    border-radius:12px;

    padding:11px 22px;

    font-weight:600;

    transition:.3s;

}



.btn-primary{

    background:#2563eb;

    border:none;

}


.btn-primary:hover{

    background:#1d4ed8;

}



.btn-danger{

    background:#1e40af;

    border:none;

}


.btn-secondary{

    background:#334155;

    border:none;

}



.btn-dark{

    background:#111827;

    border:1px solid #2563eb;

}



.btn-dark:hover{

    background:#2563eb;

    color:white;

}




/* ==============================
        TABLE
================================*/


.table{

    color:white;

    margin-bottom:0;

}



.table thead th{


    background:#172554!important;

    color:#ffffff;

    padding:15px;

    border:none;

}



.table tbody tr{


    background:#0b1220;

    border-bottom:1px solid #1e293b;

}



.table tbody tr:hover{


    background:#111c35;

}



.table td{

    padding:15px;

    color:#0a0a0a;

}





/* ==============================
        BADGES
================================*/


.badge{


    background:#2563eb;

    padding:8px 15px;

    border-radius:20px;

}





/* ==============================
        CHART
================================*/


canvas{

    max-height:280px!important;

}





/* ==============================
        TOP CUSTOMER
================================*/


.table-bordered{

    border-color:#1e40af!important;

}


.table-bordered th{


    background:#172554!important;

}





/* ==============================
        PRINT
================================*/


@media print{


body{

background:white;

color:black;

}


.btn,
form{

display:none;

}



.card{

box-shadow:none;

}



}





/* ==============================
        RESPONSIVE
================================*/


@media(max-width:768px){


.container-fluid{

padding:15px;

}



.report-card{

margin-bottom:15px;

}


}
</style>
</head>
<body>
    


<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">

                Customer Report
            </h2>

            <small class="text-muted">
                Customer statistics, loyalty analysis and spending reports
            </small>
        </div>

        <a href="/reports"
           class="btn btn-dark">
            <i class="fas fa-arrow-left"></i>
            Back to Reports
        </a>

    </div>

    <!-- Summary Cards -->

    <div class="row g-4 mb-4">

        <div class="col-lg-3 col-md-6">

            <div class="report-card bg-primary">

                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div>

                    <h3>{{ $customerCount }}</h3>

                    <p>Total Customers</p>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="report-card bg-success">

                <div class="card-icon">
                    <i class="fas fa-user-plus"></i>
                </div>

                <div>

                    <h3>{{ $newCustomers }}</h3>

                    <p>New Customers</p>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="report-card bg-warning">

                <div class="card-icon">
                    <i class="fas fa-sync-alt"></i>
                </div>

                <div>

                    <h3>{{ $returningCustomers }}</h3>

                    <p>Returning Customers</p>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="report-card bg-danger">

                <div class="card-icon">
                    <i class="fas fa-car"></i>
                </div>

                <div>

                    <h3>{{ $vehicleCount }}</h3>

                    <p>Registered Vehicles</p>

                </div>

            </div>

        </div>

    </div>

    <!-- Filter Card -->

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">

                <i class="fas fa-filter"></i>

                Filter Report

            </h5>

        </div>

        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <div class="col-md-3">

                        <label>From Date</label>

                        <input type="date"
                               name="from"
                               class="form-control">

                    </div>

                    <div class="col-md-3">

                        <label>To Date</label>

                        <input type="date"
                               name="to"
                               class="form-control">

                    </div>

                    <div class="col-md-3">

                        <label>Customer Type</label>

                        <select class="form-select">

                            <option>All</option>

                            <option>New</option>

                            <option>Returning</option>

                        </select>

                    </div>

                </div>

                <div class="mt-3">

                    <button class="btn btn-primary">

                        <i class="fas fa-search"></i>

                        Filter

                    </button>

                    <button
                        onclick="window.print()"
                        type="button"
                        class="btn btn-secondary">

                        <i class="fas fa-print"></i>

                        Print

                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- Charts -->

    <div class="row mb-4">

        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <strong>Monthly Customer Registration</strong>

                </div>

                <div class="card-body">

                    <canvas id="customerChart" height="120"></canvas>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <strong>Customer Distribution</strong>

                </div>

                <div class="card-body">

                    <canvas id="pieChart"></canvas>

                </div>

            </div>

        </div>

    </div>

    <!-- Customer Table -->

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">

                Customer Summary

            </h5>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                <tr>

                    <th></th>

                    <th>Name</th>

                    <th>Phone</th>

                    <th>Email</th>

                    <th>Vehicles</th>

                    <th>Services</th>

                    


                </tr>

                </thead>

                <tbody>

                @foreach($customers as $customer)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $customer->name }}</td>

                    <td>{{ $customer->phone }}</td>

                    <td>{{ $customer->email }}</td>

                    <td>{{ $customer->vehicles_count }}</td>

                    <td>{{ $customer->services_count }} Services</td>

                    

                  

                </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <!-- Top Customers -->

    <div class="card shadow-sm border-0">

        <div class="card-header bg-success text-white">

            <h5 class="mb-0">

                Top Customers

            </h5>

        </div>

        <table class="table table-bordered">

            <thead>

            <tr>

                <th>Rank</th>

                <th>Name</th>

                <th>Visits</th>

                

            </tr>

            </thead>

            <tbody>

            @foreach($topCustomers as $customer)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $customer->name }}</td>

                <td>{{ $customer->services_count }}</td>

                

                    

            </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>


// Monthly Customer Registration Chart

new Chart(
document.getElementById('customerChart'),
{

type:'line',

data:{


labels:@json($monthLabels),


datasets:[{

label:'New Customers',

data:@json($customerData),

borderWidth:3,

tension:0.4

}]


},


options:{

responsive:true

}


});





// Customer Type Chart


new Chart(
document.getElementById('pieChart'),
{

type:'doughnut',

data:{


labels:[

'New Customers',

'Returning Customers'

],


datasets:[{

data:[

{{ $newCustomers }},

{{ $returningCustomers }}

],

borderWidth:2

}]


}


});


</script>
</body>
</html>