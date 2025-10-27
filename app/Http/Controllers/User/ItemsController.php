<?php

namespace App\Http\Controllers\User;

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
                     ->where('is_displayable', true);
        
        // カテゴリで絞り込み
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // 並び替え条件
        switch ($request->input('sort')) {
            case 'new':
                $query->orderBy('published_date', 'desc'); // 新着順
                break;
            case 'price_low':
                $query->orderBy('sales_price', 'asc'); // 価格が安い順
                break;
            case 'price_high':
                $query->orderBy('sales_price', 'desc'); // 価格が高い順
                break;
            default:
                $query->orderBy('published_date', 'desc'); // デフォルト（新着順）
                break;
            }
        
        // 結果を取得
        $items = $query->get();

        return view('user.items.index', compact('items'));
    }
}
