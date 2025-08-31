// Chat partneri PHP'den geliyor → chatPartner değişkeni globalde tanımlı
// (chat.php içinde: const chatPartner = "<?= $chatPartner ?>";)

// Chat mesajlarını sunucudan yükle
function loadMessages() {
  fetch('ajax_load_messages.php?to=' + encodeURIComponent(chatPartner))
    .then(response => response.json())
    .then(messages => {
      const container = document.getElementById("chat-messages");
      container.innerHTML = "";

      messages.forEach(msg => {
        const p = document.createElement("p");

        const date = new Date(msg.timestamp);
        const time = date.toLocaleTimeString('de-DE', { hour: '2-digit', minute: '2-digit' });

        p.innerHTML = `<strong>${msg.from}</strong> <em>(${time})</em>: ${msg.text}`;
        container.appendChild(p);
      });

      scrollToBottom();
    });
}

// Sohbet kutusunu aşağı kaydır
function scrollToBottom() {
  const container = document.getElementById("chat-messages");
  container.scrollTop = container.scrollHeight;
}

// Mesaj gönder
function sendMessage(text) {
  fetch('ajax_send_message.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: `to=${encodeURIComponent(chatPartner)}&text=${encodeURIComponent(text)}`
  })
    .then(response => {
      if (response.ok) {
        document.getElementById("message").value = "";
        loadMessages();
      } else {
        alert("Nachricht konnte nicht gesendet werden.");
      }
    });
}

// Sayfa yüklendiğinde başlat
document.addEventListener("DOMContentLoaded", function () {
  loadMessages();
  setInterval(loadMessages, 3000); // her 3 saniyede güncelle

  const form = document.getElementById("chat-form");
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    const input = document.getElementById("message");
    const text = input.value.trim();
    if (text !== "") {
      sendMessage(text);
    }
  });
});
