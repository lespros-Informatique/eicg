<!-- ================================================================
      SECTION HERO – Détails Galerie
================================================================================ -->
<section id="hero" class="hero-section" aria-label="Détails Galerie">
    <div class="container">
        <div class="row align-items-center min-vh-hero">
            <div class="col-lg-7 col-xl-6">
                <div class="hero-content">
                    <span class="hero-badge">Galerie</span>
                    <h1 class="hero-title">
                        <?= htmlspecialchars($galerie['titre_galerie']) ?>
                    </h1>
                    <p class="hero-description">
                        <?= htmlspecialchars($galerie['description_galerie'] ?? 'Découvrez les médias de cette galerie') ?>
                    </p>
                    <div class="hero-actions d-flex flex-wrap gap-3 mt-4">
                        <a href="<?= HOME ?>galerie" class="btn btn-outline-custom btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Retour aux galeries
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-end">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-img-wrapper">
                        <?php if ($galerie['type_galerie'] === 'photo' && !empty($medias)): ?>
                            <img src="<?= ASSETS ?>images/galeries/photos/<?= htmlspecialchars($medias[0]['chemin_media']) ?>" 
                                 alt="Couverture galerie" class="tail-img">
                        <?php else: ?>
                            <img src="<?= ASSETS ?>images/slides/slide1.jpg" alt="Galeries EICG" class="tail-img">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================================================================
      SECTION MEDIAS
================================================================================ -->
<section class="section-padding bg-white" aria-labelledby="medias-title">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-label"><?= ucfirst($galerie['type_galerie']) === 'photo' ? 'Photos' : 'Vidéos' ?></span>
            <h2 id="medias-title" class="section-title"><?= htmlspecialchars($galerie['titre_galerie']) ?></h2>
            <div class="section-divider" aria-hidden="true"></div>
            <p class="section-subtitle">
                <?= count($medias) ?> élément(s) dans cette galerie
            </p>
        </div>

        <?php if ($galerie['type_galerie'] === 'photo'): ?>
            <div class="row g-4">
                <?php foreach ($medias as $media): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="gallery-item">
                            <a href="<?= ASSETS ?>images/galeries/photos/<?= htmlspecialchars($media['chemin_media']) ?>" 
                               data-bs-toggle="modal" data-bs-target="#lightboxModal"
                               data-src="<?= ASSETS ?>images/galeries/photos/<?= htmlspecialchars($media['chemin_media']) ?>"
                               data-title="<?= htmlspecialchars($media['titre_media'] ?? '') ?>">
                                <img src="<?= ASSETS ?>images/galeries/photos/<?= htmlspecialchars($media['chemin_media']) ?>" 
                                     alt="<?= htmlspecialchars($media['titre_media'] ?? '') ?>"
                                     onerror="this.onerror=null;this.src='https://placehold.co/300x200/18385f/ffffff?text=Photo'">
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($medias as $media): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="prog-card h-100">
                            <div class="position-relative">
                                <img src="<?= ASSETS ?>images/galeries/videos/<?= htmlspecialchars($media['miniature_media'] ?? $media['chemin_media']) ?>" 
                                     alt="Miniature" class="img-fluid rounded-lg"
                                     style="aspect-ratio: 16/9; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='https://placehold.co/600x340/18385f/ffffff?text=Vidéo'">
                                <div class="video-play-overlay">
                                    <i class="bi bi-play-circle-fill"></i>
                                </div>
                            </div>
                            <div class="p-3">
                                <h5 class="mb-1"><?= htmlspecialchars($media['titre_media'] ?? 'Vidéo') ?></h5>
                                <?php if (!empty($media['description_media'])): ?>
                                    <p class="text-muted small mb-0"><?= htmlspecialchars($media['description_media']) ?></p>
                                <?php endif; ?>
                                <button class="btn btn-primary-custom btn-sm mt-2" 
                                        data-bs-toggle="modal" data-bs-target="#videoModal"
                                        data-video-src="<?= ASSETS ?>images/galeries/videos/<?= htmlspecialchars($media['chemin_media']) ?>">
                                    <i class="bi bi-play-fill me-1"></i>Regarder
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($medias)): ?>
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-<?= $galerie['type_galerie'] === 'photo' ? 'images' : 'play-circle' ?>" style="font-size: 3rem; color: var(--color-secondary);"></i>
                </div>
                <h4>Aucun média disponible</h4>
                <p class="text-muted">Cette galerie ne contient pas encore de contenu.</p>
                <a href="<?= HOME ?>galerie" class="btn btn-outline-custom mt-3">Retour aux galeries</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ================================================================
      LIGHTBOX MODAL POUR PHOTOS
================================================================================ -->
<?php if ($galerie['type_galerie'] === 'photo'): ?>
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-labelledby="lightboxModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body text-center">
                <img id="lightboxImage" src="" alt="" class="img-fluid rounded-lg" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ================================================================
      VIDEO MODAL POUR VIDÉOS
================================================================================ -->
<?php if ($galerie['type_galerie'] === 'video'): ?>
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="videoModalLabel">Vidéo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="ratio ratio-16x9">
                    <video id="videoPlayer" controls class="w-100">
                        <source src="" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture vidéo.
                    </video>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>

   const videoModal = document.getElementById("videoModal");

if (videoModal) {

    videoModal.addEventListener("show.bs.modal", function (event) {

        const button = event.relatedTarget;

        const src = button.getAttribute("data-video-src");

        const player = document.getElementById("videoPlayer");

        player.querySelector("source").src = src;

        player.load();

    });

    videoModal.addEventListener("hidden.bs.modal", function () {

        const player = document.getElementById("videoPlayer");

        player.pause();

        player.currentTime = 0;

        player.querySelector("source").src = "";

        player.load();

    });

}

</script>