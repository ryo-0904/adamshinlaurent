{{-- @extends('layouts.user')

@section('content')
<div class="flex justify-center">
  <div class="w-full max-w-md py-10">
    <h2 class="text-center text-2xl font-semibold mb-8">ログイン</h2>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
      @csrf

      <!-- Eメール -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Eメール*</label>
        <input name="email" type="email" class="mt-1 block w-full border border-gray-300 rounded-md p-2 focus:ring-black focus:border-black" required>
      </div>

      <!-- パスワード -->
      <div>
        <label class="block text-sm font-medium text-gray-700">パスワード*</label>
        <input name="password" type="password" class="mt-1 block w-full border border-gray-300 rounded-md p-2 focus:ring-black focus:border-black" required>
      </div>

      <div>
        <button type="submit" class="w-full bg-black text-white py-3 rounded-md hover:opacity-80 transition">
          サインインする
        </button>
      </div>
    </form>

    <div class="text-center mt-10 border-t pt-8">
      <h3 class="text-lg font-semibold mb-2">アカウントをお持ちでない方</h3>
      <p class="text-sm text-gray-600 mb-6">以下からアカウントを作成してください。</p>
      <a href="{{ route('register') }}" class="inline-block bg-black text-white px-6 py-3 rounded-md hover:opacity-80 transition">
        アカウントを作成する
      </a>
    </div>
  </div>
</div>
@endsection --}}

@extends('layouts.user')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="card shadow-sm p-4" style="max-width: 400px; width: 100%;">
    <h2 class="text-center mb-4">ログイン</h2>

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <!-- Eメール -->
      <div class="mb-3">
        <label for="email" class="form-label">Eメール*</label>
        <input id="email" name="email" type="email" class="form-control" required>
      </div>

      <!-- パスワード -->
      <div class="mb-4">
        <label for="password" class="form-label">パスワード*</label>
        <input id="password" name="password" type="password" class="form-control" required>
      </div>

      <!-- ボタン -->
      <div class="d-grid">
        <button type="submit" class="btn btn-dark btn-block py-2">
          サインインする
        </button>
      </div>
    </form>

    <div class="text-center mt-4 border-top pt-3">
      <h5 class="mb-2">アカウントをお持ちでない方</h5>
      <p class="text-muted mb-3">以下からアカウントを作成してください。</p>
      <a href="{{ route('register') }}" class="btn btn-outline-dark px-4 py-2">
        アカウントを作成する
      </a>
    </div>
  </div>
</div>
@endsection