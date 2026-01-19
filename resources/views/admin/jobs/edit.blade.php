@extends('layouts.app')

@section('title', 'Edit Job')

@section('content')
<h2>Edit Job</h2>

<form action="{{ route('admin.jobs.update', $job->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Job Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $job->title) }}" required>
    </div>

    <div class="mb-3">
        <label>Company</label>
        <input type="text" name="company" class="form-control" value="{{ old('company', $job->company) }}" required>
    </div>

    <div class="mb-3">
        <label>Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $job->location) }}" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required>{{ old('description', $job->description) }}</textarea>
    </div>

    <button class="btn btn-primary">Update Job</button>
    <a href="{{ route('admin.jobs') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
