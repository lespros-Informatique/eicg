<?php  

$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
define('root',$_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['HTTP_HOST'].$basePath);
define('ASSETS',root.'/public/assets/');
define('LINK',root.'/public/');
define('HOME',root.'/');
define('APP_NAME','EICG');
define('TWO_PIP','/../../');
define('THREE_PIP','/../../'); 
define('LOGO_ONLIGNE','https://moncarnet.dndcorporations.com/assets/img/eicg/logo-eicg.jpg'); 



// $sideBarData = [
//                 'test' =>[]
//             ];
            
CONST STATUT_INSCRIPTION = ['En attente','Confirmée','Annulée'];
CONST STATUT_PAIEMENT = ['En attente','Confirmé','Annulé'];
CONST MODE_PAIEMENT = ['Especes','Carte','Mobile money'];
CONST SEXEP = ['Mr','Mlle','Mme'];
const PIECES_DATA = ["CNI"=>"CNI","PASSEPORT" =>"PASSEPORT","CMU" =>"CMU","PERMIS" =>"PERMIS","CARTE CONSLAIRE" =>"CARTE CONSLAIRE","AUTRES" =>"AUTRES"];

CONST EXTENSION = ["jpg","png","jpeg","jfif","webp","svg","gif","bmp","ico","heic","heif"];
const PERIODE = "periode";
const RESERVATION = "reservation";
const OLD_URL = "old_url";
// CONST SEXE = ['G','F'];

CONST DAYS = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];


CONST AFFECTATION_ETAT = ['oui', 'non'];

CONST MONTHS = [
    'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
    'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
];

define('ANNEE_ACADEMIQUE', date('Y') . '-' . (date('Y') + 1)); // annee academique


class TABLES
{
    // Nouvelles tables - Abonnements
    public const ABONNEMENTS           = 'abonnements';
    public const TYPE_ABONNEMENTS       = 'type_abonnements';
    public const AVANTAGES             = 'avantages';
    public const PAIEMENT_ABONNEMENTS  = 'paiement_abonnements';

    // Nouvelles tables - Applications
    public const APPLICATIONS          = 'applications';
    public const IMAGES_APPLICATIONS   = 'images_applications';

    // Nouvelles tables - Partenaires
    public const PARTNERS              = 'partners';
    public const COMPTE_PARTNER        = 'compte_partner';
    public const PAIEMENT_PARTNER      = 'paiement_partner';
    public const PAYMENT_NUMBERS      = 'payment_numbers';
    public const COMMISSIONS      = 'commissions';

    // Nouvelles tables - Inscription EICG
    public const ETUDIANTS            = 'etudiants';
    public const INSCRIPTIONS         = 'inscriptions';

// Utilisateurs & rôles
    public const USERS                 = 'users';
    public const ROLES                 = 'roles';
    public const ROLE_USERS            = 'role_users';

    // Clients 
    public const CLIENTS               = 'clients';

    // Galeries
    public const GALERIES              = 'galeries';
    public const GALERIE_MEDIAS        = 'galerie_medias';
}