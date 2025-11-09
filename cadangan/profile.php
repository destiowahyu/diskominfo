<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Perusahaan</title>
    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <!-- Logo perusahaan -->
            <a class="navbar-brand" href="#">
                <img src="assets/img/kominfo.png" alt="Logo PT. ABC"  height="50">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                  <a class="nav-link" href="#">Beranda <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#">Tentang Kami</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#">Layanan</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#">Kontak</a>
                </li>
              </ul>
            </div>
        </div>
    </nav>
    <!-- Jumbotron -->
    <div class="jumbotron jumbotron-fluid">
        <div class="container">
            <h1 class="display-4">PT. ABC</h1>
            <p class="lead">Perusahaan yang bergerak di bidang teknologi informasi dan komunikasi.</p>
            <a class="btn btn-primary btn-lg" href="#" role="button">Pelajari lebih lanjut</a>
        </div>
    </div>
    <!-- Cards -->
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <img src="https://source.unsplash.com/300x200/?computer" class="card-img-top" alt="computer">
                    <div class="card-body">
                        <h5 class="card-title">Desain Web</h5>
                        <p class="card-text">Kami menyediakan layanan desain web yang profesional, kreatif, dan sesuai dengan kebutuhan Anda.</p>
                        <a href="#" class="btn btn-primary">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="https://source.unsplash.com/300x200/?mobile" class="card-img-top" alt="mobile">
                    <div class="card-body">
                        <h5 class="card-title">Pengembangan Aplikasi</h5>
                        <p class="card-text">Kami memiliki tim yang ahli dalam mengembangkan aplikasi mobile dan desktop yang berkualitas dan user-friendly.</p>
                        <a href="#" class="btn btn-primary">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="https://source.unsplash.com/300x200/?data" class="card-img-top" alt="data">
                    <div class="card-body">
                        <h5 class="card-title">Analisis Data</h5>
                        <p class="card-text">Kami dapat membantu Anda dalam mengolah, menganalisis, dan memvisualisasikan data Anda dengan menggunakan metode dan alat yang terbaru.</p>
                        <a href="#" class="btn btn-primary">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <div class="footer">
        <!-- Kontainer untuk menampung informasi kontak dan peta -->
        <div class="contact-container">
            <!-- Informasi kontak -->
            <div class="contact-info">
                <h4>Alamat</h4>
                <p>Jl. Pemuda No.148, Sekayu, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50132</p>
                <h4>Website Resmi Diskominfo Kota Semarang</h4>
                <p><a href="https://diskominfo.semarangkota.go.id" target="_blank">Diskominfo Kota Semarang</a></p>
                <h4>Email</h4>
                <p><a href="mailto:diskominfo@semarangkota.go.id">diskominfo@semarangkota.go.id</a></p>
                <h4>Telepon</h4>
                <p><a href="tel:+62243580000">(024) 3580000</a></p>
            </div>
            <!-- Peta atau maps dari kantor diskominfo kota semarang -->
            <div class="contact-map">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7920.454155940456!2d110.40775975869137!3d-6.982508200000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708bb22883d313%3A0xc7b865c010d779de!2sDinas%20Komunikasi%2C%20Informatika%2C%20Statistik%20dan%20Persandian%20Kota%20Semarang!5e0!3m2!1sid!2sid!4v1707581648897!5m2!1sid!2sid" 
                width="550" 
                height="300" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
            </div>
        </div>
        <p>© 2024 PT. ABC. All rights reserved.</p>
    </div>
    <!-- Bootstrap CDN -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
