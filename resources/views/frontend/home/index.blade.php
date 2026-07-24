<!DOCTYPE html>
<html>
<head>
    <title>Laravel E-Commerce</title>
</head>
<body>
<h1>Welcome to Laravel E-Commerce</h1>

@auth
    <a href="{{ route('dashboard') }}">Dashboard</a>
@else
    <a href="{{ route('login') }}">Login</a>
@endauth
</body>
</html>
