<header>
    <nav class="navbar navbar-dark">
        <div class="container">
            <div class="navbar-content">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('img/logos/logo.png') }}" alt="Zero81 Logo" style="height: 65px; width: 100px;">
                </a>
                <div class="right-buttons">
                    @auth
                        <a href="{{ url('/user/dashboard') }}" class="auth-link">
                            <img src="{{ asset('img/logos/logo-profile.svg') }}" alt="Profile" class="profile-icon">
                        </a>
                    @else
                        <a href="{{ url('/login') }}" class="button-login auth-link">
                            <img src="{{ asset('img/logos/logo-profile.svg') }}" alt="Profile Icon" class="profile-icon"> Registrati o Accedi
                        </a>
                    @endauth
                    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                        <img src="{{ asset('img/logos/logo-hamburger.svg') }}" alt="Menu">
                    </button>
                </div>
            </div>
        </div>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
            <div class="offcanvas-header">
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <a href="{{ url('/menus') }}">Ordina Ora</a>
                <a href="{{ url('/contacts') }}">Contatti</a>
                <a href="{{ url('/where-to-find-us') }}">Dove Trovarci</a>
                <a href="{{ url('/prenotazione') }}">Prenota un Tavolo</a>
            </div>
        </div>
    </nav>
</header>
