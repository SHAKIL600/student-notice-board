@extends('layouts.app')

@php($editing = $notice->exists)

@section('title', $editing ? 'Edit Notice' : 'New Notice')

@section('content')
<div class="admin-wrap mx-auto">
    <h3 class="mb-3">{{ $editing ? 'Edit Notice' : 'Create Notice' }}</h3>
    <div class="panel p-4">
        <form method="POST" enctype="multipart/form-data" novalidate
              action="{{ $editing ? route('admin.notices.update', $notice) : route('admin.notices.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label" for="title">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $notice->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="category_id">Category</label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Select category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $notice->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="published" @selected(old('status', $notice->status) === 'published')>Published</option>
                        <option value="draft" @selected(old('status', $notice->status) === 'draft')>Draft</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="body">Notice Details</label>
                <textarea id="body" name="body" rows="9" class="form-control @error('body') is-invalid @enderror" required>{{ old('body', $notice->body) }}</textarea>
                @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="attachment">Attachment <span class="text-muted">(optional, PDF / JPG / PNG, max 5 MB)</span></label>
                <input type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="form-control @error('attachment') is-invalid @enderror">
                @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if ($editing && $notice->attachment)
                    <div class="form-text">
                        Current file: <a href="{{ $notice->attachmentUrl() }}" target="_blank">{{ $notice->attachment }}</a>
                    </div>
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" name="remove_attachment" value="1" id="remove_attachment">
                        <label class="form-check-label" for="remove_attachment">Remove current attachment</label>
                    </div>
                @endif
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>{{ $editing ? 'Update Notice' : 'Save Notice' }}</button>
                <a href="{{ route('admin.notices.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
