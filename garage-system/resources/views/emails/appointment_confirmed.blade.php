<!DOCTYPE html>
<html>
<body>

<h2>Merit Motronic</h2>

<p>
Dear {{ $appointment->customer_name }},
</p>

<p>
Your appointment has been confirmed.
</p>

<h3>Appointment Details</h3>

<p>
Vehicle:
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
Confirmed
</p>


<p>
Thank you for choosing Merit Motronic.
</p>

</body>
</html>