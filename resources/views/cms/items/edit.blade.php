@extends('layouts.cms')

@section('content')
<div class="container-fluid py-4">

  <!-- ページタイトル -->
  <div class="d-flex align-items-center mb-4">
    <i class="fa fa-lock fa-lg me-2 text-secondary"></i>
    <h2 class="mb-0">{{ isset($item) ? '商品編集画面' : '商品登録画面' }}</h2>
  </div>
@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
  <!-- 入力フォーム -->
  <form method="POST" action="{{ isset($item) ? route('cms.items.update', $item->id) : route('cms.items.store') }}" enctype="multipart/form-data">
    @csrf
    @if(isset($item))
      @method('PUT')
    @endif

    <div class="card p-4 shadow-sm">
      <div class="row mb-3">
        <label class="col-md-2 col-form-label">商品名 <span class="text-danger">*</span></label>
        <div class="col-md-10">
          <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}" class="form-control" required>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-md-2 col-form-label">カテゴリ</label>
        <div class="col-md-10">
          <select name="category_id" class="form-select">
            <option value="">選択してください</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" {{ old('category_id', $item->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-md-2 col-form-label">性別</label>
        <div class="col-md-10">
          <select name="item_sex" class="form-select">
            <option value="">選択してください</option>
            <option value="mens" {{ old('item_sex', $item->item_sex ?? '') == 'mens' ? 'selected' : '' }}>メンズ</option>
            <option value="womens" {{ old('item_sex', $item->item_sex ?? '') == 'womens' ? 'selected' : '' }}>ウィメンズ</option>
            <option value="unisex" {{ old('item_sex', $item->item_sex ?? '') == 'unisex' ? 'selected' : '' }}>ユニセックス</option>
          </select>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-md-2 col-form-label">販売価格（税込）</label>
        <div class="col-md-10">
          <input type="number" name="sales_price" value="{{ old('sales_price', $item->sales_price ?? '') }}" class="form-control">
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-md-2 col-form-label">税抜価格</label>
        <div class="col-md-10">
          <input type="number" name="before_tax_price" value="{{ old('before_tax_price', $item->before_tax_price ?? '') }}" class="form-control">
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-md-2 col-form-label">公開開始日</label>
        <div class="col-md-10">
          <input type="date" name="published_date" value="{{ old('published_date', $item->published_date ?? '') }}" class="form-control">
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-md-2 col-form-label">公開終了日</label>
        <div class="col-md-10">
          <input type="date" name="display_end_date" value="{{ old('display_end_date', $item->display_end_date ?? '') }}" class="form-control">
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-md-2 col-form-label">公開状態</label>
        <div class="col-md-10">
          <select name="is_displayable" class="form-select">
            <option value="1" {{ old('is_displayable', $item->is_displayable ?? 1) == 1 ? 'selected' : '' }}>公開</option>
            <option value="0" {{ old('is_displayable', $item->is_displayable ?? 1) == 0 ? 'selected' : '' }}>非公開</option>
          </select>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-md-2 col-form-label">商品説明</label>
        <div class="col-md-10">
          <textarea name="description" class="form-control" rows="3">{{ old('description', $item->description ?? '') }}</textarea>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-md-2 col-form-label">商品画像</label>
        <div class="col-md-10 d-flex flex-wrap align-items-center gap-3">

          {{-- アップ済み画像のプレビュー表示 --}}
          @if(!empty($item) && $item->images && $item->images->count())
            @foreach($item->images as $image)
              <div class="position-relative">
                <img src="{{ asset($image->image) }}" alt="{{ $image->image_alt }}" class="border rounded" 
                    style="width:150px; height:150px; object-fit:cover;">
                {{-- 削除ボタン（任意） --}}
                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0"
                        style="transform: translate(30%, -30%);"
                        onclick="confirm('削除しますか？') ? this.closest('div').remove() : ''">
                  ×
                </button>
              </div>
            @endforeach
          @else
            {{-- 画像が1枚も登録されていない場合 --}}
            <div class="border d-flex justify-content-center align-items-center bg-light" 
                style="width:150px; height:150px;">
              <i class="fa fa-picture-o fa-3x text-muted"></i>
            </div>
          @endif

          {{-- 画像追加ボタン --}}
          <div>
            <label class="btn btn-outline-secondary">
              <i class="fa fa-plus"></i>
              <input type="file" name="images[]" multiple hidden onchange="previewImages(event)">
            </label>
          </div>

        </div>
      </div>

      {{-- 即時プレビュー用のJS --}}
      <script>
      function previewImages(event) {
        const container = event.target.closest('.col-md-10');
        Array.from(event.target.files).forEach(file => {
          const reader = new FileReader();
          reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'border rounded';
            img.style = 'width:150px; height:150px; object-fit:cover; margin-right:10px;';
            container.insertBefore(img, container.querySelector('div:last-child'));
          };
          reader.readAsDataURL(file);
        });
      }
      </script>


      <div class="row mb-3">
        <label class="col-md-2 col-form-label">メモ</label>
        <div class="col-md-10">
          <textarea name="memo" class="form-control" rows="2">{{ old('memo', $item->memo ?? '') }}</textarea>
        </div>
      </div>

      <div class="text-center mt-4">
        <button type="submit" class="btn btn-primary px-4">{{ isset($item) ? '更新する' : '登録する' }}</button>
        <a href="{{ route('cms.items.index') }}" class="btn btn-secondary px-4 ms-2">一覧に戻る</a>
      </div>
    </div>
  </form>
</div>
@endsection