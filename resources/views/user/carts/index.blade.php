@extends('layouts.user')

@section('content')
<div class="container py-5" style="max-width:800px;">
  <h3 class="fw-semibold mb-4">ショッピングカート（{{ $carts->count() }}）</h3>

  @forelse($carts as $cart)
    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
      <!-- 商品画像 -->
      <div class="me-4" style="width:120px; height:120px;">
        <img src="{{ asset(optional($cart->item->images->first())->image ?? 'images/noimage.png') }}"
             class="img-fluid border rounded" style="object-fit:cover; width:100%; height:100%;">
      </div>

      <!-- 商品情報 -->
      <div class="flex-grow-1">
        <p class="fw-bold mb-1">{{ $cart->item->name }}</p>
        <p class="mb-1">¥{{ number_format($cart->item->sales_price) }}（税込）</p>

        @if($cart->option)
          <p>カラー：{{ $cart->option->color->name ?? '-' }}</p>
          <p>サイズ：{{ $cart->option->size->name ?? '-' }}</p>
        @endif

        <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="d-inline">
          @csrf
          @method('PATCH')
          数量：
          <input type="number" name="carts_quantity" value="{{ $cart->carts_quantity }}" min="1" style="width:60px;">
          <button type="submit" class="btn btn-link text-dark text-decoration-none">更新</button>
        </form>

        <form action="{{ route('cart.destroy', $cart->id) }}" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-link text-danger text-decoration-none">削除</button>
        </form>
      </div>
    </div>
  @empty
    <p class="text-center text-muted py-5">カートに商品がありません。</p>
  @endforelse

  @if($carts->count())
    <div class="text-center mt-4">
      <a href="{{ route('orders.confirm')}}" class="btn btn-dark px-5 py-2 me-3">購入に進む</a>
      <a href="{{ route('items.index') }}" class="btn btn-outline-secondary px-5 py-2">買い物に戻る</a>
    </div>
  @endif
</div>
@endsection