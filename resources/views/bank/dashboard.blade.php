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

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title font-weight-bold">Loan Applications Awaiting Review</h4>
                    <p class="card-description">Review student loan applications, credit scores, co-signers, and issue Loan Sanction Letters.</p>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>App No.</th>
                                    <th>Applicant Details</th>
                                    <th>Course & University</th>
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
                                            <strong>SOEIBC0000{{ $app->id }}</strong>
                                        </td>
                                        <td>
                                            <h5 class="mb-1 font-weight-bold">{{ $app->firstname }} {{ $app->surname }}</h5>
                                            <div class="text-muted small">Email: {{ $app->email }}</div>
                                            <div class="text-muted small">Mobile: {{ $app->mobile }}</div>
                                        </td>
                                        <td>
                                            <strong>{{ $app->course }}</strong>
                                            <div class="text-primary small"><i class="ti-location-pin"></i> {{ $app->user->university ?? 'IBC Manchester' }}</div>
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
                                                <i class="ti-pulse mr-1"></i> Assess & Sanction
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">No student loan applications submitted yet.</td>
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
