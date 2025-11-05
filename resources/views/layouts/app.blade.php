<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'AdamShinLaurent') }}</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
  {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>
<body class="bg-light text-dark">

  {{-- 共通ヘッダー --}}
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/">AdamShinLaurent</a>
      <div>
        <a href="{{ route('items.index') }}" class="nav-link d-inline-block">アイテム</a>
        <a href="#" class="nav-link d-inline-block">ウィメンズ</a>
        <a href="#" class="nav-link d-inline-block">メンズ</a>
      </div>
      <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="text-sm text-gray-700 hover:text-black">
              ログアウト
          </button>
      </form>
      <div>
        @auth
          <a href="{{ url('/mypage') }}" class="btn btn-outline-dark btn-sm">マイページ</a>
        @else
          <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm me-2">サインイン</a>
          <a href="{{ route('register') }}" class="btn btn-dark btn-sm">登録</a>
        @endauth
      </div>
    </div>
  </nav>

  {{-- メイン --}}
  <main class="py-5">
    @yield('content')
  </main>

  {{-- フッター --}}
  <footer class="text-center text-muted py-4 small">
    © {{ date('Y') }} AdamShinLaurent
  </footer>
</body>
</html>
