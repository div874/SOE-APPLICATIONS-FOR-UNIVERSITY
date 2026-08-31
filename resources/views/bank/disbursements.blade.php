@extends('layouts.app')

@section('title', 'Bank Disbursement Release Manager')

@section('content')
<div class="content-wrapper">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-dark text-white shadow-sm">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="font-weight-bold mb-1">💸 Disbursement Payout Release Manager</h2>
                        <p class="mb-0 text-white-50">Approve and release scheduled loan tranches directly to verified student & university bank accounts.</p>
                    </div>
                    <a href="{{ route('bank.dashboard') }}" class="btn btn-outline-light btn-sm">&larr; Back to Bank Dashboard</a>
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
                    <h4 class="card-title font-weight-bold">Scheduled Loan Tranches</h4>
                    <p class="card-description">Review disbursement tranches, student bank details, and process payouts.</p>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>Student & Application</th>
                                    <th>Tranche Name</th>
                                    <th>Payout Amount</th>
                                    <th>Student Bank Account Details</th>
                                    <th>Scheduled Date</th>
                                    <th>Status & Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($disbursements as $d)
                                    <tr>
                                        <td>
                                            <h5 class="mb-1 font-weight-bold">{{ $d->loanApplication->firstname }} {{ $d->loanApplication->surname }}</h5>
                                            <div class="text-muted small">App No: SOEIBC0000{{ $d->loanApplication->id }}</div>
                                        </td>
                                        <td><strong>{{ $d->tranche_name }}</strong></td>
                                        <td><h4 class="text-success font-weight-bold mb-0">£{{ number_format($d->amount, 2) }}</h4></td>
                                        <td>
                                            @if($d->loanApplication->account_no)
                                                <div><strong>Bank:</strong> {{ $d->loanApplication->bank_name }}</div>
                                                <div><strong>Account/Sort:</strong> {{ $d->loanApplication->account_no }}</div>
                                                <div class="small text-muted">SWIFT/IFSC: {{ $d->loanApplication->ifsc_code }}</div>
                                            @else
                                                <span class="badge badge-warning">Bank Details Pending Student Input</span>
                                            @endif
                                        </td>
                                        <td>{{ $d->scheduled_date }}</td>
                                        <td>
                                            @if($d->status === 'Disbursed')
                                                <span class="badge badge-success p-2 mb-1">Disbursed</span>
                                                <div class="small text-muted">Ref: {{ $d->transaction_ref }}</div>
                                                <div class="small text-muted">Released: {{ $d->released_at ? $d->released_at->format('d M Y') : 'N/A' }}</div>
                                            @else
                                                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#releaseModal{{ $d->id }}">
                                                    Release Payout
                                                </button>

                                                <!-- Release Modal -->
                                                <div class="modal fade text-left" id="releaseModal{{ $d->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <form action="{{ route('bank.releaseDisbursement', $d->id) }}" method="POST">
                                                                @csrf
                                                                <div class="modal-header bg-dark text-white">
                                                                    <h5 class="modal-title">Release Payout - {{ $d->tranche_name }}</h5>
                                                                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Releasing <strong>£{{ number_format($d->amount, 2) }}</strong> to {{ $d->loanApplication->firstname }} {{ $d->loanApplication->surname }}.</p>
                                                                    <div class="form-group">
                                                                        <label>Bank Transaction / Reference Number</label>
                                                                        <input type="text" name="transaction_ref" class="form-control" required placeholder="e.g. TXN-998234123">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Status</label>
                                                                        <select name="status" class="form-control" required>
                                                                            <option value="Disbursed" selected>Disbursed (Released)</option>
                                                                            <option value="In Progress">In Progress (Processing)</option>
                                                                            <option value="Scheduled">Scheduled</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Payout Notes (Optional)</label>
                                                                        <textarea name="bank_payout_notes" class="form-control" rows="2" placeholder="e.g. Wired via Barclays Wire Transfer"></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-success">Confirm Payout Release</button>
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
                                        <td colspan="6" class="text-center text-muted py-4">No disbursement tranches found.</td>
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
