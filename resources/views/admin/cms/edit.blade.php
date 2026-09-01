@extends('layouts.app')

@section('title', 'Edit CMS Page')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-10 mx-auto grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit CMS Page: {{ $cm->title }}</h4>
                    <form class="forms-sample" method="POST" action="{{ route('admin.cms.update', $cm->id) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label>Page Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $cm->title) }}" required>
                            @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label>Content</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" name="content" rows="10">{{ old('content', $cm->content) }}</textarea>
                            @error('content') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-check form-check-flat form-check-primary">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="is_published" value="1" {{ old('is_published', $cm->is_published) ? 'checked' : '' }}>
                                Published
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary-btcs mr-2 mt-3">Update Page</button>
                        <a href="{{ route('admin.cms.index') }}" class="btn btn-light mt-3">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
