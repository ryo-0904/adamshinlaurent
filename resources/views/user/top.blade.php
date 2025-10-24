@extends('layouts.user')

@section('content')
<div class="container py-5">

    <h2 class="text-center mb-5">注目アイテム</h2>

    <div class="row justify-content-center">

        <!-- 注目アイテム1 -->
        <div class="col-md-8 mb-5">
            <div class="card border-0 shadow-sm">
                {{-- <a href="{{ route('products.show', ['id' => 1]) }}" class="text-decoration-none text-dark"> --}}
                <a href="#" class="text-decoration-none text-dark">
                    <div class="card-img-top bg-light d-flex justify-content-center align-items-center" style="height: 500px;">
                        <i class="fa fa-picture-o fa-4x text-secondary" aria-hidden="true"></i>
                    </div>
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title mt-3">注目アイテム1</h5>
                </div>
            </div>
        </div>

        <!-- 注目アイテム2 -->
        <div class="col-md-8 mb-5">
            <div class="card border-0 shadow-sm">
                {{-- <a href="{{ route('products.show', ['id' => 2]) }}" class="text-decoration-none text-dark"> --}}
                <a href="#" class="text-decoration-none text-dark">
                    <div class="card-img-top bg-light d-flex justify-content-center align-items-center" style="height: 500px;">
                        <i class="fa fa-picture-o fa-4x text-secondary" aria-hidden="true"></i>
                    </div>
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title mt-3">注目アイテム2</h5>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection