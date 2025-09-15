<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | Syafiah</title>
    <!-- bootstrap css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- botstrap icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Bootstrap JS + Popper (versi 5.x) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- css -->
    <link rel="stylesheet" href="css/index.css">
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav" data-bs-offset="80" tabindex="0">
    <!-- navbar -->
     <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid m-1 mx-5">
            <a href="#" class="navbar-brand fs-3 fw-bold">Syafiah</a>
            <!-- tombol toggle tampilan mobile menggunakan offcanvas -->
            <button type="button" class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon border-0"></span>
                <span class="close-icon d-none border-0">&times;</span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- <li class="nav-item px-3">
                        <a href="#" class="nav-link active" aria-current="page">Home</a>
                    </li> -->
                    <li class="nav-item px-3">
                        <a href="#about" class="nav-link" aria-current="page">About</a>
                    </li>
                    <li class="nav-item px-3">
                        <a href="#project" class="nav-link" aria-current="page">Project</a>
                    </li>
                    <li class="nav-item px-3">
                        <a href="#skills" class="nav-link" aria-current="page">Skills</a>
                    </li>
                    <li class="nav-item px-3">
                        <a href="#contact" class="nav-link" aria-current="page">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
     </nav>

    <!-- Homepage -->
     <div id="hero" style="background-color: #DCCFC0;" class="hero">
        <div class="container-fluid px-5 pt-5 py-3 pb-md-0">
            <div class="row align-items-center text-center text-md-start mb-3 mb-md-0">
                <!-- kolom teks -->
                <div class="col-12 col-md-6 order-2 order-md-1">
                    <p class="fs-1 lh-sm m-0 mt-3 fw-bold title">
                        I'm Syafiah Az-Zahra. <br>
                        Web Developer & Data Enthusiast <br>Based in Jakarta, Indonesia.
                    </p>
                    <p class="text-body-secondary col-12 col-md-8 mt-3">I'm a fresh graduate in Informatics Engineering who enjoys turning ideas into beautiful websites and transforming data into insights. Let's build something amazing together!</p>
                    <div class="col-7 mx-auto">
                        <a href="#project" class="btn" role="button" style="background-color: #A2AF9B;">View My Project</a>
                    </div>
                </div>
                <!-- kolom gambar -->
                <div class="col-12 col-md-6 order-1 order-md-2">
                    <img src="./img/IMG_154301_NB.png" alt="profil" class="img-fluid mx-auto d-block picture">
                </div>
            </div>
        </div>
     </div>

    <!-- About -->
     <div id="about" style="background-color: #FAF9EE;">
        <div class="container-fluid px-5 py-3">
            <!-- kolom title -->
            <div class="row">
                <div class="col-12 col-md-3 text-center mx-auto mx-md-5">
                    <p class="h1 fw-bold mb-3">About Me</p>
                </div>
            </div>
            <div class="row align-items-center">
                <!-- kolom gambar -->
                <div class="col-12 col-md-4 order-1 mb-3">
                    <img src="./img/IMG_20250805_102532_M.jpg" alt="picture" class="img-fluid mx-auto d-block picture rounded-circle">
                </div>
                <!-- kolom deskripsi -->
                <div class="col-12 col-md-8 order-2 pe-auto pe-md-5 pb-5">
                    <p class="text-body-secondary text-justify text-indent my-0 my-md-2">I am a fresh graduate in Informatics Engineering with a strong passion for web development and data analysis. During my studies, I explored how technology can be used to build solutions that are both functional and user-friendly.</p>
                    <p class="text-body-secondary text-justify text-indent my-0 my-md-2">I enjoy creating responsive web applications, designing interactive dashboards, and experimenting with basic machine learning models. I'm eager to keep learning and growing while contributing to impactful projects.</p>
                    <div class="col text-center mt-2">
                        <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#myCv" style="background-color: #A2AF9B;">
                            View my CV
                        </button>
                        <!-- modal -->
                        <div class="modal fade" id="myCv" tabindex="-1" aria-labelledby="myCvLabel" aria-hidden="true">
                            <div class="modal-dialog modal-fullscreen">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <iframe src=".\asset\CV 11 Agus 25.pdf" width="100%" height="100%" style="border:none;"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>

    <!-- Project -->
     <div id="project">
        <div class="container-fluid px-5 py-3">
            <div class="row">
                <!-- kolom title -->
                <div class="col mb-3 text-center">
                    <p class="h1 fw-bold mb-2">Project</p>
                    <p class="text-body-secondary">Here are some of my works in Web Development and Data Analysis, showcasing my skills and continuous learning process.</p>
                </div>
            </div>
            <!-- card project -->
            <div class="row row-cols-1 row-cols-md-3 g-3">
                <div class="col">
                    <div class="card h-100" style="background-color: #FAF9EE;">
                        <img src="./img/project1.png" alt="project 1" class="img-fluid rounded-2">
                        <div class="card-body">
                            <div class="row mb-2">
                                <p class="text-body-secondary m-0">Web Development</p>
                                <p class="h4 fw-bold">Personal Website</p>
                                <p>Personal website to showcase my portfolio and completed projects.</p>
                            </div>
                            <div class="row">
                                <div class="col-4 col-sm-2">
                                    <a href="#" target="_blank" class="btn" style="background-color: #A2AF9B;">Demo</a>
                                </div>
                                <div class="col-4 col-sm-2">
                                    <a href="#" target="_blank" class="btn" style="background-color: #A2AF9B;">Code</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- card tambahan (collapse) -->
                <!-- <div class="col collapse" id="moreProjects">
                    <div class="card h-100">
                        <img src="./img/Screenshot 2025-08-24 163302.png" alt="project 1" class="img-fluid rounded-2">
                        <div class="card-body">
                            <div class="row mb-2">
                                <p class="text-body-secondary m-0">Web Development</p>
                                <p class="fs-5 fw-bold m-0">Personal Website</p>
                                <p class="fs-6 text-body-secondary m-0">Personal website to showcase my portfolio and completed projects.</p>
                            </div>
                            <div class="row">
                                <div class="col-4 col-sm-2">
                                    <a href="#" class="btn btn-primary">Demo</a>
                                </div>
                                <div class="col-4 col-sm-2">
                                    <a href="#" class="btn btn-primary">Code</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
            <!-- tombol view more project -->
            <!-- <div class="col text-center mt-3 mb-5">
                <a href="#" class="btn" data-bs-toggle="collapse" data-bs-target="#moreProjects" role="button" id="viewBtn" style="background-color: #A2AF9B;">View More</a>
            </div> -->
        </div>
     </div>

    <!-- Skills -->
     <!-- <div id="skills" class="bg-body-tertiary"> -->
     <div id="skills" style="background-color: #FAF9EE;">
        <div class="container-fluid px-5 py-5">
            <!-- kolom title -->
            <div class="row text-center">
                <p class="h1 fw-bold mb-3">Skills</p>
            </div>
            <!-- kolom skills -->
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="row">
                                <p class="fs-5 fw-bold">Web Development</p>
                                <p class="text-body-secondary">I have skills in web development using various programming languages and modern frameworks. My focus is on building responsive, user-friendly, and scalable web applications.</p>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-2 col-md-1">
                                    <img src="./img/php.png" alt="php" class="img-fluid rounded-circle">
                                </div>
                                <div class="col-2 col-md-1">
                                    <img src="./img/html.png" alt="html" class="img-fluid rounded-circle">
                                </div>
                                <div class="col-2 col-md-1">
                                    <img src="./img/css.png" alt="css" class="img-fluid rounded-circle">
                                </div>
                                <div class="col-2 col-md-1">
                                    <img src="./img/javascript.png" alt="javascript" class="img-fluid rounded-circle">
                                </div>
                                <div class="col-2 col-md-1">
                                    <img src="./img/laravel.png" alt="laravel" class="img-fluid rounded-circle">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="row">
                                <p class="fs-5 fw-bold">Data Science</p>
                                <p class="text-body-secondary">I have skills in data science, including data processing, analysis, and visualization to generate valuable insights. Focused on applying machine learning algorithms for prediction and classification.</p>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-2 col-md-1">
                                    <img src="./img/python.jpg" alt="python" class="img-fluid rounded-circle">
                                </div>
                                <div class="col-2 col-md-1">
                                    <img src="./img/pandas.png" alt="pandas" class="img-fluid rounded-circle">
                                </div>
                                <div class="col-2 col-md-1">
                                    <img src="./img/scikitlearn.png" alt="scikit learn" class="img-fluid rounded-circle">
                                </div>
                                <div class="col-2 col-md-1">
                                    <img src="./img/matplotlib.png" alt="matplotlib" class="img-fluid rounded-circle">
                                </div>
                                <div class="col-2 col-md-1">
                                    <img src="./img/g-collab.png" alt="google collab" class="img-fluid rounded-circle">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
    
    <!-- Contact -->
     <div id="contact">
        <div class="container-fluid p-5">
            <!-- kolom title -->
            <div class="row text-center">
                <p class="h1 fw-bold">Contact</p>
                <p class="text-body-secondary">Feel free to contact me for inquiries, collaborations, or further information.</p>
            </div>
            <div class="row justify-content-center align-items-center">
                <!-- kolom information -->
                <div class="col-12 col-md-4 ms-0 ms-md-5 mb-2 mb-md-0">
                    <div class="mb-2 mb-md-0 row align-items-center justify-content-center justify-content-md-start contact-icon">
                        <div class="col-2 text-center">
                            <i class="bi bi-geo-alt fs-1"></i>
                        </div>
                        <div class="col-10 col-sm-7 col-md-10 p-0 p-sm-auto">
                            <p class="fw-bold m-0">Address:</p>
                            <p class="fs-7 fs-sm-5 m-0">Cengkareng, Jakarta Barat</p>
                        </div>
                    </div>
                    <div class="row align-items-center justify-content-center justify-content-md-start contact-icon">
                        <div class="col-2 text-center">
                            <i class="bi bi-envelope fs-1"></i>
                        </div>
                        <div class="col-10 col-sm-7 col-md-10 p-0 p-sm-auto">
                            <p class="fw-bold m-0">Email:</p>
                            <p class="fs-7 fs-sm-5 m-0">syafiahazzahra15434@gmail.com</p>
                        </div>
                    </div>
                    <div class="row text-center justify-content-center mt-2 social-icon">
                        <div class="col-2">
                            <a href="https://www.linkedin.com/in/syafiahazzahra" class="link-secondary icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.125rem, 0);" target="_blank">
                                <i class="bi bi-linkedin fs-1"></i>
                            </a>
                        </div>
                        <div class="col-2">
                            <a href="https://github.com/sapiyah" class="link-secondary icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.125rem, 0);" target="_blank">
                                <i class="bi bi-github fs-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- kolom form contact -->
                <div class="col-12 col-md-4">
                    <form action="" method="post">
                        <div class="form-floating mb-1">
                            <input type="text" name="name" id="name" class="form-control border-0 border-bottom" placeholder="Name*" required>
                            <label for="name">Name*</label>
                        </div>
                        <div class="form-floating mb-1">
                            <input type="email" name="email" id="email" class="form-control border-0 border-bottom" placeholder="Email*" required>
                            <label for="email">Email*</label>
                        </div>
                        <div class="form-floating mb-1">
                            <input type="text" name="message" id="message" class="form-control border-0 border-bottom" placeholder="Message*" required>
                            <label for="message">Message*</label>
                        </div>
                        <div class="col text-center my-2">
                            <button type="submit" class="btn" name="submit" style="background-color: #A2AF9B;">Send Message</button>
                        </div>
                    </form>
                    <!-- <div class="alert alert-primary d-flex align-items-center justify-content-between" role="alert">
                        Message sent successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div> -->
                </div>
            </div>
        </div>
     </div>

    <!-- Footer -->
     <footer class="bg-dark text-light p-3">
        <div class="text-center">
            &copy; 2025 Syafiah Az-Zahra || All Rights Reserved.
        </div>
     </footer>

    <!-- scroll reveal -->
     <!-- <script src="https://unpkg.com/scrollreveal"></script> -->
    <!-- custom js -->
     <script src="./js/index.js"></script>
</body>
</html>