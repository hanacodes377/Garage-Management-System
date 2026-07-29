<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Support\Str;
use App\Mail\AppointmentReceivedMail;
use App\Mail\AppointmentCancelledMail;
use App\Mail\AppointmentConfirmedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;


class AppointmentController extends Controller
{
    //customer booking form
    public function index(){
        $appointments = Appointment::all();

        return view('appointments', compact('appointments'));
    }

    //appointment table
    public function adminIndex()
{
    $appointments = Appointment::all();

    return view('appointments.admin_index', compact('appointments'));
}

    public function edit($id)
{
    $appointment = Appointment::findOrFail($id);

    return view(
        'appointments.edit',
        compact('appointment')
    );
}


    public function update(Request $request,$id)
{
    $appointment = Appointment::findOrFail($id);


    $appointment->update([
        'status'=>$request->status
    ]);


    if($request->status == "Confirmed")
    {
        Mail::to($appointment->email)
        ->send(new AppointmentConfirmedMail($appointment));
    }


    return redirect()
    ->route('appointments.admin_index')
    ->with('success','Appointment updated successfully');
}
     public function store(Request $request){

      $request->validate([
        'customer_name' => 'required',
        'phone' => 'required|digits:10',
        'email' => 'required|email',
        'vehicle_number' => 'required',
        'service_type' => 'required',
        'preferred_date' => 'required',
        'preferred_time' => 'required',
    ]);


      $appointmentCount = Appointment::where('preferred_date',$request->preferred_date)
    ->whereIn('status',['Pending','Confirmed'])
    ->count();

       if($appointmentCount >=2){
        return back()->with('error','Sorry! Only 2 appointments can be booked for this date.');

       }

       $appointment =  Appointment::create([
            'customer_name'=>$request->customer_name,
            'phone'=>$request->phone,
            'email'=>$request->email,
            'vehicle_number'=>$request->vehicle_number,
            'service_type'=>$request->service_type,
            'preferred_date'=>$request->preferred_date,
            'preferred_time'=>$request->preferred_time,
            'notes'=>$request->notes,
            'status'=>'Pending',

            'token'=>Str::random(40)
        ]);

        Mail::to($appointment->email)
    ->send(new AppointmentReceivedMail($appointment));

        return redirect('/appointments')->with('success','booked successfully');
     }
     public function destroy($id)
{
    Appointment::findOrFail($id)->delete();

    return redirect()
        ->route('appointments.admin_index')
        ->with('success','Appointment deleted successfully');
}
     
public function checkDate($date)
{

   $appointments = Appointment::where('preferred_date',$date)
    ->whereIn('status',['Pending','Confirmed'])
    ->count();


    if($appointments >= 2)
    {

        return response()->json([

            'status'=>'unavailable',

            'message'=>'❌ Sorry! This date is fully booked.'

        ]);

    }
    else
    {

        $slots = 2 - $appointments;

        return response()->json([

            'status'=>'available',

            'message'=>"✅ Available ($slots slot(s) remaining)"

        ]);

    }

}


public function manage($token)
{

    $appointment = Appointment::where('token',$token)
        ->firstOrFail();


    return view(
        'appointments.manage',
        compact('appointment')
    );

}

public function cancel(Request $request,$token)
{

    $appointment = Appointment::where('token',$token)
        ->firstOrFail();


    $appointment->update([

        'status'=>'Cancelled by Customer',

        'reason'=>$request->reason,

        'cancelled_at'=>now()

    ]);


    return redirect()
        ->route('appointment.manage',$token)
        ->with(
            'success',
            'Appointment cancelled successfully'
        );

}

public function receptionistCancel(Request $request,$id)
{

    $appointment = Appointment::findOrFail($id);


    $appointment->update([

        'status'=>'Cancelled by Receptionist',

        'reason'=>$request->reason,

        'cancelled_at'=>now()

    ]);


    Mail::to($appointment->email)
        ->send(new AppointmentCancelledMail($appointment));


    return redirect()
        ->route('appointments.admin_index')
        ->with(
            'success',
            'Appointment cancelled and customer notified'
        );

}
     
}
