<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-dark text-white">
    @auth
        <nav class="navbar navbar-expand-lg bg-dark-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand text-white" href="{{ route('series.index') }}">Home</a>

                <a class="btn btn-danger" href="{{ route('logout') }}">Sair</a>

            </div>
        </nav>
    @endauth
    <div class="container">
        <h1 style="margin-top: 20px;"><a style="text-decoration: none; color:aliceblue"
                href="{{ route('series.index') }}">{{ $title }}</a></h1>
        @isset($message)
            @empty(!$message)
                <div class="alert alert-success">
                    {{ $message }}
                </div>
            @endempty
        @endisset

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    <li>{{ $errors->first() }}</li>
                </ul>
            </div>
        @endif

        {{ $slot }}
    </div>
</body>

</html>
