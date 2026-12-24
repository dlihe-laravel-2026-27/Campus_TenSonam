<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - Campus Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Campus Events</a>
            <div class="d-flex gap-3">
                <a class="text-white text-decoration-none" href="{{ route('about') }}">About</a>
                <a class="text-white text-decoration-none" href="{{ route('contact') }}">Contact</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <h1>Contact Campus Events</h1>
        <p class="lead">Get in touch with our team for campus event inquiries.</p>
    </main>
</body>
</html>