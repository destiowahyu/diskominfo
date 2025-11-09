<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Magang di Diskominfo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Pendaftaran Magang di Diskominfo</h1>
        <p>Selamat datang di website pendaftaran magang di Diskominfo. Silakan isi formulir berikut untuk mendaftar sebagai magang di Diskominfo.</p>
        <form action="proses.php" method="post">
            <div class="form-group">
                <label for="nama">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
            </div>
            <div class="form-group">
                <label for="instansi">Instansi Asal:</label>
                <input type="text" id="instansi" name="instansi" placeholder="Masukkan nama instansi asal Anda" required>
            </div>
            <div class="form-group">
                <label for="jurusan">Jurusan:</label>
                <input type="text" id="jurusan" name="jurusan" placeholder="Masukkan jurusan Anda" required>
            </div>
            <div class="form-group">
                <label for="periode">Periode Magang:</label>
                <input type="date" id="periode" name="periode" placeholder="Masukkan tanggal mulai dan selesai magang Anda" required>
            </div>
            <div class="form-group">
                <label for="motivasi">Motivasi Magang:</label>
                <textarea id="motivasi" name="motivasi" placeholder="Masukkan motivasi Anda untuk magang di Diskominfo" required></textarea>
            </div>
            <div class="form-group">
                <label for="cv">Curriculum Vitae:</label>
                <input type="file" id="cv" name="cv" accept=".pdf" required>
            </div>
            <div class="form-group">
                <button type="submit" id="submit" name="submit">Daftar</button>
            </div>
        </form>
    </div>
</body>
</html>
