@extends('layouts.app')

    <link rel="stylesheet" href="{{ asset('css/articles.css') }}">

@section('content')
    <div class="article-management-container">
        <div class="page-header">
            <h3>Daftar Artikel</h3>
            <a href="{{ route('articles.create') }}" class="btn-add-article">➕ Tambah Artikel</a>
        </div>

        <table class="table article-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Pembuat</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Thumbnail</th>
                    <th>Lampiran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $article)
                    <tr>
                        <td class="title-column">{{ $article->title }}</td>
                        <td>{{ $article->category ?? '-' }}</td>
                        <td class="description-column">{!! strip_tags($article->content) !!}</td>
                        <td>{{ $article->author->name }}</td>
                        <td>{{ $article->created_at->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge {{ $article->status == 'active' ? 'badge-active' : 'badge-inactive' }}">
                                {{ ucfirst($article->status) }}
                            </span>
                        </td>
                        <td>{!! $article->is_featured ? '<span class="featured-star">⭐</span>' : '-' !!}</td>
                        <td>
                            @if($article->thumbnail)
                                <img src="{{ asset('storage/' . $article->thumbnail) }}" class="article-thumb">
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($article->attachment)
                                <a href="{{ asset('storage/' . $article->attachment) }}" class="file-link" target="_blank">
                                    {{ basename($article->attachment) }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="table-actions">
                            <!-- Edit -->
                            <a href="{{ route('articles.edit', $article) }}" class="action-btn action-edit"
                                title="Edit Artikel">✏️</a>

                            <!-- Toggle Status -->
                            <form action="{{ route('articles.toggleStatus', $article) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="action-btn {{ $article->status == 'active' ? 'action-disable' : 'action-enable' }}"
                                    title="{{ $article->status == 'active' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    {{ $article->status == 'active' ? '🚫' : '✅' }}
                                </button>
                            </form>

                            <!-- Toggle Featured -->
                            <form action="{{ route('articles.toggleFeatured', $article) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="action-btn {{ $article->is_featured ? 'action-unfeature' : 'action-feature' }}"
                                    title="{{ $article->is_featured ? 'Hapus Featured' : 'Sematkan Featured' }}">
                                    ⭐
                                </button>
                            </form>

                            <!-- Delete -->
                            <form action="{{ route('articles.destroy', $article) }}" method="POST"
                                onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn action-delete" title="Hapus">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $articles->links() }}
    </div>
@endsection