@extends('layouts.app')

@section('title', 'Manage Notices')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Manage Notices</h3>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search title...">
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.notices.create') }}" class="btn btn-primary text-nowrap"><i class="bi bi-plus-lg me-1"></i>New Notice</a>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>#</th><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($notices as $notice)
                <tr>
                    <td>{{ $notice->id }}</td>
                    <td>{{ $notice->title }} @if($notice->attachment)<i class="bi bi-paperclip text-muted"></i>@endif</td>
                    <td>{{ $notice->category->name }}</td>
                    <td>@include('admin.partials.status', ['status' => $notice->status])</td>
                    <td class="text-nowrap">{{ ($notice->published_at ?? $notice->created_at)->format('d M Y') }}</td>
                    <td class="text-end text-nowrap">
                        @if ($notice->status === 'published')
                            <a href="{{ route('notices.show', $notice) }}" class="btn btn-sm btn-outline-secondary" target="_blank" title="View"><i class="bi bi-eye"></i></a>
                        @endif
                        <a href="{{ route('admin.notices.edit', $notice) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.notices.destroy', $notice) }}" class="d-inline" data-confirm="Are you sure you want to delete this notice?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No notices found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $notices->links('pagination::bootstrap-5') }}</div>
@endsection
