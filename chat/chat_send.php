<?php
session_start();
header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION['client'])) {
  echo json_encode(["status"=>"error","error"=>"Non connecté."]);
  exit;
}

$msg = trim($_POST['message'] ?? "");
if ($msg === "") {
  echo json_encode(["status"=>"error","error"=>"Message vide."]);
  exit;
}

if (mb_strlen($msg) > 256) {
  echo json_encode(["status"=>"error","error"=>"Message trop long (256 max)."]);
  exit;
}

require_once("../bd.php");
$bdd = getBD();

/* purge 10 minutes */
$bdd->prepare("DELETE FROM messages WHERE created_at < (NOW() - INTERVAL 5 MINUTE)")
    ->execute();

/* filtrage TF-IDF */
$scorePath = __DIR__ . "/scoremap.json";
if (file_exists($scorePath)) {
  $scoreMap = json_decode(file_get_contents($scorePath), true);
  if (is_array($scoreMap)) {
    $score = score_message($msg, $scoreMap);
    if ($score < 0) {
      echo json_encode([
        "status"=>"error",
        "error"=>"Message offensant : envoi refusé."
      ]);
      exit;
    }
  }
}

/* insertion */
$userId = (int)$_SESSION['client']['id'];
$userName = $_SESSION['client']['prenom']
  ?? ($_SESSION['client']['nom'] ?? 'User');

$stmt = $bdd->prepare("
  INSERT INTO messages (user_id, user_name, content)
  VALUES (:uid, :uname, :c)
");

$stmt->execute([
  "uid" => $userId,
  "uname" => $userName,
  "c" => mb_substr($msg, 0, 256)
]);

echo json_encode(["status"=>"ok"]);
exit;

/* ===== fonctions ===== */
function tokenize($text){
  $text = mb_strtolower($text, 'UTF-8');
  $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text);
  return preg_split('/\s+/u', trim($text));
}

function score_message($text, $scoreMap){
  $tokens = tokenize($text);
  $sum = 0.0;
  foreach($tokens as $w){
    if (isset($scoreMap[$w])) {
      $sum += (float)$scoreMap[$w];
    }
  }
  return $sum;
}
