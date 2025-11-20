<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactsController extends Controller
{
    public function show()
    {
        return view('user.contact.index');
    }

    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'family_name' => 'required|string|max:50',
            'first_name'  => 'required|string|max:50',
            'email'       => 'required|email',
            'phone'       => 'required|string|max:20',
            'message'     => 'required|string|max:2000',
            'image'       => 'nullable|image|max:2048',
        ]);

        // 画像があれば一時保存
        $tmpImagePath = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // storage/app/public/tmp に保存
            $tmpImagePath = $file->store('tmp', 'public');

            // hidden で渡すために配列へ追加
            $validated['tmp_image'] = $tmpImagePath;
        }

        return view('user.contact.confirm', [
            'inputs' => $validated
        ]);
    }

    public function send(Request $request)
    {
        // すべての入力値を取得
        $inputs = $request->except('_token');

        // 画像パス
        $tmpImage = $inputs['tmp_image'] ?? null;

        $toEmail = 'test.r.goto@gmail.com'; // ← メール宛先変更してね

        // 画像添付の実体ファイルパス
        $attachmentPath = $tmpImage ? storage_path('app/public/' . $tmpImage) : null;

        // メール送信
        Mail::send('emails.contact', [
            'data' => $inputs,
            'user_id' => auth()->id()
        ], function ($message) use ($inputs, $attachmentPath, $toEmail) {
            $message->to($toEmail)
                ->subject('【お問い合わせ】' . $inputs['family_name'] . ' ' . $inputs['first_name'] . '様');

            if ($attachmentPath && file_exists($attachmentPath)) {
                $message->attach($attachmentPath);
            }
        });

        // 送信後、一時画像を削除
        if ($tmpImage && file_exists(storage_path('app/public/' . $tmpImage))) {
            unlink(storage_path('app/public/' . $tmpImage));
        }

        return view('user.contact.send');
    }
}
