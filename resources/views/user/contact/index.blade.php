@extends('layouts.user')

@section('content')
<div class="container py-5" style="max-width:600px;">
  <h2 class="text-center mb-4 fw-semibold">お問い合わせ</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('contacts.confirm') }}" enctype="multipart/form-data">
    @csrf

    <!-- 姓 -->
    <div class="mb-3">
      <label class="form-label fw-semibold">姓 <span class="text-danger">*</span></label>
      <input type="text" name="family_name" class="form-control" value="{{ old('family_name') }}" required>
    </div>

    <!-- 名 -->
    <div class="mb-3">
      <label class="form-label fw-semibold">名 <span class="text-danger">*</span></label>
      <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
    </div>

    <!-- メールアドレス -->
    <div class="mb-3">
      <label class="form-label fw-semibold">メールアドレス <span class="text-danger">*</span></label>
      <input type="email" name="email" class="form-control" value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" required>
    </div>

    <!-- 電話番号 -->
    <div class="mb-3">
      <label class="form-label fw-semibold">電話番号 <span class="text-danger">*</span></label>
      <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="090-0000-0000" required>
    </div>

    <!-- お問い合わせ内容 -->
    <div class="mb-3">
      <label class="form-label fw-semibold">お問い合わせ内容 <span class="text-danger">*</span></label>
      <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
    </div>

    <!-- 画像添付 -->
    <div class="mb-4">
      <label class="form-label fw-semibold">画像 添付</label>
      <input type="file" name="image" class="form-control">
    </div>

    <!-- 同意チェック -->
    <div class="form-check mb-4">
      <input class="form-check-input" type="checkbox" required id="agree">
      <label class="form-check-label small text-muted" for="agree">
        利用規約とプライバシーポリシーに同意します。
      </label>
    </div>

    <!-- ログイン中ならユーザーID送信 -->
    @auth
      <input type="hidden" name="user_id" value="{{ Auth::id() }}">
    @endauth

    <!-- 送信ボタン -->
    <div class="text-center">
      <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold" style="max-width:300px;">
        送信する
      </button>
    </div>
  </form>
</div>
@endsection
