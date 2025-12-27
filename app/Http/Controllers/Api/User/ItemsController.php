<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemsController extends Controller
{
    /*itemsの表示*/
    public function index(Request $request)
    {
        // ベースクエリ（表示可能な商品のみ）
        $query = Item::with(['images', 'category'])
            ->displayable();
        
        // カテゴリで絞り込み
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // 並び替え条件
        $sort = $request->input('sort', 'new');
        switch ($sort) {
            case 'new':
                $query->orderByDesc('published_date');
                break;
            case 'price_low':
                $query->orderBy('sales_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('sales_price', 'desc');
                break;
            default:
                $query->orderByDesc('published_date');
                break;
        }

        // 結果を取得
        $items = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'items' => $items,
            ],
        ]);
    }
    /**
    * 商品詳細
    */
    public function show($id){
        // 商品を取得（画像・カテゴリ・オプションを同時読み込み）
        $item = Item::with(['images', 'category', 'options.color', 'options.size'])
            ->displayable()
            ->findOrFail($id);

        // カラー・サイズを抽出（重複削除）
        $colors = $item->options->pluck('color')->unique('id');
        $sizes  = $item->options->pluck('size')->unique('id');

        return response()->json([
            'status' => 'success',
            'data' => [
                'item' => $item,
                'colors' => $colors,
                'sizes' => $sizes,
            ],
        ]);
    }
}
