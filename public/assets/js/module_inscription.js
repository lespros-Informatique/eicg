// ================================================================
// Module Inscription - Formulaire Stepper
// ================================================================

// const URL_AJAX_INSCRIPTION = window.location.origin + '/eicg/app/controllers/ajx.php'; //local
const URL_AJAX_INSCRIPTION = window.location.origin + '/app/controllers/ajx.php'; //onligne

function loadCycles() {
    $.post(URL_AJAX_INSCRIPTION, { action: 'get_cycles' }, function(response) {
        console.log('Cycles response:', response);
        if (response.code === 200) {
            var options = '<option value="" disabled selected>Choisir un cycle</option>';
            $.each(response.data, function(i, cycle) {
                options += '<option value="' + cycle.code_cycle + '">' + cycle.libelle_cycle + '</option>';
            });
            $('#cycle').html(options);
        } else {
            console.error('Erreur chargement cycles:', response.message);
        }
    }, 'json').fail(function(xhr) {
        console.error('AJAX error cycles:', xhr.responseText);
    });
}

function loadFilieres(cycle_code) {
    $.post(URL_AJAX_INSCRIPTION, { action: 'get_filieres', cycle_code: cycle_code }, function(response) {
        console.log('Filieres response:', response);
        if (response.code === 200) {
            var options = '<option value="" disabled selected>Choisir une filière</option>';
            $.each(response.data, function(i, filiere) {
                options += '<option value="' + filiere.code_filiere + '">' + filiere.libelle_filiere + '</option>';
            });
            var $filiere = $('#filiere');
            if ($('#affectation_etat_block').is(':visible') && !$('input[name="affectation_etat"]:checked').val()) {
                $filiere.prop('disabled', true).html(options);
            } else {
                $filiere.prop('disabled', false).html(options);
            }
        } else {
            console.error('Erreur chargement filières:', response.message);
        }
    }, 'json').fail(function(xhr) {
        console.error('AJAX error filieres:', xhr.responseText);
    });
}

function loadNiveaux(filiere_code) {
    $.post(URL_AJAX_INSCRIPTION, { action: 'get_niveaux', filiere_code: filiere_code }, function(response) {
        console.log('Niveaux response:', response);
        if (response.code === 200) {
            var options = '<option value="" disabled selected>Choisir un niveau</option>';
            $.each(response.data, function(i, niveau) {
                options += '<option value="' + niveau.code_niveau + '">' + niveau.libelle_niveau + '</option>';
            });
            $('#niveau').prop('disabled', false).html(options);
        } else {
            console.error('Erreur chargement niveaux:', response.message);
        }
    }, 'json').fail(function(xhr) {
        console.error('AJAX error niveaux:', xhr.responseText);
    });
}

function loadClasses(niveau_code, filiere_code) {
    $.post(URL_AJAX_INSCRIPTION, { action: 'get_classes', niveau_code: niveau_code, filiere_code: filiere_code }, function(response) {
        console.log('Classes response:', response);
        if (response.code === 200) {
            var options = '<option value="" disabled selected>Choisir une classe</option>';
            $.each(response.data, function(i, classe) {
                options += '<option value="' + classe.code_classe + '">' + classe.libelle_classe + '</option>';
            });
            $('#classe').prop('disabled', false).html(options);
        } else {
            console.error('Erreur chargement classes:', response.message);
        }
    }, 'json').fail(function(xhr) {
        console.error('AJAX error classes:', xhr.responseText);
    });
}

function loadReinscriptionCycles() {
    $.post(URL_AJAX_INSCRIPTION, { action: 'get_cycles' }, function(response) {
        if (response.code === 200) {
            var options = '<option value="" disabled selected>Choisir un cycle</option>';
            $.each(response.data, function(i, cycle) {
                options += '<option value="' + cycle.code_cycle + '">' + cycle.libelle_cycle + '</option>';
            });
            $('#reinscriptionCycle').html(options);
        }
    }, 'json').fail(function(xhr) {
        console.error('AJAX error reinscription cycles:', xhr.responseText);
    });
}

function loadReinscriptionFilieres(cycle_code) {
    $.post(URL_AJAX_INSCRIPTION, { action: 'get_filieres', cycle_code: cycle_code }, function(response) {
        if (response.code === 200) {
            var options = '<option value="" disabled selected>Choisir une filière</option>';
            $.each(response.data, function(i, filiere) {
                options += '<option value="' + filiere.code_filiere + '">' + filiere.libelle_filiere + '</option>';
            });
            $('#reinscriptionFiliere').prop('disabled', false).html(options);
        } else {
            $('#reinscriptionFiliere').prop('disabled', true).html('<option value="" disabled selected>--</option>');
        }
    }, 'json').fail(function(xhr) {
        console.error('AJAX error reinscription filieres:', xhr.responseText);
    });
}

function loadReinscriptionNiveaux(filiere_code) {
    $.post(URL_AJAX_INSCRIPTION, { action: 'get_niveaux', filiere_code: filiere_code }, function(response) {
        if (response.code === 200) {
            var options = '<option value="" disabled selected>Choisir un niveau</option>';
            $.each(response.data, function(i, niveau) {
                options += '<option value="' + niveau.code_niveau + '">' + niveau.libelle_niveau + '</option>';
            });
            $('#reinscriptionNiveau').prop('disabled', false).html(options);
        } else {
            $('#reinscriptionNiveau').prop('disabled', true).html('<option value="" disabled selected>--</option>');
        }
    }, 'json').fail(function(xhr) {
        console.error('AJAX error reinscription niveaux:', xhr.responseText);
    });
}

function loadReinscriptionClasses(niveau_code, filiere_code) {
    $.post(URL_AJAX_INSCRIPTION, { action: 'get_classes', niveau_code: niveau_code, filiere_code: filiere_code }, function(response) {
        if (response.code === 200) {
            var options = '<option value="" disabled selected>Choisir une classe</option>';
            $.each(response.data, function(i, classe) {
                options += '<option value="' + classe.code_classe + '">' + classe.libelle_classe + '</option>';
            });
            $('#reinscriptionClasse').prop('disabled', false).html(options);
        } else {
            $('#reinscriptionClasse').prop('disabled', true).html('<option value="" disabled selected>--</option>');
        }
    }, 'json').fail(function(xhr) {
        console.error('AJAX error reinscription classes:', xhr.responseText);
    });
}

function updatePreview() {
    if (typeof window.updatePreviewFromForm === 'function') {
        window.updatePreviewFromForm();
    }
}

function submitInscription(formData, submitBtn) {
    var postData = new FormData();
    if (formData instanceof FormData) {
        formData.forEach(function(value, key) {
            if (value instanceof File) {
                postData.append(key, value);
            } else {
                postData.append(key, value);
            }
        });
    } else {
        var params = new URLSearchParams(formData);
        params.forEach(function(value, key) {
            postData.append(key, value);
        });
    }
    postData.set('action', 'submit_inscription');
    $.ajax({
        method: "POST",
        url: URL_AJAX_INSCRIPTION + '?action=submit_inscription',
        data: postData,
        dataType: "json",
        processData: false,
        contentType: false,
        xhr: function() {
            var xhr = $.ajaxSettings.xhr();
            xhr.upload.onprogress = function(e) {
                if (e.lengthComputable) {
                }
            };
            return xhr;
        },
        beforeSend: function () {
            submitBtn.prop('disabled', true);
            submitBtn.find('.btn-text').addClass('d-none');
            submitBtn.find('.btn-loading').removeClass('d-none');
        },
        success: function (response) {
            submitBtn.prop('disabled', false);
            submitBtn.find('.btn-text').removeClass('d-none');
            submitBtn.find('.btn-loading').addClass('d-none');
            
            if (response.code == 200) {
                $('#paymentSuccessText').text('Inscription réussie');
                $('#paymentSuccessBanner').removeClass('d-none');
                var paymentModalEl = document.getElementById('paymentModal');
                var paymentModal = new bootstrap.Modal(paymentModalEl);
                paymentModal.show();
                paymentModalEl.addEventListener('shown.bs.modal', function() {
                    var body = paymentModalEl.querySelector('.modal-body');
                    if (body) body.scrollTop = 0;
                }, { once: true });
                $('#inscriptionFormStepper')[0].reset();
                $('#cycle, #filiere, #niveau, #classe').prop('disabled', true);
                $('#affectation_etat_block').addClass('d-none');
                $('input[name="affectation_etat"]').prop('checked', false).prop('required', false);
                $('#photoPreviewContainer').addClass('d-none');
                $('#photoPreviewSquare').removeClass('has-photo');
                $('#photoPreviewImg').attr('src', '');
                $('#photoPreviewName').text('-');
                $('#photo_etudiant').data('uploaded-name', '');
                clearFormState();
                var currentStep = 1;
                window.updateStepper && window.updateStepper();
                $('html, body').animate({
                    scrollTop: $('#inscription-stepper').offset().top - 100
                }, 500);
            } else {
                $('#formAlertError').removeClass('d-none');
                $.notify(response.message || "Erreur lors de l'inscription", "error");
            }
        },
        error: function (xhr, status, error) {
            console.error('AJAX error inscription:', status, error, xhr.responseText);
            submitBtn.prop('disabled', false);
            submitBtn.find('.btn-text').removeClass('d-none');
            submitBtn.find('.btn-loading').addClass('d-none');
            $('#formAlertError').removeClass('d-none');
            $.notify("Erreur serveur lors de l'inscription", "error");
        },
        complete: function(xhr, status) {
            console.log('AJAX complete status:', status);
        }
    });
}

var STORAGE_KEY_FORM = 'eicg_inscription_form';
var STORAGE_KEY_STEP = 'eicg_inscription_step';

function saveFormState() {
    var state = {
        nom: $('#nom').val() || '',
        prenom: $('#prenom').val() || '',
        email: $('#email').val() || '',
        telephone: $('#telephone').val() || '',
        date_naissance: $('#date_naissance').val() || '',
        lieu_naissance: $('#lieu_naissance').val() || '',
        sexe: $('#sexe').val() || '',
        nationalite: $('#nationalite').val() || '',
        lieu_residence: $('#lieu_residence').val() || '',
        photo_etudiant_name: $('#photo_etudiant')[0].files[0] ? $('#photo_etudiant')[0].files[0].name : ($('#photo_etudiant').data('uploaded-name') || ''),
        piece_identite: $('#piece_identite').val() || '',
        numero_cni: $('#numero_cni').val() || '',
        cycle: $('#cycle').val() || '',
        affectation_etat: $('input[name="affectation_etat"]:checked').val() || '',
        filiere: $('#filiere').val() || '',
        niveau: $('#niveau').val() || '',
        classe: $('#classe').val() || ''
    };
    try {
        localStorage.setItem(STORAGE_KEY_FORM, JSON.stringify(state));
        localStorage.setItem(STORAGE_KEY_STEP, window.currentStep || 1);
    } catch (e) {}
}


//  $('#paymentSuccessText').text('Inscription réussie');
//                 $('#paymentSuccessBanner').removeClass('d-none');
//                 var paymentModalEl = document.getElementById('paymentModal');
//                 var paymentModal = new bootstrap.Modal(paymentModalEl);
//                 paymentModal.show();
//                 paymentModalEl.addEventListener('shown.bs.modal', function() {
//                     var body = paymentModalEl.querySelector('.payment-page-body');
//                     if (body) body.scrollTop = 0;
//                 }, { once: true });
//                 $('#inscriptionFormStepper')[0].reset();
//                 $('#cycle, #filiere, #niveau, #classe').prop('disabled', true);
//                 $('#affectation_etat_block').addClass('d-none');
//                 $('input[name="affectation_etat"]').prop('checked', false).prop('required', false);
//                 $('#photoPreviewContainer').addClass('d-none');
//                 $('#photoPreviewSquare').removeClass('has-photo');
//                 $('#photoPreviewImg').attr('src', '');
//                 $('#photoPreviewName').text('-');
//                 $('#photo_etudiant').data('uploaded-name', '');
//                 clearFormState();
//                 var currentStep = 1;
//                 window.updateStepper && window.updateStepper();
//                 $('html, body').animate({
//                     scrollTop: $('#inscription-stepper').offset().top - 100
//                 }, 500);


function restoreFormState() {
    try {
        var state = JSON.parse(localStorage.getItem(STORAGE_KEY_FORM));
        var savedStep = localStorage.getItem(STORAGE_KEY_STEP);
        if (!state) return;

        $('#nom').val(state.nom || '');
        $('#prenom').val(state.prenom || '');
        $('#email').val(state.email || '');
        $('#telephone').val(state.telephone || '');
        $('#date_naissance').val(state.date_naissance || '');
        $('#lieu_naissance').val(state.lieu_naissance || '');
        $('#sexe').val(state.sexe || '').trigger('change');
        $('#nationalite').val(state.nationalite || '').trigger('change');
        $('#lieu_residence').val(state.lieu_residence || '');
        $('#piece_identite').val(state.piece_identite || '').trigger('change');
        $('#numero_cni').val(state.numero_cni || '');

        if (state.photo_etudiant_name) {
            $('#photo_etudiant').data('uploaded-name', state.photo_etudiant_name);
            $('#photoPreviewName').text(state.photo_etudiant_name);
            $('#photoPreviewSquare').addClass('has-photo');
            $('#photoPreviewContainer').removeClass('d-none');
        }

        if (state.affectation_etat) {
            $('#affectation_etat_' + state.affectation_etat).prop('checked', true).trigger('change');
        }

        if (state.cycle) {
            setTimeout(function() {
                $('#cycle').val(state.cycle).trigger('change');
                setTimeout(function() {
                    if (state.filiere) {
                        $('#filiere').val(state.filiere).trigger('change');
                        setTimeout(function() {
                            if (state.niveau) {
                                $('#niveau').val(state.niveau).trigger('change');
                                setTimeout(function() {
                                    if (state.classe) {
                                        $('#classe').val(state.classe).trigger('change');
                                    }
                                }, 400);
                            }
                        }, 400);
                    }
                }, 400);
            }, 300);
        }

        if (savedStep && parseInt(savedStep) > 1) {
            setTimeout(function() {
                window.currentStep = parseInt(savedStep);
                window.updateStepper && window.updateStepper();
            }, 1000);
        }
    } catch (e) {}
}

function clearFormState() {
    try {
        localStorage.removeItem(STORAGE_KEY_FORM);
        localStorage.removeItem(STORAGE_KEY_STEP);
    } catch (e) {}
}

$(document).ready(function() {
    loadCycles();
    loadReinscriptionCycles();
    restoreFormState();
    
    $('#cycle').on('change', function() {
        var cycle_code = $(this).val();
        $('#filiere, #niveau, #classe').prop('disabled', true).html('<option value="" disabled selected>-</option>');
        if (cycle_code) {
            loadFilieres(cycle_code);
        }
        var cycleLibelle = $('#cycle option:selected').text().trim();
        if (cycleLibelle === 'BTS') {
            $('#affectation_etat_block').removeClass('d-none');
            $('input[name="affectation_etat"]').prop('required', true);
            $('#filiere').prop('disabled', true);
        } else {
            $('#affectation_etat_block').addClass('d-none');
            $('input[name="affectation_etat"]').prop('checked', false).prop('required', false);
        }
        saveFormState();
    });

    $('input[name="affectation_etat"]').on('change', function() {
        if ($('#affectation_etat_block').is(':visible')) {
            $('#filiere').prop('disabled', false);
        }
        saveFormState();
    });

    $('#photo_etudiant').on('change', function() {
        var file = this.files[0];
        if (file) {
            if (file.size > 5 * 1024 * 1024) {
                $.notify('La photo ne doit pas dépasser 5 Mo.', 'error');
                $(this).val('');
                $('#photoPreviewContainer').addClass('d-none');
                $('#photoPreviewSquare').removeClass('has-photo');
                $('#photoPreviewImg').attr('src', '');
                $('#photoPreviewName').text('-');
                return;
            }
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#photoPreviewImg').attr('src', e.target.result);
                $('#photoPreviewSquare').addClass('has-photo');
                $('#photoPreviewName').text(file.name);
                $('#photoPreviewContainer').removeClass('d-none');
                $('#photo_etudiant').data('uploaded-preview', e.target.result);
            };
            reader.readAsDataURL(file);
        } else {
            $('#photoPreviewContainer').addClass('d-none');
            $('#photoPreviewSquare').removeClass('has-photo');
            $('#photoPreviewImg').attr('src', '');
            $('#photoPreviewName').text('-');
            $('#photo_etudiant').removeData('uploaded-preview');
        }
        saveFormState();
    });
    
    $('#filiere').on('change', function() {
        var filiere_code = $(this).val();
        $('#niveau, #classe').prop('disabled', true).html('<option value="" disabled selected>-</option>');
        if (filiere_code) {
            loadNiveaux(filiere_code);
        }
        saveFormState();
    });
    
    $('#niveau').on('change', function() {
        var niveau_code = $(this).val();
        var filiere_code = $('#filiere').val();
        $('#classe').prop('disabled', true).html('<option value="" disabled selected>-</option>');
        if (niveau_code && filiere_code) {
            loadClasses(niveau_code, filiere_code);
        }
        saveFormState();
    });

    $('.payment-btn').on('click', function() {
        $('.payment-btn').removeClass('selected');
        $(this).addClass('selected');
    });

    $('#btnSearchReinscription').on('click', function() {
        var matricule = $.trim($('#reinscriptionMatricule').val());
        var alertBox = $('#reinscriptionAlert');
        
        if (!matricule) {
            alertBox.removeClass('d-none alert-success alert-danger').addClass('alert-danger').html('<i class="bi bi-exclamation-circle me-2"></i>Veuillez saisir un matricule.');
            return;
        }

        alertBox.removeClass('d-none alert-success alert-danger').addClass('alert-info').html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Recherche en cours...');

        $.post(URL_AJAX_INSCRIPTION, { action: 'search_reinscription', matricule: matricule }, function(response) {
            alertBox.addClass('d-none');
            if (response.code === 200 && response.data) {
                var student = response.data.student;
                var lastInsc = response.data.last_inscription;
                
                $('#reinscriptionEtudiantCode').val(student.code_etudiant);
                $('#reinscriptionNom').val(student.nom_etudiant);
                $('#reinscriptionPrenom').val(student.prenom_etudiant);
                $('#reinscriptionEmail').val(student.email_etudiant);
                $('#reinscriptionTelephone').val(student.telephone_etudiant);
                $('#reinscriptionSexe').val(student.sexe_etudiant);
                $('#reinscriptionDateNaissance').val(student.date_naissance_etudiant);
                $('#reinscriptionMatriculeDisplay').text('Matricule : ' + student.matricule_etudiant);
                
                var initials = (student.prenom_etudiant ? student.prenom_etudiant[0] : '').toUpperCase() + (student.nom_etudiant ? student.nom_etudiant[0] : '').toUpperCase();
                $('#reinscriptionAvatar').text(initials || '--');

                if (lastInsc && lastInsc.code_cycle) {
                    $('#reinscriptionCycle').val(lastInsc.code_cycle).prop('disabled', true);
                    loadReinscriptionFilieres(lastInsc.code_cycle);
                    setTimeout(function() {
                        $('#reinscriptionFiliere').val(lastInsc.code_filiere).prop('disabled', true);
                        loadReinscriptionNiveaux(lastInsc.code_filiere);
                        setTimeout(function() {
                            $('#reinscriptionNiveau').val(lastInsc.code_niveau);
                            loadReinscriptionClasses(lastInsc.code_niveau, lastInsc.code_filiere);
                            setTimeout(function() {
                                var classOption = $('#reinscriptionClasse option[value="' + lastInsc.code_classe + '"]');
                                if (classOption.length) {
                                    $('#reinscriptionClasse').val(lastInsc.code_classe);
                                }
                                $('#reinscriptionClasse').prop('disabled', false);
                            }, 150);
                        }, 150);
                    }, 150);
                } else {
                    $('#reinscriptionCycle').prop('disabled', false);
                    $('#reinscriptionFiliere').prop('disabled', true).html('<option value="" disabled selected>Sélectionnez d\'abord un cycle</option>');
                    $('#reinscriptionNiveau').prop('disabled', true).html('<option value="" disabled selected>Sélectionnez d\'abord une filière</option>');
                    $('#reinscriptionClasse').prop('disabled', true).html('<option value="" disabled selected>Sélectionnez d\'abord un niveau</option>');
                }

                var modal = new bootstrap.Modal(document.getElementById('reinscriptionModal'));
                modal.show();
            } else {
                alertBox.removeClass('d-none alert-success alert-info').addClass('alert-danger').html('<i class="bi bi-x-circle me-2"></i>' + (response.message || 'Aucun étudiant trouvé.'));
            }
        }, 'json').fail(function(xhr) {
            console.error('AJAX error search reinscription:', xhr.responseText);
            alertBox.removeClass('d-none alert-success alert-info').addClass('alert-danger').html('<i class="bi bi-x-circle me-2"></i>Erreur serveur lors de la recherche.');
        });
    });

    $('.inscription-mode-tab').on('click', function() {
        var target = $(this).data('mode');
        
        $('.inscription-mode-tab').removeClass('active').attr('aria-selected', 'false');
        $(this).addClass('active').attr('aria-selected', 'true');
        
        $('.inscription-mode-panel').removeClass('active').hide();
        $('#mode-panel-' + target).addClass('active').show();
    });

    $('#reinscriptionCycle').on('change', function() {
        var cycle_code = $(this).val();
        if (cycle_code) {
            $('#reinscriptionFiliere').prop('disabled', false);
            loadReinscriptionFilieres(cycle_code);
        } else {
            $('#reinscriptionFiliere, #reinscriptionNiveau, #reinscriptionClasse').prop('disabled', true).html('<option value="" disabled selected>--</option>');
        }
    });

    $('#reinscriptionFiliere').on('change', function() {
        var filiere_code = $(this).val();
        if (filiere_code) {
            $('#reinscriptionNiveau').prop('disabled', false);
            loadReinscriptionNiveaux(filiere_code);
        } else {
            $('#reinscriptionNiveau, #reinscriptionClasse').prop('disabled', true).html('<option value="" disabled selected>--</option>');
        }
    });

    $('#reinscriptionNiveau').on('change', function() {
        var niveau_code = $(this).val();
        var filiere_code = $('#reinscriptionFiliere').val();
        if (niveau_code && filiere_code) {
            $('#reinscriptionClasse').prop('disabled', false);
            loadReinscriptionClasses(niveau_code, filiere_code);
        } else {
            $('#reinscriptionClasse').prop('disabled', true).html('<option value="" disabled selected>--</option>');
        }
    });

    $('#reinscriptionForm').on('submit', function(e) {
        e.preventDefault();
        var submitBtn = $('#btnSubmitReinscription');
        var matricule = $.trim($('#reinscriptionMatricule').val());
        var classe = $.trim($('#reinscriptionClasse').val());
        var numero_cni = $.trim($('#reinscriptionNumeroPiece').val());

        if (!matricule) {
            $.notify('Matricule requis', 'error');
            return;
        }
        if (!classe) {
            $.notify('Veuillez sélectionner une classe', 'error');
            return;
        }
        if (!numero_cni) {
            $.notify('Numéro de pièce requis', 'error');
            return;
        }

        var formData = $(this).serialize();
        formData += '&matricule=' + encodeURIComponent(matricule);

        submitBtn.prop('disabled', true);
        submitBtn.find('.btn-text').addClass('d-none');
        submitBtn.find('.btn-loading').removeClass('d-none');

        $.ajax({
            method: "POST",
            url: URL_AJAX_INSCRIPTION,
            data: formData + '&action=submit_reinscription',
            dataType: "json",
            success: function(response) {
                submitBtn.prop('disabled', false);
                submitBtn.find('.btn-text').removeClass('d-none');
                submitBtn.find('.btn-loading').addClass('d-none');
                
                if (response.code == 200) {
                    $.notify(response.message || 'Réinscription enregistrée avec succès', 'success');
                    var modalEl = document.getElementById('reinscriptionModal');
                    var modal = bootstrap.Modal.getInstance(modalEl);
                    modal.hide();
                    $('#reinscriptionMatricule').val('');
                    $('#reinscriptionForm')[0].reset();
                    $('#reinscriptionCycle').html('<option value=\"\" disabled selected>Chargement...</option>');
                    $('#reinscriptionFiliere, #reinscriptionNiveau, #reinscriptionClasse').prop('disabled', true).html('<option value=\"\" disabled selected>--</option>');
                    $('#reinscriptionAlert').addClass('d-none');
                    $('#paymentSuccessText').text('Réinscription réussie');
                    $('#paymentSuccessBanner').removeClass('d-none');
                    var paymentModalEl = document.getElementById('paymentModal');
                    var paymentModal = new bootstrap.Modal(paymentModalEl);
                    paymentModal.show();
                    paymentModalEl.addEventListener('shown.bs.modal', function() {
                        var body = paymentModalEl.querySelector('.modal-body');
                        if (body) body.scrollTop = 0;
                    }, { once: true });
                } else {
                    $.notify(response.message || "Erreur lors de la réinscription", "error");
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error reinscription:', status, error, xhr.responseText);
                submitBtn.prop('disabled', false);
                submitBtn.find('.btn-text').removeClass('d-none');
                submitBtn.find('.btn-loading').addClass('d-none');
                $.notify("Erreur serveur lors de la réinscription", "error");
            }
        });
    });
});

window.submitInscription = submitInscription;
