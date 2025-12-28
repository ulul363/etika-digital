@extends('layouts.app')

@section('content')

    <link rel="stylesheet" href="/css/forum.css">

    <div class="forum-container">
        <h2>Report List</h2>

        <table class="forum-table mt-3">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Reported By</th>
                    <th>Reason</th>
                    <th>Date</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($reports as $report)
                    <tr>
                        <td>
                            @if($report->thread_id)
                                Thread #{{ $report->thread_id }}
                            @else
                                Comment #{{ $report->comment_id }}
                            @endif
                        </td>

                        <td>{{ $report->reporter->name }}</td>

                        <td>{{ $report->reason }}</td>

                        <td>{{ $report->created_at->format('d M Y H:i') }}</td>

                        <td>
                            <form action="{{ route('admin.report.delete', $report->id) }}" method="POST"
                                onsubmit="return confirm('Hapus laporan ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn-comment" style="background:#ef4444">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $reports->links() }}

    </div>

@endsection