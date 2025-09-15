// // menempilkan pop up pdf cv
const modal = document.getElementById("pdfModal");
const openBtn = document.getElementById("openBtn");
const closeBtn = document.getElementById("closeBtn");

openBtn.onclick = function() {
  modal.style.display = "flex";
}

closeBtn.onclick = function() {
  modal.style.display = "none";
}

// Tutup modal kalau klik di luar konten
window.onclick = function(event) {
  if (event.target === modal) {
    modal.style.display = "none";
  }
}

// Menampilkan hidden project
const moreProject = document.getElementById("moreProject");
const hiddenItems = document.querySelectorAll(".item.hidden");

moreProject.addEventListener("click",() => {
  hiddenItems.forEach(item => {
    item.classList.toggle("hidden");
  });
  if (moreProject.textContent === "View More"){
    moreProject.textContent = "View Less";
  }else {
    moreProject.textContent = "View More";
  }
});