<!DOCTYPE html>
<html lang="en">

<link rel="icon" href="{{ url('assets/img/logo.png') }}">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Aplikasi Buku Tamu - Baznas Kabupaten Cirebon.</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('template/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('template/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('template/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('template/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('template/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('template/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('template/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('template/assets/css/style.css') }}" rel="stylesheet">

  <style>
    /* MITRA BAZNAS REPLICA CSS */
    .mitra-section h2 {
      color: #01601c;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 15px;
    }
    .mitra-underline {
      width: 100px;
      height: 4px;
      background-color: #01601c;
      margin: 0 auto 40px auto;
    }
    .clients-slider.swiper {
        background-color: rgba(1, 96, 28, 0.05); /* Light green tint */
        border-radius: 15px;
        padding: 20px 0;
    }
    .clients-slider .swiper-wrapper {
        align-items: center;
    }
    .clients-slider .client-logo {
        max-width: 120px;
        max-height: 120px;
        margin: auto;
        padding: 10px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0px 2px 15px 0px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, filter 0.3s ease;
        filter: grayscale(40%);
        display: block;
    }
    .clients-slider .client-logo:hover {
        transform: scale(1.15);
        filter: grayscale(0%);
    }
    .clients-slider .swiper-pagination-bullet-active {
        background-color: #01601c;
    }
  </style>

</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top ">
    <div class="container d-flex align-items-center">

      <a href="/" class="logo me-auto d-flex align-items-center" style="gap: 15px;">
        <img src="{{ url('assets/img/logo.png') }}"
             alt="Logo BAZNAS Kabupaten Cirebon"
             style="height: 50px; width: auto; object-fit: contain;">

        <div class="d-flex flex-column" style="line-height: 1.1;">
        <span style="font-size: 1.6rem; font-weight: 800; color: #ffffffff; letter-spacing: 4px;">
            BAZNAS
        </span>
        <span style="font-size: 0.75rem; font-weight: 500; color: #ffffffff;">
            BADAN AMIL ZAKAT NASIONAL
        </span>
        <span style="font-size: 0.85rem; font-weight: 600; color: #ffffffff;">
            KABUPATEN CIREBON
        </span>
    </div>
  </a>
      <!-- Uncomment below if you prefer to use an image logo -->

      <nav id="navbar" class="navbar">
        @include('sweetalert::alert')
        <ul>
          <li><a class="nav-link scrollto" href="#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="#about">About</a></li>
          <li><a class="nav-link scrollto" href="#services">Services</a></li>
          <li><a class="nav-link scrollto" href="#cta">Feedback</a></li>
          <li><a class="nav-link scrollto" href="#contact">Contact</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">

    <div class="container">
      <div class="row">
        <div class="col-lg-6 d-flex flex-column justify-content-center pt-4 pt-lg-0 order-2 order-lg-1"
          data-aos="fade-up" data-aos-delay="200">
          <h1>Sistem Informasi Buku Tamu<br> Badan Amil Zakat Nasional Kabupaten Cirebon.</h1>
          <h2>Melayani dengan Profesional, Integritas, dan Amanah</h2>
          <div class="d-flex justify-content-center justify-content-lg-start">
            <a href="/bukutamu" class="btn-get-started scrollto">Form Tamu</a>
            <a href="https://youtu.be/ZBstLfy2jUU?si=AifX81M3P1O1_2Ij" class="glightbox btn-watch-video"><i
                class="bi bi-play-circle"></i><span>Lihat Video!</span></a>
          </div>
        </div>
        <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-in" data-aos-delay="200">
          <img src="{{  asset('template/assets/img/hero.png') }}" class="img-fluid animated" alt="">
        </div>
      </div>
    </div>

  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Mitra Baznas Section ======= -->
    <section id="clients" class="clients section-bg mitra-section">
      <div class="container">

        <!-- Slider -->
        <div class="clients-slider swiper mt-0" data-aos="zoom-in" data-aos-delay="100">
          <div class="swiper-wrapper align-items-center">
            
            <div class="swiper-slide text-center">
              <a href="https://tuanjaler.com" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/tujuan_jaler.jpg') }}" class="img-fluid client-logo" alt="Tujuan Jaler">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bjbsyariah.co.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/bjb.jpg') }}" class="img-fluid client-logo" alt="Bank BJB">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bankmuamalat.co.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/muamalat.png') }}" class="img-fluid client-logo" alt="Bank Muamalat">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bankbsi.co.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/bsi.png') }}" class="img-fluid client-logo" alt="Bank Syariah Indonesia">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bpjs-kesehatan.go.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/bpjs.png') }}" class="img-fluid client-logo" alt="BPJS Kesehatan">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bpjsketenagakerjaan.go.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/bpjs2.jpg') }}" class="img-fluid client-logo" alt="BPJS Ketenagakerjaan">
              </a>
            </div>
            
            <!-- Added duplicates to ensure infinite loop feels full if there are few items, similar to reference behavior logic -->
           <div class="swiper-slide text-center">
              <a href="https://tuanjaler.com" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/tujuan_jaler.jpg') }}" class="img-fluid client-logo" alt="Tujuan Jaler">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bjbsyariah.co.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/bjb.jpg') }}" class="img-fluid client-logo" alt="Bank BJB">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bankmuamalat.co.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/muamalat.png') }}" class="img-fluid client-logo" alt="Bank Muamalat">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bankbsi.co.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/bsi.png') }}" class="img-fluid client-logo" alt="Bank Syariah Indonesia">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bpjs-kesehatan.go.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/bpjs.png') }}" class="img-fluid client-logo" alt="BPJS Kesehatan">
              </a>
            </div>
            <div class="swiper-slide text-center">
              <a href="https://www.bpjsketenagakerjaan.go.id/" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('template/assets/img/mitra/bpjs2.jpg') }}" class="img-fluid client-logo" alt="BPJS Ketenagakerjaan">
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- End Cliens Section -->

    <!-- ======= About Us Section ======= -->
    <section id="about" class="about">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>About Us</h2>
            </div>

            <div class="row content">
                <div class="col-lg-6">
                    <strong>VISI</strong>
                    <p style="text-align: justify">
                        Menjadi lembaga pengelola zakat yang terpercaya, profesional, dan modern guna mewujudkan kesejahteraan dan pemberdayaan masyarakat Kabupaten Cirebon yang berkeadilan.
                        Dengan visi ini, eksistensi BAZNAS Kabupaten Cirebon sebagai pengelola Zakat, Infaq, dan Shadaqah (ZIS) menjadi semakin vital, memegang peran sentral dalam menggerakkan potensi umat untuk pengentasan kemiskinan dan peningkatan kualitas kehidupan.
                    </p>
                    <a href="https://baznascirebonkab.or.id/" class="btn-learn-more"> kunjungi Website Baznas Kabupaten Cirebon</a>
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0">
                    <strong>MISI</strong>
                    <p style="text-align:justify">
                        Untuk mewujudkan visi tersebut, BAZNAS Kabupaten Cirebon berkomitmen pada misi-misi berikut:
                    </p>
                    <ul>
                        <li><i class="ri-check-double-line"></i>Meningkatkan literasi dan kesadaran masyarakat tentang zakat melalui edukasi dan sosialisasi yang efektif.</li>
                        <li><i class="ri-check-double-line"></i>Mengoptimalkan pengumpulan dana ZIS dengan sistem pengelolaan yang akuntabel, transparan, dan berbasis teknologi.</li>
                        <li><i class="ri-check-double-line"></i>Menyalurkan dan mendayagunakan dana ZIS secara tepat sasaran, efektif, dan berkelanjutan kepada mustahik (penerima manfaat).</li>
                        <li><i class="ri-check-double-line"></i>Melaksanakan program pemberdayaan ekonomi dan sosial yang mampu mengubah mustahik menjadi muzakki.</li>
                        <li><i class="ri-check-double-line"></i>Membangun sinergi dan kemitraan strategis dengan berbagai pemangku kepentingan untuk memperkuat ekosistem zakat nasional.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- End About Us Section -->

    <!-- ======= Visitor Summary Section ======= -->
    <section id="visitor-summary" class="skills">
      <div class="container" data-aos="fade-up">

        <div class="row">
          <div class="col-lg-6 d-flex align-items-center" data-aos="fade-right" data-aos-delay="100">
            <img src="{{ asset('template/assets/img/skills.png') }}" class="img-fluid" alt="Ringkasan Buku Tamu">
          </div>

          <div class="col-lg-6 pt-4 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
            <h3>Ringkasan Data Pengunjung</h3>
            <p>
              Berikut merupakan ringkasan jumlah pengunjung yang tercatat dalam sistem buku tamu
              <strong>BAZNAS Kabupaten Cirebon</strong> berdasarkan kategori pekerjaan.
            </p>

            <div class="row">

              <!-- Total Pengunjung -->
              <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-sm font-weight-bold text-primary text-uppercase mb-1">
                          Total Pengunjung
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                          {{$customer}} orang
                        </div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- ASN -->
              <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-sm font-weight-bold text-success text-uppercase mb-1">
                          Aparatur Sipil Negara (ASN)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                          {{$asn}} orang
                        </div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Pelajar / Mahasiswa -->
              <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-sm font-weight-bold text-info text-uppercase mb-1">
                          Pelajar / Mahasiswa
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                          {{$student}} orang
                        </div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Guru / Dosen -->
              <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-dark shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-sm font-weight-bold text-dark text-uppercase mb-1">
                          Guru / Dosen
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                          {{$lecturer}} orang
                        </div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Peneliti -->
              <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-sm font-weight-bold text-warning text-uppercase mb-1">
                          Peneliti
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                          {{$researcher}} orang
                        </div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-search fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Umum -->
              <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-left-secondary shadow h-100 py-2">
                  <div class="card-body">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-sm font-weight-bold text-secondary text-uppercase mb-1">
                          Masyarakat Umum
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                          {{$general_job}} orang
                        </div>
                      </div>
                      <div class="col-auto">
                        <i class="fas fa-comments fa-2x text-gray-300"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </section>
    <!-- End Visitor Summary Section -->

    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Services</h2>
          <p>
            BAZNAS Kabupaten Cirebon menyediakan berbagai layanan informasi dan pelayanan zakat
            bagi masyarakat dan pemangku kepentingan.
            Melalui halaman ini, Anda dapat mengetahui jenis layanan yang kami sediakan.
            <br><strong>#MelayaniUmatDenganAmanah</strong>
          </p>
        </div>

        <div class="row">

          <!-- Permintaan Informasi -->
          <div class="col-xl-3 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
            <div class="icon-box">
              <div class="icon"><i class="bx bx-file"></i></div>
              <h4><a href="">Permintaan Informasi</a></h4>
              <p>
                Melayani permintaan informasi terkait program, kegiatan, dan laporan pengelolaan
                zakat, infak, dan sedekah di BAZNAS Kabupaten Cirebon.
              </p>
            </div>
          </div>

          <!-- Konsultasi Zakat -->
          <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4 mt-md-0" data-aos="zoom-in" data-aos-delay="200">
            <div class="icon-box">
              <div class="icon"><i class="bx bx-conversation"></i></div>
              <h4><a href="">Konsultasi Zakat</a></h4>
              <p>
                Memberikan layanan konsultasi terkait zakat, infak, dan sedekah, termasuk tata cara
                pembayaran, pendistribusian, dan pemanfaatannya.
              </p>
            </div>
          </div>

          <!-- Rekomendasi & Koordinasi -->
          <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4 mt-xl-0" data-aos="zoom-in" data-aos-delay="300">
            <div class="icon-box">
              <div class="icon"><i class="bx bx-check-shield"></i></div>
              <h4><a href="">Rekomendasi & Koordinasi</a></h4>
              <p>
                Layanan rekomendasi dan koordinasi terkait kegiatan pengelolaan zakat dengan
                lembaga, instansi, dan mitra terkait.
              </p>
            </div>
          </div>

          <!-- Layanan Umum -->
          <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4 mt-xl-0" data-aos="zoom-in" data-aos-delay="400">
            <div class="icon-box">
              <div class="icon"><i class="bx bx-layer"></i></div>
              <h4><a href="">Layanan Umum</a></h4>
              <p>
                Melayani kebutuhan informasi dan pelayanan lainnya yang berkaitan dengan
                aktivitas dan layanan BAZNAS Kabupaten Cirebon.
              </p>
            </div>
          </div>

        </div>

      </div>
    </section>
    <!-- End Services Section -->


    <!-- ======= Cta Section ======= -->
    <section id="cta" class="cta">
      <div class="container" data-aos="zoom-in">
        <div class="row">
          <div class="col-lg-9 text-center text-lg-start">
            <h3>Berikan Penilaian - Feedback</h3>
            <p>
              Kritik dan Saran dapat disampaikan melalui tombol penilaian disebelah kanan Anda.
              Kritik dan Saran yang diberikan akan dilindungi dan kerahasiaan identitas Anda
              terjaga dengan baik. Berikan penilaian secara bebas tanpa paksaan.
            </p>
          </div>
          <div class="col-lg-3 cta-btn-container text-center">
            <a class="cta-btn align-middle" href="feedback">Beri Nilai</a>
          </div>
        </div>

      </div>
    </section><!-- End Cta Section -->

    <!-- ======= Contact Section ======= -->
<section id="contact" class="contact" style="justify-content: center">
  <div class="container" data-aos="fade-up" style="justify-content: center">

    <div class="section-title">
      <h2>Kontak</h2>
      <p>
        Badan Amil Zakat Nasional Kabupaten Cirebon menyediakan layanan informasi, konsultasi, dan pelayanan zakat, infak,
        dan sedekah bagi masyarakat. Pengunjung dapat memperoleh informasi program, berkonsultasi,
        serta mengajukan permohonan bantuan sesuai dengan ketentuan yang berlaku.
      </p>
    </div>

    <div class="row" style="justify-content: center">
      <div class="col-lg-5 d-flex align-items-stretch">
        <div class="info">

          <div class="address">
            <i class="bi bi-geo-alt"></i>
            <h4>Lokasi</h4>
            <p>
              Jl. Sunan Kalijaga No.2A, Sumber, Kec. Sumber, Kabupaten Cirebon,
              Jawa Barat 45611
            </p>
          </div>

          <div class="email">
            <i class="bi bi-envelope"></i>
            <h4>Email</h4>
            <p>baznaskab.cirebon@baznas.go.id</p>
          </div>

          <div class="phone">
            <i class="bi bi-phone"></i>
            <h4>Telepon</h4>
            <p>0811-2223-136</p>
          </div>

        </div>
      </div>
    </div>

  </div>
</section>
<!-- End Contact Section -->


  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer">

    <div class="container footer-bottom clearfix">
      <div class="copyright">
        &copy; Copyright <strong><span>Baznas Kabupaten Cirebon</span></strong>. All Rights Reserved 2025
      </div>
    </div>
  </footer><!-- End Footer -->

  <div id="preloader"></div>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('template/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('template/assets/js/main.js') }}"></script>

  <!-- Mitra Baznas Slider Init -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof Swiper === 'undefined') {
      console.error('Swiper is not defined.');
      return;
    }

    // Inisialisasi Swiper
    const swiper = new Swiper('.clients-slider', {
      loop: true,
      slidesPerView: 'auto',
      spaceBetween: 100,
      allowTouchMove: false,
      grabCursor: false,
      freeMode: {
        enabled: true,
        momentum: false
      },
      resistance: false,
      resistanceRatio: 0,
      watchSlidesProgress: true,
      centeredSlides: false,
      breakpoints: {
        320: {
          slidesPerView: 2,
          spaceBetween: 40
        },
        480: {
          slidesPerView: 3,
          spaceBetween: 60
        },
        640: {
          slidesPerView: 4,
          spaceBetween: 80
        },
        992: {
          slidesPerView: 6,
          spaceBetween: 100
        }
      }
    });

    // Variabel kontrol animasi
    let isPlaying = true;
    let animationFrameId = null;
    let lastTimestamp = 0;
    const wrapper = document.querySelector('.clients-slider .swiper-wrapper');
    
    // Optimasi: Gunakan transform3d untuk hardware acceleration
    wrapper.style.transform = 'translate3d(0px, 0, 0)';
    wrapper.style.willChange = 'transform';
    wrapper.style.backfaceVisibility = 'hidden';

    // Kecepatan animasi yang lebih lambat dan wajar (pixel per detik)
    // Nilai lebih kecil = lebih lambat, nilai lebih besar = lebih cepat
    function getCurrentSpeed() {
      const width = window.innerWidth;
      // Mengatur kecepatan dalam pixel per detik
      if (width < 480) return 30;  // 30 pixel per detik
      if (width < 640) return 40;  // 40 pixel per detik
      if (width < 992) return 50;  // 50 pixel per detik
      return 60;                   // 60 pixel per detik
    }

    // Hitung total lebar semua slide (untuk reset loop)
    function calculateTotalSlideWidth() {
      let totalWidth = 0;
      const slides = swiper.slides;
      if (!slides || slides.length === 0) return 2000; // Default fallback
      
      // Ambil 6 slide pertama untuk menghitung (asumsi slidesPerView: 6)
      const slidesToCalculate = Math.min(slides.length, 6);
      for (let i = 0; i < slidesToCalculate; i++) {
        if (slides[i]) {
          totalWidth += slides[i].offsetWidth + swiper.params.spaceBetween;
        }
      }
      return totalWidth;
    }

    let currentTranslate = 0;
    let totalSlideWidth = calculateTotalSlideWidth();
    let speed = getCurrentSpeed(); // Pixel per detik

    // Fungsi animasi yang smooth menggunakan requestAnimationFrame
    function animate(timestamp) {
      if (!lastTimestamp) lastTimestamp = timestamp;
      
      const deltaTime = (timestamp - lastTimestamp) / 1000; // Konversi ke detik
      lastTimestamp = timestamp;

      if (isPlaying && deltaTime > 0) {
        // Hitung pergerakan berdasarkan kecepatan (pixel per detik)
        // Pixel per detik * waktu yang berlalu (detik)
        const translateDelta = speed * deltaTime * -1; // Negatif untuk bergerak ke kiri
        
        currentTranslate += translateDelta;
        
        // Reset posisi jika sudah melewati total lebar slide
        // Reset tanpa terlihat oleh user (gunakan offset yang cukup)
        const resetThreshold = totalSlideWidth * 1.5;
        if (Math.abs(currentTranslate) >= resetThreshold) {
          // Reset ke posisi awal tanpa animasi
          currentTranslate = 0;
          // Posisikan ulang wrapper tanpa transisi
          wrapper.style.transition = 'none';
          wrapper.style.transform = `translate3d(${currentTranslate}px, 0, 0)`;
          
          // Force reflow untuk memastikan perubahan diterapkan
          wrapper.offsetHeight;
          
          // Kembalikan transisi setelah reset
          setTimeout(() => {
            wrapper.style.transition = 'transform 0.3s linear';
          }, 50);
        }
        
        // Terapkan transform dengan CSS transition untuk smoothing
        wrapper.style.transform = `translate3d(${currentTranslate}px, 0, 0)`;
      }

      animationFrameId = requestAnimationFrame(animate);
    }

    // Fungsi untuk memulai animasi
    function startAnimation() {
      if (isPlaying && animationFrameId) return;
      
      isPlaying = true;
      lastTimestamp = 0;
      
      // Update dimensi sebelum memulai animasi
      totalSlideWidth = calculateTotalSlideWidth();
      speed = getCurrentSpeed();
      
      // Setup CSS transition
      wrapper.style.transition = 'transform 0.3s linear';
      
      // Hentikan animasi sebelumnya jika ada
      if (animationFrameId) {
        cancelAnimationFrame(animationFrameId);
      }
      
      animationFrameId = requestAnimationFrame(animate);
    }

    // Fungsi untuk menghentikan animasi
    function stopAnimation() {
      isPlaying = false;
      if (animationFrameId) {
        cancelAnimationFrame(animationFrameId);
        animationFrameId = null;
      }
      // Hapus transisi saat berhenti untuk responsivitas hover
      wrapper.style.transition = 'transform 0.1s linear';
    }

    // Setup hover events
    function setupHoverEvents() {
      const sliderContainer = document.querySelector('.clients-slider');
      if (!sliderContainer) return;

      // Gunakan container slider sebagai area hover
      const hoverArea = sliderContainer;
      let hoverTimeout;

      // Event mouseenter - berhenti dengan halus
      hoverArea.addEventListener('mouseenter', function() {
        clearTimeout(hoverTimeout);
        // Tambahkan sedikit delay untuk mencegah flicker
        hoverTimeout = setTimeout(() => {
          isPlaying = false;
          wrapper.style.transition = 'transform 0.5s ease-out';
        }, 50);
      });

      // Event mouseleave - mulai dengan halus
      hoverArea.addEventListener('mouseleave', function() {
        clearTimeout(hoverTimeout);
        hoverTimeout = setTimeout(() => {
          if (!isPlaying) {
            startAnimation();
          }
        }, 100);
      });
    }

    // Handle window resize
    let resizeTimeout;
    window.addEventListener('resize', function() {
      clearTimeout(resizeTimeout);
      resizeTimeout = setTimeout(() => {
        // Update kecepatan dan dimensi
        speed = getCurrentSpeed();
        totalSlideWidth = calculateTotalSlideWidth();
        
        // Restart animasi dengan parameter baru
        if (isPlaying) {
          stopAnimation();
          startAnimation();
        }
      }, 200);
    });

    // Initialize setelah DOM siap
    setTimeout(() => {
      totalSlideWidth = calculateTotalSlideWidth();
      speed = getCurrentSpeed();
      setupHoverEvents();
      startAnimation();
    }, 500);

    // Cleanup
    window.addEventListener('beforeunload', function() {
      stopAnimation();
    });
  });
</script>

<style>
  /* CSS untuk animasi yang lebih smooth */
  .clients-slider {
    overflow: hidden;
  }
  
  .clients-slider .swiper-wrapper {
    transition: transform 0.3s linear;
    will-change: transform;
    backface-visibility: hidden;
  }
  
  /* Optional: Efek saat hover */
  .clients-slider:hover .swiper-wrapper {
    transition: transform 0.5s ease-out !important;
  }
  
  /* Memastikan slide tidak pecah */
  .clients-slider .swiper-slide {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .clients-slider .swiper-slide img {
    max-width: 100%;
    height: auto;
  }
</style>

</body>

</html>