<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title')</title>


@vite('resources/css/receptionist.css')


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


</head>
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


/* MAIN */

.main-container{

    display:flex;
    min-height:100vh;

}



/* SIDEBAR */


.sidebar{

    width:260px;
    height:100vh;

    position:fixed;

    background:#0f172a;

    padding:25px;

    border-right:1px solid #1e293b;

}



.logo-section{

    text-align:center;

    margin-bottom:40px;

}


.logo-section h3{

    color:#38bdf8;

    font-weight:800;

}


.logo-section p{

    color:#94a3b8;

}




.sidebar ul{

    list-style:none;

    padding:0;

}



.sidebar ul li{

    margin-bottom:12px;

}



.sidebar ul li a{

    display:flex;

    align-items:center;

    gap:15px;

    padding:14px;

    border-radius:12px;

    color:#cbd5e1;

    text-decoration:none;

    transition:.3s;

}



.sidebar ul li a:hover{

    background:#1e293b;

    color:#38bdf8;

}



.sidebar ul li.active a{

    background:#0284c7;

    color:white;

}




/* CONTENT */


.content{

    margin-left:260px;

    width:calc(100% - 260px);

    padding:30px;

}


/* TOP BAR */


.topbar{

    background:#111827;

    border:1px solid #1e293b;

    padding:20px 25px;

    border-radius:18px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:30px;

}



.topbar h3{

    color:#38bdf8;

    margin:0;

}



.topbar p{

    color:#94a3b8;

    margin:5px 0 0;

}




.profile-box{

    display:flex;

    align-items:center;

    gap:12px;

    background:#020617;

    padding:10px 18px;

    border-radius:30px;

}



.profile-box i{

    font-size:35px;

    color:#38bdf8;

}




/* RESPONSIVE */


@media(max-width:900px){


.sidebar{

position:relative;

width:100%;

height:auto;

}



.content{

margin-left:0;

}



.main-container{

display:block;

}


}
</style>

<body>


<div class="main-container">


<!-- SIDEBAR -->

<div class="sidebar">


<div class="logo-section">

<h3>
Merit Motronic
</h3>

<p>
Receptionist Panel
</p>

</div>



<ul>


<li class="{{request()->is('receptionist')?'active':''}}">

<a href="/receptionist">

<i class="fa fa-chart-line"></i>

Dashboard

</a>

</li>



<li class="{{request()->is('customers*')?'active':''}}">

<a href="/customers">

<i class="fa fa-users"></i>

Customers

</a>

</li>



<li class="{{request()->is('vehicles*')?'active':''}}">

<a href="/vehicles">

<i class="fa fa-car"></i>

Vehicles

</a>

</li>



<li class="{{request()->is('admin/appointments*')?'active':''}}">

<a href="/admin/appointments">

<i class="fa fa-calendar-check"></i>

Appointments

</a>

</li>



<li class="{{request()->is('service*')?'active':''}}">

<a href="/service/store">

<i class="fa fa-wrench"></i>

Services

</a>

</li>



<li class="{{request()->is('invoice*')?'active':''}}">

<a href="/invoice/create">

<i class="fa fa-file-invoice"></i>

Billing

</a>

</li>




<li>

<a href="/logout">

<i class="fa fa-right-from-bracket"></i>

Logout

</a>

</li>



</ul>


</div>




<!-- MAIN CONTENT -->


<div class="content">


<!-- TOP BAR -->


<div class="topbar">


<div>

<h3>
@yield('page-title')
</h3>


<p>
Welcome back, Receptionist
</p>

</div>



<div class="profile-box">


<i class="fa fa-user-circle"></i>


<span>
Receptionist
</span>


</div>



</div>




<!-- PAGE CONTENT -->


@yield('content')



</div>


</div>



</body>

</html>