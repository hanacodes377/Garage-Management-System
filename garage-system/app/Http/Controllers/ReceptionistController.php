<?php
namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ReceptionistController extends Controller
{

public function receptionist()
{
    $customerCount = Customer::count();
    $vehicleCount = Vehicle::count();

    $pendingServices = Service::where('status','pending')->count();

    $recentappointments = Appointment::latest()
        ->take(5)
        ->get();

$recentServices=Service::with([
    'customer',
    'vehicle'
])
         ->latest()
         ->take(5)
         ->get();

    return view('receptionist', compact(
        'customerCount',
        'vehicleCount',
        'pendingServices',
        'recentappointments',
        'recentServices'
    ));
}

}