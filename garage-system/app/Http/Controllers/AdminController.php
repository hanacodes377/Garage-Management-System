<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use carbon\Carbon;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
{
    $customerCount = Customer::count();
    $vehicleCount = Vehicle::count();
    $appointmentCount = Appointment::count();
    $totalRevenue = Invoice::sum('grand_total');
    $completedServices =Service::where('status','Completed')->count();
    $pendingJobs = Service::where('status', 'Pending')->count();
    $totalInvoices = Invoice::count();

    $monthlyRevenue= Invoice::select(
        DB::raw('MONTH(created_at) as month'),
        DB::raw('SUM(grand_total) as total')
    )->groupBy('month')
     ->orderBy('month')
     ->pluck('total');

    $serviceRevenue = Service::select(
        'service_type',
        DB::raw('COUNT(*) as total')
    )
    ->groupBy('service_type')
    ->get();

$currentMonth = Carbon::now()->month;
$currentYear  = Carbon::now()->year;

$calendarBookings = Appointment::whereIn('status',[
        'Pending',
        'Confirmed'
    ])
    ->selectRaw('
        DAY(preferred_date) as day,
        COUNT(*) as total
    ')
    ->whereMonth('preferred_date', $currentMonth)
    ->whereYear('preferred_date', $currentYear)
    ->groupBy('day')
    ->pluck('total','day');


    $appointments = Appointment::whereIn('status',[
        'Pending',
        'Confirmed'
    ])
    ->whereMonth(
        'preferred_date',
        now()->month
    )
    ->whereYear(
        'preferred_date',
        now()->year
    )
    ->orderBy('preferred_date')
    ->orderBy('preferred_time')
    ->get();



$inventoryCount = Inventory::count();

$lowStock = Inventory::where('stock','<=',5)->get();

$users = User::latest()->take(5)->get();


    return view('admin', compact(
        'customerCount',
        'vehicleCount',
        'appointmentCount',
        'totalRevenue',
        'completedServices',
        'pendingJobs',
        'totalInvoices',
        'monthlyRevenue',
        'serviceRevenue',
        'inventoryCount',
        'lowStock',
        'users',
        'calendarBookings',
        'appointments'

    ));
}
}