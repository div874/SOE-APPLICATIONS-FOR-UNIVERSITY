@extends('layouts.app')

@section('title', 'Applications')

@section('content')
@if(session('message'))
    <div class="alert alert-info">
        {{ session('message') }}
    </div>
@else

    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title font-weight-bold">Applications</h4>
                        
                        <!-- Search Bar -->
                        <div class="mb-3">
                            <input type="text" class="form-control" id="search-bar" placeholder="Search applications by keyword...">
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Application No.</th>
                                        <th>Applicant Details</th>
                                        <th>Course</th>
                                        <th>Application Status</th>
                                    </tr>
                                </thead>
                                <tbody id="applications-table-body">
                                    @foreach($applications as $application)
                                    <tr>
                                        <td>
                                            <span class="font-weight-bold">SOEIBC0000{{ $application->id }}</span>
                                        </td>

                                        <td>
                                            <h4 class="p-1"> {{ $application->user->name }}
                                                <a href="{{ route('loan.show', $application->id) }}" target="_blank"
                                                    class="btn btn-danger btn-sm">View Form </a>
                                                @if(!auth()->user()->is_admin)
                                                    <a href="{{ route('documents.index') }}"
                                                        class="btn btn-warning btn-sm">Documents</a>
                                                @endif

                                                @if(auth()->user()->is_admin)
                                                    <a href="{{ route('documents.admin.user', $application->id) }}" class="btn btn-warning btn-sm">
                                                        Documents
                                                    </a>
                                                @endif
                                            </h4>
                                            <div class="text-muted p-1">Email: {{ $application->email }}</div>
                                            <div class="text-muted p-1">Call: {{ $application->mobile }}</div>
                                        </td>

                                        <td>{{ $application->course }}
                                            <hr>
                                            <div class="text-muted p-1">Applied On:
                                                {{ $application->created_at->format('d-m-Y h:i A') }}</div>
                                        </td>

                                        <td>
                                            @php
                                                $badgeClass = '';
                                                switch ($application->status) {
                                                    case 'Approved':
                                                        $badgeClass = 'success';
                                                        break;
                                                    case 'Rejected':
                                                        $badgeClass = 'danger';
                                                        break;
                                                    case 'In Negotiation':
                                                        $badgeClass = 'warning';
                                                        break;
                                                    case 'Completed - Closed by Provider':
                                                        $badgeClass = 'info';
                                                        break;
                                                    case 'Application Withdrawn by Student':
                                                        $badgeClass = 'secondary';
                                                        break;
                                                    default:
                                                        $badgeClass = 'primary';
                                                }
                                            @endphp
                                            <span class="badge badge-{{ $badgeClass }}" data-toggle="tooltip"
                                                data-placement="top" title="{{ $application->status }}">
                                                {{ $application->status }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Functionality -->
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
@endif

@endsection
