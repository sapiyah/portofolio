const menu = document.getElementById("menu")
const menuToggle = document.getElementById("menu-toggle")

function toggleMenu() {
    // menambah class show pada ul menu untuk menampilkannya
    document.getElementById("menu").classList.toggle("show");
    if (menu.classList.contains("show")) {
        // kalau menu terbuka → icon jadi X
        menuToggle.classList.remove("bi-list");
        menuToggle.classList.add("bi-x");
    } else {
        // kalau menu tertutup → icon kembali list
        menuToggle.classList.remove("bi-x");
        menuToggle.classList.add("bi-list");
    }
}