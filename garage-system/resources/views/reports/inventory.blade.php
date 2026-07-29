<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Inventory Report</title>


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



.container-fluid{

    padding:30px;

}



/* HEADER */

h2{

    font-weight:700;

    color:white;

}


.text-muted{

    color:#9ca3af!important;

}




/* SUMMARY CARDS */


.report-card{

    height:130px;

    display:flex;

    align-items:center;

    gap:20px;

    padding:25px;

    border-radius:20px;

    color:white;

    border:1px solid #29200a;

    box-shadow:
    0 10px 30px rgba(0,0,0,.8);

    transition:.3s;

}



.report-card:hover{

    transform:translateY(-8px);

    box-shadow:
    0 15px 40px rgba(234,179,8,.35);

}



.report-card h3{

    margin:0;

    font-size:32px;

    font-weight:700;

}



.report-card p{

    margin-top:8px;

    color:#d1d5db;

}




.card-icon{

    width:70px;

    height:70px;

    display:flex;

    justify-content:center;

    align-items:center;

    border-radius:50%;

    background:#eab308;

    color:black;

    font-size:30px;

}





/* COLORS */


.yellow{

background:
linear-gradient(135deg,#eab308,#854d0e);

}


.green{

background:
linear-gradient(135deg,#ca8a04,#713f12);

}


.orange{

background:
linear-gradient(135deg,#f59e0b,#92400e);

}


.red{

background:
linear-gradient(135deg,#dc2626,#7f1d1d);

}







/* CARD */


.card{

    background:#0b0b0b;

    border:1px solid #29200a;

    border-radius:20px;

    overflow:hidden;

    box-shadow:
    0 10px 30px rgba(0,0,0,.7);

}



.card-header{

    background:#111111;

    color:white;

    padding:18px;

    font-weight:600;

    border-bottom:1px solid #eab308;

}



.card-body{

    padding:25px;

}







/* FILTER */


.form-control,
.form-select{


    background:#111111;

    color:white;

    border:1px solid #3f3f46;

    border-radius:10px;

    padding:12px;

}



.form-control:focus,
.form-select:focus{


    background:#111111;

    color:white;

    border-color:#eab308;

    box-shadow:
    0 0 10px rgba(234,179,8,.5);

}



label{

    color:#d1d5db;

    margin-bottom:8px;

}






/* BUTTONS */


.btn{

    padding:11px 22px;

    border-radius:10px;

    font-weight:600;

}



.btn-primary{

    background:#eab308;

    color:black;

    border:none;

}



.btn-primary:hover{

    background:#facc15;

}



.btn-secondary{

    background:#333;

    border:none;

}



.btn-dark{

    background:#111;

    border:1px solid #eab308;

}



.btn-dark:hover{

    background:#eab308;

    color:black;

}







/* TABLE */


.table{

    color:white;

}



.table thead th{


    background:#713f12!important;

    color:white;

    padding:15px;

    border:none;

}



.table tbody tr{


    background:#0b0b0b;

    border-bottom:1px solid #262626;

}



.table tbody tr:hover{


    background:#1c1605;

}



.table td{

    padding:15px;

    color:#0e0e0e;

    vertical-align:middle;

}






/* STOCK STATUS */


.stock{

    padding:7px 15px;

    border-radius:20px;

    font-size:13px;

    font-weight:600;

}



.available{

    background:#16a34a;

}



.low{

    background:#eab308;

    color:black;

}



.out{

    background:#dc2626;

}







/* PRINT */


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

<i class="fas fa-box text-warning"></i>

Inventory Report

</h2>


<small class="text-muted">

Spare parts stock monitoring and inventory analysis

</small>


</div>



<a href="/reports"
           class="btn btn-dark">
            <i class="fas fa-arrow-left"></i>
            Back to Reports
        </a>



</div>






<!-- SUMMARY CARDS -->


<div class="row g-4 mb-4">



<div class="col-lg-3 col-md-6">


<div class="report-card yellow">


<div class="card-icon">

<i class="fas fa-box"></i>

</div>


<div>

<h3>

{{ $totalItems }}

</h3>

<p>Total Items</p>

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

{{ $availableItems }}

</h3>

<p>Available Stock</p>

</div>


</div>


</div>





<div class="col-lg-3 col-md-6">


<div class="report-card orange">


<div class="card-icon">

<i class="fas fa-exclamation-triangle"></i>

</div>


<div>

<h3>

{{ $lowStock }}

</h3>

<p>Low Stock</p>

</div>


</div>


</div>





<div class="col-lg-3 col-md-6">


<div class="report-card red">


<div class="card-icon">

<i class="fas fa-times"></i>

</div>


<div>

<h3>

{{ $outStock }}

</h3>

<p>Out Of Stock</p>

</div>


</div>


</div>


</div>








<!-- FILTER -->


<div class="card mb-4">


<div class="card-header">

<i class="fas fa-filter"></i>

Filter Inventory


</div>


<div class="card-body">


<form method="GET">



<div class="row">


<div class="col-md-4">

<label>
Search Part
</label>


<input type="text"
name="search"
class="form-control"
placeholder="Part name">


</div>




<div class="col-md-4">


<label>
Category
</label>


<select name="category"
class="form-select">


<option value="">
All Categories
</option>


@foreach($categories as $category)

<option value="{{ $category->id }}">

{{ $category->name }}

</option>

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









<!-- TABLE -->


<div class="card">


<div class="card-header">


<i class="fas fa-list"></i>

Inventory Details


</div>




<div class="table-responsive">


<table class="table table-hover">


<thead>


<tr>

<th>#</th>

<th>Part Name</th>

<th>Category</th>

<th>Stock</th>

<th>Unit Price</th>

<th>Status</th>


</tr>


</thead>



<tbody>


@foreach($items as $item)


<tr>


<td>

{{ $loop->iteration }}

</td>


<td>

{{ $item->part_name }}

</td>


<td>

{{ $item->category->name ?? 'N/A' }}

</td>



<td>

{{ $item->stock }}

</td>


<td>

Rs. {{ number_format($item->unit_price,2) }}

</td>



<td>


@if($item->stock > 5)

<span class="stock available">

Available

</span>


@elseif($item->stock >= 1)


<span class="stock low">

Low Stock

</span>


@else


<span class="stock out">

Out Of Stock

</span>


@endif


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