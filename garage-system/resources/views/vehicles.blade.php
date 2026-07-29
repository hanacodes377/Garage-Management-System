<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>vehicle register</title>



   <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#0f172a;
    color:#f8fafc;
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


/* Title */
h2{
    text-align:center;
    margin-bottom:25px;
    font-size:32px;
    color:#38bdf8;
}

h3{
    margin:30px 0 15px;
    color:#f8fafc;
}

/* Form Container */
.vehicle-form{
    background:#1e293b;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,0.4);
    margin-bottom:30px;
}

/* Inputs */

input[type="text"],
select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:8px;
    background:#334155;
    color:white;
    font-size:14px;
}

input[type="text"]:focus,
select:focus{
    outline:none;
    border:1px solid #38bdf8;
    box-shadow:0 0 10px rgba(56,189,248,0.4);
}

label{
    display:block;
    margin-bottom:5px;
    color:#cbd5e1;
}

.form-check-label{
    color:rgb(235, 169, 169);
}

/* Add Vehicle Button */
.add-btn{
    background:#04557b;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    width: 100%;
}

.add-btn:hover{
    background:#046fa5;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 0 15px rgba(0,0,0,0.4);
}

thead{
    background:#01567d;
}

th{
    padding:14px;
    text-align:left;
    color:white;
}

td{
    padding:12px;
    border-bottom:1px solid #334155;
    color:#e2e8f0;
}

/* Delete Button */
.delete-btn{
    background:#6f0202;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:8px;
    cursor:pointer;
    font-weight: 600;
    transition: 0.3s;
}

.delete-btn:hover{
    background:#851111;
    transform: scale(1.05);
}

/* Edit Button */
.edit-btn{
    background:#0a6b2e;
    color:white;
    text-decoration:none;
    padding:8px 12px;
    border-radius:6px;
    margin-left:5px;
    display:inline-block;
    transition: 0.3s;

}

.edit-btn:hover{
    background:#16a34a;
     transform: scale(1.05);
}
/* Contact Section */
h5{
    margin:20px 0 15px;
    color:#38bdf8;
}


/* Responsive */
@media(max-width:768px){

    body{
        padding:15px;
    }

    table{
        display:block;
        overflow-x:auto;
    }

    h2{
        font-size:24px;
    }
}
</style>
</head>
<body>
    <div class="top-bar">
    <a href="/receptionist" class="back-btn">← Dashboard</a>
    <h2>Vehicle Management</h2>
</div>

<form method="POST" action="/vehicles" class="vehicle-form">
    @csrf

     <select name="customer_id">
         <option>Select Customer</option>
         @foreach($customers as $c)
         <option value="{{ $c->id }}">{{ $c->name }}</option>
         @endforeach
    </select> <br><br>

    <input type="text" name="vehicle_number" placeholder="Vehicle No" required ><br><br>
     <input type="text" name="engine_number" placeholder="engine_number" required ><br><br>
      <input type="text" name="model" placeholder="model" required ><br><br>

       <input type="text" name="brand" placeholder="brand"required ><br><br>
    <input type="text" name="chassis_number" placeholder="Chassis No" required ><br><br>

     

        <!-- Contact -->

        <h5 class="mt-4 mb-3">Contact Information</h5>

        
            <input class="form-check-input" type="checkbox" id="same_owner" name="same_owner" checked>

            <label class="form-check-label">
                Contact person is vehicle owner
            </label>

        <div id="contactFields">

            <label>Contact Name</label>
            <input type="text"  name="contact_name" class="form-control">
        

       
            <label>Contact Phone</label>
            <input type="text" name="contact_phone" class="form-control">
       

       
            <label>Relationship</label>

            <select name="relationship">
                <option>Owner</option>
                <option>Driver</option>
                <option>Family Member</option>
                <option>Employee</option>
                <option>Other</option>
            </select>
        </div>

        

    <button type="submit" class="add-btn"> Add Vehicle</button>
     @if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif
</form>

<hr>

<h3>Vehicle List </h3>
<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Vehicle No</th>
            <th>Engine No</th>
            <th>Brand</th>
            <th>Model</th>
            <th>Chassis No</th>
            <th>Contact Name</th>
            <th>Contact Phone</th>
            <th>Relationship</th>
            <th>Owner</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>

@foreach ($vehicles as $v )
    
<tr>
    <td> {{ $v->id}}</td>
   <td> {{ $v->vehicle_number}}</td>
    <td> {{ $v->engine_number}}</td>
    <td> {{ $v->brand}}</td>
    <td> {{ $v->model}}</td>
    <td> {{ $v->chassis_number}}</td>
    <td> {{ $v->contact_name}}</td>
    <td> {{ $v->contact_phone}}</td>
    <td> {{ $v->relationship}}</td>
    <td> {{ $v->customer->name}}</td>
    <td>
        
        <a href="/vehicles/{{ $v->id }}/edit"
   class="edit-btn">
    Edit
</a>
    </td>
</tr>

        
@endforeach

<script>
    document.addEventListener('DOMContentLoaded',function(){
        const same_owner = document.getElementById('same_owner');
        const contactFields = document.getElementById('contactFields');

        function toggleFields(){
            if (same_owner.checked){
                contactFields.style.display='none';
            } else{
                contactFields.style.display='block';
            }
        }
        toggleFields();
        same_owner.addEventListener('change',toggleFields);
    });
</script>
    </tbody>
</table>
</body>

</html>