@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                
                   <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}">

            

                <div class="card-body">
                    <h3 class="card-title">{{ $product->name }}</h3>
                    <p class="text-muted mb-2">
                        Category: <strong>{{ $product->category->name ?? 'Uncategorized' }}</strong>
                    </p>
                    <p class="fw-bold fs-5 text-success mb-3">${{ number_format($product->price, 2) }}</p>
                    <p>{{ $product->description }}</p>
                </div>

                <div class="card-footer bg-white border-0 text-center">
                    <a href="{{ route('store.index') }}" class="btn btn-outline-secondary">Back to Products</a>
                    <button class="btn btn-primary">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
