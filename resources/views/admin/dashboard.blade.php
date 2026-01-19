@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h2>Welcome, Admin!</h2>
<p class="mb-4">Manage jobs and view applications from here.</p>

<a href="{{ route('admin.jobs') }}" class="btn btn-primary">View Jobs</a>
<a href="{{ route('admin.logout') }}" class="btn btn-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    Logout
</a>

<form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
    @csrf
</form>
@endsection
