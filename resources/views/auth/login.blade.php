<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daksh Automobiles | Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
       <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">

    <style>
    
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap');

html, body {
    height: 100%;
    margin: 0;
}
        body {
            font-family: 'DM Sans', sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
        }

        .login-left {
            background: url('https://media.razorpay.com/file/platform/frontend-auth/razorpay/razorpay-bg-visual-1.3x.jpeg') center/cover no-repeat;
            color: #fff;
            position: relative;
        }

        .login-left::before {
            content: "";
            position: absolute;
            inset: 0;
            /*background: rgba(0,0,0,0.55);*/
        }

        .login-left-content {
            position: absolute;
            z-index: 1;
            bottom: 0;
        }

        .login-card {
            max-width: 550px;
            width: 100%;
        }

        .form-control {
            height: 48px;
        }

        .btn-primary {
            height: 48px;
            font-weight: 600;
        }

        .google-btn {
            border: 1px solid #ddd;
            height: 48px;
            font-weight: 500;
        }

        @media (max-width: 991px) {
            .login-left {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid login-wrapper vh-100 p-0">
    <div class="toast-container position-fixed top-0 end-0 p-3">

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
</div>
    <div class="row h-100">

        <!-- LEFT IMAGE SECTION -->
        <div class="col-lg-8 d-none d-lg-flex align-items-center login-left">
            <div class="login-left-content p-5">
                <h1 class="fw-bold mb-3">Powering Sales at Daksh Automobiles</h1>
                <p class="fs-5">
                    Manage customers, services & billing with one powerful CRM dashboard.
                </p>
            </div>
        </div>

        <!-- RIGHT LOGIN FORM -->
        <div class="col-lg-4 col-md-12 d-flex align-items-center justify-content-center">
            <div class="login-card p-4 p-md-5">

                <!-- LOGO -->
                <div class="text-center mb-4">
                    <img src="https://dakshautomobiles.in/assets/images/logo_new.jpg" alt="Daksh Automobiles" height="70">
                </div>

                <h4 class="fw-bold mb-2 text-center">Welcome Back</h4>
                <p class="text-muted text-center mb-4">
                    Login using your phone number
                </p>

                <!-- LOGIN FORM -->
                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter phone number">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password">
                    </div>

                    
                    
                      <button type="submit" class="btn btn-danger w-100 mb-3">Login</button>

                    <div class="text-center mb-3">
                        <a href="#" class=" me-3 text-secondary">Forgot Password?</a>
                        <a href="#" class=" text-secondary">Help & Support</a>
                    </div>

                    <div class="text-center text-muted mb-3">OR</div>

                    <!-- GOOGLE LOGIN (UI ONLY) -->
                    <button type="button" class="btn google-btn w-100">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" height="20" class="me-2">
                        Login with Google
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
