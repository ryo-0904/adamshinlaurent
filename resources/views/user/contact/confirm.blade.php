@extends('layouts.user')

@section('content')
<div class="container py-5" style="max-width:600px;">

  <h2 class="text-center mb-4 fw-semibold">入力内容の確認</h2>

  <form method="POST" action="{{ route('contacts.send') }}">
    @csrf

    <!-- 表示部分 -->
    <div class="mb-3">
      <label class="form-label fw-semibold">姓</label>
      <p class="form-control bg-light">{{ $inputs['family_name'] }}</p>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">名</label>
      <p class="form-control bg-light">{{ $inputs['first_name'] }}</p>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">メールアドレス</label>
      <p class="form-control bg-light">{{ $inputs['email'] }}</p>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">電話番号</label>
      <p class="form-control bg-light">{{ $inputs['phone'] }}</p>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">お問い合わせ内容</label>
      <p class="form-control bg-light" style="white-space:pre-wrap;">{{ $inputs['message'] }}</p>
    </div>

    @if(!empty($inputs['tmp_image']))
        <div class="mb-3">
            <label class="form-label fw-semibold">添付画像</label><br>
            <img src="{{ asset('storage/' . $inputs['tmp_image']) }}" alt="添付画像" class="img-fluid rounded">
        </div>
    @endif

    <!-- hiddenで送る -->
    @foreach($inputs as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach

    <div class="d-flex justify-content-between mt-4">
      <button type="button" onclick="history.back()" class="btn btn-outline-secondary px-4">修正する</button>
      <button type="submit" class="btn btn-dark px-4">送信する</button>
    </div>

  </form>

</div>
@endsection