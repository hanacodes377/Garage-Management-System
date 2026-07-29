<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Vehicle;
use App\Models\Service;
use App\Models\Inventory;
use App\Models\mechanic;
use App\Models\Category;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ReportController extends Controller
{


public function index()
{

    return view('reports.index',[

        'totalRevenue'
        => Invoice::sum('grand_total'),


        'totalJobs'
        => Service::count(),


        'customerCount'
        => Customer::count(),


        'vehicleCount'
        => Vehicle::count(),


        'serviceCount'
        => Service::count(),


        'appointmentCount'
        => 0,


        'inventoryCount'
        => Inventory::count()

    ]);

}


public function revenue(Request $request)
{

    $query = Invoice::with([
        'service.customer',
        'service.vehicle'
    ]);


    // Filter From Date
    if($request->from_date)
    {
        $query->whereDate(
            'created_at',
            '>=',
            $request->from_date
        );
    }


    // Filter To Date
    if($request->to_date)
    {
        $query->whereDate(
            'created_at',
            '<=',
            $request->to_date
        );
    }


    // Filter Payment Status
    if($request->status)
    {
        $query->where(
            'payment_status',
            $request->status
        );
    }


    $invoices = $query->latest()->get();



    // Monthly Revenue Chart

    $chartLabels = [];

    $chartData = [];


    for($month = 1; $month <= 12; $month++)
    {

        $chartLabels[] = date(
            'M',
            mktime(0,0,0,$month,1)
        );


        $chartData[] = Invoice::whereMonth(
            'created_at',
            $month
        )
        ->sum('grand_total');

    }



    return view('reports.revenue',[


        'invoices'=>$invoices,


        'totalSales'
        =>$invoices->sum('grand_total'),


        'totalPaid'
        =>$invoices->sum('paid_amount'),


        'totalDue'
        =>$invoices->sum('due_amount'),


        'chartLabels'=>$chartLabels,


        'chartData'=>$chartData


    ]);

}




public function customer(Request $request)
{

    $query = Customer::withCount([
        'vehicles',
        'services'
    ]);


    // ==========================
    // DATE FILTER
    // ==========================

    if($request->from)
    {
        $query->whereDate(
            'created_at',
            '>=',
            $request->from
        );
    }


    if($request->to)
    {
        $query->whereDate(
            'created_at',
            '<=',
            $request->to
        );
    }



    // ==========================
    // SEARCH CUSTOMER
    // ==========================

    if($request->search)
    {

        $query->where('name','like',
            '%'.$request->search.'%'
        );

    }



    $customers = $query
        ->latest()
        ->get();



    // ==========================
    // CUSTOMER TYPE FILTER
    // ==========================

    if($request->type == "new")
    {

        $customers = $customers->filter(function($customer){

            return $customer->services_count == 0;

        });

    }


    if($request->type == "returning")
    {

        $customers = $customers->filter(function($customer){

            return $customer->services_count > 0;

        });

    }



    // ==========================
    // COUNTS
    // ==========================


    $customerCount = Customer::count();


    $vehicleCount = Vehicle::count();


    $serviceCount = Service::count();



    // New Customers

    $newCustomers = Customer::whereDoesntHave('services')
        ->count();



    // Returning Customers

    $returningCustomers = Customer::whereHas('services')
        ->count();



    // Top Customers

    $topCustomers = Customer::withCount('services')
        ->orderBy(
            'services_count',
            'desc'
        )
        ->take(5)
        ->get();



    // ==========================
    // MONTHLY CHART
    // ==========================


    $monthLabels = [];

    $customerData = [];


    for($month=1;$month<=12;$month++)
    {

        $monthLabels[] = date(
            'M',
            mktime(0,0,0,$month,1)
        );


        $customerData[] =
        Customer::whereMonth(
            'created_at',
            $month
        )
        ->count();

    }



    return view('reports.customer',[


        'customers'=>$customers,


        'customerCount'=>$customerCount,


        'vehicleCount'=>$vehicleCount,


        'serviceCount'=>$serviceCount,


        'newCustomers'=>$newCustomers,


        'returningCustomers'=>$returningCustomers,


        'topCustomers'=>$topCustomers,


        'monthLabels'=>$monthLabels,


        'customerData'=>$customerData

    ]);

}



public function vehicles()
{


return view('reports.vehicles',[

'vehicles'=>Vehicle::all()

]);


}



public function services(Request $request)
{

    $query = Service::with([
        'customer',
        'vehicle'
    ]);


    // Date Filter

    if($request->from)
    {

        $query->whereDate(
            'service_date',
            '>=',
            $request->from
        );

    }


    if($request->to)
    {

        $query->whereDate(
            'service_date',
            '<=',
            $request->to
        );

    }



    // Status Filter

    if($request->status)
    {

        $query->where(
            'status',
            $request->status
        );

    }



    $services = $query
        ->latest()
        ->get();



    // Summary Cards


    $totalServices = Service::count();



    $pendingServices = Service::where(
        'status',
        'Pending'
    )->count();



    $progressServices = Service::where(
        'status',
        'In Progress'
    )->count();



    $completedServices = Service::where(
        'status',
        'Completed'
    )->count();




    // Monthly Service Chart


    $monthLabels=[];

    $serviceData=[];



    for($month=1;$month<=12;$month++)
    {

        $monthLabels[] = date(
            'M',
            mktime(0,0,0,$month,1)
        );


        $serviceData[] =
        Service::whereMonth(
            'service_date',
            $month
        )
        ->count();

    }



    // Service Types


    $serviceTypes = Service::select(
        'service_type'
    )
    ->selectRaw(
        'count(*) as total'
    )
    ->groupBy(
        'service_type'
    )
    ->get();



    return view('reports.service',[


        'services'=>$services,


        'totalServices'=>$totalServices,


        'pendingServices'=>$pendingServices,


        'progressServices'=>$progressServices,


        'completedServices'=>$completedServices,


        'monthLabels'=>$monthLabels,


        'serviceData'=>$serviceData,


        'serviceTypes'=>$serviceTypes


    ]);

}



public function inventory(Request $request)
{


$query = Inventory::query();


// Search item

if($request->search)
{

    $query->where(
        'part_name',
        'like',
        '%'.$request->search.'%'
    );

}


// Category filter

if($request->category)
{

    $query->where(
        'category_id',
        $request->category
    );

}



// Get items

$items = $query->latest()->get();
 $categories = Category::all();



// Summary

$totalItems = Inventory::count();


$availableItems = Inventory::where(
    'stock',
    '>',
    5
)->count();



$lowStock = Inventory::whereBetween(
    'stock',
    [1,5]
)->count();



$outStock = Inventory::where(
    'stock',
    0
)->count();



$totalValue = Inventory::sum(
    DB::raw('stock * unit_price')
);




return view('reports.inventory',[


'items'=>$items,


'totalItems'=>$totalItems,

'categories'=>$categories,

'availableItems'=>$availableItems,


'lowStock'=>$lowStock,


'outStock'=>$outStock,


'totalValue'=>$totalValue


]);


}



public function mechanics(Request $request)
{
    $query = Service::query();

    // Date Filter
    if ($request->from) {
        $query->whereDate('service_date', '>=', $request->from);
    }

    if ($request->to) {
        $query->whereDate('service_date', '<=', $request->to);
    }

    // Mechanic Filter
    if ($request->mechanic) {
        $query->where('mechanic_id', $request->mechanic);
    }

    $services = $query->get();

    // Summary Cards
    $totalMechanics = Service::whereNotNull('mechanic_id')
        ->distinct('mechanic_id')
        ->count('mechanic_id');

    $assignedJobs = Service::count();

    $completedJobs = Service::where('status', 'Completed')->count();

    $pendingJobs = Service::whereIn('status', [
        'Pending',
        'Assigned',
        'In Progress'
    ])->count();

    // Performance Table
    $mechanics = Service::select('mechanic_id')
        ->selectRaw('COUNT(*) as total_jobs')
        ->selectRaw("SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) as completed_jobs")
        ->selectRaw("SUM(CASE WHEN status!='Completed' THEN 1 ELSE 0 END) as pending_jobs")
        ->whereNotNull('mechanic_id')
        ->groupBy('mechanic_id')
        ->get();

    return view('reports.mechanic', compact(
        'services',
        'mechanics',
        'totalMechanics',
        'assignedJobs',
        'completedJobs',
        'pendingJobs'
    ));
}

public function appointments(Request $request)
{


$query = \App\Models\Appointment::query();



if($request->from){

$query->whereDate(
'preferred_date',
'>=',
$request->from
);

}



if($request->to){

$query->whereDate(
'preferred_date',
'<=',
$request->to
);

}



if($request->status){

$query->where(
'status',
$request->status
);

}



$appointments=$query->latest()->get();



$monthLabels=[];

$appointmentData=[];



for($i=1;$i<=12;$i++)
{

$monthLabels[]=date(
'M',
mktime(0,0,0,$i,1)
);


$appointmentData[]=

\App\Models\Appointment::whereMonth(
'preferred_date',
$i
)->count();


}





return view('reports.appointment',[


'appointments'=>$appointments,


'totalAppointments'=>\App\Models\Appointment::count(),


'pendingAppointments'=>\App\Models\Appointment::where(
'status','Pending'
)->count(),


'completedAppointments'=>\App\Models\Appointment::where(
'status','Completed'
)->count(),


'cancelledAppointments' => \App\Models\Appointment::whereIn('status', [
    'Cancelled by Customer',
    'Cancelled by Receptionist'
])->count(),


'monthLabels'=>$monthLabels,


'appointmentData'=>$appointmentData


]);


}
}

