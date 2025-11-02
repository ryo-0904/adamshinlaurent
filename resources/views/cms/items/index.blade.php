@extends('layouts.cms')

@section('content')
<div class="container-fluid py-4">
    <!-- ページタイトル -->
    <div class="d-flex align-items-center mb-4">
        <i class="fa fa-lock fa-lg me-2 text-secondary"></i>
        <h2 class="mb-0">商品管理画面</h2>
    </div>

    <!-- 件数と新規作成ボタン -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
        <form action="{{ route('cms.items.index') }}" method="GET" class="d-flex align-items-center mb-0">
            <label for="per_page" class="form-label mb-0 me-2" style="white-space: nowrap;">表示件数：</label>
            <select name="per_page" id="per_page" class="form-select form-select-sm me-2 style="width: auto;"
                    onchange="this.form.submit()">
                <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5件</option>
                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10件</option>
                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25件</option>
                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50件</option>
            </select>
        </form>
    </div>
        <a href="{{ route('cms.items.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus me-1"></i> 新規登録
        </a>
    </div>

    <!-- 一覧テーブル -->
    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 40%;">商品名</th>
                    <th style="width: 20%;">カテゴリ</th>
                    <th style="width: 10%;">編集</th>
                    <th style="width: 10%;">削除</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category->name ?? '未分類' }}</td>
                        <td>
                            <a href="{{ route('cms.items.edit', $item->id) }}" class="btn btn-sm btn-primary">編集</a>
                        </td>
                        <td>
                            <form action="{{ route('cms.items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">削除</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            登録されている商品はありません。
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ページネーション -->
    <div class="d-flex justify-content-center mt-4">
        {{ $items->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection