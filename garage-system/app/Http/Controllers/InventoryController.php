<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Category;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inventories = Inventory::with('category')->get();
        $categories = Category::all();

        return view('inventory',compact(
            'inventories',
            'categories'
            ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{

    $request->validate([
        'part_name'=>'required',
        'category_id'=>'required',
        'stock'=>'required',
        'unit_price'=>'required',
        'supplier'=>'required'
    ]);


    Inventory::create([

        'part_name'=>$request->part_name,

        'category_id'=>$request->category_id,

        'stock'=>$request->stock,

        'unit_price'=>$request->unit_price,

        'supplier'=>$request->supplier,

        'purchase_date'=>$request->purchase_date,

    ]);


    return back()->with('success','Inventory Added Successfully');

}

    /**
     * Display the specified resource.
     */
    public function show(Inventory $inventory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inventory $inventory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inventory $inventory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $inventory = Inventory::findOrFail($id);

    $inventory->delete();

    return redirect()->route('inventory.index')
                     ->with('success', 'Inventory item deleted successfully!');
}

}