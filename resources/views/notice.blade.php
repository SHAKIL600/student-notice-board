@extends('layouts.app')

@section('title', $notice->title)

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Notices</a></li>
        <li class="breadcrumb-item"><a href="{{ route('home', ['category' => $notice->category->slug]) }}">{{ $notice->category->name }}</a></li>
        <li class="breadcrumb-item active">Notice</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <article class="panel p-4">
            <span class="badge badge-cat mb-2">{{ $notice->category->name }}</span>
            <h2 class="mb-2">{{ $notice->title }}</h2>
            <div class="text-muted small mb-4">
                <i class="bi bi-calendar3 me-1"></i>Published {{ $notice->published_at?->format('d F Y, h:i A') }}
                &middot; <i class="bi bi-person me-1"></i>{{ $notice->user->name }}
            </div>
            <div class="notice-body">{{ $notice->body }}</div>

            @if ($notice->attachment)
                <hr>
                <h6><i class="bi bi-paperclip me-1"></i>Attachment</h6>
                @if ($notice->isImage())
                    <img src="{{ $notice->attachmentUrl() }}" alt="Attachment" class="img-fluid rounded border mb-2">
                @endif
                <a href="{{ $notice->attachmentUrl() }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-download me-1"></i>Open / Download attachment
                </a>
            @endif
        </article>
        <a href="{{ route('home') }}" class="btn btn-link mt-3 px-0"><i class="bi bi-arrow-left me-1"></i>Back to all notices</a>
    </div>

    <div class="col-lg-4">
        <div class="panel p-3">
            <h6 class="text-uppercase text-muted small fw-bold mb-3">More in {{ $notice->category->name }}</h6>
            @forelse ($related as $item)
                <div class="mb-3">
                    <a href="{{ route('notices.show', $item) }}" class="fw-semibold text-decoration-none">{{ $item->title }}</a>
                    <div class="small text-muted">{{ $item->published_at?->format('d M Y') }}</div>
                </div>
            @empty
                <p class="text-muted small mb-0">No other notices in this category.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
