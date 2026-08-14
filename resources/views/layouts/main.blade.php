<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion de Médicaments')</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-pills me-2"></i>Pharmacie Stock
            </a>

            @auth
                <div class="d-flex align-items-center gap-3">
                    <a class="nav-link text-white d-inline" href="{{ route('categories.index') }}">
                        <i class="fas fa-tags me-1"></i> Catégories
                    </a>
                    <a class="nav-link text-white d-inline" href="{{ route('fournisseurs.index') }}">
                        <i class="fas fa-truck me-1"></i> Fournisseurs
                    </a>
                    <span class="text-white-50 small">
                        {{ auth()->user()->name }}
                        <span class="badge bg-light text-dark ms-1">{{ auth()->user()->role }}</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">
                            <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container py-4">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="flash-message">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" onclick="fermerFlash()" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')

    </main>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.umd.min.js"></script>
    <script>
        function fermerFlash() {
            const flash = document.getElementById('flash-message');
            if (flash) {
                flash.style.transition = 'opacity 0.3s ease';
                flash.style.opacity = '0';
                setTimeout(() => flash.remove(), 300);
            }
        }
        setTimeout(fermerFlash, 4000);
    </script>
    <script>
    // Force le rechargement si la page est restaurée depuis le cache "retour arrière" du navigateur
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>
</body>
</html>