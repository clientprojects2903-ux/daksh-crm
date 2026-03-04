@extends('superadmin.layouts.header')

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
        #managersTable {
            font-size: 13px;
            width: 100%;
            border-collapse: collapse;
        }
        #managersTable th,
        #managersTable td {
            /*white-space: nowrap;*/
            /* Prevent text from breaking into multiple lines */
            padding: 4px 10px !important;
            text-align: left;
            vertical-align: middle;
        }
        
        #managersTable th {
            font-weight: 600;
        }
        
        #managersTable td {
            font-weight: 400;
        }


</style>

<div class="row align-items-center mb-3 g-3">

    <!-- Left Side -->
    <div class="col-12 col-lg-6">

        <h3 class="fw-semibold mb-1">
            Daksh's Sales Managers
        </h3>

        <p class="text-muted mb-0 small">
            Manage, track and control all sales managers from one centralized CRM dashboard.
        </p>

    </div>

    <!-- Right Side Buttons -->
    <div class="col-12 col-lg-6">

        <div class="d-flex flex-wrap justify-content-lg-end gap-2">

            <!-- Create Manager -->
            <a href="{{ route('superadmin.create-salesman') }}"
                class="btn btn-danger btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-plus-circle"></i>
                Create Manager
            </a>

            <!-- Export Managers -->
            <button 
    class="btn btn-success btn-sm d-flex align-items-center gap-1"
    data-bs-toggle="modal"
    data-bs-target="#exportPlanModal"
>
    <i class="bi bi-file-earmark-excel"></i>
    Export Managers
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

    <table id="managersTable"
        class="table table-bordered table-striped align-middle">
        
        <thead class="table-light">
            <tr>
                <th>Unique ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @foreach($managers as $manager)
            <tr>
                <td>
                    DKSM-{{ str_pad($manager->id, 4, '0', STR_PAD_LEFT) }}
                </td>
                <td>{{ $manager->name }}</td>
                <td>{{ $manager->email ?? '-' }}</td>
                <td>{{ $manager->phone }}</td>

                <td>
                    <form action="{{ route('superadmin.toggle-manager-status', $manager->id) }}" method="POST">
                        @csrf

                        <label class="switch">
                            <input type="checkbox"
                                onchange="this.form.submit()"
                                {{ $manager->status ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>
                    </form>
                </td>

                <td>
                    <button 
    class="btn btn-sm btn-outline-danger openManagerModal mx-2"
    data-id="{{ $manager->id }}"
    data-name="{{ $manager->name }}"
    data-email="{{ $manager->email }}"
    data-phone="{{ $manager->phone }}"
    data-joined_on="{{ $manager->joined_on }}"
    data-experience="{{ $manager->experience }}"
    data-age="{{ $manager->age }}"
    data-gender="{{ $manager->gender }}"
    data-address="{{ $manager->address }}"
    data-comments="{{ $manager->comments }}"
>
    View / Edit
</button>
                    <a href="#" class="btn btn-sm btn-danger py-1 px-2">Delete</a>
                </td>
            </tr>
            @endforeach

        </tbody>
    </table>

</div>


    </div>
</div>


<!-- Manager Modal -->
<div class="modal fade" id="managerModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Sales Manager Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="managerForm">

                    <div class="row g-3">

                        <input type="hidden" id="manager_id">

                        <!-- Name -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Name</label>
                            <input type="text" id="name" class="form-control">
                        </div>

                        <!-- Email -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Email</label>
                            <input type="email" id="email" class="form-control">
                        </div>

                        <!-- Mobile -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Mobile</label>
                            <input type="text" id="phone" class="form-control">
                        </div>

                        <!-- Joined On -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Joined On</label>
                            <input type="date" id="joined_on" class="form-control">
                        </div>

                        <!-- Experience -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Experience</label>
                            <input type="number" id="experience" class="form-control">
                        </div>

                        <!-- Age -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Age</label>
                            <input type="number" id="age" class="form-control">
                        </div>

                        <!-- Gender -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Gender</label>
                            <select id="gender" class="form-select">
                                <option value="">Select</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <!-- Address -->
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea id="address" rows="2" class="form-control"></textarea>
                        </div>

                        <!-- Comments -->
                        <div class="col-12">
                            <label class="form-label">Comments</label>
                            <textarea id="comments" rows="2" class="form-control"></textarea>
                        </div>

                    </div>

                </form>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-danger btn-sm">Save Changes (UI Only)</button>
            </div>

        </div>
    </div>
</div>



<!--Premium features modal-->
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

    $('#managersTable').DataTable({
        pageLength: 10,
        responsive: true,
        ordering: true
    });

});
</script>


<script>
$(document).ready(function(){

    $('.openManagerModal').on('click', function(){

        $('#manager_id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#email').val($(this).data('email'));
        $('#phone').val($(this).data('phone'));
        $('#joined_on').val($(this).data('joined_on'));
        $('#experience').val($(this).data('experience'));
        $('#age').val($(this).data('age'));
        $('#gender').val($(this).data('gender'));
        $('#address').val($(this).data('address'));
        $('#comments').val($(this).data('comments'));

        $('#managerModal').modal('show');

    });

});
</script>


@endpush



