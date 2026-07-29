<!DOCTYPE html>
<html>

<head>
    <title>Appointment Received</title>
</head>

<body>

<h2>Merit Motronic</h2>

<p>
Dear {{ $appointment->customer_name }},
</p>


<p>
Thank you for booking an appointment with Merit Motronic.
</p>


<h3>Appointment Details</h3>


<p>
Vehicle Number:
{{ $appointment->vehicle_number }}
</p>


<p>
Service:
{{ $appointment->service_type }}
</p>


<p>
Date:
{{ $appointment->preferred_date }}
</p>


<p>
Time:
{{ $appointment->preferred_time }}
</p>


<p>
Status:
<strong>{{ $appointment->status }}</strong>
</p>


<hr>


<p>
You can manage your appointment using this link:
</p>


<a href="{{ config('app.url').'/appointments/manage/'.$appointment->token }}">
    Manage Appointment
</a>

<br><br>


<p>
Thank you for choosing Merit Motronic.
</p>


</body>

</html>