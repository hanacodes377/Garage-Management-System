<!DOCTYPE html>
<html>

<head>

<title>Mechanics</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}


body{

    background:#070d14;
    color:white;
    font-family:'Segoe UI',sans-serif;

}


/* MAIN CONTAINER */

.container{

    background:#08111d;
    margin-top:50px;
    padding:35px;
    border-radius:20px;
    border:1px solid #1b2a3d;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);

}



/* TITLE */

h2{

    color:#f0b429;
    font-weight:700;
    margin-bottom:25px;

}


h2 i{

    margin-right:10px;

}



/* BUTTON AREA */

.mb-3{

    display:flex;
    gap:15px;

}


/* BACK BUTTON */

.btn-secondary{

    background:#1b2a3d;
    border:none;
    padding:10px 20px;
    border-radius:10px;
    color:white;
    transition:.3s;

}


.btn-secondary:hover{

    background:#34495e;
    color:white;

}



/* ADD BUTTON */

.btn-warning{

    background:#f0b429;
    border:none;
    color:black;
    font-weight:700;
    padding:10px 20px;
    border-radius:10px;
    transition:.3s;

}


.btn-warning:hover{

    background:#ffca3a;
    transform:translateY(-3px);

}



/* TABLE */

.table{

    margin-top:30px;
    border-radius:15px;
    overflow:hidden;

}



.table-dark{

    background:#101b2b;

}


.table thead{

    background:#f0b429;
    color:black;

}


.table th{

    padding:15px;
    font-weight:700;
    border:none;

}


.table td{

    padding:15px;
    color:#ddd;
    vertical-align:middle;
    border-bottom:1px solid #1b2a3d;

}


/* TABLE ROW HOVER */

.table tbody tr{

    transition:.3s;

}


.table tbody tr:hover{

    background:#172436;

    transform:scale(1.01);

}



/* STATUS BADGE */

.badge{

    padding:8px 15px;
    border-radius:20px;
    font-size:13px;

}


.bg-success{

    background:#22c55e !important;

}


.bg-danger{

    background:#ef4444 !important;

}



/* DELETE BUTTON */

.btn-danger{

    background:#dc2626;
    border:none;
    padding:8px 18px;
    border-radius:8px;
    transition:.3s;

}


.btn-danger:hover{

    background:#ff0000;
    transform:translateY(-2px);

}



/* RESPONSIVE */

@media(max-width:768px){

.container{

    padding:20px;

}


.mb-3{

    flex-direction:column;

}


.table{

    font-size:14px;

}

}


</style>


</head>


<body class="bg-dark text-white">


<div class="container mt-5">


<h2>
<i class="fa fa-wrench"></i>
Mechanics Management
</h2>


<div class="mb-3">

<a href="/admin"
class="btn btn-secondary">

<i class="fa fa-arrow-left"></i>
Back to Dashboard

</a>


<a href="/mechanics/create"
class="btn btn-warning">

<i class="fa fa-user-plus"></i>
Add Mechanic

</a>

</div>


<table class="table table-dark">

<tr>

<th>Name</th>
<th>Phone</th>
<th>Specialization</th>
<th>Status</th>


</tr>


@foreach($mechanics as $mechanic)

<tr>

<td>
{{ $mechanic->name }}
</td>


<td>
{{ $mechanic->phone }}
</td>


<td>
{{ $mechanic->specialization }}
</td>


<td>

@if($mechanic->status=="Available")

<span class="badge bg-success">
Available
</span>

@else

<span class="badge bg-danger">
Busy
</span>

@endif

</td>





</tr>

@endforeach


</table>


</div>


</body>

</html>