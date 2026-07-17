<!-- Skip to content for Accessibility -->
<a href="#hero" class="skip-to-content">Aller au contenu principal</a>

<!-- ================================================================
     BARRE D'INFORMATION SUPÉRIEURE (Top Bar)
================================================================ -->
<!-- <div class="topbar d-none d-lg-block">
    <div class="container">
        <div class="row align-items-center py-2">
            <div class="col-md-10">
                <ul class="topbar-info list-unstyled d-flex gap-4 mb-0">
                    <li>
                        <i class="bi bi-telephone-fill me-1"></i>
                        <span>+225 070 000 0000</span>
                    </li>
                    <li>
                        <i class="bi bi-envelope-fill me-1"></i>
                        <span>contact@eicg-edu.com</span>
                    </li>
                    <li>
                        <i class="bi bi-geo-alt-fill me-1 "></i>
                        <span>Bouaké, Côte d'Ivoire</span>
                    </li>
                </ul>
            </div>
            <div class="col-md-2 text-end">
                <ul class="topbar-social list-unstyled d-flex justify-content-end gap-3 mb-0">
                    <li><a href="https://fb.com" target="_blank" rel="noopener" aria-label="Facebook"><i
                                class="bi bi-facebook"></i></a></li>
                    <li><a href="https://www.youtube.com/" target="_blank" rel="noopener" aria-label="YouTube"><i
                                class="bi bi-youtube"></i></a></li>
                    <li>
    <a href="https://wa.me/2250701234567?text=Bonjour%20Groupe%20EICG,%20je%20souhaite%20obtenir%20des%20informations."
       target="_blank"
       rel="noopener"
       aria-label="Contacter le Groupe EICG sur WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
</li>
                </ul>
            </div>
        </div>
    </div>
</div> -->

<!-- ================================================================
     HEADER & NAVIGATION PRINCIPALE
================================================================ -->
<header id="main-header" class="sticky-top">
    <nav class="navbar navbar-expand-lg" id="mainNav" aria-label="Navigation principale">
        <div class="container">

            <!-- LOGO & NOM DE L'ÉCOLE -->
            <a class="navbar-brand d-flex align-items-center gap-3" href="<?= HOME ?>"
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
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
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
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
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#formations">Certification</a></li>
                            
                            <li><a class="dropdown-item" href="#formations">Anglais</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= HOME ?>cabinet">Cabinet</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= HOME ?>contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= HOME ?>espace">Espace Etudiant</a>
                    </li>
                
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-secondary-custom" href="<?= HOME ?>inscription">
                            <i class="bi bi-pencil-square me-1"></i>S'inscription
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
</header>