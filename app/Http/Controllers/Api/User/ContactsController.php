<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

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
            $tmpImagePath = $request->file('image')->store('tmp', 'public');

        }

        return response()->json([
            'status' => 'success',
            'message' => '確認OK',
            'data' => [
                'inputs' => $validated,
                'tmp_image' => $tmpImagePath, // 次のsendで使う
            ],
        ]);
    }

    public function send(Request $request)
    {

        $validated = $request->validate([
            'family_name' => 'required|string|max:50',
            'first_name'  => 'required|string|max:50',
            'email'       => 'required|email',
            'phone'       => 'required|string|max:20',
            'message'     => 'required|string|max:2000',
            'tmp_image'   => 'nullable|string', // confirmの戻り
        ]);
        
        
        $toEmail = 'test.r.goto@gmail.com';
        
        // 画像パス
        $tmpImage = $inputs['tmp_image'] ?? null;

        // 画像添付の実体ファイルパス
        $attachmentPath = null;
        if ($tmpImage && Storage::disk('public')->exists($tmpImage)) {
            $attachmentPath = Storage::disk('public')->path($tmpImage);
        }

        // メール送信
        Mail::send('emails.contact', [
            'data' => $validated,
            'user_id' => auth()->id()
        ], function ($message) use ($validated, $attachmentPath, $toEmail) {
            $message->to($toEmail)
                ->subject('【お問い合わせ】' . $validated['family_name'] . ' ' . $validated['first_name'] . '様');

            if ($attachmentPath && file_exists($attachmentPath)) {
                $message->attach($attachmentPath);
            }
        });

        // 送信後、一時画像を削除
        if ($tmpImage && Storage::disk('public')->exists($tmpImage)) {
            Storage::disk('public')->delete($tmpImage);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'お問い合わせを送信しました。',
        ]);
    }
}
