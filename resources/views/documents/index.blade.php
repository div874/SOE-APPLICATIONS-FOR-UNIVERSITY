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
                    @if(!auth()->user()->is_admin)

                    <h4 class="card-title font-weight-bold">Upload Documents for Application</h4>

                    <!-- Instructions for Document Upload -->
                    <div class="alert alert-warning">
                        <h5 class="font-weight-bold">Please read the following document submission instructions
                            carefully:</h5>
                        <ul>
                            <li><strong>Passport:</strong> Provide both front and back copies of your passport.</li>
                            <li><strong>Academic Certificates:</strong> Upload your 10th and 12th Marksheets and
                                Certificates.</li>
                            <li><strong>Bachelor's Degree Marksheets:</strong> Upload all your Bachelor's degree
                                marksheets from Semester 1 to Semester 6.</li>
                            <li><strong>Statement of Purpose (SOP):</strong> Provide your SOP and include 2 Letters of
                                Recommendation (LORs).</li>
                        </ul>
                        <p><strong>Important:</strong> Please combine all the documents mentioned above into a single
                            PDF file and upload it below.</p>
                        <p><strong>Note:</strong> To scan documents and create a single PDF file, you can use the
                            CamScanner app or any other scanning tool of your choice.</p>
                    </div>



                    <form id="uploadForm" enctype="multipart/form-data" action="{{ route('documents.upload') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="documents">Upload Documents</label>
                            <input type="file" name="documents[]" id="documents" class="form-control" multiple required>
                            <br>
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </div>
                    </form>

                    <div id="fileAlert" class="alert alert-danger" style="display: none;">
                        <strong>Some files exceed the 10 MB limit:</strong>
                        <ul id="fileAlertList"></ul>
                    </div>

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <script>
                        document.getElementById('documents').addEventListener('change', function(event) {
                            const files = event.target.files; // Get the selected files
                            const maxFileSize = 10 * 1024 * 1024; // 10 MB in bytes
                            const alertBox = document.getElementById('fileAlert');
                            const alertList = document.getElementById('fileAlertList');

                            // Clear previous alert messages
                            alertList.innerHTML = '';
                            alertBox.style.display = 'none';

                            let oversizedFiles = []; // Track files exceeding 10 MB

                            // Iterate through files and check their sizes
                            for (let i = 0; i < files.length; i++) {
                                if (files[i].size > maxFileSize) {
                                    oversizedFiles.push(files[i].name);
                                }
                            }

                            // Display the alert if any oversized files are found
                            if (oversizedFiles.length > 0) {
                                oversizedFiles.forEach(function(fileName) {
                                    const listItem = document.createElement('li');
                                    listItem.textContent = fileName;
                                    alertList.appendChild(listItem);
                                });

                                alertBox.style.display = 'block'; // Show the alert box
                                event.target.value = ''; // Clear the file input
                            }
                        });
                    </script>



                    <hr>
                    @endif
                    <h5>Uploaded Documents</h5>
                    <!-- Documents Table -->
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
                                        <!-- View Document Button -->
                                        <a href="{{ route('documents.view', $document->id) }}" target="_blank"
                                            class="btn btn-info btn-sm">View</a>

                                        <!-- Delete Document Form -->
                                        <form action="{{ route('documents.delete', $document->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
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

@endsection