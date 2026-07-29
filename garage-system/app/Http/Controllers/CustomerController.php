<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
 public function index()
 {
    $customers = Customer::all();
    return view('customers',compact('customers'));
 }
 public function store(Request $request)
 {
    Customer::create([
        'name'=> $request->name,
        'phone'=> $request->phone,
        'email'=> $request->email

    ]);
    return redirect('/customers');
 }

public function destroy($id)
{
   Customer::findOrFail($id)->delete();
   return redirect('/customers')->with('success','Customer deleted Succesfully');

}

public function edit($id){
   $customers=Customer::findOrFail($id);
   return view('customer_edit',compact('customers'));
}

public function update(Request $request,$id){
   $customers= Customer::findOrfail($id);

   $customers->update([
      'name'=>$request->name,
      'phone'=>$request->phone,
      'email'=>$request->email,
   ]);
   return redirect('/customers')->with('sucess','customer updated Successfully');
   
}

}
