<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ServiceCourt - @yield('title', 'Réservations')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    @stack('scripts')
</head>
<body>
    <header class="site-header">
        <div class="navbar">
            <div class="navbar-left">
                <a href="{{ route('home') }}" class="brand">ServiceCourt</a>

                <nav class="nav-links">
                    @unless (request()->routeIs('home', 'reservations.index'))
                        <a href="{{ route('reservations.index') }}">{{ __('Réservations') }}</a>
                    @endunless
                    <a href="{{ url('/app') }}">SPA Vue</a>
                    @auth
                        <a href="{{ route('account.show') }}">{{ __('Mon compte') }}</a>
                        @if (auth()->user()?->role === \App\Models\User::ROLE_MANAGER)
                            <a href="{{ route('admin.index') }}">{{ __('Administration') }}</a>
                        @endif
                    @endauth
                </nav>
            </div>

            <div class="navbar-right">
                @auth
                    <span class="user-badge">{{ auth()->user()->name }}</span>
                    <form method="post" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="header-btn header-btn-ghost">{{ __('Se déconnecter') }}</button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="header-link">{{ __('Connexion') }}</a>
                    <a href="{{ route('register') }}" class="header-btn header-btn-primary">{{ __('Inscription') }}</a>
                @endguest

                <form method="post" action="{{ route('locale.update') }}" class="locale-form">
                    @csrf
                    <label for="locale" class="sr-only">{{ __('Langue') }}</label>
                    <select id="locale" name="locale" class="locale-select">
                        <option value="fr" @selected(app()->getLocale() === 'fr')>FR</option>
                        <option value="en" @selected(app()->getLocale() === 'en')>EN</option>
                    </select>
                    <button type="submit" class="header-btn header-btn-subtle">{{ __('Appliquer') }}</button>
                </form>
            </div>
        </div>
    </header>

    <div class="container">
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
