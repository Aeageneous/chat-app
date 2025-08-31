<?php
require("start.php");
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Logout</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
  <div class="card shadow">
    <div class="card-body text-center">
      <h1 class="mb-4">
        <img src="img/logout.png" alt="Logout Icon" width="28" height="28" class="me-2">
        Sie haben sich erfolgreich abgemeldet.
      </h1>

      <div class="alert alert-success" role="alert">
        Du wurdest erfolgreich ausgeloggt.
      </div>

      <a href="login.php" class="btn btn-primary mt-3">Zurück zum Login</a>
    </div>
  </div>
</div>

</body>
</html>
