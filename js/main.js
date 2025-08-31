
// THI sunucusundan alınan kendi collection ID’n ve token’ını buraya yaz
window.backendUrl = "https://online-lectures-cs.thi.de/chat/30b2e3cb-7132-4091-9137-e7e56b3dfb8b";
window.token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjoiVG9tIiwiaWF0IjoxNzQ5Mzk3NDg1fQ.YScTHSRUFknGDr6-7sSyoJMQBMl2D5LPNwzXyIBWVJc";  // örnek: Tom'un token'ı


function loadFriends() {
  const req = new XMLHttpRequest(); // AJAX nesnesi oluşturduk
  req.open("GET", backendUrl + "/friends", true); // Sunucudan /friends verisini iste
  req.setRequestHeader("Authorization", "Bearer " + token); // Kimliğini belirt

  req.onreadystatechange = function () {
    if (req.readyState === 4 && req.status === 200) {
      const data = JSON.parse(req.responseText); // JSON veriyi al ve kullan

      // HTML'deki liste alanlarını seç
      const friendsList = document.getElementById("friends-list");
      const requestsList = document.getElementById("requests-list");

      // Her yenilemede önce eski listeyi temizle
      friendsList.innerHTML = "";
      requestsList.innerHTML = "";

      // Gelen her kullanıcıyı sırayla işle
      data.forEach(friend => {
        const li = document.createElement("li");

        // Eğer arkadaşlık kabul edilmişse
        if (friend.status === "accepted") {
          const link = document.createElement("a");
          link.href = "chat.html?friend=" + friend.username; // chat'e yönlendir
          link.textContent = friend.username;
          li.appendChild(link);
          friendsList.appendChild(li);

        // Eğer hala istek aşamasındaysa
        } else if (friend.status === "requested") {
          li.textContent = friend.username;
          requestsList.appendChild(li);
        }
      });
    }
  };

  req.send(); // İsteği gönder
}

document.addEventListener("DOMContentLoaded", function () {
  if (document.getElementById("friends-list")) {
    loadFriends();
    setInterval(loadFriends, 1000);
  }
});






