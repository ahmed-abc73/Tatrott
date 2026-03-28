$(document).ready(function(){

    let emailExiste = false;

    // Vérification globale (exercice 1)
    function verifierFormulaire() {

        let valide = true;

        // Vérifier les champs vides
        $("input").each(function(){
            let val = $(this).val().trim();
            let err = $(this).next(".error");

            if(val === ""){
                $(this).css("border","2px solid red");
                err.text("Champ obligatoire");
                valide = false;
            } else {
                $(this).css("border","2px solid green");
                err.text("");
            }
        });

        // Vérifier format email
        let email = $("input[name='mail']").val();
        let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if(!regexEmail.test(email)){
            $("input[name='mail']").css("border","2px solid red");
            $("input[name='mail']").next(".error").text("Email invalide");
            valide = false;
        }

        // Vérifier mot de passe fort
        let mdp = $("input[name='mdp1']").val();

        if(mdp.trim().length>8){
            $("input[name='mdp1']").css("border","2px solid red");
            $("input[name='mdp1']").next(".error").text("Lettre + chiffre + caractère spécial");
            valide = false;
        }

        // Vérifier confirmation
        if($("input[name='mdp1']").val() !== $("input[name='mdp2']").val()){
            $("input[name='mdp2']").css("border","2px solid red");
            $("input[name='mdp2']").next(".error").text("Différent");
            valide = false;
        }

        // Vérifier email existant (exercice 2)
        if(emailExiste){
            $("input[name='mail']").css("border","2px solid red");
            $("input[name='mail']").next(".error").text("Cet email existe déjà");
            valide = false;
        }

        // Activer/désactiver bouton
        $("#submit").prop("disabled", !valide);
    }

    // Vérifier à chaque frappe
    $("input").on("keyup", verifierFormulaire);

    // Exercice 2 — AJAX email déjà utilisé
   $("input[name='mail']").on("blur", function(){
        let email = $(this).val();
        $.post("verif_mail.php", { mail: email }, function(data){
            if(data == "1"){
                alert("Cet email existe déjà !");
            }
        }); 
    });


    // ----------- EXERCICE 3 : Envoi AJAX du formulaire -----------------

$("#form-inscription").submit(function(e){
    e.preventDefault(); // empêcher l’envoi normal

    // Vérifier que le bouton n’est pas désactivé (donc formulaire valide)
    if($("#submit").prop("disabled")) return;

    $.ajax({
        url: "enregistrement_ajax.php",
        type: "POST",
        data: $(this).serialize(),

        success: function(reponse){

            if(reponse === "OK"){
                $("#result").css("color","green")
                            .text("Compte créé avec succès ! Vous allez être redirigé...");
                
                // Redirection après 1.5 secondes
                setTimeout(function(){
                    window.location.href = "index.php";
                }, 1500);

            } else {
                $("#result").css("color","red").text(reponse);
            }
        }
    });
});

});
