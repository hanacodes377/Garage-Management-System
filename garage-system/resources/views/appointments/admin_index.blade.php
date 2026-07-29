<!DOCTYPE html>
<html>
<head>

<title>Appointment Management</title>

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
}


.container{
    margin-top:40px;
}


/* Header */

.header-box{

    background:#111;
    padding:25px;
    border-radius:15px;
    margin-bottom:30px;

    box-shadow:0 0 25px rgba(0,255,255,0.15);

    border-left:5px solid #00eaff;

}


.header-box h2{

    color:#00eaff;
    font-weight:700;

}


.header-box p{

    color:#aaa;

}



/* Table */

.table-card{

    background:#0d0d0d;
    padding:25px;
    border-radius:18px;

    border:1px solid #222;

}



.table thead th{

    color:#00eaff;
    padding:15px;

}



.table tbody td{

    color:#ddd;
    padding:15px;

    vertical-align:middle;

}



.table tbody tr:hover{

    background:#151515;

}



/* Status */

.status{

    padding:7px 15px;
    border-radius:20px;
    font-weight:bold;
    font-size:13px;

}


.pending{

    background:#ffc107;
    color:black;

}


.confirmed{

    background:#0dcaf0;
    color:black;

}


.completed{

    background:#00ff88;
    color:black;

}


.cancelled{

    background:#ff3b3b;
    color:white;

}



/* Buttons */


.btn{

    border-radius:8px;
    font-weight:600;

}



.edit-btn{

    background:#ffaa00;
    color:black;

}


.edit-btn:hover{

    background:#ffcc55;

}


.delete-btn{

    background:#ff1744;
    color:white;

}


.delete-btn:hover{

    background:#ff5252;

}



.action-btns{

    display:flex;
    gap:8px;
    justify-content:center;
    align-items:center;

}



.back-btn{

    background:#00eaff;
    color:black;
    font-weight:bold;

}



.empty{

    text-align:center;
    color:#888;
    padding:30px;

}



/* Modal */

.modal-content{

    border-radius:15px;
    border:1px solid #333;

}


.form-control{

    background:#222;
    color:white;
    border:1px solid #555;

}


.form-control:focus{

    background:#222;
    color:white;

}



</style>


</head>



<body>


<div class="container">


<div class="header-box">


<h2>

<i class="fa-solid fa-calendar-check"></i>

Appointment Management

</h2>


<p>
Manage customer online booking, update status and cancel appointments
</p>



<a href="/receptionist" class="btn back-btn">

<i class="fa fa-arrow-left"></i>

Back Dashboard

</a>


</div>





<div class="table-card">


<table class="table table-dark table-bordered">


<thead>

<tr>

<th>Customer</th>

<th>Phone</th>

<th>Vehicle</th>

<th>Service</th>

<th>Date</th>

<th>Time</th>

<th>Status</th>

<th>Reason</th>

<th>Action</th>


</tr>


</thead>




<tbody>



@forelse($appointments as $appointment)


<tr>



<td>
{{$appointment->customer_name}}
</td>



<td>
{{$appointment->phone}}
</td>



<td>
{{$appointment->vehicle_number}}
</td>



<td>
{{$appointment->service_type}}
</td>



<td>
{{$appointment->preferred_date}}
</td>



<td>
{{$appointment->preferred_time}}
</td>




<td>


@if($appointment->status == 'Pending')


<span class="status pending">
Pending
</span>


@elseif($appointment->status == 'Confirmed')


<span class="status confirmed">
Confirmed
</span>


@elseif($appointment->status == 'Completed')


<span class="status completed">
Completed
</span>


@else


<span class="status cancelled">
{{$appointment->status}}
</span>


@endif



</td>

<td>

@if(
    $appointment->status == 'Cancelled by Customer' ||
    $appointment->status == 'Cancelled by Receptionist'
)

<button
    class="btn btn-info btn-sm"
    data-bs-toggle="modal"
    data-bs-target="#reasonModal{{$appointment->id}}">

    <i class="fa fa-eye"></i>
    View Reason

</button>

@else

<span class="text-secondary">-</span>

@endif

</td>





<td class="action-btns">


<a href="{{route('appointments.edit',$appointment->id)}}"
class="btn edit-btn btn-sm">

<i class="fa fa-pen"></i>

</a>





<button type="button"

class="btn btn-danger btn-sm"

data-bs-toggle="modal"

data-bs-target="#cancelModal{{$appointment->id}}">


<i class="fa fa-times"></i>


</button>





<form action="{{route('appointments.destroy',$appointment->id)}}"

method="POST">


@csrf

@method('DELETE')


<button class="btn delete-btn btn-sm"

onclick="return confirm('Delete appointment?')">


<i class="fa fa-trash"></i>


</button>


</form>



</td>



</tr>



@empty


<tr>

<td colspan="9" class="empty">

No appointments found

</td>

</tr>


@endforelse



</tbody>


</table>



</div>




<!-- CANCEL MODALS OUTSIDE TABLE -->


@foreach($appointments as $appointment)



<div class="modal fade"

id="cancelModal{{$appointment->id}}">



<div class="modal-dialog">



<div class="modal-content bg-dark text-white">



<div class="modal-header">


<h5>

Cancel Appointment

</h5>



<button type="button"

class="btn-close btn-close-white"

data-bs-dismiss="modal">


</button>


</div>





<form action="{{route('appointment.receptionist.cancel',$appointment->id)}}"

method="POST">


@csrf




<div class="modal-body">



<p>

Customer:

<strong>

{{$appointment->customer_name}}

</strong>


</p>




<label>

Cancellation Reason

</label>



<textarea

name="reason"

class="form-control"

rows="4"

placeholder="Enter reason..."

required></textarea>



</div>






<div class="modal-footer">


<button type="button"

class="btn btn-secondary"

data-bs-dismiss="modal">


Close


</button>




<button class="btn btn-danger">


Confirm Cancel


</button>



</div>




</form>




</div>


</div>


</div>



@endforeach

@foreach($appointments as $appointment)

<div class="modal fade"
     id="reasonModal{{$appointment->id}}"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content bg-dark text-white">

            <div class="modal-header">

                <h5 class="modal-title">
                    <i class="fa fa-circle-info text-warning"></i>
                    Cancellation Details
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <strong>Customer Name</strong><br>
                    {{ $appointment->customer_name }}
                </div>

                <div class="mb-3">
                    <strong>Vehicle Number</strong><br>
                    {{ $appointment->vehicle_number }}
                </div>

                <div class="mb-3">
                    <strong>Cancelled By</strong><br>

                   @if($appointment->status == 'Cancelled by Customer')

    <span class="badge bg-danger">
        Customer
    </span>

@elseif($appointment->status == 'Cancelled by Receptionist')

    <span class="badge bg-warning text-dark">
        Receptionist
    </span>

@endif

                </div>

                <div class="mb-3">

                    <strong>Reason</strong>

                    <div class="p-3 mt-2 rounded bg-secondary">

                        {{ $appointment->reason }}

                    </div>

                </div>

                <div class="mb-3">

                    <strong>Cancelled Date</strong><br>

                    @if($appointment->cancelled_at)

                        {{ \Carbon\Carbon::parse($appointment->cancelled_at)->format('d M Y h:i A') }}

                    @else

                        -

                    @endif

                </div>

            </div>

            <div class="modal-footer">

                <button class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Close

                </button>

            </div>

        </div>

    </div>

</div>

@endforeach



</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>


</html>