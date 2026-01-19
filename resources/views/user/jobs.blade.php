@extends('layouts.app')

@section('title', 'Jobs')

@section('content')
<h2 class="mb-4">Available Jobs</h2>

@if($jobs->count() > 0)
    <div class="row">
        @foreach($jobs as $job)
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $job->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $job->company }} - {{ $job->location }}</h6>
                        <p class="card-text">{{ $job->description }}</p>

                        @auth
                            <form action="{{ route('job.apply', $job->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-primary btn-sm">Apply</button>
                            </form>
                        @else
                            <p><a href="{{ route('user.login') }}">Login to apply</a></p>
                        @endauth
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <p>No jobs available at the moment.</p>
@endif
@endsection
