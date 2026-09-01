@extends('layouts.app')

@section('title', 'Document Verification')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Document Verification</h4>
                    
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Filename</th>
                                    <th>Status</th>
                                    <th>Uploaded At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($documents as $doc)
                                <tr>
                                    <td>{{ $doc->id }}</td>
                                    <td class="font-weight-bold">{{ $doc->user->name ?? 'N/A' }} <br><small class="text-muted">{{ $doc->user->email ?? '' }}</small></td>
                                    <td>
                                        <a href="{{ route('documents.view', $doc->id) }}" target="_blank">
                                            {{ Str::limit($doc->filename, 30) }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($doc->status == 'pending')
                                            <label class="badge badge-warning">Pending</label>
                                        @elseif($doc->status == 'verified')
                                            <label class="badge badge-success">Verified</label>
                                        @else
                                            <label class="badge badge-danger">Rejected</label>
                                        @endif
                                    </td>
                                    <td>{{ $doc->created_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        @if($doc->status == 'pending')
                                            <form action="{{ route('admin.documents.update', $doc->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="verified">
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Approve"><i class="ti-check"></i></button>
                                            </form>
                                            
                                            <form action="{{ route('admin.documents.update', $doc->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Reject"><i class="ti-close"></i></button>
                                            </form>
                                        @else
                                            <span class="text-muted small">Processed by {{ $doc->verifiedBy->name ?? 'System' }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No documents found.</td>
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
