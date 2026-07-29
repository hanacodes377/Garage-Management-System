<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        $vehicles = Vehicle::with('customer')->get();

        return view('vehicles', compact('customers', 'vehicles'));
    }

public function store(Request $request){
    $data =[
        'customer_id'=>$request->customer_id,
        'vehicle_number'=>$request->vehicle_number,
        'engine_number' => $request->engine_number,
        'brand'=> $request->brand,
        'model'=>$request->model,
        'chassis_number'=>$request->chassis_number
    ];

if ($request->has('same_owner')){

$data['contact_name'] = 'null';
$data['contact_phone'] ='null';
$data['relationship'] ='Owner';

}else{
    $data['contact_name'] = $request->contact_name;
    $data['contact_phone'] = $request->contact_phone;
    $data['relationship'] = $request->relationship;

}

Vehicle::create($data);
  return redirect('/vehicles')->with('success','vehicle added successfully');


}

public function edit($id){
    $vehicle = Vehicle::findOrFail($id);
    $customers=Customer::all();

    return view('vehicle_edit',compact('vehicle','customers'));
}

public function update(Request $request,$id){
    $vehicle = Vehicle::findOrFail($id);

    $vehicle->update([
        'customer_id'=> $request->customer_id,
        'vehicle_number'=>$request->vehicle_number,
        'engine_number'=>$request->engine_number,
        'brand'=>$request->brand,
        'model'=>$request->model,
        'chassis_number'=>$request->chassis_number,
        'contact_name'=>$request->contact_name,
        'contact_phone'=>$request->contact_phone,
        'relationship'=>$request->relationship,


    ]);
     return redirect('/vehicles')->with('success','vehicle updated successfully');
}

public function destroy($id) 
{
    Vehicle::findOrFail($id)->delete();


     return redirect('/vehicles')->with('success','vehicle deleted successfully');
}



public function search(Request $request){
    $vehicle = Vehicle::with(['customer', 'services'])->where(
    'vehicle_number',
    $request->vehicle_number
)->first();

    return view('searchVehicle',compact('vehicle'));


}







}


   


