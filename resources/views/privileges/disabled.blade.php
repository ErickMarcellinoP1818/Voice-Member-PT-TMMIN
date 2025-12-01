@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Role Privileges</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Role Privileges</li>
    </ol>

    <div class="alert alert-info">
        <h4 class="alert-heading">Feature Disabled</h4>
        <p>The role privileges functionality has been disabled by the administrator.</p>
        <hr>
        <p class="mb-0">Please contact the system administrator if you need access to this feature.</p>
    </div>
</div>
@endsection
