@extends('layouts.app')

@section('title', 'Too Many Attempts')

@section('content')
<div class="panel p-5 text-center my-4">
    <div class="display-1 fw-bold text-primary">429</div>
    <h3 class="mb-2">Too Many Attempts</h3>
    <p class="text-muted mb-4">Too many requests. Please wait a minute and try again.</p>
    <a href="{{ route('home') }}" class="btn btn-primary"><i class="bi bi-house me-1"></i>Back to Notice Board</a>
</div>
@endsection
