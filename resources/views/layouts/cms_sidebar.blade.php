<!-- CMS Sidebar -->
<nav id="cmsSidebar" class=" text-white vh-100 p-3 d-none d-lg-block" style="background-color: #726363ff; width: 200px;">
  <h5 class="text-center mb-4">管理者メニュー</h5>
  <ul class="nav flex-column">
    <li class="nav-item mb-2">
      <a href="{{ url('cms') }}" class="nav-link text-white">
        <i class="fa fa-home me-2"></i> ホーム
      </a>
    </li>
    <li class="nav-item mb-2">
      <a href="{{ url('cms/items') }}" class="nav-link text-white">
        <i class="fa fa-box me-2"></i> 商品管理
      </a>
    </li>
    <li class="nav-item mb-2">
      <a href="{{ url('cms/orders') }}" class="nav-link text-white">
        <i class="fa fa-shopping-cart me-2"></i> 購入管理
      </a>
    </li>
    <!-- <li class="nav-item mb-2">
      <a href="{{ url('cms/users') }}" class="nav-link text-white">
        <i class="fa fa-users me-2"></i> ユーザー管理
      </a>
    </li> -->
  </ul>
</nav>