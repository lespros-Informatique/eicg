<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Groupe EICG – École Internationale de Commerce et de Gestion. Agir pour développer la culture de l'excellence.">
    <meta name="keywords"
        content="Groupe EICG, EICG, commerce, gestion, BTS, Licence, Master, Data Analyst, école Bouaké">
    <meta name="author" content="Groupe EICG">
    <title><?= $data['title'] ?? "Groupe EICG | École Internationale de Commerce et de Gestion" ?></title>

     <link rel="icon" type="image/png" href="<?= ASSETS ?>images/logo-eicg.jpg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css"> -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?= ASSETS ?>css/style.css">
    <link rel="stylesheet" href="<?= ASSETS ?>css/anime.css">
</head>

<body>
    <!-- EICG Loader -->
    <div id="eicg-loader" class="eicg-loader" aria-hidden="true">
        <div class="eicg-loader__content">
            <div class="eicg-loader__circle-wrap">
                <span class="eicg-loader__circle" aria-hidden="true"></span>
                <span class="eicg-loader__ripple eicg-loader__ripple--1" aria-hidden="true"></span>
                <span class="eicg-loader__ripple eicg-loader__ripple--2" aria-hidden="true"></span>
                <span class="eicg-loader__ripple eicg-loader__ripple--3" aria-hidden="true"></span>
            </div>
            <p class="eicg-loader__brand">GROUPE EICG</p>
            <p class="eicg-loader__tagline">Commerce &amp; Gestion</p>
        </div>
    </div>

    <?php include __DIR__ . '/includes/navbar.php'; ?>
    <?php include $viewFile; ?>
    <?php include __DIR__ . '/includes/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script> -->
    <script src="<?= ASSETS ?>js/notify.js"></script>
    </script>
    <script>
        const LINK = '<?= LINK ?>';
        const HOME_URL = '<?= HOME ?>';
    </script>
    <script src="<?= ASSETS ?>js/module_inscription.js"></script>
    <script src="<?= ASSETS ?>js/loader.js"></script>
    <script src="<?= ASSETS ?>js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>

</html>