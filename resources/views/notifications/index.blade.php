@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-10 grid-margin stretch-card mx-auto">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Notifications & Messages</h4>
                    <p class="card-description">System updates, application status changes, and admin communications.</p>
                    <hr>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($notifications->isEmpty())
                        <div class="text-center py-5">
                            <i class="ti-bell text-muted" style="font-size: 48px;"></i>
                            <p class="mt-3 text-muted">You have no notifications yet.</p>
                        </div>
                    @else
                        <div class="list-group">
                            @foreach($notifications as $notification)
                                <div class="list-group-item list-group-item-action flex-column align-items-start mb-3 border-radius-sm shadow-sm p-3">
                                    <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                                        <h5 class="mb-1 text-primary">
                                            @if($notification->type === 'offer')
                                                🎉 {{ $notification->title }}
                                            @else
                                                📌 {{ $notification->title }}
                                            @endif
                                        </h5>
                                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1 text-dark" style="line-height: 1.6;">{{ $notification->message }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
