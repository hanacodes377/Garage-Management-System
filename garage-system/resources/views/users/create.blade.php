<!DOCTYPE html>
<html>
<head>

<title>User Management</title>

<style>

body{
    background:#0f172a;
    color:white;
    font-family:'Segoe UI';
}


.container{
    width:90%;
    margin:40px auto;
}


.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}


h2{
    color:#38bdf8;
}


.add-btn{
    background:#2563eb;
    padding:12px 20px;
    color:white;
    text-decoration:none;
    border-radius:8px;
}


table{

    width:100%;
    margin-top:30px;
    background:#1e293b;
    border-radius:10px;
    overflow:hidden;

}


th{

    background:#020617;
    padding:15px;

}


td{

    padding:15px;
    text-align:center;
}


tr:hover{

    background:#334155;

}

.action-buttons{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
}

.action-buttons form{
    margin:0;
}

.edit{
    display:inline-block;
    background:#16a34a;
    color:white;
    padding:8px 16px;
    border-radius:6px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.edit:hover{
    background:#15803d;
}

.delete{
    background:#dc2626;
    color:white;
    border:none;
    padding:8px 16px;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}

.delete:hover{
    background:#b91c1c;
}

.alert{

background:#16a34a;
padding:10px;
border-radius:8px;

}




</style>


</head>


<body>


<div class="container">


<div class="header">

<h2>Users Management</h2>


<a href="{{route('users.index')}}" class="add-btn">
+ Add User
</a>


</div>



@if(session('success'))

<div class="alert">

{{session('success')}}

</div>

@endif




<table>


<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Role</th>

<th>Action</th>

</tr>



@foreach($users as $user)


<tr>

<td>{{$user->id}}</td>

<td>{{$user->name}}</td>

<td>{{$user->email}}</td>

<td>
{{$user->role}}
</td>


<td>
<div class="action-buttons">

    <a href="{{ route('users.edit', $user->id) }}" class="edit">
        ✏️ Edit
    </a>

    <form action="{{ route('users.destroy', $user->id) }}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit" class="delete"
            onclick="return confirm('Are you sure you want to delete this user?')">
            🗑 Delete
        </button>
    </form>

</div>


</td>


</tr>


@endforeach



</table>


</div>


</body>

</html>