@extends('layouts.cms')

@section('content')
<div class="container">

    <h2 class="mb-4">
        <i class="fa fa-home me-2"></i> ホーム画面
    </h2>

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <i class="fa fa-box me-2"></i> 商品管理
            </div>
            <a href="{{ url('cms/items') }}" class="text-secondary">
                <i class="fa fa-angle-right"></i>
            </a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <i class="fa fa-shopping-cart me-2"></i> 購入管理
            </div>
            <a href="{{ url('cms/orders') }}" class="text-secondary">
                <i class="fa fa-angle-right"></i>
            </a>
        </div>
    </div>

</div>
@endsection