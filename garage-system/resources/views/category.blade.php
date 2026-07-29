<!DOCTYPE html>
<html>

<head>

<title>Categories</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

body{

background:#070d14;
color:white;
padding:40px;

}

.card{

background:#101b2b;
padding:30px;
border-radius:15px;

}

.form-control{

background:#182536;
color:white;

}

</style>

</head>


<body>


<div class="container">


<div class="card">


<h3 class="text-warning">
Inventory Categories
</h3>



<form action="{{route('categories.store')}}" method="POST">

@csrf


<input 
type="text"
name="name"
class="form-control mb-3"
placeholder="Category Name">


<button class="btn btn-warning">

Add Category

</button>

<a href="/admin"
class="btn btn-secondary">

<i class="fa fa-arrow-left"></i>
Back to Dashboard

</a>


</form>



<hr>


<table class="table table-dark">


<tr>

<th>ID</th>

<th>Category</th>

<th>Action</th>

</tr>


@foreach($categories as $category)


<tr>

<td>
{{$category->id}}
</td>


<td>
{{$category->name}}
</td>


<td>

<form action="{{route('categories.destroy',$category->id)}}" method="POST">

@csrf

@method('DELETE')


<button class="btn btn-danger btn-sm">

Delete

</button>


</form>


</td>


</tr>


@endforeach


</table>



</div>


</div>


</body>

</html>