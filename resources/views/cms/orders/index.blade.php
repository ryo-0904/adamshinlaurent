@extends('layouts.cms')

@section('content')
<div class="container-fluid py-4">
    <!-- ページタイトル -->
    <div class="d-flex align-items-center mb-4">
        <i class="fa fa-shopping-cart fa-lg me-2 text-secondary"></i>
        <h2 class="mb-0">購入管理画面</h2>
    </div>

    <!-- 件数セレクト -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('cms.orders.index') }}" method="GET" class="d-flex align-items-center mb-0">
                <label for="per_page" class="form-label mb-0 me-2" style="white-space: nowrap;">表示件数：</label>
                <select name="per_page" id="per_page" class="form-select form-select-sm me-2" style="width: auto;"
                        onchange="this.form.submit()">
                    <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5件</option>
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10件</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25件</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50件</option>
                </select>
            </form>
        </div>
    </div>

    <!-- 一覧テーブル -->
    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 25%;">ユーザー名</th>
                    <th style="width: 15%;">合計金額（税込）</th>
                    <th style="width: 20%;">ステータス</th>
                    <th style="width: 10%;">編集</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ ($order->user->family_name ?? '') . ' ' . ($order->user->first_name ?? '') ?: '不明' }}</td>
                        <td>¥{{ number_format($order->purchase_price) }}</td>
                        <td>{{ $order->status->name ?? '不明' }}</td>
                        <td>
                            <a href="{{ route('cms.orders.edit', $order->id) }}" class="btn btn-sm btn-primary">
                                編集
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            登録されている購入情報はありません。
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ページネーション -->
    <div class="d-flex justify-content-center mt-4">
        {{ $orders->appends(['per_page' => $perPage])->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection