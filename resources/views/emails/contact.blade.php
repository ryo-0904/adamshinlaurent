<p>以下の内容でお問い合わせが届きました。</p>

<p><strong>お名前：</strong> {{ $data['family_name'] }} {{ $data['first_name'] }}</p>
<p><strong>メールアドレス：</strong> {{ $data['email'] }}</p>
<p><strong>電話番号：</strong> {{ $data['phone'] }}</p>

@if (!empty($user_id))
<p><strong>ユーザーID：</strong> {{ $user_id }}</p>
@endif

<p><strong>お問い合わせ内容：</strong></p>
<p>{!! nl2br(e($data['message'])) !!}</p>