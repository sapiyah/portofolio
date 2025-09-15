// icon toggler
const toggler = document.querySelector(".navbar-toggler");
const togglerIcon = toggler.querySelector(".navbar-toggler-icon");
const closeIcon = toggler.querySelector(".close-icon");

toggler.addEventListener("click", () => {
    togglerIcon.classList.toggle("d-none");
    closeIcon.classList.toggle("d-none");
});

// menghilangkan toggler ketika tekan link dan active link
const navLinks = document.querySelectorAll(".navbar-nav .nav-link");
const navbarCollapse = document.querySelector(".navbar-collapse");

document.addEventListener("DOMContentLoaded", function() {
  navLinks.forEach(function (link) {
    link.addEventListener("click", function () {
      const collapse = bootstrap.Collapse.getInstance(navbarCollapse);
      navLinks.forEach(n => n.classList.remove('active'));
      this.classList.add('active');
      if (collapse) {
        collapse.hide(); // langsung tutup
        togglerIcon.classList.toggle("d-none");
        closeIcon.classList.toggle("d-none");
      }
    });
  });
});

// mengubah text view more
const viewBtn = document.getElementById("viewBtn");
const collapseProjects = document.getElementById("moreProjects");

collapseProjects.addEventListener("show.bs.collapse", () => {
    viewBtn.textContent = "View Less";
});
collapseProjects.addEventListener("hide.bs.collapse", () => {
    viewBtn.textContent = "View More";
});

// scroll reveal animation
// const sr = ScrollReveal({
//     origin: 'top',
//     distance: '80px',
//     duration: 2000,
//     reset: true
// });
// sr.reveal('.title',{});
// sr.reveal('.h1',{});
// sr.reveal('.img-fluid',{delay: 200});
// sr.reveal('.text-body-secondary',{delay: 200});
// sr.reveal('.fs-7',{delay: 200});
// sr.reveal('.btn',{delay: 400});
// sr.reveal('.card',{delay: 200});
// sr.reveal('.contact-icon',{interval: 200});
// sr.reveal('.social-icon',{interval: 400});
// sr.reveal('.form-floating',{interval: 200});


