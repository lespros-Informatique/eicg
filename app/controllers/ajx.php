
<?php
    session_name("APP178674846_SESSION");


session_start();

use App\Models\Factory;
use App\Controllers\Controller;
use App\Controllers\ControllerPrinter;
use App\Controllers\PartnerController;

require __DIR__ . '/../../vendor/autoload.php';



if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Méthode non autorisée']);
    exit;
}
// var_dump($_REQUEST);return;

$action = $_POST['action'] ?? $_GET['action'] ?? null;

switch ($action) {
    /**
     * SEXION data configuration
     */
 
    case 'pdf_facture':
        $fac = new ControllerPrinter();
        $fac->factureData();
    break;
        
case 'pdf_version_save':
        $pdfGen = new ControllerPrinter();
        $pdfGen->newVersionPdfSave();
    break;

    // Action pour l'inscription étudiant
    case 'submit_inscription':
        $controller = new Controller();
        $controller->submitInscription();
    break;

    case 'search_reinscription':
        $controller = new Controller();
        $controller->searchReinscription();
    break;

    case 'submit_reinscription':
        $controller = new Controller();
        $controller->submitReinscription();
    break;

    case 'search_espace':
        $controller = new Controller();
        $controller->searchEspace();
    break;

    case 'save_parent_info':
        $controller = new Controller();
        $controller->saveParentInfo();
    break;

    case 'upload_document':
        $controller = new Controller();
        $controller->uploadDocument();
    break;

    case 'download_document':
        $controller = new Controller();
        $controller->downloadDocument();
    break;

    case 'download_edt':
        $printer = new ControllerPrinter();
        $printer->downloadEmploiTemps();
    break;

    // Actions pour chargement dynamique des selects
    case 'get_cycles':
        $controller = new Controller();
        $controller->datalisteCycles();
    break;

    case 'get_filieres':
        $controller = new Controller();
        $controller->datalisteFilieres();
    break;

    case 'get_niveaux':
        $controller = new Controller();
        $controller->datalisteNiveaux();
    break;

    case 'get_classes':
        $controller = new Controller();
        $controller->datalisteClasses();
    break;
    
    // Fin Actions pour les utilisateurs
    /**
     *  fIN Sexion data configuration
     */


    // Autres cas...
    default:
        echo json_encode(['status' => 'error', 'message' => 'Action inconnue']);
    break;
}

