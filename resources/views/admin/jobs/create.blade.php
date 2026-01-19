@extends('layouts.app')

@section('title', 'Create Job')

@section('content')
<h2>Create New Job</h2>

<form action="{{ route('admin.jobs.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Job Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Company</label>
        <input type="text" name="company" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Location</label>
        <input type="text" name="location" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>

    <button class="btn btn-success">Create Job</button>
</form>
@endsection
