function loadFriends() {
  fetch('ajax_load_friends.php')
    .then(response => response.json())
    .then(data => {
      const friendsList = document.getElementById("friends-list");
      const requestsList = document.getElementById("requests-list");

      friendsList.innerHTML = "";
      requestsList.innerHTML = "";

      data.forEach(friend => {
        const li = document.createElement("li");

        if (friend.status === "accepted") {
          const link = document.createElement("a");
          link.href = "chat.php?friend=" + encodeURIComponent(friend.username);
          link.textContent = friend.username;
          li.appendChild(link);

          const remove = document.createElement("a");
          remove.href = "friends.php?action=remove&username=" + encodeURIComponent(friend.username);
          remove.textContent = " ✖";
          remove.classList.add("danger");
          li.appendChild(remove);

          friendsList.appendChild(li);

        } else if (friend.status === "requested") {
          li.textContent = friend.username + " ";

          const acceptBtn = document.createElement("button");
          acceptBtn.textContent = "Annehmen";
          acceptBtn.onclick = () => handleFriendAction(friend.username, 'accept');

          const rejectBtn = document.createElement("button");
          rejectBtn.textContent = "Ablehnen";
          rejectBtn.onclick = () => handleFriendAction(friend.username, 'reject');

          li.appendChild(acceptBtn);
          li.appendChild(rejectBtn);
          requestsList.appendChild(li);
        }
      });
    });
}

function handleFriendAction(username, action) {
  fetch(`friends.php?action=${action}&username=${encodeURIComponent(username)}`, {
    headers: {
      "X-Requested-With": "XMLHttpRequest"
    }
  }).then(() => loadFriends());
}

document.addEventListener("DOMContentLoaded", function () {
  loadFriends();
  setInterval(loadFriends, 5000); // her 5 saniyede bir liste yenile

  const form = document.getElementById("add-friend-form");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const input = document.getElementById("newfriend");
      const friendName = input.value.trim();

      if (friendName === "") {
        alert("Bitte gib einen Nutzernamen ein.");
        return;
      }

      fetch("friends.php?action=add&username=" + encodeURIComponent(friendName), {
        headers: {
          "X-Requested-With": "XMLHttpRequest"
        }
      }).then(() => {
        input.value = "";
        loadFriends();
      });
    });
  }
});
