<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\Request;


class MechanicController extends Controller
{


    public function index()
    {

        $mechanics = Mechanic::all();

        return view('mechanics.index',
        compact('mechanics'));

    }



    public function create()
    {

        return view('mechanics.create');

    }



    public function store(Request $request)
    {


        $request->validate([

            'name'=>'required',
            'phone'=>'required',
            'email'=>'nullable|email',
            'specialization'=>'required',
            'status'=>'required'

        ]);



        Mechanic::create([

            'name'=>$request->name,

            'phone'=>$request->phone,

            'email'=>$request->email,

            'specialization'=>$request->specialization,

            'status'=>$request->status

        ]);



        return redirect('/mechanics')
        ->with('success',
        'Mechanic added successfully');


    }



    public function destroy($id)
    {

        Mechanic::findOrFail($id)->delete();

        return back();

    }


}