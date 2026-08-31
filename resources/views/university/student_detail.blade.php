@extends('layouts.app')

@section('title', 'Student Verification & Endorsement')

@section('content')
<div class="content-wrapper">
    <div class="mb-3">
        <a href="{{ route('university.dashboard') }}" class="btn btn-outline-primary btn-sm">&larr; Back to University Portal</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <!-- Student Info Header -->
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card bg-light border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h3 class="font-weight-bold text-primary mb-1">{{ $application->firstname }} {{ $application->surname }}</h3>
                            <p class="text-muted mb-0">Course: <strong>{{ $application->course }}</strong> | Target University: <strong>{{ $application->user->university ?? 'IBC Manchester' }}</strong></p>
                        </div>
                        <div>
                            <a href="{{ route('loan.show', $application->id) }}" target="_blank" class="btn btn-danger btn-sm">View Full 7-Page Application Form</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admission Confirmation & Fee Structure -->
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-primary"><i class="ti-id-badge mr-2"></i>Admission Confirmation & Fees</h4>
                    <form action="{{ route('university.admission', $application->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Admission Status</label>
                            <select name="admission_status" class="form-control" required>
                                <option value="Pending Verification" {{ $application->admission_status === 'Pending Verification' ? 'selected' : '' }}>Pending Verification</option>
                                <option value="Confirmed" {{ $application->admission_status === 'Confirmed' ? 'selected' : '' }}>Confirmed Admission</option>
                                <option value="Conditional Offer" {{ $application->admission_status === 'Conditional Offer' ? 'selected' : '' }}>Conditional Offer</option>
                                <option value="Rejected" {{ $application->admission_status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Annual Tuition Fee (£)</label>
                            <input type="number" step="0.01" name="tuition_fee" class="form-control" value="{{ old('tuition_fee', $application->tuition_fee) }}" placeholder="e.g. 14500.00">
                        </div>
                        <div class="form-group">
                            <label>Estimated Living Expenses (£)</label>
                            <input type="number" step="0.01" name="living_expenses" class="form-control" value="{{ old('living_expenses', $application->living_expenses) }}" placeholder="e.g. 9000.00">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Save Admission & Fees</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Loan Recommendation & Endorsement -->
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-success"><i class="ti-check-box mr-2"></i>University Loan Endorsement</h4>
                    <form action="{{ route('university.recommendation', $application->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>University Loan Recommendation Rating</label>
                            <select name="university_recommendation" class="form-control" required>
                                <option value="Under Review" {{ $application->university_recommendation === 'Under Review' ? 'selected' : '' }}>Under Review</option>
                                <option value="Highly Recommended" {{ $application->university_recommendation === 'Highly Recommended' ? 'selected' : '' }}>Highly Recommended</option>
                                <option value="Recommended" {{ $application->university_recommendation === 'Recommended' ? 'selected' : '' }}>Recommended</option>
                                <option value="Not Recommended" {{ $application->university_recommendation === 'Not Recommended' ? 'selected' : '' }}>Not Recommended</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Official Assessment Notes for Loan Provider</label>
                            <textarea name="university_notes" rows="4" class="form-control" placeholder="Enter endorsement comments regarding academic performance, attendance, or eligibility...">{{ old('university_notes', $application->university_notes) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm">Save Recommendation</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Enrollment Status Update -->
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-info"><i class="ti-user mr-2"></i>Student Lifecycle & Enrollment Status</h4>
                    <form action="{{ route('university.enrollment', $application->id) }}" method="POST" class="form-inline">
                        @csrf
                        <label class="mr-3 font-weight-bold">Current Enrollment Status:</label>
                        <select name="enrollment_status" class="form-control mr-3" required>
                            <option value="Not Enrolled" {{ $application->enrollment_status === 'Not Enrolled' ? 'selected' : '' }}>Not Enrolled</option>
                            <option value="Enrolled" {{ $application->enrollment_status === 'Enrolled' ? 'selected' : '' }}>Enrolled</option>
                            <option value="Pending Fee Payment" {{ $application->enrollment_status === 'Pending Fee Payment' ? 'selected' : '' }}>Pending Fee Payment</option>
                            <option value="Graduated" {{ $application->enrollment_status === 'Graduated' ? 'selected' : '' }}>Graduated</option>
                            <option value="Withdrawn" {{ $application->enrollment_status === 'Withdrawn' ? 'selected' : '' }}>Withdrawn</option>
                        </select>
                        <button type="submit" class="btn btn-info btn-sm">Update Enrollment Status</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Document Verification -->
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-warning"><i class="ti-files mr-2"></i>Document Verification</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Document File</th>
                                    <th>Uploaded At</th>
                                    <th>Verification Status</th>
                                    <th>Verification Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($documents as $doc)
                                    <tr>
                                        <td>
                                            <a href="{{ route('documents.view', $doc->id) }}" target="_blank" class="font-weight-bold">
                                                {{ $doc->original_filename }}
                                            </a>
                                        </td>
                                        <td>{{ $doc->created_at->format('d-m-Y h:i A') }}</td>
                                        <td>
                                            @php
                                                $vClass = 'secondary';
                                                if($doc->verification_status === 'Verified') $vClass = 'success';
                                                elseif($doc->verification_status === 'Rejected') $vClass = 'danger';
                                            @endphp
                                            <span class="badge badge-{{ $vClass }} p-2">{{ $doc->verification_status ?? 'Pending' }}</span>
                                        </td>
                                        <td>
                                            <form action="{{ route('university.verifyDocument', $doc->id) }}" method="POST" class="form-inline">
                                                @csrf
                                                <select name="verification_status" class="form-control form-control-sm mr-2" required>
                                                    <option value="Verified" {{ $doc->verification_status === 'Verified' ? 'selected' : '' }}>Mark Verified</option>
                                                    <option value="Action Required" {{ $doc->verification_status === 'Action Required' ? 'selected' : '' }}>Action Required</option>
                                                    <option value="Rejected" {{ $doc->verification_status === 'Rejected' ? 'selected' : '' }}>Reject</option>
                                                </select>
                                                <button type="submit" class="btn btn-warning btn-sm">Save</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">No uploaded documents found for this student.</td>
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
