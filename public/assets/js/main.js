/* ================================================================
     EICG – École d'Excellence | JavaScript (jQuery)
     Auteur  : Template Scolaire
     Version : 2.0.0
     ================================================================ */

$(document).ready(function() {
    "use strict";

    // -------------------------------------------------------------------------
    // FONCTION RÉUTILISABLE DE VALIDATION DE FORMULAIRE
    // -------------------------------------------------------------------------
    window.EICGFormValidation = {
        validate: function(formSelector, options) {
            var defaults = {
                alertSuccess: '#formAlert',
                alertError: '#formError',
                submitBtn: '#submitBtn',
                loadingDelay: 1500
            };
            var settings = $.extend({}, defaults, options);

            $(formSelector).on('submit', function(e) {
                var form = $(this);
                var alertSuccess = $(settings.alertSuccess, form.closest('section'));
                var alertError = $(settings.alertError, form.closest('section'));
                
                // Si les alertes ne sont pas trouvées dans la section, chercher globalement
                if (alertSuccess.length === 0) alertSuccess = $(settings.alertSuccess);
                if (alertError.length === 0) alertError = $(settings.alertError);
                
                var submitBtn = form.find(settings.submitBtn).length ? 
                    form.find(settings.submitBtn) : $(settings.submitBtn);

                // Cacher les alertes précédentes
                alertSuccess.addClass('d-none');
                alertError.addClass('d-none');

                // Vérification HTML5 Bootstrap
                if (form[0].checkValidity() === false) {
                    e.preventDefault();
                    e.stopPropagation();
                    form.addClass('was-validated');
                    if (alertError.length) {
                        alertError.removeClass('d-none');
                        $('html, body').animate({
                            scrollTop: alertError.offset().top - 120
                        }, 300);
                    }
                } else {
                    // Formulaire valide – simulation d'envoi AJAX
                    e.preventDefault();
                    form.removeClass('was-validated');
                    
                    // État de chargement du bouton
                    submitBtn.prop('disabled', true);
                    submitBtn.find('.btn-text').addClass('d-none');
                    submitBtn.find('.btn-loading').removeClass('d-none');

                    // Simulation d'un délai réseau
                    setTimeout(function() {
                        // Rétablir le bouton
                        submitBtn.prop('disabled', false);
                        submitBtn.find('.btn-text').removeClass('d-none');
                        submitBtn.find('.btn-loading').addClass('d-none');

                        // Afficher le message de succès
                        alertSuccess.removeClass('d-none');
                        
                        // Réinitialiser le formulaire
                        form[0].reset();

                        // Scroll vers l'alerte de succès
                        if (alertSuccess.length) {
                            $('html, body').animate({
                                scrollTop: alertSuccess.offset().top - 120
                            }, 300);
                        }
                    }, settings.loadingDelay);
                }
            });
        }
    };

    // 1. Mise à jour de l'année en cours dans le footer
    $('#currentYear').text(new Date().getFullYear());

    // 2. Gestion du Header au défilement (Scroll)
    var header = $('#mainNav');
    $(window).on('scroll', function() {
        if ($(window).scrollTop() > 50) {
            header.addClass('scrolled');
        } else {
            header.removeClass('scrolled');
        }
    });

    // 2b. Scroll reveal – Intersection Observer + stagger dans les row
    (function() {
        var observer;
        function initReveal() {
            if ('IntersectionObserver' in window) {
                observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            var el = $(entry.target);
                            el.addClass('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

                $('.reveal').each(function() {
                    observer.observe(this);
                });

                // Stagger pour les cartes dans les row
                $('.row').each(function() {
                    var $row = $(this);
                    var $reveals = $row.children('.reveal');
                    if ($reveals.length > 1) {
                        $reveals.each(function(index) {
                            var delay = index * 0.12;
                            $(this).css('transition-delay', delay + 's');
                        });
                    }
                });
            } else {
                // Fallback immédiat si pas d'IntersectionObserver
                $('.reveal').addClass('is-visible');
            }
        }
        initReveal();
    })();

    // 2c. Swiper – actualités (initialisé après reveal pour avoir les bonnes dimensions)
    var newsSwiperInstance = null;
    function initNewsSwiper() {
        if (newsSwiperInstance) return;
        var swiperEl = document.querySelector('.newsSwiper');
        if (!swiperEl || typeof Swiper === 'undefined') return;
        newsSwiperInstance = new Swiper('.newsSwiper', {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            speed: 900,
            effect: 'slide',
            grabCursor: true,
            centeredSlides: false,
            watchSlidesProgress: true,
            keyboard: {
                enabled: true
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
            },
            breakpoints: {
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                }
            },
            on: {
                init: function () {
                    $(swiperEl).addClass('is-swiper-ready');
                }
            }
        });
    }

    function destroyNewsSwiper() {
        if (newsSwiperInstance) {
            newsSwiperInstance.destroy(true, true);
            newsSwiperInstance = null;
        }
    }

    // Initialiser quand la section est révélée + après la fin de l'animation reveal
    var newsRevealObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                destroyNewsSwiper();
                setTimeout(initNewsSwiper, 1300);
                newsRevealObserver.unobserve(entry.target);
            } else {
                destroyNewsSwiper();
            }
        });
    }, { threshold: 0.05 });
    var newsSwiperSection = document.querySelector('#actualites.reveal');
    if (newsSwiperSection) {
        newsRevealObserver.observe(newsSwiperSection);
    } else {
        setTimeout(initNewsSwiper, 800);
    }

    // 2d. Typewriter – boucle écriture / effacement caractère par caractère
    (function() {
        function runTypewriter(el) {
            var $el = $(el);
            var fullText = $el.data('text') || $el.text();
            var current = '';
            var index = 0;
            var isDeleting = false;
            var speed = 55;

            function tick() {
                if (!isDeleting) {
                    current = fullText.substring(0, index + 1);
                    index++;
                    $el.text(current);
                    if (current === fullText) {
                        isDeleting = true;
                        setTimeout(tick, 2200 + Math.random() * 800);
                        return;
                    }
                    setTimeout(tick, speed + Math.random() * 40);
                } else {
                    current = fullText.substring(0, index - 1);
                    index--;
                    $el.text(current);
                    if (current === '') {
                        isDeleting = false;
                        index = 0;
                        setTimeout(tick, 500 + Math.random() * 600);
                        return;
                    }
                    setTimeout(tick, 28 + Math.random() * 20);
                }
            }

            setTimeout(tick, 600 + Math.random() * 400);
        }

        $('.typewriter').each(function() {
            runTypewriter(this);
        });
    })();

    // 3. Gestion du bouton "Retour en haut" (Back to Top)
    var backToTopBtn = $('#backToTop');
    $(window).on('scroll', function() {
        if ($(window).scrollTop() > 300) {
            backToTopBtn.addClass('visible');
        } else {
            backToTopBtn.removeClass('visible');
        }
    });

    backToTopBtn.on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({ scrollTop: 0 }, 'slow');
    });

    // 4. Fermeture automatique du menu mobile après clic sur un lien
    $('.navbar-nav .nav-link:not(.dropdown-toggle)').on('click', function() {
        if ($('.navbar-collapse').hasClass('show')) {
            $('.navbar-toggler').click();
        }
    });

    // Mise à jour du lien actif selon l'URL courante
    function setActiveNavLink() {
        var path = window.location.pathname.replace(/\/+$/, '');
        var homePath = '/eicg';
        
        console.log('setActiveNavLink - path:', path, 'homePath:', homePath);
        
        $('.navbar-nav .nav-link, .navbar-nav .dropdown-item').removeClass('active');
        
        var routeMap = {
            '/eicg/about': { text: 'Qui sommes-nous ?', dropdownText: 'Présentation' },
            '/eicg/galerie': { text: 'Nos Galeries', dropdownText: 'Présentation' },
            '/eicg/cabinet': { text: 'Cabinet', dropdownText: null },
            '/eicg/espace': { text: 'Espace Etudiant', dropdownText: null },
            '/eicg/contact': { text: 'Contact', dropdownText: null }
        };
        
        var route = routeMap[path];
        if (!route && (path === homePath || path === '')) {
            route = { text: 'Accueil', dropdownText: null };
        }
        
        if (route) {
            console.log('Matching route:', route.text);
            var allNavLinks = $('.navbar-nav').find('.nav-link, .dropdown-item');
            console.log('Nav links count:', allNavLinks.length);
            allNavLinks.each(function() {
                console.log('Link text:', JSON.stringify($(this).text().trim()), 'href:', $(this).attr('href'));
            });
            
            var $link = allNavLinks.filter(function() {
                return $(this).text().trim() === route.text;
            });
            console.log('Matched links count:', $link.length);
            $link.addClass('active');
            
            if (route.dropdownText) {
                $('.navbar-nav').find('.dropdown-toggle').filter(function() {
                    return $(this).text().trim() === route.dropdownText;
                }).addClass('active');
            }
        }
    }

    setActiveNavLink();

    // 5. Animation simple des compteurs (Statistiques Hero)
    function animateCounters() {
        $('.stat-number').each(function() {
            var $this = $(this);
            var target = parseInt($this.attr('data-target'));
            if (!isNaN(target)) {
                $({ countNum: 0 }).animate({
                    countNum: target
                }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function() {
                        $this.text(Math.floor(this.countNum));
                    },
                    complete: function() {
                        $this.text(this.countNum);
                    }
                });
            }
        });
    }

    // Lancement de l'animation des stats
    if ($('#hero').length > 0 && $('.stat-number[data-target]').length > 0) {
        animateCounters();
    }

    // 6. Validation du formulaire d'inscription (home page)
    EICGFormValidation.validate('#inscriptionForm', {
        submitBtn: '#submitBtnNouvelle'
    });

    // 7. Validation du formulaire de réinscription
    EICGFormValidation.validate('#reinscriptionForm', {
        submitBtn: '#submitBtnReinscription'
    });

    // 8. Validation du formulaire de contact
    EICGFormValidation.validate('#contactFormPure', {
        alertSuccess: '#contactFormAlert',
        alertError: '#contactFormError',
        submitBtn: '#submitBtnContact'
    });

    // 9. Simulation de recherche de matricule (Front-End uniquement)
    $('#btnRechercher').on('click', function() {
        var matricule = $('#matricule').val();
        if (matricule) {
            // Simulation - affiche les résultats factices
            $('#resultatsRecherche').removeClass('d-none');
            $('#resultatsRecherche').addClass('animate-on-scroll visible');
            
            // Ici, en Front-End uniquement, on montre des données factices
            $('#studentName').text('Étudiant EICG');
            $('#studentMatricule').text('Matricule: ' + matricule);
            $('#studentFormation').text('BTS Commerce');
            $('#studentAnnee').text('Année 2');
            
            $('html, body').animate({
                scrollTop: $('#resultatsRecherche').offset().top - 100
            }, 500);
        }
    });

    // Phone formatting (0X XX XX XX XX - 10 chiffres)
    $('#telephone').on('input', function() {
        var val = $(this).val().replace(/\D/g, '');
        if (val.length > 10) {
            val = val.substring(0, 10);
        }
        if (val.length >= 2) {
            val = val.substring(0, 2) + ' ' + val.substring(2, 4) + ' ' + val.substring(4, 6) + ' ' + val.substring(6, 8) + ' ' + val.substring(8, 10);
        }
        $(this).val(val);
    });
    window.currentStep = 1;
    var totalSteps = 3;

    function updateStepper() {
        $('.stepper-item').removeClass('active completed');
        $('.stepper-item[data-step="' + window.currentStep + '"]').addClass('active');
        for (var i = 1; i < window.currentStep; i++) {
            $('.stepper-item[data-step="' + i + '"]').addClass('completed');
        }
        var progressPercent = ((window.currentStep - 1) / (totalSteps - 1)) * 100;
        $('.stepper-progress-bar').css('width', progressPercent + '%');
        $('.step-content').removeClass('active');
        $('#step-' + window.currentStep).addClass('active');
    }

    window.updateStepper = updateStepper;

    function validateStep(step) {
        var form = $('#inscriptionFormStepper');
        var inputs = $('#step-' + step + ' :input[required]');
        var isValid = true;
        inputs.each(function() {
            if (!$(this).val() || (this.type === 'checkbox' && !$(this).is(':checked'))) {
                isValid = false;
                return false;
            }
        });
        return isValid;
    }

    function updatePreview() {
        var nom = $('#nom').val() || '';
        var prenom = $('#prenom').val() || '';
        $('#preview-nom').text((nom + ' ' + prenom).trim() || '-');
        $('#preview-email').text($('#email').val() || '-');
        $('#preview-telephone').text($('#telephone').val() || '-');
        $('#preview-date_naissance').text($('#date_naissance').val() || '-');
        $('#preview-lieu_naissance').text($('#lieu_naissance').val() || '-');
        $('#preview-sexe').text($('#sexe').val() || '-');
        $('#preview-nationalite').text($('#nationalite').val() || '-');
        $('#preview-lieu_residence').text($('#lieu_residence').val() || '-');
        var photoName = $('#photo_etudiant').data('uploaded-name') || ($('#photo_etudiant')[0].files[0] ? $('#photo_etudiant')[0].files[0].name : '-');
        $('#preview-photo_etudiant').text(photoName);
        var photoPreview = $('#photo_etudiant').data('uploaded-preview');
        if (photoPreview) {
            $('#preview-photo-thumb').attr('src', photoPreview).show();
        } else {
            $('#preview-photo-thumb').hide().attr('src', '');
        }
        $('#preview-piece_identite').text($('#piece_identite').val() || '-');
        $('#preview-numero_cni').text($('#numero_cni').val() || '-');
        $('#preview-cycle').text($('#cycle option:selected').text() || '-');
        $('#preview-filiere').text($('#filiere option:selected').text() || '-');
        var affectation = '-';
        if ($('#affectation_etat_oui').is(':checked')) {
            affectation = 'Oui';
        } else if ($('#affectation_etat_non').is(':checked')) {
            affectation = 'Non';
        }
        $('#preview-affectation_etat').text(affectation);
        $('#preview-niveau').text($('#niveau option:selected').text() || '-');
        $('#preview-classe').text($('#classe option:selected').text() || '-');
    }

    window.updatePreviewFromForm = updatePreview;

    // Les select sont gérés par module_inscription.js

    // Gestion des filières dynamiques - déléguée à module_inscription.js
    // Les selects cycle/filiere/niveau/classe sont chargés via AJAX

    $('#btnStep1Next').on('click', function() {
        var step1Valid = true;
        var today = new Date().toISOString().split('T')[0];
        
        $('#step-1 :input[required]').each(function() {
            if (!$(this).val()) {
                step1Valid = false;
            }
        });

        var photoFile = $('#photo_etudiant')[0].files[0];
        if (!photoFile) {
            step1Valid = false;
        }
        
        var phone = $('#telephone').val();
        var phoneDigits = phone.replace(/\s/g, '');
        var validPrefix = ['01', '05', '07'];
        var hasValidPrefix = validPrefix.some(prefix => phoneDigits.startsWith(prefix));
        
        if (phoneDigits.length !== 10 || !hasValidPrefix) {
            step1Valid = false;
            $('#telephone').addClass('is-invalid');
        } else {
            $('#telephone').removeClass('is-invalid');
        }
        
        var birthDate = $('#date_naissance').val();
        if (birthDate && birthDate > today) {
            step1Valid = false;
            $('#date_naissance').addClass('is-invalid');
        } else {
            $('#date_naissance').removeClass('is-invalid');
        }
        
        if (step1Valid) {
            window.currentStep = 2;
            updateStepper();
            saveFormState && saveFormState();
        } else {
            $('#step-1').addClass('was-validated');
        }
    });

    $('#btnStep2Prev').on('click', function() {
        window.currentStep = 1;
        updateStepper();
        saveFormState && saveFormState();
    });

    $('#step-1 input, #step-1 select, #step-1 textarea').on('change input', function() {
        saveFormState && saveFormState();
    });

    $('#step-2 input, #step-2 select, #step-2 textarea').on('change input', function() {
        saveFormState && saveFormState();
    });

    $('#btnStep2Next').on('click', function() {
        var step2Valid = true;
        $('#step-2 :input[required]').each(function() {
            if (!$(this).val() && !$(this).prop('disabled')) {
                step2Valid = false;
            }
        });
        var affectationOk = true;
        if (!$('#affectation_etat_block').hasClass('d-none')) {
            affectationOk = $('input[name="affectation_etat"]:checked').val() ? true : false;
        }
        if (step2Valid && affectationOk && $('#cycle').val() && $('#filiere').val() && $('#niveau').val() && $('#classe').val()) {
            updatePreview();
            window.currentStep = 3;
            updateStepper();
            saveFormState && saveFormState();
        } else {
            $('#step-2').addClass('was-validated');
            if (!affectationOk) {
                $.notify('Veuillez sélectionner une affectation (Oui ou Non)', 'error');
            }
        }
    });

    $('#btnStep3Prev').on('click', function() {
        window.currentStep = 2;
        updateStepper();
        saveFormState && saveFormState();
    });

    // 11. Validation du formulaire stepper final
    $('#inscriptionFormStepper').on('submit', function(e) {
        var form = $(this);
        var submitBtn = $('#btnSubmitFinal');
        var alertSuccess = $('#formAlertSuccess', form.closest('section'));
        var alertError = $('#formAlertError', form.closest('section'));
        
        alertSuccess.addClass('d-none');
        alertError.addClass('d-none');
        
        if (form[0].checkValidity() === false) {
            e.preventDefault();
            e.stopPropagation();
            form.addClass('was-validated');
            alertError.removeClass('d-none');
            $('html, body').animate({
                scrollTop: alertError.offset().top - 120
            }, 300);
        } else {
            e.preventDefault();
            form.removeClass('was-validated');
            
            if (typeof submitInscription === 'function') {
                var formData = new FormData();
                form.find('input, select, textarea').each(function() {
                    var field = this;
                    if (!field.name || field.disabled) {
                        return;
                    }
                    if (field.type === 'file') {
                        if (field.files && field.files.length > 0) {
                            formData.append(field.name, field.files[0]);
                        }
                    } else if (field.type !== 'submit' && field.type !== 'button' && field.type !== 'reset') {
                        if (field.type === 'radio') {
                            if (!field.checked) {
                                return;
                            }
                        }
                        formData.append(field.name, $(field).val());
                    }
                });
                submitInscription(formData, submitBtn);
            }
        }
    });

    // HERO IMAGE SLIDER - Infinite fade transition
    (function() {
        var heroImages = $('.hero-img');
        var slideCount = heroImages.length;
        var currentIndex = 0;

        if (slideCount > 0) {
            heroImages.eq(0).addClass('active');

            setInterval(function() {
                heroImages.eq(currentIndex).removeClass('active');
                currentIndex = (currentIndex + 1) % slideCount;
                heroImages.eq(currentIndex).addClass('active');
            }, 4000);
        }
    })();

    // Fonction pour formater l'heure
    function formatHeure(heure) {
        if (!heure) return '--';
        return heure.substring(0, 5);
    }

    // Fonction pour rendre l'emploi du temps (définie globalement)
    window.renderEmploisTemps = function(emploisTemps) {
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
    };

    // ESPACE ÉTUDIANT - Recherche par matricule
    $('#btnSearchEspace').on('click', function() {
        var matricule = $('#matriculeSearch').val();
        var alertBox = $('#espaceAlert');

        console.log('Recherche matricule:', matricule);
        console.log('URL AJAX:', URL_AJAX_INSCRIPTION);

        if (!matricule) {
            alertBox.removeClass('d-none').html('<div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>Veuillez saisir un matricule</div>');
            return;
        }

        var btn = $(this);
        btn.prop('disabled', true).find('.btn-text').text('Recherche...');

        $.ajax({
            url: URL_AJAX_INSCRIPTION,
            method: 'POST',
            data: { action: 'search_espace', matricule: matricule },
            dataType: 'json',
            success: function(response) {
                console.log('Réponse reçue:', response);
                console.log('Code reçu:', response.code, 'Type:', typeof response.code);
                
                btn.prop('disabled', false).find('.btn-text').text('Rechercher');

                if (String(response.code) === '404' || String(response.code) === '400') {
                    console.log('Erreur:', response.message);
                    alertBox.removeClass('d-none').html('<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i>' + response.message + '</div>');
                    $('#student-results').hide();
                    return;
                }

                console.log('Vérification code - valeur:', response.code, '- type:', typeof response.code);
                
                if (String(response.code) === '200') {
                    console.log('Code 200 détecté, redirection vers le dashboard...');
                    
                    localStorage.setItem('espace_student_data', JSON.stringify(response.data));
                    window.location.href = HOME_URL + 'espace/dashboard?matricule=' + encodeURIComponent(matricule);
                }
            },
error: function(xhr, status, error) {
            console.log('Erreur AJAX:', status, error, xhr.responseText);
            btn.prop('disabled', false).find('.btn-text').text('Rechercher');
            alertBox.removeClass('d-none').html('<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i>Erreur serveur</div>');
        }
    });
});
 
    // Restauration des données après rafraîchissement ou redirection
    var savedData = localStorage.getItem('espace_student_data');
    if (savedData && window.location.pathname.includes('espace/dashboard')) {
        try {
            var data = JSON.parse(savedData);
            displayStudentResults(data);
        } catch (e) {
            console.log('Erreur parsing localStorage:', e);
        }
    }
    
function displayStudentResults(data) {
        console.log('Affichage données restaurées:', data);
        var student = data.student;
        var inscription = data.inscription;
        var paiements = data.paiements;
        var parent = data.parent;
        var documents = data.documents;
        
        if ($('#matriculeSearch').length) {
            $('#matriculeSearch').val(student.matricule_etudiant || '');
        }
        $('#student-matricule').text(student.matricule_etudiant || '--');
        $('#student-matricule-meta').text('Matricule: ' + (student.matricule_etudiant || '--'));
        $('#student-nom').text(((student.nom_etudiant || '') + ' ' + (student.prenom_etudiant || '')).trim() || '--');
        $('#student-nom-full').text(((student.nom_etudiant || '') + ' ' + (student.prenom_etudiant || '')).trim() || '--');
        $('#student-email').text(student.email_etudiant || '--');
        $('#student-email-meta').text(student.email_etudiant || '--');
        $('#student-telephone').text(student.telephone_etudiant || '--');
        $('#student-naissance').text(student.date_naissance_etudiant || '--');
        $('#student-nationalite').text(student.nationalite_etudiant || '--');
        $('#student-lieu_residence').text(student.lieu_residence_etudiant || '--');
        $('#student-sexe').text(student.sexe_etudiant || '--');

        var photoSrc = student.photo_etudiant ? '<?= ASSETS ?>uploads/etudiants/' + student.photo_etudiant : '';
        if (photoSrc) {
            $('#student-photo').attr('src', photoSrc).show();
            $('#student-photo-placeholder').hide();
        } else {
            $('#student-photo').hide();
            $('#student-photo-placeholder').show();
        }

        if (inscription) {
            $('#formation-cycle').text(inscription.libelle_cycle || '--');
            $('#formation-filiere').text(inscription.libelle_filiere || '--');
            $('#formation-niveau').text(inscription.libelle_niveau || '--');
            $('#formation-classe').text(inscription.libelle_classe || '--');
        }

        if (parent) {
            $('#parent-nom_pere').text(parent.nom_pere || '--');
            $('#parent-telephone_pere').text(parent.telephone_pere || '--');
            $('#parent-profession_pere').text(parent.profession_pere || '--');
            $('#parent-nom_mere').text(parent.nom_mere || '--');
            $('#parent-telephone_mere').text(parent.telephone_mere || '--');
            $('#parent-profession_mere').text(parent.profession_mere || '--');
            $('#parent-nom_tuteur').text(parent.nom_tuteur || '--');
            $('#parent-telephone_tuteur').text(parent.telephone_tuteur || '--');
        } else {
            $('#parent-nom_pere').text('--');
            $('#parent-telephone_pere').text('--');
            $('#parent-profession_pere').text('--');
            $('#parent-nom_mere').text('--');
            $('#parent-telephone_mere').text('--');
            $('#parent-profession_mere').text('--');
            $('#parent-nom_tuteur').text('--');
            $('#parent-telephone_tuteur').text('--');
        }
        $('#parent-section').show();

        var documentsHtml = '';
        if (documents && documents.length > 0) {
            $.each(documents, function(i, doc) {
                var date = doc.created_at_document ? new Date(doc.created_at_document).toLocaleDateString('fr-FR') : '--';
                documentsHtml += '<tr>';
                documentsHtml += '<td class="doc-name">' + (doc.libelle_document || 'Document ' + (i + 1)) + '</td>';
                documentsHtml += '<td class="doc-date">' + date + '</td>';
                documentsHtml += '<td class="text-end">';
                if (doc.lien_document) {
                    documentsHtml += '<a href="<?= ASSETS ?>uploads/documents/' + doc.lien_document + '" target="_blank" class="btn-download-doc" download>';
                    documentsHtml += '<i class="bi bi-download"></i> Télécharger';
                    documentsHtml += '</a>';
                } else {
                    documentsHtml += '<span class="text-muted small">Non disponible</span>';
                }
                documentsHtml += '</td>';
                documentsHtml += '</tr>';
            });
        } else {
            documentsHtml = '<tr><td colspan="3" class="text-center py-4 text-muted">Aucun document disponible</td></tr>';
        }
        $('#documents-list').html(documentsHtml);

        var paiementsHtml = '';
        if (paiements && paiements.length > 0) {
            $.each(paiements, function(i, p) {
                var statutClass = p.statut_paiement === 'confirme' ? 'confirme' : 'en_attente';
                var typePaiement = p.type_paiement || 'Scolarité';
                var modePaiement = p.mode_paiement || '--';
                var montant = new Intl.NumberFormat('fr-FR').format(p.montant_paiement) + ' FCFA';
                var date = p.date_paiement ? new Date(p.date_paiement).toLocaleDateString('fr-FR') : '--';
                
                paiementsHtml += '<tr>';
                paiementsHtml += '<td>' + date + '</td>';
                paiementsHtml += '<td>' + (p.reference_paiement || '--') + '</td>';
                paiementsHtml += '<td>' + typePaiement + '</td>';
                paiementsHtml += '<td>' + modePaiement + '</td>';
                paiementsHtml += '<td class="fw-bold">' + montant + '</td>';
                paiementsHtml += '<td><span class="badge-status ' + statutClass + '">' + p.statut_paiement + '</span></td>';
                paiementsHtml += '</tr>';
            });
        } else {
            paiementsHtml = '<tr><td colspan="6" class="text-center py-4 text-muted">Aucun paiement enregistré</td></tr>';
        }
        $('#paiements-list').html(paiementsHtml);

        if (data.emplois_temps) {
            var edtHtml = renderEmploisTemps(data.emplois_temps);
            $('#edt-content').html(edtHtml);
            $('#edt-section').show();
        }

        $('#student-results').show();
    }

    $('#matriculeSearch').on('keypress', function(e) {
        if (e.which === 13) {
            $('#btnSearchEspace').click();
        }
    });

    $('#btnEditParent').on('click', function() {
        var savedData = localStorage.getItem('espace_student_data');
        if (!savedData) return;
        var data = JSON.parse(savedData);
        var student = data.student;
        var parent = data.parent || {};
        
        $('#parent_etudiant_code').val(student.code_etudiant || '');
        $('#parent_nom_pere').val(parent.nom_pere || '');
        $('#parent_telephone_pere').val(parent.telephone_pere || '');
        $('#parent_profession_pere').val(parent.profession_pere || '');
        $('#parent_nom_mere').val(parent.nom_mere || '');
        $('#parent_telephone_mere').val(parent.telephone_mere || '');
        $('#parent_profession_mere').val(parent.profession_mere || '');
        $('#parent_nom_tuteur').val(parent.nom_tuteur || '');
        $('#parent_telephone_tuteur').val(parent.telephone_tuteur || '');
        
        var parentModal = new bootstrap.Modal(document.getElementById('parentModal'));
        parentModal.show();
    });

    $('#btnSaveParent').on('click', function() {
        var btn = $(this);
        var formData = new FormData($('#parentForm')[0]);
        formData.append('action', 'save_parent_info');
        
        $.ajax({
            url: URL_AJAX_INSCRIPTION,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.code === 200) {
                    $.notify(response.message, 'success');
                    var parentModalEl = document.getElementById('parentModal');
                    var modal = bootstrap.Modal.getInstance(parentModalEl);
                    modal.hide();
                    
                    var savedData = localStorage.getItem('espace_student_data');
                    if (savedData) {
                        var data = JSON.parse(savedData);
                        data.parent = {
                            nom_pere: $('#parent_nom_pere').val(),
                            telephone_pere: $('#parent_telephone_pere').val(),
                            profession_pere: $('#parent_profession_pere').val(),
                            nom_mere: $('#parent_nom_mere').val(),
                            telephone_mere: $('#parent_telephone_mere').val(),
                            profession_mere: $('#parent_profession_mere').val(),
                            nom_tuteur: $('#parent_nom_tuteur').val(),
                            telephone_tuteur: $('#parent_telephone_tuteur').val()
                        };
                        localStorage.setItem('espace_student_data', JSON.stringify(data));
                        displayStudentResults(data);
                    }
                } else {
                    $.notify(response.message || 'Erreur lors de l\'enregistrement', 'error');
                }
            },
            error: function() {
                $.notify('Erreur serveur', 'error');
            }
        });
    });

    $('#btnUploadDocument').on('click', function() {
        var savedData = localStorage.getItem('espace_student_data');
        if (!savedData) return;
        var data = JSON.parse(savedData);
        $('#document_etudiant_code').val(data.student.code_etudiant || '');
        $('#document_libelle').val('');
        $('#document_file').val('');
        
        var documentModal = new bootstrap.Modal(document.getElementById('documentModal'));
        documentModal.show();
    });

    $('#btnSaveDocument').on('click', function() {
        var btn = $(this);
        var formData = new FormData($('#documentForm')[0]);
        formData.append('action', 'upload_document');
        
        $.ajax({
            url: URL_AJAX_INSCRIPTION,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.code === 200) {
                    $.notify(response.message, 'success');
                    var documentModalEl = document.getElementById('documentModal');
                    var modal = bootstrap.Modal.getInstance(documentModalEl);
                    modal.hide();
                    $('#btnSearchEspace').click();
                } else {
                    $.notify(response.message || 'Erreur lors de l\'upload', 'error');
                }
            },
            error: function() {
                $.notify('Erreur serveur', 'error');
            }
        });
    });
});

