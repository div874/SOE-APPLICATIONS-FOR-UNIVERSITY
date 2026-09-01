@extends('layouts.app')

@section('title', 'Bank Partner Portal Dashboard')

@section('content')
<div class="content-wrapper">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-dark text-white shadow-sm">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="font-weight-bold mb-1">🏦 Bank & Lender Partner Portal</h2>
                        <p class="mb-0 text-white-50">Student Loan Eligibility Assessment, Credit Underwriting & Disbursement Payouts</p>
                    </div>
                    <span class="badge badge-warning text-dark px-3 py-2 font-weight-bold" style="font-size: 14px;">BANK LENDER PORTAL</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytical KPI Section -->
    <div class="row mb-4">
        <div class="col-md-3 stretch-card transparent">
            <div class="card card-tale">
                <div class="card-body">
                    <p class="mb-4">Total Applications Received</p>
                    <p class="fs-30 mb-2">{{ $stats['total_applications'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 stretch-card transparent">
            <div class="card card-dark-blue">
                <div class="card-body">
                    <p class="mb-4">Pending Reviews</p>
                    <p class="fs-30 mb-2">{{ $stats['pending_reviews'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 stretch-card transparent">
            <div class="card card-light-blue">
                <div class="card-body">
                    <p class="mb-4">Total Sanctioned Amount</p>
                    <p class="fs-30 mb-2">£{{ number_format($stats['total_sanctioned'], 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 stretch-card transparent">
            <div class="card card-light-danger">
                <div class="card-body">
                    <p class="mb-4">Avg. Processing Time</p>
                    <p class="fs-30 mb-2">{{ $stats['avg_processing_time'] }}</p>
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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="card-title font-weight-bold mb-0">Loan Applications Awaiting Review</h4>
                            <p class="card-description mb-0 mt-1">Review student loan applications, credit scores, co-signers, and issue Loan Sanction Letters.</p>
                        </div>
                        <a href="{{ route('bank.export') }}" class="btn btn-success btn-sm"><i class="ti-download mr-1"></i> Export to CSV</a>
                    </div>

                    <!-- Search and Filter Bar -->
                    <form action="{{ route('bank.dashboard') }}" method="GET" class="row mb-4 align-items-end">
                        <div class="col-md-3 form-group mb-0">
                            <label>Search Applicant</label>
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Name, Email, or App No." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3 form-group mb-0">
                            <label>Filter by Status</label>
                            <select name="status" class="form-control form-control-sm">
                                <option value="">All Statuses</option>
                                <option value="Under Review" {{ request('status') == 'Under Review' ? 'selected' : '' }}>Under Review</option>
                                <option value="Pre-Approved" {{ request('status') == 'Pre-Approved' ? 'selected' : '' }}>Pre-Approved</option>
                                <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                                <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group mb-0">
                            <button type="submit" class="btn btn-primary btn-sm mt-2"><i class="ti-search mr-1"></i> Filter</button>
                            <a href="{{ route('bank.dashboard') }}" class="btn btn-light btn-sm mt-2 ml-1">Clear</a>
                        </div>
                    </form>

                    <form action="{{ route('bank.bulkUpdate') }}" method="POST">
                        @csrf
                        <div class="d-flex mb-3 align-items-center bg-light p-2 rounded">
                            <select name="bulk_status" class="form-control form-control-sm mr-2 w-auto" required>
                                <option value="">Select Bulk Action...</option>
                                <option value="Under Review">Mark as Under Review</option>
                                <option value="Pre-Approved">Mark as Pre-Approved</option>
                            </select>
                            <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('Are you sure you want to apply this status to all selected applications?')">Apply Bulk Action</button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 40px;"><input type="checkbox" id="selectAll"></th>
                                        <th>App No.</th>
                                        <th>Applicant Details</th>
                                        <th>Docs & Credit Tier</th>
                                        <th>Eligibility Rating</th>
                                        <th>Bank Decision</th>
                                        <th>EMI & Sanction Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($applications as $app)
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="application_ids[]" value="{{ $app->id }}" class="app-checkbox">
                                            </td>
                                            <td>
                                                <strong>BTCS0000{{ $app->id }}</strong>
                                            </td>
                                            <td>
                                                <h5 class="mb-1 font-weight-bold">{{ $app->firstname }} {{ $app->surname }}</h5>
                                                <div class="text-muted small">Email: {{ $app->email }}</div>
                                                <div class="text-muted small">Course: {{ $app->course }}</div>
                                            </td>
                                            <td>
                                                <!-- Mock Credit Tier -->
                                                @php
                                                    $tier = 'Medium Risk'; $tClass = 'warning';
                                                    if($app->offer_amount > 50000) { $tier = 'High Risk'; $tClass = 'danger'; }
                                                    elseif($app->offer_amount < 20000 && $app->offer_amount > 0) { $tier = 'Low Risk'; $tClass = 'success'; }
                                                @endphp
                                                <span class="badge badge-{{ $tClass }} mb-1 d-inline-block">{{ $tier }}</span><br>
                                                <!-- Mock Document Readiness -->
                                                <small class="text-success"><i class="ti-check-box"></i> Docs Ready</small>
                                            </td>
                                            <td>
                                                @php
                                                    $elClass = 'secondary';
                                                    if($app->eligibility_rating === 'High') $elClass = 'success';
                                                    elseif($app->eligibility_rating === 'Moderate') $elClass = 'warning';
                                                    elseif($app->eligibility_rating === 'Ineligible') $elClass = 'danger';
                                                @endphp
                                                <span class="badge badge-{{ $elClass }} p-2">{{ $app->eligibility_rating }}</span>
                                                @if($app->credit_score)
                                                    <div class="small mt-1 text-muted">Credit Score: <strong>{{ $app->credit_score }}</strong></div>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $bClass = 'secondary';
                                                    if($app->bank_status === 'Approved') $bClass = 'success';
                                                    elseif($app->bank_status === 'Pre-Approved') $bClass = 'info';
                                                    elseif($app->bank_status === 'Rejected') $bClass = 'danger';
                                                @endphp
                                                <span class="badge badge-{{ $bClass }} p-2">{{ $app->bank_status }}</span>
                                            </td>
                                            <td>
                                                @if($app->offer_amount)
                                                    <div class="text-success font-weight-bold">£{{ number_format($app->offer_amount, 2) }}</div>
                                                    @if($app->emi_amount)
                                                        <div class="text-muted small">EMI: £{{ number_format($app->emi_amount, 2) }}/mo</div>
                                                    @endif
                                                @else
                                                    <span class="text-muted small">Not Sanctioned</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('bank.assessment', $app->id) }}" class="btn btn-dark btn-sm">
                                                    <i class="ti-pulse mr-1"></i> Assess
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">No student loan applications found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.app-checkbox');

        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
        });
    });
</script>
@endsection
