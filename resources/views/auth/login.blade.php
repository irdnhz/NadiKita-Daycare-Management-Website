<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in – NadiKita</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <section id="login" class="split">

        {{-- Left: illustration and tagline --}}
        <div class="login-art">
            <div>
                <h1>Every child seen. Every concern followed up.</h1>
                <p>NadiKita helps daycare staff and management record the day, review alerts and document what was done.
                    People always make the final call.</p>
            </div>
            <img class="photo" src="{{ asset('img/nursery.jpg') }}"
                alt="A bright nursery room with wooden cots and a play area">
        </div>

        {{-- Right: the form --}}
        <div class="login-form">
            <form class="card login-card" method="POST" action="{{ route('login') }}">
                @csrf

                <h2>Welcome back</h2>
                <p>Sign in to the Daycare Management site</p>

                <!-- Shortcut buttons: they only fill the email. The real role comes from the database. -->
                <div class="roles">
                    <button type="button" class="role on" data-role="Management">Management</button>
                    <button type="button" class="role" data-role="Staff">Daycare staff</button>
                </div>

                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', 'management@nadikita.my') }}"
                    required>

                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="demo1234" required>

                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

                <button class="btn">Sign in</button>
            </form>
        </div>
    </section>

    <script>
        document.querySelectorAll('.role').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.role').forEach(b => b.classList.remove('on'));
                btn.classList.add('on');
                document.getElementById('email').value = btn.dataset.role.toLowerCase() + '@nadikita.my';
            });
        });
    </script>
</body>

</html>