<?php
//    $rest = $this->SendMail('lespros1313@gmail.com', 'test', 'welcome', ['nom' => 'nom', 'prenom' => 'prenom']);

//    $rest = $this->SendMail('realitecrue13@gmail.com', 'Inscription','welcome', 
//                      [
//                         'logo' => 'https://moncarnet.dndcorporations.com/assets/img/eicg/logo-eicg.jpg', 
//                         'nom' => "Camara Georges", 
//                         'email' => 'lespros1313@gmail.com',
//                         'matricule' => 'BTS2026001'
//                         ]);
//         var_dump($rest);

?>

<!-- ================================================================
      SECTION HERO – Inscription
==================================================================================== -->
<!-- <section id="hero" class="hero-section" aria-label="Inscription">
    <div class="container">
        <div class="row align-items-center min-vh-hero"> -->

            <!-- CONTENU TEXTE -->
            <!-- <div class="col-lg-7 col-xl-6">
                <div class="hero-content">
                    <span class="hero-badge">Inscription 2025-2026</span>
                    <h1 class="hero-title">
                        Rejoignez le Groupe EICG <br>
                        <span class="text-accent"
                            style="font-size: 0.65em; font-weight: 600; display: block; margin-top: 5px;">
                            Formez-vous pour l'excellence
                        </span>
                    </h1>
                    <p class="hero-description">
                        Déposez votre dossier d'inscription en ligne. 
                        Processus intelligent en 3 étapes pour une expérience optimale.
                    </p>
                </div>
            </div> -->

            <!-- IMAGE / VISUEL HERO -->
            <!-- <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-end">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-img-wrapper">
                        <img src="<?php // ASSETS ?>images/sigin.jpg" alt="Contact EICG">
                    </div> -->
                    <!-- BADGE FLOTTANT -->
                    <!-- <div class="floating-badge">
                        <i class="bi bi-pencil-square"></i>
                        <div>
                            <strong>Inscription</strong>
                            <small><?php // ANNEE_ACADEMIQUE ?></small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section> -->

<!-- ================================================================
      SECTION FORMULAIRE D'INSCRIPTION STEPPER
==================================================================================== -->
<section id="inscription-stepper" class="section-padding bg-white" aria-labelledby="inscription-stepper-title">
    <div class="container">

        <!-- EN-TÊTE DE SECTION -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Formulaire</span>
            <h2 id="inscription-stepper-title" class="section-title">Processus d'Inscription</h2>
            <div class="section-divider" aria-hidden="true"></div>
        </div>

        <div class="inscription-mode-tabs mb-4" role="tablist" aria-label="Mode d'inscription">
            <button class="inscription-mode-tab active" id="mode-tab-inscription" data-mode="inscription" type="button" role="tab" aria-selected="true" aria-controls="mode-panel-inscription">
                <i class="bi bi-person-plus me-2"></i>Inscription
            </button>
            <button class="inscription-mode-tab" id="mode-tab-reinscription" data-mode="reinscription" type="button" role="tab" aria-selected="false" aria-controls="mode-panel-reinscription">
                <i class="bi bi-arrow-repeat me-2"></i>Réinscription
            </button>
        </div>

        <!-- Panneau Inscription -->
        <div class="inscription-mode-panel active" id="mode-panel-inscription" role="tabpanel" aria-labelledby="mode-tab-inscription">
            <!-- STEPPER -->
            <div class="stepper-wrapper">
            <div class="stepper">
                <div class="stepper-item active" data-step="1">
                    <div class="stepper-icon">
                        <i class="bi bi-1-circle-fill"></i>
                    </div>
                    <div class="stepper-label">Informations<br><span class="step-small">Personnelles</span></div>
                </div>
                <div class="stepper-item" data-step="2">
                    <div class="stepper-icon">
                        <i class="bi bi-2-circle"></i>
                    </div>
                    <div class="stepper-label">Choix de la<br><span class="step-small">Formation</span></div>
                </div>
                <div class="stepper-item" data-step="3">
                    <div class="stepper-icon">
                        <i class="bi bi-3-circle"></i>
                    </div>
                    <div class="stepper-label">RESUMÉ DES 
<br><span class="step-small">Informations</span></div>
                </div>
            </div>
            <div class="stepper-progress">
                <div class="stepper-progress-bar" style="width: 0%;"></div>
            </div>
        </div>

<!-- FORMULAIRE PRINCIPAL -->
         <form id="inscriptionFormStepper" novalidate aria-label="Formulaire d'inscription EICG">
             <input type="hidden" name="annee" value="2026-2027">
             <input type="hidden" name="action" value="submit_inscription">
            
            <!-- ÉTAPE 1 : INFORMATIONS PERSONNELLES -->
            <div class="step-content active" id="step-1">
                <div class="row g-3">
                    <div class="col-12 mb-3">
                        <h4 class="mb-0" style="color: var(--color-primary);">
                            <i class="bi bi-person-circle me-2"></i>Étape 1 : Informations personnelles
                        </h4>
                        <p class="text-muted small mb-0">Renseignez vos coordonnées personnelles</p>
                    </div>

                    <!-- Nom -->
                    <div class="col-sm-6">
                        <label for="nom" class="form-label">Nom <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control custom-input" id="nom" name="nom"
                            placeholder="Votre nom" required aria-required="true">
                        <div class="invalid-feedback">Le nom est obligatoire.</div>
                    </div>

                    <!-- Prénom -->
                    <div class="col-sm-6">
                        <label for="prenom" class="form-label">Prénom <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control custom-input" id="prenom" name="prenom"
                            placeholder="Votre prénom" required aria-required="true">
                        <div class="invalid-feedback">Le prénom est obligatoire.</div>
                    </div>

                    <!-- Email -->
                    <div class="col-sm-6">
                        <label for="email" class="form-label">Email <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="email" class="form-control custom-input" id="email" name="email"
                            placeholder="votre@email.com" required aria-required="true">
                        <div class="invalid-feedback">Un email valide est requis.</div>
                    </div>

                    <!-- Téléphone -->
                    <div class="col-sm-6">
                        <label for="telephone" class="form-label">Téléphone <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="tel" class="form-control custom-input" id="telephone" name="telephone"
                            placeholder="XX XX XX XX XX" required aria-required="true" maxlength="14">
                        <div class="invalid-feedback">Le téléphone est requis (format: 07 ou 05 ou 01 XX XX XX XX).</div>
                    </div>

                    <!-- Date de naissance -->
                    <div class="col-sm-6">
                        <label for="date_naissance" class="form-label">Date de naissance <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="date" class="form-control custom-input" id="date_naissance" name="date_naissance" max="<?= date('Y-m-d') ?>" required aria-required="true">
                        <div class="invalid-feedback">La date de naissance est obligatoire et ne peut pas être future.</div>
                    </div>

                    <!-- Lieu de naissance -->
                    <div class="col-sm-6">
                        <label for="lieu_naissance" class="form-label">Lieu de naissance <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control custom-input" id="lieu_naissance" name="lieu_naissance"
                            placeholder="Votre lieu de naissance" required aria-required="true">
                        <div class="invalid-feedback">Le lieu de naissance est obligatoire.</div>
                    </div>

                    <!-- Sexe -->
                    <div class="col-sm-6">
                        <label for="sexe" class="form-label">Genre / Sexe <span class="text-danger" aria-hidden="true">*</span></label>
                        <select class="form-select custom-input" id="sexe" name="sexe" required aria-required="true">
                            <option value="" disabled selected>Choisir votre genre</option>
                            <option value="MASCULIN">MASCULIN</option>
                            <option value="FEMININ">FEMININ</option>
                        </select>
                        <div class="invalid-feedback">Le sexe est obligatoire.</div>
                    </div>

                    <!-- Nationalité -->
                    <div class="col-sm-6">
                        <label for="nationalite" class="form-label">Nationalité <span class="text-danger" aria-hidden="true">*</span></label>
                         <select class="form-select custom-input" id="nationalite" name="nationalite" required aria-required="true">
                            <option value="" disabled selected>Choisir votre Nationalité</option>
                            <option value="CÔTE D'IVOIRE">CÔTE D'IVOIRE</option>
                            <option value="MALI">MALI</option>
                            <option value="BURKINA">BURKINA</option>
                        </select>
                
                        <div class="invalid-feedback">La nationalité est obligatoire.</div>
                    </div>

                     <!-- Lieu de résidence -->
                     <div class="col-sm-6">
                         <label for="lieu_residence" class="form-label">Lieu de résidence <span class="text-danger" aria-hidden="true">*</span></label>
                         <input type="text" class="form-control custom-input" id="lieu_residence" name="lieu_residence"
                             placeholder="Votre lieu de résidence" required aria-required="true">
                         <div class="invalid-feedback">Le lieu de résidence est obligatoire.</div>
                     </div>

                      <!-- Photo d'identité -->
                      <div class="col-sm-6">
                          <label class="form-label">Photo d'identité <span class="text-danger" aria-hidden="true">*</span></label>
                          <input type="file" class="form-control custom-input" id="photo_etudiant" name="photo_etudiant" accept="image/*" required aria-required="true">
                          <div class="invalid-feedback">La photo est obligatoire.</div>
                          <div id="photoPreviewContainer" class="photo-preview-wrapper d-none">
                              <div class="photo-preview-square" id="photoPreviewSquare">
                                  <img id="photoPreviewImg" src="" alt="Aperçu photo">
                              </div>
                              <div class="photo-preview-info">
                                  <span class="photo-preview-name" id="photoPreviewName">-</span>
                                  <span class="photo-preview-hint">JPG, PNG ou WEBP (max 5 Mo)</span>
                              </div>
                          </div>
                      </div>

                     <!-- Type de pièce d'identité -->
                     <div class="col-sm-6">
                         <label for="piece_identite" class="form-label">Type de pièce d'identité <span class="text-danger" aria-hidden="true">*</span></label>
                         <select class="form-select custom-input" id="piece_identite" name="piece_identite" required aria-required="true">
                             <option value="" disabled selected>Choisir le type de pièce</option>
                             <option value="CNI">Carte Nationale d'Identité</option>
                             <option value="PASSEPORT">Passeport</option>
                             <option value="CMU">Carte CMU</option>
                             <option value="PERMIS">Permis de conduire</option>
                             <option value="CARTE CONSLAIRE">Carte Consulaire</option>
                             <option value="AUTRES">Autres</option>
                         </select>
                         <div class="invalid-feedback">Le type de pièce est obligatoire.</div>
                     </div>

                     <!-- Numéro de la pièce -->
                     <div class="col-sm-6">
                         <label for="numero_cni" class="form-label">Numéro de la pièce <span class="text-danger" aria-hidden="true">*</span></label>
                         <input type="text" class="form-control custom-input" id="numero_cni" name="numero_cni"
                             placeholder="Numéro de votre pièce d'identité" required aria-required="true">
                         <div class="invalid-feedback">Le numéro de pièce est obligatoire.</div>
                     </div>

                     <div class="col-12 mt-4">
                         <button type="button" class="btn btn-secondary-custom btn-lg w-100" id="btnStep1Next">
                             <span>Continuer <i class="bi bi-arrow-right ms-2"></i></span>
                         </button>
                     </div>
                </div>
            </div>

            <!-- ÉTAPE 2 : CHOIX DE LA FORMATION -->
            <div class="step-content" id="step-2">
                <div class="row g-3">
                    <div class="col-12 mb-3">
                        <h4 class="mb-0" style="color: var(--color-primary);">
                            <i class="bi bi-mortarboard me-2"></i>Étape 2 : Choix de la formation
                        </h4>
                        <p class="text-muted small mb-0">Sélectionnez votre formation</p>
                    </div>

<!-- Cycle -->
                     <div class="col-12">
                         <label for="cycle" class="form-label">Cycle <span class="text-danger" aria-hidden="true">*</span></label>
                         <select class="form-select custom-input" id="cycle" name="cycle" required aria-required="true">
                             <option value="" disabled selected>Chargement...</option>
                         </select>
                          <div class="invalid-feedback">Le cycle est obligatoire.</div>
                      </div>

                      <!-- Affectation -->
                      <div class="col-12 d-none" id="affectation_etat_block">
                          <label class="form-label">Affecté par l'État ? <span class="text-danger" aria-hidden="true">*</span></label>
                          <div class="d-flex gap-3">
                              <div class="form-check">
                                  <input class="form-check-input" type="radio" name="affectation_etat" id="affectation_etat_oui" value="oui" required>
                                  <label class="form-check-label" for="affectation_etat_oui">Oui</label>
                              </div>
                              <div class="form-check">
                                  <input class="form-check-input" type="radio" name="affectation_etat" id="affectation_etat_non" value="non" required>
                                  <label class="form-check-label" for="affectation_etat_non">Non</label>
                              </div>
                          </div>
                          <div class="invalid-feedback">L'affectation est obligatoire.</div>
                      </div>

                      <!-- Filière -->
                      <div class="col-12">
                          <label for="filiere" class="form-label">Filière <span class="text-danger" aria-hidden="true">*</span></label>
                          <select class="form-select custom-input" id="filiere" name="filiere" required aria-required="true" disabled>
                              <option value="" disabled selected>Sélectionnez d'abord un cycle</option>
                          </select>
                          <div class="invalid-feedback">La filière est obligatoire.</div>
                      </div>

                     <!-- Niveau -->
                     <div class="col-12">
                         <label for="niveau" class="form-label">Niveau d'étude <span class="text-danger" aria-hidden="true">*</span></label>
                         <select class="form-select custom-input" id="niveau" name="niveau" required aria-required="true" disabled>
                             <option value="" disabled selected>Sélectionnez d'abord une filière</option>
                         </select>
                         <div class="invalid-feedback">Le niveau est obligatoire.</div>
                     </div>

                      <!-- Classe -->
                      <div class="col-12">
                          <label for="classe" class="form-label">Classe <span class="text-danger" aria-hidden="true">*</span></label>
                          <select class="form-select custom-input" id="classe" name="classe" required aria-required="true" disabled>
                              <option value="" disabled selected>Sélectionnez d'abord un niveau</option>
                          </select>
                          <div class="invalid-feedback">La classe est obligatoire.</div>
                      </div>

                      <input type="hidden" name="annee" value="2026-2027">

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary-custom" id="btnStep2Prev">
                            <i class="bi bi-arrow-left me-2"></i>Retour
                        </button>
                        <button type="button" class="btn btn-secondary-custom flex-grow-1" id="btnStep2Next">
                            <span>Voir le récapitulatif <i class="bi bi-eye ms-2"></i></span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ÉTAPE 3 : RÉCAPITULATIF ET CONFIRMATION -->
            <div class="step-content" id="step-3">
                <div class="row g-3">
                    <div class="col-12 mb-3">
                        <h4 class="mb-0" style="color: var(--color-primary);">
                            <i class="bi bi-check-circle me-2"></i>Étape 3 : Confirmation finale
                        </h4>
                        <p class="text-muted small mb-0">Vérifiez vos informations avant validation</p>
                    </div>

                    <!-- Alertes -->
                    <div id="formAlertSuccess" class="col-12 alert alert-success d-none" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Votre inscription a été envoyée avec succès !
                    </div>
                    <div id="formAlertError" class="col-12 alert alert-danger d-none" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Veuillez remplir tous les champs obligatoires.
                    </div>

                    <!-- Récapitulatif des informations -->
                    <div class="col-12">
                        <div class="preview-card">
                            <h5 class="preview-title">
                                <i class="bi bi-person-badge me-2"></i>Informations personnelles
                            </h5>
                            <div class="preview-grid">
                                <div class="preview-item">
                                    <span class="preview-label">Nom complet</span>
                                    <span class="preview-value" id="preview-nom">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Email</span>
                                    <span class="preview-value" id="preview-email">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Téléphone</span>
                                    <span class="preview-value" id="preview-telephone">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Date de naissance</span>
                                    <span class="preview-value" id="preview-date_naissance">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Lieu de naissance</span>
                                    <span class="preview-value" id="preview-lieu_naissance">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Sexe</span>
                                    <span class="preview-value" id="preview-sexe">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Nationalité</span>
                                    <span class="preview-value" id="preview-nationalite">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Lieu de résidence</span>
                                    <span class="preview-value" id="preview-lieu_residence">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Photo d'identité</span>
                                    <span class="preview-value" id="preview-photo_etudiant">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Aperçu photo</span>
                                    <span class="preview-value">
                                        <img id="preview-photo-thumb" src="" alt="Aperçu" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid var(--color-border); display: none;">
                                    </span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Type de pièce</span>
                                    <span class="preview-value" id="preview-piece_identite">-</span>
                                </div>
                                <div class="preview-item">
                                    <span class="preview-label">Numéro de pièce</span>
                                    <span class="preview-value" id="preview-numero_cni">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Récapitulatif de la formation -->
                    <div class="col-12">
                        <div class="preview-card">
                            <h5 class="preview-title">
                                <i class="bi bi-mortarboard me-2"></i>Formation choisie
                            </h5>
                            <div class="preview-grid">
                                <div class="preview-item">
                                    <span class="preview-label">Cycle</span>
                                    <span class="preview-value" id="preview-cycle">-</span>
                                </div>
                                <div class="preview-item">
                                     <span class="preview-label">Filière</span>
                                     <span class="preview-value" id="preview-filiere">-</span>
                                 </div>
                                 <div class="preview-item">
                                     <span class="preview-label">Affectation</span>
                                     <span class="preview-value" id="preview-affectation_etat">-</span>
                                 </div>
<div class="preview-item">
                                       <span class="preview-label">Niveau</span>
                                       <span class="preview-value" id="preview-niveau">-</span>
                                   </div>
                                  <div class="preview-item">
                                     <span class="preview-label">Classe</span>
                                     <span class="preview-value" id="preview-classe">-</span>
                                 </div>
                             </div>
                         </div>
                     </div>

                    <!-- Consentement -->
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rgpd" name="rgpd" required aria-required="true">
                            <label class="form-check-label small" for="rgpd">
                                J'accepte que mes données soient traitées conformément à la politique de gestion des inscriptions EICG. <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <div class="invalid-feedback">Vous devez accepter le traitement de vos données pour valider.</div>
                        </div>
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary-custom" id="btnStep3Prev">
                            <i class="bi bi-arrow-left me-2"></i>Modifier
                        </button>
                        <button type="submit" class="btn btn-secondary-custom flex-grow-1" id="btnSubmitFinal">
                            <span class="btn-text">
                                <i class="bi bi-check-lg me-2"></i>Valider l'inscription
                            </span>
                            <span class="btn-loading d-none">
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Enregistrement...
                            </span>
                        </button>
                    </div>
                </div>
            </div>

</form>
            </div>
        </div>

        <!-- Panneau Réinscription -->
        <div class="inscription-mode-panel" id="mode-panel-reinscription" role="tabpanel" aria-labelledby="mode-tab-reinscription">
            <div class="reinscription-panel-content">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-10 col-xl-12">
                        <div class="reinscription-search-card">
                            <div class="text-center mb-4">
                                <div class="reinscription-icon-circle mb-3">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>
                                <h4 class="mb-2">Réinscription</h4>
                                <p class="text-muted mb-0">
                                    Retrouvez votre dossier étudiant en saisissant votre matricule.
                                </p>
                            </div>
                            <div class="reinscription-search-box">
                                <label for="reinscriptionMatricule" class="form-label small text-muted">Matricule étudiant</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="text" class="form-control custom-input" id="reinscriptionMatricule" placeholder="Ex: ETUD-XXXXXX">
                                    <button class="btn btn-secondary-custom" type="button" id="btnSearchReinscription">
                                        <span class="btn-text">Rechercher</span>
                                    </button>
                                </div>
                                <div id="reinscriptionAlert" class="mt-3 d-none"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
</section>

<!-- ================================================================
      MODAL PAIMENT MOBILE MONEY - STYLE PAGE MOBILE
=================================================================== -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content payment-page-content h-100">
            <!-- Header style app mobile -->
            <div class="payment-page-header">
                <button type="button" class="payment-back-btn" data-bs-dismiss="modal" aria-label="Retour">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <h4 class="payment-page-title mb-0">
                    <i class="bi bi-credit-card-2-front me-2"></i>Paiement
                </h4>
            </div>
            <!-- Corps scrollant -->
            <div class="modal-body payment-page-body d-flex flex-column">
                <div id="paymentSuccessBanner" class="payment-success-banner d-none">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <span id="paymentSuccessText">Inscription enregistrée avec succès</span>
                </div>

                <div class="text-center mb-4">
                    <div class="payment-amount-badge">
                        <span class="amount-label">Montant à payer</span>
                        <span class="amount-value">25 000 FCFA</span>
                    </div>
                </div>
                
                <p class="payment-instruction text-center mb-4">
                    Choisissez votre mode de paiement pour finaliser l'inscription
                </p>
                
                <div class="payment-grid">
                    <button type="button" class="payment-btn wave-btn" data-method="wave">
                        <img src="<?= ASSETS ?>images/payment-modes/wave.png" alt="Wave" class="payment-icon">
                        <span>Wave</span>
                    </button>
                    
                    <button type="button" class="payment-btn mtn-btn" data-method="mtn">
                        <img src="<?= ASSETS ?>images/payment-modes/mtn.webp" alt="MTN" class="payment-icon">
                        <span>MTN</span>
                    </button>
                    
                    <button type="button" class="payment-btn orange-btn" data-method="orange">
                        <img src="<?= ASSETS ?>images/payment-modes/orange.jpg" alt="Orange" class="payment-icon">
                        <span>Orange</span>
                    </button>
                    
                    <button type="button" class="payment-btn moov-btn" data-method="moov">
                        <img src="<?= ASSETS ?>images/payment-modes/moov.webp" alt="Moov" class="payment-icon">
                        <span>Moov</span>
                    </button>
                    
                    <button type="button" class="payment-btn tresor-btn" data-method="tresor">
                        <img src="<?= ASSETS ?>images/payment-modes/tresor.webp" alt="Trésor" class="payment-icon">
                        <span>Trésor</span>
                    </button>
                </div>
                
                <div class="payment-info-box">
                    <i class="bi bi-info-circle me-2"></i>
                    <small>Vous recevrez un reçu par email après validation du paiement</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================================================================
      MODAL REINSCRIPTION
=================================================================== -->
<div class="modal fade" id="reinscriptionModal" tabindex="-1" aria-labelledby="reinscriptionModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content h-100">
            <div class="modal-header border-0 pb-0">
                <div class="w-100">
                    <div class="d-flex align-items-center mb-2">
                        <div class="reinscription-avatar me-3" id="reinscriptionAvatar">--</div>
                        <div>
                            <h4 class="modal-title mb-0" id="reinscriptionModalLabel">
                                <i class="bi bi-arrow-repeat me-2 text-primary"></i>Réinscription
                            </h4>
                            <small class="te
                            xt-muted" id="reinscriptionMatriculeDisplay">Matricule : --</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-body">
                <form id="reinscriptionForm" novalidate>
                    <input type="hidden" name="etudiant_code" id="reinscriptionEtudiantCode">
                    <input type="hidden" name="annee" id="reinscriptionAnnee" value="2027-2028">

                    <div class="row g-3">
                        <div class="col-12">
                            <h5 class="section-subtitle text-primary mb-3">
                                <i class="bi bi-person-badge me-2"></i>Informations de l'étudiant
                            </h5>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small">Nom</label>
                            <input type="text" class="form-control custom-input bg-light" id="reinscriptionNom" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Prénom</label>
                            <input type="text" class="form-control custom-input bg-light" id="reinscriptionPrenom" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Email</label>
                            <input type="email" class="form-control custom-input bg-light" id="reinscriptionEmail" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Téléphone</label>
                            <input type="text" class="form-control custom-input bg-light" id="reinscriptionTelephone" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Sexe</label>
                            <input type="text" class="form-control custom-input bg-light" id="reinscriptionSexe" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Date de naissance</label>
                            <input type="text" class="form-control custom-input bg-light" id="reinscriptionDateNaissance" readonly>
                        </div>

                        <div class="col-12 mt-2">
                            <h5 class="section-subtitle text-primary mb-3">
                                <i class="bi bi-mortarboard me-2"></i>Nouvelle affectation
                            </h5>
                        </div>

                        <div class="col-12">
                            <label for="reinscriptionCycle" class="form-label">Cycle <span class="text-danger">*</span></label>
                            <select class="form-select custom-input" id="reinscriptionCycle" name="cycle" required>
                                <option value="" disabled selected>Chargement...</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="reinscriptionFiliere" class="form-label">Filière <span class="text-danger">*</span></label>
                            <select class="form-select custom-input" id="reinscriptionFiliere" name="filiere" required disabled>
                                <option value="" disabled selected>Sélectionnez d'abord un cycle</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="reinscriptionNiveau" class="form-label">Niveau d'étude <span class="text-danger">*</span></label>
                            <select class="form-select custom-input" id="reinscriptionNiveau" name="niveau" required disabled>
                                <option value="" disabled selected>Sélectionnez d'abord une filière</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="reinscriptionClasse" class="form-label">Classe <span class="text-danger">*</span></label>
                            <select class="form-select custom-input" id="reinscriptionClasse" name="classe" required disabled>
                                <option value="" disabled selected>Sélectionnez d'abord un niveau</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="reinscriptionPiece" class="form-label">Pièce d'identité <span class="text-danger">*</span></label>
                            <select class="form-select custom-input" id="reinscriptionPiece" name="piece_identite" required>
                                <option value="" disabled selected>Choisir le type de pièce</option>
                                <option value="CNI">Carte Nationale d'Identité</option>
                                <option value="PASSEPORT">Passeport</option>
                                <option value="CMU">Carte CMU</option>
                                <option value="PERMIS">Permis de conduire</option>
                                <option value="CARTE CONSLAIRE">Carte Consulaire</option>
                                <option value="AUTRES">Autres</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="reinscriptionNumeroPiece" class="form-label">Numéro de la pièce <span class="text-danger">*</span></label>
                            <input type="text" class="form-control custom-input" id="reinscriptionNumeroPiece" name="numero_cni" required>
                        </div>

                        <div class="col-12 mt-4 d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary-custom" data-bs-dismiss="modal">
                                <i class="bi bi-x-lg me-2"></i>Annuler
                            </button>
                            <button type="submit" class="btn btn-secondary-custom flex-grow-1" id="btnSubmitReinscription">
                                <span class="btn-text">
                                    <i class="bi bi-check-lg me-2"></i>Valider la réinscription
                                </span>
                                <span class="btn-loading d-none">
                                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                    Enregistrement...
                                </span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ================================================================
      STYLE PAGINATION (si besoin)
=================================================================== -->

<!-- ================================================================
      SECTION CONDITIONS D'ADMISSION
==================================================================================== -->
<section id="conditions" class="section-padding bg-light-custom" aria-labelledby="conditions-title">
    <div class="container">

        <!-- EN-TÊTE DE SECTION -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Pièces requises</span>
            <h2 id="conditions-title" class="section-title">Liste des documents à fournir</h2>
            <div class="section-divider"></div>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <article class="prog-card h-100" aria-label="Conditions générales">
                    <div class="prog-card-icon">
                        <i class="bi bi-1-circle"></i>
                    </div>
                    <h3 class="prog-card-title"> BTS</h3>
                  <ul class="prog-features list-unstyled mb-4">
                         <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie de l'acte de naissance (ou extrait d'acte de naissance).</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie de la Carte Nationale d'Identité (CNI) ou du passeport (ou une copie du récépissé).</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie du relevé de notes du Baccalauréat.</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Le reçu de paiement des frais d'inscription.</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>La fiche d'inscription dûment remplie et signée.</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une chemise à rabat ou un dossier suspendu</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Quatre (04) photos d'identité récentes.</li>
                    </ul>
                </article>
            </div>
            <div class="col-md-4">
                <article class="prog-card h-100" aria-label="Conditions générales">
                    <div class="prog-card-icon">
                        <i class="bi bi-2-circle"></i>
                    </div>
                    <h3 class="prog-card-title">LICENCE & MASTER</h3>
                    
                      <ul class="prog-features list-unstyled mb-4">
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie de l'acte de naissance (ou extrait d'acte de naissance).</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie de la Carte Nationale d'Identité (CNI) ou du passeport (ou une copie du récépissé).</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie du relevé de notes du Baccalauréat.</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie des relevés de notes des études supérieures déjà effectuées</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Le reçu de paiement des frais d'inscription.</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie du diplôme obtenu (BTS, DUT, Licence 3 ou équivalent ou tout autre diplôme).</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>La fiche d'inscription dûment remplie et signée.</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie de l'attestation de réussite de la Licence 3 (si le diplôme définitif n'est pas encore disponible pour les Masters).</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une chemise à rabat ou un dossier suspendu</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Quatre (04) photos d'identité récentes.</li>
                    </ul>
                </article>
            </div>

            <div class="col-md-4">
                <article class="prog-card h-100" aria-label="Pièces à fournir">
                    <div class="prog-card-icon">
                        <i class="bi bi-3-circle"></i>
                    </div>
                    <h3 class="prog-card-title">AUTRES</h3>
                     <ul class="prog-features list-unstyled mb-4">
                         <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie de l'acte de naissance (ou extrait d'acte de naissance).</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie de la Carte Nationale d'Identité (CNI) ou du passeport (ou une copie du récépissé).</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une photocopie du dernier diplôme obtenu ou du dernier bulletin de notes</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Le reçu de paiement des frais d'inscription.</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>La fiche d'inscription dûment remplie et signée.</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Une chemise à rabat ou un dossier suspendu</li>
                        <li><i class="bi bi-check-circle-fill me-2"></i>Quatre (04) photos d'identité récentes.</li>
                    </ul>
                </article>
            </div>

        </div>
    </div>
</section>