<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>vehicle edit</title>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#0f172a;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
}

.edit-container{
    width:100%;
    max-width:700px;
    background:#1e293b;
    padding:35px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

h2{
    text-align:center;
    color:#38bdf8;
    margin-bottom:25px;
    font-size:32px;
}

label{
    display:block;
    margin-bottom:6px;
    color:#cbd5e1;
    font-weight:500;
}

input[type="text"],
select{
    width:100%;
    padding:12px;
    margin-bottom:18px;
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

.button-group{
    display:flex;
    gap:10px;
    margin-top:15px;
}

.update-btn{
    flex:1;
    background:#0ea5e9;
    color:white;
    border:none;
    padding:12px;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
    font-weight:bold;
}

.update-btn:hover{
    background:#0284c7;
}

.cancel-btn{
    flex:1;
    background:#ef4444;
    color:white;
    text-decoration:none;
    text-align:center;
    padding:12px;
    border-radius:8px;
    font-weight:bold;
}

.cancel-btn:hover{
    background:#dc2626;
}

@media(max-width:768px){

    .edit-container{
        padding:20px;
    }

    h2{
        font-size:24px;
    }

    .button-group{
        flex-direction:column;
    }
}
</style>


</head>
<body>
    <div class="edit-container">
    <h2>Edit Vehicle</h2>
    <form action="{{ url('/vehicles/'.$vehicle->id) }}" method="POST">
        @csrf
        @method('put')
        
        <label>Customer</label>
        
        <select name="customer_id" required>
            @foreach($customers as $customer)

            <option value="{{ $customer->id }}"
                {{ $vehicle->customer_id ==$customer->id?'selected':'' }}>
                {{ $customer->name }}
            </option>
            @endforeach
        </select>
        <br>

        <label>Vehicle Number</label>
        <input type="text" name="vehicle_number" value="{{ $vehicle->vehicle_number }}" required><br>

         <label>Engine Number</label>
        <input type="text" name="engine_number" value="{{ $vehicle->engine_number }}" required><br>

         <label>Brand</label>
        <input type="text" name="brand" value="{{ $vehicle->brand }}" required><br>

         <label>Model</label>
        <input type="text" name="model" value="{{ $vehicle->model }}" required><br>

         <label>Chassis Number</label>
        <input type="text" name="chassis_number" value="{{ $vehicle->chassis_number }}" required><br>

         <label>Contact Name</label>
        <input type="text" name="contact_name" value="{{ $vehicle->contact_name }}" required><br>

         <label>Contact Phone</label>
        <input type="text" name="contact_phone" value="{{ $vehicle->contact_phone }}" required><br>

         <label>Relationship</label>
        <input type="text" name="relationship" value="{{ $vehicle->relationship }}" required><br>


        <div class="button-group">
        <button type="submit" class="update-btn">Update</button>
        <a href="{{ url('/vehicles') }}" class="cancel-btn">
            cancel
        </a>
        </div>
@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif
    </form>
    
</body>
</html>