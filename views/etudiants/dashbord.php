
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

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Matricule</span>
                        <span class="info-value" id="student-matricule">--</span>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="info-item">
                        <span class="info-label">Nom complet</span>
                        <span class="info-value" id="student-nom">--</span>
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
                 <button class="btn btn-secondary-custom btn-sm" id="btnDownloadEmploiDuTemps_no_execute">
                     <i class="bi bi-download me-1"></i>PDF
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