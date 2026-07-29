<!DOCTYPE html>
<html>

<head>

<title>Edit Appointment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


<style>


*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}


body{

    background:#050505;
    color:white;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

}



/* Main Card */

.edit-card{

    width:500px;
    background:#111;
    padding:35px;
    border-radius:20px;

    box-shadow:
    0 0 30px rgba(0,234,255,0.15);

    border:1px solid #222;

    animation:fade .6s ease;

}



@keyframes fade{

from{

opacity:0;
transform:translateY(40px);

}

to{

opacity:1;
transform:translateY(0);

}

}



/* Title */


h2{

text-align:center;
color:#00eaff;
font-weight:700;
margin-bottom:30px;

}



.subtitle{

text-align:center;
color:#999;
margin-bottom:25px;

}



/* Labels */


label{

color:#00eaff;
font-weight:600;
margin-bottom:8px;

}



/* Inputs */


.form-control,
.form-select{

background:#1b1b1b;
border:1px solid #333;

color:white;

padding:13px;

border-radius:10px;

}



.form-control:focus,
.form-select:focus{

background:#1b1b1b;
color:white;

border-color:#00eaff;

box-shadow:0 0 10px rgba(0,234,255,.4);

}



input[readonly]{

color:#aaa;

}



/* Buttons */


.btn-update{

width:100%;
padding:13px;

background:#00eaff;
color:black;

border:none;
border-radius:12px;

font-weight:bold;
font-size:16px;

transition:.3s;

}



.btn-update:hover{

background:#00bcd4;

transform:translateY(-2px);

}



.btn-back{

display:block;
text-align:center;

margin-top:15px;

color:#00eaff;
text-decoration:none;

}


.btn-back:hover{

color:white;

}




/* Status colors */


.status-info{

margin-top:20px;
padding:12px;

background:#0b2025;

border-left:4px solid #00eaff;

border-radius:8px;

color:#aaa;

}




</style>


</head>



<body>



<div class="edit-card">



<h2>

<i class="fa-solid fa-calendar-check"></i>

Edit Appointment

</h2>


<p class="subtitle">
Update customer appointment status
</p>




<form action="{{ route('appointments.update',$appointment->id) }}" method="POST">


@csrf

@method('PUT')



<div class="mb-4">


<label>

<i class="fa fa-user"></i>
Customer Name

</label>


<input type="text"
class="form-control"
value="{{ $appointment->customer_name }}"
readonly>


</div>




<div class="mb-4">


<label>

<i class="fa fa-car"></i>
Vehicle Number

</label>


<input type="text"
class="form-control"
value="{{ $appointment->vehicle_number }}"
readonly>


</div>





<div class="mb-4">


<label>

<i class="fa fa-list"></i>
Service Type

</label>


<input type="text"
class="form-control"
value="{{ $appointment->service_type }}"
readonly>


</div>





<div class="mb-4">


<label>

<i class="fa fa-circle-check"></i>
Appointment Status

</label>



<select name="status" class="form-select">

<option value="Pending"
{{ $appointment->status == 'Pending' ? 'selected':'' }}>
Pending
</option>


<option value="Confirmed"
{{ $appointment->status == 'Confirmed' ? 'selected':'' }}>
Confirmed
</option>


<option value="Completed"
{{ $appointment->status == 'Completed' ? 'selected':'' }}>
Completed
</option>


<option value="Cancelled by Receptionist"
{{ $appointment->status == 'Cancelled by Receptionist' ? 'selected':'' }}>
Cancelled
</option>


</select>


</div>





<div class="status-info">

<i class="fa fa-info-circle"></i>

Current Status :

<strong>
{{ ucfirst($appointment->status) }}
</strong>

</div>




<br>



<button class="btn-update">

<i class="fa fa-save"></i>

Update Appointment

</button>



<a href="{{ route('appointments.admin_index') }}"
class="btn-back">

← Back to Appointment List

</a>



</form>



</div>




</body>

</html>