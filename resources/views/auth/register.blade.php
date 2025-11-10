@extends('layouts.user')

@section('content')
<div class="container py-5" style="max-width:600px;">
  <!-- タイトル -->
  <h2 class="text-center mb-3 fw-semibold">アカウント作成</h2>

  @if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

  <p class="text-center text-muted mb-5">
    より迅速なチェックアウト体験をお楽しみいただき、すべての個人情報を専用アカウントで管理してください。
  </p>

  <form method="POST" action="{{ route('register') }}" class="mx-auto" style="max-width: 450px;">
    @csrf

    <!-- Eメール -->
    <div class="mb-4">
      <label class="form-label fw-semibold">Eメール <span class="text-danger">*</span></label>
      <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
    </div>

    <!-- パスワード -->
    <div class="mb-4">
      <label class="form-label fw-semibold">パスワード <span class="text-danger">*</span></label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <!-- パスワード確認 -->
    <div class="mb-4">
      <label class="form-label fw-semibold">パスワード（確認） <span class="text-danger">*</span></label>
      <input type="password" name="password_confirmation" class="form-control" required>
    </div>

    <!-- 性別 -->
    <div class="mb-4">
      <label class="form-label fw-semibold">性別 <span class="text-danger">*</span></label>
      <select name="sex" class="form-select" required>
        <option value="">選択してください</option>
        <option value="male">男性</option>
        <option value="female">女性</option>
        <option value="unisex">ユニセックス</option>
      </select>
    </div>

    <!-- 名前 -->
    <div class="row mb-4">
      <div class="col">
        <label class="form-label fw-semibold">名 <span class="text-danger">*</span></label>
        <input type="text" name="first_name" class="form-control" required>
      </div>
      <div class="col">
        <label class="form-label fw-semibold">姓 <span class="text-danger">*</span></label>
        <input type="text" name="family_name" class="form-control" required>
      </div>
    </div>

    <!-- 生年月日 -->
    <div class="mb-4">
      <label class="form-label fw-semibold">生年月日 <span class="text-danger">*</span></label>
      <input type="date" name="date_of_birth" class="form-control" required>
    </div>

    <!-- 国 -->
    <div class="mb-4">
      <label class="form-label fw-semibold">国/地域 <span class="text-danger">*</span></label>
      <input type="text" name="country" class="form-control" value="日本" required>
    </div>

    <!-- 同意チェック -->
    <div class="form-check mb-4">
      <input class="form-check-input" type="checkbox" required id="agree">
      <label class="form-check-label small text-muted" for="agree">
        利用規約とプライバシーポリシーに同意します。
      </label>
    </div>

    <!-- 登録ボタン -->
    <div class="text-center">
      <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold" style="max-width: 300px;">
        登録する
      </button>
    </div>
  </form>

  <!-- アカウント案内 -->
  <div class="text-center mt-5 pt-4 border-top">
    <h5 class="fw-semibold mb-2">すでにアカウントをお持ちですか？</h5>
    <p class="text-muted mb-4">
      ログインページからサインインして、マイページをご利用ください。
    </p>
    <a href="{{ route('login') }}" class="btn btn-outline-dark px-4 py-2">
      ログインする
    </a>
  </div>
</div>
@endsection