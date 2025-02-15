<header>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('img/logo.png') }}" alt="Zero81 Logo" style="height: 65px; width: 100px;">
            </a>
            <!-- Pulsante hamburger con immagine personalizzata -->
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                <img src="{{ asset('img/logo-hamburger.svg') }}" alt="Menu">
            </button>
            @auth
                <a href="{{ url('/user/dashboard') }}">
                    <img src="{{ asset('img/logo-profile.svg') }}" alt="Profile" class="profile-icon">
                </a>
            @else
                <a href="{{ url('/login') }}" class="button-login">
                    <img src="{{ asset('img/logo-profile.svg') }}" alt="Profile Icon" class="profile-icon"> Registrati o Accedi
                </a>
            @endauth
        </div>
    </nav>
</header>
