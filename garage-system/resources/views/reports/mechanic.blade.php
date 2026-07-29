<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mechanic Performance Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
color:#fff;
}

/* Container */

.container-fluid{
padding:30px;
}

/* Header */

h2{
font-weight:700;
color:#fff;
}

.text-muted{
color:#9ca3af!important;
}

/* Cards */

.report-card{
height:130px;
display:flex;
align-items:center;
gap:20px;
padding:25px;
border-radius:18px;
color:white;
box-shadow:0 12px 30px rgba(0,0,0,.45);
transition:.3s;
}

.report-card:hover{
transform:translateY(-6px);
}

.card-icon{
width:70px;
height:70px;
display:flex;
justify-content:center;
align-items:center;
border-radius:50%;
background:rgba(255,255,255,.18);
font-size:30px;
}

.report-card h3{
font-size:32px;
font-weight:700;
margin:0;
}

.report-card p{
margin-top:8px;
color:#dbeafe;
}

/* Colors */

.blue{
background:linear-gradient(135deg,#3b82f6,#1e3a8a);
}

.sky{
background:linear-gradient(135deg,#38bdf8,#0369a1);
}

.navy{
background:linear-gradient(135deg,#2563eb,#172554);
}

.darkblue{
background:linear-gradient(135deg,#60a5fa,#1d4ed8);
}

/* Card */

.card{
background:#0b1220;
border:1px solid #1e293b;
border-radius:18px;
overflow:hidden;
box-shadow:0 10px 30px rgba(0,0,0,.35);
margin-bottom:25px;
}

.card-header{
background:#111827;
color:white;
padding:18px;
font-weight:600;
border-bottom:1px solid #2563eb;
}

.card-body{
padding:25px;
}

/* Form */

label{
margin-bottom:8px;
color:#cbd5e1;
font-weight:500;
}

.form-control,
.form-select{
background:#111827;
border:1px solid #334155;
color:white;
padding:12px;
border-radius:10px;
}

.form-control:focus,
.form-select:focus{
background:#111827;
color:white;
border-color:#38bdf8;
box-shadow:none;
}

/* Buttons */

.btn{
padding:10px 22px;
font-weight:600;
border-radius:10px;
}

.btn-primary{
background:#2563eb;
border:none;
}

.btn-primary:hover{
background:#1d4ed8;
}

.btn-secondary{
background:#334155;
border:none;
}

.btn-dark{
background:#111827;
border:1px solid #38bdf8;
color:white;
}

.btn-dark:hover{
background:#38bdf8;
color:black;
}

/* Table */

.table{
color:white;
margin-bottom:0;
}

.table thead th{
background:#172554!important;
color:white;
padding:15px;
border:none;
}

.table tbody tr{
background:#0b1220;
border-bottom:1px solid #1e293b;
}

.table tbody tr:hover{
background:#13203b;
}

.table td{
padding:15px;
vertical-align:middle;
color:rgb(7, 7, 7);
}

/* Completion Badge */

.rate{
padding:8px 15px;
border-radius:20px;
font-size:13px;
font-weight:600;
}

.high{
background:#16a34a;
color:white;
}

.medium{
background:#f59e0b;
color:white;
}

.low{
background:#dc2626;
color:white;
}

@media print{

.btn,
form{
display:none;
}

body{
background:white;
color:black;
}

}

</style>

</head>

<body>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2>
Mechanic Performance Report
</h2>

<small class="text-muted">
Garage mechanic performance and job statistics
</small>

</div>

<a href="/reports"
           class="btn btn-dark">
            <i class="fas fa-arrow-left"></i>
            Back to Reports
        </a>

</div>

<div class="row g-4 mb-4">

<div class="col-lg-3 col-md-6">

<div class="report-card blue">

<div class="card-icon">

<i class="fas fa-users"></i>

</div>

<div>

<h3>{{ $totalMechanics }}</h3>

<p>Total Mechanics</p>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="report-card sky">

<div class="card-icon">

<i class="fas fa-tools"></i>

</div>

<div>

<h3>{{ $assignedJobs }}</h3>

<p>Assigned Jobs</p>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="report-card navy">

<div class="card-icon">

<i class="fas fa-check-circle"></i>

</div>

<div>

<h3>{{ $completedJobs }}</h3>

<p>Completed Jobs</p>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="report-card darkblue">

<div class="card-icon">

<i class="fas fa-clock"></i>

</div>

<div>

<h3>{{ $pendingJobs }}</h3>

<p>Pending Jobs</p>

</div>

</div>

</div>

</div>

<div class="card">

<div class="card-header">

<i class="fas fa-filter"></i>

Filter Report

</div>

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-4">

<label>From Date</label>

<input type="date" name="from" class="form-control">

</div>

<div class="col-md-4">

<label>To Date</label>

<input type="date" name="to" class="form-control">

</div>

<div class="col-md-4">

<label>Mechanic</label>

<select name="mechanic" class="form-select">

<option value="">All Mechanics</option>

@foreach($services->pluck('mechanic')->unique() as $mechanic)

<option value="{{ $mechanic }}">{{ $mechanic->name}}</option>

@endforeach

</select>

</div>

</div>

<br>

<button class="btn btn-primary">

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

<!-- PERFORMANCE TABLE -->

<div class="card">

    <div class="card-header">

        <i class="fas fa-chart-line"></i>

        Mechanic Performance

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th></th>

                    <th>Mechanic</th>

                    <th>Total Jobs</th>

                    <th>Completed</th>

                    <th>Pending</th>

                    <th>Completion Rate</th>

                </tr>

            </thead>

            <tbody>

            @forelse($mechanics as $mechanic)

            @php

                $rate = $mechanic->total_jobs > 0
                    ? round(($mechanic->completed_jobs / $mechanic->total_jobs) * 100)
                    : 0;

            @endphp

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>

                    <i class="fas fa-user-cog text-info"></i>

                    {{ $mechanic->mechanic->name }}

                </td>

                <td>

                    {{ $mechanic->total_jobs }}

                </td>

                <td>

                    <span class="badge bg-success">

                        {{ $mechanic->completed_jobs }}

                    </span>

                </td>

                <td>

                    <span class="badge bg-warning text-dark">

                        {{ $mechanic->pending_jobs }}

                    </span>

                </td>

                <td>

                    @if($rate >= 80)

                        <span class="rate high">

                            {{ $rate }}%

                        </span>

                    @elseif($rate >= 50)

                        <span class="rate medium">

                            {{ $rate }}%

                        </span>

                    @else

                        <span class="rate low">

                            {{ $rate }}%

                        </span>

                    @endif

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6" class="text-center py-4">

                    No mechanic records found.

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>


<!-- TOP PERFORMER -->

@php

$top = $mechanics->sortByDesc('completed_jobs')->first();

@endphp

@if($top)

<div class="card mt-4">

    <div class="card-header">

        <i class="fas fa-trophy text-warning"></i>

        Top Performing Mechanic

    </div>

    <div class="card-body">

        @php

        $topRate = $top->total_jobs > 0
            ? round(($top->completed_jobs / $top->total_jobs) * 100)
            : 0;

        @endphp

        <div class="row text-center">

            <div class="col-md-3">

                <h5 class="text-info">

                    {{ $top->mechanic->name }}

                </h5>

                <small class="text-muted">

                    Mechanic

                </small>

            </div>

            <div class="col-md-3">

                <h4 class="text-primary">

                    {{ $top->total_jobs }}

                </h4>

                <small class="text-muted">

                    Assigned Jobs

                </small>

            </div>

            <div class="col-md-3">

                <h4 class="text-success">

                    {{ $top->completed_jobs }}

                </h4>

                <small class="text-muted">

                    Completed

                </small>

            </div>

            <div class="col-md-3">

                <h4 class="text-warning">

                    {{ $topRate }}%

                </h4>

                <small class="text-muted">

                    Completion Rate

                </small>

            </div>

        </div>

    </div>

</div>

@endif

</div>

</body>

</html>