<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create Service</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

}

.content{

    width:100%;

    min-height:100vh;

    padding:50px;

    display:flex;

    justify-content:center;

}

.service-container{

    width:100%;

    max-width:1400px;

}

/* TOP BAR */

.top-bar{

    display:flex;
    justify-content:space-between;
    align-items:center;

    background:#111;
    padding:20px 30px;

    border-radius:18px;

    margin-bottom:30px;

    border-left:5px solid #0369a1;

    box-shadow:0 0 25px rgba(0,234,255,.15);

}


.top-bar h2{

    color:#0369a1;
    font-weight:700;
    margin:0;

}


/* BACK BUTTON */

.back-btn{

    background:#0369a1;

    color:white;

    padding:12px 25px;

    border-radius:12px;

    text-decoration:none;

    font-weight:600;

    transition:.3s;

}


.back-btn:hover{

    background:#0284c7;

    color:white;

    transform:translateY(-3px);

}


/* CONTENT */


.content{

    margin-left:260px;

    width:calc(100% - 260px);

    padding:35px;

}



/* PAGE TITLE */


.page-title{

    background:#111;

    padding:25px;

    border-radius:18px;

    margin-bottom:25px;

    border-left:5px solid #0369a1;

    box-shadow:
    0 0 25px rgba(0,234,255,.15);

}



.page-title h2{

    color:#0369a1;

    font-weight:700;

}



/* FORM BOX */


.form-box{

    background:linear-gradient(145deg,#111,#080808);

    padding:40px;

    border-radius:25px;

    border:1px solid #222;

    box-shadow:
    0 10px 40px rgba(0,0,0,.8);

}



.section-title{

    display:flex;

    align-items:center;

    gap:10px;

    color:#38bdf8;

    font-size:20px;

    font-weight:700;

    padding:15px;

    background:#0b1b25;

    border-radius:12px;

    margin-top:20px;

    margin-bottom:25px;

}


.section-title:before{

    content:"";

    width:5px;

    height:25px;

    background:#0369a1;

    border-radius:5px;

}

/* LABEL */


label{

    color:#bbb;

    font-weight:600;

    margin-bottom:8px;

}



/* INPUTS */


.form-control,
.form-select{

background:#0d0d0d;

color:white;

border:1px solid #333;

padding:15px;

border-radius:14px;

font-size:15px;

transition:.3s;

}


.form-control:hover,
.form-select:hover{

border-color:#0369a1;

}


.form-control:focus,
.form-select:focus{

background:#111;

color:white;

border-color:#38bdf8;

box-shadow:
0 0 15px rgba(56,189,248,.3);

}


.form-control::placeholder{

    color:#777;

}



.form-control:focus,
.form-select:focus{


    background:#1a1a1a;

    color:white;

    border-color:#0369a1;

    box-shadow:

    0 0 10px rgba(0,234,255,.4);


}



/* SELECT OPTION */

option{

    background:#111;

    color:white;

}



/* TEXT AREA */


textarea.form-control{

    min-height:120px;

}



/* BUTTONS */


.btn-create{

background:#0369a1;

color:white!important;

border:none;

padding:15px 40px;

border-radius:15px;

font-weight:700;

font-size:16px;

box-shadow:
0 0 20px rgba(3,105,161,.5);

}



.btn-create:hover{

background:#0284c7;

transform:translateY(-3px);

}



.btn-reset{

background:#111;

color:#ef4444;

border:1px solid #ef4444;

padding:15px 40px;

border-radius:15px;

}


.btn-reset:hover{


    background:#ff4d4d;

    color:white;


}



/* SUCCESS MESSAGE */


.success-message{

    margin-top:25px;

    color:#22c55e;

    background:#052e16;

    padding:15px 20px;

    border-radius:15px;

    border:1px solid #22c55e;

    font-weight:600;

    display:flex;

    align-items:center;

    gap:10px;

}



/* SCROLLBAR */


::-webkit-scrollbar{

width:8px;

}


::-webkit-scrollbar-track{

background:#111;

}


::-webkit-scrollbar-thumb{

background:#00eaff;

border-radius:10px;

}



</style>

</head>
<body>

    <div class="main-container">

     <!-- Content -->
     
    <div class="content">

<div class="service-container">


<div class="top-bar">

    <h2>
        <i class="fas fa-wrench"></i>
        Create New Service
    </h2>


    <a href="/receptionist" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Back to Dashboard
    </a>


</div>

<div class="row justify-content-center">

<div class="col-xl-10 col-lg-11">

                <!-- Main Form -->
                <form id="serviceForm" action="/service/store" method="POST">
                  @csrf
                

                    <div class="form-box">
                <h5 class="section-title">
                    Customer Information
                </h5>

                <div class="row">
                    
                    <div class="col-md-6 mb-3">
                        <label>
                      <i class="fa fa-user"></i>
                       Customer Name
                       </label>
              
                        <select name="customer_id" class="form-control">
    <option value="">Select Customer</option>

    @foreach($customers as $customer)
        <option value="{{ $customer->id }}">
            {{ $customer->name }}
        </option>
    @endforeach
</select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>
                   <i class="fa fa-phone"></i>
              Phone Number 
                      </label>
                        <input type="text" name="phone" class="form-control">
                    </div>

                   <div class="col-md-12 mb-3">
                                 <label>
                  <i class="fa fa-car"></i>
                   Vehicle Number
                        </label>

        <select id="vehicle_id" name="vehicle_id" class="form-select">
            <option value="">Select Vehicle</option>

            @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}"
                    data-model="{{ $vehicle->model }}">
                    {{ $vehicle->vehicle_number }}
                </option>
            @endforeach
        </select>
    </div>
            </div>
            
            <h5 class="section-title mt-4">
                 Vehicle Information 
            </h5>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>
                        <i class="fa fa-car-side"></i>
                        Model
                    </label>

                    <input type="text" name="model" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>
                        Year
                    </label>
                    <input type="text" name="year" class="form-control">
                 </div>
                 
                 <div class="col-md-4 mb-3">
                     <label>Mileage</label> 
                     <input type="text" name="mileage" class="form-control">
                     </div>
                    
                    </div>

                    <h5 class="section-title mt-4"> 
                        Service Information
                     </h5>

                     <div class="row"> 
                        <div class="col-md-6 mb-3">
                             <label>
                                <i class="fa fa-wrench"></i>
                            Service Type
                        </label> 
                             <select name="service_type" class="form-select">
                                 <option>Oil Change</option>
                                  <option>Full Service</option> 
                                  <option>Brake Repair</option>
                                   <option>Engine Repair</option>
                                    <option>Battery Check</option>
                                 </select> 
                                
                                </div>

                                <div class="col-md-6 mb-3">

    <label>
        <i class="fa fa-user-gear"></i>
        Assigned Mechanic
    </label>

    <select name="mechanic_id" class="form-select" required>

        <option value="">
            Select Mechanic
        </option>


        @foreach($mechanics as $mechanic)

        <option value="{{ $mechanic->id }}">
            {{ $mechanic->name }}
        </option>

        @endforeach


    </select>

</div>

                                        <div class="col-md-6 mb-3"> 
                                            <label>
                                                <i class="fa fa-flag"></i>
                                                Priority
                                            </label>
                                             <select name="priority" class="form-select">
                                                 <option>Low</option> 
                                                 <option>Medium</option> 
                                                 <option>High</option> 
                                                </select> 
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                 <label>
                                                    <i class="fa fa-calendar"></i>
                                                    Service Date
                                                </label> 
                                                 <input type="date" name="service_date" class="form-control"> 
                                                </div> 
                                            </div>

                                            <div class="mb-3"> 
                                                <label>
                                                    <i class="fa fa-comment"></i>
                                                    Customer Complaint
                                                </label> 
                                                <textarea name="complaint" class="form-control" rows="4"></textarea>
                                             </div> 
                                             
                                             <div class="mb-3">
                                                 <label>
                                                    <i class="fa fa-note-sticky"></i>
                                                    Additional Notes
                                                </label>
                                                  <textarea name="notes" class="form-control" rows="4"></textarea>
                                                 </div>

                                                 <div class="mt-4">
                                                     <button type="submit" class="btn btn-create text-white">
                                                         <i class="fas fa-save"></i>
                                                          Create Service 
                                                        </button> 

                                             <button type="button"
                                            class="btn btn-reset"
                                             onclick="resetForm()">
                                                    Reset
                                                 </button>

 @if(session('success'))
    <div class="success-message">
        <i class="fa fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif
 </div>
 </div> 
 </div>

</form>
</div>
</div>
    </div>
  
  
       
    

    <script>
        document.getElementById('vehicle_id').addEventListener('change',function(){
            let selected = this.options[this.selectedIndex];

            document.querySelector('input[name="model"]').value=selected.dataset.model;

        });

function resetForm() {

    // Reset all form fields
    document.getElementById('serviceForm').reset();

    // Clear manually filled vehicle fields
    document.querySelector('input[name="model"]').value = '';
    document.querySelector('input[name="year"]').value = '';
    document.querySelector('input[name="mileage"]').value = '';

}
</script>

         </body>                                                
     </html>

                                                             
