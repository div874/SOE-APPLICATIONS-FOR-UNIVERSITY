<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@if(session('message'))
        <div class="alert alert-info">
            {{ session('message') }}
        </div>
    @else

@if(auth()->user()->is_admin)
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="row">
                    <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                        <h3 class="font-weight-bold">Welcome {{ Auth::user()->name }}</h3>
                        <h6 class="font-weight-normal mb-0">We're glad to have you here. You can check your applications.
                        </h6>
                    </div>
                    <div class="col-12 col-xl-4">
                        <div class="justify-content-end d-flex">
                            <div class="dropdown flex-md-grow-1 flex-xl-grow-0">
                                <button class="btn btn-sm btn-light bg-white dropdown-toggle" type="button"
                                    id="dropdownMenuDate2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="mdi mdi-calendar"></i> Today (10 Jan 2021)
                                </button>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuDate2">
                                    <a class="dropdown-item" href="#">January - March</a>
                                    <a class="dropdown-item" href="#">March - June</a>
                                    <a class="dropdown-item" href="#">June - August</a>
                                    <a class="dropdown-item" href="#">August - November</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card tale-bg">
                    <div class="card-people mt-auto">
                        <img src="{{ asset('images/dashboard/people.svg') }}" alt="people">

                    </div>
                </div>
            </div>
            <!-- <div class="col-md-6 grid-margin transparent">
                <div class="row">
                    <div class="col-md-6 mb-4 stretch-card transparent">
                        <div class="card card-tale">
                            <div class="card-body">
                                <p class="mb-4">Today’s Bookings</p>
                                <p class="fs-30 mb-2">4006</p>
                                <p>10.00% (30 days)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4 stretch-card transparent">
                        <div class="card card-dark-blue">
                            <div class="card-body">
                                <p class="mb-4">Total Bookings</p>
                                <p class="fs-30 mb-2">61344</p>
                                <p>22.00% (30 days)</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                        <div class="card card-light-blue">
                            <div class="card-body">
                                <p class="mb-4">Number of Meetings</p>
                                <p class="fs-30 mb-2">34040</p>
                                <p>2.00% (30 days)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 stretch-card transparent">
                        <div class="card card-light-danger">
                            <div class="card-body">
                                <p class="mb-4">Number of Clients</p>
                                <p class="fs-30 mb-2">47033</p>
                                <p>0.22% (30 days)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>

    </div>
    <!-- content-wrapper ends -->
@endif

@if(!auth()->user()->is_admin)
<div class="content-wrapper" style="padding: 20px;">

    <!-- Analytical KPI Section -->
    <div class="row mb-4">
        <div class="col-md-3 stretch-card transparent">
            <div class="card card-tale">
                <div class="card-body">
                    <p class="mb-4">My Applications</p>
                    <p class="fs-30 mb-2">{{ $studentStats['total_applications'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 stretch-card transparent">
            <div class="card card-dark-blue">
                <div class="card-body">
                    <p class="mb-4">Pending Documents</p>
                    <p class="fs-30 mb-2">{{ $studentStats['pending_documents'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 stretch-card transparent">
            <div class="card card-light-blue">
                <div class="card-body">
                    <p class="mb-4">Unread Alerts</p>
                    <p class="fs-30 mb-2">{{ $studentStats['unread_notifications'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 stretch-card transparent">
            <div class="card card-light-danger">
                <div class="card-body">
                    <p class="mb-4">Profile Completion</p>
                    <p class="fs-30 mb-2">{{ $studentStats['profile_completion'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Banner (Moved Down) -->
    <div class="row">
        <div class="col-md-12 d-flex align-items-stretch">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card border-0 shadow-sm" style="border-radius: 14px; background: #ffffff;">
                    <div class="card-header text-center py-4" style="background: #1e293b; border-top-left-radius: 14px; border-top-right-radius: 14px;">
                        <h3 class="card-title text-white font-weight-bold mb-1" style="font-size: 1.8rem;">Welcome to BTCS Portal, {{ Auth::user()->name }}!</h3>
                        <p class="text-white-50 mb-0">Bubere Technology Consulting Services - Global Education & Technology Solutions</p>
                    </div>
                    <div class="card-body p-4">
                        <p class="lead text-dark font-weight-medium">
                            The <strong>BTCS (Bubere Technology Consulting Services)</strong> team provides expert education-abroad counseling, visa preparations, university verification, and loan processing.
                        </p>
                        <ul style="list-style-type: disc; margin-left: 20px; color: #475569;" class="mb-4">
                            <li><strong>Expert Guidance:</strong> Personalized support from seasoned international education consultants.</li>
                            <li><strong>Comprehensive Services:</strong> End-to-end loan application tracking, admission verification, and document management.</li>
                            <li><strong>Commitment to Excellence:</strong> Direct integration with top global universities and trusted financial banking partners.</li>
                        </ul>

                        <div class="text-center my-4">
                            <a href="{{ route('loan.create') }}" class="btn btn-primary btn-lg font-weight-bold px-5 py-3 shadow">
                                <i class="ti-pencil-alt mr-2"></i> APPLY FOR LOAN NOW &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<style>
    .btn-success {
        transition: background-color 0.3s, transform 0.2s;
    }

    .btn-success:hover {
        background-color: #218838;
        /* Darker shade on hover */
        transform: translateY(-2px);
    }
</style>

@endif
@endsection

