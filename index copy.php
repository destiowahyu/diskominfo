<?php
// Menentukan halaman yang akan ditampilkan berdasarkan parameter GET
if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 'profile'; // Halaman default
}

// Memanggil file yang sesuai dengan halaman yang dipilih
switch ($page) {
    case 'profile':
        include 'profile.php'; // File yang berisi konten halaman profile
        break;
    case 'about':
        include 'about.php'; // File yang berisi konten halaman about
        break;
    case 'contact':
        include 'contact.php'; // File yang berisi konten halaman contact
        break;
    default:
        echo 'Halaman tidak ditemukan'; // Pesan jika halaman tidak valid
        break;
}
?>









<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modern & Minimalist Landing Page</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <!-- Logo perusahaan -->
            <a class="navbar-brand" href="#">
                <img src="assets/img/kominfo.png" alt="Logo PT. ABC"  height="50">
                <span class="font-weight-bold">Diskominfo</span>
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
  </header>

  <section class="hero">
    <div class="container text-center">
      <h1>Diskominfo Kota Semarang</h1>
      <p>Diskominfo kota semarang adalah instansi pemerintah yang bertugas mengelola komunikasi publik, sistem pemerintahan berbasis elektronik, infrastruktur, dan statistik di kota semarang</p>
      <p>Diskominfo memiliki visi untuk menjadi lembaga pemerintahan yang profesional, inovatif, dan responsif dalam memberikan layanan publik di bidang komunikasi dan informatika.</p>
      <a href="#profile" class="btn btn-primary">Baca Selengkapnya</a>

      

    </div>
  </section>

  <div class="profile">
            <?php echo $profile; ?> <!-- Variabel yang berisi konten dari file PHP yang dipanggil -->
        </div>

  <div class="container">
    <div class="row">
      <div class="col-md-6">
            <div class="contact-map">
            <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7920.454155940456!2d110.40775975869137!3d-6.982508200000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708bb22883d313%3A0xc7b865c010d779de!2sDinas%20Komunikasi%2C%20Informatika%2C%20Statistik%20dan%20Persandian%20Kota%20Semarang!5e0!3m2!1sid!2sid!4v1707581648897!5m2!1sid!2sid"  
 
                        style="border:solid;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
      </div>
      <div class="col-md-6">
        <h2>Contact Information</h2>
        <p>Email: example@example.com</p>
        <p>Phone: 123-456-7890</p>
        <p>Address: 123 Street, City, Country</p>
      </div>
    </div>
  </div>

  <footer class="text-center">
    <p>&copy; 2024 Company Name. All Rights Reserved.</p>
  </footer>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
