@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/articles.css') }}">

@section('content')
    <div class="article-management-container">
    <div class="page-header">
        <h3>Daftar Artikel</h3>
        <a href="{{ route('articles.create') }}" class="btn-add-article">➕ Tambah Artikel</a>
    </div>

    <div class="table-wrapper"> <!-- wrapper tambahan -->
        <table id="articles-table" class="table">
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
                    <td class="description-column" title="{{ strip_tags($article->content) }}">
                        {{ Str::limit(strip_tags($article->content), 50, '...') }}
                    </td>

                    <td>{{ $article->author->name }}</td>
                    <td>{{ $article->created_at->format('d-m-Y') }}</td>
                    <td>
                        <span class="status-badge {{ $article->status == 'active' ? 'status-active' : 'status-locked' }}">
                            {{ ucfirst($article->status) }}
                        </span>
                    </td>
                    <td>{!! $article->is_featured ? '<span>⭐</span>' : '-' !!}</td>
                    <td>
                        @if($article->thumbnail)
                            <img src="{{ asset('storage/' . $article->thumbnail) }}" class="article-thumb">
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($article->attachment)
                            <a href="{{ asset('storage/' . $article->attachment) }}" target="_blank">
                                {{ basename($article->attachment) }}
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td class="table-actions">
                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning" title="Edit">✏️</a>
                        <form action="{{ route('articles.toggleStatus', $article) }}" method="POST" style="display:inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-info" title="Toggle Status">
                                {{ $article->status == 'active' ? '🚫' : '✅' }}
                            </button>
                        </form>
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" title="Hapus">🗑️</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $articles->links() }}
</div>

@endsection