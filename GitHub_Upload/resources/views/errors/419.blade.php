@extends('layouts.app')

@section('title', 'Page Expired')

@section('content')
<div class="panel p-5 text-center my-4">
    <div class="display-1 fw-bold text-primary">419</div>
    <h3 class="mb-2">Page Expired</h3>
    <p class="text-muted mb-4">Your session has expired. Please go back, refresh the page and try again.</p>
    <a href="{{ route('home') }}" class="btn btn-primary"><i class="bi bi-house me-1"></i>Back to Notice Board</a>
</div>
@endsection
