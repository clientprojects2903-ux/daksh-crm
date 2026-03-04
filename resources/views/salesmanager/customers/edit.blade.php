@extends('salesmanager.layouts.header')

@section('content')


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

<div class="container-fluid px-3 px-md-4">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Edit Customer</h4>
            <p class="text-muted small mb-0">Update customer and vehicle details</p>
        </div>

        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            ← Back
        </a>
    </div>


    <!-- ================= CUSTOMER FORM ================= -->
    <form action="#" method="POST">
        @csrf
        @method('PUT')

        <!-- ================= Basic Details ================= -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Customer Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Customer Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $customer->name) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control"
                               value="{{ old('mobile', $customer->mobile) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $customer->email) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Aadhar Number</label>
                        <input type="text" name="customer_adhar_no" class="form-control"
                               value="{{ old('customer_adhar_no', $customer->customer_adhar_no) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2">{{ old('address', $customer->address) }}</textarea>
                    </div>

                </div>
            </div>
        </div>


        <!-- ================= Vehicle Details ================= -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Vehicle Details</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Model Name</label>
                        <input type="text" name="model_name" class="form-control"
                               value="{{ old('model_name', $customer->model_name) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Brand Name</label>
                        <input type="text" name="model_brand_name" class="form-control"
                               value="{{ old('model_brand_name', $customer->model_brand_name) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Colour</label>
                        <input type="text" name="model_colour" class="form-control"
                               value="{{ old('model_colour', $customer->model_colour) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Engine No</label>
                        <input type="text" name="engine_no" class="form-control"
                               value="{{ old('engine_no', $customer->engine_no) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Chassis No</label>
                        <input type="text" name="chassi_no" class="form-control"
                               value="{{ old('chassi_no', $customer->chassi_no) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Battery Serial Code</label>
                        <input type="text" name="battery_serial_code" class="form-control"
                               value="{{ old('battery_serial_code', $customer->battery_serial_code) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Controller Number</label>
                        <input type="text" name="controller_number" class="form-control"
                               value="{{ old('controller_number', $customer->controller_number) }}">
                    </div>

                </div>
            </div>
        </div>


        <!-- ================= Purchase & Warranty ================= -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Purchase & Warranty</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Purchase Date</label>
                        <input type="date" name="purchase_date" class="form-control"
                               value="{{ old('purchase_date', $customer->purchase_date) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Under Warranty</label>
                        <select name="under_warranty" class="form-select">
                            <option value="1" {{ $customer->under_warranty == 1 ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ $customer->under_warranty == 0 ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Total KM Covered</label>
                        <input type="number" name="total_km_covered" class="form-control"
                               value="{{ old('total_km_covered', $customer->total_km_covered) }}">
                    </div>

                </div>
            </div>
        </div>


         


        <!-- Submit -->
        <div class="text-end mb-4">
            <button type="submit" class="btn btn-danger btn-sm px-5 py-2">
                Update Customer
            </button>
        </div>

    </form>



    <!-- ================= Dummy Service Records ================= -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-white">
            <h5 class="mb-0">Service Records (Demo UI)</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Service</th>
                            <th>Technician</th>
                            <th>Status</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>05 Feb 2026</td>
                            <td>Battery Replacement</td>
                            <td>Rahul</td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td>₹ 1500</td>
                        </tr>

                        <tr>
                            <td>20 Jan 2026</td>
                            <td>General Service</td>
                            <td>Amit</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                            <td>₹ 800</td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>



@endsection
