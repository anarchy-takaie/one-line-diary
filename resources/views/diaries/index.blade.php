@extends('layouts.app')
@section('title', '日記一覧')
@section('content')
<a href="{{ route('diaries.create') }}" class="btn btn-primary mb-3">日記投稿</a>
    @forelse ($diaries as $diary)
        <div class="card mb-3">
            <div class="card-body">
                <p class="text-muted small mb-1">{{ $diary->created_at->format('Y/m/d H:i') }}</p>
                <p class="mb-2">{{ $diary->body }}</p>
                <a href="{{ route('diaries.edit', $diary) }}" class="btn btn-outline-secondary btn-sm">編集</a>
            </div>
        </div>
    @empty
        <p>まだ日記がありません。</p>
    @endforelse
    {{ $diaries->links('pagination::bootstrap-5') }}
@endsection
