<!-- ================================================================
     SECTION HERO – À Propos
==================================================================================== -->
<section id="hero" class="hero-section" aria-label="À propos de l'école">
    <div class="container">
        <div class="row align-items-center min-vh-hero">

            <!-- CONTENU TEXTE -->
            <div class="col-lg-7 col-xl-6">
                <div class="hero-content">
                    <span class="hero-badge">Notre Établissement</span>
                    <h1 class="hero-title">
                        Groupe Ecole Internationale de Commerce et de Gestion <br>
                        <span class="text-accent"
                            style="font-size: 0.65em; font-weight: 600; display: block; margin-top: 5px;">
                            GPE EICG - Excellence Académique
                        </span>
                    </h1>
                    <p class="hero-description">
                        Une école d'enseignement supérieur professionnelle de type BTS agréée par l'État, 
                        déterminée à transmettre le savoir et le savoir-faire pour une vie professionnelle réussie.
                    </p>
                    <div class="hero-actions d-flex flex-wrap gap-3 mt-4">
                        <a href="#about-details" class="btn btn-secondary-custom btn-lg">
                            <i class="bi bi-info-circle-fill me-2"></i>En savoir plus
                        </a>
                        <a href="<?= HOME ?>inscription" class="btn btn-outline-custom btn-lg">
                            <i class="bi bi-pencil-square me-2"></i>Inscription
                        </a>
                    </div>
                </div>
            </div>

            <!-- IMAGE / VISUEL HERO -->
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-end">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-img-wrapper">
                        <img src="<?= ASSETS ?>images/about.jpg" alt="GROUPE EICG - Campus">
                    </div>
                    <!-- BADGE FLOTTANT -->
                    <div class="floating-badge">
                        <i class="bi bi-award-fill"></i>
                        <div>
                            <strong>Agrec. État N° 489/MESRS</strong>
                            <small>Depuis 2019</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================================
     SECTION À PROPOS / PRÉSENTATION DÉTAILLÉE
==================================================================================== -->
<section id="about-details" class="section-padding bg-light-custom" aria-labelledby="about-details-title">
    <div class="container">

        <!-- EN-TÊTE DE SECTION -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Qui sommes-nous ?</span>
            <h2 id="about-details-title" class="section-title">Groupe Ecole Internationale de Commerce et de Gestion (GPE EICG)</h2>
            <div class="section-divider" aria-hidden="true"></div>
        </div>

        <div class="row align-items-center g-5 mb-5">

            <!-- IMAGE À PROPOS -->
            <div class="col-lg-5">
                <div class="about-img-wrapper position-relative">
                    <img src="<?= ASSETS ?>images/about.jpg" alt="Présentation EICG"
                         class="img-fluid rounded-lg about-main-img">
                    <!-- CARTE SUPERPOSÉE -->
                    <div class="about-badge-card">
                        <div class="about-badge-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <div>
                            <strong>Établisement</strong>
                            <small>Agréé par l'État de Côte d'Ivoire</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TEXTE À PROPOS -->
            <div class="col-lg-7">
                <div class="about-content">
                    <h3 class="about-subtitle" style="color: var(--color-secondary);">
                        <i class="bi bi-building me-2"></i>Notre Identité
                    </h3>
                    <p class="about-text" style="font-weight: 600; color: var(--color-primary);">
                        Le Groupe Ecole Internationale de Commerce et de Gestion (GPE EICG) est une école d'enseignement supérieur professionnelle de type BTS agréée par l'État sous le numéro : N° 489/MESRS/DGESIP/DESUP/kkj 17AVR 2019.
                    </p>
                    <p class="about-text">
                        En plus du BTS, nous formons à l'obtention des diplômes en Licence et Master Professionnels.
                    </p>

                    <h3 class="about-subtitle mt-4" style="color: var(--color-primary);">
                        <i class="bi bi-rocket-takeoff-fill me-2"></i>Notre Vision
                    </h3>
                    <p class="about-text" style="font-weight: 600; color: var(--color-primary);">
                        Agir pour développer la culture de l'excellence.
                    </p>
                    <p class="about-text">
                        Rejoignez-nous et ensemble cultivons l'excellence.
                    </p>

                    <h3 class="about-subtitle mt-4" style="color: var(--color-primary);">
                        <i class="bi bi-person-check-fill me-2"></i>Notre Mission
                    </h3>
                    <p class="about-text">
                        Transmettre aux jeunes générations le savoir et le savoir-faire susceptibles de leur garantir une vie professionnelle et sociale réussie.
                    </p>

<!-- BOUTONS D'ACTION -->
                     <div class="d-flex flex-wrap gap-3 mt-4">
                         <a href="#" class="btn btn-primary-custom">
                             <i class="bi bi-book me-2"></i>Nos Formations
                         </a>
                         <a href="<?= HOME ?>inscription" class="btn btn-outline-custom">
                             <i class="bi bi-pencil-square me-2"></i>S'inscrire
                         </a>
                     </div>
                </div>
            </div>

</div>
 </div>
</section>

<!-- ================================================================
      SECTION NOS PARTENAIRES
================================================================= -->
<section id="partenaires" class="section-padding bg-light-custom" aria-labelledby="partenaires-title">
    <div class="container">

        <!-- EN-TÊTE DE SECTION -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Ils nous soutiennent</span>
            <h2 id="partenaires-title" class="section-title">Nos Partenaires</h2>
            <div class="section-divider" aria-hidden="true"></div>
            <p class="section-subtitle">
                Des entreprises et institutions de confiance qui collaborent avec nous pour l'excellence de nos formations
            </p>
        </div>

        <div class="row g-4">

            <!-- Partenaire 1 -->
            <div class="col-lg-4 col-md-6">
                <article class="partner-profile-card h-100" aria-label="Partenaire EICG Côte d'Ivoire">
                    <div class="partner-avatar-wrapper">
                        <img src="<?= ASSETS ?>images/owners/partner1.webp" alt="EICG Côte d'Ivoire"
                             class="partner-avatar">
                    </div>
                    <div class="partner-info">
                        <h4 class="partner-name mb-1">EICG Côte d'Ivoire</h4>
                        <p class="partner-contact mb-2">contact@eicg-ci.org | +225 20 30 40 50</p>
                        <p class="partner-description">Institution de formation professionnelle agréée par l'État</p>
                    </div>
                </article>
            </div>

            <!-- Partenaire 2 -->
            <div class="col-lg-4 col-md-6">
                <article class="partner-profile-card h-100" aria-label="Partenaire Business School">
                    <div class="partner-avatar-wrapper">
                        <img src="<?= ASSETS ?>images/owners/partner2.jpg" alt="Business School Abidjan"
                             class="partner-avatar">
                    </div>
                    <div class="partner-info">
                        <h4 class="partner-name mb-1">Business School Abidjan</h4>
                        <p class="partner-contact mb-2">info@bsabidjan.com | +225 27 22 33 44</p>
                        <p class="partner-description">Partenaire académique pour les programmes internationaux</p>
                    </div>
                </article>
            </div>

            <!-- Partenaire 3 -->
            <div class="col-lg-4 col-md-6">
                <article class="partner-profile-card h-100" aria-label="Partenaire Management Group">
                    <div class="partner-avatar-wrapper">
                        <img src="<?= ASSETS ?>images/owners/partner3.jpg" alt="Management Group"
                             class="partner-avatar">
                    </div>
                    <div class="partner-info">
                        <h4 class="partner-name mb-1">Management Group</h4>
                        <p class="partner-contact mb-2">partenaires@management-group.ci | +225 25 40 55 60</p>
                        <p class="partner-description">Support au recrutement et insertion professionnelle</p>
                    </div>
                </article>
            </div>

        </div>

     </div>
 </section>

<!-- ================================================================
      SECTION STATISTIQUES
=================================================================================== -->
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="row g-4 text-center">

            <!-- Étudiants -->
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number" data-target="1200">0</div>
                    <div class="stat-suffix">+</div>
                    <div class="stat-label">Étudiants</div>
                </div>
            </div>

            <!-- Diplômés -->
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number" data-target="850">0</div>
                    <div class="stat-suffix">+</div>
                    <div class="stat-label">Diplômés</div>
                </div>
            </div>

            <!-- Formations -->
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number" data-target="15">0</div>
                    <div class="stat-label">Formations</div>
                </div>
            </div>

            <!-- Partenaires -->
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number" data-target="50">0</div>
                    <div class="stat-suffix">+</div>
                    <div class="stat-label">Entreprises partenaires</div>
                </div>
            </div>

        </div>
    </div>
</section>