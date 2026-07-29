<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>edit customer</title>

<style>
    body{
    background:#0f172a;
    color:#f8fafc;
    padding:30px;
}

   h2{
    text-align:center;
    margin-bottom:25px;
    font-size:32px;
    color:#38bdf8;
}

    form {
    width:600px;
    height: 400px;
    margin:0 auto;
    background:#1e293b;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,0.4);
    }


    label {
        font-weight: 600;
        color: #ccc;
        display: block;
        margin-bottom:0px;
    }

    input {
     width:100%;
    padding:12px;
    margin-bottom:18px;
    border:none;
    border-radius:8px;
    background:#334155;
    color:white;
    font-size:14px;
}

    input:focus {
    background:#1f2937;
    color:white;
    outline:none;
    border-color:#38bdf8;
    box-shadow:0 0 10px rgba(56,189,248,0.4);
}

    .submit-btn {
    width:100%;
    padding:12px;
    background:#04557b;
    color:white;
    border:none;
    border-radius:8px;
    font-size:14px;
    font-weight:bold;
    cursor:pointer;
}

.submit-btn:hover{
    background:#0284c7;
}
.cancel-btn{
    display:block;
    width:100%;
    padding:12px;
    background:#5b0d01;
    color:white;
    border:none;
    border-radius:8px;
   font-size:15px;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    text-align:center;
    box-sizing:border-box;
    margin-top: 14px
}

.cancel-btn:hover{
    background:#740f02;
}
</style>


</head>
<body>
<h2>Edit Customer</h2>
<form action="{{ url('/customers/'.$customers->id) }}" method="POST">
    @csrf
    @method('put')

    <label>Name</label><br>
    <input type="text" name="name" value="{{ $customers->name }}" required>
    <br>

    <label>phone</label><br>
    <input type="phone" name="phone" value="{{ $customers->phone }}" required>
    <br>

    <label>Email</label><br>
    <input type="email" name="email" value="{{ $customers->email }}" required>
    <br>

    <button type="submit" class="submit-btn">Update Customer</button>
    <a href="{{ url('/customers') }}" class="cancel-btn">cancel</a>
</form>



    
</body>
</html>