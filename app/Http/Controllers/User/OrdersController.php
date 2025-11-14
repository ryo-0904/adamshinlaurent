<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrdersStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
    public function confirm()
    {
        $user = Auth::user();
        $carts = Cart::with(['item', 'itemOption'])
            ->where('user_id', $user->id)
            ->get();

        $total = $carts->sum(fn($cart) => $cart->itemOption->price * $cart->carts_quantity);
        return view('user.orders.confirm', compact('user', 'carts', 'total'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $carts = Cart::with(['item', 'itemOption'])->where('user_id', $user->id)->get();

        $result = DB::transaction(function () use ($user, $carts, $request) {
            // 合計金額
            $total = $carts->sum(fn($cart) => $cart->item->sales_price * $cart->carts_quantity);
            $beforeTaxTotal = $carts->sum(fn($cart) => $cart->item->before_tax_price * $cart->carts_quantity);

            // 注文ステータス「新規」
            $status = OrdersStatus::where('name', '新規')->first();

            $order = Order::create([
                'user_id' => $user->id,
                'order_status_id' => $status->id ?? 1,
                'post_code' => $request->post_code,
                'order_address' => $request->order_address,
                'family_name' => $request->family_name,
                'first_name' => $request->first_name,
                'before_tax_purchase_price' => $beforeTaxTotal,
                'purchase_price' => $total,
            ]);
            
            /** @var \App\Models\Cart $cart */

            foreach ($carts as $cart) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'item_option_id' => $cart->item_option_id,
                    'order_quantity' => $cart->carts_quantity,
                    'before_tax_purchase_price' => $cart->item->before_tax_price,
                    'purchase_price' => $cart->item->sales_price,
                ]);
            }

            // カートクリア
            Cart::where('user_id', $user->id)->delete();

            // 戻り値として orderId と total を返す
            return [
                'orderId' => $order->id,
                'total' => $total,
            ];
        });
        // トランザクションの戻り値を受け取る
        $orderId = $result['orderId'];
        $total = $result['total'];

        // 購入完了画面へセッション経由で値を渡す
        return redirect()
            ->route('orders.complete')
            ->with([
                'order_id' => $orderId,
                'total' => $total,
                'family_name' => $request->family_name,
                'first_name' => $request->first_name,
                'order_address' => $request->order_address,
                'post_code' => $request->post_code,
            ]);
    }
    public function complete()
    {
        // セッションから情報を取得してビューへ渡す
        return view('user.orders.complete', [
            'orderId' => session('order_id'),
            'total' => session('total'),
            'family_name' => session('family_name'),
            'first_name' => session('first_name'),
            'order_address' => session('order_address'),
            'post_code' => session('post_code'),
        ]);
    }
}