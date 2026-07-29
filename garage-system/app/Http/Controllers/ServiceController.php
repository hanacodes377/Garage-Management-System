<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use App\Models\Service;
use App\Models\Customer; 
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $services = Service::latest()->get();
            return view('services.index',compact('services'));
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $vehicles = Vehicle::all();
       $mechanics = Mechanic::where('status', 'Available')->get();

        return view('createService',compact(
            'customers',
            'vehicles',
            'mechanics'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

         $request->validate([
         'customer_id' => 'required',
        'vehicle_id' => 'required',
        'phone'=>'required',
        'model'=>'required',
        'year'=>'required',
        'mileage'=>'required',
        'service_type' => 'required',
        'mechanic_id'=>'required',
        'priority'=>'required',
        'service_date' => 'required',
        'complaint'=>'required',
        'notes'=>'required'

    ]);
        Service::create([

        'customer_id'=>$request->customer_id,

        'vehicle_id'=>$request->vehicle_id,

        'phone'=>$request->phone,

        'model'=>$request->model,

        'year'=>$request->year,

        'mileage'=>$request->mileage,

        'service_type'=>$request->service_type,

        'mechanic_id'=>$request->mechanic_id,

        'priority'=>$request->priority,

        'service_date'=>$request->service_date,

        'complaint'=>$request->complaint,

        'notes'=>$request->notes,

        'status'=>'Pending',


    ]);

// Change mechanic status to Busy
    $mechanic = Mechanic::find($request->mechanic_id);

    if ($mechanic) {
        $mechanic->status = 'Busy';
        $mechanic->save();
    }

    return redirect()->back()
                 ->with('success', 'Service created successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $service = Service::findOrFail($id);

        $customers = Customer::all();
        $vehicles = Vehicle::all();
        $mechanics = Mechanic::all();

        return view('services.editService',compact(
            'service',
            'customers',
            'vehicles',
            'mechanics'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Service $service)
{

    $service->update([

        'phone'=>$request->phone,
        'model'=>$request->model,
        'year'=>$request->year,
        'mileage'=>$request->mileage,
        'service_type'=>$request->service_type,
        'mechanic_id'=>$request->mechanic_id,
        'priority'=>$request->priority,
        'service_date'=>$request->service_date,
        'status'=>$request->status,

    ]);


    if($request->status == "Completed"){

        Mechanic::where('id',$request->mechanic_id)
        ->update([
            'status'=>'Available'
        ]);

    }


    return redirect()
    ->route('services.index')
    ->with('success','Service Updated Successfully');

}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $service=Service::findOrFail($id);
        $service->delete();

        return redirect()->route('services.index')
        ->with('success','service Deleted Successfully!');
    }
}
