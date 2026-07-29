<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit</title>

    <style>
body{
    background:#071426;
    font-family:'Segoe UI',sans-serif;
    color:white;
    padding:40px;
}

.container{
    max-width:700px;
    margin:auto;
    background:#0f1d33;
    padding:35px;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.4);
}

h2{
    text-align:center;
    color:#4da3ff;
    margin-bottom:30px;
    font-weight:600;
}

.form-group{
    margin-bottom:18px;
}

label{
    display:block;
    margin-bottom:8px;
    color:#4da3ff;
    font-weight:500;
}

input{
    width:100%;
    padding:12px;
    background:#071426;
    border:1px solid #233654;
    border-radius:8px;
    color:white;
    font-size:14px;
    box-sizing:border-box;
}
.status{
    width:100%;
    padding:12px;
    background:#071426;
    border:1px solid #233654;
    border-radius:8px;
    color:white;
    font-size:14px;
    box-sizing:border-box;
}

.status:focus{
     outline:none;
    border-color:#4da3ff;
}

input:focus{
    outline:none;
    border-color:#4da3ff;
}

.btn{
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
    margin-top:15px;
    margin-right:10px;
}

.btn-update{
    background:#198754;
    color:white;
}

.btn-back{
    background:#6c757d;
    color:white;
}

.btn:hover{
    opacity:0.9;
}
</style>


</head>
<body>

    <form action="{{ route('services.update',$service->id) }}" method="POST">
       @csrf
       @method('PUT')
       
       <div class="form-group">
      <label>customer name</label>
       <input type="text" name="customer_name" value="{{ $service->customer_name }}">
       </div>

       <div class="form-group">
       <label>vehicle number</label>
       <input type="text" name="vehicle_number" value="{{ $service->vehicle_number }}">
       </div>

       <div class="form-group">
       <label>phoner</label>
       <input type="text" name="phone" value="{{ $service->phone }}">
       </div>

       <div class="form-group">
       <label>model</label>
       <input type="text" name="model" value="{{ $service->model }}">
       </div>

       <div class="form-group">
       <label>Year</label>
       <input type="text" name="year" value="{{ $service->year }}">
       </div>

       <div class="form-group">
       <label>Mileage</label>
       <input type="text" name="mileage" value="{{ $service->mileage }}">
       </div>

       <div class="form-group">
       <label>Service Type</label>
       <input type="text" name="service_type" value="{{ $service->service_type }}">
       </div>

       <div class="form-group">
    <label>Assigned Mechanic</label>

    <select name="mechanic_id" class="status">

        @foreach($mechanics as $mechanic)

            @if($mechanic->status == 'Available' || $mechanic->id == $service->mechanic_id)

                <option value="{{ $mechanic->id }}"
                    {{ $mechanic->id == $service->mechanic_id ? 'selected' : '' }}>

                    {{ $mechanic->name }} ({{ $mechanic->status }})

                </option>

            @endif

        @endforeach

    </select>

</div>

       <div class="form-group">
       <label>priority</label>
       <input type="text" name="priority" value="{{ $service->priority }}">
       </div>

       <div class="form-group">
       <label>service Date</label>
       <input type="text" name="service_date" value="{{ $service->service_date }}">
       </div>

        <div class="form-group">
       <label>Status</label>
<select class="status" name="status">
    <option value="Pending"
        {{ $service->status == 'Pending' ? 'selected' : '' }}>
        Pending
    </option>

    <option value="In Progress"
        {{ $service->status == 'In Progress' ? 'selected' : '' }}>
        In Progress
    </option>

    <option value="Completed"
        {{ $service->status=='Completed' ? 'selected' : '' }}>
        Completed
    </option>
</select>
        </div>
       <button type="submit" class="btn btn-update">
            Update
        </button>

        <a href="{{ route('services.index') }}"
           class="btn btn-back"
           style="text-decoration:none;">
            Back
        </a>
    </form>
</body>
</html>