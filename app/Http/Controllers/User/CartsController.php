<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CartRequest;
use App\Models\Cart;
use App\Models\Item;
use App\Models\ItemOption;

use Illuminate\Support\Facades\Auth;

class CartsController extends Controller
{
    /** カート一覧 */
    public function index()
    {
        $carts = Cart::with(['item.images', 'option.color', 'option.size'])
            ->where('user_id', Auth::id())
            ->get();

        return view('user.carts.index', compact('carts'));
    }

    /** カートに追加 */
    public function store(CartRequest $request)
    {
        $validated = $request->validated();

        // color_id, size_id から item_option_id を特定
        $option = ItemOption::where('item_id', $validated['item_id'])
            ->where('color_id', $validated['color_id'])
            ->where('size_id', $validated['size_id'])
            ->first();

        if (!$option) {
            return back()->withErrors(['サイズまたはカラーが正しく選択されていません。']);
        }

        $existing = Cart::where('user_id', Auth::id())
            ->where('item_option_id', $option->id)
            ->first();

        if ($existing) {
            $existing->increment('carts_quantity', $validated['carts_quantity']);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'item_id' => $validated['item_id'],
                'item_option_id' => $option->id,
                'carts_quantity' => $validated['carts_quantity'],
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'カートに追加しました。');
    }

    /** 数量変更 */
    public function update(CartRequest $request, Cart $cart)
    {
        $this->authorize('update', $cart);

        $validated = $request->validated();

        $cart->update(['carts_quantity' => $validated['carts_quantity']]);

        return back()->with('success', '数量を更新しました。');
    }

    /** 削除 */
    public function destroy(Cart $cart)
    {
        $this->authorize('delete', $cart);
        $cart->delete();
        return back()->with('success', '商品を削除しました。');
    }
}
