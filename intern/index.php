<?php
session_start();
require 'backend/koneksi.php';
date_default_timezone_set("Asia/Bangkok");
$date_now = date("Y-m-d");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuk Daftar Magang Sekarang!</title>
  	<link href='assets/img/smg.png' rel='shortcut icon'>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="assets/css/main.css" />
	<noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
</head>


    <body class="is-preload">

		<!-- Wrapper -->
			<div id="wrapper">

				<!-- Header -->
					<header id="header" class="alt">
					<img src="https://diskominfo.semarangkota.go.id:443//uploads/infoumum/20200117084655-2020-01-17infoumum084654.png" width="auto" height="70px">
						<p><br>Buruan magang di diskominfo!!!</br> 
						Dijamin bisa nambah pengalaman dan tentunya meningkatkan skill kalian
						<br>Ditunggu Magang Kalian di Diskominfo Semarang</br></p>
					</header>

				<!-- Nav -->
					<nav id="nav">
						<ul>
							<li><a href="#intro" class="active">Pendahuluan</a></li>
							<li><a href="#first">Keuntungan</a></li>
							<li><a href="#second">Job Tersedia</a></li>
							<li><a href="#cta">Admin</a></li>
						</ul>
					</nav>

				<!-- Main -->
					<div id="main">

						<!-- Introduction -->
							<section id="intro" class="main">
								<div class="spotlight">
									<div class="content">
										<header class="major">
											<h2>Apa itu Magang?</h2>
										</header>
										<p>
											Magang adalah kegiatan yang memungkinkan mahasiswa atau siswa SMK untuk memperoleh
										pengalaman kerja, mengembangkan pengetahuan, serta keahlian di bidang yang ia tekuni.
										Magang biasanya dilakukan saat menginjak kelas 11 SMK, dan memasuki semeter 6 untuk mahasiswa/i S1,
										dan semester 5 untuk mahasiswa/i D3.  
										</div>
									<img src="../assets/img/magang.png" class="landing" />
								</div>
							</section>

						<!-- First Section -->
							<section id="first" class="main special">
								<header class="major">
									<h2>Tujuan dan Manfaat Magang</h2>
								</header>
								<ul class="features">
									<li>
									<img src="../assets/img/T1.jpg" class="landing" />
										<h3>Tujuan</h3>
										<p>
											Tujuan Magang adalah agar pelajar dan mahasiswa/i merasakan proses menerapkan keilmuan atau keahlian
											yang mereka dapatkan selama kuliah di dunia kerja secara langsung.
										</p>
									</li>
									<li>
									<img src="../assets/img/T2.jpg" class="landing" />
										<h3>Manfaat</h3>
										</p>
											Manfaat Magang bagi perusahaan seperti menghemat gaji karyawan dan menemukan karyawan yang berpotensial.
										</p>	
									</li>
									<li>
									<img src="../assets/img/T3.jpg" class="landing" />
										<h3>Syarat</h3>
										<p>Untuk syarat magang berbeda-beda karena setiap perusahaan memiliki syarat dan kriterianya masing-masing.</p>
									</li>
								</ul>
							</section>

						<!-- Second Section -->
							<section id="second" class="main special">
								<header class="major">
									<h2><strong>Job Tersedia</strong></h2>
                                </header>
                                <div class="table-wrapper">
								<table class="alt">
                                    <thead>
                                    <tr>
                                        <th>Posisi Tersedia</th>
                                        <th>Periode</th>
                                        <th>Deadline Pendaftaran</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                            $getdata = mysqli_query($conn,"select * from job where registerend>'$date_now'");
                                            while($data=mysqli_fetch_array($getdata)){
                                            $idjob = $data['id'];
                                            $namajob = $data['jobname'];
                                            $descjob = $data['jobdesc'];
                                            $mulai = date_format(date_create($data['jobstart']),"d M Y");
                                            $selesai = date_format(date_create($data['jobend']),"d M Y");
                                            $periode = $mulai." - ".$selesai;
                                            $deadline = date_format(date_create($data['registerend']),"d M Y");
                                            $jobloc = $data['jobloc'];
                                            $workingtype = $data['workingtype'];
                                            ?>
                                            
                                            <tr>
                                                
                                                <td><?=$namajob;?></td>
                                                <td><?=$periode;?></td>
                                                <td><?=$deadline;?></td>
                                                <td><a href="apply.php?id=<?=$idjob;?>" class="btn btn-primary">Apply</a></td>
                                            </tr>
                                            
                                            <?php
                                            };

                                            ?>
                                    </tbody>
                                </table>
                            </div>
							</section>

						<!-- Get Started -->
							<section id="cta" class="main special">
								<header class="major">
									<h2>Kelola Web Sebagai Admin</h2>
								</header>
								<footer class="major">
									<ul class="actions special">
										<li><a href="login.php" class="button primary">Login</a></li>
									</ul>
								</footer>
							</section>

					</div>

				<!-- Footer -->
					<footer id="footer">
						<p class="copyright">Copyright © 4Brothers - 2024</p>
					</footer>

			</div>

		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/jquery.scrollex.min.js"></script>
			<script src="assets/js/jquery.scrolly.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>

	</body>
</html>