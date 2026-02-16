<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment 3</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { text-align: center; }
    </style>
</head>
<body>
    <h1>Welcome to laravel</h1>
    <hr>

    @if(date('H') < 12)
        <p>Good morning</p>
    @else
        <p>Good evening</p>
    @endif

    @yield('content')

    <p>The current year is {{ date('Y') }}.</p>
</body>
</html>