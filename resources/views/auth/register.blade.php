@extends('layouts.app')

@section('content')
<div class="container" style="max-width:600px;">
  <h2 class="text-center mb-4">アカウントを作成</h2>
  <p class="text-center text-muted mb-4">
    より迅速なチェックアウト体験をお楽しみいただき、すべての個人情報を専用アカウントで管理してください。
  </p>

  <form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
      <label class="form-label">Eメール*</label>
      <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
    </div>

    <div class="mb-3">
      <label class="form-label">パスワード*</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">パスワード（確認）*</label>
      <input type="password" name="password_confirmation" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">性別*</label>
      <select name="gender" class="form-select" required>
        <option value="">選択してください</option>
        <option value="male">男性</option>
        <option value="female">女性</option>
        <option value="unisex">ユニセックス</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">名*</label>
      <input type="text" name="first_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">姓*</label>
      <input type="text" name="last_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">生年月日*</label>
      <input type="date" name="birth_date" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">国/地域*</label>
      <input type="text" name="country" class="form-control" value="日本" required>
    </div>

    <div class="form-check mb-3">
      <input class="form-check