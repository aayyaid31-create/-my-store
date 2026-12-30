
@extends('layouts.app')

@section('title', $product['name'])

@section('content')

<h2>Product Details</h2>

<div class="card p-3">

    <h3>{{ $product['name'] }}</h3>

    <p>Price: {{ $product['price'] }}</p>

    <p>Category: {{ $product['category'] }}</p>

    <p>Description: {{ $product['description'] }}</p>

    <a href="{{ route('products.index') }}">Back to Products</a>

</div>

@endsection
