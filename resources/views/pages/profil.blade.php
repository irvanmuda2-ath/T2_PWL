<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Profil Pribadi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .hero {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            padding: 80px 0;
        }

        .profile-img {
            width: 200px;
            border-radius: 50%;
            border: 5px solid white;
        }

    </style>

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Profil Saya</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#skill">Skill</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero / Profil -->
    <section class="hero text-center" id="home">
        <div class="container">

            <img src="https://via.placeholder.com/200" class="profile-img mb-3">

            <h1>Nama Anda</h1>
            <p class="lead">Mahasiswa / Web Developer</p>

        </div>
    </section>

    <!-- Tentang -->
    <section class="container mt-5" id="about">
        <h2 class="text-center mb-4">Tentang Saya</h2>

        <div class="row">

            <div class="col-md-6">
                <p>
                    Saya adalah mahasiswa yang tertarik pada bidang teknologi informasi,
                    khususnya dalam pengembangan website dan database.
                </p>

                <p>
                    Saya sedang mempelajari HTML, CSS, Bootstrap, PHP dan SQL untuk
                    membuat aplikasi web.
                </p>
            </div>

            <div class="col-md-6">
                <ul class="list-group">
                    <li class="list-group-item">Nama : Nama Anda</li>
                    <li class="list-group-item">Umur : 20 Tahun</li>
                    <li class="list-group-item">Alamat : Jawa Barat</li>
                    <li class="list-group-item">Hobi : Coding & Gaming</li>
                </ul>
            </div>

        </div>
    </section>

    <!-- Skill -->
    <section class="container mt-5" id="skill">
        <h2 class="text-center mb-4">Skill</h2>

        <div class="row text-center">

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5>HTML</h5>
                        <p>Membuat struktur website</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5>Bootstrap</h5>
                        <p>Membuat tampilan website responsif</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5>SQL</h5>
                        <p>Mengelola database</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Kontak -->
    <section class="container mt-5 mb-5" id="contact">
        <h2 class="text-center mb-4">Kontak</h2>

        <div class="row justify-content-center">

            <div class="col-md-6">

                <form>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pesan</label>
                        <textarea class="form-control"></textarea>
                    </div>

                    <button class="btn btn-primary">Kirim</button>

                </form>

            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3">
        <p>© 2026 Profil Pribadi</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
