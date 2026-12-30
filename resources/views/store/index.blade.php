
@extends('layouts.app')

@section('title', 'Products')

@section('content')

<h2>Products</h2>

@forelse($products as $id => $product)

    <div class="mb-3">
        <h4>{{ $loop->iteration }} - {{ $product['name'] }}</h4>

        @if($loop->first)
            <p>This is the first product</p>
        @endif

        @if($loop->last)
            <p>This is the last product</p>
        @endif

        <p>Price: {{ $product['price'] }}</p>
        <p>Category: {{ $product['category'] }}</p>
        <p>Description: {{ $product['description'] }}</p>

        @if($product['price'] < 50)
            <p>Special offer</p>
        @endif

        <a href="{{ route('products.show', $id) }}">Show details</a>
    </div>

    <hr>

@empty
    <p>No products available</p>
@endforelse

@endsection
