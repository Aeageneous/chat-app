<?php
require("start.php");

if (isset($_SESSION["user"])) {
    header("Location: friends.php");
    exit();
}

$error = "";
$oldUsername = "";
$invalidUser = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $passwordRepeat = trim($_POST["password_repeat"] ?? "");
    $oldUsername = htmlspecialchars($username);
    
    if (empty($username) || empty($password) || empty($passwordRepeat)) {
        $error = "Bitte fülle alle Felder aus.";
    } elseif (strlen($username) < 3) {
        $error = "Benutzername muss mindestens 3 Zeichen lang sein.";
    } elseif (strlen($password) < 8) {
        $error = "Passwort muss mindestens 8 Zeichen lang sein.";
    } elseif ($password !== $passwordRepeat) {
        $error = "Passwörter stimmen nicht überein.";
    } elseif ($service->userExists($username)) {
        $error = "Benutzername ist bereits vergeben.";
        $invalidUser = true;
    } else {
        // Benutzer registrieren (nur username)
        $created = $service->register($username);
        
        // Danach direkt einloggen
        $response = $service->login($username, $password);

        if ($created && $response && isset($response->token)) {
            $_SESSION["user"] = $username;
            $_SESSION["token"] = $response->token;
            header("Location: friends.php");
            exit();
        } else {
            $error = "Registrierung fehlgeschlagen!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Registrieren</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
  <div class="card shadow">
    <div class="card-body">
      <h1 class="card-title text-center mb-4">Registrieren</h1>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="register.php" method="post" novalidate>
        <div class="form-floating mb-3">
          <input 
            type="text" 
            class="form-control <?= $invalidUser ? 'is-invalid' : '' ?>" 
            id="username" 
            name="username" 
            placeholder="Benutzername" 
            required 
            value="<?= $oldUsername ?>">
          <label for="username">Benutzername</label>
          <?php if ($invalidUser): ?>
            <div class="invalid-feedback">Benutzername ist bereits vergeben.</div>
          <?php endif; ?>
        </div>

        <div class="form-floating mb-3">
          <input type="password" class="form-control" id="password" name="password" placeholder="Passwort" required>
          <label for="password">Passwort</label>
        </div>

        <div class="form-floating mb-3">
          <input type="password" class="form-control" id="password_repeat" name="password_repeat" placeholder="Passwort wiederholen" required>
          <label for="password_repeat">Passwort wiederholen</label>
        </div>

        <div class="d-flex justify-content-between">
          <a href="login.php" class="btn btn-outline-secondary">Zurück zum Login</a>
          <button type="submit" class="btn btn-primary">Registrieren</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
