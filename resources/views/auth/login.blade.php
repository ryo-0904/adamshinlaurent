@extends('layouts.user')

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
@endsection