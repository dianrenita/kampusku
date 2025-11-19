<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🚀 Kampusku Digital - Portal Pendidikan Terdepan</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* Reset & Dasar */
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: #f4f7fa;
      color: #333;
      line-height: 1.6;
      scroll-behavior: smooth;
    }

    /* 1. STICKY NAV/MENU BAR */
    .sticky-nav {
      background-color: #1e3a8a; /* Warna biru tua */
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      position: sticky;
      top: 0;
      z-index: 1000; /* Pastikan menu selalu di atas */
      display: flex;
      justify-content: flex-end; /* Posisikan menu ke kanan */
      padding: 10px 50px;
    }
    
    .sticky-nav .menu a {
        background-color: transparent;
        color: white; /* Teks putih di header */
        padding: 8px 18px;
        margin: 0 10px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        transition: background-color 0.3s;
        display: inline-block;
        box-shadow: none; /* Hilangkan bayangan di nav bar */
    }

    .sticky-nav .menu a:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: none;
    }

    /* 2. PENYESUAIAN HERO SECTION */
    .hero {
      background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
      color: white;
      text-align: center;
      padding: 80px 20px 180px; /* Kurangi padding atas karena ada sticky nav */
      position: relative;
      overflow: hidden;
    }
    
    .hero h1 {
      font-size: 4.5rem;
      font-weight: 900;
    }

    .hero p {
      font-size: 1.5rem;
      font-weight: 300;
      margin-bottom: 2rem;
    }

    /* Tombol Utama di Hero Section */
    .hero-btn {
        background-color: #ffc107; /* Warna Aksen Kuning/Emas */
        color: #1e3a8a;
        padding: 14px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        display: inline-block;
        font-size: 1.1rem;
    }
    .hero-btn:hover {
        background-color: #e0a800;
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }


    /* Wave Background (Efek Visual) */
    .wave {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      overflow: hidden;
      line-height: 0;
    }

    .wave svg {
      position: relative;
      display: block;
      width: calc(100% + 1.3px);
      height: 150px;
    }

    .wave .shape-fill {
      fill: #f4f7fa; /* Warna harus sesuai dengan warna body */
    }

    /* Section Konten */
    section {
      padding: 80px 20px;
      text-align: center;
      max-width: 1200px;
      margin: 0 auto;
      opacity: 0; 
      transform: translateY(50px);
      transition: opacity 1s ease-out, transform 1s ease-out;
      /* Tambahkan margin atas untuk mencegah konten tertutup sticky nav */
      scroll-margin-top: 70px; 
    }
    
    section.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .section-title {
      font-size: 2.8rem;
      color: #1e3a8a;
      margin-bottom: 10px;
      font-weight: 800;
    }

    .section-subtitle {
        color: #6b7280;
        margin-bottom: 50px;
        font-size: 1.1rem;
    }
    
    .feature-grid {
        display: flex;
        justify-content: space-around;
        gap: 30px;
        margin-top: 40px;
        flex-wrap: wrap; 
    }
    
    .feature-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        flex: 1;
        min-width: 280px; 
        text-align: center;
        border-top: 5px solid #3b82f6;
        transition: transform 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-8px);
    }
    
    .feature-card i {
        font-size: 3rem;
        color: #3b82f6;
        margin-bottom: 15px;
    }

    /* Footer */
    footer {
      background: #1f2937;
      color: #9ca3af;
      text-align: center;
      padding: 40px 20px;
      font-size: 0.9rem;
      border-top: 5px solid #ffc107;
    }

    /* Responsif */
    @media (max-width: 768px) {
      .sticky-nav {
        padding: 10px 20px;
        justify-content: center; /* Rata tengah menu di mobile */
      }
      .sticky-nav .menu a {
        padding: 8px 10px;
        margin: 0 5px;
        font-size: 0.9rem;
      }
      .hero h1 { font-size: 3rem; }
      .hero p { font-size: 1.2rem; }
      .feature-grid { flex-direction: column; align-items: center; } 
    }
  </style>
</head>
<body>
  
  <div class="sticky-nav">
    <div class="menu">
      <a href="login.php"><i class="fas fa-sign-in-alt"></i> Masuk Sistem</a>
      <a href="#tentang"><i class="fas fa-cubes"></i> Fitur Utama</a> 
    </div>
  </div>

  <div class="hero">
    <h1>KAMPUSKU DIGITAL</h1>
    <p>Sistem Informasi Akademik Terpadu. Akses Cepat, Data Akurat.</p>
    
    <div class="wave">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M985.66,92.83C906.67,72,823.77,33.53,710.23,1.33C601.54-27.17,504.05,24.3,445.66,69.54C395.45,107.4,331.7,131.78,251.52,119.52C172.37,107.41,83.18,97.73,0,105.77V120H1200V45.22C1165.8,24.21,1130.63,20.17,1095.5,14.07C1059.34,7.84,1022.46,16.27,985.66,92.83Z" class="shape-fill"></path>
        </svg>
    </div>
  </div>

  
<section id="tentang"> 
    <h2 class="section-title">Mengapa Memilih Kampusku?</h2>
    <p class="section-subtitle">Kami menyediakan platform akademik yang dirancang untuk efisiensi dan transparansi.</p>
    
    <div class="feature-grid">
        <div class="feature-card">
            <i class="fas fa-shield-alt"></i>
            <h3>Keamanan Data</h3>
            <p>Sistem login multi-user yang aman (Admin, Dosen, Mahasiswa) dengan perlindungan sesi yang kuat.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-tasks"></i>
            <h3>Manajemen Terpadu</h3>
            <p>Kelola KRS, KHS, Jadwal Kuliah, dan input nilai dalam satu portal yang terintegrasi.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-mobile-alt"></i>
            <h3>Responsif & Modern</h3>
            <p>Akses portal dengan nyaman dari perangkat apa pun, baik desktop maupun ponsel.</p>
        </div>
    </div>
  </section>
  
  
<section id="peran-fitur"> 
    <h2 class="section-title">Akses Cepat Sesuai Peran Anda</h2>
    <p class="section-subtitle">Setiap pengguna mendapatkan dashboard dan fitur yang spesifik dan relevan.</p>
    
    <div class="feature-grid">
        <div class="feature-card" style="border-top-color: #28a745;">
            <i class="fas fa-user-shield" style="color: #28a745;"></i>
            <h3>Admin</h3>
            <p>Kontrol penuh atas data master: pendaftaran, mata kuliah, dan pengumuman sistem.</p>
        </div>
        <div class="feature-card" style="border-top-color: #007bff;">
            <i class="fas fa-graduation-cap" style="color: #007bff;"></i>
            <h3>Mahasiswa</h3>
            <p>Cek nilai (KHS), atur rencana studi (KRS), dan lihat status pembayaran biaya kuliah.</p>
        </div>
        <div class="feature-card" style="border-top-color: #dc3545;">
            <i class="fas fa-chalkboard-teacher" style="color: #dc3545;"></i>
            <h3>Dosen</h3>
            <p>Input dan edit nilai, kelola daftar mahasiswa bimbingan, dan lihat jadwal mengajar.</p>
        </div>
    </div>
  </section>

  <footer>
    &copy; <?php echo date("Y"); ?> Kampusku Digital | Inovasi untuk Pendidikan Lebih Baik.
  </footer>

  <script>
    // Script untuk Animasi saat Scroll (reveal sections)
    document.addEventListener("DOMContentLoaded", function() {
      const sections = document.querySelectorAll('section');
      
      const checkVisibility = () => {
        const windowHeight = window.innerHeight;
        sections.forEach(section => {
          const rect = section.getBoundingClientRect();
          if (rect.top < windowHeight * 0.8) {
            section.classList.add('visible');
          }
        });
      };
      
      window.addEventListener('scroll', checkVisibility);
      checkVisibility();
    });
  </script>

</body>
</html>