<?php

namespace App\Http\Controllers\Cms;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemColor;
use App\Models\ItemImage;
use App\Http\Requests\ItemsEditRequest;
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
                    ->orderBy('id', 'desc')
                    ->paginate($perPage)
                    ->appends(['per_page' => $perPage]);

        return view('cms.items.index', compact('items', 'perPage'));
    }

    public function create()
    {
        // カテゴリや色などをプルダウンで表示したい場合
        $categories = \App\Models\ItemCategory::where('is_valid', true)->get();
        $colors = \App\Models\ItemColor::where('is_valid', true)->get();
        $sizes = \App\Models\ItemSize::where('is_valid', true)->get();

        return view('cms.items.edit', compact('categories', 'colors', 'sizes'));
    }

    // 商品登録処理
    public function store(ItemsEditRequest $request)
    {
        DB::beginTransaction();

        try {
            // 商品を登録
            $validated = $request->validated();
            $item = Item::create($validated);

            // 画像がアップロードされていたら処理
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $imageFile) {
                    $filename = time() . '_' . $index . '_' . $imageFile->getClientOriginalName();
                    $imageFile->move(public_path('images'), $filename);

                    ItemImage::create([
                        'item_id' => $item->id,
                        'image' => 'images/' . $filename,
                        'image_alt' => $item->name,
                        'display_order' => $index + 1,
                    ]);
                }
            }

            DB::commit();
            return redirect()
                ->route('cms.items.index')
                ->with('success', '商品を登録しました。');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with('error', '登録中にエラーが発生しました。');
        }

        // $validated = $request->validated();

        // Item::create($validated);
        // return redirect()->route('cms.items.index')->with('success', '商品を登録しました。');
    }

    // 編集画面
    public function edit($id)
    {
        $item = Item::with('images')->findOrFail($id);
        $categories = ItemCategory::all();
        return view('cms.items.edit', compact('item', 'categories'));
    }

    // 更新処理
    public function update(ItemsEditRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $validated = $request->validated();
            $item = Item::findOrFail($id);
            $item->update($validated);

            // 新しい画像がアップロードされていた場合のみ処理
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $imageFile) {
                    $filename = time() . '_' . $index . '_' . $imageFile->getClientOriginalName();
                    $imageFile->move(public_path('images'), $filename);

                    ItemImage::create([
                        'item_id' => $item->id,
                        'image' => 'images/' . $filename,
                        'image_alt' => $item->name,
                        'display_order' => $index + 1,
                    ]);
                }
            }

            DB::commit();
            return redirect()
                ->route('cms.items.index')
                ->with('success', '商品を更新しました。');

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with('error', '更新中にエラーが発生しました。');
        }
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
