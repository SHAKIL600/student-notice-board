@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="panel p-5 text-center my-4">
    <div class="display-1 fw-bold text-primary">404</div>
    <h3 class="mb-2">Page Not Found</h3>
    <p class="text-muted mb-4">The page or notice you are looking for does not exist, or it has not been published yet.</p>
    <a href="{{ route('home') }}" class="btn btn-primary"><i class="bi bi-house me-1"></i>Back to Notice Board</a>
</div>
@endsection
