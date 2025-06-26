@extends('website.master')

@section('body')
<div class="container my-5">
    <h4>Search Results for "{{ $query }}"</h4>

<div class="row">
    @forelse ($relatedProducts as $product)
        <div class="col-md-3">
            <div class="card">
                <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                <div class="card-body">
                    <h5>{{ $product->name }}</h5>
                    <p>৳ {{ $product->selling_price }}</p>
                    <a href="{{ route('product-detail', ['id' => $product->id]) }}" class="btn btn-sm btn-primary">View</a>
                </div>
            </div>
        </div>
    @empty
        <p>No products found.</p>
    @endforelse
</div>

</div>
@endsection

