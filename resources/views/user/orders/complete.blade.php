@extends('layouts.user')

@section('content')
<div class="container text-center mt-5 pt-5">
  <h4 class="mb-4">ご購入ありがとうございました！</h4>

  <p>購入番号：{{ $orderId ?? '不明' }}</p>
  <p>合計金額：{{ number_format($total ?? 0) }}円（税込）</p>

  <div class="mt-4 text-start mx-auto" style="max-width: 400px;">
    <p class="fw-bold">お届け先</p>
    <p>〒{{ $post_code }}</p>
    <p>{{ $order_address }}</p>
    <p>{{ $family_name }} {{ $first_name }} 様</p>
  </div>

  <div class="mt-4">
    <a href="{{ route('items.index') }}" class="btn btn-outline-primary">アイテム一覧へ戻る</a>
  </div>
</div>
@endsection
