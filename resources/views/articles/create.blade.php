@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/articles-form.css') }}">
@endpush

@section('content')
    <div class="form-container">
        <h3>Tambah Artikel</h3>

        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Judul -->
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
            </div>

            <!-- Konten -->
            <div class="form-group">
                <label>Konten</label>
                <textarea name="content" rows="7" required>{{ old('content') }}</textarea>
            </div>

            <!-- Kategori -->
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="category" value="{{ old('category') }}">
            </div>

            <!-- Lampiran PDF -->
            <div class="form-group">
                <label>Upload PDF (Artikel)</label>
                <input type="file" name="pdf_file" class="form-control">
            </div>

            <!-- Status & Featured -->
            <div class="form-group grid-2">
                <div>
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="form-check">
                    <input type="checkbox" name="is_featured" class="form-check-input" {{ old('is_featured') ? 'checked' : '' }}>
                    <label class="form-check-label">Disematkan (Featured)</label>
                </div>
            </div>

            <!-- Thumbnail -->
            <div class="form-group">
                <label>Thumbnail</label>
                <input type="file" name="thumbnail">
            </div>

            <button class="btn-submit">Simpan</button>
        </form>
    </div>
@endsection