@extends('layouts.user')

@section('content')
<div class="container py-5" style="max-width:600px;">

    <h2 class="text-center mb-4 fw-semibold">お問い合わせを送信しました</h2>

    <div class="alert alert-success text-center py-4">
        <p class="mb-2 fw-bold">お問い合わせありがとうございます。</p>
        <p class="mb-0">担当者より追ってご連絡いたします。</p>
    </div>

    <div class="text-center mt-4">
        <a href="/" class="btn btn-dark px-4 py-2">トップページへ戻る</a>
    </div>

</div>
@endsection