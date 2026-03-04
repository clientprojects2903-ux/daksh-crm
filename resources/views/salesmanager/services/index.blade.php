@extends('salesmanager.layouts.header')

@section('content')

<style>
    .switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 26px;
}

.switch input { display:none; }

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: #ccc;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 4px;
  bottom: 4px;
  background: white;
  transition: .4s;
}

input:checked + .slider {
  background: #28a745;
}

input:checked + .slider:before {
  transform: translateX(24px);
}

.slider.round { border-radius: 34px; }
.slider.round:before { border-radius: 50%; }


/* ===== Compact CRM Table ===== */

 table{ 
            border: 1px solid #999 !impotant;
    }
        #serviceTable {
            font-size: 13px;
            width: 100%;
            border-collapse: collapse;
        }
        #serviceTable th,
        #serviceTable td {
            /*white-space: nowrap;*/
            /* Prevent text from breaking into multiple lines */
            padding: 4px 10px !important;
            text-align: left;
            vertical-align: middle;
        }
        
        #serviceTable th {
            font-weight: 600;
        }
        
        #serviceTable td {
            font-weight: 400;
        }


</style>

<div class="row align-items-center mb-3 g-3">

    <!-- Left Side -->
    <div class="col-12 col-lg-6">

        <h3 class="fw-semibold mb-1">
            Daksh's Service Record
        </h3>

        <p class="text-muted mb-0 small">
            Manage, track and control all service record from one centralized CRM dashboard.
        </p>

    </div>

    <!-- Right Side Buttons -->
    <div class="col-12 col-lg-6">

        <div class="d-flex flex-wrap justify-content-lg-end gap-2">

            <!-- Create Manager -->
            <a href="{{ route('sales.create-service') }}"
                class="btn btn-danger btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-plus-circle"></i>
                Create New Service Record
            </a>

            <!-- Export Managers -->
            <button 
    class="btn btn-success btn-sm d-flex align-items-center gap-1"
    data-bs-toggle="modal"
    data-bs-target="#exportPlanModal"
>
    <i class="bi bi-file-earmark-excel"></i>
    Export Records
</button>

            <!-- Filters -->
            <button class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-funnel"></i>
                Filters
            </button>

        </div>

    </div>

</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">

    <table id="serviceTable"
        class="table table-bordered table-striped align-middle">
        
        <thead class="table-light">
            <tr>
                <th>Service ID</th>
                <th>Customer ID</th>
                <th>Name</th>
                <th>Technician</th>
                <th>Mobile</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @foreach($service as $service)
            <tr>
                <td>
                    {{$service->service_id}}
                </td>
                <td>{{ $service->customer_id ?? '-' }}</td>
                <td>{{ $service->customer->name ?? '-' }}</td>
                <td>{{ $service->technician }}</td>
                <td>{{ $service->customer->mobile ?? '-' }}</td>
                 <td>
                    <form action="{{ route('sales.toggle-service-status', $service->id) }}" method="POST">
                        @csrf

                        <label class="switch">
                            <input type="checkbox"
                                onchange="this.form.submit()"
                                {{ $service->status ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>
                    </form>
                </td>
                <td>
                    
                    <a href="{{ route('sales.service-edit', $service->id) }}"
    class="btn btn-sm btn-outline-danger mx-2" 
>
    View / Edit
</a>
                    <button
    class="btn btn-sm btn-danger"
    data-bs-toggle="modal"
    data-bs-target="#deleteModal{{ $service->id }}">
    Delete
</button>
                </td>
            </tr>
            <!--Delete modal-->
<div class="modal fade" id="deleteModal{{ $service->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header text-dark">
                <h5 class="modal-title text-danger">Confirm Delete</h5>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <p class="mb-0">
                    Are you sure you want to delete this customer?
                </p>
            </div>

            <div class="modal-footer justify-content-center">

                <button type="button"
                        class="btn btn-outline-secondary btn-sm"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <!-- FINAL DELETE CALL -->
                <form action="{{ route('sales.service-destroy', $service->id) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        Yes, Delete
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>
            @endforeach

        </tbody>
    </table>

</div>


    </div>
</div>



<!-- Export Plan Restriction Modal -->
<div class="modal fade" id="exportPlanModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <!-- Close Button Top Right -->
            

            <div class="modal-body text-center p-4 p-md-5">

                <!-- Circle Icon -->
                <div class="mx-auto mb-4 d-flex align-items-center justify-content-center"
                    style="
                        width:80px;
                        height:80px;
                        border-radius:50%;
                        background:#f1f3f5;
                    ">
                    <i class="bi bi-lock-fill fs-2 text-danger"></i>
                </div>

                <!-- Title -->
                <h5 class="fw-semibold mb-3">
                    Export Feature Not Available in Basic Plan
                </h5>

                <!-- Message -->
                <p class="text-muted small mb-4">
                    This feature is currently not included in your CRM basic plan.  
                    Please contact the developer support team to enable advanced export functionality 
                    for your account.
                </p>

                <!-- Bottom Buttons -->
                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">

                    <button class="btn btn-danger btn-sm px-4">
                        <i class="bi bi-headset me-1"></i>
                        Contact Support
                    </button>

                    <button class="btn btn-outline-secondary btn-sm px-4"
                        data-bs-dismiss="modal">
                        Close
                    </button>

                </div>

            </div>

        </div>
    </div>
</div>








@endsection





@push('scripts')

<!-- jQuery (Required) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css"/>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {

    $('#serviceTable').DataTable({
        pageLength: 10,
        responsive: true,
        ordering: true
    });

});
</script>


@endpush