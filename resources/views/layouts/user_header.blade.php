<!-- navigation -->
<nav class="navbar navbar-expand-xl navbar-light bg-white shadow-sm fixed-top">
  <div class="container d-flex justify-content-between align-items-center">

    <!-- ヘッダー左 -->
    <ul class="navbar-nav flex-row">
      <li class="nav-item mx-2">
        <a class="nav-link " href="/items">アイテム</a>
      </li>
      <li class="nav-item mx-2">
        <a class="nav-link" href="#">ウィメンズ</a>
      </li>
      <li class="nav-item mx-2">
        <a class="nav-link" href="#">メンズ</a>
      </li>
    </ul>

    <!-- ヘッダー中央 -->
    <a class="navbar-brand" href="/">
        <img src="{{ asset('images/logo_name.png') }}" alt="{{config('app.name')}}" class="img-fluid logo-img">
    </a>

    <!-- ヘッダー右 -->
    <ul class="navbar-nav flex-row align-items-center">
      <li class="nav-item mx-2">
        <a class="nav-link" href="{{ url('abouts') }}">about</a>
      </li>
      <li class="nav-item mx-2">
        {{--<a class="nav-link" href="#">ストアを探す</a>--}}
        <a class="nav-link" href="#">ストアを探さない</a>
      </li>

      {{-- 未ログイン時 --}}
      @guest
        <li class="nav-item mx-2">
          <a class="nav-link" href="{{ route('login') }}">サインイン</a>
        </li>
      @endguest

      {{-- ログイン時 --}}
      @auth
        <li class="nav-item mx-2">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link nav-link" style="padding: 0; border: none; background: none;">
              ログアウト
            </button>
          </form>
        </li>
      @endauth
      
      <li class="nav-item mx-2">
        <form class="form-inline">
          <div class="input-group">
            <input type="text" class="form-control form-control-sm" placeholder="検索">
            <div class="input-group-append">
              <button class="btn btn-outline-dark btn-sm" type="submit">
                <i class="fa fa-search"></i>
              </button>
            </div>
          </div>
        </form>
      </li>
      <li class="nav-item mx-2">
        <a class="nav-link" href="{{ url('cart') }}"><i class="fa fa-shopping-bag fa-lg"></i></a>
      </li>
    </ul>

  </div>
</nav>