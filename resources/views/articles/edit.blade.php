@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/articles-form.css') }}">
@endpush

@section('content')
    <div class="form-container">
        <h3>Edit Artikel</h3>

        <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required>
            </div>

            <!-- Konten -->
            <div class="form-group">
                <label>Konten</label>
                <textarea name="content" rows="7" required>{{ old('content', $article->content) }}</textarea>
            </div>

            <!-- Kategori -->
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" value="{{ old('category', $article->category) }}">
            </div>

            <!-- Lampiran -->
            <div class="form-group">
                <label>Lampiran</label>
                <input type="file" name="attachment" class="form-control">
                @if($article->attachment)
                    <a href="{{ asset('storage/' . $article->attachment) }}" target="_blank" class="attachment-link">Download
                        lampiran</a>
                @endif
            </div>

            <!-- Status & Featured -->
            <div class="form-group grid-2">
                <div>
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ old('status', $article->status) == 'active' ? 'selected' : '' }}>Active
                        </option>
                        <option value="inactive" {{ old('status', $article->status) == 'inactive' ? 'selected' : '' }}>
                            Inactive</option>
                    </select>
                </div>

                <div class="form-check">
                    <input type="checkbox" name="is_featured" class="form-check-input" {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}>
                    <label class="form-check-label">Disematkan (Featured)</label>
                </div>
            </div>

            <!-- Thumbnail -->
            <div class="form-group">
                <label>Thumbnail</label>
                <input type="file" name="thumbnail">
                @if($article->thumbnail)
                    <img src="{{ asset('storage/' . $article->thumbnail) }}" class="img-preview">
                @endif
            </div>

            <button class="btn-submit">Simpan</button>
        </form>
    </div>
@endsection