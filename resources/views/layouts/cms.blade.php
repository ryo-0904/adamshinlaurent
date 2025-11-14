<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CMS管理画面 | {{ config('app.name') }}</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/cms.css') }}">
</head>

<body class="bg-light">

  {{-- ヘッダー --}}
  @include('layouts.cms_header')

  <div class="cms-wrapper">
    {{-- サイドバー --}}
    @include('layouts.cms_sidebar')

    {{-- メインコンテンツ --}}
    <main class="flex-fill p-4">
      @yield('content')
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // スマホ時にサイドバーをトグル（開閉）
    document.getElementById('sidebarToggle').addEventListener('click', function() {
      document.getElementById('cmsSidebar').classList.toggle('d-none');
    });
  </script>

</body>
</html>