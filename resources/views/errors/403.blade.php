<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>No access – NadiKita</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <section id="login">
        <div class="card login-card" style="text-align:center">
            <h2>No access</h2>
            <p>{{ $exception->getMessage() ?: 'You do not have permission to open this page.' }}</p>
            <a class="btn" style="display:block;text-decoration:none" href="{{ url('/dashboard') }}">Back to
                dashboard</a>
        </div>
    </section>
</body>

</html>