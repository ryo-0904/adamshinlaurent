@extends('layouts.user')

@section('content')
<div class="container mt-5 pt-5">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
    @endif

  <h4 class="mb-4">ご購入内容</h4>

  @php $total = 0; @endphp

  @foreach($carts as $cart)
    @php
      // 小計 = 購入価格（税込） × 数量 
      $price = $cart->item->sales_price ?? 0;
      $subtotal = $price * $cart->carts_quantity;
      $total += $subtotal;
    @endphp

    <div class="d-flex align-items-center mb-3 border-bottom pb-3">
      <img src="{{ asset(optional($cart->item->images->first())->image ?? 'images/noimage.png') }}" alt="" width="120" height="120" class="me-3">
      <div class="flex-grow-1">
        <p class="mb-1 fw-bold">{{ $cart->item->name }}</p>
        <p class="mb-1">カラー：{{ $cart->itemOption->color->name ?? '-' }}</p>
        <p class="mb-1">サイズ：{{ $cart->itemOption->size->name ?? '-' }}</p>
        <p class="mb-1">数量：{{ $cart->carts_quantity }}</p>
        <p class="mb-1">単価：{{ number_format($price) }}円（税込）</p>
        <p class="mb-0 fw-semibold text-end">小計：{{ number_format($subtotal) }}円（税込）</p>
      </div>
    </div>
  @endforeach

  <div class="text-end mt-4">
    <h5>合計金額：<span class="text-danger">{{ number_format($total) }}円（税込）</span></h5>
  </div>

  <hr class="my-4">

  <form action="{{ route('orders.store') }}" method="POST">
    @csrf
    <h5 class="mb-3">お届け先</h5>
    <div class="mb-3">
      <label class="form-label">郵便番号*</label>
      <input type="text" name="post_code" class="form-control" required value="{{ old('post_code', $user->post_code ?? '') }}">
    </div>
    <div class="mb-3">
      <label class="form-label">住所*</label>
      <input type="text" name="order_address" class="form-control" required value="{{ old('order_address', $user->address ?? '') }}">
    </div>
    <div class="row mb-3">
      <div class="col">
        <label class="form-label">姓*</label>
        <input type="text" name="family_name" class="form-control" required value="{{ old('family_name', $user->family_name) }}">
      </div>
      <div class="col">
        <label class="form-label">名*</label>
        <input type="text" name="first_name" class="form-control" required value="{{ old('first_name', $user->first_name) }}">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">電話番号*</label>
      <input type="text" name="phone_number" class="form-control" required value="{{ old('phone_number') }}">
    </div>

    <hr class="my-4">
    <h5 class="mb-3">お支払い方法</h5>
    <div class="form-check mb-3">
      <input class="form-check-input" type="radio" name="payment_method" value="cod" checked>
      <label class="form-check-label">代金引換</label>
    </div>

    <div class="d-flex justify-content-center gap-3">
      <a href="{{ route('cart.index') }}" class="btn btn-secondary">カートに戻る</a>
      <button type="submit" class="btn btn-primary">購入を確定する</button>
    </div>
  </form>
</div>
@endsection