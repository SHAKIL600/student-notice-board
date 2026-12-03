@extends('layouts.app')

@section('title', 'Access Denied')

@section('content')
<div class="panel p-5 text-center my-4">
    <div class="display-1 fw-bold text-primary">403</div>
    <h3 class="mb-2">Access Denied</h3>
    <p class="text-muted mb-4">You do not have permission to view this page.</p>
    <a href="{{ route('home') }}" class="btn btn-primary"><i class="bi bi-house me-1"></i>Back to Notice Board</a>
</div>
@endsection
