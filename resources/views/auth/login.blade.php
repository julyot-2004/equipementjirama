
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#102b43">

    <title>Connexion | JIRAMA Équipements</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body class="login-page">

<main class="login-layout">

    <!-- IDENTITÉ JIRAMA -->
    <section class="login-intro">

        <div class="brand brand-light">

            <img
                src="{{ asset('images/jirama.png') }}"
                alt="Logo JIRAMA"
                class="brand-logo"
            >

            <span class="brand-text">
                <strong>JIRAMA</strong>
                <small>GESTION DES ÉQUIPEMENTS</small>
            </span>

        </div>

        <div class="intro-copy">

            <span class="intro-kicker">
                PLATEFORME DE GESTION INFORMATIQUE
            </span>

            <h1>
                Maîtrisez votre<br>
                <em>parc informatique.</em>
            </h1>

            <p>
                Une vision claire de vos équipements,
                de leurs affectations et de leur cycle
                de maintenance.
            </p>

        </div>

        <div class="intro-foot">

            <span>
                <i class="bi bi-shield-lock me-2"></i>
                Accès sécurisé
            </span>

            <span>
                <i class="bi bi-activity me-2"></i>
                Suivi centralisé
            </span>

        </div>

    </section>

    <!-- FORMULAIRE DE CONNEXION -->
    <section class="login-card-wrap">

        <div class="login-form-content">

            <div class="login-heading">

                <span class="login-icon">
                    <i class="bi bi-person-lock"></i>
                </span>

                <div>
                    <span class="eyebrow">
                        ESPACE DE CONNEXION
                    </span>

                    <h2>Bienvenue</h2>

                    <p>
                        Connectez-vous à votre espace de travail.
                    </p>
                </div>

            </div>

            <!-- MESSAGE DE SUCCÈS -->
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- MESSAGE D'ERREUR -->
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- FORMULAIRE -->
            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-4">

                    <label class="form-label" for="email">
                        Adresse e-mail
                    </label>

                    <div class="input-icon">
                        <i class="bi bi-envelope"></i>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="form-control"
                            placeholder="nom@jirama.mg"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                </div>

                <div class="mb-4">

                    <label class="form-label" for="password">
                        Mot de passe
                    </label>

                    <div class="input-icon">
                        <i class="bi bi-key"></i>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control"
                            placeholder="Votre mot de passe"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                    <label class="form-check small mb-0">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            value="1"
                        >

                        <span class="form-check-label">
                            Se souvenir de moi
                        </span>

                    </label>

                    <span class="small text-muted">
                        <i class="bi bi-lock me-1"></i>
                        Connexion protégée
                    </span>

                </div>

                <button
                    type="submit"
                    class="btn btn-primary w-100 login-submit"
                >
                    Se connecter
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

            <div class="login-note">
                <i class="bi bi-info-circle me-1"></i>
                Réservé aux utilisateurs autorisés.
            </div>

        </div>

        <div class="login-copyright">
            © {{ date('Y') }} JIRAMA · Tous droits réservés
        </div>

    </section>

</main>

</body>
</html>
