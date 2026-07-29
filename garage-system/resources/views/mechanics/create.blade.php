<!DOCTYPE html>
<html>
<head>

<title>Add Mechanic</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

body{
    background:#070d14;
    color:white;
    font-family:'Segoe UI',sans-serif;
}


/* FORM CARD */

.mechanic-card{

    width:500px;
    margin:50px auto;
    background:#101b2b;
    padding:35px;
    border-radius:20px;
    border:1px solid #1b2a3d;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);

}


/* TITLE */

.mechanic-card h2{

    text-align:center;
    color:#f0b429;
    margin-bottom:30px;
    font-weight:700;

}


/* LABEL */

.form-label{

    color:#ddd;
    font-weight:600;

}


/* INPUT */

.form-control{

    background:#08111d;
    border:1px solid #27364a;
    color:white;
    padding:12px;
    border-radius:10px;

}


.form-control:focus{

    background:#08111d;
    color:white;
    border-color:#f0b429;
    box-shadow:0 0 8px #f0b429;

}


/* PLACEHOLDER */

.form-control::placeholder{

    color:#888;

}



/* SELECT */

select.form-control{

    color:white;

}


select option{

    background:#08111d;
    color:white;

}



/* BUTTON */

.btn-save{

    width:100%;
    background:#f0b429;
    color:black;
    font-weight:700;
    padding:12px;
    border-radius:10px;
    border:none;
    transition:.3s;

}


.btn-save:hover{

    background:#ffca3a;
    transform:translateY(-3px);

}



/* BACK BUTTON */

.back-btn{

    display:block;
    text-align:center;
    margin-top:20px;
    color:#f0b429;
    text-decoration:none;

}


.back-btn:hover{

    color:white;

}


</style>


</head>


<body>


<div class="mechanic-card">


<h2>
<i class="fa-solid fa-user-gear"></i>
Add Mechanic
</h2>



<form action="/mechanics" method="POST">

@csrf


<label class="form-label">
Mechanic Name
</label>

<input class="form-control mb-3"
name="name"
placeholder="Enter mechanic name">



<label class="form-label">
Phone Number
</label>

<input class="form-control mb-3"
name="phone"
placeholder="Enter phone number">



<label class="form-label">
Email
</label>

<input class="form-control mb-3"
name="email"
placeholder="Enter email address">



<label class="form-label">
Specialization
</label>

<input class="form-control mb-3"
name="specialization"
placeholder="Example: Engine Repair">



<label class="form-label">
Status
</label>


<select name="status"
class="form-control mb-4">


<option value="Available">
Available
</option>


<option value="Busy">
Busy
</option>


</select>



<button class="btn-save">

<i class="fa fa-save"></i>
Save Mechanic

</button>


<a href="/mechanics" class="back-btn">

← Back to Mechanics List

</a>



</form>


</div>


</body>

</html>