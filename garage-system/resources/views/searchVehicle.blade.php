<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vehicle Details</title>
    <style>
body{
    background:#071426;
    font-family:'Segoe UI',sans-serif;
    padding:40px;
}

.bill{
    max-width:750px;
    margin:auto;
    background:#fff;
    color:#222;
    padding:40px;
    border-radius:15px;
    box-shadow:0 15px 40px rgba(0,0,0,0.3);
    border-top:8px solid #0d6efd;
}

/* Header */
.header{
    text-align:center;
    padding-bottom:20px;
    border-bottom:2px solid #e5e7eb;
}

.header h1{
    color:#0d2b5e;
    font-size:38px;
    margin:0;
    font-weight:700;
    letter-spacing:2px;
}

.header p{
    color:#6b7280;
    margin:5px 0;
    font-size:15px;
}

.header h3{
    margin-top:15px;
    background:#0d2b5e;
    color:white;
    display:inline-block;
    padding:10px 25px;
    border-radius:30px;
}

/* Section Titles */
.section-title{
    margin-top:30px;
    margin-bottom:15px;
    background:#0d2b5e;
    color:white;
    padding:10px 20px;
    border-radius:8px;
    font-size:18px;
    font-weight:600;
}

/* Detail Rows */
.row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 10px;
    border-bottom:1px solid #e5e7eb;
}

.row:hover{
    background:#f8fafc;
    transition:0.3s;
}

.row span:first-child{
    font-weight:600;
    color:#0d2b5e;
    width:40%;
}

.row span:last-child{
    width:60%;
    text-align:right;
    color:#333;
}

/* Divider */
hr{
    border:none;
    border-top:1px dashed #cbd5e1;
    margin:25px 0;
}

/* Footer */
.footer{
    text-align:center;
    margin-top:40px;
    padding-top:20px;
    border-top:2px solid #e5e7eb;
}

.footer p{
    color:#6b7280;
    font-style:italic;
}

/* Print Button */
.print-btn{
    margin-top:20px;
    margin-right: 20px;
    background:#0d2b5e;
    color:white;
    border:none;
    padding:14px 30px;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    font-weight:600;
    transition:0.3s;
}

.print-btn:hover{
    background:#17408b;
    transform:translateY(-2px);
}

.btn-back{
    margin-top:20px;
    margin-left: 30px;
    background:#0d2b5e;
    color:white;
    border:none;
    padding:14px 30px;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    font-weight:600;
    transition:0.3s;
}

.btn-back:hover{
    background:#17408b;
    transform:translateY(-2px);
}

/* Status Colors */
.status-completed{
    color:#198754;
    font-weight:bold;
}

.status-progress{
    color:#0d6efd;
    font-weight:bold;
}

.status-pending{
    color:#ffc107;
    font-weight:bold;
}

/* Print */
@media print{
    body{
        background:white;
        padding:0;
    }

    .bill{
        box-shadow:none;
        border-top:none;
        max-width:100%;
    }

    .print-btn{
        display:none;
    }
}

</style>
</head>
<body>
    @if($vehicle)
    <div class="bill">

        <div class="header">
    <h1>MERIT MOTRONIC</h1>
    <p>Automobile service operations platform</p>
    <h3>Vehicle Information</h3>
        </div>

   
    <hr>
        <h3 class="section-title">Vehicle Details</h3>
    <div class="row">
            <span>Vehicle Numer</span>
            <span>{{ $vehicle->vehicle_number }}</span>
    </div>

       <div class="row">
            <span>Model</span>
            <span>{{ $vehicle->model }}</span>
       </div>

        <div class="row">
            <span>Year</span>
            <span>{{ $vehicle->services->last()?->year?? 'No Services Record' }}</span>
        </div>


        <div class="row">
            <span>Mileage</span>
            <span>{{ $vehicle->services->last()?->mileage?? 'No Services Record' }}</span>
        </div>
        
       <h3 class="section-title">Owner Details</h3>
        <div class="row">
            <span>Owner Name</span>
            <span>{{ $vehicle->customer->name }}</span>
        </div>

        <div class="row">
            <span>Phone</span>
            <span>{{ $vehicle->customer->phone }}</span>
        </div>
          
        <h3 class="section-title">Vehicle Receiver Details</h3>
        <div class="row">
            <span> Contact name</span>
             <span>{{ $vehicle->contact_name}}</span>
        </div>
        
        <div class="row">
            <span> Contact phone </span>
            <span>{{ $vehicle->contact_phone }}</span>
        </div>

        <div class="row">
            <span>Relationship</span>
            <span>{{ $vehicle->relationship }}</span>
        </div>


        <h3 class="section-title">Latest Service Details</h3>
        <div class="row">
        <span>Service Type</span>
        <span>{{ $vehicle->services->sortByDesc('created_at')->first()?->service_type ?? 'No Service Record' }}</span>
    </div>

         <div class="row">
            <span>Service Date</span>
            <span>{{ $vehicle->services->sortByDesc('created_at')->first()?->service_date ?? 'No Service Record' }}
            </span>
         </div>

 
         <div class="row">
            <span>Status</span>
            <span>{{ $vehicle->services->sortByDesc('created_at')->first()?->status ?? 'No Service Record' }}
            </span>
         </div>
        
         <div class="footer">
        <p>Thank you for choosing Merit Motronic</p>
    

    <button onclick="window.print()" class="print-btn">
        Print
    </button>

     <a href="/receptionist"
           class="btn btn-back"
           style="text-decoration:none;">
            Back
        </a>
 </div>
</div>
</div>

    @else
    <h3>Vehicle not Found</h3>
    @endif
</body>
</html>