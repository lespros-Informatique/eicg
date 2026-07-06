<!-- ================================================================
     SECTION HERO – Cabinet EICG
==================================================================================== -->
<section id="hero" class="hero-section" aria-label="Cabinet EICG">
    <div class="container">
        <div class="row align-items-center min-vh-hero">

            <!-- CONTENU TEXTE -->
            <div class="col-lg-7 col-xl-6">
                <div class="hero-content">
                    <span class="hero-badge">Cabinet de Formation</span>
                    <h1 class="hero-title">
                        Cabinet EICG <br>
                        <span class="text-accent"
                            style="font-size: 0.65em; font-weight: 600; display: block; margin-top: 5px;">
                             Excellence en Formation Professionnelle Continue
                        </span>
                    </h1>
                    <p class="hero-description">
                        Le Cabinet EICG propose des formations professionnelles continues de qualité,
                        adaptées aux besoins des entreprises et des particuliers. Nos programmes certifiants
                        et sur mesure visent à développer les compétences et à accompagner les professionnels
                        dans leur évolution.
                    </p>
                    <div class="hero-actions d-flex flex-wrap gap-3 mt-4">
                        <a href="<?= HOME ?>contact" class="btn btn-secondary-custom btn-lg">
                            <i class="bi bi-telephone-outbound me-2"></i>Nous consulter
                        </a>
                        <a href="#domaines" class="btn btn-outline-custom btn-lg">
                            <i class="bi bi-diagram-3 me-2"></i>Nos Domaines
                        </a>
                    </div>
                </div>
            </div>

            <!-- IMAGE / VISUEL HERO -->
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-end hero-image-col">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-img-wrapper">
                        <!-- <img src="<?= ASSETS ?>images/slides/slide1.jpg" alt="Cabinet EICG" class="hero-img"> -->
                        <!-- <img src="<?= ASSETS ?>images/slides/slide2.jpg" alt="Cabinet EICG" class="hero-img"> -->
                        <img src="<?= ASSETS ?>images/slides/slide3.jpg" alt="Cabinet EICG" class="tail-img">
                    </div>
                    <!-- BADGE FLOTTANT -->
                    <div class="floating-badge">
                        <i class="bi bi-patch-check-fill"></i>
                        <div>
                            <strong>Cabinet Accrédité</strong>
                            <small>Formation certifiante</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================================
     SECTION À PROPOS DU CABINET
==================================================================================== -->
<section id="about-cabinet" class="section-padding bg-light-custom" aria-labelledby="cabinet-title">
    <div class="container">

        <!-- EN-TÊTE DE SECTION -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Notre Cabinet</span>
            <h2 id="cabinet-title" class="section-title">Un cabinet au service de l'excellence professionnelle</h2>
            <div class="section-divider" aria-hidden="true"></div>
            <p class="section-subtitle">
                Accompagnement personnalisé, certifications reconnues et expertise métier au service de votre réussite.
            </p>
        </div>

        <div class="row align-items-center g-5 mb-5">

            <!-- IMAGE DU CABINET -->
            <div class="col-lg-5">
                <div class="about-img-wrapper position-relative">
                    <img src="<?= ASSETS ?>images/about.jpg" alt="Cabinet EICG"
                         class="img-fluid rounded-lg about-main-img">
                    <!-- CARTE SUPERPOSÉE -->
                    <div class="about-badge-card">
                        <div class="about-badge-icon">
                            <i class="bi bi-building-check"></i>
                        </div>
                        <div>
                            <strong>Cabinet EICG</strong>
                            <small>Accrédité & Reconnu</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TEXTE À PROPOS -->
            <div class="col-lg-7">
                <div class="about-content">
                    <h3 class="about-subtitle" style="color: var(--color-secondary);">
                        <i class="bi bi-briefcase-fill me-2"></i>Notre Identité
                    </h3>
                    <p class="about-text" style="font-weight: 600; color: var(--color-primary);">
                        Le Cabinet EICG est la structure de formation professionnelle continue du Groupe EICG,
                        reconnue pour la qualité de ses programmes certifiants et son accompagnement sur mesure.
                    </p>
                    <p class="about-text">
                        Nos programmes de certification sont reconnus et délivrés par notre cabinet de formation,
                        accrédité. Nous proposons des formations adaptées aux besoins des entreprises et des particuliers,
                        avec des intervenants experts dans leurs domaines.
                    </p>

                    <h3 class="about-subtitle mt-4" style="color: var(--color-primary);">
                        <i class="bi bi-rocket-takeoff-fill me-2"></i>Notre Mission
                    </h3>
                    <p class="about-text" style="font-weight: 600; color: var(--color-primary);">
                        Développer les compétences et accompagner les professionnels dans leur évolution.
                    </p>
                    <p class="about-text">
                        Former les leaders de demain en transmettant savoir et savoir-faire, pour garantir
                        une vie professionnelle et sociale réussie dans un marché du travail en constante mutation.
                    </p>

                    <!-- BOUTONS D'ACTION -->
                     <div class="d-flex flex-wrap gap-3 mt-4">
                         <a href="<?= HOME ?>contact" class="btn btn-primary-custom">
                             <i class="bi bi-telephone-outbound me-2"></i>Nous consulter
                         </a>
                         <a href="#domaines" class="btn btn-outline-custom">
                             <i class="bi bi-diagram-3 me-2"></i>Voir nos domaines
                         </a>
                     </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ================================================================
     SECTION DOMAINES D'INTERVENTION
==================================================================================== -->
<section id="domaines" class="section-padding bg-light-custom" aria-labelledby="domaines-title">
    <div class="container">

        <!-- EN-TÊTE DE SECTION -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Nos Spécialités</span>
            <h2 id="domaines-title" class="section-title">Domaines d'Intervention &amp; Spécialités</h2>
            <div class="section-divider" aria-hidden="true"></div>
            <p class="section-subtitle">
                Un large éventail de formations professionnelles couvrant les secteurs clés de l'économie.
            </p>
        </div>

        <div class="row g-4">

            <!-- Droit & Fiscalité -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Droit et Fiscalité">
                    <div class="feature-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4>Droit &amp; Fiscalité</h4>
                    <p class="mb-0">Maîtrisez les aspects juridiques et fiscaux essentiels à la gestion d'entreprise.</p>
                </article>
            </div>

            <!-- Langues Vivantes -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Langues Vivantes">
                    <div class="feature-icon">
                        <i class="bi bi-translate"></i>
                    </div>
                    <h4>Langues Vivantes</h4>
                    <p class="mb-0">Développez vos compétences linguistiques pour un environnement professionnel international.</p>
                </article>
            </div>

            <!-- Management & Gestion -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Management et Gestion">
                    <div class="feature-icon">
                        <i class="bi bi-bar-chart-fill"></i>
                    </div>
                    <h4>Management &amp; Gestion</h4>
                    <p class="mb-0">Pilotez vos équipes et vos projets avec des méthodes de management modernes et efficaces.</p>
                </article>
            </div>

            <!-- Assurance Qualité & Normes -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Assurance Qualité">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Assurance Qualité &amp; Normes</h4>
                    <p class="mb-0">Mettez en place des systèmes de gestion de la qualité conformes aux normes internationales.</p>
                </article>
            </div>

            <!-- Conduite de Projet -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Conduite de Projet">
                    <div class="feature-icon">
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                    <h4>Conduite de Projet</h4>
                    <p class="mb-0">Planifiez, organisez et réussissez vos projets avec les méthodologies agiles et traditionnelles.</p>
                </article>
            </div>

            <!-- Commerce & Vente -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Commerce et Vente">
                    <div class="feature-icon">
                        <i class="bi bi-cart-fill"></i>
                    </div>
                    <h4>Commerce &amp; Vente</h4>
                    <p class="mb-0">Perfectionnez vos techniques de négociation et de vente pour booster votre chiffre d'affaires.</p>
                </article>
            </div>

            <!-- Comptabilité & Finance -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Comptabilité et Finance">
                    <div class="feature-icon">
                        <i class="bi bi-calculator-fill"></i>
                    </div>
                    <h4>Comptabilité &amp; Finance</h4>
                    <p class="mb-0">Gérez vos finances et votre comptabilité avec rigueur et conformité fiscale.</p>
                </article>
            </div>

            <!-- Transport & Logistique -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Transport et Logistique">
                    <div class="feature-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <h4>Transport &amp; Logistique</h4>
                    <p class="mb-0">Optimisez vos chaînes logistiques et maîtrisez les flux de transport.</p>
                </article>
            </div>

            <!-- Gestion des RH -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Gestion des Ressources Humaines">
                    <div class="feature-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h4>Gestion des R.H. (GRH)</h4>
                    <p class="mb-0">Recrutement, formation, gestion des carrières : pilotez votre capital humain.</p>
                </article>
            </div>

            <!-- Technologies de l'Information -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Technologies de l'Information">
                    <div class="feature-icon">
                        <i class="bi bi-laptop-fill"></i>
                    </div>
                    <h4>Technologies de l'Info</h4>
                    <p class="mb-0">Restez à jour avec les dernières technologies et outils numériques pour l'entreprise.</p>
                </article>
            </div>

            <!-- Capacité Individuelle & Développement Personnel -->
            <div class="col-md-6 col-lg-4">
                <article class="feature-card h-100 text-center" aria-label="Capacité Individuelle">
                    <div class="feature-icon">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <h4>Capacité Individuelle &amp; Dév. Personnel</h4>
                    <p class="mb-0">Renforcez vos soft skills et votre développement personnel pour réussir professionnellement.</p>
                </article>
            </div>

        </div>
    </div>
</section>

<!-- ================================================================
     SECTION POURQUOI NOUS CHOISIR
==================================================================================== -->

<!-- ================================================================
     SECTION CTA BANNIÈRE
==================================================================================== -->
<section class="section-padding bg-light-custom border-top border-bottom" id="contact" aria-label="Contact">
    <div class="container">
        <div class="cta-banner">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-light text-dark mb-3">📞 Contactez-nous</span>
                    <h3 class="cta-title">Prêt à développer vos compétences ?</h3>
                    <p class="cta-text mb-0">
                        Nos conseillers sont à votre disposition pour étudier vos besoins et vous proposer
                        le programme de formation le plus adapté.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="<?= HOME ?>contact" class="btn btn-secondary-custom btn-lg">
                        <i class="bi bi-envelope-fill me-2"></i>Nous écrire
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
