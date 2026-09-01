@extends('layouts.app')

@section('title', 'Add CMS Page')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-10 mx-auto grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add New CMS Page</h4>
                    <form class="forms-sample" method="POST" action="{{ route('admin.cms.store') }}">
                        @csrf
                        
                        <div class="form-group">
                            <label>Page Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}" required>
                            @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label>Content</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" name="content" rows="10">{{ old('content') }}</textarea>
                            @error('content') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-check form-check-flat form-check-primary">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                                Publish immediately
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary-btcs mr-2 mt-3">Create Page</button>
                        <a href="{{ route('admin.cms.index') }}" class="btn btn-light mt-3">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
