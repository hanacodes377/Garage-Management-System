<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Revenue Report</title>

    <style>
/*==========================================
        MERIT MOTRONIC DARK THEME
==========================================*/

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#0b0f14;
    color:#f8fafc;
}

.container-fluid{
    width:95%;
    max-width:1600px;
    margin:30px auto;
}

/*================ HEADER ================*/

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    flex-wrap:wrap;
    gap:15px;
}

h3{
    font-size:32px;
    font-weight:700;
    color:#22c55e;
}

.text-muted{
    color:#94a3b8;
}

/*================ BUTTONS ================*/

.btn{
    border:none;
    border-radius:10px;
    padding:12px 22px;
    cursor:pointer;
    color:#fff;
    font-weight:600;
    transition:.3s;
}

.btn:hover{
    transform:translateY(-3px);
}

.header-buttons{
    display:flex;
    gap:12px;
    align-items:center;
    flex-wrap:wrap;
}

.btn-dashboard{
    background:linear-gradient(135deg,#16a34a,#22c55e);
    color:#fff;
    text-decoration:none;
    border-radius:10px;
    padding:12px 22px;
    font-weight:600;
    transition:.3s;
    display:flex;
    align-items:center;
    gap:8px;
}

.btn-dashboard:hover{
    background:linear-gradient(135deg,#15803d,#16a34a);
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(34,197,94,.35);
}

.btn-primary{
    background:#16a34a;
}

.btn-primary:hover{
    background:#22c55e;
     transform:translateY(-3px);
}

.btn-secondary{
    background:#374151;
}

.btn-secondary:hover{
    background:#4b5563;
}

.btn-danger{
    background:#dc2626;
}

.btn-danger:hover{
    background:#ef4444;
}

/*================ CARDS ================*/

.card{
    background:#111827;
    border:1px solid #1f2937;
    border-radius:18px;
    padding:25px;
    margin-bottom:25px;
    box-shadow:0 12px 30px rgba(0,0,0,.45);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
    border-color:#22c55e;
}

.card h5{
    color:#22c55e;
    margin-bottom:20px;
}

/*================ FILTER ================*/

.row{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
}

label{
    display:block;
    margin-bottom:8px;
    color:#cbd5e1;
    font-size:14px;
}

.form-control,
.form-select{
    width:100%;
    padding:12px;
    background:#0f172a;
    color:white;
    border:1px solid #334155;
    border-radius:10px;
    outline:none;
}

.form-control:focus,
.form-select:focus{
    border-color:#22c55e;
    box-shadow:0 0 12px rgba(34,197,94,.35);
}

/*================ SUMMARY CARDS ================*/

.summary{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.summary-card{
    background:linear-gradient(145deg,#111827,#1f2937);
    border:1px solid #1f2937;
    border-radius:18px;
    padding:25px;
    transition:.3s;
    position:relative;
    overflow:hidden;
}

.summary-card:hover{
    transform:translateY(-6px);
    border-color:#22c55e;
}

.summary-card::before{
    content:"";
    position:absolute;
    left:0;
    top:0;
    width:6px;
    height:100%;
    background:#22c55e;
}

.summary-card h6{
    color:#94a3b8;
    margin-bottom:12px;
    text-transform:uppercase;
    font-size:13px;
}

.summary-card h2{
    color:white;
    font-size:32px;
    font-weight:700;
}

/*================ CHART ================*/

.chart-card{
    background:#111827;
    border-radius:18px;
    padding:20px;
    margin-bottom:25px;
    border:1px solid #1f2937;
    height:380px;   /* Change this value */
}

canvas{
    width:100%;
    height:380px !important;   /* Smaller graph */
}

/*================ TABLE ================*/

.table-responsive{
    overflow:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#16a34a;
}

thead th{
    color:white;
    padding:16px;
    font-size:14px;
}

tbody td{
    background:#111827;
    color:#e5e7eb;
    padding:14px;
    border-bottom:1px solid #1f2937;
    text-align:center;
}

tbody tr:hover td{
    background:#17212e;
}

/*================ BADGES ================*/

.badge{
    padding:7px 14px;
    border-radius:20px;
    color:white;
    font-size:12px;
}

.bg-success{
    background:#16a34a;
}

.bg-warning{
    background:#f59e0b;
    color:black;
}

.bg-danger{
    background:#dc2626;
}

/*================ SCROLLBAR ================*/

::-webkit-scrollbar{
    width:8px;
}

::-webkit-scrollbar-thumb{
    background:#22c55e;
    border-radius:20px;
}

::-webkit-scrollbar-track{
    background:#0b0f14;
}

/*================ RESPONSIVE ================*/

@media(max-width:768px){

.header{
    flex-direction:column;
    align-items:flex-start;
}

.summary{
    grid-template-columns:1fr;
}

.btn{
    width:100%;
    margin-top:10px;
}

}
</style>

</head>
<body>
    
<div class="container-fluid ">


<div class="header">

<div>
<h3>
<i class="fa fa-chart-line text-primary"></i>
Revenue Report
</h3>

<p class="text-muted">
Merit Motronic Garage - Sales & Payment Analytics
</p>
</div>


<div class="header-buttons">

    <a href="/reports" class="btn btn-dashboard">
            <i class="fa fa-arrow-left"></i>
            Back to Report
        </a>


<button onclick="window.print()" 
class="btn btn-secondary">

<i class="fa fa-print"></i>
Print

</button>


</div>


</div>



<!-- FILTER -->


<div class="card">

<h5>
<i class="fa fa-filter text-primary"></i>
Filter Invoice Records
</h5>


<form method="GET">

<div class="row g-3">


<div class="col-md-3">

<label>
From Date
</label>

<input type="date"
name="from_date"
class="form-control">

</div>



<div class="col-md-3">

<label>
To Date
</label>

<input type="date"
name="to_date"
class="form-control">

</div>



<div class="col-md-3">

<label>
Payment Status
</label>

<select name="status"
class="form-select">


<option value="">
All Payments
</option>


<option value="Paid">
Paid
</option>


<option value="Pending">
Pending
</option>


<option value="Due">
Due
</option>


</select>

</div>



<div class="col-md-3">

<label>
&nbsp;
</label>

<button class="btn btn-primary w-100">

<i class="fa fa-search"></i>
Search

</button>

</div>


</div>

</form>


</div>





<!-- SUMMARY -->


<div class="summary">


<div class="col-md-4">

<div class="summary-card">

<h6>
Total Revenue
</h6>

<h2 class="text-primary">

Rs.
{{ number_format($totalSales ?? 0,2) }}

</h2>

</div>

</div>



<div class="col-md-4">

<div class="summary-card">

<h6>
Total Paid
</h6>

<h2 class="text-success">

Rs.
{{ number_format($totalPaid ?? 0,2) }}

</h2>

</div>

</div>




<div class="col-md-4">

<div class="summary-card">

<h6>
Outstanding Due
</h6>

<h2 class="text-danger">

Rs.
{{ number_format($totalDue ?? 0,2) }}

</h2>

</div>

</div>


</div>







<!-- CHART -->


<div class="card">


<h5>
<i class="fa fa-chart-area text-primary"></i>

Monthly Revenue Overview

</h5>


<canvas id="revenueChart"></canvas>


</div>






<!-- INVOICE LIST -->


<div class="card shadow p-4">


<h5 class="mb-3">

<i class="fa fa-file-invoice"></i>

Invoice Payment History

</h5>



<div class="table-responsive">


<table class="table table-bordered">


<thead class="table-dark">


<tr>

<th>
Invoice
</th>


<th>
Customer
</th>


<th>
Vehicle
</th>


<th>
Total
</th>


<th>
Paid
</th>


<th>
Due
</th>


<th>
Status
</th>

<th>
Payment Method
</th>

<th>
Date
</th>


</tr>


</thead>




<tbody>


@forelse($invoices as $invoice)


<tr>


<td>

INV-{{ $invoice->id }}

</td>



<td>

{{ $invoice->service->customer->name ?? 'N/A' }}

</td>



<td>

{{ $invoice->service->vehicle->vehicle_number ?? 'N/A' }}

</td>




<td>

Rs.
{{ number_format($invoice->grand_total,2) }}

</td>




<td class="text-success">

Rs.
{{ number_format($invoice->paid_amount,2) }}

</td>




<td class="text-danger">

Rs.
{{ number_format($invoice->due_amount,2) }}

</td>




<td>


@if($invoice->payment_status=="Paid")

<span class="badge bg-success">
Paid
</span>


@elseif($invoice->payment_status=="Pending")


<span class="badge bg-warning">
Pending
</span>


@else


<span class="badge bg-danger">
Due
</span>


@endif


</td>

<td>

@if($invoice->payment_method == "Cash")


<i class="fa fa-money-bill"></i>
Cash



@elseif($invoice->payment_method == "Card")

<i class="fa fa-credit-card"></i>
Card



@elseif($invoice->payment_method == "Bank Transfer")

<i class="fa fa-building-columns"></i>
Bank Transfer



@else


N/A


@endif

</td>


<td>

{{ $invoice->created_at->format('Y-m-d') }}

</td>


</tr>



@empty


<tr>

<td colspan="9" class="text-center">

No Invoice Data Available

</td>

</tr>


@endforelse


</tbody>


</table>


</div>


</div>


</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>

const ctx = document.getElementById('revenueChart');


new Chart(ctx, {

    type:'line',

    data:{

        labels:@json($chartLabels),


        datasets:[{

            label:'Revenue (Rs)',

            data:@json($chartData),


            borderWidth:3,

            tension:0.4

        }]

    },


    options:{

        responsive:true,


        plugins:{

            legend:{
                display:true
            }

        }

    }


});


</script>

</body>
</html>