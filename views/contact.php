<!-- ================================================================
      SECTION HERO – Contact
==================================================================================== -->
<section id="hero" class="hero-section" aria-label="Contactez-nous">
    <div class="container">
        <div class="row align-items-center min-vh-hero">

            <!-- CONTENU TEXTE -->
            <div class="col-lg-7 col-xl-6">
                <div class="hero-content">
                    <span class="hero-badge">Contact</span>
                    <h1 class="hero-title">
                        Contactez le Groupe EICG <br>
                        <span class="text-accent"
                            style="font-size: 0.65em; font-weight: 600; display: block; margin-top: 5px;">
                            Une question ? Une demande ?
                        </span>
                    </h1>
                    <p class="hero-description">
                        N'hésitez pas à nous contacter pour toute information complémentaire 
                        sur nos formations, admissions ou partenariats.
                    </p>
                    <div class="hero-actions d-flex flex-wrap gap-3 mt-4">
                        <a href="#contact-info" class="btn btn-secondary-custom btn-lg">
                            <i class="bi bi-telephone-fill me-2"></i>Nos coordonnées
                        </a>
                        <a href="#map-section" class="btn btn-outline-custom btn-lg">
                            <i class="bi bi-geo-alt-fill me-2"></i>Nous localiser
                        </a>
                    </div>
                </div>
            </div>

            <!-- IMAGE / VISUEL HERO -->
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-end">
                <div class="hero-visual" aria-hidden="true">
                    <div class="hero-img-wrapper">
                        <img src="<?= ASSETS ?>images/call.jpg" alt="Contact EICG">
                    </div>
                    <!-- BADGE FLOTTANT -->
                    <div class="floating-badge">
                        <i class="bi bi-chat-right-text-fill"></i>
                        <div>
                            <strong>Contactez-nous</strong>
                            <small>24h/7j</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================================================================
      SECTION INFORMATIONS DE CONTACT
==================================================================================== -->
<section id="contact-info" class="section-padding bg-white" aria-labelledby="contact-info-title">
    <div class="container">

        <!-- EN-TÊTE DE SECTION -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Coordonnées</span>
            <h2 id="contact-info-title" class="section-title">Nos Informations de Contact</h2>
            <div class="section-divider" aria-hidden="true"></div>
        </div>

        <div class="row g-4">

            <!-- ADRESSE -->
            <div class="col-lg-3 col-md-6">
                <article class="contact-card h-100" aria-label="Notre adresse">
                    <div class="contact-icon-alt">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h4>Adresse</h4>
                    <p class="mb-0">Groupe EICG Campus<br>Bouaké, Côte d'Ivoire</p>
                </article>
            </div>

            <!-- TÉLÉPHONE -->
            <div class="col-lg-3 col-md-6">
                <article class="contact-card h-100" aria-label="Téléphone">
                    <div class="contact-icon-alt">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <h4>Téléphone</h4>
                    <p class="mb-0">
                        <a href="tel:+2250700000000">+225 07 00 00 00 00</a>
                    </p>
                </article>
            </div>

            <!-- EMAIL -->
            <div class="col-lg-3 col-md-6">
                <article class="contact-card h-100" aria-label="Email">
                    <div class="contact-icon-alt">
                        <i class="bi bi-envelope-at-fill"></i>
                    </div>
                    <h4>Email</h4>
                    <p class="mb-0">
                        <a href="mailto:contact@eicg-edu.com">contact@eicg-edu.com</a>
                    </p>
                </article>
            </div>

            <!-- HORAIRES -->
            <div class="col-lg-3 col-md-6">
                <article class="contact-card h-100" aria-label="Horaires d'ouverture">
                    <div class="contact-icon-alt">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <h4>Horaires</h4>
                    <p class="mb-0">Lundi - Vendredi<br>8h00 - 17h30</p>
                </article>
            </div>

        </div>
    </div>
</section>

<!-- ================================================================
      SECTION FORMULAIRE DE CONTACT
==================================================================================== -->
<section id="contact-form-section" class="section-padding bg-light-custom" aria-labelledby="contact-form-title">
    <div class="container">

        <!-- EN-TÊTE DE SECTION -->
        <div class="section-header text-center mb-5">
            <span class="section-label">Envoyez-nous un message</span>
            <h2 id="contact-form-title" class="section-title">Formulaire de Contact</h2>
            <div class="section-divider" aria-hidden="true"></div>
            <p class="section-subtitle">
                Une question sur nos formations, les admissions ou les partenariats ? Écrivez-nous.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="contact-form-wrapper">
                    <!-- ALERTES -->
                    <div id="contactFormAlert" class="alert alert-success d-none" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Votre message a été envoyé avec succès !
                    </div>
                    <div id="contactFormError" class="alert alert-danger d-none" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Veuillez remplir tous les champs obligatoires.
                    </div>

                    <form id="contactFormPure" novalidate aria-label="Formulaire de contact">
                        <div class="row g-3">
                            <!-- Nom complet -->
                            <div class="col-sm-6">
                                <label for="contact_nom" class="form-label">Nom complet <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" class="form-control custom-input" id="contact_nom" name="nom"
                                    placeholder="Votre nom complet" required aria-required="true">
                                <div class="invalid-feedback">Le nom est obligatoire.</div>
                            </div>

                            <!-- Email -->
                            <div class="col-sm-6">
                                <label for="contact_email" class="form-label">Adresse email <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="email" class="form-control custom-input" id="contact_email" name="email"
                                    placeholder="votre@email.com" required aria-required="true">
                                <div class="invalid-feedback">Un email valide est requis.</div>
                            </div>

                            <!-- Téléphone -->
                            <div class="col-sm-6">
                                <label for="contact_telephone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control custom-input" id="contact_telephone" name="telephone"
                                    placeholder="+225 XX XX XX XX">
                            </div>

                            <!-- Objet -->
                            <div class="col-sm-6">
                                <label for="contact_objet" class="form-label">Objet <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select custom-input" id="contact_objet" name="objet" required aria-required="true">
                                    <option value="" disabled selected>Choisir un sujet</option>
                                    <option value="renseignement">Renseignement sur les formations</option>
                                    <option value="admission">Admission / Inscription</option>
                                    <option value="partenariat">Partenariat</option>
                                    <option value="autre">Autre</option>
                                </select>
                                <div class="invalid-feedback">Veuillez choisir un objet.</div>
                            </div>

                            <!-- Message -->
                            <div class="col-12">
                                <label for="contact_message" class="form-label">Message <span class="text-danger" aria-hidden="true">*</span></label>
                                <textarea class="form-control custom-input" id="contact_message" name="message" rows="5"
                                    placeholder="Votre message..." required aria-required="true"></textarea>
                                <div class="invalid-feedback">Le message est obligatoire.</div>
                            </div>

                            <!-- Consentement -->
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="contact_rgpd" name="rgpd" required aria-required="true">
                                    <label class="form-check-label small" for="contact_rgpd">
                                        J'accepte que mes données soient traitées conformément à la politique de confidentialité EICG. <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <div class="invalid-feedback">Vous devez accepter pour envoyer votre message.</div>
                                </div>
                            </div>

                            <!-- BOUTON ENVOI -->
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom btn-lg w-100" id="submitBtnContact">
                                    <span class="btn-text">
                                        <i class="bi bi-send me-2"></i>Envoyer le message
                                    </span>
                                    <span class="btn-loading d-none">
                                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                        Envoi...
                                    </span>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ================================================================
      SECTION CARTE GOOGLE MAPS
==================================================================================== -->
<section id="map-section" class="py-5 bg-white" aria-label="Localisation">
    <div class="container">

        <div class="section-header text-center mb-4">
            <span class="section-label">Où nous trouver</span>
            <h2 class="section-title">Localisation</h2>
            <div class="section-divider" aria-hidden="true"></div>
        </div>

        <div class="map-wrapper rounded-lg overflow-hidden shadow-md">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.094!2d-4.0198!3d7.7012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0!2sBouaké%2C%20Côte%20d%27Ivoire!5e0!3m2!1sfr!2s!4v1700000000000"
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                aria-label="Carte Google Maps - Localisation Groupe EICG">
            </iframe>
        </div>

    </div>
</section>
