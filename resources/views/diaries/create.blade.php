@extends('layouts.app')
@section('title', '日記投稿')
@section('content')
    <form method="POST" action="{{ route('diaries.store') }}">
        @csrf
        <div class="mb-3">
            <label for="body" class="form-label">日記（140文字以内）</label>
            <input type="text" id="body" name="body" value="{{ old('body') }}" class="form-control @error('body') is-invalid @enderror" maxlength="140" required autofocus>
            @error('body')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">投稿</button>
        <a href="{{ route('diaries.index') }}" class="btn btn-outline-secondary">戻る</a>
    </form>
@endsection
