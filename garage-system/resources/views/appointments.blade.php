<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Appointment</title>
    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
   body {
    background: #0f172a;
    font-family: 'Segoe UI', sans-serif;
    color: #f8fafc;
    padding: 30px;
}

.success-message{
    color: rgb(26, 129, 8);
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
}

.form-container {
    width: 850px;
    margin: auto;
    background: #1e293b;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 0 25px rgba(0,0,0,0.5);
     opacity: 0;
    transform: translateY(50px);

    animation: fadeUp 0.8s ease forwards;
}
/* animation effect */
@keyframes fadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
h2 {
    text-align: center;
    color: #38bdf8;
    margin-bottom: 20px;
}
p{
    text-align: center;
    color: white;
}

/* GRID */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 38px;
}

/* FULL WIDTH */
.full-width {
    grid-column: span 4 ;
}

/* FLOATING INPUT BOX */
.input-box {
    position: relative;
}

.input-box input,
.input-box select,
.input-box textarea {
    width: 100%;
    padding: 14px 12px;
    background: #334155;
    border: none;
    border-radius: 10px;
    color: rgb(171, 167, 167);
    outline: none;
    font-size: 14px;
}

/* FLOAT EFFECT */
.input-box input:focus + label,
.input-box input:not(:placeholder-shown) + label,
.input-box select:focus + label,
.input-box textarea:focus + label {
    top: -10px;
    left: 10px;
    font-size: 11px;
    color: #38bdf8;
    background: #1e293b;
    padding: 0 5px;
}


/* BUTTON */
.btn {
    width: 40%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    margin-left: 24px;
}

.submit-btn {
    background: #2a6986;
    color: white;
}

.submit-btn:hover {
    background: #065e89;
}

.cancel-btn {
    display: inline-block;
    background: #03779b;
    color: white;
    text-decoration: none;
    text-align: center;
    box-sizing: border-box;

}
.cancel-btn:hover{
    background: #04607d;
}

.error-message{
    color: red;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
}



/* RESPONSIVE */
@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .full-width {
        grid-column: span 1;
    }

    .form-container {
        width: 100%;
    }
}
</style>
</head>
<body>
     <div class="form-container">

    <form action="/appointments" method="POST">
        @csrf
<h2>Request a Quote</h2>

<p>Just provide some basic Information about the services you need!</p>

            @csrf
            <div class="form-grid">

                <div class="input-box">
            
            <input type="text" name="customer_name" placeholder="Customer Name" required>
                </div>

                <div class="input-box">
            
       <input type="text"
       name="phone"
       placeholder="Phone Number"
       pattern="[0-9]{10}"
       maxlength="10"
       required>
       
                </div>

                <div class="input-box full-width">
            <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="input-box">
            <input type="text" name="vehicle_number" placeholder="vehicle number" required>
                </div>

                <div class="input-box">
            
            <select name="service_type" placeholder="service type" required>
                <option>Oil Change</option>
                <option>Engine repair</option>
                <option>Full Service</option>
                <option>Washing</option>
                <option>Other</option>
            </select>
                </div>

             <div class="input-box">
            
            <input type="date" id="preferred_date" name="preferred_date" required>
            <p id="availability">
             </div>

             <div class="input-box">
           
            <input type="time" name="preferred_time" required>
             </div>

             <div class="input-box full-width">
            <textarea name="notes" rows="3" placeholder="Notes (optional)"></textarea>
             </div>

             <div class="full-width">
            <button type="submit" class="btn submit-btn">
                Book Appointment
            </button>

            <a href="/" class="btn cancel-btn">
                Back
            </a>


        </form>
        @if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif
    </div>

  <script>

const dateInput = document.getElementById('preferred_date');
const message = document.getElementById('availability');
const submitBtn = document.querySelector('.submit-btn');


dateInput.addEventListener('change', function(){

    let selectedDate = this.value;


    if(selectedDate)
    {

        fetch(`/check-date/${selectedDate}`)
        
        .then(response => response.json())

        .then(data => {

            message.innerHTML = data.message;


            if(data.status === "available")
            {
                message.style.color = "lime";
                submitBtn.disabled = false;
            }
            else
            {
                message.style.color = "red";
                submitBtn.disabled = true;
            }


        })

        .catch(error => {
            console.log(error);
        });

    }

});

</script>

</body>
</html>