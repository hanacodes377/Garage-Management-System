<!DOCTYPE html>
<html lang="en">

<head>

<title>Appointment Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<style>

body{

    background:#09090b;
    color:#ffffff;
    font-family:'Segoe UI',sans-serif;

}


.container-fluid{

    padding:30px;

}


/* HEADINGS */

h2,h5{

    color:#f8fafc;
    font-weight:700;

}


.text-muted{

    color:#9ca3af!important;

}

.text-fill{
    color: #71717a;
}

/* REPORT SMALL CARDS */

.report-card{

    background:#18181b;

    border:1px solid #27272a;

    border-radius:18px;

    padding:18px;

    display:flex;

    align-items:center;

    gap:18px;

    height:120px;

    transition:.3s;

}



.report-card:hover{

    transform:translateY(-5px);

    border-color:#71717a;

    box-shadow:
    0 10px 30px rgba(0,0,0,.6);

}



.icon{

    width:55px;

    height:55px;

    border-radius:50%;

    background:#27272a;

    color:#e5e7eb;

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:22px;

}



.report-card h3{

    margin:0;

    color:#ffffff;

    font-size:26px;

}



.report-card p{

    margin:0;

    color:#a1a1aa;

}





/* MAIN CARDS */


.card{

    background:#111111;

    border:1px solid #27272a;

    border-radius:18px;

    padding:20px;

    color:white;

    box-shadow:

    0 10px 25px rgba(0,0,0,.5);

}



.card:hover{

    border-color:#52525b;

}




/* INPUT */


.form-control,
.form-select{


    background:#18181b;

    border:1px solid #3f3f46;

    color:white;

    border-radius:10px;

}



.form-control:focus,
.form-select:focus{


    background:#18181b;

    color:white;

    border-color:#a1a1aa;

    box-shadow:none;

}


/* BUTTON */


.btn-filter{

    background:#52525b;

    border:none;

}



.btn-filter:hover{

    background:#71717a;

}



.btn-dark{

    background:#000;

    border:1px solid #3f3f46;

}





/* TABLE */


.table{

    color:white;

}



.table thead th{


    background:#27272a;

    color:#f8fafc;

    text-align:center;

}



.table tbody td{


    background:#18181b;

    color:#d4d4d8;

    text-align:center;

    border-color:#27272a;

}



.table tbody tr:hover td{


    background:#27272a;

}



/* BADGES */


.badge{

    padding:8px 15px;

    border-radius:20px;

}


.bg-success{

    background:#52525b!important;

}



.bg-warning{

    background:#71717a!important;

    color:white!important;

}



.bg-danger{

    background:#3f3f46!important;

}



</style>

</head>


<body>


<div class="container-fluid">



<!-- HEADER -->

<div class="d-flex justify-content-between align-items-center mb-4">


<div>

<h2>

Appointment Report

</h2>


<p class="text-muted">

Merit Motronic Garage - Appointment Analysis

</p>

</div>
<button onclick="window.print()"
class="btn btn-dark">


<i class="fa fa-print"></i>

Print

</button>




</div>





<!-- SUMMARY -->


<div class="row g-4 mb-4">


<div class="col-md-3">

<div class="report-card">


<div class="icon">

<i class="fa fa-calendar"></i>

</div>


<div>

<h3>
{{ $totalAppointments }}
</h3>

<p>Total Appointments</p>

</div>


</div>

</div>




<div class="col-md-3">

<div class="report-card">


<div class="icon">

<i class="fa fa-clock"></i>

</div>


<div>

<h3>
{{ $pendingAppointments }}
</h3>

<p>Pending</p>

</div>


</div>

</div>




<div class="col-md-3">

<div class="report-card">


<div class="icon">

<i class="fa fa-check"></i>

</div>


<div>

<h3>
{{ $completedAppointments }}
</h3>

<p>Completed</p>

</div>


</div>

</div>




<div class="col-md-3">

<div class="report-card">


<div class="icon">

<i class="fa fa-xmark"></i>

</div>


<div>

<h3>
{{ $cancelledAppointments }}
</h3>

<p>Cancelled</p>

</div>


</div>

</div>



</div>








<!-- FILTER -->


<div class="card mb-4">


<h5>

<i class="fa fa-filter text-fill"></i>

Filter Appointment

</h5>


<form method="GET">


<div class="row g-3">


<div class="col-md-4">

<label>
From Date
</label>

<input type="date"
name="from"
class="form-control">


</div>



<div class="col-md-4">

<label>
To Date
</label>

<input type="date"
name="to"
class="form-control">


</div>




<div class="col-md-4">

<label>
Status
</label>


<select name="status"
class="form-select">


<option value="">
All
</option>


<option>
Pending
</option>


<option>
Completed
</option>


<option>
Cancelled
</option>


</select>


</div>


</div>


<br>


<button class="btn btn-filter">

<i class="fa fa-search"></i>

Search

</button>


</form>


</div>







<!-- CHARTS -->


<div class="row g-4 mb-4">


<div class="col-md-8">


<div class="card">


<h5>

Monthly Appointment Growth

</h5>


<canvas id="appointmentChart"></canvas>


</div>


</div>





<div class="col-md-4">


<div class="card">


<h5>

Appointment Status

</h5>


<canvas id="statusChart"></canvas>


</div>


</div>



</div>








<!-- TABLE -->


<div class="card">


<h5 class="mb-3">

Appointment Details

</h5>



<div class="table-responsive">


<table class="table table-bordered">


<thead>


<tr>

<th></th>

<th>Customer</th>

<th>Phone</th>

<th>Vehicle</th>

<th>Service</th>

<th>Date</th>

<th>Time</th>


</tr>


</thead>



<tbody>


@foreach($appointments as $appointment)


<tr>


<td>
{{ $loop->iteration }}
</td>


<td>
{{ $appointment->customer_name }}
</td>


<td>
{{ $appointment->phone }}
</td>


<td>
{{ $appointment->vehicle_number }}
</td>


<td>
{{ $appointment->service_type }}
</td>


<td>
{{ $appointment->preferred_date }}
</td>


<td>
{{ $appointment->preferred_time }}
</td>




</tr>


@endforeach


</tbody>


</table>


</div>


</div>




</div>







<script>


new Chart(

document.getElementById('appointmentChart'),

{


type:'line',


data:{


labels:@json($monthLabels),


datasets:[{

label:'Appointments',

data:@json($appointmentData),

borderWidth:3,

tension:.4

}]


},


options:{

responsive:true

}


});






new Chart(

document.getElementById('statusChart'),

{


type:'doughnut',


data:{


labels:[

'Pending',

'Completed',

'Cancelled'

],


datasets:[{

data:[

{{ $pendingAppointments }},

{{ $completedAppointments }},

{{ $cancelledAppointments }}

]


}]


}


});


</script>


</body>

</html>