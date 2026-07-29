<!DOCTYPE html>
<html>

<body>

<h2>Merit Motronic</h2>

<p>
Dear {{ $appointment->customer_name }},
</p>


<p>
Your appointment has been cancelled by Merit Motronic.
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
Reason:
{{ $appointment->reason }}
</p>


<p>
Thank you.
</p>


</body>

</html>