<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Service Report</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins','Segoe UI',sans-serif;
}


body{

    background:#050505;

    color:white;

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

    color:#9ca3af!important;

}





/* ============================
      SUMMARY CARDS
============================ */


.report-card{

    height:130px;

    display:flex;

    align-items:center;

    gap:20px;

    padding:25px;

    border-radius:20px;

    color:white;

    background:#111111;

    border:1px solid #3f0b0b;

    box-shadow:
    0 10px 30px rgba(0,0,0,.8);

    transition:.3s;

}



.report-card:hover{

    transform:translateY(-8px);

    box-shadow:
    0 15px 40px rgba(220,38,38,.35);

}



.report-card h3{

    font-size:32px;

    font-weight:700;

    margin:0;

}



.report-card p{

    margin-top:8px;

    color:#d1d5db;

}




/* ICON */


.card-icon{

    width:70px;

    height:70px;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    background:#dc2626;

    color:white;

    font-size:30px;

}





/* CARD COLORS */


.blue{

background:
linear-gradient(135deg,#991b1b,#450a0a);

}



.green{

background:
linear-gradient(135deg,#b91c1c,#450a0a);

}



.orange{

background:
linear-gradient(135deg,#dc2626,#7f1d1d);

}



.red{

background:
linear-gradient(135deg,#ef4444,#7f1d1d);

}







/* ============================
          CARDS
============================ */


.card{

    background:#0d0d0d;

    border:1px solid #2b1111;

    border-radius:20px;

    overflow:hidden;

    box-shadow:
    0 10px 30px rgba(0,0,0,.7);

}



.card-header{

    background:#141414;

    color:white;

    padding:18px;

    font-weight:600;

    border-bottom:1px solid #dc2626;

}



.card-body{

    padding:25px;

}







/* ============================
          FILTER
============================ */


.form-control,
.form-select{


    background:#111111;

    color:white;

    border:1px solid #3f3f46;

    border-radius:10px;

    padding:12px;


}



.form-control::placeholder{

    color:#6b7280;

}



.form-control:focus,
.form-select:focus{


    background:#111111;

    color:white;

    border-color:#dc2626;

    box-shadow:
    0 0 10px rgba(220,38,38,.5);

}



label{

    color:#d1d5db;

    font-weight:500;

}







/* ============================
          BUTTONS
============================ */


.btn{

    padding:11px 22px;

    border-radius:10px;

    font-weight:600;

    transition:.3s;

}



.btn-filter{

    background:#dc2626;

    border:none;

}



.btn-filter:hover{

    background:#b91c1c;

}



.btn-secondary{

    background:#27272a;

    border:none;

}



.btn-secondary:hover{

    background:#3f3f46;

}



.btn-dark{

    background:#111111;

    border:1px solid #dc2626;

}



.btn-dark:hover{

    background:#dc2626;

    color:white;

}







/* ============================
          TABLE
============================ */


.table{

    color:white;

}



.table thead th{


    background:#450a0a!important;

    color:#ffffff;

    padding:15px;

    border:none;

}



.table tbody tr{


    background:#0d0d0d;

    border-bottom:1px solid #262626;

}



.table tbody tr:hover{


    background:#1a0a0a;

}



.table td{

    padding:15px;

    color:#0d0d0e;

    vertical-align:middle;

}







/* ============================
          STATUS BADGES
============================ */


.status{

    padding:7px 15px;

    border-radius:20px;

    font-size:13px;

    font-weight:600;

}



.pending{

    background:#dc2626;

    color:white;

}



.completed{

    background:#16a34a;

    color:white;

}



.inprogress{

    background:#2563eb;

    color:white;

}



.assigned{

    background:#9333ea;

    color:white;

}






/* ============================
          PRINT
============================ */


@media print{


.btn,
form{

display:none;

}



body{

background:white;

color:black;

}



.card{

box-shadow:none;

}


}





/* RESPONSIVE */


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



<!-- HEADER -->

<div class="d-flex justify-content-between align-items-center mb-4">


<div>

<h2>

Service Report

</h2>


<small class="text-muted">

Service tracking and job status analysis

</small>


</div>



<a href="/reports"
           class="btn btn-dark">
            <i class="fas fa-arrow-left"></i>
            Back to Reports
        </a>



</div>





<!-- SUMMARY -->

<div class="row g-4 mb-4">



<div class="col-lg-3 col-md-6">

<div class="report-card blue">


<div class="card-icon">

<i class="fas fa-tools"></i>

</div>


<div>

<h3>
{{ $totalServices }}
</h3>

<p>Total Services</p>

</div>


</div>

</div>





<div class="col-lg-3 col-md-6">

<div class="report-card orange">


<div class="card-icon">

<i class="fas fa-clock"></i>

</div>


<div>

<h3>
{{ $pendingServices }}
</h3>

<p>Pending</p>

</div>


</div>

</div>





<div class="col-lg-3 col-md-6">

<div class="report-card red">


<div class="card-icon">

<i class="fas fa-spinner"></i>

</div>


<div>

<h3>
{{ $progressServices }}
</h3>

<p>In Progress</p>

</div>


</div>

</div>





<div class="col-lg-3 col-md-6">

<div class="report-card green">


<div class="card-icon">

<i class="fas fa-check"></i>

</div>


<div>

<h3>
{{ $completedServices }}
</h3>

<p>Completed</p>

</div>


</div>

</div>



</div>






<!-- FILTER -->


<div class="card mb-4">


<div class="card-header">

<i class="fas fa-filter"></i>

Filter Service Report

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

<label>Status</label>


<select name="status"
class="form-select">


<option value="">
All
</option>


<option>
Pending
</option>


<option>
Assigned
</option>


<option>
In Progress
</option>


<option>
Completed
</option>


</select>


</div>



</div>



<br>


<button class="btn btn-filter">

<i class="fas fa-search"></i>

Filter

</button>



<button type="button"
onclick="window.print()"
class="btn btn-secondary">

<i class="fas fa-print"></i>

Print

</button>


</form>



</div>


</div>






<!-- TABLE -->


<div class="card">


<div class="card-header">

<i class="fas fa-list"></i>

Service Details

</div>




<div class="table-responsive">


<table class="table table-hover">


<thead>


<tr>

<th></th>

<th>Customer</th>

<th>Vehicle</th>

<th>Service Type</th>

<th>Date</th>

<th>Status</th>


</tr>


</thead>



<tbody>


@foreach($services as $service)


<tr>


<td>
{{ $loop->iteration }}
</td>



<td>

{{ $service->customer->name ?? 'N/A' }}

</td>




<td>

{{ $service->vehicle->vehicle_number ?? 'N/A' }}

</td>




<td>

{{ $service->service_type }}

</td>




<td>

{{ $service->service_date }}

</td>




<td>


<span class="status 
@if($service->status=='Completed')
completed

@elseif($service->status=='Pending')
pending

@elseif($service->status=='In Progress')
inprogress

@else
assigned

@endif
">


{{ $service->status }}


</span>


</td>



</tr>


@endforeach



</tbody>


</table>


</div>



</div>





</div>


</body>

</html>