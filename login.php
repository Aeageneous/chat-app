<?php
require("start.php");

if (isset($_SESSION["user"])) {
    header("Location: friends.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if (empty($username) || empty($password)) {
        $error = "Bitte Benutzername und Passwort eingeben.";
    } else {
        try {
            $response = $service->login($username, $password);
            if ($response && isset($response->token)) {
                $_SESSION["user"] = $username;
                $_SESSION["token"] = $response->token;
                header("Location: friends.php");
                exit();
            } else {
                $error = "Login fehlgeschlagen!";
            }
        } catch (Exception $e) {
            $error = "Login fehlgeschlagen! Benutzername oder Passwort ist falsch.";
            // error_log($e->getMessage()); // Debug için açabilirsin
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Login</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 500px;">
  <div class="card shadow">
    <div class="card-body">
      <h1 class="card-title text-center mb-4">
        <img src="img/user.png" alt="Benutzer Icon" width="28" height="28" class="me-2">
        Willkommen beim Chat
      </h1>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="post" novalidate>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="username" name="username" placeholder="Benutzername" required>
          <label for="username">Benutzername</label>
        </div>

        <div class="form-floating mb-3">
          <input type="password" class="form-control" id="password" name="password" placeholder="Passwort" required>
          <label for="password">Passwort</label>
        </div>

        <div class="d-flex justify-content-between">
          <a href="register.php" class="btn btn-outline-secondary">Registrieren</a>
          <button type="submit" class="btn btn-primary">Login</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Optional: Token’ı JS tarafına aktarmak için -->
<?php if (isset($_SESSION["token"])): ?>
<script>
  window.token = "<?= $_SESSION["token"] ?>";
</script>
<?php endif; ?>

</body>
</html>
