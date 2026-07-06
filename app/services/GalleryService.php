<?php

namespace App\Services;

use App\Models\Factory;
use TABLES;

class GalleryService
{
    public static function getActiveGaleries($type = null)
    {
        $fc = new Factory();
        
        if ($type) {
            return $fc->raw("SELECT * FROM galeries WHERE type_galerie = ? AND statut_galerie = 'actif' ORDER BY created_at_galerie DESC", [$type]);
        }
        
        return $fc->raw("SELECT * FROM galeries WHERE statut_galerie = 'actif' ORDER BY created_at_galerie DESC");
    }

    public static function getMediasByGalerie($codeGalerie)
    {
        $fc = new Factory();
        return $fc->raw(
            "SELECT * FROM galerie_medias WHERE galerie_code = ? AND statut_media = 'actif' ORDER BY ordre_media ASC, created_at_media DESC",
            [$codeGalerie]
        );
    }

    public static function getGalerieWithMedias($type = null)
    {
        $fc = new Factory();
        $galeries = self::getActiveGaleries($type);
        
        foreach ($galeries as &$galerie) {
            $galerie['medias'] = self::getMediasByGalerie($galerie['code_galerie']);
        }
        
        return $galeries;
    }

    public static function getPhotoGaleries()
    {
        return self::getGalerieWithMedias('photo');
    }

    public static function getVideoGaleries()
    {
        return self::getGalerieWithMedias('video');
    }
}