@extends('layouts.app')

@section('title', 'Applications & Offers')

@section('content')
<div class="content-wrapper">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(!auth()->user()->is_admin && $applications->isNotEmpty())
        @php
            $app = $applications->first();
        @endphp

        <!-- Visual Tracking Timeline for Student -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-body">
                <h4 class="font-weight-bold text-primary mb-3">Application Progress Tracker</h4>
                <div class="d-flex justify-content-between align-items-center flex-wrap position-relative py-3">
                    <div class="text-center px-2 z-index-1">
                        <div class="badge badge-pill badge-primary p-3 mb-2"><i class="ti-check" style="font-size: 20px;"></i></div>
                        <h6>Submitted</h6>
                        <small class="text-muted">{{ $app->created_at->format('d M Y') }}</small>
                    </div>

                    <div class="text-center px-2 z-index-1">
                        <div class="badge badge-pill {{ in_array($app->status, ['Approved', 'Submitted to Loan Provider', 'In Negotiation']) ? 'badge-primary' : 'badge-secondary' }} p-3 mb-2">
                            <i class="ti-search" style="font-size: 20px;"></i>
                        </div>
                        <h6>Under Review</h6>
                        <small class="text-muted">{{ $app->status }}</small>
                    </div>

                    <div class="text-center px-2 z-index-1">
                        <div class="badge badge-pill {{ in_array($app->offer_status, ['Offered', 'Accepted']) ? 'badge-success' : 'badge-secondary' }} p-3 mb-2">
                            <i class="ti-gift" style="font-size: 20px;"></i>
                        </div>
                        <h6>Offer Issued</h6>
                        <small class="text-muted">{{ $app->offer_status }}</small>
                    </div>

                    <div class="text-center px-2 z-index-1">
                        <div class="badge badge-pill {{ $app->offer_status === 'Accepted' ? 'badge-success' : 'badge-secondary' }} p-3 mb-2">
                            <i class="ti-thumb-up" style="font-size: 20px;"></i>
                        </div>
                        <h6>Offer Accepted</h6>
                        <small class="text-muted">{{ $app->offer_status === 'Accepted' ? 'Accepted' : 'Pending' }}</small>
                    </div>

                    <div class="text-center px-2 z-index-1">
                        <div class="badge badge-pill {{ $app->disbursement_status === 'Disbursed' ? 'badge-success' : 'badge-secondary' }} p-3 mb-2">
                            <i class="ti-money" style="font-size: 20px;"></i>
                        </div>
                        <h6>Disbursed</h6>
                        <small class="text-muted">{{ $app->disbursement_status }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submitted Form Summary Card for Student -->
        <div class="card mb-4 border-info shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="font-weight-bold text-info mb-0"><i class="ti-file mr-2"></i>Submitted Application Summary</h4>
                    <a href="{{ route('loan.show', $app->id) }}" target="_blank" class="btn btn-outline-info btn-sm">View Full 7-Page Application &rarr;</a>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block">Application No.</small>
                        <strong class="text-dark">BTCS0000{{ $app->id }}</strong>
                    </div>
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block">Target University</small>
                        <strong class="text-primary"><i class="ti-location-pin"></i> {{ $app->university ?? $app->user->university ?? 'IBC Manchester' }}</strong>
                    </div>
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block">Course Applied</small>
                        <strong class="text-dark">{{ $app->course }}</strong>
                    </div>
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block">Date Submitted</small>
                        <strong class="text-dark">{{ $app->created_at->format('d M Y, h:i A') }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Offer Acceptance Card -->
        @if($app->offer_status === 'Offered')
            <div class="card mb-4 border-success shadow">
                <div class="card-body bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-success font-weight-bold mb-1">🎉 You Have a Loan Offer!</h3>
                            <p class="mb-0 text-muted">Review the terms of your approved educational loan offer below.</p>
                        </div>
                        <span class="badge badge-success px-3 py-2 font-weight-bold" style="font-size: 14px;">ACTION REQUIRED</span>
                    </div>
                    <hr>
                    <div class="row text-center my-3">
                        <div class="col-md-4">
                            <h6 class="text-muted mb-1">Approved Loan Amount</h6>
                            <h2 class="text-primary font-weight-bold">£{{ number_format($app->offer_amount, 2) }}</h2>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted mb-1">Annual Interest Rate</h6>
                            <h2 class="text-dark font-weight-bold">{{ $app->interest_rate }}%</h2>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-muted mb-1">Repayment Term</h6>
                            <h2 class="text-dark font-weight-bold">{{ $app->repayment_months }} Months</h2>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <form action="{{ route('loan.respondOffer', $app->id) }}" method="POST" class="mr-2">
                            @csrf
                            <input type="hidden" name="response" value="Declined">
                            <button type="submit" class="btn btn-outline-danger btn-md" onclick="return confirm('Are you sure you want to decline this offer?')">Decline Offer</button>
                        </form>

                        <form action="{{ route('loan.respondOffer', $app->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="response" value="Accepted">
                            <button type="submit" class="btn btn-success btn-md font-weight-bold px-4">Accept Loan Offer</button>
                        </form>
                    </div>
                </div>
            </div>
        @elseif($app->offer_status === 'Accepted')
            <div class="alert alert-success shadow-sm p-4">
                <h5 class="alert-heading font-weight-bold">🎉 Offer Accepted!</h5>
                <p class="mb-0">You have accepted your loan offer of <strong>£{{ number_format($app->offer_amount, 2) }}</strong>. Your disbursement schedule has been generated. <a href="{{ route('disbursement.index') }}" class="font-weight-bold text-success text-underline">View Disbursement Schedule & Bank Account Setup &rarr;</a></p>
            </div>
        @endif
    @endif

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                        <div>
                            <h4 class="card-title font-weight-bold text-dark mb-1">Applications & Offers</h4>
                            <p class="text-muted small mb-0">View all submitted loan applications and active university offers.</p>
                        </div>
                        @if(!auth()->user()->is_admin)
                            <a href="{{ route('loan.create') }}" class="btn btn-primary font-weight-bold shadow-sm">
                                <i class="ti-plus mr-1"></i> Submit Application to Another University
                            </a>
                        @endif
                    </div>
                    
                    <!-- Search Bar -->
                    <div class="mb-3">
                        <input type="text" class="form-control" id="search-bar" placeholder="Search applications by university, course, or application number...">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>Application No.</th>
                                    <th>Applicant Details</th>
                                    <th>Course & University</th>
                                    <th>Status & Offer</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="applications-table-body">
                                @forelse($applications as $application)
                                <tr>
                                    <td>
                                        <span class="font-weight-bold">BTCS0000{{ $application->id }}</span>
                                    </td>

                                    <td>
                                        <h5 class="mb-1 font-weight-bold">{{ $application->user->name }}</h5>
                                        <div class="text-muted small">Email: {{ $application->email }}</div>
                                        <div class="text-muted small">Mobile: {{ $application->mobile }}</div>
                                    </td>

                                    <td>
                                        <strong>{{ $application->course }}</strong>
                                        <div class="text-info small mt-1"><i class="ti-location-pin"></i> {{ $application->university ?? $application->user->university ?? 'IBC Manchester' }}</div>
                                        <div class="text-muted small mt-1">Applied: {{ $application->created_at->format('d-m-Y h:i A') }}</div>
                                    </td>

                                    <td>
                                        <span class="badge badge-info p-2 mb-2 d-inline-block">{{ $application->status }}</span>
                                        <div>
                                            <small class="text-muted d-block">Offer Status: <strong>{{ $application->offer_status }}</strong></small>
                                            @if($application->offer_amount)
                                                <small class="text-success font-weight-bold">Offer: £{{ number_format($application->offer_amount, 2) }} ({{ $application->interest_rate }}%)</small>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <a href="{{ route('loan.show', $application->id) }}" target="_blank" class="btn btn-primary btn-sm mb-1">View Form</a>
                                        <a href="{{ route('documents.index') }}" class="btn btn-warning btn-sm mb-1">Documents</a>

                                        @if(auth()->user()->is_admin)
                                            <!-- Issue Offer Button for Admin -->
                                            <button type="button" class="btn btn-success btn-sm mb-1" data-toggle="modal" data-target="#issueOfferModal{{ $application->id }}">
                                                Issue Offer
                                            </button>

                                            <!-- Modal -->
                                            <div class="modal fade" id="issueOfferModal{{ $application->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <form action="{{ route('loan.issueOffer', $application->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title font-weight-bold">Issue Loan Offer to {{ $application->firstname }}</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body text-left">
                                                                <div class="form-group">
                                                                    <label>Approved Loan Amount (£)</label>
                                                                    <input type="number" step="0.01" name="offer_amount" class="form-control" required placeholder="e.g. 15000">
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Annual Interest Rate (%)</label>
                                                                    <input type="number" step="0.01" name="interest_rate" class="form-control" required placeholder="e.g. 5.5">
                                                                </div>
                                                                <div class="form-group">
                                                                    <label>Repayment Duration (Months)</label>
                                                                    <input type="number" name="repayment_months" class="form-control" required placeholder="e.g. 36">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-success">Issue Offer</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No applications submitted yet.</td>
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

<!-- Search Filter JS -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const searchBar = document.getElementById("search-bar");
        const tableBody = document.getElementById("applications-table-body");
        const rows = tableBody.getElementsByTagName("tr");

        searchBar.addEventListener("keyup", function () {
            const filter = searchBar.value.toLowerCase();
            Array.from(rows).forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });
        });
    });
</script>
@endsection
