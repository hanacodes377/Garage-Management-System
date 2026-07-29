<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>

    <style>
        body{
            background:#0f172a;
            color:white;
            font-family:Segoe UI;
        }

        .container{
            width:450px;
            margin:50px auto;
            background:#1e293b;
            padding:25px;
            border-radius:10px;
        }

        input,select{
            width:100%;
            padding:10px;
            margin-bottom:15px;
            border:none;
            border-radius:6px;
        }

        button{
            width:100%;
            padding:12px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }

        h2{
            text-align:center;
            color:#38bdf8;
        }
.button-group{
    display:flex;
    gap:10px;
    margin-top:20px;
}

.button-group button,
.button-group .back-btn{
    flex:1;
    padding:12px;
    border:none;
    border-radius:6px;
    text-align:center;
    text-decoration:none;
    font-weight:bold;
}

.button-group button{
    background:#2563eb;
    color:white;
    cursor:pointer;
}

.back-btn{
    background:#64748b;
    color:white;
}

.button-group button:hover{
    background:#1d4ed8;
}

.back-btn:hover{
    background:#475569;
}
    </style>

</head>

<body>

<div class="container">

<h2>Edit User</h2>

<form action="{{ route('users.update', $user->id) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Name</label>
    <input type="text" name="name" value="{{ $user->name }}" required>

    <label>Email</label>
    <input type="email" name="email" value="{{ $user->email }}" required>

    <label>New Password (optional)</label>
    <input type="password" name="password">

    <label>Role</label>

    <select name="role">

        <option value="admin" {{ $user->role=='admin' ? 'selected' : '' }}>Admin</option>

        <option value="receptionist" {{ $user->role=='receptionist' ? 'selected' : '' }}>Receptionist</option>

        <option value="mechanic" {{ $user->role=='mechanic' ? 'selected' : '' }}>Mechanic</option>

    </select>
     <div class="button-group">
    <button type="submit">Update User</button>
    <a href="{{ route('users.create') }}" class="back-btn">
        Back
    </a>
     </div>

    @if(session('success'))
    <div class="alert">
        {{ session('success') }}
    </div>
@endif

</form>

</div>
<script>
    setTimeout(function () {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.style.display = 'none';
        }
    }, 3000);
</script>
</body>
</html>