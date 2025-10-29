<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemsController extends Controller
{
    /**
     * 商品一覧の表示
     */
    public function index(Request $request)
    {   
        // デフォルト件数（選ばれてなければ10件）
        $perPage = $request->input('per_page', 10);

        // 商品を取得
        $items = Item::with('category')
                    ->orderBy('id', 'asc')
                    ->paginate($perPage)
                    ->appends(['per_page' => $perPage]);

        return view('cms.items.index', compact('items', 'perPage'));
    }

    /**
     * 編集画面（仮）
     */
    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return view('cms.items.edit', compact('item'));
    }

    /**
     * 削除処理
     */
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect()->route('cms.items.index')->with('success', '商品を削除しました。');
    }
}
