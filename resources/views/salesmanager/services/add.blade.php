@extends('salesmanager.layouts.header')

@section('content')

<h3 class="mb-4 fw-semibold">Add New Service Record</h3>

 

@if($errors->any())
    <pre>
        {{ print_r($errors->all(), true) }}
    </pre>
@endif

<div class="card mt-3">
    <div class="">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
<form action="{{ route('sales.store-service') }}" method="POST">
    @csrf

    <div class="row">

        <!-- Customer Dropdown -->
        <div class="col-md-6 mb-3">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label mb-0 fw-semibold">
                    Customer
                </label>

                <a href="#"
                   class="btn btn-sm btn-light btn-outline-danger border d-flex align-items-center gap-2"
                   data-bs-toggle="offcanvas"
                   data-bs-target="#addCustomerDrawer">

                    <i class="bi bi-person-plus"></i>
                    Add New Customer
                </a>
            </div>

            <select name="customer_id" class="form-control" required>
                <option value="">-- Select Customer --</option>

                @foreach($customers as $customer)
                    <option value="{{ $customer->customer_id }}">
{{ $customer->name }} ({{ $customer->customer_id }})
• {{ $customer->mobile }} • {{ \Carbon\Carbon::parse($customer->created_at)->format('d M Y') }}
                    </option>
                @endforeach
            </select>

        </div>

        <!-- Technician -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Technician Name</label>
            <input type="text" name="technician" class="form-control"
                   placeholder="Enter Technician Name" required>
        </div>

        <!-- Next Due Date -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Next Service Due Date</label>
            <input type="date" name="next_due_date" class="form-control">
        </div>

        <!-- KM -->
        <div class="col-md-6 mb-3">
            <label class="form-label">KM Recorded</label>
            <input type="number" name="km_recorded" class="form-control"
                   placeholder="Enter KM">
        </div>

        <!-- Description -->
        <div class="col-md-12 mb-3">
            <label class="form-label">Service Description</label>
            <textarea name="description" rows="3" class="form-control"
                      placeholder="Enter Service Details"></textarea>
        </div>

    </div>

    <!-- Buttons -->
    <div class="mt-3">
        <button type="submit" class="btn btn-danger btn-sm px-4">
            Save Service Record
        </button>

        <a href="#" class="btn btn-secondary btn-sm px-4">
            Cancel
        </a>
    </div>

</form>

  


            </div>
        </div>
    </div>
</div>


<div class="offcanvas offcanvas-end" tabindex="-1" id="addCustomerDrawer" style="width:520px; max-width:100%;">

    <!-- Header -->
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-semibold d-flex align-items-center gap-2">
    <span class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" 
          style="width:32px;height:32px;">
        <i class="bi bi-person-plus"></i>
    </span>
    Add New Customer
</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <!-- Body -->
    <div class="offcanvas-body">

        <form action="{{route('sales.store-customers')}}" method="POST">
            @csrf

            <div class="row g-3">

                <!-- Name -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Eg: Rahul Sharma">
                </div>

                <!-- Mobile -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Mobile</label>
                    <input type="text" name="mobile" class="form-control" placeholder="Eg: 9876543210">
                </div>

                <!-- Email -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Eg: rahul@email.com">
                </div>

                <!-- Aadhaar -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Customer Aadhaar No</label>
                    <input type="text" name="customer_adhar_no" class="form-control" placeholder="Eg: 1234 5678 9012">
                </div>

                <!-- Model Name -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Model Name</label>
                    <input type="text" name="model_name" class="form-control" placeholder="Eg: X Pro">
                </div>

                <!-- Model Brand -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Model Brand Name</label>
                    <input type="text" name="model_brand_name" class="form-control" placeholder="Eg: Parsuvi">
                </div>

                <!-- Model Colour -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Model Colour</label>
                    <input type="text" name="model_colour" class="form-control" placeholder="Eg: Red / Black">
                </div>

                <!-- Engine No -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Engine No</label>
                    <input type="text" name="engine_no" class="form-control" placeholder="Eg: ENG123456">
                </div>

                <!-- Chassis No -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Chassis No</label>
                    <input type="text" name="chassi_no" class="form-control" placeholder="Eg: CHS987654">
                </div>

                <!-- Battery Serial -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Battery Serial Code</label>
                    <input type="text" name="battery_serial_code" class="form-control" placeholder="Eg: BAT123456">
                </div>

                <!-- Controller Number -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Controller Number</label>
                    <input type="text" name="controller_number" class="form-control" placeholder="Eg: CNT987654">
                </div>

                <!-- Purchase Date -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control">
                </div>

                <!-- Under Warranty -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Under Warranty</label>
                    <select name="under_warranty" class="form-select">
                        <option value="">Select</option>
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>

                <!-- Total KM -->
                <div class="col-12 col-md-6">
                    <label class="form-label">Total KM Covered</label>
                    <input type="number" name="total_km_covered" class="form-control" placeholder="Eg: 1200">
                </div>

                <!-- Address -->
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" rows="3" class="form-control" placeholder="Customer Address"></textarea>
                </div>

            </div>

            <!-- Submit -->
            <div class="mt-4 d-grid">
                <button type="submit" class="btn btn-danger btn-sm">
                    Save Customer
                </button>
            </div>

        </form>

    </div>

</div>



@endsection
