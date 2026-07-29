<!DOCTYPE html>
<html lang="en">

<head>

<title>Create Invoice</title>

<meta name="csrf-token" content="{{ csrf_token() }}">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}


body{

    background:#020617;
    color:white;

}


.main-container{

    display:flex;
    min-height:100vh;

}



/* ================= SIDEBAR ================= */


.sidebar{

    width:260px;
    height:100vh;
    background:#020617;
    border-right:1px solid #1e293b;
    position:fixed;
    padding:25px;

}



.logo-section{

    text-align:center;
    margin-bottom:40px;

}


.logo-section h3{

    color:#e6edef;
    font-weight:800;

}


.logo-section p{

    color:#94a3b8;
    font-size:14px;

}




.sidebar ul{

    list-style:none;
    padding:0;

}


.sidebar ul li{

    margin-bottom:12px;

}


.sidebar ul li a{

    display:flex;
    align-items:center;
    gap:12px;

    color:white;
    text-decoration:none;

    padding:14px;

    border-radius:12px;

    transition:.3s;

}



.sidebar ul li a:hover,
.sidebar ul li.active a{


    background:#0369a1;

}



.sidebar i{

    width:22px;

}



/* ================= CONTENT ================= */


.content{

    margin-left:260px;

    width:calc(100% - 260px);

    padding:30px;

}





.card-box{

    background:#111827;

    border:1px solid #1e293b;

    border-radius:20px;

    padding:25px;

    margin-bottom:25px;

    box-shadow:
    0 10px 25px rgba(0,0,0,.4);

}




h3{

    color:#5d8ea6;

    font-weight:700;

}



h5{

    color:white;

    margin-bottom:15px;

}




label{

    color:#cbd5e1;

    font-weight:600;

}




.form-control,
.form-select{


    background:#1e293b;

    color:white;

    border:1px solid #334155;

    border-radius:10px;

}



.form-control:focus,
.form-select:focus{


    background:#1e293b;

    color:white;

    border-color:#38bdf8;

    box-shadow:none;


}



.form-control::placeholder{

    color:#94a3b8;

}




/* ================= TABLE ================= */


.table{

    color:white;

}


.table thead th{

    background:#0369a1;

    color:white;

    text-align:center;

}



.table td{

    background:#0f172a;

    color:white;

    vertical-align:middle;

}



.table input{

    min-width:80px;

}




/* ================= BUTTONS ================= */


.btn{

    border-radius:10px;

    font-weight:600;

}



.btn-primary{

    background:#0284c7;

    border:none;

}



.btn-success{

    background:#16a34a;

    border:none;

}



.btn-danger{

    background:#dc2626;

    border:none;

}



.btn:hover{

    transform:translateY(-2px);

}



/* ================= RESPONSIVE ================= */


@media(max-width:991px){


.sidebar{

position:relative;

width:100%;

height:auto;

}



.content{

margin-left:0;

width:100%;

}


.main-container{

display:block;

}



}

/* ================= INVOICE PREVIEW ================= */


.invoice-preview{

    background:#0f172a;

    padding:25px;

    border-radius:20px;

    border:1px solid #334155;

}



.invoice-preview h4{

    color:#38bdf8;

    font-weight:800;

    letter-spacing:1px;

}



.invoice-preview hr{

    border-color:#334155;

}



.invoice-preview strong{

    color:#94a3b8;

}



.job-info{

    background:#020617;

    padding:15px;

    border-radius:15px;

}



.job-info p{

    margin:8px 0;

    color:#e2e8f0;

}



.alert-info{

    background:#082f49;

    border:none;

    color:white;

    border-radius:15px;

}



.alert-info h4{

    margin:0;

    color:white;

}



.payment-box{

    background:#020617;

    padding:15px;

    border-radius:15px;

    border:1px solid #334155;

}



#displayTotal{

    color:#22c55e;

    font-size:32px;

    font-weight:800;

}



.invoice-preview input[readonly]{


background:#172554;

color:white;


}



/* PRINT STYLE */


@media print{


.sidebar,
button,
form>*:not(.invoice-preview){

    display:none!important;

}


.content{

margin:0;

width:100%;

}



.invoice-preview{

box-shadow:none;

border:1px solid #ddd;

}

/* Remove number input arrows */

.qty::-webkit-outer-spin-button,
.qty::-webkit-inner-spin-button{
    -webkit-appearance: none;
    margin: 0;
}

.qty{
    -moz-appearance: textfield;   /* Firefox */
    appearance: textfield;
}


}



</style>

</head>



<body>



<div class="main-container">



<!-- ================= SIDEBAR ================= -->


<div class="sidebar">


<div class="logo-section">

<h3>
Merit Motronic
</h3>

<p>
Receptionist Panel
</p>

</div>



<ul>


<li>

<a href="/receptionist">

<i class="fa fa-dashboard"></i>

Dashboard

</a>

</li>




<li>

<a href="/customers">

<i class="fa fa-users"></i>

Customers

</a>

</li>




<li>

<a href="/vehicles">

<i class="fa fa-car"></i>

Vehicles

</a>

</li>





<li>

<a href="/admin/appointments">

<i class="fa fa-calendar"></i>

Appointments

</a>

</li>





<li>

<a href="/service/store">

<i class="fa fa-wrench"></i>

Services

</a>

</li>





<li class="active">

<a href="{{route('invoice.create')}}">

<i class="fa fa-file-invoice-dollar"></i>

Billing

</a>

</li>


<li>

<a href="/logout">

<i class="fa fa-sign-out"></i>

Logout

</a>

</li>



</ul>




</div>





<!-- ================= CONTENT ================= -->



<div class="content">



<div class="container-fluid">


<form action="{{route('invoice.store')}}" method="POST">

@csrf



<div class="row">



<!-- ================= LEFT SIDE ================= -->


<div class="col-lg-7">



<div class="card-box">



<h3>

<i class="fa fa-file-invoice"></i>

Create Invoice

</h3>



<hr>



<label>

Select Job

</label>


<select name="service_id"
class="form-select mb-4">


@foreach($services as $service)


<option value="{{$service->id}}">


JOB-{{$service->id}}

|

{{$service->customer->name ?? 'No Customer'}}

|

{{$service->vehicle->vehicle_number ?? 'No Vehicle'}}


</option>


@endforeach


</select>






<!-- ================= PARTS ================= -->



<h5>

<i class="fa fa-box"></i>

Spare Parts

</h5>




<table class="table table-bordered"
id="partsTable">



<thead>

<tr>

<th>Part Name</th>

<th>Qty</th>

<th>Price</th>

<th>Total</th>

<th>Action</th>

</tr>

</thead>



<tbody>


<tr>


<td>

<select 
name="parts[0][name]"
class="form-control partName"
required>

<option value="">
Select
</option>


@foreach($inventory as $item)

<option 
value="{{ $item->part_name }}"
data-price="{{ $item->unit_price }}">

{{ $item->part_name }} 
(Stock: {{ $item->stock }})

</option>

@endforeach


</select>

</td>



<td>



<input type="number"
       name="parts[0][qty]"
       class="form-control qty"
       value="1"
       min="1"
       step="1">

</td>




<td>

<input type="number"
name="parts[0][price]"
class="form-control price">

</td>





<td>

<input type="number"
name="parts[0][total]"
class="form-control partTotal"
readonly>

</td>




<td>


<button type="button"
class="btn btn-danger removeRow">

<i class="fa fa-trash"></i>

</button>


</td>


</tr>


</tbody>


</table>




<button type="button"
id="addPart"
class="btn btn-primary">

<i class="fa fa-plus"></i>

Add Part

</button>

<!-- ================= SERVICE CHARGES ================= -->


<hr class="mt-4">


<h5>

<i class="fa fa-wrench"></i>

Service Charges

</h5>




<table class="table table-bordered"
id="serviceTable">


<thead>

<tr>

<th>Description</th>

<th>Amount</th>

<th>Action</th>

</tr>


</thead>



<tbody>



<tr>


<td>

<input type="text"
name="services[0][description]"
class="form-control">


</td>




<td>


<input type="number"
name="services[0][amount]"
class="form-control serviceAmount">


</td>



<td>


<button type="button"
class="btn btn-danger removeRow">


<i class="fa fa-trash"></i>


</button>


</td>



</tr>



</tbody>



</table>





<button type="button"
id="addService"
class="btn btn-success">


<i class="fa fa-plus"></i>

Add Service


</button>



</div>


</div>






<!-- ================= RIGHT SIDE ================= -->



<div class="col-lg-5">





<div class="card-box">



<div class="invoice-preview">



<h4 class="text-center">

MERIT MOTRONIC

</h4>


<p class="text-center text-secondary">

Garage Management System

</p>



<hr>



<div class="row">


<div class="col-6">

<strong>
Invoice No
</strong>

</div>



<div class="col-6 text-end">

INV-{{time()}}

</div>


</div>




<div class="row mt-2">


<div class="col-6">

<strong>
Date
</strong>

</div>



<div class="col-6 text-end">

{{date('Y-m-d')}}

</div>



</div>



<hr>





<h5>

Job Information

</h5>




<div class="job-info">


<p>

<i class="fa fa-user"></i>

Customer:

<span id="customerName">

Select Job

</span>

</p>

</div>



<hr>






<!-- TOTAL SECTION -->



<div class="mb-3">


<label>

Sub Total

</label>


<input type="number"
name="subtotal"
id="subtotal"
class="form-control"
readonly>


</div>






<div class="mb-3">


<label>

Discount

</label>


<input type="number"
name="discount"
id="discount"
class="form-control"
value="0">


</div>


<div class="mb-3">


<label>

Grand Total

</label>



<input type="number"
name="grand_total"
id="grandTotal"
class="form-control"
readonly>


</div>







<div class="alert alert-info">


<h4>


Total Amount :

Rs.

<span id="displayTotal">

0.00

</span>



</h4>


</div>







<hr>






<!-- ================= PAYMENT ================= -->
<button type="button"
id="showPaymentBtn"
class="btn btn-primary w-100 mt-3">

<i class="fa fa-credit-card"></i>

Add Payment Details

</button>


<div id="paymentDetailsBox" style="display:none;">


<hr>


<h5 class="mt-3">


<i class="fa fa-credit-card"></i>


Payment Details


</h5>

<!-- PAYMENT METHOD -->

<label>Payment Method</label>

<select name="payment_method"
id="paymentMethod"
class="form-select">

<option value="Cash">Cash</option>

<option value="Card">Credit / Debit Card</option>

<option value="Bank Transfer">Bank Transfer</option>

</select>

<input type="hidden"
name="paid_amount"
id="finalPaidAmount"
value="0">



<!-- ================= CASH ================= -->

<div id="cashSection" class="payment-box mt-3">


<label>Cash Received</label>

<input type="number"
id="paidAmount"
class="form-control"
placeholder="Enter cash amount">


</div>





<!-- ================= CARD ================= -->

<div id="cardSection"
class="payment-box mt-3"
style="display:none;">


<label>
Card Holder Name
</label>

<input type="text"
name="card_holder_name"
class="form-control"
placeholder="Enter card holder name">



<label class="mt-3">
Card Number
</label>

<input type="text"
name="card_number"
id="cardNumber"
class="form-control"
placeholder="XXXX XXXX XXXX XXXX"
maxlength="19">



<label class="mt-3">
Expiry Date
</label>

<input type="month"
name="card_expiry"
class="form-control">



<label class="mt-3">
CVV
</label>

<input type="password"
name="card_cvv"
class="form-control"
placeholder="***"
maxlength="3">



<label class="mt-3">
Card Type
</label>


<select name="card_type"
class="form-select">


<option value="Visa">
Visa
</option>


<option value="Master Card">
Master Card
</option>


<option value="Amex">
American Express
</option>


</select>




<label class="mt-3">
Payment Amount
</label>


<input type="number"
id="cardPaidAmount"
class="form-control"
placeholder="Enter card amount">



<label class="mt-3">
Transaction Reference
</label>


<input type="text"
name="card_reference"
class="form-control"
placeholder="Transaction ID">


</div>





<!-- ================= BANK ================= -->


<div id="bankSection"
class="payment-box mt-3"
style="display:none;">


<label>
Bank Transfer Amount
</label>


<input type="number"
id="bankPaidAmount"
class="form-control"
placeholder="Enter transferred amount">



<label class="mt-3">
Bank Name
</label>


<input type="text"
name="bank_name"
class="form-control">



<label class="mt-3">
Transfer Reference
</label>


<input type="text"
name="bank_reference"
class="form-control">



</div>


<hr>

<div class="mb-3">


<label>

Payment Status

</label>


<input type="text"
name="payment_status"
id="paymentStatus"
class="form-control"
readonly>



</div>







<div class="mb-3">


<label>

Due Amount

</label>


<input
name="due_amount"
id="dueAmount"
class="form-control"
readonly>


</div>






<div class="mb-3">


<label>

Change

</label>


<input type="text"
id="changeAmount"
class="form-control"
readonly>


</div>
</div>





<button type="submit"
class="btn btn-success w-100 mt-3">

<i class="fa fa-check"></i>

Generate Invoice

</button>

</div>

</div>



</div>


</div>


</form>


</div>



</div>


</div>

<script>


/* ================= PARTS ADD ================= */


let partIndex = 1;


document.getElementById("addPart").addEventListener("click",function(){


let row = `

<tr>


<td>

<select 
name="parts[${partIndex}][name]"
class="form-control partName"
required>

<option value="">
Select
</option>

@foreach($inventory as $item)

<option 
value="{{ $item->part_name }}"
data-price="{{ $item->unit_price }}">

{{ $item->part_name }}
(Stock: {{ $item->stock }})

</option>

@endforeach

</select>

</td>



<td>

<input type="number"
       name="parts[${partIndex}][qty]"
       class="form-control qty"
       value="1"
       min="1"
       step="1">

</td>




<td>

<input type="number"
name="parts[${partIndex}][price]"
class="form-control price">

</td>




<td>

<input type="number"
name="parts[${partIndex}][total]"
class="form-control partTotal"
readonly>

</td>



<td>


<button type="button"
class="btn btn-danger removeRow">

<i class="fa fa-trash"></i>

</button>


</td>


</tr>

`;



document.querySelector("#partsTable tbody")
.insertAdjacentHTML("beforeend",row);



partIndex++;


});








/* ================= SERVICE ADD ================= */



let serviceIndex = 1;



document.getElementById("addService")
.addEventListener("click",function(){



let row = `


<tr>



<td>


<input type="text"

name="services[${serviceIndex}][description]"

class="form-control">


</td>





<td>


<input type="number"

name="services[${serviceIndex}][amount]"

class="form-control serviceAmount">


</td>





<td>


<button type="button"

class="btn btn-danger removeRow">


<i class="fa fa-trash"></i>


</button>



</td>



</tr>



`;



document.querySelector("#serviceTable tbody")
.insertAdjacentHTML("beforeend",row);



serviceIndex++;


});








/* ================= REMOVE ROW ================= */



document.addEventListener("click",function(e){


if(e.target.closest(".removeRow")){


e.target.closest("tr").remove();


calculateInvoice();


}



});


/* ================= CALCULATION ================= */



function calculateInvoice(){



let subtotal = 0;




/* PART TOTAL */


document.querySelectorAll("#partsTable tbody tr")
.forEach(function(row){



let qty =
parseFloat(row.querySelector(".qty")?.value) || 0;



let price =
parseFloat(row.querySelector(".price")?.value) || 0;



let total = qty * price;




let totalInput =
row.querySelector(".partTotal");



if(totalInput){

totalInput.value = total.toFixed(2);

}



subtotal += total;



});







/* SERVICE TOTAL */



document.querySelectorAll(".serviceAmount")
.forEach(function(input){


subtotal +=
parseFloat(input.value) || 0;


});






document.getElementById("subtotal").value =
subtotal.toFixed(2);






let discount =
parseFloat(document.getElementById("discount").value)
||0;





let grandTotal =
subtotal - discount;




if(grandTotal < 0){

grandTotal = 0;

}




document.getElementById("grandTotal").value =
grandTotal.toFixed(2);




document.getElementById("displayTotal").innerHTML =
grandTotal.toFixed(2);





calculatePayment();



}


/* ================= PAYMENT CALCULATION ================= */


function calculatePayment(){


let total =
parseFloat(document.getElementById("grandTotal").value) || 0;



let method =
document.getElementById("paymentMethod").value;



let paid = 0;



// CASH PAYMENT

if(method == "Cash"){

    paid =
    parseFloat(document.getElementById("paidAmount").value) || 0;

}



// CARD PAYMENT

else if(method == "Card"){

    paid =
    parseFloat(document.getElementById("cardPaidAmount").value) || 0;

}



// BANK PAYMENT

else if(method == "Bank Transfer"){

    paid =
    parseFloat(document.getElementById("bankPaidAmount").value) || 0;

}




let due = 0;

let change = 0;

let status = "";




if(paid <= 0){

    status = "Pending";

    due = total;

}


else if(paid < total){

    status = "Partially Paid";

    due = total - paid;

}



else{

    status = "Paid";

    change = paid - total;

}





document.getElementById("dueAmount").value =
due.toFixed(2);



document.getElementById("changeAmount").value =
change.toFixed(2);



document.getElementById("paymentStatus").value =
status;

document.getElementById("finalPaidAmount").value = paid;


}

/* ================= PAYMENT METHOD ================= */

document.getElementById("paymentMethod")
.addEventListener("change",function(){


let method=this.value;


document.getElementById("cashSection").style.display="none";

document.getElementById("cardSection").style.display="none";

document.getElementById("bankSection").style.display="none";



if(method=="Cash")
{

document.getElementById("cashSection")
.style.display="block";

}


else if(method=="Card")
{

document.getElementById("cardSection")
.style.display="block";

}


else if(method=="Bank Transfer")
{

document.getElementById("bankSection")
.style.display="block";

}



});



/* ================= LIVE EVENTS ================= */


document.addEventListener("input",function(e){


if(

e.target.classList.contains("qty")

||

e.target.classList.contains("price")

||

e.target.classList.contains("serviceAmount")

||

e.target.id=="discount"

||

e.target.id=="paidAmount"

||

e.target.id=="cardPaidAmount"

||

e.target.id=="bankPaidAmount"


){


calculateInvoice();


}



});






// initial calculation

calculateInvoice();


document.querySelector("select[name='service_id']")
.addEventListener("change",function(){


let text =
this.options[this.selectedIndex].text;


document.getElementById("customerName")
.innerHTML =
text;



});

// SHOW / HIDE PAYMENT DETAILS

document.getElementById("showPaymentBtn")
.addEventListener("click",function(){

let box = document.getElementById("paymentDetailsBox");


if(box.style.display=="none"){

    box.style.display="block";

    this.innerHTML =
    '<i class="fa fa-eye-slash"></i> Hide Payment Details';

}

else{

    box.style.display="none";

    this.innerHTML =
    '<i class="fa fa-credit-card"></i> Add Payment Details';

}


});


document.addEventListener('change', function(e){


    if(e.target.classList.contains('partName')){


        let selectedOption =
        e.target.options[e.target.selectedIndex];


        let price =
        selectedOption.getAttribute('data-price');


        let row =
        e.target.closest('tr');


        row.querySelector('.price').value = price;


        calculateInvoice();


    }


});

// ================= QTY PLUS MINUS =================


document.addEventListener("input", function(e){

    if(e.target.classList.contains("qty")){

        if(e.target.value < 1 || e.target.value == ""){
            e.target.value = 1;
        }

        calculateInvoice();
    }

});

document.getElementById("cardNumber")
.addEventListener("input",function(){

let value = this.value.replace(/\D/g,'');

value = value.substring(0,16);

value = value.replace(/(.{4})/g,'$1 ').trim();

this.value=value;

});

</script>

</body>
</html>
