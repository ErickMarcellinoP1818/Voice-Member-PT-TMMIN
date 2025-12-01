@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Welcome to Voice Member System</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Home</li>
    </ol>

    @if(Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
        <!-- Admin users see the full dashboard -->
        @include('dashboard')
    @else
        <!-- Regular users get redirected to voice progress -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user me-1"></i>
                        Welcome, {{ Auth::user()->name }}!
                    </div>
                    <div class="card-body">
                        <p>Welcome to the Voice Member System. Here you can manage your voice submissions and track their progress.</p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-primary text-white mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="text-white-50 small">Your Submissions</div>
                                                <div class="h4">{{ Auth::user()->voices()->count() }}</div>
                                            </div>
                                            <div class="fa-3x opacity-25">
                                                <i class="fas fa-comment-alt"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="{{ route('voice.index') }}">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card bg-success text-white mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="text-white-50 small">Completed</div>
                                                <div class="h4">{{ Auth::user()->voices()->where('progress', 4)->count() }}</div>
                                            </div>
                                            <div class="fa-3x opacity-25">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="{{ route('voice.create') }}">Add New Voice</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Submissions -->
                        @php
                            $recentVoices = Auth::user()->voices()->with('category')->orderBy('created_at', 'desc')->take(5)->get();
                        @endphp

                        @if($recentVoices->count() > 0)
                        <div class="card mt-4">
                            <div class="card-header">
                                <i class="fas fa-clock me-1"></i>
                                Your Recent Submissions
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Category</th>
                                                <th>Issue</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($recentVoices as $voice)
                                            <tr>
                                                <td>{{ $voice->formatted_created_at }}</td>
                                                <td>{{ $voice->category->name ?? 'N/A' }}</td>
                                                <td>{{ Str::limit($voice->issue, 50) }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $voice->status_color }}">
                                                        {{ $voice->status }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
