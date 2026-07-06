<?php

namespace App\Services;

class ApplicationService
{

    /**
     * Formater les données des applications pour l'accueil
     * @param array $applications Liste des applications depuis la DB
     * @return string HTML formaté pour l'affichage
     */
    public static function appsDataService($applications)
    {
        $output = "";

        if (empty($applications)) {
            $output .= '
            <div class="col-12 text-center">
                <p class="text-muted">Aucune application disponible pour le moment.</p>
            </div>';
            return $output;
        }

        $delay = 0.2;
        foreach ($applications as $app) :
            $image = $app['image_application'] ?? 'img/service-1.jpg';
            $icon = $app['icon_application'] ?? 'box-open';
            $libelle = $app['libelle_application'] ?? 'Application';
            $description = $app['description_application'] ?? 'Description non disponible';
            $slug = $app['slug_application'] ?? '#';
            
            // Rating et nombre d'avis
            $rating = isset($app['rating_application']) ? floatval($app['rating_application']) : 5.0;
            $ratingCount = isset($app['rating_count_application']) ? intval($app['rating_count_application']) : 0;
            
            // Récupérer le prix le plus bas depuis type_abonnements
            $prix = self::getMinPrice($app['code_application']);
            
            // Générer les étoiles
            $starsHtml = self::generateStars($rating, $ratingCount);

            $output .= '
            <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="' . $delay . 's">
                <div class="service-item h-100">
                    <div class="service-img">
                        <img src="' . ROOT_EXTERNE . $image . '" class="img-fluid rounded-top w-100" alt="' . htmlspecialchars($libelle) . '" style="height: 200px; object-fit: cover;">
                    </div>
                    <div class="rounded-bottom p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="service-icon bg-primary rounded-circle p-2 me-3">
                                <i class="fas fa-' . $icon . ' text-white fa-2x"></i>
                            </div>
                            <div>
                                <a href="' . url('apps/' . $slug) . '" class="h4 d-inline-block">' . htmlspecialchars($libelle) . '</a>
                            </div>
                        </div>
                        <p class="mb-3">' . htmlspecialchars($description) . '</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="text-muted small">À partir de</span>
                                <h4 class="text-primary mb-0">' . number_format($prix, 0, ',', ' ') . ' <small class="text-muted">FCFA/mois</small></h4>
                            </div>
                            <div class="rating">
                                ' . $starsHtml . '
                            </div>
                        </div>
                        <a class="btn btn-primary rounded-pill py-2 px-4 w-100" href="' . url('apps/' . $slug) . '">Voir les détails</a>
                    </div>
                </div>
            </div>';

            // Incrémenter le délai pour l'animation
            $delay += 0.2;
            if ($delay > 0.8) $delay = 0.2;

        endforeach;

        return $output;
    }

    /**
     * Générer le HTML des étoiles de rating
     * @param float $rating Note sur 5
     * @param int $count Nombre d'avis
     * @return string HTML des étoiles
     */
    private static function generateStars($rating, $count = 0)
    {
        $fullStars = floor($rating);
        $hasHalfStar = ($rating - $fullStars) >= 0.5;
        $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);
        
        $html = '';
        
        // Étoiles pleines
        for ($i = 0; $i < $fullStars; $i++) {
            $html .= '<i class="fas fa-star text-warning"></i>';
        }
        
        // Étoile half
        if ($hasHalfStar) {
            $html .= '<i class="fas fa-star-half-alt text-warning"></i>';
        }
        
        // Étoiles vides
        for ($i = 0; $i < $emptyStars; $i++) {
            $html .= '<i class="far fa-star text-warning"></i>';
        }
        
        // Nombre d'avis
        if ($count > 0) {
            $html .= '<span class="small text-muted">(' . $count . ')</span>';
        }
        
        return $html;
    }

    /**
     * Récupérer le prix minimum d'une application
     * @param string $applicationCode Code de l'application
     * @return float Prix minimum
     */
    private static function getMinPrice($applicationCode)
    {
        $model = new \App\Models\Factory();
        $result = $model->raw(
            "SELECT MIN(prix_type_abonnement) as min_price FROM type_abonnements WHERE application_code = ? AND etat_type_abonnement = 1",
            [$applicationCode]
        );
        
        if (!empty($result) && isset($result[0]['min_price'])) {
            return floatval($result[0]['min_price']);
        }
        
        return 0;
    }

    /**
     * Formater une seule application pour le détail
     * @param array $application Données de l'application
     * @return string HTML formaté
     */
    public static function appDetailService($application)
    {
        if (empty($application)) {
            return '<div class="alert alert-danger">Application non trouvée.</div>';
        }

        $image = $application['image_application'] ?? 'img/service-1.jpg';
        $icon = $application['icon_application'] ?? 'box-open';
        $libelle = $application['libelle_application'] ?? 'Application';
        $description = $application['description_application'] ?? '';
        $link = $application['link_application'] ?? '#';
        $video = $application['link_video_application'] ?? '';

        return [
            'libelle' => $libelle,
            'description' => $description,
            'image' => $image,
            'icon' => $icon,
            'link' => $link,
            'video' => $video
        ];
    }

    /**
     * Récupérer les types d'abonnements pour une application
     * @param string $applicationCode Code de l'application
     * @return array Liste des types d'abonnements
     */
    public static function getTypeAbonnements($applicationCode)
    {
        $model = new \App\Core\Model();
        return $model->raw(
            "SELECT * FROM type_abonnements WHERE application_code = ? AND etat_type_abonnement = 1",
            [$applicationCode]
        );
    }
}
