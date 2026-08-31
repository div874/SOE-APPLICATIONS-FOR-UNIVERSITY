@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-10 grid-margin stretch-card mx-auto">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Disbursement Status Tracker</h4>
                    <p class="card-description">Track your loan disbursement schedule, payout tranches, and bank details.</p>
                    <hr>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(!auth()->user()->is_admin)
                        @if(!$application)
                            <div class="alert alert-info">You do not have any active loan application yet.</div>
                        @else
                            <!-- Student Overview -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body p-3 text-center">
                                            <p class="mb-1">Approved Loan Amount</p>
                                            <h3>£{{ number_format($application->offer_amount ?? 0, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-info text-white">
                                        <div class="card-body p-3 text-center">
                                            <p class="mb-1">Offer Status</p>
                                            <h3>{{ $application->offer_status ?? 'Pending' }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-success text-white">
                                        <div class="card-body p-3 text-center">
                                            <p class="mb-1">Disbursement Status</p>
                                            <h3>{{ $application->disbursement_status ?? 'Not Started' }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bank Details Form -->
                            <div class="card mb-4 border">
                                <div class="card-body">
                                    <h5 class="card-title">Bank Account for Payout</h5>
                                    <form action="{{ route('disbursement.bank', $application->id) }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-4 form-group">
                                                <label>Bank Name</label>
                                                <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $application->bank_name) }}" required placeholder="e.g. Barclays Bank">
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label>Account / Sort Code</label>
                                                <input type="text" name="account_no" class="form-control" value="{{ old('account_no', $application->account_no) }}" required placeholder="e.g. 12345678">
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label>SWIFT / IFSC / Sort Code</label>
                                                <input type="text" name="ifsc_code" class="form-control" value="{{ old('ifsc_code', $application->ifsc_code) }}" required placeholder="e.g. BARCUK22">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm">Save Bank Details</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Tranches Table -->
                            <h5>Disbursement Schedule Tranches</h5>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Tranche Name</th>
                                            <th>Amount (£)</th>
                                            <th>Scheduled Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($application->disbursements as $disbursement)
                                            <tr>
                                                <td>{{ $disbursement->tranche_name }}</td>
                                                <td>£{{ number_format($disbursement->amount, 2) }}</td>
                                                <td>{{ $disbursement->scheduled_date }}</td>
                                                <td>
                                                    @if($disbursement->status === 'Disbursed')
                                                        <span class="badge badge-success">Disbursed</span>
                                                    @elseif($disbursement->status === 'In Progress')
                                                        <span class="badge badge-warning">In Progress</span>
                                                    @else
                                                        <span class="badge badge-secondary">Scheduled</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No disbursement schedule generated yet. Please accept your loan offer to generate schedule.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    @else
                        <!-- Admin View -->
                        <h5>Student Application Disbursements</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Approved Loan</th>
                                        <th>Offer Status</th>
                                        <th>Disbursement Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $app)
                                        <tr>
                                            <td>{{ $app->firstname }} {{ $app->surname }} ({{ $app->email }})</td>
                                            <td>{{ $app->course }}</td>
                                            <td>£{{ number_format($app->offer_amount ?? 0, 2) }}</td>
                                            <td><span class="badge badge-info">{{ $app->offer_status }}</span></td>
                                            <td><span class="badge badge-success">{{ $app->disbursement_status }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
