@extends('layouts.app')

@section('title', 'Upload Document')

@section('content')
@if(session('message'))
    <div class="alert alert-info">
        {{ session('message') }}
    </div>
@endif
<style>
    /* Custom CSS for the Upload Document section */
    .card {
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 30px;
    }

    table {
        width: 100%;
        margin-top: 20px;
    }

    th,
    td {
        padding: 15px;
        text-align: left;
    }

    .btn {
        margin-right: 10px;
    }
</style>

<div class="content-wrapper">

    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title font-weight-bold">Documents for Application SOEIBC0000{{ $application->id }} (Name:
                        {{ $application->user->name }})
                    </h4>

                    @if($documents->isEmpty())
                        <p>No documents uploaded for this user.</p>
                    @else

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Document Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($documents as $document)
                                        <tr>
                                            <td>{{ $document->filename }}</td>
                                            <td>
                                                <a href="{{ route('documents.view', $document->id) }}"
                                                    class="btn btn-sm btn-primary">View</a>
                                                <form action="{{ route('documents.delete', $document->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </td>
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