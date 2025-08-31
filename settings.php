<?php
require("start.php");

// Oturum kontrolü
if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$currentUsername = $_SESSION['user'];

try {
    $userObj = $service->loadUser($currentUsername);
} catch (Exception $e) {
    echo "Fehler beim Laden des Benutzerprofils.";
    exit();
}

// Form gönderildiyse verileri güncelle
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $about = $_POST['about'] ?? '';
    $city = $_POST['city'] ?? '';
    $gender = $_POST['gender'] ?? '';

    $userObj->about = $about;
    $userObj->city = $city;
    $userObj->gender = $gender;

    // Profil geçmişi kaydı (isteğe bağlı)
    if (!isset($userObj->history) || !is_array($userObj->history)) {
        $userObj->history = [];
    }
    $userObj->history[] = date('Y-m-d H:i:s');

    try {
        $service->saveUser($userObj);
        $successMessage = "Profil erfolgreich gespeichert.";
    } catch (Exception $e) {
        $errorMessage = "Fehler beim Speichern.";
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Profil-Einstellungen</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<h1>
  <img src="img/profile.png" alt="Profil Icon" width="28" height="28" style="vertical-align: middle; margin-right: 8px;">
  Profil-Einstellungen
</h1>

<?php if (isset($successMessage)): ?>
  <p style="color: green;"><?= $successMessage ?></p>
<?php elseif (isset($errorMessage)): ?>
  <p style="color: red;"><?= $errorMessage ?></p>
<?php endif; ?>

<form action="settings.php" method="post">

  <!-- Kullanıcı adı (değiştirilemez) -->
  <label for="username">Benutzername:</label><br>
  <input type="text" id="username" name="username" value="<?= htmlspecialchars($userObj->username) ?>" readonly><br><br>

  <!-- Hakkında -->
  <label for="about">Über mich:</label><br>
  <textarea id="about" name="about" rows="4" cols="40"><?= htmlspecialchars($userObj->about ?? '') ?></textarea><br><br>

  <!-- Şehir -->
  <label for="city">Stadt:</label><br>
  <select id="city" name="city">
    <?php
    $cities = ['muenchen' => 'München', 'ingolstadt' => 'Ingolstadt', 'berlin' => 'Berlin', 'istanbul' => 'Istanbul'];
    foreach ($cities as $value => $label) {
        $selected = ($userObj->city ?? '') === $value ? 'selected' : '';
        echo "<option value=\"$value\" $selected>$label</option>";
    }
    ?>
  </select><br><br>

  <!-- Cinsiyet -->
  <p>Geschlecht:</p>
  <input type="radio" id="male" name="gender" value="m" <?= ($userObj->gender ?? '') === 'm' ? 'checked' : '' ?>>
  <label for="male">Männlich</label><br>

  <input type="radio" id="female" name="gender" value="f" <?= ($userObj->gender ?? '') === 'f' ? 'checked' : '' ?>>
  <label for="female">Weiblich</label><br>

  <input type="radio" id="other" name="gender" value="o" <?= ($userObj->gender ?? '') === 'o' ? 'checked' : '' ?>>
  <label for="other">Divers</label><br><br>

  <!-- Kaydet ve İptal -->
  <button type="submit">Speichern</button>
  <a href="friends.php" style="margin-left: 10px;">Abbrechen</a>

</form>

<script src="js/main.js"></script>
</body>
</html>
