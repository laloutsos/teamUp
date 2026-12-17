<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>{{ $title ?? __('Welcome to TeamUp') }}</title>

    <!-- External Assets & Frameworks -->
    <link rel="icon" type="image/png" href="{{ asset('/images/teamup.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <!-- Custom CSS Assets -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/theme-toggle.css') }}" />

    <!-- Custom JS Assets -->
    <script src="{{ asset('js/theme-toggle.js') }}"></script>
    <script>
        window.TeamUpMessages = @js([
            'notification' => __('New notification'),
            'historyError' => __('Earlier messages could not be loaded. Please try again.'),
            'sendError' => __('The connection was interrupted. Try sending again.'),
        ]);
    </script>
</head>

<body class="bg-canvas text-ink transition-colors duration-200 @auth has-navigation-dock @endauth">
    <x-header />

    @if (request()->is('/'))
        @auth
            <x-hero />
        @endauth
    @endif

    <main class="container mx-auto p-4 mt-4">
        {{-- Display alert messages --}}
        <x-alert type="success" :message="session('success')" />
        @error('game')
            <p role="alert" class="mb-4 rounded-xl border border-danger-line bg-danger-soft p-3 text-sm text-danger">{{ $message }}</p>
        @enderror
        {{ $slot }}
    </main>

    <script src="{{ asset('js/script.js') }}"></script>
    @livewireScriptConfig
</body>

</html>
