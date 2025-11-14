<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrdersStatus;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    // 一覧表示
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10); // デフォルト10件

        $orders = Order::with(['user', 'status'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return view('cms.orders.index', compact('orders', 'perPage'));
    }

    public function edit($id)
    {
        $order = Order::with([
            'user',
            'details.itemOption.item',
            'status'
        ])->findOrFail($id);

        $statuses = OrdersStatus::where('is_valid', 1)
            ->orderBy('id')
            ->pluck('name', 'id');

        return view('cms.orders.edit', compact('order', 'statuses'));
    }

    // 更新処理
    public function update(Request $request, $id)
    {
        $request->validate([
            'post_code' => 'nullable|string|max:10',
            'order_address' => 'nullable|string|max:255',
            'family_name' => 'nullable|string|max:50',
            'first_name' => 'nullable|string|max:50',
            'memo' => 'nullable|string|max:500',
            'order_status_id' => 'required|exists:orders_statuses,id',
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'post_code' => $request->post_code,
            'order_address' => $request->order_address,
            'family_name' => $request->family_name,
            'first_name' => $request->first_name,
            'memo' => $request->memo,
            'order_status_id' => $request->order_status_id,
        ]);

        return redirect()
            ->route('cms.orders.index')
            ->with('success', '注文情報を更新しました。');
    }
}