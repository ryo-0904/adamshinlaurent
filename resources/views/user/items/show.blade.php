@extends('layouts.user')

@section('content')
<div class="container py-5">
  <div class="row g-5">

    {{-- 左：大きめサムネイルを縦積み --}}
    <div class="col-lg-7">
      @php $images = ($item->images ?? collect())->sortBy('display_order'); @endphp

      @forelse($images as $image)
        <div class="mb-4">
          <img
            src="{{ asset($image->image ?? 'images/SampleImage_01.png') }}"
            alt="{{ $image->image_alt ?? $item->name }}"
            class="w-100 bg-light"
            style="aspect-ratio:1/1;object-fit:cover;">
        </div>
      @empty
        {{-- 画像が無い場合のプレースホルダ --}}
        <div class="mb-4">
          <div class="w-100 bg-light d-flex justify-content-center align-items-center"
               style="aspect-ratio:1/1;">
            <i class="fa fa-picture-o fa-3x text-secondary"></i>
          </div>
        </div>
      @endforelse
    </div>

    {{-- 右：情報・選択欄 --}}
    <div class="col-lg-5">
      <h4 class="mb-1">{{ $item->name }}</h4>
      <p class="text-muted mb-4">{{ $item->formatted_sales_price }}</p>

      <form action="#" method="post">
        @csrf

        {{-- カラー --}}
        <div class="mb-3">
          <label class="form-label">カラー</label>
          <select name="color_id" class="form-select">
            @forelse(($colors ?? []) as $color)
              <option value="{{ $color->id }}">{{ $color->name }}</option>
            @empty
              <option value="">選択してください</option>
            @endforelse
          </select>
        </div>

        {{-- サイズ + サイズガイド --}}
        <div class="d-flex justify-content-between align-items-center mb-1">
          <label class="form-label mb-0">サイズ</label>
          <a href="#" class="small text-decoration-none">サイズガイド</a>
        </div>
        <div class="mb-3">
          <select name="size_id" class="form-select">
            @forelse(($sizes ?? []) as $size)
              <option value="{{ $size->id }}">{{ $size->name }}</option>
            @empty
              <option value="">選択してください</option>
            @endforelse
          </select>
        </div>

        {{-- アイテム詳細（読み取り専用） --}}
        <div class="mb-4">
          <label class="form-label">アイテム詳細</label>
          <textarea class="form-control" rows="6" readonly>{{ $item->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">購入する</button>
      </form>

      {{-- 下部リンク --}}
      <ul class="list-unstyled mt-4 small">
        <li class="mb-2"><a href="#" class="text-decoration-none">お近くのストアの検索</a></li>
        <li class="mb-2"><a href="#" class="text-decoration-none">配送と返品</a></li>
        <li class="mb-2"><a href="#" class="text-decoration-none">カスタマーサービス</a></li>
      </ul>
    </div>

  </div>
</div>
@endsection