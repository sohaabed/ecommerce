@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="text-center mb-5">Our Products</h1>

    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    
                        <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}">
                   

                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small mb-2">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        <p class="fw-bold mb-0">${{ number_format($product->price, 2) }}</p>
                    </div>

                    <div class="card-footer bg-white border-0 text-center">
                       <a href="{{ route('store.show', $product->id) }}" class="btn btn-sm btn-primary">View Details</a>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>
@endsection
