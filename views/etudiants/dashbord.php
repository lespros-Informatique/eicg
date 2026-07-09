
<!-- ================================================================
      SECTION RÉSULTATS ÉTUDIANT
================================================================ -->
<section id="student-results" class="section-padding bg-light-custom" aria-label="Résultats étudiant">
    <div class="container">

        <!-- Informations personnelles -->
        <div class="student-profile-card mb-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="section-title mb-3">Informations personnelles</h3>
                </div>
                <div class="col-md-4 text-md-end">
                    <button class="btn btn-outline-custom btn-sm" id="btnPrintProfile">
                        <i class="bi bi-printer me-1"></i>Imprimer
                    </button>
                </div>
            </div>

            <div class="student-profile-header">
                <div class="student-avatar-wrapper" id="student-photo-wrapper">
                    <img id="student-photo" src="" alt="Photo étudiant" style="display: none;">
                    <div class="student-avatar-placeholder" id="student-photo-placeholder">
                        <i class="bi bi-person"></i>
                    </div>
                </div>
                <div class="student-profile-info">
                    <p class="student-profile-name" id="student-nom">--</p>
                    <p class="student-profile-meta" id="student-matricule-meta">Matricule: --</p>
                    <p class="student-profile-meta" id="student-email-meta">--</p>
                </div>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Matricule</span>
                        <span class="info-value" id="student-matricule">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Nom complet</span>
                        <span class="info-value" id="student-nom-full">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value" id="student-email">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Téléphone</span>
                        <span class="info-value" id="student-telephone">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Date de naissance</span>
                        <span class="info-value" id="student-naissance">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Nationalité</span>
                        <span class="info-value" id="student-nationalite">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Lieu de résidence</span>
                        <span class="info-value" id="student-lieu_residence">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Sexe</span>
                        <span class="info-value" id="student-sexe">--</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations parents / tuteur -->
        <div class="parent-card mb-5" id="parent-section">
            <div class="parent-card-header">
                <h3 class="parent-card-title">
                    <i class="bi bi-people"></i> Informations parents / tuteur
                </h3>
                <button class="btn btn-outline-custom btn-sm" id="btnEditParent">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </button>
            </div>
            <div class="parent-grid" id="parent-info">
                <div class="info-item">
                    <span class="info-label">Nom du père</span>
                    <span class="info-value" id="parent-nom_pere">--</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Téléphone père</span>
                    <span class="info-value" id="parent-telephone_pere">--</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Profession père</span>
                    <span class="info-value" id="parent-profession_pere">--</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Nom de la mère</span>
                    <span class="info-value" id="parent-nom_mere">--</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Téléphone mère</span>
                    <span class="info-value" id="parent-telephone_mere">--</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Profession mère</span>
                    <span class="info-value" id="parent-profession_mere">--</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Nom du tuteur</span>
                    <span class="info-value" id="parent-nom_tuteur">--</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Téléphone tuteur</span>
                    <span class="info-value" id="parent-telephone_tuteur">--</span>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="documents-card mb-5" id="documents-section">
            <div class="documents-card-header">
                <h3 class="documents-card-title">
                    <i class="bi bi-folder2-open"></i> Mes documents
                </h3>
                <button class="btn btn-upload-doc btn-sm" id="btnUploadDocument">
                    <i class="bi bi-upload"></i> Ajouter un document
                </button>
            </div>
            <div class="table-responsive">
                <table class="table documents-table">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Date d'ajout</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="documents-list">
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Aucun document disponible</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Formation actuelle -->
        <div class="student-formation-card mb-5">
            <h3 class="section-title mb-4">Formation actuelle</h3>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="info-item">
                        <span class="info-label">Cycle</span>
                        <span class="info-value" id="formation-cycle">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-item">
                        <span class="info-label">Filière</span>
                        <span class="info-value" id="formation-filiere">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-item">
                        <span class="info-label">Niveau</span>
                        <span class="info-value" id="formation-niveau">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-item">
                        <span class="info-label">Classe</span>
                        <span class="info-value" id="formation-classe">--</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historique des paiements -->
        <div class="student-paiements-card">
            <h3 class="section-title mb-4">Historique des paiements</h3>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Référence</th>
                            <th>Type</th>
                            <th>Mode</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody id="paiements-list">
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
</div>
         </div>

     <!-- Emploi du temps -->
     <div class="student-edt-card mb-5" id="edt-section" style="display: none;">
         <div class="d-flex justify-content-between align-items-center mb-4">
             <h3 class="section-title mb-0">Emploi du temps</h3>
             <div>
                 <button class="btn btn-outline-custom btn-sm" id="btnPrintEmploiDuTemps">
                     <i class="bi bi-printer me-1"></i>Imprimer
                 </button>
                 
             </div>
         </div>
         <div id="edt-content">
             <div class="text-center py-4">
                 <div class="spinner-border spinner-border-sm text-primary" role="status">
                     <span class="visually-hidden">Chargement...</span>
                 </div>
             </div>
         </div>
     </div>

     <script>
         function formatHeure(heure) {
             if (!heure) return '--';
             return heure.substring(0, 5);
         }
         
         function renderEmploisTemps(emploisTemps) {
             if (!emploisTemps || emploisTemps.length === 0) {
                 return '<p class="text-muted mb-0">Aucun emploi du temps disponible pour votre classe.</p>';
             }
             
             var jours = {};
             $.each(emploisTemps, function(i, seance) {
                 if (!jours[seance.jour]) jours[seance.jour] = [];
                 jours[seance.jour].push(seance);
             });
             
             var html = '<div class="table-responsive"><table class="table table-sm table-bordered"><thead class="table-light"><tr>';
             var joursList = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
             $.each(joursList, function(i, jour) {
                 if (jours[jour] || Object.keys(jours).length > 0) {
                     html += '<th class="text-center small">' + jour.charAt(0).toUpperCase() + jour.slice(1) + '</th>';
                 }
             });
             html += '</tr></thead><tbody><tr>';
             
             $.each(joursList, function(i, jour) {
                 if (jours[jour] && jours[jour].length > 0) {
                     html += '<td class="p-2 align-top"><small>';
                     $.each(jours[jour], function(j, seance) {
                         html += '<div class="mb-2"><strong>' + formatHeure(seance.heure_debut) + '-' + formatHeure(seance.heure_fin) + '</strong><br>';
                         html += '<span class="text-primary">' + (seance.libelle_matiere || '--') + '</span><br>';
                         html += '<span class="text-muted">' + (seance.libelle_salle || '--') + '</span></div>';
                     });
                     html += '</small></td>';
                 } else {
                     html += '<td class="text-muted small">-</td>';
                 }
             });
             html += '</tr></tbody></table></div>';
             
             return html;
         }
     </script>

     </div>
 </section>

<!-- ================================================================
     MODAL REIMPRESSION PAIEMENT
================================================================ -->
<div class="modal fade" id="recuModal" tabindex="-1" aria-labelledby="recuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="recuModalLabel">
                    <i class="bi bi-receipt me-2"></i>Reçu de paiement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body" id="recuContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Fermer
                </button>
                <button type="button" class="btn btn-secondary-custom" id="btnPrintRecu">
                    <i class="bi bi-printer me-1"></i>Imprimer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ================================================================
     MODAL EDITION INFORMATIONS PARENTS/TUTEUR
=============================================================== -->
<div class="modal fade" id="parentModal" tabindex="-1" aria-labelledby="parentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="parentModalLabel">
                    <i class="bi bi-people me-2"></i>Modifier les informations parents / tuteur
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <form id="parentForm">
                    <input type="hidden" name="etudiant_code" id="parent_etudiant_code">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom du père</label>
                            <input type="text" class="form-control custom-input" name="nom_pere" id="parent_nom_pere">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone père</label>
                            <input type="text" class="form-control custom-input" name="telephone_pere" id="parent_telephone_pere">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Profession père</label>
                            <input type="text" class="form-control custom-input" name="profession_pere" id="parent_profession_pere">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nom de la mère</label>
                            <input type="text" class="form-control custom-input" name="nom_mere" id="parent_nom_mere">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone mère</label>
                            <input type="text" class="form-control custom-input" name="telephone_mere" id="parent_telephone_mere">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Profession mère</label>
                            <input type="text" class="form-control custom-input" name="profession_mere" id="parent_profession_mere">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nom du tuteur</label>
                            <input type="text" class="form-control custom-input" name="nom_tuteur" id="parent_nom_tuteur">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone tuteur</label>
                            <input type="text" class="form-control custom-input" name="telephone_tuteur" id="parent_telephone_tuteur">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-secondary-custom" id="btnSaveParent">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ================================================================
     MODAL UPLOAD DOCUMENT
=============================================================== -->
<div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="documentModalLabel">
                    <i class="bi bi-upload me-2"></i>Ajouter un document
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <form id="documentForm">
                    <input type="hidden" name="etudiant_code" id="document_etudiant_code">
                    <div class="mb-3">
                        <label class="form-label">Libellé du document</label>
                        <input type="text" class="form-control custom-input" name="libelle_document" id="document_libelle" placeholder="Ex: Bulletin de notes, Certificat..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fichier</label>
                        <input type="file" class="form-control custom-input" name="document" id="document_file" accept=".pdf,.jpg,.jpeg,.png" required>
                        <div class="form-text">Formats acceptés : PDF, JPG, PNG (max 5 Mo)</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-secondary-custom" id="btnSaveDocument">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>