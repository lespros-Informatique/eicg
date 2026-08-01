<!-- ================================================================
      SECTION HERO – Galeries
================================================================================ -->
<section id="hero" class="hero-section" aria-label="Galeries EICG">
    <div class="container">
        <div class="row align-items-center min-vh-hero">

            <!-- CONTENU TEXTE -->
            <div class="col-lg-7 col-xl-6">
                <div class="hero-content">
                    <span class="hero-badge">Médiathèque</span>
                    <h1 class="hero-title">
                        Galeries <br>
                        <span class="text-accent"
                            style="font-size: 0.65em; font-weight: 600; display: block; margin-top: 5px;">
                            Photos & Vidéos
                        </span>
                    </h1>
                    <p class="hero-description">
                        Découvrez les moments forts de la vie étudiante à l'EICG à travers nos 
                        galeries photos et vidéos. Parcourez les événements, les activités 
                        pédagogiques et les souvenirs de nos étudiants.
                    </p>
                    <div class="hero-actions d-flex flex-wrap gap-3 mt-4">
                        <a href="#galeries-photos" class="btn btn-secondary-custom btn-lg">
                            <i class="bi bi-images me-2"></i>Galeries Photos
                        </a>
                        <a href="#galeries-videos" class="btn btn-outline-custom btn-lg">
                            <i class="bi bi-play-circle-fill me-2"></i>Galeries Vidéos
                        </a>
                    </div>
                </div>
            </div>

            <!-- IMAGE / VISUEL HERO -->
             
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-end">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-img-wrapper">
                        <img src="<?= ASSETS ?>images/eicg/1.jpeg" alt="Galeries EICG">
                    </div>
                    <!-- BADGE FLOTTANT -->
                    <div class="floating-badge">
                        <i class="bi bi-camera-fill"></i>
                        <div>
                            <strong>Mémoires</strong>
                            <small>Années 2023-2026</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================================
      SECTION GALERIES PHOTOS
================================================================================ -->
<section id="galeries-photos" class="section-padding bg-white reveal reveal-zoom" aria-labelledby="photos-title">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-label">Galerie Photos</span>
            <h2 id="photos-title" class="section-title">Moments en Images</h2>
            <div class="section-divider" aria-hidden="true"></div>
            <p class="section-subtitle">
                Les événements et la vie étudiante à l'EICG.
            </p>
        </div>

        <?php if (!empty($galeriesPhotos)): ?>
            <div class="row g-4">
                <?php foreach ($galeriesPhotos as $galerie): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="prog-card h-100" aria-label="<?= htmlspecialchars($galerie['titre_galerie']) ?>">
                            <div class="prog-card-badge"><?= count($galerie['medias']) ?> photos</div>
                            <div class="prog-card-icon">
                                <i class="bi bi-images"></i>
                            </div>
                            <h3 class="prog-card-title"><?= htmlspecialchars($galerie['titre_galerie']) ?></h3>
                            <?php if (!empty($galerie['medias'])): ?>
                                <div class="gallery-preview mt-3">
                                    <div class="row g-2">
                                        <?php 
                                        $previewMedias = array_slice($galerie['medias'], 0, 4);
                                        foreach ($previewMedias as $media): 
                                        ?>
                                            <div class="col-3">
                                                <div class="gallery-thumb">
                                                    <img src=""
                                                         onerror="this.onerror=null;this.src='https://placehold.co/100x100/18385f/ffffff?text=Photo'">
                                                    
                                                         <!-- <img src="<?= ASSETS ?>images/galeries/photos/<?= htmlspecialchars($media['chemin_media']) ?>" 
                                                         alt="<?= htmlspecialchars($media['titre_media'] ?? '') ?>"
                                                         onerror="this.onerror=null;this.src='https://placehold.co/100x100/18385f/ffffff?text=Photo'"> -->
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <a href="<?= HOME ?>galerie/<?= urlencode($galerie['code_galerie']) ?>" class="prog-link mt-auto">
                                Voir la galerie <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-images" style="font-size: 3rem; color: var(--color-secondary);"></i>
                </div>
                <h4>Aucune galerie photo disponible</h4>
                <p class="text-muted">Les galeries photos seront bientôt ajoutées.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ================================================================
      SECTION GALERIES VIDÉOS
================================================================================ -->
<section id="galeries-videos" class="section-padding bg-light-custom reveal reveal-left" aria-labelledby="videos-title">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-label">Galerie Vidéos</span>
            <h2 id="videos-title" class="section-title">Vidéos & Résumés</h2>
            <div class="section-divider" aria-hidden="true"></div>
            <p class="section-subtitle">
                Revivez les événements et activités marquants de l'EICG.
            </p>
        </div>

        <?php if (!empty($galeriesVideos)): ?>
            <div class="row g-4">
                <?php foreach ($galeriesVideos as $galerie): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="prog-card h-100" aria-label="<?= htmlspecialchars($galerie['titre_galerie']) ?>">
                            <div class="prog-card-badge"><?= count($galerie['medias']) ?> vidéos</div>
                            <div class="prog-card-icon">
                                <i class="bi bi-play-circle-fill"></i>
                            </div>
                            <h3 class="prog-card-title"><?= htmlspecialchars($galerie['titre_galerie']) ?></h3>
                            <?php if (!empty($galerie['medias'])): ?>
                                <div class="video-preview mt-3">
                                    <div class="position-relative">
                                        <img src="" 
                                             alt="Miniature" class="img-fluid rounded-lg"
                                             style="aspect-ratio: 16/9; object-fit: cover;"
                                             onerror="this.onerror=null;this.src='https://placehold.co/600x340/18385f/ffffff?text=Vidéo'">
                                        
                                             <!-- <img src="" 
                                             alt="Miniature" class="img-fluid rounded-lg"
                                             style="aspect-ratio: 16/9; object-fit: cover;"
                                             onerror="this.onerror=null;this.src='https://placehold.co/600x340/18385f/ffffff?text=Vidéo'">
                                              -->
                                        <div class="video-play-overlay">
                                            <i class="bi bi-play-circle-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <a href="<?= HOME ?>galerie/<?= urlencode($galerie['code_galerie']) ?>" class="prog-link mt-auto">
                                Voir les vidéos <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-play-circle" style="font-size: 3rem; color: var(--color-secondary);"></i>
                </div>
                <h4>Aucune galerie vidéo disponible</h4>
                <p class="text-muted">Les galeries vidéos seront bientôt ajoutées.</p>
            </div>
        <?php endif; ?>
    </div>
</section>