<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title') | 1行日記</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        @auth
        <header class="bg-white border-bottom">
            <div class="container d-flex justify-content-between align-items-center py-2" style="max-width: 600px;">
                <a href="{{ route('diaries.index') }}" class="text-dark text-decoration-none">1行日記</a>
                <div class="d-flex align-items-center">
                    <span class="me-3">{{ auth()->user()->name }}さん</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">ログアウト</button>
                    </form>
                </div>
            </div>
        </header>
        @endauth
        <main class="container py-5" style="max-width: 600px;">
            <h1 class="h4 mb-4">@yield('title')</h1>
            @yield('content')
        </main>
    </body>
</html>