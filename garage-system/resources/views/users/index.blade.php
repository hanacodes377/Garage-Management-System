<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register staff</title>

    <style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    margin: 0;
    padding: 0;
    color: white;
}

/* Page title */
h2 {
    text-align: center;
    margin-top: 40px;
    font-size: 32px;
    font-weight: bold;
    color: #38bdf8;
}

/* Card box */
.card {
    width: 420px;
    margin: 40px auto;
    background: #1e293b;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}

/* Labels */
label {
    display: block;
    margin-top: 12px;
    margin-bottom: 5px;
    font-weight: 500;
    color: #cbd5e1;
}

/* Inputs */
input, select {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: #0f172a;
    color: white;
    font-size: 14px;
}

/* Focus effect */
input:focus, select:focus {
    border: 1px solid #38bdf8;
}

/* Button */
.button-group{
    display:flex;
    gap:15px;
    margin-top:25px;
}

.button-group .btn{
    flex:1;
    text-align:center;
    padding:12px;
    border-radius:8px;
    text-decoration:none;
    font-size:15px;
    font-weight:bold;
    transition:0.3s;
    cursor:pointer;
}

/* Create button */
.btn-primary{
    background:linear-gradient(90deg,#2563eb,#38bdf8);
    color:white;
    border:none;
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(56,189,248,.4);
}

/* Back button */
.btn-back{
    background:#475569;
    color:white;
}

.btn-back:hover{
    background:#334155;
}

/* Success message */
.alert {
    width: 420px;
    margin: 20px auto;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    color: green;
}
</style>
</head>
<body>
    
    <h2>Create Staff Account</h2>

    <div class="card p-4">

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Role</label>

                <select name="role" class="form-control" required>
                    <option value="">Select Role</option>
                    <option value="receptionist">Receptionist</option>
                    <option value="mechanic">Mechanic</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

           <div class="button-group">

    <button type="submit" class="btn btn-primary">
        ➕ Create Account
    </button>

    <a href="/admin" class="btn btn-back">
        ← Back
    </a>

</div>

        
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


        </form>

    </div>


</body>
</html>