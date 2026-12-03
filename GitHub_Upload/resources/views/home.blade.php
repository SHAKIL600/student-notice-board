@extends('layouts.app')

@section('title', 'Latest Notices')

@section('hero')
<section class="hero">
    <div class="container">
        <h1 class="mb-1">Student Notice Board</h1>
        <p class="lead mb-4 opacity-75">Exam routines, holidays, results and events, all in one place.</p>
        <form method="GET" action="{{ route('home') }}" class="row g-2">
            @if ($activeCategory)
                <input type="hidden" name="category" value="{{ $activeCategory }}">
            @endif
            <div class="col-md-9">
                <input type="text" name="q" value="{{ $search }}" class="form-control form-control-lg" placeholder="Search notices by keyword...">
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-light btn-lg" type="submit"><i class="bi bi-search me-1"></i>Search</button>
            </div>
        </form>
    </div>
</section>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="panel p-3">
            <h6 class="text-uppercase text-muted small fw-bold mb-3">Categories</h6>
            <div class="list-group cat-list">
                <a href="{{ route('home', array_filter(['q' => $search])) }}" class="list-group-item list-group-item-action d-flex justify-content-between {{ $activeCategory === '' ? 'active' : '' }}">
                    All notices
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('home', array_filter(['category' => $category->slug, 'q' => $search])) }}"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $activeCategory === $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                        <span class="badge rounded-pill {{ $activeCategory === $category->slug ? 'bg-light text-primary' : 'bg-secondary-subtle text-secondary' }}">{{ $category->notices_count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">
                @if ($search !== '' || $activeCategory !== '')
                    Search results
                    <small class="text-muted fs-6">({{ $notices->total() }} found)</small>
                @else
                    Latest Notices
                @endif
            </h4>
            @if ($search !== '' || $activeCategory !== '')
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-circle me-1"></i>Clear filters</a>
            @endif
        </div>

        @forelse ($notices as $notice)
            @if ($loop->first)<div class="row g-3">@endif
                <div class="col-md-6">@include('partials.notice-card', ['notice' => $notice])</div>
            @if ($loop->last)</div>@endif
        @empty
            <div class="panel p-5 text-center text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2 mb-0">No notices found.</p>
            </div>
        @endforelse

        <div class="mt-4">{{ $notices->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
