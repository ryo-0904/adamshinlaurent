<?php

namespace App\Http\Controllers\Api\User;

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
        
        return response()->json([
            'status' => 'success',
            'data' => [
                'user' => $user,
                'carts' => $carts,
                'total' => $total,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // 送付先情報をバリデーション（必要なら厳密化）
        $validated = $request->validate([
            'post_code' => 'required|string|max:10',
            'order_address' => 'required|string|max:255',
            'family_name' => 'required|string|max:50',
            'first_name' => 'required|string|max:50',
        ]);


        $carts = Cart::with(['item', 'itemOption'])->where('user_id', $user->id)->get();

        if ($carts->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'カートが空です。',
            ], 422);
        }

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
                'order' => $order,
                'total' => $total,
            ];
        });
        /** @var \App\Models\Order $order */
        $order = $result['order'];
        $total = $result['total'];

        // 購入完了画面へセッション経由で値を渡す
        return response()->json([
            'status' => 'success',
            'message' => '注文が完了しました。',
            'data' => [
                'order_id' => $order->id,
                'total' => $total,
                'family_name' => $order->family_name,
                'first_name' => $order->first_name,
                'order_address' => $order->order_address,
                'post_code' => $order->post_code,
            ],
        ], 201);
    }
    public function show(Order $order)
    {
        // 他人の注文を見れないように（最低限）
        if ($order->user_id !== Auth::id()) {
            return response()->json([
                'status' => 'error',
                'message' => '権限がありません。',
            ], 403);
        }

        $order->load(['details.itemOption.item', 'status']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'order' => $order,
            ],
        ]);
    }
}