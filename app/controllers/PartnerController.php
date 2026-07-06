<?php

namespace App\Controllers;

use App\Core\MainController;
use App\Core\Model;
use App\Models\Factory;
use App\Services\PartnerService;
use TABLES;

class PartnerController extends MainController
{

    /**
     * ------------------------------------------------------------------------
     * **********************************************************************
     * * SEXION POUR LES VUES
     * SEXION POUR LES VIEWS
     * **********************************************************************
     * --------------------------------------------------------------------------
     */

    private $model;
    public function __construct()
    {
        $this->model = new Factory();
    }

    public function partnerDashboard()
    {
        $fc = new Factory();
        $partner = $fc->find(TABLES::PARTNERS, 'code_partner', PARTNER_CODE);
        $compte_partner = $fc->find(TABLES::COMPTE_PARTNER, 'partner_code', PARTNER_CODE);
        $whereParams = ["partner_code" => PARTNER_CODE];
        $totalFilleul = $fc->dataTbleCountTotalRow(TABLES::CLIENTS, $whereParams);
        $filleulThisMonth = $fc->getClientsByMonth(PARTNER_CODE, date("m"), date("Y"));
        $commissionThisMonth = $fc->getCommissionMonth(PARTNER_CODE, date("m"), date("Y"));
        $getCommissionDetails = $fc->getCommissionDetailsFormatted(PARTNER_CODE);

        // Données pour les graphiques et stats du dashboard
        $appsStats = $fc->getPartnerAppsStats(PARTNER_CODE);
        $monthlyPerformance = $fc->getPartnerMonthlyPerformance(PARTNER_CODE, date("m"), date("Y"));

        return $this->viewPartner(
            'partner/dashboard',
            [
                'title' => 'Tableau de bord',
                'page' => 'dashboard',
                "partner" => $partner,
                "compte_partner" => $compte_partner,
                "totalFilleul" => $totalFilleul,
                "filleulThisMonth" => $filleulThisMonth,
                "commissionThisMonth" => $commissionThisMonth,
                "commissions" => $getCommissionDetails,
                "appsStats" => $appsStats,
                "monthlyPerformance" => $monthlyPerformance

            ]
        );
    }

    public function partnerCommissions()
    {
        $fc = new Factory();
        // Recuperer les tarifs (type_abonnements) pour cette application
        $commissionActif = $fc->getCommissionByPartnerEtat(PARTNER_CODE, ETAT_ACTIF);
        $commissionInaActif = $fc->getCommissionByPartnerEtat(PARTNER_CODE, ETAT_INACTIF);
        $commissionThisMonth = $fc->getCommissionByPartnerThisMonth(PARTNER_CODE, date("m"), date("Y"));
        $commissionPerMonth = $fc->getAverageCommissionPerMonth(PARTNER_CODE);
        // Recuperer les tarifs (type_abonnements) pour cette application
        $historiquePaiement = $fc->getFieldsForParams(
            TABLES::PAIEMENT_PARTNER,
            [
                'partner_code' => PARTNER_CODE,
                'etat_paiement_partner' => ETAT_ACTIF
            ],
            ['*'],
            'fetchAll'
        );

        // Recuperer les commissions en attente de recuperation
        $commissionsEnAttente = $fc->getPendingCommissionsByPartner(PARTNER_CODE, ETAT_ACTIF);
        return $this->viewPartner(
            'partner/commissions',
            [
                'title' => 'Mes Commissions',
                'page' => 'commissions',
                'commissionActif' => $commissionActif,
                'commissionInaActif' => $commissionInaActif,
                'commissionThisMonth' => $commissionThisMonth,
                'commissionPerMonth' => $commissionPerMonth,
                'historiquePaiement' => $historiquePaiement,
                'commissionsEnAttente' => $commissionsEnAttente
            ]
        );
    }

    public function partnerReferrals()
    {
        $fc = new Factory();
        $whereParams = ["partner_code" => PARTNER_CODE];
        $whereParamsActif = ["partner_code" => PARTNER_CODE, "etat_client" => 1];
        $whereParamsInactif = ["partner_code" => PARTNER_CODE, "etat_client" => 0];
        $totalFilleul = $fc->dataTbleCountTotalRow(TABLES::CLIENTS, $whereParams);
        $totalFilleulActif = $fc->dataTbleCountTotalRow(TABLES::CLIENTS, $whereParamsActif);
        $totalFilleulInactif = $fc->dataTbleCountTotalRow(TABLES::CLIENTS, $whereParamsInactif);
        $filleuls = $fc->getCommissionDetailsFormatted(PARTNER_CODE);

        return $this->viewPartner('partner/referrals', [
            'title' => 'Mes Filleuls',
            'page' => 'referrals',
            "totalFilleul" => $totalFilleul,
            "totalFilleulActif" => $totalFilleulActif,
            "totalFilleulInactif" => $totalFilleulInactif,
            "filleuls" => $filleuls
        ]);
    }
    public function referralDetail($code)
    {
        $fc = new Factory();
        $clientDetails = $fc->getClientDetails($code);
        return $this->viewPartner('partner/detail_referrals', [
            'title' => 'Détails filleul',
            'page' => 'referrals',
            "clientDetails" => $clientDetails
        ]);
    }

    public function partnerLinks()
    {
        return $this->viewPartner('partner/links', ['title' => 'Mes Liens', 'page' => 'links']);
    }

    public function partnerSettings()
    {
        $fc = new Factory();
        $partner = $fc->find(TABLES::PARTNERS, 'code_partner', PARTNER_CODE);

        return $this->viewPartner('partner/settings', ['title' => 'Paramètres', 'page' => 'settings', "partner" => $partner]);
    }

    public function partnerLogin()
    {
        return $this->view('partner/login', ['title' => 'Connexion Partenaire']);
    }

    public function partnerRegister()
    {
        return $this->view('partner/register', ['title' => 'Inscription Partenaire']);
    }

    public function comptePartner()
    {
        return $this->view('compte_partner/liste', ['title' => 'Comptes partenaires']);
    }

    public function paiementPartner()
    {
        return $this->view('paiement_partner/liste', ['title' => 'Paiements partenaires']);
    }

    /**
     * ------------------------------------------------------------------------
     * **********************************************************************
     * * SEXION POUR LES REQUESTS AJAX
     * SEXION POUR LES AJAX REQUESTS
     * **********************************************************************
     * --------------------------------------------------------------------------
     */

    public function getListePartner()
    {
        extract($_POST);
        $output  = "";
        $partner = new Factory();

        $likeParams  = [];
        $whereParams = ['etat_partner' => ETAT_ACTIF];
        $orderBy     = ["nom_partner" => "ASC"];
        $limit       = $_POST['length'];
        $start       = $_POST['start'];
        $search      = $_POST['search']['value'] ?? '';

        // 🔎 Recherche
        if (! empty($search)) {
            $likeParams = ['nom_partner' => $search, 'prenom_partner' => $search, 'email_partner' => $search];
        }

        // 🔢 Total
        $total = $partner->dataTbleCountTotalRow(TABLES::PARTNERS, $whereParams);
        // 🔢 Total filtré

        $totalFiltered = $partner->dataTbleCountTotalRow(TABLES::PARTNERS, $whereParams, $likeParams);
        // 📄 Données

        $partnerList = $partner->DataTableFetchAllListe(TABLES::PARTNERS, $whereParams, $likeParams, $orderBy, $start, $limit);

        $data = [];

        $data = PartnerService::partnerDataService($partnerList);

        echo json_encode([
            "draw"            => intval($_POST['draw']),
            "recordsTotal"    => $total,
            "recordsFiltered" => $totalFiltered,
            "data"            => $data,
        ]);
        return;
    }
    public function saveNotifications()
    {
        $_POST = sanitizePostData($_POST);
        $notif_email  = isset($_POST['notif_email']) ? intval($_POST['notif_email']) : 0;

        $msg = ['code' => 400, 'message' => 'Impossible de sauvegarder'];

        if (PARTNER_CODE) {
            $rest = (new Factory())->update(
                TABLES::PARTNERS,
                'code_partner',
                PARTNER_CODE,
                ['notif_email' => $notif_email]
            );

            if ($rest) {
                $msg = ['code' => 200, 'message' => 'Notifications mises à jour avec succès'];
            }
        }

        echo json_encode($msg);
        return;
    }
    public function deletePartner()
    {

        $_POST = sanitizePostData($_POST);

        $code_partner = $_POST['code_partner'] ?? null;
        $etat = $_POST['etat'] ?? null;

        $msg['code'] = 400;
        $msg['type'] = "warning";

        if ($code_partner != null) {

            $etat = ($etat == ETAT_ACTIF) ? ETAT_INACTIF : ETAT_ACTIF;

            $data_partner = [
                'etat_partner' => $etat
            ];

            $rest = (new Factory())->update(TABLES::PARTNERS, 'code_partner', $code_partner, $data_partner);

            if ($rest) {

                $msg['code'] = 200;
                $msg['type'] = "success";
                $msg['message'] = "Compte modifié avec succès";
            } else {

                $msg['message'] = "Échec d'enregistrement !";
            }
        } else {

            $msg['message'] = "Impossible d'effectuer cette opération !";
        }

        echo json_encode($msg);
        return;
    }

    public function modalUpdatePartner()
    {

        $_POST = sanitizePostData($_POST);

        $code           = ($_POST['code']);
        $result['code'] = 400;
        $output         = "";
        if ($code) {
            $fc      = new Factory();
            $partner = $fc->find(TABLES::PARTNERS, 'code_partner', $code);
            if (! empty($partner)) {
                $output         = PartnerService::modalUpdatePartner($partner);
                $result['data'] = $output;
                $result['code'] = 200;
            } else {
                $result['data'] = "Erreur lors de la recuperation!";
                $result['code'] = 400;
            }
        } else {
            $result['data'] = "Partenaire introuvable!";
            $result['code'] = 400;
        }
        echo json_encode($result);
        return;
    }

    public function updatePartner()
    {

        $_POST       = sanitizePostData($_POST);
        $msg['code'] = 400;
        $msg['type'] = "warning";

        $code = ($_POST['code_partner']);

        if (! empty($code)) {

            if (! empty($_POST['nom_partner']) && ! empty($_POST['prenom_partner']) && ! empty($_POST['email_partner'])) {
                extract($_POST);
                $fc = new Factory();

                // Validation de l'email
                if (!Model::isValidEmail($email_partner)) {
                    $msg['message'] = "Adresse email invalide.";
                    echo json_encode($msg);
                    return;
                }

                // Validation du téléphone (si renseigné)
                if (!empty($telephone_partner) && !Model::isValidPhoneNumber($telephone_partner)) {
                    $msg['message'] = "Numéro de téléphone invalide.";
                    echo json_encode($msg);
                    return;
                }

                $data_partner = [
                    'nom_partner'        => strtoupper($nom_partner),
                    'prenom_partner'     => ucfirst($prenom_partner),
                    'email_partner'      => strtolower($email_partner),
                    'telephone_partner'  => $telephone_partner,
                    'entreprise_partner' => !empty($entreprise_partner) ? $entreprise_partner : null,
                    'pays_partner'       => !empty($pays_partner) ? $pays_partner : null,
                ];

                $rest = $fc->update(TABLES::PARTNERS, 'code_partner', $code, $data_partner);

                if ($rest) {
                    $msg['code']    = 200;
                    $msg['type']    = "success";
                    $msg['message'] = "Partenaire modifié avec succès";
                } else {
                    $msg['message'] = "Échec d'enregistrement!";
                }
            } else {
                $msg['message'] = "Veuillez remplir tous les champs obligatoires. ";
            }
        } else {
            $msg['message'] = "Erreur de donnée, veuillez réessayer plus tard. ";
        }

        echo json_encode($msg);
        return;
    }

    public function modalAddPartner()
    {
        $output = PartnerService::modalAddPartner();
        echo json_encode(['data' => $output, 'code' => 200]);
        return;
    }

    public function ajouterPartner()
    {
        $msg['code'] = 400;
        $_POST       = sanitizePostData($_POST);

        // Vérification des champs obligatoires
        if (
            ! empty($_POST['nom_partner']) && ! empty($_POST['prenom_partner'])
            && ! empty($_POST['email_partner']) && ! empty($_POST['telephone_partner'])
            && ! empty($_POST['pays_partner'])
        ) {

            extract($_POST);

            $fc = new Factory();
                // Validation de l'email
                if (!Model::isValidEmail($email_partner)) {
                    $msg['type']    = "warning";
                    $msg['message'] = "Adresse email invalide.";
                    echo json_encode($msg);
                    return;
                }

                // Validation du téléphone
                if (!Model::isValidPhoneNumber($telephone_partner)) {
                    $msg['type']    = "warning";
                    $msg['message'] = "Numéro de téléphone invalide.";
                    echo json_encode($msg);
                    return;
                }

            // Vérifie si l'email existe déjà
            if (! $fc->verif(TABLES::PARTNERS, "email_partner", $email_partner)) {
            if (! $fc->verif(TABLES::PARTNERS, "telephone_partner", $telephone_partner)) {

                // Génération du code partenaire
                $code = $fc->generateCode(TABLES::PARTNERS, "code_partner", "PART-", 8);
                $ref = $fc->generateCode(TABLES::PARTNERS, "ref_code", "", 5);
                $passwrod = generetor(5);
                $token = generetor(random_int(50, 70));

                // Préparation des données
                $data_partner = [
                    'nom_partner'         => strtoupper($nom_partner),
                    'prenom_partner'     => ucfirst($prenom_partner),
                    'email_partner'      => strtolower($email_partner),
                    'password_partner'      => password_hash($passwrod, PASSWORD_BCRYPT),
                    'telephone_partner'  => $telephone_partner,
                    'entreprise_partner' => !empty($entreprise_partner) ? $entreprise_partner : null,
                    'pays_partner'      => $pays_partner,
                    'code_partner'       => $code,
                    'ref_code'       => $ref,
                    'token_partner' => $token,
                    'created_at_partner' => Model::dateActuelle()
                ];

                // Création du partenaire
                if ($fc->create(TABLES::PARTNERS, $data_partner)) {
                    // Créer automatiquement un compte partenaire
                    $code_compte = $fc->generateCode(TABLES::COMPTE_PARTNER, "code_compte_partner", "COMPTE-", 8);
                    $data_compte = [
                        'code_compte_partner' => $code_compte,
                        'partner_code'        => $code,
                        'montant_compte'     => 0,
                        'sous_compte'        => 0
                    ];
                    $fc->create(TABLES::COMPTE_PARTNER, $data_compte);

                    $msg['code']    = 200;
                    $msg['type']    = "success";
                    $msg['message'] = "Partenaire enregistré avec succès!";
                } else {
                    $msg['type']    = "warning";
                    $msg['message'] = "Échec d'enregistrement!";
                }
            } else {
                $msg['type']    = "warning";
                $msg['message'] = "Désolé! Cet numéro de téléphone existe déjà.";
            }
            } else {
                $msg['type']    = "warning";
                $msg['message'] = "Désolé! Cet email existe déjà.";
            }
        } else {
            $msg['type']    = "warning";
            $msg['message'] = "Veuillez remplir tous les champs obligatoires.";
        }
        echo json_encode($msg);
    }

    public function aGetListeComptePartner()
    {
        extract($_POST);
        $output = "";
        $compte = new Factory();

        $likeParams  = [];
        $whereParams = [];
        $orderBy     = ["id_compte" => "DESC"];
        $limit       = $_POST['length'];
        $start       = $_POST['start'];
        $search      = $_POST['search']['value'] ?? '';

        // 🔎 Recherche
        if (! empty($search)) {
            $likeParams = ['code_compte_partner' => $search];
        }

        // 🔢 Total
        $total = $compte->dataTbleCountTotalRow(TABLES::COMPTE_PARTNER, $whereParams);

        // 🔢 Total filtré
        $totalFiltered = $compte->dataTbleCountTotalRow(TABLES::COMPTE_PARTNER, $whereParams, $likeParams);

        // 📄 Données
        $compteList = $compte->DataTableFetchAllListe(TABLES::COMPTE_PARTNER, $whereParams, $likeParams, $orderBy, $start, $limit);

        $data = [];

        // $data = ComptePartnerService::comptePartnerDataService($compteList);

        echo json_encode([
            "draw"            => intval($_POST['draw']),
            "recordsTotal"    => $total,
            "recordsFiltered" => $totalFiltered,
            "data"            => $data,
        ]);
        return;
    }

    public function aGetListePaiementPartner()
    {
        extract($_POST);
        $output   = "";
        $paiement = new Factory();

        $likeParams  = [];
        $whereParams = [];
        $orderBy     = ["created_at_paiement_partner" => "DESC"];
        $limit       = $_POST['length'];
        $start       = $_POST['start'];
        $search      = $_POST['search']['value'] ?? '';

        // 🔎 Recherche
        if (! empty($search)) {
            $likeParams = ['code_paiement_partner' => $search, 'user_code' => $search];
        }

        // 🔢 Total
        $total = $paiement->dataTbleCountTotalRow(TABLES::PAIEMENT_PARTNER, $whereParams);

        // 🔢 Total filtré
        $totalFiltered = $paiement->dataTbleCountTotalRow(TABLES::PAIEMENT_PARTNER, $whereParams, $likeParams);

        // 📄 Données
        $paiementList = $paiement->DataTableFetchAllListe(TABLES::PAIEMENT_PARTNER, $whereParams, $likeParams, $orderBy, $start, $limit);

        $data = [];

        // $data = PaiementPartnerService::paiementPartnerDataService($paiementList);

        echo json_encode([
            "draw"            => intval($_POST['draw']),
            "recordsTotal"    => $total,
            "recordsFiltered" => $totalFiltered,
            "data"            => $data,
        ]);
        return;
    }

    public function btnSavePaiementTelPartner()
    {
        $msg   = ['code' => 400];
        $_POST = sanitizePostData($_POST);

        // Vérifie que le numéro est fourni
        if (! empty($_POST['mobile_number']) && ! empty($_POST['type_payment_number'])) {
            $mobile_number       = $_POST['mobile_number'];
            $type                = ! empty($_POST['type_payment_number']) ? ($_POST['type_payment_number']) : null;
            $fc                  = new Factory();
            $code_payment_number = $fc->generateCode(TABLES::PAYMENT_NUMBERS, "code_payment_number", "", 5);
            if (Model::isValidPhoneNumber($mobile_number)) {

                // Vérifie si le numéro existe déjà dans la table des numéros de paiement
                if (! $fc->verif(TABLES::PAYMENT_NUMBERS, "mobile_number", $mobile_number)) {

                    $data = [
                        "code_payment_number"       => $code_payment_number,
                        "partner_code"              => PARTNER_CODE,
                        'mobile_number'             => $mobile_number,
                        'type_payment_number'       => $type,
                        'created_at_payment_number' => Model::dateActuelle(),
                    ];
                    // var_dump($data);return;

                    if ($fc->create(TABLES::PAYMENT_NUMBERS, $data)) {

                        // Génération du HTML ici
                        $html = '
                            <li class="list-group-item d-flex justify-content-between align-items-center"
                                id="payment-' . $code_payment_number . '">
                                ' . $mobile_number . '
                                <button class="btn btn-sm btn-success btnDeletePayment"
                                        data-id="' . $code_payment_number . '">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            </li>
                        ';
                        $msg['code']    = 200;
                        $msg['type']    = "success";
                        $msg['message'] = "Numéro de paiement ajouté avec succès";
                        $msg['html']    = $html; // pour ajout dynamique dans la liste
                    } else {
                        $msg['type']    = "warning";
                        $msg['message'] = "Échec d'enregistrement du numéro!";
                    }
                } else {
                    $msg['type']    = "warning";
                    $msg['message'] = "Ce numéro existe déjà.";
                }
            } else {
                $msg['type']    = "warning";
                $msg['message'] = "Numéro invalide.";
            }
        } else {
            $msg['type']    = "warning";
            $msg['message'] = "Veuillez saisir un numéro de paiement.";
        }

        echo json_encode($msg);
    }

    public function loadPaymentNumbers()
    {
        $output = PartnerService::loadPaymentNumberPartner();
        echo json_encode(['html' => $output, 'code' => 200]);
        return;
    }

    public function btnChangePasswordPartner()
    {
        $msg   = ['code' => 400];
        $_POST = sanitizePostData($_POST);

        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        // Vérifie que tous les champs sont remplis
        if (! empty($current) && ! empty($new) && ! empty($confirm)) {

            $fc = new Factory();

            // Récupère le partenaire
            $partner = $fc->find(TABLES::PARTNERS, 'code_partner', PARTNER_CODE);
            if ($partner) {

                // Vérifie l'ancien mot de passe
                if (password_verify($current, $partner['password_partner'])) {

                    // Vérifie que la confirmation correspond
                    if ($new === $confirm) {

                        $hash = password_hash($new, PASSWORD_DEFAULT);
                        $data = [
                            'password_partner' => $hash,
                        ];

                        if ($fc->update(TABLES::PARTNERS, 'code_partner', PARTNER_CODE, $data)) {
                            $msg['code']    = 200;
                            $msg['type']    = "success";
                            $msg['message'] = "Mot de passe mis à jour avec succès";
                        } else {
                            $msg['type']    = "warning";
                            $msg['message'] = "Échec de la mise à jour du mot de passe";
                        }
                    } else {
                        $msg['type']    = "warning";
                        $msg['message'] = "La confirmation ne correspond pas au nouveau mot de passe";
                    }
                } else {
                    $msg['type']    = "warning";
                    $msg['message'] = "Mot de passe actuel incorrect";
                }
            } else {
                $msg['type']    = "warning";
                $msg['message'] = "Partenaire introuvable";
            }
        } else {
            $msg['type']    = "warning";
            $msg['message'] = "Veuillez remplir tous les champs";
        }

        echo json_encode($msg);
    }


    public function formChangeProfilPartner()
    {
        $msg   = ['code' => 400];
        $_POST = sanitizePostData($_POST);
        extract($_POST);

        // Vérifie champs obligatoires
        if (!empty($nom_partner) && !empty($prenom_partner) && !empty($email_partner)) {

            // Vérifie email valide
            if (Model::isValidEmail($email_partner)) {

                // Vérifie téléphone valide (si renseigné)
                if (empty($telephone_partner) || Model::isValidPhoneNumber($telephone_partner)) {

                    $fc = new Factory();

                    // Vérifie partenaire existe
                    $partner = $fc->find(TABLES::PARTNERS, 'code_partner', PARTNER_CODE);

                    if ($partner) {

                        // Vérifie email déjà utilisé
                        $checkEmail = $fc->find(TABLES::PARTNERS, 'email_partner', $email_partner);

                        if (!$checkEmail || $checkEmail['code_partner'] === PARTNER_CODE) {

                            $data = [
                                'nom_partner'        => $nom_partner,
                                'prenom_partner'     => $prenom_partner,
                                'email_partner'      => $email_partner,
                                'telephone_partner'  => $telephone_partner,
                                'entreprise_partner' => $entreprise_partner,
                                'pays_partner'       => $pays_partner,
                            ];
                            // var_dump($data);return;

                            if ($fc->update(TABLES::PARTNERS, 'code_partner', PARTNER_CODE, $data)) {

                                $msg['code']    = 200;
                                $msg['type']    = "success";
                                $msg['message'] = "Profil mis à jour avec succès";
                            } else {

                                $msg['type']    = "warning";
                                $msg['message'] = "Échec de la mise à jour du profil";
                            }
                        } else {

                            $msg['type']    = "warning";
                            $msg['message'] = "Cet email est déjà utilisé";
                        }
                    } else {

                        $msg['type']    = "warning";
                        $msg['message'] = "Partenaire introuvable";
                    }
                } else {

                    $msg['type']    = "warning";
                    $msg['message'] = "Numéro de téléphone invalide";
                }
            } else {

                $msg['type']    = "warning";
                $msg['message'] = "Adresse email invalide";
            }
        } else {

            $msg['type']    = "warning";
            $msg['message'] = "Veuillez remplir les champs obligatoires";
        }

        echo json_encode($msg);
    }

    public function recupererCommission()
    {
        $_POST = sanitizePostData($_POST);

        $code_commission = $_POST['code_commission'] ?? null;

        $msg['code'] = 400;
        $msg['type'] = "warning";

        if ($code_commission != null) {

            $factory = new Factory();

            // 1️⃣ Récupérer la commission
            $commission = $factory->find(TABLES::COMMISSIONS, 'code_commission', $code_commission);
            if ($commission) {

                if ($commission['etat_commission'] != 0) {

                    // 2️⃣ Récupérer le compte partenaire
                    $compte = $factory->find(
                        TABLES::COMPTE_PARTNER,
                        'partner_code',
                        $commission['partner_code']
                    );

                    if ($compte) {

                        // 3️⃣ Ajouter montant commission au compte
                        $nouveau_montant = $compte['montant_compte'] + $commission['montant_commission'];

                        $update_compte = [
                            'montant_compte' => $nouveau_montant
                        ];

                        $rest_compte = $factory->update(
                            TABLES::COMPTE_PARTNER,
                            'partner_code',
                            $commission['partner_code'],
                            $update_compte
                        );

                        if ($rest_compte) {

                            // 4️⃣ Mettre commission à récupérée
                            $update_commission = [
                                'etat_commission' => 0,
                                'compte_code'       => $compte['code_compte_partner']
                            ];

                            $rest_commission = $factory->update(
                                TABLES::COMMISSIONS,
                                'code_commission',
                                $code_commission,
                                $update_commission
                            );

                            if ($rest_commission) {
                                $msg['code']    = 200;
                                $msg['type']    = "success";
                                $msg['message'] = "Commission récupérée avec succès.";
                            } else {
                                $msg['message'] = "Echec mise à jour commission.";
                            }
                        } else {
                            $msg['message'] = "Echec mise à jour du compte.";
                        }
                    } else {
                        $msg['message'] = "Compte partenaire introuvable.";
                    }
                } else {
                    $msg['message'] = "Commission déjà récupérée.";
                }
            } else {
                $msg['message'] = "Commission introuvable.";
            }
        } else {
            $msg['message'] = "Impossible d'effectuer cette opération.";
        }

        echo json_encode($msg);
        return;
    }
}
