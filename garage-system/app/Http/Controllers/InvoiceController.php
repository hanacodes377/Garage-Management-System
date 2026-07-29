<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Invoice;
use App\Models\InvoicePart;
use App\Models\InvoiceService;
use App\Models\Inventory;

class InvoiceController extends Controller
{
   public function index()
{
    $invoices = Invoice::latest()->get();

    return view('invoice.index', compact('invoices'));
}

   public function create()
{
    $services = Service::latest()->get();

    $inventory = Inventory::where('stock','>',0)
                ->get();

    return view('invoice', compact(
        'services',
        'inventory'
    ));
}

   public function store(Request $request)
{
    $request->validate([
    'service_id' => 'required',
    'subtotal' => 'required',
    'discount' => 'required',
    'grand_total' => 'required',
    'payment_method'=>'required',
    'payment_status'=>'nullable',
]);

    $service = Service::findOrFail($request->service_id);
    $paidAmount = $request->paid_amount ?? 0;


    $dueAmount = $request->grand_total - $paidAmount;


    if($dueAmount < 0){
        $dueAmount = 0;
    }


    $invoice = Invoice::create([
        'invoice_no'  => 'INV-'.time(),
        'customer_id' => $service->customer_id,
        'vehicle_id'  => $service->vehicle_id,
        'service_id'  => $service->id,
        'subtotal'    => $request->subtotal,
        'discount'    => $request->discount,
        'grand_total' => $request->grand_total,
        'payment_status'=>$request->payment_status ?? 'Pending',
        'paid_amount'=>$paidAmount,
        'due_amount'=>$dueAmount,
        'payment_method' => $request->payment_method ?? 'Cash',
        'card_type'       => $request->card_type,
        'card_last_four'  => $request->card_last_four,
        'card_reference'  => $request->card_reference,
        'bank_name'       => $request->bank_name,
        'bank_reference'  => $request->bank_reference,

    ]);

   if($request->has('parts')){

    foreach($request->parts as $part){


        // Save invoice part
        InvoicePart::create([

            'invoice_id' => $invoice->id,

            'part_name' => $part['name'],

            'quantity' => $part['qty'],

            'unit_price' => $part['price'],

            'total' => $part['qty'] * $part['price'],

        ]);



        // Reduce Inventory Stock

        $inventory = Inventory::where('part_name',$part['name'])
                        ->first();


        if($inventory){

            $inventory->stock = 
            $inventory->stock - $part['qty'];


            if($inventory->stock < 0){

                $inventory->stock = 0;

            }


            $inventory->save();

        }


    }

}

if($request->has('services')){
    foreach($request->services as $charge){
        InvoiceService::create([
            'invoice_id' => $invoice->id,
            'description' => $charge['description'],
            'amount' => $charge['amount'],
        ]);
    }
}
return redirect()
       ->route('show',$invoice->id)
       ->with('success','Invoice generated successfully');
}


public function show($id)
{
    $invoice = Invoice::with(
        'customer',
        'vehicle',
        'parts',
        'invoiceServices'
    )->findOrFail($id);

    return view('show', compact('invoice'));
}
}