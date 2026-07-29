<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ReceptionistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CategoryController;


Route::get('/users', function () {
    return view('users');
});

Route::post('/users', function (Request $request) {

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    return back()->with('success', 'User Account Created Successfully');
});

Route::post('/login', function (Request $request) {

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {

        $user = Auth::user();

        // ROLE CHECK
        if ($user->role != $request->role) {
            Auth::logout();
            return back()->with('error', 'Role mismatch!');
        }

        // REDIRECT
        if ($user->role == 'admin') {
            return redirect('/admin');
        }

        if ($user->role == 'receptionist') {
            return redirect('/receptionist');
        }

        if ($user->role == 'mechanic') {
            return redirect('/mechanic');
        }
    }

    return back()->with('error', 'Invalid login details');
});


Route::get('/logout', function () {
    Auth::logout();
    return redirect('/');
});


Route::get('/receptionist',[ ReceptionistController::class,'receptionist']);


Route::get('/customers',[CustomerController::class, 'index']);
Route::post('/customers',[CustomerController::class, 'store']);
Route::get('/vehicles',[VehicleController::class,'index']);
Route::post('/vehicles',[VehicleController::class,'store']);


Route::get('/', function () {
    return view('home');
});

Route::get('/login',function() {
    return view('login');
});

Route::post('/login', function(Request $request){


$credentials=$request->only(
    'email',
    'password'
);



if(Auth::attempt($credentials))
{


$user=Auth::user();



if($user->role != $request->role)
{

Auth::logout();

return back()
->with(
'error',
'Role mismatch'
);

}



if($user->role=='admin')
{

return redirect('/admin');

}



if($user->role=='receptionist')
{

return redirect('/receptionist');

}



if($user->role=='mechanic')
{

return redirect()
->route('mechanic.dashboard');

}


}



return back()
->with(
'error',
'Invalid Login Details'
);



});


//vehicle-edit
Route::get('/vehicles/{id}/edit',[VehicleController::class,'edit']);
Route::put('/vehicles/{id}',[VehicleController::class,'update']);
Route::delete('/vehicles/{id}',[VehicleController::class,'destroy']);


//customer-edit
Route::get('customers/{id}/edit',[CustomerController::class,'edit']);
Route::put('customers/{id}',[CustomerController::class,'update']);
Route::delete('customers/{id}',[CustomerController::class,'destroy']);


Route::get('/appointments',[AppointmentController::class,'index'])
->name('appointments');

Route::post('/appointments',[AppointmentController::class,'store']);

Route::delete('appointments/{id}',
[AppointmentController::class,'destroy']);


Route::get('/contactus',function(){
    return view('contactus');
});

Route::get('/service', function(){
    return view('service');
});

Route::get('/about',function(){
    return view('about');
});

Route::get('/admin',
    [AdminController::class,'dashboard']);

Route::get('/service/store', [ServiceController::class, 'create']);
Route::post('/service/store', [ServiceController::class, 'store']);

//index
Route::get('/services',[ServiceController::class,'index'])->name('services.index');

//edit/dlt
Route::get('/services/{id}/edit',[ServiceController::class,'edit'])->name('services.edit');

Route::put('/services/{service}',[ServiceController::class,'update'])->name('services.update');

Route::delete('/services/{id}',[ServiceController::class,'destroy'])->name('services.destroy');

Route::get('/search-vehicle',[VehicleController::class,'search'])->name('vehicle.search');

Route::get('/invoice/create',
    [InvoiceController::class, 'create'])
    ->name('invoice.create');

Route::post('/invoice/store',
    [InvoiceController::class, 'store'])
    ->name('invoice.store');

   Route::get('/invoice/{id}',
    [InvoiceController::class,'show'])
    ->name('show');

    Route::get('/inventory',[InventoryController::class,'index'])->name('inventory.index');
    Route::post('/inventory',[InventoryController::class,'store'])->name('inventory.store');

 Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::delete('/users/{id}',[UserController::class,'destroy'])->name('users.destroy');

//appointment

Route::get('/admin/appointments',
[AppointmentController::class,'adminIndex'])
->name('appointments.admin_index');

Route::get('/check-date/{date}', 
[AppointmentController::class, 'checkDate']);

Route::get('/appointments/{id}/edit',
[AppointmentController::class,'edit'])
->name('appointments.edit');


Route::put('/appointments/{id}',
[AppointmentController::class,'update'])
->name('appointments.update');


Route::delete('/appointments/{id}',
[AppointmentController::class,'destroy'])
->name('appointments.destroy');




Route::get('/users/{user}/edit', [UserController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{user}', [UserController::class, 'update'])
    ->name('users.update');

    Route::get('/inventory/{inventory}/edit',
[InventoryController::class,'edit'])
->name('inventory.edit');

Route::put('/inventory/{inventory}',
[InventoryController::class,'update'])
->name('inventory.update');

Route::delete('/inventory/{inventory}',
[InventoryController::class,'destroy'])
->name('inventory.destroy');

Route::resource('mechanics',MechanicController::class);


//reports
Route::prefix('reports')->group(function(){

Route::get('/',[ReportController::class,'index'])
->name('reports.index');

Route::get('/revenue',[ReportController::class,'revenue'])
->name('reports.revenue');

Route::get('/customer',[ReportController::class,'customer'])
->name('reports.customer');

Route::get('/services',[ReportController::class,'services'])
->name('reports.service');

Route::get('/inventory',[ReportController::class,'inventory'])
->name('reports.inventory');

Route::get('/mechanics',[ReportController::class,'mechanics'])
->name('reports.mechanics');

Route::get('/appointments',[ReportController::class,'appointments'])
->name('reports.appointments');

});

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::post('/categories', [CategoryController::class, 'store'])
    ->name('categories.store');

Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');


Route::get('/appointments/manage/{token}',
[AppointmentController::class,'manage'])
->name('appointment.manage');


Route::post('/appointments/cancel/{token}',
[AppointmentController::class,'cancel'])
->name('appointment.cancel');

Route::post('/appointments/receptionist-cancel/{id}',
[AppointmentController::class,'receptionistCancel'])
->name('appointment.receptionist.cancel');