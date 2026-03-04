@extends('superadmin.layouts.header')

@section('content')

@php
    $hour = now()->format('H');

    if ($hour >= 5 && $hour < 12) {
        $greeting = "Good Morning";
        $icon = "bi-shield-check";
    } elseif ($hour >= 12 && $hour < 17) {
        $greeting = "Good Afternoon";
        $icon = "bi-shield-lock";
    } elseif ($hour >= 17 && $hour < 21) {
        $greeting = "Good Evening";
        $icon = "bi-shield";
    } else {
        $greeting = "Good Night";
        $icon = "bi-moon-stars";
    }
@endphp


<h3 class="fw-bold mb-3">Super Admin Dashboard</h3>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">

    <!-- Gradient Header -->
    <div class="p-4 text-white"
         style="background: linear-gradient(135deg, #111827, #7f1d1d);">

        <div class="d-flex align-items-center gap-3">

            <!-- Icon -->
            <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                 style="width:65px;height:65px;">
                <i class="bi {{ $icon }}" style="font-size:30px;"></i>
            </div>

            <!-- Text -->
            <div>
                <h4 class="mb-1 fw-bold">
                    {{ $greeting }}, {{ Auth::user()->name ?? 'Super Admin' }} 👑
                </h4>

                <small class="opacity-75">
                    System Control Panel • Full Access Granted
                </small>
            </div>

        </div>

    </div>

    <!-- Body -->
    <div class="card-body p-4">

        <div class="row g-3">

            <div class="col-md-4">
                <div class="p-3 rounded-3 border bg-light">
                    <small class="text-muted">System Status</small>
                    <h6 class="fw-bold mb-0 text-success">All Systems Running</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded-3 border bg-light">
                    <small class="text-muted">Access Level</small>
                    <h6 class="fw-bold mb-0 text-danger">Super Administrator</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 rounded-3 border bg-light">
                    <small class="text-muted">Security</small>
                    <h6 class="fw-bold mb-0 text-primary">High Protection</h6>
                </div>
            </div>

        </div>

    </div>

</div>


@endsection