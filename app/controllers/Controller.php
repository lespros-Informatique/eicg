<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\MainController;
use App\Core\Model;
use App\Models\Factory;
use App\Services\Service;
use TABLES;

class Controller extends MainController
{

     /**
     * ------------------------------------------------------------------------
     * **********************************************************************
     * * SEXION POUR LES VUES
     * SEXION POUR LES VIEWS
     * **********************************************************************
     * --------------------------------------------------------------------------
     */

public function index()
     {
         return $this->view('home', ['title' => 'Groupe EICG | École Internationale de Commerce et de Gestion']);
     }

     public function about()
     {
         return $this->view('about', ['title' => 'À PROPOS | GROUPE EICG | École Internationale de Commerce et de Gestion']);
     }
     public function cabinet()
     {
         return $this->view('cabinet', ['title' => 'CABINET | GROUPE EICG | École Internationale de Commerce et de Gestion']);
     }

     public function contact()
     {
         return $this->view('contact', ['title' => 'CONTACT | GROUPE EICG | École Internationale de Commerce et de Gestion']);
     }

public function inscription()
      {
          return $this->view('inscription', ['title' => 'INSCRIPTION | GROUPE EICG | École Internationale de Commerce et de Gestion']);
      }

public function espace()
       {
           return $this->view_espace('espace', ['title' => 'MON ESPACE | GROUPE EICG | École Internationale de Commerce et de Gestion']);
       }

    public function espaceDashboard()
       {
           return $this->view_espace('dashbord', ['title' => 'TABLEAU DE BORD | GROUPE EICG | École Internationale de Commerce et de Gestion']);
       }

public function galerie()
        {
            $galeriesPhotos = \App\Services\GalleryService::getPhotoGaleries();
            $galeriesVideos = \App\Services\GalleryService::getVideoGaleries();
            
            return $this->view('galerie', [
                'title' => 'GALERIES | GROUPE EICG | École Internationale de Commerce et de Gestion',
                'galeriesPhotos' => $galeriesPhotos,
                'galeriesVideos' => $galeriesVideos
            ]);
        }

        public function galerieDetail($code)
        {
            $fc = new Factory();
            $galerie = $fc->find(TABLES::GALERIES, 'code_galerie', urldecode($code));
            
            if (!$galerie) {
                return $this->view('error', ['title' => 'Page non trouvée', 'message' => 'Cette galerie n\'existe pas']);
            }
            
            $medias = \App\Services\GalleryService::getMediasByGalerie($galerie['code_galerie']);
            
            return $this->view('galerie_detail', [
                'title' => $galerie['titre_galerie'] . ' | GALERIES',
                'galerie' => $galerie,
                'medias' => $medias
            ]);
        }


      /**
     * ------------------------------------------------------------------------
     * **********************************************************************
     * * SEXION POUR LES REQUESTS AJAX
     * SEXION POUR LES AJAX REQUESTS
     * **********************************************************************
     * --------------------------------------------------------------------------
     */
    
    
public function test()
    {
        echo json_encode(["status" => "success", "message" => "test"]);
    }

    public function datalisteCycles()
    {
        $cycles = \App\Services\InscriptionService::dataListeCycles();
        echo json_encode(["code" => 200, "data" => $cycles]);
    }

    public function datalisteFilieres()
    {
        $_POST = sanitizePostData($_POST);
        $cycle_code = $_POST['cycle_code'] ?? null;
        if ($cycle_code) {
            $filieres = \App\Services\InscriptionService::dataListeFilieres($cycle_code);
            echo json_encode(["code" => 200, "data" => $filieres]);
        } else {
            echo json_encode(["code" => 400, "message" => "Cycle requis"]);
        }
    }

    public function datalisteNiveaux()
    {
        $_POST = sanitizePostData($_POST);
        $filiere_code = $_POST['filiere_code'] ?? null;
        if ($filiere_code) {
            $niveaux = \App\Services\InscriptionService::dataListeNiveaux($filiere_code);
            echo json_encode(["code" => 200, "data" => $niveaux]);
        } else {
            echo json_encode(["code" => 400, "message" => "Filière requise"]);
        }
    }

    public function datalisteClasses()
    {
        $_POST = sanitizePostData($_POST);
        $niveau_code = $_POST['niveau_code'] ?? null;
        $filiere_code = $_POST['filiere_code'] ?? null;
        if ($niveau_code && $filiere_code) {
            $classes = \App\Services\InscriptionService::dataListeClasses($niveau_code, $filiere_code);
            echo json_encode(["code" => 200, "data" => $classes]);
        } else {
            echo json_encode(["code" => 400, "message" => "Niveau et filière requis"]);
        }
    }

    private function handlePhotoUpload(array $file): array
    {
        $uploadDir = __DIR__ . '/../../public/assets/uploads/etudiants/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Erreur lors du téléchargement de la photo.'];
        }

        $maxSize = 5 * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'La photo ne doit pas dépasser 5 Mo.'];
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $finfo = new \finfo(\FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!in_array($mime, $allowed)) {
            return ['success' => false, 'message' => 'Format de photo non autorisé. Utilisez JPG, PNG ou WEBP.'];
        }

        if ($mime === 'image/jpeg') {
            $ext = 'jpg';
        } elseif ($mime === 'image/png') {
            $ext = 'png';
        } elseif ($mime === 'image/webp') {
            $ext = 'webp';
        } else {
            $ext = 'jpg';
        }

        $filename = uniqid('photo_', true) . '.' . $ext;
        $target = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return ['success' => false, 'message' => 'Impossible d\'enregistrer la photo.'];
        }

        return ['success' => true, 'filename' => $filename];
    }

    public function submitInscription()
    {
        $_POST = sanitizePostData($_POST);
        try {
            $required = ['nom', 'prenom', 'telephone', 'date_naissance', 'lieu_naissance', 'sexe', 'nationalite', 'lieu_residence', 'piece_identite', 'numero_cni', 'classe'];
            foreach ($required as $field) {
                if (empty($_POST[$field])) {
                    echo json_encode(["code" => 400, "message" => "Le champ $field est obligatoire"]);
                    return;
                }
            }

            if (empty($_FILES['photo_etudiant']['name'])) {
                echo json_encode(["code" => 400, "message" => "La photo d'identité est obligatoire"]);
                return;
            }

            $fc = new Factory();

            if (!empty($_POST['email']) && !Model::isValidEmail($_POST['email'])) {
                echo json_encode(["code" => 400, "message" => "Adresse email invalide"]);
                return;
            }

            if (!empty($_POST['email']) && $fc->verif(TABLES::ETUDIANTS, "email_etudiant", $_POST['email'])) {
                echo json_encode(["code" => 400, "message" => "Cet email est déjà utilisé"]);
                return;
            }

            $phone = preg_replace('/\s/', '', $_POST['telephone']);
            if (!preg_match('/^(01|05|07)\d{8}$/', $phone)) {
                echo json_encode(["code" => 400, "message" => "Le téléphone doit commencer par 01, 05 ou 07 et contenir 10 chiffres"]);
                return;
            }

            $birthDate = new \DateTime($_POST['date_naissance']);
            if ($birthDate > new \DateTime()) {
                echo json_encode(["code" => 400, "message" => "La date de naissance ne peut pas être future"]);
                return;
            }

            if ($fc->verif(TABLES::ETUDIANTS, "telephone_etudiant", $phone)) {
                echo json_encode(["code" => 400, "message" => "Ce numéro de téléphone est déjà utilisé"]);
                return;
            }

            $photoResult = $this->handlePhotoUpload($_FILES['photo_etudiant']);
            if (!$photoResult['success']) {
                echo json_encode(["code" => 400, "message" => $photoResult['message']]);
                return;
            }
            $photo_etudiant = $photoResult['filename'];

            $code_etudiant = $fc->generateCode(TABLES::ETUDIANTS, "code_etudiant", "ETUD-", 8);
            $matricule_etudiant = "BTS".date('Y').date('Ymdhms');
            $code_inscription = $fc->generateCode(TABLES::INSCRIPTIONS, "code_inscription", "INSC-", 8);

            $cycle_code = $_POST['cycle'] ?? null;
            $affectation_etat = null;
            $cycle = $fc->find('cycles', 'code_cycle', $cycle_code);
            if ($cycle && isset($cycle['libelle_cycle']) && strcasecmp($cycle['libelle_cycle'], 'BTS') === 0) {
                if (empty($_POST['affectation_etat']) || !in_array($_POST['affectation_etat'], ['oui', 'non'])) {
                    echo json_encode(["code" => 400, "message" => "L'affectation est obligatoire pour ce cycle."]);
                    return;
                }
                $affectation_etat = $_POST['affectation_etat'];
            }

            $data_etudiant = [
                'code_etudiant'      => $code_etudiant,
                'matricule_etudiant' => $matricule_etudiant,
                'nom_etudiant'       => strtoupper($_POST['nom']),
                'prenom_etudiant'    => ucfirst($_POST['prenom']),
                'email_etudiant'     => !empty($_POST['email']) ? strtolower($_POST['email']) : '',
                'telephone_etudiant' => $phone,
                'date_naissance_etudiant' => $_POST['date_naissance'],
                'lieu_naissance_etudiant' => $_POST['lieu_naissance'],
                'sexe_etudiant'      => $_POST['sexe'],
                'nationalite_etudiant' => $_POST['nationalite'],
                'lieu_residence_etudiant' => $_POST['lieu_residence'],
                'photo_etudiant'     => $photo_etudiant,
                'numero_cni'         => $_POST['numero_cni'],
                'etablissement_code' => 'EICG001',
                'user_code'          => 'USR001',
                'created_at_etudiant' => Model::dateActuelle(),
                'statut_etudiant'    => 'actif'
            ];

            $data_inscription = [
                'code_inscription'   => $code_inscription,
                'etudiant_code'      => $code_etudiant,
                'classe_code'        => $_POST['classe'],
                'etablissement_code' => 'EICG001',
                'user_code'          => 'USR001',
                'annee_code'         => $_POST['annee'] ?? '2026-2027',
                'created_at_inscription' => Model::dateActuelle(),
                'statut_inscription' => 'valide',
                'affectation_etat'   => $affectation_etat
            ];

            if ($fc->create(TABLES::ETUDIANTS, $data_etudiant) && $fc->create(TABLES::INSCRIPTIONS, $data_inscription)) {
                if (!empty($_POST['email'])) {
                    $this->SendMail(
                        strtolower($_POST['email']), 'Inscription','welcome', 
                         [
                            'logo' => 'https://moncarnet.dndcorporations.com/assets/img/eicg/logo-eicg.jpg', 
                            'nom' => $_POST['nom'].' '. $_POST['prenom'], 
                            'email' => strtolower($_POST['email']),
                            'matricule' => $matricule_etudiant
                            ]);
                }
                echo json_encode(["code" => 200, "message" => "Inscription enregistrée avec succès"]);
            } else {
                echo json_encode(["code" => 500, "message" => "Échec d'enregistrement"]);
            }
        } catch (\Exception $e) {
            echo json_encode(["code" => 500, "message" => "Erreur serveur: " . $e->getMessage()]);
        }
    }

    public function searchReinscription()
    {
        $_POST = sanitizePostData($_POST);
        $matricule = $_POST['matricule'] ?? null;
        
        if (empty($matricule)) {
            echo json_encode(["code" => 400, "message" => "Matricule requis"]);
            return;
        }

        $student = \App\Services\InscriptionService::getStudentByMatricule($matricule);
        
        if (!$student) {
            echo json_encode(["code" => 404, "message" => "Aucun étudiant trouvé avec ce matricule"]);
            return;
        }

        $lastInscription = \App\Services\InscriptionService::getLastInscription($student['code_etudiant']);
        
        echo json_encode([
            "code" => 200,
            "data" => [
                "student" => $student,
                "last_inscription" => $lastInscription
            ]
        ]);
    }

public function submitReinscription()
     {
         $_POST = sanitizePostData($_POST);
         try {
             $required = ['etudiant_code', 'classe', 'numero_cni'];
             foreach ($required as $field) {
                 if (empty($_POST[$field])) {
                     echo json_encode(["code" => 400, "message" => "Le champ $field est obligatoire"]);
                     return;
                 }
             }

             $fc = new Factory();
             $etudiant_code = $_POST['etudiant_code'];
             $classe_code = $_POST['classe'];
             $annee_code = $_POST['annee'] ?? '2027-2028';

             $etudiant = $fc->find(TABLES::ETUDIANTS, 'code_etudiant', $etudiant_code);
             if (!$etudiant) {
                 echo json_encode(["code" => 404, "message" => "Étudiant introuvable"]);
                 return;
             }

             if ($fc->verif(TABLES::INSCRIPTIONS, 'etudiant_code', $etudiant_code)) {
                 $existing = $fc->getFieldsForParams(TABLES::INSCRIPTIONS, ['etudiant_code' => $etudiant_code, 'annee_code' => $annee_code]);
                 if ($existing) {
                     echo json_encode(["code" => 400, "message" => "Cet étudiant est déjà inscrit pour l'année $annee_code"]);
                     return;
                 }
             }

             $code_inscription = $fc->generateCode(TABLES::INSCRIPTIONS, "code_inscription", "INSC-", 8);

             $data_inscription = [
                 'code_inscription'   => $code_inscription,
                 'etudiant_code'      => $etudiant_code,
                 'classe_code'        => $classe_code,
                 'etablissement_code' => 'EICG001',
                 'user_code'          => 'USR001',
                 'annee_code'         => $annee_code,
                 'created_at_inscription' => Model::dateActuelle(),
                 'statut_inscription' => 'valide'
             ];

             if ($fc->create(TABLES::INSCRIPTIONS, $data_inscription)) {
                 echo json_encode(["code" => 200, "message" => "Réinscription enregistrée avec succès"]);
             } else {
                 echo json_encode(["code" => 500, "message" => "Échec de la réinscription"]);
             }
         } catch (\Exception $e) {
             echo json_encode(["code" => 500, "message" => "Erreur serveur: " . $e->getMessage()]);
         }
     }

    public function searchEspace()
    {
        header('Content-Type: application/json');
        $_POST = sanitizePostData($_POST);
        $matricule = $_POST['matricule'] ?? null;
        
        if (empty($matricule)) {
            echo json_encode(["code" => 400, "message" => "Matricule requis"]);
            return;
        }

        $fc = new Factory();
        
        // Trouver l'étudiant par matricule
        $student = $fc->find(TABLES::ETUDIANTS, 'matricule_etudiant', $matricule);
        
        if (!$student) {
            echo json_encode(["code" => 404, "message" => "Aucun étudiant trouvé avec ce matricule"]);
            return;
        }

        // Récupérer la dernière inscription avec détails de la classe
        $inscription = \App\Services\InscriptionService::getLastInscription($student['code_etudiant']);
        
        // Récupérer les paiements
        $paiements = \App\Services\InscriptionService::getStudentPayments($student['code_etudiant']);

        // Récupérer l'emploi du temps si inscription trouvée
        $emploisTemps = [];
        if ($inscription && isset($inscription['classe_code'])) {
            try {
                $emploisTemps = \App\Services\InscriptionService::getStudentEmploisDuTemps($inscription['classe_code']);
            } catch (\Throwable $e) {
                $emploisTemps = [];
            }
        }

        // Récupérer les informations parents/tuteur
        $parent = $fc->find('parents', 'etudiant_code', $student['code_etudiant']);

        // Récupérer les documents de l'étudiant
        $documents = [];
        try {
            $documents = \App\Services\InscriptionService::getStudentDocuments($student['code_etudiant']);
        } catch (\Throwable $e) {
            $documents = [];
        }

        echo json_encode([
            "code" => 200,
            "data" => [
                "student" => $student,
                "inscription" => $inscription,
                "paiements" => $paiements,
                "emplois_temps" => $emploisTemps,
                "parent" => $parent,
                "documents" => $documents
            ]
        ]);
    }

    public function saveParentInfo()
    {
        header('Content-Type: application/json');
        $_POST = sanitizePostData($_POST);
        
        $etudiant_code = $_POST['etudiant_code'] ?? null;
        if (empty($etudiant_code)) {
            echo json_encode(["code" => 400, "message" => "Code étudiant requis"]);
            return;
        }

        $fc = new Factory();
        $existing = $fc->find('parents', 'etudiant_code', $etudiant_code);
        
        $data = [
            'etudiant_code' => $etudiant_code,
            'nom_pere' => $_POST['nom_pere'] ?? null,
            'telephone_pere' => $_POST['telephone_pere'] ?? null,
            'profession_pere' => $_POST['profession_pere'] ?? null,
            'nom_mere' => $_POST['nom_mere'] ?? null,
            'telephone_mere' => $_POST['telephone_mere'] ?? null,
            'profession_mere' => $_POST['profession_mere'] ?? null,
            'nom_tuteur' => $_POST['nom_tuteur'] ?? null,
            'telephone_tuteur' => $_POST['telephone_tuteur'] ?? null,
            'user_code' => 'USR001',
            'etablissement_code' => 'EICG001',
            'created_at_parent' => Model::dateActuelle(),
            'updated_at_parent' => Model::dateActuelle()
        ];

        if ($existing) {
            $data['updated_at_parent'] = Model::dateActuelle();
            $result = $fc->update('parents', $data, 'etudiant_code', $etudiant_code);
        } else {
            $data['code_parent'] = $fc->generateCode('parents', 'code_parent', 'PAR-', 8);
            $result = $fc->create('parents', $data);
        }

        if ($result) {
            echo json_encode(["code" => 200, "message" => "Informations parents enregistrées avec succès"]);
        } else {
            echo json_encode(["code" => 500, "message" => "Erreur lors de l'enregistrement"]);
        }
    }

    public function uploadDocument()
    {
        header('Content-Type: application/json');
        
        $etudiant_code = $_POST['etudiant_code'] ?? null;
        $libelle = $_POST['libelle_document'] ?? null;
        
        if (empty($etudiant_code) || empty($_FILES['document']['name'])) {
            echo json_encode(["code" => 400, "message" => "Étudiant et document requis"]);
            return;
        }

        $file = $_FILES['document'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(["code" => 400, "message" => "Erreur lors du téléchargement"]);
            return;
        }

        $uploadDir = __DIR__ . '/../../public/assets/uploads/documents/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('doc_', true) . '.' . $ext;
        $target = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            echo json_encode(["code" => 500, "message" => "Impossible d'enregistrer le document"]);
            return;
        }

        $fc = new Factory();
        $data = [
            'code_dossier_etudiant' => $fc->generateCode('dossier_etudiant', 'code_dossier_etudiant', 'DOS-', 8),
            'etudiant_code' => $etudiant_code,
            'libelle_dossier' => $libelle ?: $file['name'],
            'lien_document' => $filename,
            'annee_code' => $_POST['annee_code'] ?? date('Y'),
            'created_at_dossier_etudiant' => Model::dateActuelle(),
            'updated_at_dossier_etudiant' => Model::dateActuelle(),
            'user_code' => 'USR001',
            'etablissement_code' => 'EICG001'
        ];

        if ($fc->create('dossier_etudiant', $data)) {
            echo json_encode(["code" => 200, "message" => "Document uploadé avec succès", "filename" => $filename]);
        } else {
            echo json_encode(["code" => 500, "message" => "Erreur lors de l'enregistrement en base"]);
        }
    }

    public function downloadDocument()
    {
        $filename = $_POST['filename'] ?? null;
        if (!$filename) {
            echo json_encode(["code" => 400, "message" => "Fichier requis"]);
            return;
        }

        $filepath = __DIR__ . '/../../public/assets/uploads/documents/' . basename($filename);
        if (!file_exists($filepath)) {
            echo json_encode(["code" => 404, "message" => "Fichier introuvable"]);
            return;
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }
}
