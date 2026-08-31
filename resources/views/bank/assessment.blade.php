@extends('layouts.app')

@section('title', 'Bank Eligibility & Loan Sanction Assessment')

@section('content')
<div class="content-wrapper">
    <div class="mb-3">
        <a href="{{ route('bank.dashboard') }}" class="btn btn-outline-dark btn-sm">&larr; Back to Bank Portal</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <!-- Student Info Banner -->
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card bg-dark text-white border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h3 class="font-weight-bold mb-1">{{ $application->firstname }} {{ $application->surname }}</h3>
                            <p class="text-white-50 mb-0">Course: <strong>{{ $application->course }}</strong> | University: <strong>{{ $application->user->university ?? 'IBC Manchester' }}</strong> | Mobile: {{ $application->mobile }}</p>
                        </div>
                        <div>
                            <a href="{{ route('loan.show', $application->id) }}" target="_blank" class="btn btn-danger btn-sm">View Full 7-Page Application</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1. Eligibility & Credit Assessment -->
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-primary"><i class="ti-pulse mr-2"></i>1. Eligibility & Credit Assessment</h4>
                    <form action="{{ route('bank.updateAssessment', $application->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Applicant Credit Score (CIBIL / Experian)</label>
                            <input type="number" name="credit_score" class="form-control" value="{{ old('credit_score', $application->credit_score) }}" placeholder="e.g. 750">
                        </div>
                        <div class="form-group">
                            <label>Co-Signer / Guarantor Name</label>
                            <input type="text" name="co_signer_name" class="form-control" value="{{ old('co_signer_name', $application->co_signer_name) }}" placeholder="e.g. Robert Smith (Father)">
                        </div>
                        <div class="form-group">
                            <label>Co-Signer Annual Income (£)</label>
                            <input type="number" step="0.01" name="co_signer_income" class="form-control" value="{{ old('co_signer_income', $application->co_signer_income) }}" placeholder="e.g. 45000.00">
                        </div>
                        <div class="form-group">
                            <label>Overall Eligibility Assessment Rating</label>
                            <select name="eligibility_rating" class="form-control" required>
                                <option value="Under Assessment" {{ $application->eligibility_rating === 'Under Assessment' ? 'selected' : '' }}>Under Assessment</option>
                                <option value="High" {{ $application->eligibility_rating === 'High' ? 'selected' : '' }}>High (Low Risk)</option>
                                <option value="Moderate" {{ $application->eligibility_rating === 'Moderate' ? 'selected' : '' }}>Moderate (Acceptable Risk)</option>
                                <option value="Low" {{ $application->eligibility_rating === 'Low' ? 'selected' : '' }}>Low (High Risk)</option>
                                <option value="Ineligible" {{ $application->eligibility_rating === 'Ineligible' ? 'selected' : '' }}>Ineligible</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Save Eligibility Assessment</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 2. Decision, Loan Sanction Letter & EMI Calculation -->
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-success"><i class="ti-file mr-2"></i>2. Loan Sanction Letter & EMI Setup</h4>
                    <form action="{{ route('bank.updateDecision', $application->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Bank Decision Status</label>
                            <select name="bank_status" class="form-control" required>
                                <option value="Under Review" {{ $application->bank_status === 'Under Review' ? 'selected' : '' }}>Under Review</option>
                                <option value="Pre-Approved" {{ $application->bank_status === 'Pre-Approved' ? 'selected' : '' }}>Pre-Approved</option>
                                <option value="Approved" {{ $application->bank_status === 'Approved' ? 'selected' : '' }}>Approved (Issue Sanction Letter)</option>
                                <option value="Rejected" {{ $application->bank_status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="More Info Needed" {{ $application->bank_status === 'More Info Needed' ? 'selected' : '' }}>More Info Needed</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Sanctioned Loan Amount (£)</label>
                            <input type="number" step="0.01" name="offer_amount" class="form-control" value="{{ old('offer_amount', $application->offer_amount) }}" placeholder="e.g. 15000.00">
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Annual Interest Rate (%)</label>
                                <input type="number" step="0.01" name="interest_rate" class="form-control" value="{{ old('interest_rate', $application->interest_rate) }}" placeholder="e.g. 5.5">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Tenure (Months)</label>
                                <input type="number" name="repayment_months" class="form-control" value="{{ old('repayment_months', $application->repayment_months) }}" placeholder="e.g. 36">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Repayment Start Date</label>
                            <input type="date" name="repayment_start_date" class="form-control" value="{{ old('repayment_start_date', $application->repayment_start_date) }}">
                        </div>
                        <div class="form-group">
                            <label>Sanction Decision Notes</label>
                            <textarea name="bank_decision_notes" rows="2" class="form-control" placeholder="Enter bank approval notes or rejection reason...">{{ old('bank_decision_notes', $application->bank_decision_notes) }}</textarea>
                        </div>

                        @if($application->emi_amount)
                            <div class="alert alert-info py-2">
                                <strong>Calculated Monthly EMI:</strong> £{{ number_format($application->emi_amount, 2) }}/month
                            </div>
                        @endif

                        <button type="submit" class="btn btn-success btn-sm">Issue Sanction Letter & Save Decision</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 3. Financial Document Verification -->
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title text-warning"><i class="ti-files mr-2"></i>3. Financial & Identity Document Verification</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Document File</th>
                                    <th>Uploaded Date</th>
                                    <th>Verification Status</th>
                                    <th>Action</th>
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
                                            <span class="badge badge-info p-2">{{ $doc->verification_status ?? 'Pending' }}</span>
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
                                        <td colspan="4" class="text-center text-muted py-3">No financial documents uploaded yet.</td>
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
