
@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')

<h2>404</h2>

<p>Sorry, page not found.</p>

<a href="{{ route('home') }}">Back to Home</a>

@endsection
