<nav class="navbar navbar-light bg-white shadow-sm fixed-top">
  <div class="container position-relative d-flex align-items-center justify-content-between">

    <!-- ▼ PC左メニュー -->
    <ul class="navbar-nav d-none d-lg-flex flex-row">
      <li class="nav-item mx-2"><a class="nav-link" href="/items">アイテム</a></li>
      <li class="nav-item mx-2"><a class="nav-link" href="#">ウィメンズ</a></li>
      <li class="nav-item mx-2"><a class="nav-link" href="#">メンズ</a></li>
    </ul>

    <!-- ▼ PC用ロゴ（通常中央配置） -->
    <a class="navbar-brand d-none d-lg-block brand-pc" href="/">
      <img src="{{ asset('images/logo_name.png') }}" class="img-fluid logo-img">
    </a>

    <!-- ▼ PC右メニュー -->
    <ul class="navbar-nav d-none d-lg-flex flex-row align-items-center">
      <li class="nav-item mx-2"><a class="nav-link" href="{{ url('abouts') }}">about</a></li>
      <li class="nav-item mx-2"><a class="nav-link" href="{{ route('contacts.show') }}">問い合わせ</a></li>

      @guest
      <li class="nav-item mx-2"><a class="nav-link" href="{{ route('login') }}">サインイン</a></li>
      @endguest

      @auth
      <li class="nav-item mx-2">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn btn-link nav-link" type="submit">ログアウト</button>
        </form>
      </li>
      @endauth

      <!-- PC検索 -->
      <li class="nav-item mx-2">
        <form>
          <div class="input-group">
            <input type="text" class="form-control form-control-sm" placeholder="検索">
            <button class="btn btn-outline-dark btn-sm"><i class="fa fa-search"></i></button>
          </div>
        </form>
      </li>

      <li class="nav-item mx-2">
        <a class="nav-link" href="{{ url('cart') }}"><i class="fa fa-shopping-bag fa-lg"></i></a>
      </li>
    </ul>

    <!-- ▼ SP用ロゴ（絶対中央） -->
    <a class="navbar-brand d-lg-none position-absolute brand-sp" href="/">
        <img src="{{ asset('images/logo_name.png') }}" class="img-fluid logo-img">
    </a>

    <!-- ▼ ハンバーガー（SPのみ） -->
    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#spMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>

  <!-- ▼ SPメニュー（collapse 全部ここ） -->
  <div class="collapse d-lg-none" id="spMenu">

    <ul class="navbar-nav mt-3">

      <!-- SP検索 -->
      <li class="nav-item mx-2">
        <form>
          <div class="input-group">
            <input type="text" class="form-control form-control-sm" placeholder="検索">
            <button class="btn btn-outline-dark btn-sm"><i class="fa fa-search"></i></button>
          </div>
        </form>
      </li>

      <!-- 左 -->
      <li class="nav-item mx-2 mt-3"><a class="nav-link" href="/items">アイテム</a></li>
      <li class="nav-item mx-2"><a class="nav-link" href="#">ウィメンズ</a></li>
      <li class="nav-item mx-2"><a class="nav-link" href="#">メンズ</a></li>

      <!-- 右 -->
      <li class="nav-item mx-2 mt-3"><a class="nav-link" href="{{ url('abouts') }}">about</a></li>
      <li class="nav-item mx-2"><a class="nav-link" href="{{ route('contacts.show') }}">問い合わせ</a></li>

      @guest
      <li class="nav-item mx-2"><a class="nav-link" href="{{ route('login') }}">サインイン</a></li>
      @endguest

      @auth
      <li class="nav-item mx-2">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn btn-link nav-link">ログアウト</button>
        </form>
      </li>
      @endauth

      <li class="nav-item mx-2"><a class="nav-link" href="{{ url('cart') }}"><i class="fa fa-shopping-bag fa-lg"></i></a></li>

    </ul>

  </div>
</nav>
