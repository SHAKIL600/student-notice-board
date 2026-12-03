@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Dashboard</h3>
    <a href="{{ route('admin.notices.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Notice</a>
</div>

<div class="row g-3 mb-4">
    @foreach ([['Total Notices', $stats['total'], 'bi-journal-text', 's1'], ['Published', $stats['published'], 'bi-check2-circle', 's2'], ['Drafts', $stats['drafts'], 'bi-pencil-square', 's3'], ['Categories', $stats['categories'], 'bi-tags', 's4']] as [$label, $value, $icon, $bg])
        <div class="col-6 col-lg-3">
            <div class="card stat-card bg-{{ $bg }}">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-uppercase opacity-75">{{ $label }}</div>
                        <div class="fs-2 fw-bold">{{ $value }}</div>
                    </div>
                    <i class="bi {{ $icon }}"></i>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recent Notices</h6>
                <a href="{{ route('admin.notices.index') }}" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Title</th><th>Category</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($recent as $notice)
                        <tr>
                            <td><a href="{{ route('admin.notices.edit', $notice) }}" class="text-decoration-none">{{ $notice->title }}</a></td>
                            <td>{{ $notice->category->name }}</td>
                            <td>@include('admin.partials.status', ['status' => $notice->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">No notices yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel p-3">
            <h6>Notices by Category</h6>
            @foreach ($byCategory as $cat)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $cat->name }}</span><span class="badge bg-secondary-subtle text-secondary">{{ $cat->notices_count }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
