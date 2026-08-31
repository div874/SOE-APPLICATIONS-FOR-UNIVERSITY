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
<div class="content-wrapper" style="background-color: #f0f4f8; padding: 20px;">
    <div class="row">
        <div class="col-md-12 d-flex align-items-stretch">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card"
                    style="border-radius: 10px; background: #ffffff; border: none; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                    <div class="card-header text-center"
                        style="background-color: #0e5197; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                        <h4 class="card-title" style="font-size: 2rem; color:#ffffff; padding-top:15px;">Welcome,
                            {{ Auth::user()->name }}!</h4>
                    </div>
                    <div class="card-body" style="padding: 30px;">
                        <p style="font-size: 1.1rem; color: #333; line-height: 1.5;">
                            The Skillsoft Overseas Education team has years of education-abroad counseling experience,
                            successfully placing students internationally.
                        </p>
                        <ul style="list-style-type: disc; margin-left: 20px; color: #555;">
                            <li><strong>Expert Guidance:</strong> Our Directors understand your needs as former
                                international students.</li>
                            <li><strong>Comprehensive Services:</strong> From Pre-Departure to Visa Preparations and
                                Post-Departure support.</li>
                            <li><strong>Commitment to Excellence:</strong> Building strong relationships with students
                                and universities.</li>
                        </ul>
                    </div>

                    <img src="{{ asset('images/design_education.jpg') }}">
                    <br><br>
                    <div class="text-center mb-4">
                        <a href="{{ route('loan.create') }}" class="btn btn-success"
                            style="padding: 15px 40px; border-radius: 30px; font-size: 1.2rem; background-color: #28a745; color: white; font-weight: bold;">
                            <i class="fas fa-paper-plane"></i> APPLY NOW
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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

@endif
@endsection