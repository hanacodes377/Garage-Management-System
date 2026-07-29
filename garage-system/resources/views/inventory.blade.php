<!DOCTYPE html>
<html>
<head>

<title>Inventory</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#071426,#0f172a,#1e293b);
    font-family: 'Segoe UI',sans-serif;
    color:#fff;
    margin:0;
    padding:30px;
}

/* Card */
.card{
    background:#1e293b;
    border:none;
    border-radius:18px;
    padding:30px;
    box-shadow:0 12px 30px rgba(0,0,0,.45);
    animation:fadeUp .8s ease;
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(25px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* Headings */
h3,h4{
    color:#38bdf8;
    font-weight:bold;
    margin-bottom:20px;
}

/* Inputs */
.form-control{
    background:#334155;
    border:1px solid transparent;
    color:#fff;
    border-radius:10px;
    height:48px;
    transition:.3s;
}

.form-control::placeholder{
    color:#cbd5e1;
}

.form-control:focus{
    background:#334155;
    color:#fff;
    border:1px solid #38bdf8;
    box-shadow:0 0 10px rgba(56,189,248,.3);
}

/* Save Button */
.btn-warning{
    background:linear-gradient(90deg,#2563eb,#38bdf8);
    color:#fff;
    border:none;
    border-radius:10px;
    padding:12px 30px;
    font-weight:600;
    transition:.3s;
}

.btn-warning:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(56,189,248,.4);
}

/* Divider */
hr{
    border-color:#334155;
    margin:35px 0;
}

/* Table */
.table{
    color:#fff;
    margin-top:20px;
    border-radius:12px;
    overflow:hidden;
}

.table thead th{
    background:#0f172a;
    color:#38bdf8;
    text-align:center;
    border:none;
    padding:16px;
}

.table tbody td{
    background:#1f2937;
    border-color:#334155;
    text-align:center;
    vertical-align:middle;
    padding:14px;
    color: white;
}

.table tbody tr{
    transition:.3s;
}

.table tbody tr:hover{
    background:#334155;
    transform:scale(1.005);
}

/* Scroll on small screens */
.table-responsive{
    border-radius:12px;
}

.action-buttons{
    display:flex;
    justify-content:center;
    gap:10px;
}

.action-buttons form{
    margin:0;
}

.edit-btn{

    background:#16a34a;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:6px;
    transition:.3s;

}

.edit-btn:hover{

    background:#15803d;
    color:white;

}

.delete-btn{

    background:#dc2626;
    color:white;
    border:none;
    padding:8px 15px;
    border-radius:6px;
    cursor:pointer;
    transition:.3s;

}

.delete-btn:hover{

    background:#b91c1c;

}

/* Responsive */
@media(max-width:768px){

    .card{
        padding:20px;
    }

    .btn-warning{
        width:100%;
    }

}
</style>

</head>
<body>

<div class="container mt-5">

<div class="card p-4">

<h3>📦 Inventory Management</h3>

<p style="color:#cbd5e1;">
Manage spare parts, stock levels, suppliers, and inventory records.
</p>

<form action="{{ route('inventory.store') }}" method="POST">

@csrf

<div class="row">

<div class="col-md-4">

<input
type="text"
name="part_name"
class="form-control"
placeholder="Part Name" required>

</div>

<div class="col-md-4">

<select name="category_id" class="form-control" required>

<option value="">
Select Category
</option>


@foreach($categories as $category)

<option value="{{ $category->id }}">

{{ $category->name }}

</option>

@endforeach


</select>

</div>

<div class="col-md-4">

<input
type="number"
name="stock"
class="form-control"
placeholder="Stock" required>

</div>

</div>

<div class="row mt-3">

<div class="col-md-4">

<input
type="number"
step="0.01"
name="unit_price"
class="form-control"
placeholder="Unit Price" required>

</div>

<div class="col-md-4">

<input
type="text"
name="supplier"
class="form-control"
placeholder="Supplier" required>

</div>

<div class="col-md-4">

<input
type="date"
name="purchase_date"
class="form-control">

</div>

</div>

<div class="d-flex gap-3 mt-4">

    <button type="submit" class="btn btn-warning">
        💾 Save Item
    </button>

    <a href="/admin" class="btn btn-secondary px-4">
        ← Back
    </a>

</div>

</form>

<hr>

<h4>Inventory List</h4>

<div class="table-responsive">

<table class="table table-hover mt-3">

<thead>

<tr>

<th>ID</th>
<th>Part</th>
<th>Category</th>
<th>Stock</th>
<th>Price</th>
<th>Supplier</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@foreach($inventories as $item)

<tr>

<td>{{ $item->id }}</td>

<td>{{ $item->part_name }}</td>

<td>{{ $item->category->name }}</td>

<td>{{ $item->stock }}</td>

<td>Rs. {{ number_format($item->unit_price,2) }}</td>

<td>{{ $item->supplier }}</td>

<td>

    <div class="action-buttons">

        <a href="{{ route('inventory.edit',$item->id) }}"
           class="edit-btn">

            ✏ Edit

        </a>

        <form action="{{ route('inventory.destroy',$item->id) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <button class="delete-btn"
            onclick="return confirm('Delete this item?')">

                🗑 Delete

            </button>

        </form>

    </div>

</td>

</tr>

@endforeach

</tbody>

</table>
</div>

</div>

</div>

</body>
</html>