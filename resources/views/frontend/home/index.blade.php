<!DOCTYPE html>
<html>
<head>
    <title>Laravel E-Commerce</title>
</head>
<body>
<h1>Welcome to Laravel E-Commerce</h1>

@auth
    @if(Auth::user()->hasAnyRole(['Admin', 'Manager', 'Staff']))
        <a href="{{ route('dashboard') }}" class="text-indigo-600 underline">Admin Dashboard</a>
    @else
        <a href="{{ route('customer.dashboard') }}" class="text-indigo-600 underline">My Account Dashboard</a>
    @endif
@else
    <a href="{{ route('login') }}" class="text-indigo-600 underline">Login</a> |
    <a href="{{ route('register') }}" class="text-indigo-600 underline">Register</a>
@endauth
</body>
</html>
