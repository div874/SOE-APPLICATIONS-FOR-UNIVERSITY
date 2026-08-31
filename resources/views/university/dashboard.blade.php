@extends('layouts.app')

@section('title', 'University Portal Dashboard')

@section('content')
<div class="content-wrapper">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="font-weight-bold mb-1">🏫 {{ $universityName }} Portal</h2>
                        <p class="mb-0 text-white-50">Student Verification, Admission Confirmation & Loan Endorsement Center</p>
                    </div>
                    <span class="badge badge-light text-primary px-3 py-2 font-weight-bold" style="font-size: 14px;">UNIVERSITY PORTAL</span>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title font-weight-bold">Assigned Student Applicants</h4>
                    <p class="card-description">Students applying to <strong>{{ $universityName }}</strong> requiring verification and admission confirmation.</p>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>Student Details</th>
                                    <th>Course</th>
                                    <th>Admission Status</th>
                                    <th>Loan Endorsement</th>
                                    <th>Enrollment Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($applications as $app)
                                    <tr>
                                        <td>
                                            <h5 class="mb-1 font-weight-bold">{{ $app->firstname }} {{ $app->surname }}</h5>
                                            <div class="text-muted small">Email: {{ $app->email }}</div>
                                            <div class="text-muted small">Mobile: {{ $app->mobile }}</div>
                                        </td>
                                        <td>
                                            <strong>{{ $app->course }}</strong>
                                            <div class="text-muted small">Start: {{ $app->course_start ?? 'N/A' }}</div>
                                        </td>
                                        <td>
                                            @php
                                                $admClass = 'secondary';
                                                if($app->admission_status === 'Confirmed') $admClass = 'success';
                                                elseif($app->admission_status === 'Conditional Offer') $admClass = 'warning';
                                                elseif($app->admission_status === 'Rejected') $admClass = 'danger';
                                            @endphp
                                            <span class="badge badge-{{ $admClass }} p-2">{{ $app->admission_status }}</span>
                                            @if($app->tuition_fee)
                                                <div class="text-success small font-weight-bold mt-1">Fee: £{{ number_format($app->tuition_fee, 2) }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $recClass = 'secondary';
                                                if($app->university_recommendation === 'Highly Recommended' || $app->university_recommendation === 'Recommended') $recClass = 'success';
                                                elseif($app->university_recommendation === 'Not Recommended') $recClass = 'danger';
                                            @endphp
                                            <span class="badge badge-{{ $recClass }} p-2">{{ $app->university_recommendation }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-info p-2">{{ $app->enrollment_status }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('university.student', $app->id) }}" class="btn btn-primary btn-sm">
                                                <i class="ti-check-box mr-1"></i> Verify & Manage
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No student applicants assigned to {{ $universityName }} yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
