@extends('superadmin.layouts.header')

@section('content')

<h3 class="mb-4 fw-semibold">Add Sales Manager</h3>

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

@if($errors->any())
    <pre>
        {{ print_r($errors->all(), true) }}
    </pre>
@endif

<div class="card mt-3">
    <div class="">
        <div class="card shadow-sm border-0">
    <div class="card-body p-4">
 

        <form action="{{ route('superadmin.store-salesman') }}" method="POST">
 @csrf
    <div class="row g-3">

        <!-- Name -->
        <div class="col-12 col-md-6 col-lg-4">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control"
                placeholder="Eg: Rahul Sharma">
        </div>

        <!-- Email -->
        <div class="col-12 col-md-6 col-lg-4">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                placeholder="Eg: rahul@email.com">
        </div>

        <!-- Mobile -->
        <div class="col-12 col-md-6 col-lg-4">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" class="form-control"
                placeholder="Eg: 9876543210">
        </div>

        <!-- Joined On -->
        <div class="col-12 col-md-6 col-lg-4">
            <label class="form-label">Joined On</label>
            <input type="date" name="joined_on" class="form-control">
        </div>

        <!-- Experience -->
        <div class="col-12 col-md-6 col-lg-4">
            <label class="form-label">Experience (Years)</label>
            <input type="number" name="experience" class="form-control"
                placeholder="Eg: 5">
        </div>

        <!-- Age -->
        <div class="col-12 col-md-6 col-lg-4">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control"
                placeholder="Eg: 28">
        </div>

        <!-- Gender -->
        <div class="col-12 col-md-6 col-lg-4">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
        </div>

        <!-- Address Full Width -->
        <div class="col-12">
            <label class="form-label">Address</label>
            <textarea name="address" rows="3" class="form-control"
                placeholder="Eg: H No 21, Sector 14, Hisar, Haryana"></textarea>
        </div>

        <!-- Comments Full Width -->
        <div class="col-12">
            <label class="form-label">Comments</label>
            <textarea name="comments" rows="3" class="form-control"
                placeholder="Eg: Good communication skills, strong sales background"></textarea>
        </div>

    </div>

    <!-- Submit -->
    <div class="mt-4">
        <button type="submit" class="btn btn-danger px-4">
            Save Sales Manager
        </button>
    </div>

</form>


    </div>
</div>


    </div>
</div>

@endsection