@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
<div class="panel p-5 text-center my-4">
    <div class="display-1 fw-bold text-primary">500</div>
    <h3 class="mb-2">Server Error</h3>
    <p class="text-muted mb-4">Something went wrong on our side. Please try again later.</p>
    <a href="{{ route('home') }}" class="btn btn-primary"><i class="bi bi-house me-1"></i>Back to Notice Board</a>
</div>
@endsection
