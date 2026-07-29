<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>All Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
<style>
body{
    background:#071426;
    color:#fff;
    font-family:'Segoe UI',sans-serif;
    padding:30px;
}

.back-btn{
    display:inline-block;
    background:#01132c;
    color:white;
    text-decoration:none;
    padding:10px 18px;
    border-radius:8px;
    margin-bottom:20px;
    font-weight:600;
    transition:0.3s;
}

.back-btn:hover{
    background:#64748b;
}

h2{
    color:#4da3ff;
    font-size:35px;
    margin-bottom:25px;
    font-weight:600;
}

.table-responsive{
    background:#0f1d33;
    border-radius:20px;
    padding:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.4);
    overflow-x:auto;
}

.table{
    width:100%;
    border-collapse:collapse;
    color:white;
    background:#0f1d33;
    border:2px solid #233654;
    margin:0;
}


.table thead{
    background:#122544;
     
}

.table thead th{
    color:#4da3ff;
    padding:18px;
    text-align:center;
    font-size:14px;
    border-bottom:1px solid #233654;
    white-space:nowrap;
    background: #071426
}

.table tbody tr{
    background:#0f1d33;
    border-bottom:1px solid #233654;
    transition:0.3s;
    color: white;
}

.table tbody tr:hover{
    background:#1b2b45;
}

.table tbody td{
    color:white;
    padding:16px;
    text-align:center;
    vertical-align:middle;
    white-space:nowrap;
    background: #071426
}
table th,
table td{
    border:1px solid #233654; /* border for all rows and columns */
    padding:15px;
    text-align:center;
    vertical-align:middle;
}
.btn{
    border:none;
    border-radius:8px;
    padding:6px 12px;
    font-size:13px;
    margin:2px;
}

.btn-info{
    background:#0dcaf0;
    color:white;
}

.btn-warning{
    background:#c89704;
    color:black;
}

.btn-danger{
    background:#dc3545;
    color:white;
}

.status-pending{
    background:#ffc107;
    color:black;
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.status-progress{
    background:#0d6efd;
    color:white;
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.status-completed{
    background:#198754;
    color:white;
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}
</style>

</head>
<body >
    <a href="/receptionist" class="back-btn">← Dashboard</a>
    <div class="table-responsive">

    <h2>All Services</h2>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Vehicle Number</th>
                <th>Phone</th>
                <th>model</th>
                <th>year</th>
                <th>mileage</th>
                <th>Service Type</th>
                <th>Assigned Mechanic</th>
                <th>Priority</th>
                <th>Service Data</th>
                <th>Complaint</th>
                <th>Notes</th>
                <th>Status</th>
                <th>Action</th>
                
    
            </tr>
        </thead>

        <tbody>
            @foreach ($services as $service )
            <tr>
                <td>{{ $service->id }}</td>
                <td>{{ $service->customer->name }}</td>
                <td>{{ $service->vehicle->vehicle_number }}</td>
                <td>{{ $service->phone }}</td>
                <td>{{ $service->model }}</td>
                <td>{{ $service->year }}</td>
                <td>{{ $service->mileage }}</td>
                <td>{{ $service->service_type }}</td>
                <td>{{ $service->mechanic->name }}</td>
                <td>{{ $service->priority }}</td>
                <td>{{ $service->service_date}}</td>
                <td>{{ $service->complaint}}</td>
                <td>{{ $service->notes}}</td>
                <td>
                    @if($service->status == 'Pending')
                    <span class="status-pending">
                        {{ $service->status }}
                    </span>

                    @elseif($service->status == 'In Progress')
                    <span class="status-progress">
                        {{ $service->status }}
                    </span>
                     
                    @elseif($service->status == 'Completed')
                    <span class="status-completed">
                        {{ $service->status }}
                    </span>
                    @endif
                </td>
                <td>
                <a href="{{ route('services.edit',$service->id) }}"  class="btn btn-warning ">Edit</a>

               
            </td>
        </tr>

            @endforeach
                </tbody>
            
    </table>
    </div>

    
</body>
</html>