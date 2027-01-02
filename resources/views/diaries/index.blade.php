@extends('layouts.app')
@section('title', '日記一覧')
@section('content')
    @forelse ($diaries as $diary)
        <div class="card mb-3">
            <div class="card-body">
                <p class="text-muted small mb-1">{{ $diary->created_at->format('Y/m/d H:i') }}</p>
                <p class="mb-0">{{ $diary->body }}</p>
            </div>
        </div>
    @empty
        <p>まだ日記がありません。</p>
    @endforelse
    {{ $diaries->links('pagination::bootstrap-5') }}
@endsection
