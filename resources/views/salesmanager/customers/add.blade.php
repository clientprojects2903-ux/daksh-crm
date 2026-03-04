@extends('salesmanager.layouts.header')

@section('content')

<h3 class="mb-4 fw-semibold">Add New Customer</h3>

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

                <form action="{{route('sales.store-customers')}}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <!-- Name -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Customer Name</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Eg: Rahul Sharma">
                        </div>

                        <!-- Mobile -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Mobile</label>
                            <input type="text" name="mobile" class="form-control"
                                placeholder="Eg: 9876543210">
                        </div>

                        <!-- Email -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                placeholder="Eg: rahul@email.com">
                        </div>

                        <!-- Aadhaar -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Customer Aadhaar No</label>
                            <input type="text" name="customer_adhar_no" class="form-control"
                                placeholder="Eg: 1234 5678 9012">
                        </div>

                        <!-- Model Name -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Model Name</label>
                            <input type="text" name="model_name" class="form-control"
                                placeholder="Eg: X Pro">
                        </div>

                        <!-- Model Brand -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Model Brand Name</label>
                            <input type="text" name="model_brand_name" class="form-control"
                                placeholder="Eg: Parsuvi">
                        </div>

                        <!-- Model Colour -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Model Colour</label>
                            <input type="text" name="model_colour" class="form-control"
                                placeholder="Eg: Red / Black">
                        </div>

                        <!-- Engine No -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Engine No</label>
                            <input type="text" name="engine_no" class="form-control"
                                placeholder="Eg: ENG123456">
                        </div>

                        <!-- Chassis No -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Chassis No</label>
                            <input type="text" name="chassi_no" class="form-control"
                                placeholder="Eg: CHS987654">
                        </div>

                        <!-- Battery Serial -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Battery Serial Code</label>
                            <input type="text" name="battery_serial_code" class="form-control"
                                placeholder="Eg: BAT123456">
                        </div>

                        <!-- Controller Number -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Controller Number</label>
                            <input type="text" name="controller_number" class="form-control"
                                placeholder="Eg: CNT987654">
                        </div>

                        <!-- Purchase Date -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Purchase Date</label>
                            <input type="date" name="purchase_date" class="form-control">
                        </div>

                        <!-- Under Warranty -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Under Warranty</label>
                            <select name="under_warranty" class="form-select">
                                <option value="">Select</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                        <!-- Total KM Covered -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Total KM Covered</label>
                            <input type="number" name="total_km_covered" class="form-control"
                                placeholder="Eg: 1200">
                        </div>

                        <!-- Address -->
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" rows="3" class="form-control"
                                placeholder="Customer Address"></textarea>
                        </div>

                    </div>

                    <!-- Submit -->
                    <div class="mt-4">
                        <button type="submit" class="btn btn-danger px-4 btn-sm">
                            Save Customer
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>


@endsection
