<!-- ================================================================
     NAVBAR ESPACE ÉTUDIANT
=============================================================== -->
<header id="main-header" class="sticky-top" role="banner">
    <nav class="navbar navbar-expand-lg navbar-espace" id="mainNav" aria-label="Navigation espace étudiant">
        <div class="container">

            <!-- LOGO & NOM DE L'ÉCOLE -->
            <a class="navbar-brand d-flex align-items-center gap-3" href="<?= HOME ?>"
                aria-label="Retour à l'accueil Groupe EICG">
                <div class="logo-circle" aria-hidden="true">
                    <img src="<?= ASSETS ?>images/logo-eicg.jpg" alt="LOGO EICG">
                </div>
                <div class="brand-text">
                    <span class="brand-name">GROUPE EICG</span>
                    <span class="brand-tagline">Commerce &amp; Gestion</span>
                </div>
            </a>

            <!-- BOUTON MENU MOBILE -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarEspace"
                aria-controls="navbarEspace" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- LIENS DE NAVIGATION ESPACE ÉTUDIANT -->
            <div class="collapse navbar-collapse" id="navbarEspace">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= HOME ?>espace/dashboard">
                            <i class="bi bi-speedometer2"></i>Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= HOME ?>espace/dashboard#student-results">
                            <i class="bi bi-person-badge"></i>Mes Informations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= HOME ?>espace/dashboard#edt-section">
                            <i class="bi bi-calendar3"></i>Emploi du temps
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light-custom btn-sm" href="<?= HOME ?>espace">
                            <i class="bi bi-arrow-left me-1"></i>Retour
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
</header>
