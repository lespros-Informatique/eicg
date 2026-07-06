// ==========================================
// Applications Module - Welcome Page
// ==========================================

// Methode simple avec AJAX direct (sans DataTable)

$(document).ready(function () {
    $.ajax({
        url: window.location.origin + '/site_web/src/controllers/ajx.php',
        type: 'POST',
        data: {
            action: 'charger_apps_accueil',
            length: 6,
            start: 0,
            draw: 1
        },
        dataType: 'json',
        beforeSend: function () {
            $('#apps-container').html('<div class="col-12 text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div></div>');
        },
        success: function (response) {
            // console.log(response);

            if (response.data && response.data.length > 0) {
                $('#apps-container').html(response.data);
            } else {
                $('#apps-container').html('<div class="col-12 text-center"><p class="text-muted">Aucune application disponible pour le moment.</p></div>');
            }
        },
        error: function () {
            $('#apps-container').html('<div class="col-12 text-center"><p class="text-danger">Erreur lors du chargement des applications.</p></div>');
        }
    });
});

// ==========================================
// Partner Module
// ==========================================

// Soumission formulaire ajout partner
// Ajouter({
//     formId: ".formAddPartner",
//     submitBtnId: "#btn_ajouter_partner"
// });

// Soumission formulaire 
Ajouter({
    formId: "#formSavePaiementTel",
    submitBtnId: "#btn_save_paiement_tel",
    listAffichageResponse: "#listPaymentNumbers",
    typeList: "append"
});


Ajouter({
    formId: "#formChangePasswordPartner",
    submitBtnId: "#btn_change_password_partner",

});
Ajouter({
    formId: "#formChangeProfilPartner",
    submitBtnId: "#btn_change_profil_partner",

});

loadContent({
    selector: "#listPaymentNumbers",
    action: "load_payment_numbers"
});

$(document).on("change", "#showPasswordCheck", function () {
    var checked = $(this).is(":checked");
    var inputs = $("#formChangePasswordPartner input[type='password'], #formChangePasswordPartner input[type='text']");
    inputs.each(function () {
        if ($(this).attr("name") === "current_password" || $(this).attr("name") === "new_password" || $(this).attr("name") === "confirm_password") {
            $(this).attr("type", checked ? "text" : "password");
        }
    });
});

$(document).on("click", ".btn-recuperer", function () {
    var btn = $(this);
    var codeCommission = btn.data("commission_recupere");
    // alert('code'+codeCommission);

    $.ajax({
        method: "POST",
        url: URL_AJAX,
        data: {
            action: "recuperer_commission",
            code_commission: codeCommission
        },
        dataType: "json",

        beforeSend: function () {
            btn.html('<i class="fas fa-spinner fa-spin"></i>');
            btn.prop("disabled", true);
        },

        success: function (response) {

            if (response.code == 200) {

                $.notify(response.message, "success");

                // Optionnel : changer le bouton après récupération
                btn.removeClass("btn-primary")
                    .addClass("btn-success")
                    .html('<i class="fas fa-check"></i> Récupéré');

            } else {
                $.notify(response.message, "error");
                btn.prop("disabled", false)
                    .html('<i class="fas fa-download me-1"></i> Récupérer');
            }
        },

        error: function () {
            $.notify("Une erreur est survenue", "error");
            btn.prop("disabled", false)
                .html('<i class="fas fa-download me-1"></i> Récupérer');
        }
    });

});
disabledMyAccount();

function disabledMyAccount() {

    $(document).on("click", ".disabled_my_account", function (e) {

        e.preventDefault();

        let btn = $(this);
        let code_partner = btn.data("code_partner");
        let etat = btn.data("etat");

        $.ajax({
            method: "POST",
            url: URL_AJAX,
            data: {
                action: "btn_disabled_my_account",
                code_partner: code_partner,
                etat: etat
            },
            dataType: "json",

            beforeSend: function () {
                btn.prop("disabled", true)
                    .html('<i class="fas fa-spinner fa-spin"></i>');
            },

            success: function (response) {

                // console.log(response);

                if (response.code == 200) {

                    $.notify(response.message, "success");

                    let newEtat = (etat == 1) ? 0 : 1;
                    btn.data("etat", newEtat);

                    let isActive = (newEtat == 1); // 1 = actif, 0 = inactif

                    btn
                        .removeClass("btn-outline-danger btn-outline-success btn-success btn-danger")
                        .addClass(isActive ? "btn-outline-danger" : "btn-outline-success")
                        .html(`
                        <i class="fas ${isActive ? "fa-sign-out-alt" : "fa-check"} me-1"></i> 
                        ${isActive ? "Désactiver mon compte" : "Activer mon compte"}
                    `);

                } else {

                    $.notify(response.message, "error");

                    btn.prop("disabled", false)
                        .html('<i class="fas fa-sign-out-alt me-1"></i> Désactiver mon compte');
                }
            },

            error: function () {

                $.notify("Une erreur est survenue", "error");

                btn.prop("disabled", false)
                    .html('<i class="fas fa-sign-out-alt me-1"></i> Désactiver mon compte');
            }
        });

    });

}
notificationActived();
function notificationActived() {
    $(document).ready(function(){

    $("#form_notifications").on("submit", function(e){
        e.preventDefault();

        let form = $(this);
        let btn = form.find("button[type='submit']");
        let notifEmail = form.find("#notif_email").is(":checked") ? 1 : 0;

        $.ajax({
            url: URL_AJAX, // à remplacer par ton endpoint
            method: "POST",
            data: {
                action: "save_notifications",
                notif_email: notifEmail
            },
            dataType: "json",

            beforeSend: function(){
                btn.prop("disabled", true);
                btn.html('<i class="fas fa-spinner fa-spin"></i> Enregistrement...');
            },

            success: function(response){
                // console.log(response);
                

                btn.prop("disabled", false);
                btn.html('<i class="fas fa-save me-1"></i> Enregistrer');

                if(response.code == 200){
                    $.notify(response.message || "Paramètres sauvegardés", "success");
                } else {
                    $.notify(response.message || "Erreur lors de l\'enregistrement", "error");
                }
            },

            error: function(){
                btn.prop("disabled", false);
                btn.html('<i class="fas fa-save me-1"></i> Enregistrer');
                $.notify("Une erreur serveur est survenue", "error");
            }
        });
    });

});
}
addPartner();
function addPartner() {
    $(document).ready(function(){
        
        $("#formAddPartner").on("submit", function(e){
            e.preventDefault();
            
            let form = $(this);
            let btn = form.find("button[type='submit']");
            let formData = form.serialize();

            $.ajax({
                url: URL_AJAX,
                method: "POST",
                data: formData,
                dataType: "json",

                beforeSend: function(){
                    btn.prop("disabled", true);
                    btn.html('<i class="fas fa-spinner fa-spin me-1"></i> Création...');
                },

                success: function(response){

                    // console.log(response);

                    btn.prop("disabled", false);
                    btn.html('<i class="fas fa-user-plus me-2"></i>Créer mon compte partenaire');

                    if(response.code == 200){

                        $.notify(response.message || "Compte partenaire créé avec succès", "success");

                        form.trigger("reset");

                        if(response.redirect){
                            setTimeout(function(){
                                window.location.href = response.redirect;
                            }, 1500);
                        }

                    }else{

                        $.notify(response.message || "Erreur lors de la création du compte", "error");

                    }
                },

                error: function(){

                    btn.prop("disabled", false);
                    btn.html('<i class="fas fa-user-plus me-2"></i>Créer mon compte partenaire');

                    $.notify("Une erreur serveur est survenue", "error");
                }
            });

        });

    });

}

// $.notify("Compte partenaire créé avec succès", "success");
