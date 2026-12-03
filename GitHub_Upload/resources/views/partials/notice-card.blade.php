<div class="card notice-card h-100">
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <a href="{{ route('home', ['category' => $notice->category->slug]) }}" class="badge badge-cat text-decoration-none">{{ $notice->category->name }}</a>
            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $notice->published_at?->format('d M Y') }}</small>
        </div>
        <h5 class="card-title"><a href="{{ route('notices.show', $notice) }}">{{ $notice->title }}</a></h5>
        <p class="card-text text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit(strip_tags($notice->body), 120) }}</p>
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('notices.show', $notice) }}" class="btn btn-sm btn-outline-primary">Read more <i class="bi bi-arrow-right"></i></a>
            @if ($notice->attachment)
                <span class="text-muted small"><i class="bi bi-paperclip"></i> Attachment</span>
            @endif
        </div>
    </div>
</div>
