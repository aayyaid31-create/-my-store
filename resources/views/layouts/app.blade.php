
<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'My Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
       
<a class="navbar-brand" href="{{ route('home') }}">My Store</a>

<a @class(['nav-link', 'text-white', 'active' => request()->routeIs('home')])
   href="{{ route('home') }}">Home</a>

<a @class(['nav-link', 'text-white', 'active' => request()->routeIs('about')])
   href="{{ route('about') }}">About</a>

<a @class(['nav-link', 'text-white', 'active' => request()->routeIs('contact')])
   href="{{ route('contact') }}">Contact</a>

<a @class(['nav-link', 'text-white', 'active' => request()->routeIs('product')])
   href="{{ route('product') }}">Product</a>

<a @class(['nav-link', 'text-white', 'active' => request()->routeIs('products.*')])
   href="{{ route('products.index') }}">Products</a>

    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
    All Rights Reserved {{ date('Y') }}
</footer>

</body>
</html>
