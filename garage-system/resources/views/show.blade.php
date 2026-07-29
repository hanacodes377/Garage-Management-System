<!DOCTYPE html>
<html>
<head>
    <title>Invoice Preview</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

<style>
body{
    background:#eef2f7;
    padding:40px;
    font-family:'Segoe UI',sans-serif;
}

/* Main Invoice */
.invoice{
    max-width:1000px;
    margin:auto;
    background:#fff;
    padding:50px;
    border-radius:15px;
    box-shadow:0 15px 40px rgba(0,0,0,.12);
    border-top:8px solid #106d80;
}

/* Header */
.header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    margin-bottom:40px;
    padding-bottom:20px;
    border-bottom:2px solid #e9ecef;
}

.company h2{
    color:#14a3c0;
    font-size:32px;
    font-weight:700;
    margin-bottom:10px;
}

.company p{
    color:#6c757d;
    margin:4px 0;
    font-size:14px;
}

.invoice-title{
    text-align:right;
}

.invoice-title h1{
    font-size:42px;
    font-weight:700;
    color:#212529;
    margin-bottom:15px;
}

.invoice-title p{
    color:#6c757d;
    margin:5px 0;
    font-size:15px;
}

/* Customer Details */
.info{
    display:flex;
    justify-content:space-between;
    margin:35px 0;
    background:#f8fafc;
    padding:25px;
    border-radius:10px;
}

.info h5{
    color:#1085b4;
    font-weight:700;
    margin-bottom:15px;
}

.info p{
    margin:5px 0;
    color:#495057;
}


.table th{
    background:#127194;
    color:white;
}

.total-box{
    width:300px;
    margin-left:auto;
}

.total-box table{
    width:100%;
}

.total-box td{
    padding:10px;
    font-weight:bold;
}

.grand{
    color:green;
    font-size:24px;
}

.footer{
    margin-top:40px;
    text-align:center;
    color:gray;
}

.buttons{
    text-align:center;
    margin-top:30px;
}

@media print{
    .buttons{
        display:none;
    }

    body{
        background:white;
    }

    .invoice{
        box-shadow:none;
    }
}

</style>

</head>
<body>

<div class="invoice">

    <!-- HEADER -->

    <div class="header">

        <div class="company">
            <h2>MERIT MOTRONIC</h2>

            <p>Garage Management System</p>
            <p>19/b,Kahatapitiya, Gampola</p>
            <p>Tel: 0773491926 / 0773050207</p>
        </div>

        <div class="invoice-title">
            <h1>INVOICE</h1>

            <p>
                Invoice No :
                {{ $invoice->invoice_no }}
            </p>

            <p>
                Date :
                {{ $invoice->created_at->format('d/m/Y') }}
            </p>

            <p>
                Job No :
                JOB-{{ $invoice->service_id }}
            </p>
        </div>

    </div>


    <!-- CUSTOMER -->

    <div class="info">

        <div>
            <h5>Customer</h5>

            <p>
                {{ $invoice->customer->name }}
            </p>

            <p>
                {{ $invoice->customer->address }}
            </p>

            <p>
                {{ $invoice->customer->phone }}
            </p>
        </div>


        <div>
            <h5>Vehicle</h5>

            <p>
                {{ $invoice->vehicle->vehicle_number }}
            </p>

            <p>
                {{ $invoice->vehicle->model }}
            </p>
        </div>

    </div>


    <!-- PARTS -->

    <table class="table table-bordered">

        <thead>
        <tr>
            <th></th>
            <th>parts</th>
            <th>Qty</th>
            <th>Unit Price</th>
            <th>Total</th>
        </tr>
        </thead>

        <tbody>

        @foreach($invoice->parts as $part)

        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>
                {{ $part->part_name }}
            </td>

            <td>
                {{ $part->quantity }}
            </td>

            <td>
                {{ number_format($part->unit_price,2) }}
            </td>

            <td>
                {{ number_format($part->total,2) }}
            </td>
        </tr>

        @endforeach

        </tbody>
    </table>


    <!-- SERVICE CHARGES -->

    <h5>Service Charges</h5>

    <table class="table table-bordered">

        @foreach($invoice->invoiceServices as $service)

        <tr>
            <td>
                {{ $service->description }}
            </td>

            <td width="200">
                Rs.
                {{ number_format($service->amount,2) }}
            </td>
        </tr>

        @endforeach

    </table>


    <!-- TOTALS -->

    <div class="total-box">

        <table class="table table-bordered">

            <tr>
                <td>Sub Total</td>

                <td>
                    {{ number_format($invoice->subtotal,2) }}
                </td>
            </tr>

            <tr>
                <td>Discount</td>

                <td>
                    {{ number_format($invoice->discount,2) }}
                </td>
            </tr>

            <tr>
                <td>Grand Total</td>

                <td class="grand">
                    Rs.
                    {{ number_format($invoice->grand_total,2) }}
                </td>
            </tr>

            <tr>
    <td>Payment Method</td>

    <td>
        {{ $invoice->payment_method }}
    </td>
</tr>

 <tr>
    <td>Payment Status</td>

    <td>

        @if($invoice->payment_status == 'Paid')

            <span class="badge bg-success">
                Paid
            </span>

        @elseif($invoice->payment_status == 'Pending')

            <span class="badge bg-warning">
                Pending
            </span>

        @else

            <span class="badge bg-danger">
                Due
            </span>

        @endif

    </td>
</tr>


<tr>

    <td>
        Paid Amount
    </td>


    <td>
        Rs.
        {{ number_format($invoice->paid_amount,2) }}
    </td>

</tr>



<tr>

    <td>
        Due Amount
    </td>


    <td class="text-danger">

        Rs.
        {{ number_format($invoice->due_amount,2) }}

    </td>

</tr>

        </table>

    </div>


    <div class="footer">
        Thank you for choosing Merit Motronic
    </div>


    <!-- BUTTONS -->

    <div class="buttons">

        <a href="/invoice/create"
           class="btn btn-secondary">
            Back
        </a>

        <button onclick="window.print()"
                class="btn btn-primary">
            Print
        </button>

    </div>

</div>

</body>
</html>