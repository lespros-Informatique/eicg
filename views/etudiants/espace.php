<!-- ================================================================
     SECTION HERO – Espace Étudiant
================================================================ -->


<!-- ================================================================
     SECTION RECHERCHE MATRICULE
================================================================ -->
<section class="section-padding bg-white" aria-label="Recherche étudiant">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-6">

                <div class="espace-search-card">
                    <div class="text-center mb-4">
                        <div class="espace-icon-circle mb-3">
                            <i class="bi bi-search"></i>
                        </div>
                        <h3 class="mb-2">Accéder à mon espace</h3>
                        <p class="text-muted mb-0">
                            Saisissez votre matricule pour consulter vos informations
                        </p>
                    </div>

                    <div class="espace-search-box">
                        <label for="matriculeSearch" class="form-label small text-muted">Matricule étudiant</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                            <input type="text" class="form-control custom-input" id="matriculeSearch" placeholder="Ex: ETUD-XXXXXX">
                            <button class="btn btn-secondary-custom" type="button" id="btnSearchEspace">
                                <span class="btn-text">Rechercher</span>
                            </button>
                        </div>
                        <div id="espaceAlert" class="mt-3 d-none"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
