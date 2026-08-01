<!-- ================================================================
     MARQUEE ANNONCE
     ================================================================ -->
<div class="marquee-bar d-none d-lg-block" aria-label="Annonce">
    <div class="container">
        <marquee behavior="scroll" direction="left" class="marquee-text">
            <h4>Groupe EICG — Excellence en Commerce & Gestion — BTS, Licence & Master professionnels — Inscriptions ouvertes</h4>
        </marquee>
    </div>
</div>

<!-- ================================================================
     HEADER & NAVIGATION PRINCIPALE (compact)
     ================================================================ -->
<header id="main-header" class="sticky-top">
    <nav class="navbar navbar-expand-lg" id="mainNav" aria-label="Navigation principale">
        <div class="container">

            <!-- LOGO & NOM DE L'ÉCOLE -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= HOME ?>"
               aria-label="Accueil Groupe EICG">
                <div class="logo-circle" aria-hidden="true">
                    <img src="<?= ASSETS ?>images/logo-eicg.jpg" alt="LOGO">
                </div>
                <div class="brand-text">
                    <span class="brand-name">GROUPE EICG</span>
                    <span class="brand-tagline">Commerce & Gestion</span>
                </div>
            </a>

            <!-- BOUTON MENU MOBILE -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarMain"
                    aria-controls="navbarMain" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- LIENS DE NAVIGATION -->
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= HOME ?>">Accueil</a>
                    </li>

                    <!-- Dropdown Présentation -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            Présentation
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= HOME ?>about">Qui sommes-nous ?</a></li>
                            <li><a class="dropdown-item" href="<?= HOME ?>galerie">Nos Galeries</a></li>
                        </ul>
                    </li>

                    <!-- Dropdown Formations -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#formations" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            Formations
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#formations">BTS</a></li>
                            <li><a class="dropdown-item" href="#formations">Licence</a></li>
                            <li><a class="dropdown-item" href="#formations">Master</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#formations">Certification</a></li>
                            <li><a class="dropdown-item" href="#formations">Anglais</a></li>
                        </ul>
                    </li>
                       <li class="nav-item">
                        <a class="nav-link" href="<?= HOME ?>espace">Espace Etudiant</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= HOME ?>cabinet">Cabinet</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= HOME ?>contact">Contact</a>
                    </li>
                 

                    <!-- <li class="nav-item ms-lg-2">
                        <a class="btn btn-secondary-custom" href="<?= HOME ?>inscription">
                            <i class="bi bi-pencil-square me-1"></i>S'inscription
                        </a>
                    </li> -->
                </ul>
            </div>

        </div>
    </nav>
</header>