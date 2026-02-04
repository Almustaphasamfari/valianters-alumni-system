
const searchInput = document.getElementById("search-input");
const cards = document.querySelectorAll(".card");

searchInput.addEventListener("keyup", function () {
  const value = searchInput.value.toLowerCase();

  cards.forEach(card => {
    const name = card.dataset.name;
    const nick = card.dataset.nick;

    if (name.includes(value) || nick.includes(value)) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
});