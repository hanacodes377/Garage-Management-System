<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>customer register</title>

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

/* Form */
.customer-form{
    max-width:600px;
    margin:0 auto;
    background:#1e293b;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,0.4);
}

/* Input Fields */
input[type="text"],
input[type="email"],
input[type="phone"]{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #475569;
    border-radius:8px;
    background:#334155;
    color:white;
    font-size:14px;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="phone"]:focus{
    background:#1f2937;
    color:white;
    outline:none;
    border-color:#38bdf8;
    box-shadow:0 0 10px rgba(56,189,248,0.4);
}

/* Button */
.add-customer{
    width:100%;
    padding:12px;
    background:#04557b;
    color:white;
    border:none;
    border-radius:8px;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
}

.add-customer:hover{
    background:#046fa5;
}

/* Line */
hr{
    border:none;
    height:1px;
    background:#334155;
    margin:30px 0;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 0 15px rgba(0,0,0,0.4);
}

thead{
    background:#04557b;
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


/* Mobile */
@media(max-width:768px){
    body{
        padding:15px;
    }

    h2{
        font-size:24px;
    }

    form{
        padding:20px;
    }
}
</style>
</head>
<body>
    <a href="/receptionist" class="back-btn">← Dashboard</a>
<h2>Customer Management</h2>

<form method="POST" action="/customers" class="customer-form">
    @csrf
    <input type="text" name="name" placeholder="Name" required ><br><br>
    <input type="phone" name="phone" placeholder="Phone" required><br><br>
    <input type="email" name="email" placeholder="email" required ><br><br>

    <button type="submit" class="add-customer">Add Customer</button>
    
    @if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

</form>

<hr>

<h3>Customer List</h3>
<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($customers as $c)
    <tr>
        <td>{{ $c->id }}</td>
        <td>{{ $c->name }}</td>
        <td>{{  $c->phone }}</td>
        <td>{{  $c->email }}</td>

        <td>
            

            <a href="/customers/{{ $c->id }}/edit" class="edit-btn">
                Edit
            </a>
        </td>
    </tr>

@endforeach

    </tbody>
</table>
</body>
</html>