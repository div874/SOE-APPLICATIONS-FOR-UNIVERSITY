@extends('layouts.app')

@section('title', 'Edit University')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-8 mx-auto grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit University</h4>
                    <form class="forms-sample" method="POST" action="{{ route('admin.universities.update', $university->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label>University Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $university->name) }}" required>
                            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label>Email Domain (Optional)</label>
                            <input type="text" class="form-control @error('email_domain') is-invalid @enderror" name="email_domain" value="{{ old('email_domain', $university->email_domain) }}" placeholder="@university.edu">
                            @error('email_domain') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" name="address" rows="3">{{ old('address', $university->address) }}</textarea>
                            @error('address') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="text" class="form-control @error('contact_number') is-invalid @enderror" name="contact_number" value="{{ old('contact_number', $university->contact_number) }}">
                            @error('contact_number') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status">
                                <option value="active" {{ old('status', $university->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $university->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary-btcs mr-2">Update University</button>
                        <a href="{{ route('admin.universities.index') }}" class="btn btn-light">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
