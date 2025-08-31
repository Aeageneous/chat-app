<?php
require("start.php");

if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Handle friend actions (add, accept, reject, remove)
if (isset($_GET["action"]) && isset($_GET["username"])) {
    $currentUser = $_SESSION["user"];
    $targetUser = trim($_GET["username"]);
    $action = $_GET["action"];

    $friend = new \Model\Friend($targetUser);

    switch ($action) {
        case "accept":
            $friend->accept();
            $service->updateFriend($currentUser, $friend);
            break;
        case "reject":
            $friend->dismiss();
            $service->updateFriend($currentUser, $friend);
            break;
        case "add":
            $service->addFriend($currentUser, $targetUser);
            break;
        case "remove":
            $service->removeFriend($currentUser, $targetUser);
            break;
    }

    if (!empty($_SERVER["HTTP_X_REQUESTED_WITH"])) {
        exit();
    } else {
        header("Location: friends.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Freundesliste</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
      <img src="img/user.png" alt="User Icon" width="28" height="28" class="me-2">
      Meine Freunde
    </h1>
    <div>
      <a href="settings.php" class="btn btn-outline-primary me-2">Profil-Einstellungen</a>
      <a href="logout.php" class="btn btn-outline-danger">Logout</a>
    </div>
  </div>

  <div class="mb-4">
    <h2>Freunde</h2>
    <ul class="list-group" id="friends-list"></ul>
  </div>

  <div class="mb-4">
    <h2>Freundschaftsanfragen</h2>
    <ol class="list-group list-group-numbered" id="requests-list"></ol>
  </div>

  <div class="mb-4">
    <h2>Neuen Freund hinzufügen</h2>
    <form id="add-friend-form" class="input-group" action="#" method="get" onsubmit="addFriend(event)">
      <input type="text" id="newfriend" name="newfriend" class="form-control" placeholder="Benutzername eingeben" required>
      <button class="btn btn-primary" type="submit">Hinzufügen</button>
    </form>
  </div>
</div>

<!-- Modal zur Anfrageannahme -->
<div class="modal fade" id="requestModal" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="requestModalLabel">Freundschaftsanfrage</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
      </div>
      <div class="modal-body">
        Willst du <strong id="request-user"></strong> als Freund akzeptieren?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
        <button type="button" class="btn btn-success" id="accept-btn">Annehmen</button>
        <button type="button" class="btn btn-danger" id="reject-btn">Ablehnen</button>
      </div>
    </div>
  </div>
</div>

<script src="js/friends.js"></script>
<script>
  let currentRequestUser = "";

  function showRequestModal(username) {
    currentRequestUser = username;
    document.getElementById("request-user").innerText = username;
    const modal = new bootstrap.Modal(document.getElementById("requestModal"));
    modal.show();
  }

  document.getElementById("accept-btn").onclick = () => {
    handleFriendAction(currentRequestUser, 'accept');
    bootstrap.Modal.getInstance(document.getElementById("requestModal")).hide();
  };

  document.getElementById("reject-btn").onclick = () => {
    handleFriendAction(currentRequestUser, 'reject');
    bootstrap.Modal.getInstance(document.getElementById("requestModal")).hide();
  };

  function addFriend(event) {
    event.preventDefault();
    const username = document.getElementById("newfriend").value.trim();
    if (username) {
      handleFriendAction(username, 'add');
      document.getElementById("newfriend").value = "";
    }
  }
</script>
</body>
</html>
