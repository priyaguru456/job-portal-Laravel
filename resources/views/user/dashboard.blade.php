@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2>Welcome, {{ auth()->user()->name }}</h2>

<h4 class="mt-4">Jobs You Applied For</h4>

@if($appliedJobs->isEmpty())
    <p>You have not applied to any jobs yet.</p>
@else
    <ul>
        @foreach($appliedJobs as $job)
            <li>{{ $job->title }} at {{ $job->company }} ({{ $job->location }})</li>
        @endforeach
    </ul>
@endif

<h4 class="mt-4">All Jobs</h4>
<ul>
    @foreach($allJobs as $job)
        <li>
            {{ $job->title }} at {{ $job->company }} ({{ $job->location }})
            @if(!$appliedJobs->contains($job))
                <form action="{{ route('job.apply', $job->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-primary">Apply</button>
                </form>
            @else
                <span class="badge bg-success">Applied</span>
            @endif
        </li>
    @endforeach
</ul>
@endsection
