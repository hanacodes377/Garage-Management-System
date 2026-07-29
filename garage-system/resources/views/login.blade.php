<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>

    @vite(['resources/css/app.css'])
    
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

      <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <section>
        <div class="login-section"
style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
url('{{ asset('images/login.jpg.webp') }}');

background-size: cover;
background-position: center;
height: 100vh;">

        <div class="login-box">

            <div class="text-center mb-4">
                <h1 class="logo-text">Merit Motric</h1>
                <p class="mb-0 mt-2">
                    Please Login to your Account</p>

            </div>

                <form action="/login" method="POST">
                             @csrf
                    @if(session('error'))
                         <div style="color:red; text-align:center; margin-bottom:10px;">
                                {{ session('error') }}
                        </div>
                    @endif
                    <div class="input-box">
                        <i class="fa fa-envelope"></i>

                          <input type="email"  name="email" placeholder="Email Address" required>

</div>

                    <div class="input-box">
                        <i class="fa fa-lock"></i>

                            <input type="password" name="password" placeholder="Enter Password" required>

                    </div>
                    <div class="input-box">
                        <i class="fa fa-user-sheild"></i>
    
                            <select name="role">

                               <option>Select Role</option>
                                 <option value="admin">Admin</option>
                                  <option value="receptionist">Receptionist</option>
                            </select>
                    </div>

                    <button type="submit" class="login-btn btn-primary w-100">
                        Login</button>
                </form>

                <div class="forgot-password">
                      Forget Password?
                
                </div>
                <div class="contact-admin">
                    Don't have an account?
                    <span>Contact Administrator</span>
                </div>
            </div>
        </div>
    </section>


    
</body>
</html>