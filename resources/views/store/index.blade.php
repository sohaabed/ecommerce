@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="text-center mb-5">Our Products</h1>

    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No image">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small mb-2">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        <p class="fw-bold mb-0">${{ number_format($product->price, 2) }}</p>
                    </div>

                    <div class="card-footer bg-white border-0 text-center">
                        <button class="btn btn-sm btn-primary">View Details</button>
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
