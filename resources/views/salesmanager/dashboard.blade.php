@extends('salesmanager.layouts.header')

@section('content')

@php
    $hour = now()->format('H');

    if ($hour >= 5 && $hour < 12) {
        $greeting = "Good Morning";
        $icon = "bi-sunrise";
    } elseif ($hour >= 12 && $hour < 17) {
        $greeting = "Good Afternoon";
        $icon = "bi-sun";
    } elseif ($hour >= 17 && $hour < 21) {
        $greeting = "Good Evening";
        $icon = "bi-sunset";
    } else {
        $greeting = "Good Night";
        $icon = "bi-moon-stars";
    }
@endphp


<div class="card mt-3 border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <div class="d-flex align-items-center gap-3">

            <!-- Icon -->
            <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center"
                 style="width:60px;height:60px;">
                <i class="bi {{ $icon }}" style="font-size:28px;"></i>
            </div>

            <!-- Text Content -->
            <div>
                <h5 class="mb-1 fw-bold">
                    {{ $greeting }}, {{ Auth::user()->name ?? 'User' }} 👋
                </h5>

                <p class="mb-0 text-muted small">
                    Welcome back to Sales Manager Dashboard
                </p>
            </div>

        </div>

    </div>
</div>


@endsection