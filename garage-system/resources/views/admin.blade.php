<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fontawesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#070d14;
            color:white;
            font-family:'Segoe UI',sans-serif;
        }

        .wrapper{
            display:flex;
        }

        /* SIDEBAR */

        .sidebar{
    width:260px;
    height:100vh;
    background:#08111d;
    position:fixed;
    top:0;
    left:0;
    padding:20px;
    border-right:1px solid #182536;

    overflow-y:auto;
}

        .logo{
            display:flex;
            align-items:center;
            gap:15px;
            margin-bottom:30px;
        }

        .logo i{
            font-size:40px;
            color:#f0b429;
        }

        .logo h4{
            margin:0;
            color:#f0b429;
            font-weight:700;
        }

        .sidebar ul{
            list-style:none;
            padding:0;
        }

        .sidebar ul li{
            padding:14px;
            margin-bottom:8px;
            border-radius:10px;
            cursor:pointer;
            transition:.3s;
        }

        .sidebar ul li:hover,
        .sidebar ul .active{
            background:#f0b429;
            color:black;
        }

        .sidebar ul li i{
            width:30px;
        }

        /* MAIN */

        .main{
            margin-left:260px;
            width:100%;
        }

        /* NAVBAR */

        .navbar-custom{
            background:#08111d;
            padding:20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-bottom:1px solid #182536;
        }

        .search-box{
            width:350px;
            background:#111b29;
            border:none;
            color:white;
            padding:10px;
            border-radius:10px;
        }

        .profile{
            display:flex;
            align-items:center;
            gap:20px;
        }

        .profile img{
            width:40px;
            height:40px;
            border-radius:50%;
        }

        /* CONTENT */

        .content{
            padding:25px;
        }

        /* CARDS */

        .stat-card{
            background:#101b2b;
            border:1px solid #1b2a3d;
            border-radius:15px;
            padding:20px;
            margin-bottom:20px;
            transition:.3s;
        }

        .stat-card:hover{
            transform:translateY(-5px);
        }

        .stat-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .stat-icon{
            width:55px;
            height:55px;
            border-radius:50%;
            background:#f0b42920;
            display:flex;
            justify-content:center;
            align-items:center;
            color:#f0b429;
            font-size:22px;
        }

        .stat-card h2{
            margin-top:15px;
            color:#fff;
        }

        .growth{
            color:#4ade80;
        }

        .dashboard-box{
    background:#101b2b;
    border:1px solid #1b2a3d;
    border-radius:15px;
    padding:20px;
    margin-bottom:20px;
    
}

.dashboard-box h5{
    margin-bottom:20px;
}

.service-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 0;
    border-bottom:1px solid #1b2a3d;
}

.service-item:last-child{
    border:none;
}

.service-icon{
    width:40px;
    height:40px;
    border-radius:50%;
    background:#f0b42920;
    color:#f0b429;
    display:flex;
    align-items:center;
    justify-content:center;
}

.chart-container{
    position:relative;
    height:250px;
   
}

.small-chart{
    position:relative;
    height:220px;
    width: 350px;
}

/* ================= APPOINTMENT CALENDAR ================= */

.calendar-table{
    width:100%;
    border-collapse:separate;
    border-spacing:8px;
    color:white;
}


.calendar-table th{

    color:#f0b429;
    font-size:14px;
    font-weight:600;
    text-transform:uppercase;
    padding:12px;
    letter-spacing:1px;
    background:rgb(31, 31, 31); 

}



.calendar-table td{

    height:75px;
    text-align:center;
    vertical-align:middle;
    background: rgb(31, 31, 31);

}



/* Calendar Date Circle */

.calendar-day{

    width:52px;
    height:52px;

    margin:auto;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:15px;

    background:#111c2d;

    border:1px solid #26364d;

    color:#ffffff;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    position:relative;

    transition:all .3s ease;

}



/* Hover */

.calendar-day:hover{

    transform:translateY(-5px);

    background:#18283d;

    border-color:#f0b429;

    box-shadow:
    0 0 15px rgba(240,180,41,.5);

}



/* Today */

.calendar-day.today{

    border:2px solid #f0b429;

    color:#f0b429;

}



/* One Booking */

.one-booking{

    background:linear-gradient(
        135deg,
        #16a34a,
        #15803d
    );

    border:none;

    color:white;

    box-shadow:
    0 0 18px rgba(22,163,74,.45);

}



/* Multiple Booking */

.full-booking{

    background:linear-gradient(
        135deg,
        #dc2626,
        #991b1b
    );

    border:none;

    color:white;

    box-shadow:
    0 0 18px rgba(220,38,38,.45);

}



/* Booking Indicator Dot */

.one-booking::after,
.full-booking::after{

    content:"";

    position:absolute;

    bottom:5px;

    width:7px;

    height:7px;

    border-radius:50%;

    background:white;

}



/* Legend */

.legend{

    width:14px;

    height:14px;

    display:inline-block;

    border-radius:50%;

    margin-right:8px;

}


.green{

    background:#16a34a;

    box-shadow:
    0 0 10px rgba(22,163,74,.8);

}



.red{

    background:#dc2626;

    box-shadow:
    0 0 10px rgba(220,38,38,.8);

}



/* Calendar Header */

.dashboard-box .calendar-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

}



/* Month Badge */

.badge.bg-warning{

    background:#f0b429!important;

    padding:8px 15px;

    border-radius:20px;

    font-weight:600;

}



/* Empty Days */

.calendar-table td:empty{

    background:transparent;

}


    </style>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">
            <div>
                <h4>Merit Motronic</h4>
                <small>Admin Panel</small>
            </div>
        </div>

        <ul>

             <li class="active">
                    <i class="fa fa-chart-line"></i>
                    Dashboard
                </li>

                <li>
         <a href="/categories" style="text-decoration:none; color:inherit;">
              <i class="fa-solid fa-layer-group"></i>
                   Categories
                       </a>
                </li>


                  <li>
                  <a href="/inventory" style="text-decoration:none; color:inherit;">
                     <i class="fa-solid fa-box"></i>
                Inventory
                     </a>
                 </li>

            <li>
                <a href="/mechanics" style="text-decoration:none; color:inherit;">
                <i class="fa-solid fa-user-gear"></i>
                Mechanics
                </a>
            </li>

            <li>
                 <a href="/reports" style="text-decoration:none; color:inherit;">
                <i class="fa-solid fa-chart-column"></i>
                Reports
            </li>

            <li>
                <a href="/users" style="text-decoration:none; color:inherit;">
                <i class="fa-solid fa-users-gear"></i>
                Users / Roles
                </a>
            </li>

            <li>
                    <a href="/logout" style="color: inherit; text-decoration: none;">
                    <i class="fa fa-right-from-bracket"></i>
                    Logout
                    </a>
                </li>

        </ul>

    </div>

    <!-- MAIN -->

    <div class="main">

        <!-- TOPBAR -->

        <div class="navbar-custom">

            <input type="text"
                   class="search-box"
                   placeholder="Search anything...">

            <div class="profile">

                <i class="fa-solid fa-bell"></i>

                <i class="fa-solid fa-message"></i>

               <img src="{{ asset('images/team4.jpeg') }}">

                <div>
                    <strong>Administrator</strong><br>
                </div>

            </div>

        </div>

        <!-- CONTENT -->

        <div class="content">

            <h2>
                Welcome back, Admin! 
            </h2>

            <p>
                Here's what's happening with your garage today.
            </p>

            <!-- STATISTICS -->

            <div class="row">

                <div class="col-md-3">

                    <div class="stat-card">

                        <div class="stat-top">

                            <div class="stat-icon">
                                <i class="fa-solid fa-dollar-sign"></i>
                            </div>

                            <span class="growth">
                                ↑ 12.5%
                            </span>

                        </div>

                        <h6>Total Revenue</h6>
                        <h3> Rs.{{ number_format($totalRevenue,2) }}</h3>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="stat-card">

                        <div class="stat-top">

                            <div class="stat-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <span class="growth">
                                ↑ 8.2%
                            </span>

                        </div>

                        <h6>Total Customers</h6>
                        <h3>{{ $customerCount }}</h3>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="stat-card">

                        <div class="stat-top">

                            <div class="stat-icon">
                                <i class="fa-solid fa-car"></i>
                            </div>

                            <span class="growth">
                                ↑ 5.7%
                            </span>

                        </div>

                        <h6>Total Vehicles</h6>
                        <h3>{{ $vehicleCount }}</h3>
                       

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="stat-card">

                        <div class="stat-top">

                            <div class="stat-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </div>

                            <span class="growth">
                                ↑ 14.2%
                            </span>

                        </div>

                        <h6>Appointments</h6>
                        <h3>{{ $appointmentCount }}</h3>

                    </div>

                </div>

            

             <div class="col-md-3">

                      <div class="stat-card">

                       <div class="stat-top">

                         <div class="stat-icon">
                            <i class="fa-solid fa-wrench"></i>
                         </div>

                     <span class="growth">
                           ✓ Completed
                     </span>

                     </div>

                    <h6>Completed Services</h6>
                    <h3>{{ $completedServices }}</h3>

               </div>

               </div>

               <div class="col-md-3">

    <div class="stat-card">

        <div class="stat-top">

            <div class="stat-icon">
                <i class="fa-solid fa-clock"></i>
            </div>

            <span class="growth">
                Pending
            </span>

        </div>

        <h6>Pending Jobs</h6>
        <h3>{{ $pendingJobs }}</h3>

    </div>

</div>

<div class="col-md-3">

    <div class="stat-card">

        <div class="stat-top">

            <div class="stat-icon">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>

            <span class="growth">
                Invoices
            </span>

        </div>

        <h6>Total Invoices</h6>
        <h3>{{ $totalInvoices }}</h3>

    </div>

</div>

<div class="col-md-3">

    <div class="stat-card">

        <div class="stat-top">

            <div class="stat-icon">
                <i class="fa-solid fa-box"></i>
            </div>

            <span class="growth">
                Stock
            </span>

        </div>

        <h6>Total Inventory Items</h6>

        <h3>{{ $inventoryCount }}</h3>

    </div>

</div>
</div>

            <!-- Charts Row -->

<div class="row mt-4">

    <!-- Revenue -->

    <div class="col-lg-4">

        <div class="dashboard-box">

            <div class="d-flex justify-content-between">

                <h5>Revenue Overview</h5>

                <small>This Month</small>

            </div>

            <h2>{{ number_format($totalRevenue,2)}}</h2>

            <div class="chart-container">

                <canvas id="revenueChart"></canvas>

            </div>

        </div>

    </div>

   <!-- Low Stock Items -->

<div class="col-lg-3">

    <div class="dashboard-box">

        <div class="d-flex justify-content-between">
            <h5>Low Stock Items</h5>
            <small class="text-danger">Alert</small>
        </div>

        @forelse($lowStock as $item)

        <div class="service-item">

            <div class="d-flex">

                <div class="service-icon">
                    <i class="fa-solid fa-box"></i>
                </div>

                <div class="ms-3">
                    <strong>{{ $item->part_name }}</strong><br>
                    <small>Stock: {{ $item->stock }}</small>
                </div>

            </div>

            @if($item->stock <= 2)
                <span class="text-warning">Critical</span>
            @else
                <span class="text-danger">Low</span>
            @endif

        </div>

        @empty

        <div class="text-center py-3">
            <span class="text-success">No low stock items</span>
        </div>

        @endforelse

    </div>

</div>
    <!-- Doughnut -->

    <div class="col-lg-4">

        <div class="dashboard-box">

            <div class="d-flex justify-content-between">

                <h5>Revenue by Service</h5>

                <small>View</small>

            </div>

            <div class="small-chart">

                <canvas id="serviceChart"></canvas>

            </div>

        </div>

    </div>

    <!-- Booking -->

    <div class="col-lg-8">

    <div class="dashboard-box">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5>
                <i class="fa-solid fa-calendar-days text-warning"></i>
                Appointment Calendar
            </h5>

            <span class="badge bg-warning text-dark">
                {{ now()->format('F Y') }}
            </span>

        </div>

        <table class="table table-borderless text-center calendar-table">

            <thead>

                <tr>

                    <th>Mon</th>
                    <th>Tue</th>
                    <th>Wed</th>
                    <th>Thu</th>
                    <th>Fri</th>
                    <th>Sat</th>
                    <th>Sun</th>

                </tr>

            </thead>

            <tbody>

            @php

            $daysInMonth = now()->daysInMonth;

            $firstDay = now()->startOfMonth()->dayOfWeekIso;

            $day = 1;

            @endphp

            @for($row=0;$row<6;$row++)

            <tr>

                @for($col=1;$col<=7;$col++)

                    @if(($row==0 && $col<$firstDay) || $day>$daysInMonth)

                        <td></td>

                    @else

                        @php

                            $count = $calendarBookings[$day] ?? 0;

                        @endphp

                        <td>

                            @if($count==0)

                                <div class="calendar-day"
                                     onclick="showAppointments({{ $day }})">

                                      {{ $day }}

                                </div>

                            @elseif($count==1)

                                <div class="calendar-day one-booking"

                                    onclick="showAppointments({{ $day }})">
                                     {{ $day }}

                                </div>

                            @else

                                <div class="calendar-day full-booking"

                                     onclick="showAppointments({{ $day }})">
                                      {{ $day }}

                                </div>

                            @endif

                        </td>

                        @php $day++; @endphp

                    @endif

                @endfor

            </tr>

            @endfor

            </tbody>

        </table>

        <div class="mt-3 d-flex gap-4">

            <div>

                <span class="legend green"></span>

                1 Appointment

            </div>

            <div>

                <span class="legend red"></span>

                Fully Booked

            </div>

        </div>

    </div>

</div>

    <div class="col-lg-4">

    <div class="dashboard-box">

        <div class="d-flex justify-content-between">
            <h5>Users / Roles</h5>

            <a href="{{ route('users.create') }}" class="btn btn-warning btn-sm">
                View All
            </a>
        </div>

        <table class="table table-dark table-borderless mt-3">

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>

                @foreach($users as $user)

                <tr>
                    <td>{{ $user->name }}</td>

                    <td>
                        @if($user->role=='admin')
                            <span class="badge bg-danger">Admin</span>

                        @elseif($user->role=='receptionist')
                            <span class="badge bg-primary">Receptionist</span>

                        @else
                            <span class="badge bg-success">Mechanic</span>
                        @endif
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

        <a href="{{ route('users.index') }}" class="btn btn-warning w-100">
            <i class="fa-solid fa-user-plus"></i>
            Create New User
        </a>

    </div>

</div>

</div>

        </div>

    </div>

</div>
<script>

// =======booking appointment table ==========

const appointments = @json($appointments);


function showAppointments(day){

    let html = '';
    let found = false;


    appointments.forEach(function(item){


        let appointmentDate = new Date(item.preferred_date);


        let appointmentDay = appointmentDate.getDate();

        let appointmentMonth = appointmentDate.getMonth();

        let currentMonth = new Date().getMonth();



        if(appointmentDay == day && appointmentMonth == currentMonth){


            found = true;


            html += `

            <div class="card bg-secondary text-white mb-3">

                <div class="card-body">


                    <h5>
                    <i class="fa fa-user"></i>
                    ${item.customer_name}
                    </h5>


                    <p>
                    <b>Vehicle:</b>
                    ${item.vehicle_number}
                    </p>


                    <p>
                    <b>Time:</b>
                    ${item.preferred_time}
                    </p>


                    <p>
                    <b>Service:</b>
                    ${item.service_type}
                    </p>


                    <p>
                    <b>Status:</b>
                    ${item.status}
                    </p>


                </div>

            </div>

            `;


        }


    });



    if(!found){

html = `

<div class="text-center p-4">

<i class="fa-solid fa-calendar-xmark fa-3x text-warning"></i>

<h5 class="mt-3">
No appointments
</h5>

<p class="text-secondary">
There are no bookings for this date.
</p>

</div>

`;

}



    document.getElementById('appointmentContent').innerHTML = html;


    let modal = new bootstrap.Modal(
        document.getElementById('appointmentModal')
    );


    modal.show();

}

let revenueChart, serviceChart;
function initCharts() {

    // ================= REVENUE =================
    const revenueData =@json($monthlyRevenue);

    revenueChart = new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov'],
            datasets: [{
                label:"Revenue",
                data:revenueData,
                borderColor: '#f0b429',
                tension: 0.4
            }]
        },
        options: {
            animation: {
                duration: 10000,
                easing: 'easeInOutQuart'
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

    // ================= SERVICE =================
    const serviceLabels = @json($serviceRevenue->pluck('service_type'));

    const serviceTotals = @json($serviceRevenue->pluck('total'));

    serviceChart = new Chart(document.getElementById('serviceChart'), {
        type: 'doughnut',
        data: {
            labels: serviceLabels,
            datasets: [{
                data: serviceTotals,
                backgroundColor: ['#f0b429','#9ca3af','#3b82f6','#d97706']
            }]
        },
        options: {
            animation: {
                duration: 10000,
                easing: 'easeInOutQuart'
            }
        }
    });

    
    
    // ================= RESTART ANIMATION ONLY =================
    setInterval(() => {

        revenueChart.reset();
        serviceChart.reset();

        revenueChart.update('active');
        serviceChart.update('active');

    }, 12000);
}

// start
initCharts();
</script>

<!-- Appointment Details Modal -->

<div class="modal fade" id="appointmentModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content bg-dark text-white">

            <div class="modal-header">

                <h5 class="modal-title">
                    Appointment Details
                </h5>

                <button type="button" 
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>


            <div class="modal-body" id="appointmentContent">

            </div>


        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>