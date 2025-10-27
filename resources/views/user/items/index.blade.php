@extends('layouts.user')

@section('content')
<div class="container py-5">

    <!-- 見出し -->
    <h2 class="text-center mb-4">アイテム一覧</h2>

    <!-- 絞り込み・並び替え -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <form method="GET" action="{{ url('items') }}" class="d-flex justify-content-start mb-4">
                <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">すべてのカテゴリ</option>
                    <option value="1" {{ request('category') == 1 ? 'selected' : '' }}>トップス</option>
                    <option value="2" {{ request('category') == 2 ? 'selected' : '' }}>ボトムス</option>
                    <option value="3" {{ request('category') == 3 ? 'selected' : '' }}>アクセサリー</option>
                </select>
            </form>
        </div>
        <div>
            <form method="GET" action="{{ url('items') }}" class="d-flex justify-content-end mb-4">
                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">アイテムの表示順</option>
                    <option value="new" {{ request('sort') == 'new' ? 'selected' : '' }}>新着順</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>価格の安い順</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>価格の高い順</option>
                </select>
            </form>
        </div>
    </div>

    <!-- 商品一覧 -->
    <div class="row">
        @forelse ($items as $item)
            <div class="col-md-4 col-sm-6 mb-5">
                <div class="card border-0 text-center">
                    <a href="{{ url('items/' . $item->id) }}" class="text-decoration-none text-dark">
                        @php
                            // 最初の画像を取得（存在しない場合はnull）
                            $image = $item->images->sortBy('display_order')->first();
                        @endphp

                        @if ($image)
                            <img src="{{ asset($image->image) }}" 
                                alt="{{ $image->image_alt ?? $item->name }}"
                                class="card-img-top bg-light"
                                style="aspect-ratio: 1 / 1; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex justify-content-center align-items-center" style="aspect-ratio: 1 / 1;">
                                <i class="fa fa-picture-o fa-3x text-secondary"></i>
                            </div>
                        @endif

                        <div class="card-body">
                            <p class="mb-1">{{ $item->name }}</p>
                            <p class="text-muted">{{ $item->formatted_sales_price }}</p>
                        </div>
                    </a>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">現在表示可能な商品はありません。</p>
        @endforelse
    </div>

</div>
@endsection