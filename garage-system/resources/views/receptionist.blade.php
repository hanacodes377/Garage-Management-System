<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Receptionist Dashboard</title>
    
     @vite('resources/css/receptionist.css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


</head>
<body>

    <div class="main-container">

        <!-- sidebar -->
          <div class="sidebar">
            <div class="logo-section">
                <h3>Merit Motronic</h3>
                <p>Receptionist Panel</p>
            </div>

            <ul>
                <li class="active">
                    <i class="fa fa-chart-line"></i>
                    Dashboard
                </li>

                <li>
                    <a href="/customers" style="text-decoration:none; color:inherit;">
                    <i class="fa fa-user"></i>
                    Customers
                    </a>
                </li>

                 <li>
                    <a href="/vehicles" style="text-decoration:none; color:inherit;">
                    <i class="fa fa-car"></i>
                    vehicles
                    </a>
                </li>

                <li>
                    <a href="/admin/appointments" style="text-decoration:none; color:inherit;">
                     <i class="fa fa-calendar-check"></i>
                             Appointments
                     </a>
                 </li>
                 
                 <li>
                    <a href="/service/store" style="text-decoration:none; color:inherit;">
                     <i class="fa fa-wrench"></i>
                    Services
                     </a>
                 </li>
                  
                 <li>
                  <a href="/invoice/create" style="text-decoration:none; color:inherit;">
                     <i class="fa fa-file-invoice"></i>
                    Billing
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
            <div class="content">
                
            <div class="topbar">

    <!-- Left Side -->
    <div class="top-left">
        <div class="profile">
           <img src="{{ asset('images/team2.webp') }}"
                 class="profile-img">

            <div>
                <h5 class="mb-0">Welcome Back!</h5>
                <small>Receptionist</small>
            </div>
        </div>
    </div>

    <!-- Center -->
    <div class="top-center">
        <div class="search-box">
            <i class="fa fa-search"></i>

            <input type="text"
                   placeholder="Search customer, vehicle, invoice...">
        </div>
    </div>

    <!-- Right Side -->
    <div class="top-right">

        <button class="icon-btn">
            <i class="fa fa-bell"></i>
            <span class="badge"></span>
        </button>

        <button class="icon-btn">
            <i class="fa fa-envelope"></i>
        </button>

        <div class="profile-small">
            <img src="{{ asset('images/team2.webp') }}">
            <span>Receptionist</span>
        </div>

    </div>

</div>

            <div class="row mt-4 g-4">
                <div class="col-md-3">
                    <div class="dashboard-card blue">
                        <i class="fa fa-users"></i>
                        <h2>{{ $customerCount }}</h2>
                        <p>Total Customer</p>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="dashboard-card green">
                        <i class="fa fa-car"></i>
                        <h2>{{$vehicleCount}}</h2>
                        <p>Registered Vehicle</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="dashboard-card yellow">
                        <i class="fa fa-wrench"></i>
                        <h2>{{ $pendingServices }}</h2>
                        <p>Pending Services</p>
                    </div>
                </div>

            <div class="col-md-3">
                <div class="dashboard-card purple">
                    <i class="fa fa-money-bill"></i>
                        <h2>Rs.55k</h2>
                        <p>Today's Income</p>
                </div>
            </div>
            </div>
            
            <div class="row mt-4 g-4">

                <!-- Quick actions -->
                <div class="col-md-3">
                    <div class="box">
                        <h5 class="mb-4">
                            Quick Actions
                        </h5>

                       <a href="/customers" class="action-btn customer">

                            <i class="fa fa-user"></i>
                            Add Customer
                        </a>


                        <a href="/vehicles" class="action-btn vehicle">

                            <i class="fa fa-car"></i>
                            Register Vehicle
                        </a>

                        <a href="/service/store" class="action-btn service">

                            <i class="fa fa-wrench"></i>
                            Create Service
                        </a>

                         <a href="/invoice/create" class="action-btn invoice">

                            <i class="fa fa-file-invoice"></i>
                                Generate Invoice
                        </a>
                        
                    </div>
                </div>


                <!--table-->

                <div class="col-md-6">
                    <div class="box">
                        <div class="table-header">
                            <h5>
                                Recent Services
                            </h5>
                            <a href="{{ route('services.index') }}"
                             class="btn btn-primary">
                                  View All
                             </a>
                        </div>
                        <table class="table-w">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Status</th>

                                </tr>
                            </thead>

                           <tbody>
@foreach($recentServices as $service)
<tr>
    <td>{{ $service->id }}</td>

    <td>
        {{ $service->customer->name }}
    </td>

    <td>
        {{ $service->vehicle->vehicle_number }}
    </td>

    <td>
        @if($service->status == 'Completed')
            <span class="badge bg-success">
                Completed
            </span>

        @elseif($service->status == 'In Progress')
            <span class="badge bg-primary">
                In Progress
            </span>

        @elseif($service->status == 'Pending')
            <span class="badge bg-warning">
                Pending
            </span>

        @endif
    </td>
</tr>
@endforeach
</tbody>
 </table>
</div>
   </div>


                <!--search box-->
                <div class="col-md-3">
                    <div class="box">
                        <h5 class="mb-4">
                            Search vehicle
                        </h5>
                        <form action="{{ route('vehicle.search') }}" method="GET">

                            <input type="text" name="vehicle_number" class="form-control mb-3" placeholder="Enter Vehicle Number">

                            <button type="submit" class="search-btn">
                                Search
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>


   
</body>
</html>