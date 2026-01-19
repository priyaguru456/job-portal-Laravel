@extends('layouts.app')

@section('title', 'Manage Jobs')

@section('content')
<h2>Jobs Management</h2>

<a href="{{ route('admin.jobs.create') }}" class="btn btn-success mb-3">Create New Job</a>

@if($jobs->count() > 0)
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jobs as $job)
                <tr>
                    <td>{{ $job->title }}</td>
                    <td>{{ $job->company }}</td>
                    <td>{{ $job->location }}</td>
                    <td>
                        <a href="{{ route('admin.jobs.edit', $job->id) }}" class="btn btn-sm btn-primary">Edit</a>

                        <form action="{{ route('admin.jobs.delete', $job->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No jobs found.</p>
@endif
@endsection
