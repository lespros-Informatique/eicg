<!-- ================================================================
     SECTION HERO – Message d'accueil & Call-to-Action 
================================================================ -->
<section id="hero" class="hero-section" aria-label="Bienvenue">
    <div class="container">
        <div class="row align-items-center min-vh-hero">

            <!-- CONTENU TEXTE -->
            <div class="col-lg-7 col-xl-6">
                <div class="hero-content">
                    <span class="hero-badge">Année académique <?= ANNEE_ACADEMIQUE ?></span>
                    <h1 class="hero-title">
                        Groupe EICG <br>
                        <span class="text-accent"
                            style="font-size: 0.65em; font-weight: 600; display: block; margin-top: 5px;">
                             <span class="t-lt">E</span>COLE <span class="t-lt">I</span>NTERNATIONALE DE <span class="t-lt">C</span>OMMERCE ET DE <span class="t-lt">G</span>ESTION
                        </span>
                    </h1>
                    <p class="hero-description">
                        Le Groupe EICG est ravi de vous accueillir et de vous accompagner dans cette nouvelle étape
                        de votre vie académique.
                    </p>
                    <div class="hero-actions d-flex flex-wrap gap-3 mt-4">
                        <a href="<?= HOME ?>inscription" class="btn btn-secondary-custom btn-lg">
                            <i class="bi bi-pencil-square me-2"></i>s'inscrire
                        </a>
                        <a href="#formations" class="btn btn-outline-custom btn-lg">
                            <i class="bi bi-book-fill me-2"></i>Nos Formations
                        </a>
                    </div>

                    <!-- RÉSEAUX SOCIAUX VISIBLES SUR MOBILE/HERO -->
                    <div class="d-lg-none mt-4">
                        <a href="https://fb.com" target="_blank" rel="noopener"
                            class="btn btn-outline-primary-custom btn-sm me-2">
                            <i class="bi bi-facebook me-1"></i>Facebook
                        </a>
                        <a href="https://www.youtube.com/" target="_blank" rel="noopener"
                            class="btn btn-outline-primary-custom btn-sm">
                            <i class="bi bi-youtube me-1"></i>Youtube
                        </a>
                    </div>
                </div>
            </div>

            <!-- IMAGE / VISUEL HERO -->
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-end hero-image-col">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-img-wrapper">
                        <img src="<?= ASSETS ?>images/slides/slide1.jpg" alt="GROUPE EICG 2025" class="hero-img">
                        <img src="<?= ASSETS ?>images/slides/slide2.jpg" alt="GROUPE EICG 2025" class="hero-img">
                        <img src="<?= ASSETS ?>images/slides/slide3.jpg" alt="GROUPE EICG 2025" class="hero-img">
                    </div>
                    <!-- BADGE FLOTTANT -->
                    <div class="floating-badge">
                        <i class="bi bi-award-fill"></i>
                        <div>
                            <strong>Culture de l'excellence</strong>
                            <small>Groupe EICG <?= ANNEE_ACADEMIQUE ?></small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================================
     SECTION DES TROIS VALEURS CARDINALES
================================================================ -->
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="row g-4">

            <!-- Rigueur -->
            <div class="col-md-4">
                <div class="value-item h-100">
                    <div class="value-icon"><i class="bi bi-stopwatch"></i></div>
                    <div>
                        <strong style="font-size: 1.15rem; color: var(--color-primary);">Rigueur</strong>
                        <p class="mb-0 small text-muted mt-1">
                            Nous garantisons cette qualité professionnelle la plus appréciée en entreprise. "faire
                            ce que l'on dit, et dire ce que l'on fait".
                        </p>
                    </div>
                </div>
            </div>

            <!-- Travail -->
            <div class="col-md-4">
                <div class="value-item h-100">
                    <div class="value-icon"><i class="bi bi-person-workspace"></i></div>
                    <div>
                        <strong style="font-size: 1.15rem; color: var(--color-primary);">Travail</strong>
                        <p class="mb-0 small text-muted mt-1">
                            Garant d'une reconnaissance, qu'elle soit personnelle ou professionnelle. Nous valorise
                            et participe à notre plein épanouissement.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Excellence -->
            <div class="col-md-4">
                <div class="value-item h-100">
                    <div class="value-icon"><i class="bi bi-award-fill"></i></div>
                    <div>
                        <strong style="font-size: 1.15rem; color: var(--color-primary);">Excellence</strong>
                        <p class="mb-0 small text-muted mt-1">
                            Pour être excellent, il faut donc être meilleur que les autres dans l'organisation de
                            ses objectifs à atteindre.
                        </p>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </section>
<!-- ================================================================
     SECTION FORMATIONS / PROGRAMMES
================================================================ -->
<section id="formations" class="section-padding bg-white" aria-labelledby="prog-title">
    <div class="container">

        <!-- EN-TÊTE DE SECTION -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Nos Formations</span>
            <h2 id="prog-title" class="section-title">Programmes & Cursus Professionnels</h2>
            <div class="section-divider" aria-hidden="true"></div>
            <p class="section-subtitle">
                Des parcours diplômants et des certifications d'excellence pour propulser votre carrière.
            </p>
        </div>

        <!-- CARTES FORMATIONS -->
        <div class="row g-4">

            <!-- Cursus BTS -->
            <div class="col-md-6 col-lg-4">
                <article class="prog-card h-100" aria-label="Programme BTS">
                      <div class="prog-card-badge">Inscription</div>
                    
                    <div class="prog-card-icon">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <h3 class="prog-card-title">BTS</h3>
                    <p class="prog-card-text">
                        Brevet de Technicien Supérieur. Une formation académique et technique solide en 2 ans pour
                        intégrer rapidement le marché du travail ou poursuivre en Licence.
                    </p>

                    <ul class="prog-features list-unstyled mb-4">
                        <li><i class="bi bi-check-circle-fill me-2"></i>Commerce & Vente</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Gestion d'Entreprise</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Mises en situations réelles</li>
                    </ul>
                    <a href="#contact" class="prog-link">
                        Voir plus <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </article>
            </div>

            <!-- Cursus Licence -->
            <div class="col-md-6 col-lg-4">
                <article class="prog-card prog-card--featured h-100" aria-label="Licence Professionnelle">
                    <div class="prog-card-badge">Inscription</div>
                    <div class="prog-card-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h3 class="prog-card-title">Licence Professionnelle</h3>
                    <p class="prog-card-text">
                        La licence professionnelle est conçue pour compléter et enrichir le parcours des étudiants
                        titulaires d'un Bac +2 en leur offrant une spécialisation adaptée aux besoins du marché...
                    </p>
                    <ul class="prog-features list-unstyled mb-4">
                        <li><i class="bi bi-check-circle-fill me-2"></i>Management et Gestion</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Marketing & Communication</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Projets collectifs & Stages</li>
                    </ul>
                    <a href="#contact" class="prog-link ">
                        Voir plus <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </article>
            </div>

            <!-- Cursus Master -->
            <div class="col-md-6 col-lg-4">
                <article class="prog-card h-100" aria-label="Master Pro">
                      <div class="prog-card-badge">Inscription</div>

                    <div class="prog-card-icon">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <h3 class="prog-card-title">Master Pro</h3>
                    <p class="prog-card-text">
                        Une formation professionnelle avec beaucoup de mises en situations et de projets collectifs,
                        des interventions d'entreprise au cœur des cours, le master « pro » joue tout son rôle et
                        offre de bonnes perspectives d'insertion et d'évolution professionnelle.
                    </p>
                    <ul class="prog-features list-unstyled mb-4">
                        <li><i class="bi bi-check-circle-fill me-2"></i>Interventions d'experts</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Mises en situation réelles</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Projets collectifs</li>
                    </ul>
                    <a href="#contact" class="prog-link">
                        Voir plus <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </article>
            </div>
        </div>

        <!-- STAGE / EMPLOI & CABINET INFORMATION -->
        <div class="pt-5 mt-4">
            <div class="row align-items-center g-5 mb-5">
                <div class="col-lg-6">
                    <span class="section-label">Accompagnement & Performance</span>
                    <h3 class="section-title text-start mb-3" style="color: var(--color-primary);">
                        Cabinet EICG – Excellence en Formation Professionnelle Continue
                    </h3>
                    <p class="about-text fw-bold text-accent mb-3">
                        Nos programmes de certification sont reconnus et délivrés par notre cabinet de formation,
                        accrédité.
                    </p>
                    <p class="about-text">
                        Le Cabinet EICG propose des formations professionnelles continues de qualité, adaptées aux
                        besoins des entreprises et des particuliers. Nos programmes certifiants et sur mesure visent
                        à développer les compétences et à accompagner les professionnels dans leur évolution, pour
                        réussir dans un marché du travail en constante mutation.
                    </p>
                    <div class="mt-4">
                        <a href="<?= HOME ?>inscription" class="btn btn-secondary-custom btn-lg">
                            <i class="bi bi-pencil-square me-2"></i>S'inscrire
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-info-item h-100 bg-light-custom border-2">
                        <div class="contact-detail">
                            <h4 style="font-size: 1.1rem; color: var(--color-primary); margin-bottom: 16px;">
                                <i class="bi bi-patch-check-fill text-accent me-2"></i>Nos Domaines d'Intervention &
                                Spécialités
                            </h4>
                            <ul class="prog-features list-unstyled row g-2">
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Droit, Fiscalité
                                </li>
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Langues Vivantes
                                </li>
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Management &
                                    Gestion</li>
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Assurance Qualité,
                                    Normes</li>
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Conduite de Projet
                                </li>
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Commerce & Vente
                                </li>
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Comptabilité &
                                    Finance</li>
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Transport et
                                    Logistique</li>
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Gestion des R.H.
                                    (GRH)</li>
                                <li class="col-md-6"><i class="bi bi-check-circle-fill me-2"></i>Technologies de
                                    l'Info</li>
                                <li class="col-12"><i class="bi bi-check-circle-fill me-2"></i>Capacité Individuelle
                                    & Dév. Personnel</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ================================================================
     SECTION EVENEMENT MARQUANT (HERO FOCUS)
================================================================ -->
<section class="section-padding bg-light-custom border-top border-bottom" aria-label="Evènement marquant">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="news-img-wrapper rounded-lg shadow-md" style="max-height: 380px;">
                    <img src="<?= ASSETS ?>images/even1.jpg" alt="Journée Internationale des droits de la femme"
                        class="img-fluid" style="width:100%; height:380px; object-fit:cover;"
                        onerror="this.onerror=null;this.src='https://placehold.co/600x400/c00000/ffffff?text=Journ%C3%A9e+des+droits+de+la+femme'">
                </div>
            </div>

            <div class="col-lg-6">
                <span class="badge bg-danger mb-3 py-2 px-3 text-white" style="letter-spacing:1px;">ÉVÈNEMENT
                    MARQUANT</span>
                <h2 class="section-title text-start mb-3" style="color: var(--color-primary);">
                    Journée Internationale des droits de la femme
                </h2>
                <p class="about-text fs-5 mb-4" style="color: var(--color-text);">
                    Le GROUPE EICG aux couleurs de la Journée Internationale des droits de la femme. Rejoignez-nous,
                    et Ensemble cultivons l'Excellence !!!
                </p>
                <a href="#actualites" class="btn btn-primary-custom btn-lg">
                    Voir plus <i class="bi bi-chevron-down ms-2"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- ================================================================
     SECTION ACTUALITÉS / ÉVÉNEMENTS
================================================================ -->
<section id="actualites" class="section-padding bg-white">

    <div class="container">

        <!-- HEADER -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Restez informés</span>
            <h2 class="section-title">Actualités & Événements</h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">
                Retrouvez les temps forts et rendez-vous du Groupe EICG.
            </p>
        </div>

        <!-- SLIDER -->
        <div class="swiper newsSwiper">

            <div class="swiper-wrapper">

                <!-- ITEM1 -->
                <div class="swiper-slide">

                    <article class="news-card">

                        <div class="news-img">
                            <img src="<?= ASSETS ?>images/even1.jpg" alt="Excellence 2022">
                            <span class="news-badge">Conférence</span>
                        </div>

                        <div class="news-body">

                            <div class="news-meta">
                                <span><i class="bi bi-calendar3"></i> 25 Février 2023</span>
                            </div>

                            <h3 class="news-title">
                                Lancement des Rendez-vous de l'Excellence
                            </h3>

                            <p class="news-text">
                                Cérémonie officielle marquant le début du programme
                                d'excellence académique.
                            </p>

                            <a href="#" class="news-link">
                                Voir plus <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </article>

                </div>
                <!-- ITEM 2-->
                <div class="swiper-slide">

                    <article class="news-card">

                        <div class="news-img">
                            <img src="<?= ASSETS ?>images/event2.png" alt="Excellence 2022">
                            <span class="news-badge">Conférence</span>
                        </div>

                        <div class="news-body">

                            <div class="news-meta">
                                <span><i class="bi bi-calendar3"></i> 25 Février 2023</span>
                            </div>

                            <h3 class="news-title">
                                Lancement des Rendez-vous de l'Excellence
                            </h3>

                            <p class="news-text">
                                Cérémonie officielle marquant le début du programme
                                d'excellence académique.
                            </p>

                            <a href="#" class="news-link">
                                Find out more <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </article>

                </div>
                <!-- ITEM 3-->
                <div class="swiper-slide">

                    <article class="news-card">

                        <div class="news-img">
                            <img src="<?= ASSETS ?>images/even3.jpg" alt="Excellence 2022">
                            <span class="news-badge">Conférence</span>
                        </div>

                        <div class="news-body">

                            <div class="news-meta">
                                <span><i class="bi bi-calendar3"></i> 25 Février 2023</span>
                            </div>

                            <h3 class="news-title">
                                Lancement des Rendez-vous de l'Excellence
                            </h3>

                            <p class="news-text">
                                Cérémonie officielle marquant le début du programme
                                d'excellence académique.
                            </p>

                            <a href="#" class="news-link">
                                Find out more <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </article>

                </div>
                <!-- ITEM 4-->
                <div class="swiper-slide">

                    <article class="news-card">

                        <div class="news-img">
                            <img src="<?= ASSETS ?>images/even4.jpg" alt="Journée de la femme">
                            <span class="news-badge">Social</span>
                        </div>

                        <div class="news-body">

                            <div class="news-meta">
                                <span><i class="bi bi-calendar3"></i> 12 Mars 2022</span>
                            </div>

                            <h3 class="news-title">
                                Journée Internationale des Droits de la Femme
                            </h3>

                            <p class="news-text">
                                Le GROUPE EICG célèbre les femmes dans un esprit
                                d'excellence et de leadership.
                            </p>

                            <a href="#" class="news-link">
                                En savoir plus <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </article>

                </div>

            </div>

            <!-- NAVIGATION -->
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>

            <!-- PAGINATION -->
            <div class="swiper-pagination"></div>

        </div>

    </div>

</section>
