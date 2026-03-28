<?php
session_start();
require_once("../bd.php");
$bdd = getBD();

$stmt = $bdd->query("
  SELECT user_name, content
  FROM messages
  ORDER BY id ASC
");

while ($row = $stmt->fetch()) {
  echo "<div><b>"
    . htmlspecialchars($row['user_name'])
    . "</b> : "
    . htmlspecialchars($row['content'])
    . "</div>";
}
