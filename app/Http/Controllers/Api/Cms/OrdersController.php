<?php

namespace App\Http\Controllers\Api\Cms;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrdersStatus;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    // 一覧表示
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $orders = Order::with(['user', 'status'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $orders, // paginatorごと返す（meta/links含む）
        ]);
    }

    public function show($id)
    {
        $order = Order::with([
            'user',
            'details.itemOption.item',
            'status'
        ])->findOrFail($id);

        $statuses = OrdersStatus::where('is_valid', 1)
            ->orderBy('id')
            ->get('name', 'id');

        return response()->json([
            'status' => 'success',
            'data' => [
                'statuses' => $statuses,
            ],
        ]);
    }

    // 更新処理
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'post_code' => 'nullable|string|max:10',
            'order_address' => 'nullable|string|max:255',
            'family_name' => 'nullable|string|max:50',
            'first_name' => 'nullable|string|max:50',
            'memo' => 'nullable|string|max:500',
            'order_status_id' => 'required|exists:orders_statuses,id',
        ]);

        $order = Order::findOrFail($id);

        $order->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => '注文情報を更新しました。',
            'data' => [
                'order_id' => $order->id,
            ],
        ]);
    }
}