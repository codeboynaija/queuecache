<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

        
    </head>
    <body>
        
       <div class="container mt-5">
    <h1>Blog</h1>

    @auth
        <a href="{{ route('dashboard') }}" class="btn btn-success">
            Dashboard
        </a>

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger">
                Logout
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn btn-primary">
            Login
        </a>

        <a href="{{ route('register') }}" class="btn btn-secondary">
            Register
        </a>
    @endauth
</div>

    </body>
</html>
