document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("register-form");

  form.addEventListener("submit", function (e) {
    e.preventDefault(); // Formu durdur

    const username = document.getElementById("username");
    const password = document.getElementById("password");
    const confirm = document.getElementById("confirm");

    username.style.border = "";
    password.style.border = "";
    confirm.style.border = "";

    let isValid = true;

    // Kullanıcı adı uzunluk kontrolü
    if (username.value.trim().length < 3) {
      username.style.border = "2px solid red";
      isValid = false;
    } else {
      username.style.border = "2px solid green";
    }

    // Şifre uzunluğu kontrolü
    if (password.value.length < 8) {
      password.style.border = "2px solid red";
      isValid = false;
    } else {
      password.style.border = "2px solid green";
    }

    // Şifre eşleşme kontrolü
    if (confirm.value === "" || password.value !== confirm.value) {
      confirm.style.border = "2px solid red";
      isValid = false;
    } else {
      confirm.style.border = "2px solid green";
    }

    // AJAX ile kullanıcı adı kontrolü
    if (isValid) {
      fetch("ajax_check_user.php?username=" + encodeURIComponent(username.value))
        .then(response => {
          if (response.status === 200) {
            username.style.border = "2px solid red";
            alert("Benutzername ist bereits vergeben."); // veya DOM'da uyarı göster
          } else if (response.status === 404) {
            // Kullanıcı adı uygun → formu gönder
            form.submit();
          } else {
            alert("Ein unbekannter Fehler ist aufgetreten.");
          }
        })
        .catch(() => {
          alert("Fehler beim Überprüfen des Benutzernamens.");
        });
    }
  });
});
