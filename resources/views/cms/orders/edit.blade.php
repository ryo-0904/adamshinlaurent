@extends('layouts.cms')

@section('content')
<div class="container mt-4">
  <h2>購入ステータス編集</h2>

  <form action="{{ route('cms.orders.update', $order->id) }}" method="POST">
    @csrf
    @method('PUT')
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- 注文ID --}}
    <div class="mb-3">
      <label class="form-label">注文ID</label>
      <input type="text" class="form-control" value="{{ $order->id }}" disabled>
    </div>

    {{-- ユーザー情報 --}}
    <div class="mb-3">
      <label class="form-label">ユーザーID</label>
      <input type="text" class="form-control" value="{{ $order->user_id }}" disabled>
    </div>

    <div class="mb-3">
      <label class="form-label">ユーザー名</label>
      <input type="text" class="form-control" value="{{ $order->user->family_name ?? '' }} {{ $order->user->first_name ?? '' }}" disabled>
    </div>

    {{-- 購入商品 --}}
    <div class="mb-3">
      <label class="form-label">購入商品</label>
      @foreach($order->details as $detail)
        <input 
          type="text" 
          class="form-control mb-2" 
          value="{{ 
            ($detail->itemOption->item->name ?? '商品名不明') .
            '（カラー：' . ($detail->itemOption->color->name ?? '-') .
            '／サイズ：' . ($detail->itemOption->size->name ?? '-') . '）'
          }}" 
          disabled
        >
      @endforeach
    </div>

    {{-- 合計金額 --}}
    <div class="mb-3">
      <label class="form-label">合計金額（税込）</label>
      <input type="text" class="form-control" value="¥{{ number_format($order->purchase_price) }}" disabled>
    </div>

    {{-- 編集可能フィールド --}}
    <div class="mb-3">
      <label class="form-label">郵便番号</label>
      <input type="text" name="post_code" class="form-control" value="{{ old('post_code', $order->post_code) }}">
    </div>

    <div class="mb-3">
      <label class="form-label">配送住所</label>
      <input type="text" name="order_address" class="form-control" value="{{ old('order_address', $order->order_address) }}">
    </div>

    {{-- 配送名義（姓・名別） --}}
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">配送名義（姓）</label>
        <input type="text" name="family_name" class="form-control" value="{{ old('family_name', $order->family_name) }}">
      </div>
      <div class="col-md-6">
        <label class="form-label">配送名義（名）</label>
        <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $order->first_name) }}">
      </div>
    </div>

    {{-- メモ --}}
    <div class="mb-3">
      <label class="form-label">メモ</label>
      <textarea name="memo" class="form-control" rows="3">{{ old('memo', $order->memo) }}</textarea>
    </div>

    {{-- ステータス選択 --}}
    <div class="mb-3">
      <label class="form-label">ステータス</label>
      <select name="order_status_id" class="form-select">
        @foreach($statuses as $id => $name)
          <option value="{{ $id }}" {{ $order->order_status_id == $id ? 'selected' : '' }}>
            {{ $name }}
          </option>
        @endforeach
      </select>
    </div>

    {{-- ボタン --}}
    <button type="submit" class="btn btn-success">更新</button>
    <a href="{{ route('cms.orders.index') }}" class="btn btn-secondary">戻る</a>
  </form>
</div>
@endsection