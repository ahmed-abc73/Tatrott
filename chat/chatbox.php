<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['client'])) {
    return;
}
?>

<!-- Chat CSS + jQuery -->
<link rel="stylesheet" href="/bekakria/chat/chat.css">
<script src="/bekakria/chat/jquery-3.6.0.min.js"></script>

<!-- Chat widget -->
<div id="chat-widget" class="minimized">
  <div id="chat-header">
    Discussion
    <span id="chat-toggle">+</span>
  </div>

  <div id="chat-messages"></div>
  <div id="chat-error"></div>

  <form id="chat-form">
    <input
      id="chat-input"
      type="text"
      maxlength="256"
      placeholder="Votre message (256 max)..."
      autocomplete="off"
    />
    <button id="chat-send" type="submit">Envoyer</button>
  </form>
</div>

<script>
/* ===== Récupération des messages ===== */
function fetchMessages(){
  $.get("/bekakria/chat/chat_fetch.php", function(html){
    $("#chat-messages").html(html);
    const box = document.getElementById("chat-messages");
    box.scrollTop = box.scrollHeight;
  });
}

/* ===== Envoi message ===== */
$("#chat-form").on("submit", function(e){
  e.preventDefault();
  $("#chat-error").text("");

  const msg = $("#chat-input").val().trim();
  if (!msg) return;

  $.post(
    "/bekakria/chat/chat_send.php",
    { message: msg },
    function(resp){
      if (resp.status === "ok") {
        $("#chat-input").val("");
        fetchMessages();
      } else {
        $("#chat-error").text(resp.error || "Erreur.");
      }
    },
    "json"
  );
});

/* ===== Ouvrir / Fermer le chat ===== */
$("#chat-header").on("click", function(){
  $("#chat-widget").toggleClass("minimized");

  const isMin = $("#chat-widget").hasClass("minimized");
  $("#chat-toggle").text(isMin ? "+" : "−");
});

/* ===== Initialisation ===== */
fetchMessages();
setInterval(fetchMessages, 2000);
</script>
