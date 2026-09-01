@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">System Audit Logs</h4>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Model/Context</th>
                                    <th>Details</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                <tr>
                                    <td>{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                                    <td class="font-weight-bold">
                                        {{ $log->user->name ?? 'System' }} 
                                        @if($log->user)
                                        <br><small class="text-muted">{{ ucfirst($log->user->role) }}</small>
                                        @endif
                                    </td>
                                    <td><label class="badge badge-info">{{ $log->action }}</label></td>
                                    <td>{{ $log->model ?? '-' }}</td>
                                    <td><small>{{ $log->details }}</small></td>
                                    <td><small class="text-muted">{{ $log->ip_address }}</small></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No audit logs found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
