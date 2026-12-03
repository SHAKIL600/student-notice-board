@extends('layouts.app')

@php($editing = $category->exists)

@section('title', $editing ? 'Edit Category' : 'New Category')

@section('content')
<div class="login-box mx-auto">
    <h3 class="mb-3">{{ $editing ? 'Edit Category' : 'Create Category' }}</h3>
    <div class="panel p-4">
        <form method="POST" novalidate action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label" for="name">Category name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">{{ $editing ? 'Update' : 'Save' }}</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
