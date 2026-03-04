<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sales Manager Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- DataTables Bootstrap 5 CSS -->
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


    
       <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

<style>

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap');

body{
    background:#f5f6fa;
    font-family: "DM Sans";
}


.form-label{
    font-size: 13px !important;
}

/* ===== Sidebar ===== */

.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#fff;
    border-right:1px solid #eee;
    transition:0.3s;
    z-index:999;
}

.sidebar.collapsed{
    left:-260px;
}

.sidebar-logo {
    padding: 15px;
    /*display: flex;*/
    /*align-items: center;*/
    /*justify-content: center;*/
    border-bottom: 1px solid #eee;
}

.sidebar-logo-img {
    max-height: 50px;
    width: auto;
}

/* Sidebar Links */

.sidebar .nav-link{
    color: #000;
    padding: 10px 20px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 12px;
    border-left: 4px solid transparent;
    margin: 10px 10px;
}

.sidebar .nav-link:hover{
    background:#f8f9fa;
}

.sidebar .nav-link.active{
        border-left: 4px solid red;
    background: #ed1d26;
    color: white;
    font-weight: 600;
    border-radius: 10px;
}

/* ===== Header ===== */

.main-header{
    height:70px;
    background:#fff;
    border-bottom:1px solid #eee;
    padding:0 25px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    position:fixed;
    left:260px;
    right:0;
    top:0;
    z-index:998;
    transition:0.3s;
}

.main-header.full{
    left:0;
}

/* ===== Content ===== */

.main-content{
    margin-left:260px;
    margin-top:70px;
    padding:25px;
    transition:0.3s;
}

.main-content.full{
    margin-left:0;
}

/* ===== Profile Icon ===== */

.profile-circle{
    width:40px;
    height:40px;
    border-radius:50%;
    background:#eee;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* ===== Mobile ===== */

@media(max-width:991px){

    .sidebar{
        left:-260px;
    }

    .sidebar.mobile-show{
        left:0;
    }

    .main-header{
        left:0;
    }

    .main-content{
        margin-left:0;
    }

}

</style>

</head>
<body>


<!-- ===== SIDEBAR ===== -->

<div class="sidebar shadow-sm" id="sidebar">

   <div class="sidebar-logo">
    <img src="https://dakshautomobiles.in/assets/images/logo_new.jpg" 
         alt="Daksh CRM Logo" 
         class="img-fluid sidebar-logo-img">
</div>

    <nav class="nav flex-column mt-5">

         
        
             <li class="nav-item">
    <a href="{{ route('sales.dashboard') }}"
       class="nav-link {{ request()->routeIs('sales.dashboard') ? 'active' : '' }}">
       <i class="bi bi-speedometer2"></i>
            Dashboard
    </a>
</li>

   
        
        
<li class="nav-item">
    <a href="{{ route('sales.customers') }}"
       class="nav-link {{ request()->routeIs('sales.customers') ? 'active' : '' }}">
        <i class="bi bi-people"></i>
            Customers
    </a>
</li>



<li class="nav-item">
    <a href="{{ route('sales.service') }}"
       class="nav-link {{ request()->routeIs('sales.service') ? 'active' : '' }}">
        <i class="bi bi-gear"></i>
            Services
    </a>
</li>


 

        <a href="#" class="nav-link">
            <i class="bi bi-receipt"></i>
            Billing
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-box-seam"></i>
            Inventory
        </a>

        

    </nav>
    
      <!-- ✅ Logout Bottom -->
    <div class="p-3 border-top">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                <i class="bi bi-box-arrow-right text-danger"></i>
                <span class="text-danger fw-semibold">Logout</span>
            </button>

        </form>

    </div>

</div>



<!-- ===== HEADER ===== -->

<div class="main-header" id="header">

    <div>
        <button class="btn btn-light" id="toggleSidebar">
            <i class="bi bi-list fs-4"></i>
        </button>
    </div>

    <div class="d-flex align-items-center gap-3">

        <i class="bi bi-bell fs-5"></i>

        <div class="profile-circle">
            <i class="bi bi-person"></i>
        </div>

    </div>

</div>



<!-- ===== CONTENT ===== -->

<div class="main-content" id="content">
    


    @yield('content')

</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

const toggleBtn = document.getElementById('toggleSidebar');
const sidebar = document.getElementById('sidebar');
const header = document.getElementById('header');
const content = document.getElementById('content');

toggleBtn.addEventListener('click', ()=>{

    if(window.innerWidth < 992){
        sidebar.classList.toggle('mobile-show');
    }else{
        sidebar.classList.toggle('collapsed');
        header.classList.toggle('full');
        content.classList.toggle('full');
    }

});

</script>

 


<!-- jQuery (Required First) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS (Optional but recommended) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


 <script>
toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "timeOut": "3000"
}
</script>

@if(session('success'))
<script>
toastr.success("{{ session('success') }}");
</script>
@endif

@if(session('error'))
<script>
toastr.error("{{ session('error') }}");
</script>
@endif



@stack('scripts')

</body>
</html>
