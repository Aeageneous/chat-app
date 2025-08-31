<?php
require("start.php");

if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['friend']) || empty($_GET['friend'])) {
    header("Location: friends.php");
    exit();
}

$chatPartner = htmlspecialchars($_GET['friend']);
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Chat mit <?= $chatPartner ?></title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

  <script>
    const chatPartner = "<?= $chatPartner ?>";
  </script>
  <script src="js/chat.js" defer></script>
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 800px;">
  <div class="card shadow">
    <div class="card-body">
      <h1 class="card-title mb-4">
        <img src="img/chat.png" alt="Chat Icon" width="28" class="me-2">
        Chat mit <?= $chatPartner ?>
      </h1>

      <div class="mb-3">
        <a href="friends.php" class="btn btn-outline-secondary me-2">Zurück zur Freundesliste</a>
        <a href="profile.php?user=<?= urlencode($chatPartner) ?>" class="btn btn-outline-primary me-2">Profil ansehen</a>
        <button class="btn btn-outline-danger" onclick="showRemoveModal()">Freundschaft beenden</button>
      </div>

      <div id="chat-messages" class="border rounded p-3 mb-4 bg-white" style="height: 300px; overflow-y: auto;">
        <!-- JavaScript ile doldurulacak -->
      </div>

      <form id="chat-form" class="input-group">
        <input type="text" id="message" name="message" class="form-control" placeholder="Nachricht eingeben..." required>
        <button type="submit" class="btn btn-primary">Senden</button>
      </form>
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
        Möchtest du die Freundschaft mit <strong><?= $chatPartner ?></strong> wirklich beenden?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
        <a href="friends.php?action=remove&username=<?= urlencode($chatPartner) ?>" class="btn btn-danger">Ja, entfernen</a>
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
