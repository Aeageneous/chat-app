<?php
require("start.php");

if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['user']) || empty($_GET['user'])) {
    header("Location: friends.php");
    exit();
}

$usernameToShow = htmlspecialchars($_GET['user']);

try {
    $userObj = $service->loadUser($usernameToShow);
} catch (Exception $e) {
    echo "Benutzer konnte nicht geladen werden.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Profil von <?= $usernameToShow ?></title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 700px;">
  <div class="card shadow">
    <div class="card-body">
      <h1 class="card-title mb-4">
        <img src="img/profile.png" alt="Profil Icon" width="28" class="me-2">
        Profil von <?= htmlspecialchars($userObj->username) ?>
      </h1>

      <div class="text-center mb-4">
        <img src="https://via.placeholder.com/150" class="rounded" alt="Profilbild von <?= htmlspecialchars($userObj->username) ?>">
      </div>

      <table class="table table-bordered">
        <tr>
          <th>Benutzername</th>
          <td><?= htmlspecialchars($userObj->username) ?></td>
        </tr>
        <tr>
          <th>Über mich</th>
          <td><?= htmlspecialchars($userObj->about ?? 'Keine Angabe') ?></td>
        </tr>
        <tr>
          <th>Stadt</th>
          <td><?= htmlspecialchars($userObj->city ?? 'Unbekannt') ?></td>
        </tr>
        <tr>
          <th>Geschlecht</th>
          <td><?= htmlspecialchars($userObj->gender ?? 'Nicht angegeben') ?></td>
        </tr>
      </table>

      <div class="d-flex justify-content-between mt-4">
        <a href="chat.php?friend=<?= urlencode($userObj->username) ?>" class="btn btn-outline-primary">
          Zurück zum Chat
        </a>
        <button class="btn btn-danger" onclick="showRemoveModal()">Freundschaft beenden</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal zum Freundschaft beenden -->
<div class="modal fade" id="removeModal" tabindex="-1" aria-labelledby="removeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="removeModalLabel">Freundschaft beenden</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
      </div>
      <div class="modal-body">
        Möchtest du die Freundschaft mit <strong><?= $userObj->username ?></strong> wirklich beenden?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
        <a href="friends.php?action=remove&username=<?= urlencode($userObj->username) ?>" class="btn btn-danger">Ja, entfernen</a>
      </div>
    </div>
  </div>
</div>

<script>
  function showRemoveModal() {
    const modal = new bootstrap.Modal(document.getElementById('removeModal'));
    modal.show();
  }
</script>

</body>
</html>
