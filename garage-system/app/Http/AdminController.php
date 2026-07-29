<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Service;
//use App\Models\Inventory;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalCustomers = Customer::count();

        $totalVehicles = Vehicle::count();

        $totalAppointments = Appointment::count();

        $totalRevenue = Invoice::sum('grand_total');

        $totalServices = Service::count();

       /* $lowStocks = Inventory::where('stock','<=',5)
                        ->take(5)
                        ->get();*/

        // Revenue chart
        $monthlyRevenue = [];

        for($i=1;$i<=12;$i++)
        {
            $monthlyRevenue[] =
                Invoice::whereMonth('created_at',$i)
                       ->sum('grand_total');
        }

        // Booking chart
        $monthlyBookings = [];

        for($i=1;$i<=12;$i++)
        {
            $monthlyBookings[] =
                Appointment::whereMonth('created_at',$i)
                           ->count();
        }

       // ================= APPOINTMENT CALENDAR =================

        $appointments = Appointment::all();


        $calendarBookings = [];


        foreach($appointments as $appointment)
        {

            $day = date('j', strtotime($appointment->preferred_date));

             

            $calendarBookings[$day][] = [

                'status'=>$appointment->status,

                'customer'=>$appointment->customer_name

            ];

        }




        // Service chart
        $oil =
            Service::where('service_type','Oil Change')
                   ->count();

        $full =
            Service::where('service_type','Full Service')
                   ->count();

        $brake =
            Service::where('service_type','Brake Repair')
                   ->count();

        $engine =
            Service::where('service_type','Engine Repair')
                   ->count();

        return view(
            'admin',
            compact(
                'totalCustomers',
                'totalVehicles',
                'totalAppointments',
                'totalRevenue',
                'totalServices',
                'lowStocks',
                'monthlyRevenue',
                'monthlyBookings',
                'oil',
                'full',
                'brake',
                'engine',
                'appointments',
                'calendarBookings'
            )
        );
    }
}