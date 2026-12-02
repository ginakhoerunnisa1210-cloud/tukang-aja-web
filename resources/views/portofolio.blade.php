<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&amp;family=Inter:wght@400;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={"darkMode":"class","theme":{"extend":{"colors":{"surface-variant":"#d3e4fe","on-tertiary-fixed-variant":"#3c475a","inverse-surface":"#213145","primary":"#000000","secondary-container":"#fd651e","surface-bright":"#f8f9ff","error-container":"#ffdad6","on-background":"#0b1c30","surface-container-low":"#eff4ff","tertiary-fixed-dim":"#bcc7de","surface-container-high":"#dce9ff","inverse-on-surface":"#eaf1ff","on-secondary-fixed-variant":"#7f2b00","primary-fixed-dim":"#bbc7db","surface-container":"#e5eeff","on-secondary-container":"#571a00","surface-dim":"#cbdbf5","on-surface-variant":"#44474c","on-error-container":"#93000a","on-surface":"#0b1c30","on-tertiary":"#ffffff","tertiary-fixed":"#d8e3fb","secondary-fixed":"#ffdbce","on-secondary-fixed":"#370e00","on-primary-fixed":"#101c2a","secondary-fixed-dim":"#ffb599","outline":"#75777c","secondary":"#a73a00","surface":"#f8f9ff","surface-container-lowest":"#ffffff","outline-variant":"#c5c6cc","on-secondary":"#ffffff","primary-container":"#101c2a","error":"#ba1a1a","inverse-primary":"#bbc7db","surface-tint":"#535f70","on-primary":"#ffffff","surface-container-highest":"#d3e4fe","on-primary-fixed-variant":"#3c4857","on-error":"#ffffff","tertiary-container":"#111c2d","tertiary":"#000000","on-tertiary-container":"#79849a","background":"#f8f9ff","on-tertiary-fixed":"#111c2d","primary-fixed":"#d7e3f7","on-primary-container":"#798596"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"margin-md":"2rem","gutter":"1.5rem","space-xs":"0.25rem","space-md":"1rem","gutter-lg":"2rem","margin":"1.5rem","space-sm":"0.5rem","margin-sm":"1rem","gutter-sm":"1rem","space-lg":"1.5rem","space-2xl":"4rem","space-xl":"2.5rem","margin-lg":"4rem"},"fontFamily":{"headline-sm":["Manrope"],"body-sm":["Inter"],"label-md":["Inter"],"headline-lg-mobile":["Manrope"],"display-lg-mobile":["Manrope"],"body-md":["Inter"],"label-sm":["Inter"],"headline-xl-mobile":["Manrope"],"headline-md":["Manrope"],"display-lg":["Manrope"],"body-xl":["Inter"],"headline-lg":["Manrope"],"label-lg":["Inter"],"headline-xl":["Manrope"],"body-lg":["Inter"]},"fontSize":{"headline-sm":["20px",{"lineHeight":"28px","letterSpacing":"0em","fontWeight":"600"}],"body-sm":["12px",{"lineHeight":"16px","letterSpacing":"0.01em","fontWeight":"400"}],"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.02em","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","letterSpacing":"-0.01em","fontWeight":"700"}],"display-lg-mobile":["36px",{"lineHeight":"44px","letterSpacing":"-0.02em","fontWeight":"800"}],"body-md":["14px",{"lineHeight":"20px","letterSpacing":"0em","fontWeight":"400"}],"label-sm":["11px",{"lineHeight":"14px","letterSpacing":"0.04em","fontWeight":"700"}],"headline-xl-mobile":["28px",{"lineHeight":"36px","letterSpacing":"-0.01em","fontWeight":"700"}],"headline-md":["24px",{"lineHeight":"32px","letterSpacing":"-0.01em","fontWeight":"600"}],"display-lg":["56px",{"lineHeight":"64px","letterSpacing":"-0.03em","fontWeight":"800"}],"body-xl":["18px",{"lineHeight":"28px","letterSpacing":"-0.01em","fontWeight":"400"}],"headline-lg":["32px",{"lineHeight":"40px","letterSpacing":"-0.02em","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","letterSpacing":"0.01em","fontWeight":"600"}],"headline-xl":["40px",{"lineHeight":"48px","letterSpacing":"-0.02em","fontWeight":"700"}],"body-lg":["16px",{"lineHeight":"24px","letterSpacing":"0em","fontWeight":"400"}]}}}}</script></head><body class="bg-surface font-body-md text-on-surface antialiased"><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/90 backdrop-blur-md border-b border-outline-variant/30 shadow-[0_1px_8px_rgba(15,27,41,0.04)]">
  <!-- Main header bar -->
  <div class="h-20 max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg flex items-center justify-between gap-space-lg">
    <!-- Logo -->
    <a href="{{ route('home') }}" class="flex items-center gap-space-md" aria-label="TUKANG AJA – Beranda">
      <img alt="TUKANG AJA Wordmark Logo" class="h-8 w-auto object-contain" src="{{ asset('images/logo.JPEG') }}" onerror="this.style.visibility='hidden'"/>
      <span class="hidden sm:inline-block font-headline-sm text-headline-sm text-on-surface tracking-tight border-l border-outline-variant/40 pl-space-md py-1">TUKANG AJA</span>
    </a>

    <!-- Desktop nav (unchanged) -->
    <nav class="hidden md:flex items-center gap-space-xl" aria-label="Navigasi utama">
      <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}">Beranda</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="tentang-kami" href="{{ route('tentang-kami') }}">Tentang Kami</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">Layanan</a><a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="portofolio" href="{{ route('portofolio') }}" aria-current="page">Portofolio</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">Kontak</a>
    </nav>

    <!-- Right side: CTA + avatar + hamburger -->
    <div class="flex items-center gap-space-md">
      <!-- CTA button: hidden on very small screens to save space -->
      <a class="hidden sm:inline-flex items-center justify-center h-12 px-6 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-label-lg text-label-lg shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#EA580C]/40" data-path="konsultasi-sekarang" href="{{ route('kontak') }}">Konsultasi Sekarang</a>
      <!-- Avatar -->
      <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
      </div>
      <!-- Hamburger button: mobile only -->
      <button
        id="hamburger-btn"
        class="flex md:hidden items-center justify-center w-10 h-10 rounded-lg text-on-surface hover:bg-surface-container transition-colors focus:outline-none focus:ring-2 focus:ring-outline-variant"
        aria-label="Buka menu navigasi"
        aria-expanded="false"
        aria-controls="mobile-nav"
        onclick="toggleMobileMenu()"
      >
        <!-- Hamburger icon (3 lines) -->
        <span id="hamburger-icon" class="material-symbols-outlined text-[24px]">menu</span>
      </button>
    </div>
  </div>

  <!-- Mobile nav panel -->
  <div
    id="mobile-nav"
    class="md:hidden hidden bg-surface-container-lowest border-t border-outline-variant/30 shadow-lg"
    aria-label="Navigasi mobile"
  >
    <div class="max-w-[1280px] mx-auto px-margin-sm py-space-md flex flex-col gap-1">
      
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-on-surface hover:bg-surface-container rounded-lg transition-colors" href="{{ route('home') }}" onclick="closeMobileMenu()">Beranda</a>
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-on-surface hover:bg-surface-container rounded-lg transition-colors" href="{{ route('tentang-kami') }}" onclick="closeMobileMenu()">Tentang Kami</a>
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-on-surface hover:bg-surface-container rounded-lg transition-colors" href="{{ route('layanan') }}" onclick="closeMobileMenu()">Layanan</a>
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-secondary font-bold bg-surface-container rounded-lg" href="{{ route('portofolio') }}" aria-current="page" onclick="closeMobileMenu()">Portofolio</a>
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-on-surface hover:bg-surface-container rounded-lg transition-colors" href="{{ route('kontak') }}" onclick="closeMobileMenu()">Kontak</a>
      <!-- CTA button inside mobile menu -->
      <div class="pt-space-sm border-t border-outline-variant/20 mt-space-sm">
        <a class="flex items-center justify-center gap-space-sm h-12 px-6 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-label-lg text-label-lg shadow-sm transition-all w-full" href="{{ route('kontak') }}" onclick="closeMobileMenu()">
          <span class="material-symbols-outlined text-[18px]">forum</span>
          Konsultasi Sekarang
        </a>
      </div>
    </div>
  </div>
</header>

<script>
  function toggleMobileMenu() {
    var nav  = document.getElementById('mobile-nav');
    var btn  = document.getElementById('hamburger-btn');
    var icon = document.getElementById('hamburger-icon');
    var isOpen = !nav.classList.contains('hidden');
    if (isOpen) {
      nav.classList.add('hidden');
      btn.setAttribute('aria-expanded', 'false');
      icon.textContent = 'menu';
    } else {
      nav.classList.remove('hidden');
      btn.setAttribute('aria-expanded', 'true');
      icon.textContent = 'close';
    }
  }
  function closeMobileMenu() {
    var nav  = document.getElementById('mobile-nav');
    var btn  = document.getElementById('hamburger-btn');
    var icon = document.getElementById('hamburger-icon');
    nav.classList.add('hidden');
    btn.setAttribute('aria-expanded', 'false');
    icon.textContent = 'menu';
  }
  // Close menu when clicking outside
  document.addEventListener('click', function(e) {
    var nav = document.getElementById('mobile-nav');
    var btn = document.getElementById('hamburger-btn');
    if (!nav.classList.contains('hidden') && !nav.contains(e.target) && !btn.contains(e.target)) {
      closeMobileMenu();
    }
  });
</script><main class="w-full pt-20 bg-surface min-h-[calc(100vh-80px)]"><div class="flex flex-col w-full">
<!-- Top Blueprint Background Accents -->
<div class="relative w-full overflow-hidden bg-surface pb-space-2xl">
<div class="absolute inset-0 pointer-events-none opacity-40 bg-[radial-gradient(#101c2a_1px,transparent_1px)] [background-size:24px_24px]"></div>
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg pt-space-xl relative z-10">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant mb-space-lg">
<a class="font-body-sm text-body-sm hover:text-on-surface transition-colors flex items-center gap-1" href="{{ route('home') }}"><span class="material-symbols-outlined text-[16px]">home</span> Beranda</a>
<span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
<span aria-current="page" class="font-body-sm text-body-sm text-secondary font-semibold">Portofolio</span>
</nav>
<!-- Header Intro Block -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg mb-space-xl">
<div class="max-w-3xl">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed mb-space-md">
<span class="material-symbols-outlined text-[16px]">architecture</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider">Galeri Portofolio &amp; Inspirasi Konstruksi</span>
</div>
<h1 class="font-display-lg text-display-lg text-primary tracking-tight mb-space-sm">
            Portofolio <span class="text-secondary">Pekerjaan</span>
</h1>
<p class="font-headline-sm text-headline-sm text-on-surface-variant font-normal mb-space-sm">
            Lihat berbagai inspirasi pembangunan dan renovasi bangunan terstandardisasi.
          </p>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed max-w-2xl">
            Rangkuman portofolio mewakili disiplin arsitektural, transparansi kalkulasi struktur, serta presisi ketukangan tim TUKANG AJA dalam merealisasikan hunian privat dan fasilitas komersial berdaya tahan tinggi.
          </p>
</div>
<!-- Structural Assurance Pill -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md shrink-0 lg:max-w-xs">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center shrink-0 text-secondary">
<span class="material-symbols-outlined text-[28px]">verified_user</span>
</div>
<div>
<div class="font-label-lg text-label-lg text-on-surface">Standardisasi K3 &amp; SNI</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Garansi Pemeliharaan 90 Hari Pasca Serah Terima</div>
</div>
</div>
</div>
<!-- Prominent Technical Disclaimer Banner -->
<div class="bg-surface-container-low rounded-xl p-space-md lg:p-space-lg mb-space-2xl flex items-start gap-space-md shadow-sm">
<div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center shrink-0 text-on-secondary-fixed mt-0.5">
<span class="material-symbols-outlined text-[22px]">info</span>
</div>
<div class="flex-1">
<div class="flex items-center gap-space-xs mb-1">
<span class="font-label-lg text-label-lg text-primary font-bold">Catatan Dokumentasi Representatif</span>
<span class="text-secondary font-label-sm text-label-sm font-semibold">[Arsip &amp; Ilustrasi Spesifikasi]</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Dokumentasi proyek di bawah ini merupakan representasi visual arsitektural untuk memberikan ilustrasi mutu eksekusi, kerapian finishing, dan metode konstruksi TUKANG AJA. Spesifikasi teknis, rancangan anggaran biaya (RAB), dan durasi pengerjaan aktual sepenuhnya disesuaikan dengan kontur lahan serta preferensi material proyek riil Anda.
          </p>
</div>
</div>
<!-- Spotlight Hero Project -->
<section aria-label="Proyek Pilihan Utama" class="mb-space-2xl">
<div class="flex items-center justify-between mb-space-md">
<div class="flex items-center gap-2">
<span class="w-2.5 h-6 bg-secondary rounded-full"></span>
<h2 class="font-headline-md text-headline-md text-primary">Sorotan Proyek Unggulan</h2>
</div>
<span class="font-label-md text-label-md text-on-surface-variant hidden sm:inline-block">ID Proyek: #TA-EXP-2024-09</span>
</div>
<div class="bg-surface-container-lowest rounded-xl shadow-md overflow-hidden grid grid-cols-1 lg:grid-cols-12">
<!-- Spotlight Media (Left) -->
<div class="lg:col-span-7 relative min-h-[380px] lg:min-h-[480px] overflow-hidden group">
<div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105" data-alt="A modern tropical two-storey minimalist concrete and warm teak timber facade house under crisp sunny daylight, featuring geometric clean cantilever balconies, lush landscaped exterior greenery, architectural perimeter lighting, sharp contemporary finish, deep navy steel trims, photo captured in high resolution editorial architectural style." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA6NY7MiXcwG6eRZjdYFYi2Lv3G6ZNyOkfzPkrin7zZcmMwqlRjD__aOEbk23kOSRwEc-0lAAYYS6stTenZpxOlxQrWeS-GjfzZpWqc_H4ZQUpsjdLSqqmkPI-sOHE3uTpJu-kZCG0fYCOhJckrp1HsP8W46rpeTTggyFolzxKan1-D_seaOaNFMmqtNo3gURSpw4d5YUkIZSfuSrtWY1qUTQc-oh7Y8M0-JK0H--Nn')"></div>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container/80 via-transparent to-transparent"></div>
<!-- Badges Overlay -->
<div class="absolute top-space-md left-space-md flex flex-wrap gap-2">
<span class="px-3 py-1 rounded-md bg-secondary text-on-secondary font-label-sm text-label-sm uppercase tracking-wider shadow-sm">
                Pembangunan Baru
              </span>
<span class="px-3 py-1 rounded-md bg-primary-container/90 text-on-primary font-label-sm text-label-sm flex items-center gap-1 backdrop-blur-sm">
<span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Selesai 100% [Serah Terima]
              </span>
</div>
<!-- Mobile Quick Spec Overlay -->
<div class="absolute bottom-space-md left-space-md right-space-md text-on-primary">
<div class="font-label-sm text-label-sm uppercase tracking-wider text-surface-variant mb-1">Struktur Beton Bertulang SNI</div>
<div class="font-headline-md text-headline-md text-on-primary font-bold">Hunian Minimalis Tropis 2 Lantai</div>
<div class="flex items-center gap-2 text-surface-container font-body-sm text-body-sm mt-1">
<span class="material-symbols-outlined text-[16px]">location_on</span>
<span>Kawasan Residensial Premium [Jabodetabek - Placeholder]</span>
</div>
</div>
</div>
<!-- Spotlight Specs Breakdown (Right) -->
<div class="lg:col-span-5 p-space-lg lg:p-space-xl flex flex-col justify-between bg-surface-container-lowest">
<div>
<div class="flex items-center justify-between pb-space-sm mb-space-md">
<span class="font-label-sm text-label-sm uppercase text-secondary font-bold tracking-wider">Spesifikasi Arsitektural</span>
<span class="font-label-md text-label-md px-2 py-0.5 rounded bg-surface-container text-on-surface">Kategori: Residential A+</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary mb-space-sm">
                Integrasi Fasad Tropis &amp; Efisiensi Tata Ruang
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-lg leading-relaxed">
                Pengerjaan total dari tanah matang mencakup rekayasa pondasi cakar ayam bertulang, dinding hebel diaci rata ekspos sebagian, sistem drainase air hujan tersamar, atap dak beton waterproof, serta fasad kisi-kisi tahan cuaca.
              </p>
<!-- Technical Metric Tiles -->
<div class="grid grid-cols-3 gap-2 mb-space-lg">
<div class="bg-surface-container-low p-space-sm rounded-lg text-center">
<div class="font-label-sm text-label-sm text-on-surface-variant uppercase">Luas Bangun</div>
<div class="font-headline-sm text-headline-sm text-primary font-bold">± 220 m²</div>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg text-center">
<div class="font-label-sm text-label-sm text-on-surface-variant uppercase">Waktu Kerja</div>
<div class="font-headline-sm text-headline-sm text-primary font-bold">± 6 Bulan</div>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg text-center">
<div class="font-label-sm text-label-sm text-on-surface-variant uppercase">Masa Retensi</div>
<div class="font-headline-sm text-headline-sm text-secondary font-bold">90 Hari</div>
</div>
</div>
<!-- Scope Highlights -->
<div class="space-y-2 mb-space-xl">
<div class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface">
<span class="material-symbols-outlined text-secondary text-[18px]">check_circle</span>
<span>Pondasi Telapak Cakar Ayam &amp; Struktur Beton Mutu K-250</span>
</div>
<div class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface">
<span class="material-symbols-outlined text-secondary text-[18px]">check_circle</span>
<span>Instalasi Elektrikal Kabel SNI 3 Core &amp; Plumbing Pipa AW</span>
</div>
<div class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface">
<span class="material-symbols-outlined text-secondary text-[18px]">check_circle</span>
<span>Finishing Granit Homogeneous Tile 60x60 &amp; Kusen Aluminium 4"</span>
</div>
</div>
</div>
<!-- Actions -->
<div class="flex flex-col sm:flex-row gap-space-sm pt-space-md">
<button class="flex-1 h-12 rounded-lg bg-secondary hover:bg-on-secondary-fixed-variant text-on-secondary font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2 transition-all" onclick="openProjectModal('spotlight')">
<span class="material-symbols-outlined text-[18px]">visibility</span>
<span>Lihat Detail Spesifikasi</span>
</button>
<a class="h-12 px-5 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-inverse-surface flex items-center justify-center gap-2 transition-all" href="{{ route('kontak') }}">
<span class="material-symbols-outlined text-[18px]">forum</span>
<span>RAB Serupa</span>
</a>
</div>
</div>
</div>
</section>
<!-- Category Filter & Counter Bar -->
<section aria-label="Navigasi Kategori Proyek" class="mb-space-xl">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md pb-space-sm">
<!-- Filter Buttons -->
<div class="flex items-center flex-wrap gap-2" id="portfolioFilterContainer">
<button class="filter-btn active-filter px-4 h-10 rounded-lg font-label-md text-label-md flex items-center gap-2 bg-primary-container text-on-primary transition-all shadow-sm" onclick="filterPortfolio('all', this)">
<span>Semua Proyek</span>
<span class="px-1.5 py-0.5 rounded-full text-[11px] bg-secondary text-white font-bold">7</span>
</button>
<button class="filter-btn px-4 h-10 rounded-lg font-label-md text-label-md flex items-center gap-2 bg-surface-container-lowest text-on-surface hover:bg-surface-container transition-all shadow-sm" onclick="filterPortfolio('pembangunan', this)">
<span>Pembangunan</span>
<span class="px-1.5 py-0.5 rounded-full text-[11px] bg-surface-container text-on-surface-variant font-bold">2</span>
</button>
<button class="filter-btn px-4 h-10 rounded-lg font-label-md text-label-md flex items-center gap-2 bg-surface-container-lowest text-on-surface hover:bg-surface-container transition-all shadow-sm" onclick="filterPortfolio('renovasi', this)">
<span>Renovasi</span>
<span class="px-1.5 py-0.5 rounded-full text-[11px] bg-surface-container text-on-surface-variant font-bold">2</span>
</button>
<button class="filter-btn px-4 h-10 rounded-lg font-label-md text-label-md flex items-center gap-2 bg-surface-container-lowest text-on-surface hover:bg-surface-container transition-all shadow-sm" onclick="filterPortfolio('interior', this)">
<span>Interior</span>
<span class="px-1.5 py-0.5 rounded-full text-[11px] bg-surface-container text-on-surface-variant font-bold">2</span>
</button>
<button class="filter-btn px-4 h-10 rounded-lg font-label-md text-label-md flex items-center gap-2 bg-surface-container-lowest text-on-surface hover:bg-surface-container transition-all shadow-sm" onclick="filterPortfolio('finishing', this)">
<span>Finishing</span>
<span class="px-1.5 py-0.5 rounded-full text-[11px] bg-surface-container text-on-surface-variant font-bold">1</span>
</button>
</div>
<!-- Counter and Status indicator -->
<div class="flex items-center gap-space-sm text-on-surface-variant font-body-sm text-body-sm self-end md:self-auto">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
<span id="projectCountDisplay">Menampilkan 7 Proyek Inspirasi Representatif</span>
</div>
</div>
</section>
<!-- Curated Projects Gallery Grid -->
<section aria-label="Daftar Kartu Proyek" class="mb-space-2xl">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg" id="portfolioGrid">
<!-- Card 1: Renovasi Fasad -->
<article class="project-card bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group" data-category="renovasi">
<div class="relative aspect-[16/10] overflow-hidden bg-surface-container">
<div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="Modern renovated townhouse facade with contemporary charcoal louvers, white smooth stucco walls, concrete canopy garage carport, warm recessed downlights, and clean perimeter planting under evening twilight lighting in architectural photography style." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAPJV5ky1biPJRknSOPMXFpCu7v7N8KFBrszjqKTP5p5ZqSUKfRqhQ4_4RktbQTgQGotqqQH19eoLFn_09Ip82cw_uQKII8YxRzLL4GM2o-_rfUD9XTfgU5CnPBZqxaOiC5H-9R0Daj77UWLZcT9Dfsr0sCqLVhHy9yZPSHPQQg9L0uP8f9_hbg7uWuywUMqOh5Xu9Ax9Tvrv4RV0u3dS1R0Sq4otRX0L-6WlnuncXc')"></div>
<div class="absolute top-3 left-3 flex gap-2">
<span class="px-2.5 py-1 rounded bg-secondary text-white font-label-sm text-label-sm uppercase">Renovasi</span>
</div>
<div class="absolute bottom-3 right-3 px-2 py-0.5 rounded bg-primary-container/80 text-white font-label-sm text-label-sm backdrop-blur-sm">
                Selesai
              </div>
</div>
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-1">
<span class="material-symbols-outlined text-[15px] text-secondary">location_on</span>
<span>Jakarta Selatan [Placeholder]</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2 group-hover:text-secondary transition-colors">
                  Renovasi Fasad &amp; Perluasan Cluster
                </h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-space-md">
                  Peningkatan ketinggian plafon ruang tamu, perkuatan balok gantung, pembongkaran dinding sekat lama, serta pemasangan kisi aluminium modern.
                </p>
<div class="grid grid-cols-2 gap-2 bg-surface-container-low p-space-sm rounded-lg mb-space-md text-on-surface">
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Luas Renovasi</span>
<span class="font-semibold">± 145 m²</span>
</div>
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Durasi Realisasi</span>
<span class="font-semibold">65 Hari Kalender</span>
</div>
</div>
</div>
<button class="w-full h-11 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-lg text-label-lg flex items-center justify-center gap-2 transition-all" onclick="openProjectModal('card-1')">
<span>Rincian &amp; Foto Proyek</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 2: Interior Open Space -->
<article class="project-card bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group" data-category="interior">
<div class="relative aspect-[16/10] overflow-hidden bg-surface-container">
<div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="Scandinavian and minimalist interior open-concept living area and kitchen set, featuring oak cabinetry, quartz island countertop, subtle LED strip lighting under shelves, beige cozy sofa, and pristine microcement floor, warm indoor daylight setting." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAfigB5QENt5YYvL13c6S7KRp0aoJjZ_KXEHyrNwvdQLkrwsNwOYqFsqQNPchF0o3B1q-eE4Y5U4-LQD7vElRSAtPFtNq6Yyho2CHZ8DEPHNxZ1BBgMJAcP_3oc_Mp89-MgSo6dN8LJ-eMPXgi78Wggz_APjeUW62Myri2PqRv4iaf39ZTNPjxehK4Ba3qe5chKLCu2pwWGhxfk9mikT4CVHxtHfvCUEGtyIJ8pi6Ph')"></div>
<div class="absolute top-3 left-3 flex gap-2">
<span class="px-2.5 py-1 rounded bg-primary-container text-white font-label-sm text-label-sm uppercase">Interior</span>
</div>
<div class="absolute bottom-3 right-3 px-2 py-0.5 rounded bg-primary-container/80 text-white font-label-sm text-label-sm backdrop-blur-sm">
                Selesai
              </div>
</div>
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-1">
<span class="material-symbols-outlined text-[15px] text-secondary">location_on</span>
<span>Tangerang Kota [Placeholder]</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2 group-hover:text-secondary transition-colors">
                  Open-Space Living &amp; Kitchen Set
                </h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-space-md">
                  Custom kitchen set HPL anti rayap, drop ceiling akustik dengan pencahayaan warm white, dan partisi semi-transparan kisi kayu solid.
                </p>
<div class="grid grid-cols-2 gap-2 bg-surface-container-low p-space-sm rounded-lg mb-space-md text-on-surface">
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Area Garap</span>
<span class="font-semibold">± 55 m²</span>
</div>
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Durasi Realisasi</span>
<span class="font-semibold">28 Hari Kerja</span>
</div>
</div>
</div>
<button class="w-full h-11 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-lg text-label-lg flex items-center justify-center gap-2 transition-all" onclick="openProjectModal('card-2')">
<span>Rincian &amp; Foto Proyek</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 3: Pembangunan Komersial Ruko -->
<article class="project-card bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group" data-category="pembangunan">
<div class="relative aspect-[16/10] overflow-hidden bg-surface-container">
<div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="Modern architectural commercial shop-house shophouse building with glass curtain wall facade, industrial charcoal steel frames, ground floor paved customer parking, professional signage band, bright daylight architectural visualization." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC77QtVzckT5aCg6-TgZcBrRp4cAiNJmTA_GgjvsLlaEBKCP8LPjQbzbj96KG2QozKAKHFzyutIwYpcxzP3gVQ67upLCSnj8GypTgDi8p9qYA18r8YCQ4U3CIt3du40Xqp2fWreQZP5nZGR1dgN1XDttMOoSBXag8awn10OHOrpPYM2UkE_gozpue-rPFLMCHswFqM2eRPMoS4TN-f8HUBpwVzXa0Q5ojFIlS-53OEO')"></div>
<div class="absolute top-3 left-3 flex gap-2">
<span class="px-2.5 py-1 rounded bg-secondary text-white font-label-sm text-label-sm uppercase">Pembangunan</span>
</div>
<div class="absolute bottom-3 right-3 px-2 py-0.5 rounded bg-primary-container/80 text-white font-label-sm text-label-sm backdrop-blur-sm">
                Selesai
              </div>
</div>
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-1">
<span class="material-symbols-outlined text-[15px] text-secondary">location_on</span>
<span>Bekasi Barat [Placeholder]</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2 group-hover:text-secondary transition-colors">
                  Pembangunan Ruko 3 Lantai
                </h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-space-md">
                  Pembangunan unit komersial fondasi tiang pancang mini pile, curtain wall kaca stopsol, dan lantai beban tinggi untuk pergudangan ringan.
                </p>
<div class="grid grid-cols-2 gap-2 bg-surface-container-low p-space-sm rounded-lg mb-space-md text-on-surface">
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Luas Bangun</span>
<span class="font-semibold">± 310 m²</span>
</div>
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Durasi Realisasi</span>
<span class="font-semibold">7 Bulan</span>
</div>
</div>
</div>
<button class="w-full h-11 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-lg text-label-lg flex items-center justify-center gap-2 transition-all" onclick="openProjectModal('card-3')">
<span>Rincian &amp; Foto Proyek</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 4: Finishing & Weatherproof -->
<article class="project-card bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group" data-category="finishing">
<div class="relative aspect-[16/10] overflow-hidden bg-surface-container">
<div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="High precision exterior wall painting finishing on residential villa, pristine smooth matte exterior paint texture in neutral bone white and warm slate gray, crisp clean roof gutter waterproofing alignment, afternoon clear sunny sky." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDxQoSC9QNYEgJ9SPTRZC7c1humM9C_If0kJPHwiwWNsPYG7mspWh3YdVMIgg7DPUfaiM1AgA8QblLNFCAp90Md65g2IQSY0CRfDn-BIfUxQkhf4NqM78xPshWn4VWN8PWUvxMTOf7j0sQU712zHqqg3h5Ioy58Ud0RnPF-T5GqgpB8OOg9cw3eRVzx5u7janBLXOucTCqQgw2xrhog-vY_Zo2A2LAUA4ubb2hlokIW')"></div>
<div class="absolute top-3 left-3 flex gap-2">
<span class="px-2.5 py-1 rounded bg-on-tertiary-fixed-variant text-white font-label-sm text-label-sm uppercase">Finishing</span>
</div>
<div class="absolute bottom-3 right-3 px-2 py-0.5 rounded bg-primary-container/80 text-white font-label-sm text-label-sm backdrop-blur-sm">
                Selesai
              </div>
</div>
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-1">
<span class="material-symbols-outlined text-[15px] text-secondary">location_on</span>
<span>Depok [Placeholder]</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2 group-hover:text-secondary transition-colors">
                  Repainting &amp; Dak Waterproofing
                </h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-space-md">
                  Perbaikan retak rambut dinding eksterior, aplikasi cat elastomeric anti bocor 3 lapis, dan pelapisan membran polyurethane dak jemur.
                </p>
<div class="grid grid-cols-2 gap-2 bg-surface-container-low p-space-sm rounded-lg mb-space-md text-on-surface">
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Luas Bidang</span>
<span class="font-semibold">± 420 m²</span>
</div>
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Durasi Realisasi</span>
<span class="font-semibold">18 Hari Kalender</span>
</div>
</div>
</div>
<button class="w-full h-11 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-lg text-label-lg flex items-center justify-center gap-2 transition-all" onclick="openProjectModal('card-4')">
<span>Rincian &amp; Foto Proyek</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 5: Remodeling Kamar Mandi -->
<article class="project-card bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group" data-category="renovasi">
<div class="relative aspect-[16/10] overflow-hidden bg-surface-container">
<div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="Luxury bathroom renovation with terrazzo tiles, freestanding soaking bathtub, matte black thermostatic rain shower fixtures, custom back-lit fluted glass vanity mirror, seamless waterproofing floor transition, soft ambient spa spa-like illumination." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD7PdXLRNqb4AdmxrysD7TAySkMOSU60knma_p3N_zcYF3H92piI6Ij85QVBeks99lLUoDu6ZMCiwuJUtfW2E_zkvBC9DmfD7ac9462DHcji8ujTRP_PNARsXn4jiOQTfTj_iAbhFB0FGbjLpbhuQ7ALCJ_kjivfbnglPvZEBh_-6JULNCKcMKqDzva-52Ke_McwNyqvORLE51ItLh_tSAx3wWAoWyOCaiwNtGZK1ZK')"></div>
<div class="absolute top-3 left-3 flex gap-2">
<span class="px-2.5 py-1 rounded bg-secondary text-white font-label-sm text-label-sm uppercase">Renovasi</span>
</div>
<div class="absolute bottom-3 right-3 px-2 py-0.5 rounded bg-primary-container/80 text-white font-label-sm text-label-sm backdrop-blur-sm">
                Selesai
              </div>
</div>
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-1">
<span class="material-symbols-outlined text-[15px] text-secondary">location_on</span>
<span>Bogor Nirwana [Placeholder]</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2 group-hover:text-secondary transition-colors">
                  Remodeling Kamar Mandi &amp; Sanitasi
                </h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-space-md">
                  Pembaruan total jalur pipa air panas dingin, screeding kemiringan lantai anti genangan, partisi kaca tempered, dan sanitasi premium.
                </p>
<div class="grid grid-cols-2 gap-2 bg-surface-container-low p-space-sm rounded-lg mb-space-md text-on-surface">
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Jumlah Unit</span>
<span class="font-semibold">2 Kamar Mandi</span>
</div>
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Durasi Realisasi</span>
<span class="font-semibold">21 Hari Kerja</span>
</div>
</div>
</div>
<button class="w-full h-11 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-lg text-label-lg flex items-center justify-center gap-2 transition-all" onclick="openProjectModal('card-5')">
<span>Rincian &amp; Foto Proyek</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 6: Wardrobe & Master Bedroom Suite -->
<article class="project-card bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group" data-category="interior">
<div class="relative aspect-[16/10] overflow-hidden bg-surface-container">
<div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105" data-alt="Sophisticated master bedroom suite with built-in floor-to-ceiling walk-in wardrobe, smoked glass sliding doors, integrated shelf warm backlighting, upholstered headboard wall paneling, light oak herringbone parquet floor." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD0QJbnqFhgKUBwtgPjihSBROc7k4TJq2MGWWHIK5GMLjDAeguCa8BAyooi_42bo-4v_pJfVrjQYRcO5N71Uni12gO8wxXKGG5h8ZXvGdNWMXU02HBoyxm-wAFdQ7Dc9sOJqEqQDRX83Tfne01WY3INP8GZOHF4mmWbT22_4Hm_-c80F3pVIVmkhR7nWhuXQtzCNZPjP-vXpxHyOKnGW2N2COfN02oDZdQ9ZXL1rXA6')"></div>
<div class="absolute top-3 left-3 flex gap-2">
<span class="px-2.5 py-1 rounded bg-primary-container text-white font-label-sm text-label-sm uppercase">Interior</span>
</div>
<div class="absolute bottom-3 right-3 px-2 py-0.5 rounded bg-primary-container/80 text-white font-label-sm text-label-sm backdrop-blur-sm">
                Selesai
              </div>
</div>
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm mb-1">
<span class="material-symbols-outlined text-[15px] text-secondary">location_on</span>
<span>Jakarta Barat [Placeholder]</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2 group-hover:text-secondary transition-colors">
                  Custom Wardrobe &amp; Master Bedroom
                </h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-space-md">
                  Pengerjaan panel dinding akustik kamar utama, walk-in closet pintu kaca profil aluminium anodized, serta perapian instalasi stopkontak tersembunyi.
                </p>
<div class="grid grid-cols-2 gap-2 bg-surface-container-low p-space-sm rounded-lg mb-space-md text-on-surface">
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Dimensi Ruang</span>
<span class="font-semibold">± 36 m²</span>
</div>
<div class="font-body-sm text-body-sm">
<span class="text-on-surface-variant block text-[11px]">Durasi Realisasi</span>
<span class="font-semibold">24 Hari Kalender</span>
</div>
</div>
</div>
<button class="w-full h-11 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-lg text-label-lg flex items-center justify-center gap-2 transition-all" onclick="openProjectModal('card-6')">
<span>Rincian &amp; Foto Proyek</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</article>
</div>
</section>
<!-- Value & Guarantees Strip -->
<section aria-label="Jaminan Mutu Konstruksi" class="mb-space-2xl">
<div class="bg-primary-container rounded-xl p-space-lg lg:p-space-xl text-on-primary">
<div class="max-w-2xl mb-space-xl">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary-fixed block mb-1">Standardisasi Lapangan</span>
<h2 class="font-headline-lg text-headline-lg text-on-primary font-bold">
              Standar Pengerjaan TUKANG AJA
            </h2>
<p class="font-body-md text-body-md text-surface-variant mt-2">
              Setiap proyek dikawal dengan regulasi ketat arsitektur modern demi meminimalisir deviasi anggaran dan molornya jadwal serah terima.
            </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
<!-- Guarantee 1 -->
<div class="bg-surface-container-lowest/10 backdrop-blur-sm p-space-lg rounded-xl">
<div class="w-12 h-12 rounded-lg bg-secondary text-white flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[24px]">verified</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-primary font-bold mb-2">
                Material Teruji SNI
              </h3>
<p class="font-body-md text-body-md text-surface-variant leading-relaxed">
                Penggunaan besi bertulang sertifikasi SNI, semen mutu konsisten, dan pipa standar industri sesuai rincian RAB tertulis.
              </p>
</div>
<!-- Guarantee 2 -->
<div class="bg-surface-container-lowest/10 backdrop-blur-sm p-space-lg rounded-xl">
<div class="w-12 h-12 rounded-lg bg-secondary text-white flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[24px]">assignment_turned_in</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-primary font-bold mb-2">
                Laporan Progres Harian
              </h3>
<p class="font-body-md text-body-md text-surface-variant leading-relaxed">
                Jurnal foto dan video opname pekerjaan berkala langsung dari mandor lapangan ke perangkat WhatsApp Anda.
              </p>
</div>
<!-- Guarantee 3 -->
<div class="bg-surface-container-lowest/10 backdrop-blur-sm p-space-lg rounded-xl">
<div class="w-12 h-12 rounded-lg bg-secondary text-white flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[24px]">security</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-primary font-bold mb-2">
                Garansi Retensi 90 Hari
              </h3>
<p class="font-body-md text-body-md text-surface-variant leading-relaxed">
                Pendampingan perbaikan bila timbul kebocoran, retak plesteran, atau malfungsi instalasi setelah serah terima kunci.
              </p>
</div>
</div>
</div>
</section>
<!-- Interactive Call to Action Banner -->
<section aria-label="Konsultasi Proyek Baru" class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg lg:p-space-2xl text-center relative overflow-hidden">
<div class="absolute -right-16 -bottom-16 w-64 h-64 bg-secondary/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute -left-16 -top-16 w-64 h-64 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
<div class="max-w-2xl mx-auto relative z-10">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed mb-space-md">
<span class="material-symbols-outlined text-[16px]">edit_document</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider">Mulai Rencana Anda Hari Ini</span>
</div>
<h2 class="font-display-lg-mobile lg:font-display-lg text-display-lg-mobile lg:text-display-lg text-primary font-bold mb-space-sm tracking-tight">
            Punya Rencana Bangun atau Renovasi Serupa?
          </h2>
<p class="font-body-xl text-body-xl text-on-surface-variant mb-space-xl">
            Diskusikan denah, spesifikasi, dan estimasi anggaran proyek Anda bersama tim arsitek dan mandor berpengalaman TUKANG AJA.
          </p>
<div class="flex flex-col sm:flex-row items-center justify-center gap-space-md mb-space-lg">
<a class="w-full sm:w-auto h-12 px-8 rounded-lg bg-secondary hover:bg-on-secondary-fixed-variant text-on-secondary font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2 transition-all" href="{{ route('kontak') }}">
<span class="material-symbols-outlined text-[20px]">chat</span>
<span>Konsultasi Gratis via WhatsApp</span>
</a>
<a class="w-full sm:w-auto h-12 px-8 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg flex items-center justify-center gap-2 transition-all" href="{{ route('kontak') }}">
<span class="material-symbols-outlined text-[20px]">upload_file</span>
<span>Kirim Rincian / Denah Proyek</span>
</a>
</div>
<!-- Micro Trust Elements -->
<div class="flex flex-wrap items-center justify-center gap-space-md text-on-surface-variant font-body-sm text-body-sm">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[16px]">check</span>
              Bebas Biaya Konsultasi Awal
            </span>
<span class="text-outline-variant hidden sm:inline">•</span>
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[16px]">check</span>
              RAB Transparan &amp; Mengikat
            </span>
<span class="text-outline-variant hidden sm:inline">•</span>
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[16px]">check</span>
              Tanpa Komitmen Kaku
            </span>
</div>
</div>
</section>
</div>
</div>
<!-- Interactive Project Detail Modal / Drawer Template -->
<div aria-labelledby="modalProjectTitle" aria-modal="true" class="fixed inset-0 z-50 hidden" id="projectDetailModal" role="dialog">
<!-- Backdrop -->
<div class="fixed inset-0 bg-primary-container/70 backdrop-blur-sm transition-opacity" onclick="closeProjectModal()"></div>
<!-- Modal Box Container -->
<div class="fixed inset-0 z-10 overflow-y-auto flex items-center justify-center p-4 sm:p-6 lg:p-8">
<div class="relative bg-surface-container-lowest rounded-xl shadow-xl max-w-3xl w-full max-h-[921px] overflow-y-auto flex flex-col">
<!-- Modal Header -->
<div class="sticky top-0 bg-surface-container-lowest/95 backdrop-blur-md px-space-lg py-space-md flex items-center justify-between z-20 shadow-sm">
<div class="flex items-center gap-2">
<span class="px-2.5 py-0.5 rounded bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm uppercase font-bold" id="modalCategoryTag">
              Pembangunan
            </span>
<span class="font-body-sm text-body-sm text-on-surface-variant" id="modalLocationTag">
              [Area Jabodetabek - Placeholder]
            </span>
</div>
<button aria-label="Tutup Detail" class="w-9 h-9 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface flex items-center justify-center transition-colors" onclick="closeProjectModal()">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Modal Body Content -->
<div class="p-space-lg space-y-space-lg">
<!-- Main Hero Image for Modal -->
<div class="rounded-xl overflow-hidden aspect-[16/9] bg-surface-container relative">
<div class="w-full h-full bg-cover bg-center" data-alt="High resolution detailed view of architectural craftsmanship showing concrete work, clean aluminium glazing joinery, flawless wall tiling joints, premium modern residential finish." id="modalHeroImage" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCgyt3vx_tskn3vjccZrGBON4sarwJvAVqII9uMutL296iEszoPwDFRQKKDILWLWfVG0apABIGwQjtcw0KHP5wFLVm7nWGlwPjbAmrPSZ30V8wt8ixn0WSbDuvOaGovX4QivTgdcIcxTt9PTrblmePCtf9qX_DsWLsb7aY6omp4tRXByX5nBD6xhy-MJberJJHLqEKd42IpbG0QfGdp05xGywqjRzsROI1hjH--aUBJ')"></div>
</div>
<div>
<h3 class="font-headline-lg text-headline-lg text-primary font-bold" id="modalProjectTitle">
              Hunian Minimalis Tropis 2 Lantai
            </h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-1" id="modalDescription">
              Dokumentasi pelaksanaan konstruksi struktur terintegrasi dengan penataan fasad tahan cuaca dan efisiensi sirkulasi udara alami.
            </p>
</div>
<!-- Quick Metrics Bar in Modal -->
<div class="grid grid-cols-3 gap-2 bg-surface-container-low p-space-md rounded-xl">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Skala Pekerjaan</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold" id="modalMetricArea">± 220 m²</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Waktu Selesai</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold" id="modalMetricDuration">6 Bulan</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase block">Status Garansi</span>
<span class="font-headline-sm text-headline-sm text-secondary font-bold">90 Hari Aktif</span>
</div>
</div>
<!-- Scope Checklist -->
<div>
<h4 class="font-label-lg text-label-lg text-primary font-bold mb-space-sm flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">fact_check</span>
              Rincian Lingkup Eksekusi
            </h4>
<ul class="space-y-2 font-body-md text-body-md text-on-surface-variant" id="modalScopeList">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">check</span>
<span>Pondasi plat setempat (cakar ayam) beton bertulang standard K-250.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">check</span>
<span>Dinding bata ringan (hebel) tebal 10 cm dengan acian halus anti-retak rambut.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">check</span>
<span>Atap dak beton kedap air 3 layer polyurethane waterproofing coating.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">check</span>
<span>Instalasi jaringan pipa air bersih, buangan grey/black water terpisah.</span>
</li>
</ul>
</div>
<!-- Material Standard Spec -->
<div class="bg-surface-container p-space-md rounded-xl">
<h4 class="font-label-lg text-label-lg text-primary font-bold mb-2 flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">construction</span>
              Material Terpilih Proyek
            </h4>
<div class="flex flex-wrap gap-2 text-on-surface font-body-sm text-body-sm">
<span class="px-3 py-1 rounded-full bg-surface-container-lowest shadow-sm">Besi Beton Ulir SNI</span>
<span class="px-3 py-1 rounded-full bg-surface-container-lowest shadow-sm">Granit 60x60 Polish</span>
<span class="px-3 py-1 rounded-full bg-surface-container-lowest shadow-sm">Pipa Wavin Rucika AW</span>
<span class="px-3 py-1 rounded-full bg-surface-container-lowest shadow-sm">Kusen Alexindo 4 Inch</span>
<span class="px-3 py-1 rounded-full bg-surface-container-lowest shadow-sm">Cat Dulux Weathershield</span>
</div>
</div>
</div>
<!-- Modal Footer CTA -->
<div class="sticky bottom-0 bg-surface-container-lowest/95 backdrop-blur-md p-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md shadow-sm">
<div class="text-left hidden sm:block">
<div class="font-label-sm text-label-sm text-on-surface-variant uppercase">Rencana Proyek Serupa?</div>
<div class="font-label-lg text-label-lg text-primary">Konsultasi tanpa dipungut biaya</div>
</div>
<div class="flex items-center gap-space-sm w-full sm:w-auto">
<button class="w-1/3 sm:w-auto px-4 h-11 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors" onclick="closeProjectModal()">
              Tutup
            </button>
<a class="flex-1 sm:w-auto px-6 h-11 rounded-lg bg-secondary hover:bg-on-secondary-fixed-variant text-white font-label-md text-label-md flex items-center justify-center gap-2 transition-all shadow-sm" href="{{ route('kontak') }}">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>Tanyakan Estimasi Biaya</span>
</a>
</div>
</div>
</div>
</div>
</div>
<!-- Interactive JavaScript logic -->
<script>
@verbatim
    const projectData = {
      'spotlight': {
        title: 'Hunian Minimalis Tropis 2 Lantai',
        category: 'Pembangunan Baru',
        location: 'Kawasan Residensial [Jabodetabek - Placeholder]',
        desc: 'Konstruksi menyeluruh bangunan baru 2 lantai dari level tanah hingga serah terima kunci dengan penguatan cakar ayam terintegrasi.',
        area: '± 220 m²',
        duration: '± 6 Bulan',
        alt: 'A modern tropical two-storey minimalist concrete and warm teak timber facade house under crisp sunny daylight, featuring geometric clean cantilever balconies, lush landscaped exterior greenery, architectural perimeter lighting, sharp contemporary finish, deep navy steel trims, photo captured in high resolution editorial architectural style.',
        scopes: [
          'Pondasi Plat Setempat (Cakar Ayam) Mutu Beton K-250 SNI',
          'Dinding Hebel Plester Aci Rapi Berbahan Mortar Instan',
          'Instalasi MEP Tersembunyi (Pipa AW & Kabel 3-Phase Eterna SNI)',
          'Dak Beton Waterproofing 3 Lapisan Polyurethane System',
          'Fasad Kisi-kisi Wood-Plastic Composite (WPC) Tahan Panas & Hujan'
        ]
      },
      'card-1': {
        title: 'Renovasi Fasad & Perluasan Cluster',
        category: 'Renovasi',
        location: 'Jakarta Selatan [Placeholder]',
        desc: 'Peningkatan visual fasad depan hunian cluster tanpa mengorbankan integritas pilar penopang lama.',
        area: '± 145 m²',
        duration: '65 Hari',
        alt: 'Modern renovated townhouse facade with contemporary charcoal louvers, white smooth stucco walls, concrete canopy garage carport, warm recessed downlights, and clean perimeter planting under evening twilight lighting in architectural photography style.',
        scopes: [
          'Pembongkaran dinding sekat depan dan canopy lama',
          'Perkuatan balok gantung baja IWF untuk bentang lebar',
          'Instalasi secondary skin kisi aluminium powder-coating',
          'Paving block garasi heavy-duty K-300'
        ]
      },
      'card-2': {
        title: 'Open-Space Living & Kitchen Set',
        category: 'Interior',
        location: 'Tangerang Kota [Placeholder]',
        desc: 'Penataan interior modern yang memaksimalkan sirkulasi pencahayaan matahari alami dan kerapian penyimpanan.',
        area: '± 55 m²',
        duration: '28 Hari',
        alt: 'Scandinavian and minimalist interior open-concept living area and kitchen set, featuring oak cabinetry, quartz island countertop, subtle LED strip lighting under shelves, beige cozy sofa, and pristine microcement floor, warm indoor daylight setting.',
        scopes: [
          'Kitchen cabinet HPL anti gores dengan engsel soft-closing Blum',
          'Table top Solid Surface marmer putih tahan panas',
          'Plafon drop-ceiling gypsum knauf dengan cove lighting LED',
          'Instalasi cooker hood ventilasi buangan luar'
        ]
      },
      'card-3': {
        title: 'Pembangunan Ruko 3 Lantai',
        category: 'Pembangunan',
        location: 'Bekasi Barat [Placeholder]',
        desc: 'Proyek komersial komprehensif dirancang fleksibel untuk kantor, retail, maupun showroom modern.',
        area: '± 310 m²',
        duration: '7 Bulan',
        alt: 'Modern architectural commercial shop-house shophouse building with glass curtain wall facade, industrial charcoal steel frames, ground floor paved customer parking, professional signage band, bright daylight architectural visualization.',
        scopes: [
          'Pondasi Straus Pile / Mini Pile kedalaman 12 meter',
          'Kolom dan balok cor struktur beton bertulang K-300',
          'Fasad curtain wall kaca tempered stopsol 8mm',
          'Pintu folding gate harmonika heavy duty bermotor'
        ]
      },
      'card-4': {
        title: 'Repainting & Dak Waterproofing',
        category: 'Finishing',
        location: 'Depok [Placeholder]',
        desc: 'Perlindungan maksimal struktur luar bangunan dari cuaca tropis ekstrem dan kelembaban rembesan.',
        area: '± 420 m²',
        duration: '18 Hari',
        alt: 'High precision exterior wall painting finishing on residential villa, pristine smooth matte exterior paint texture in neutral bone white and warm slate gray, crisp clean roof gutter waterproofing alignment, afternoon clear sunny sky.',
        scopes: [
          'Kupas cat lama terkelupas dan perbaikan retak acian dengan polymer sealant',
          'Aplikasi alkali primer tahan garam dinding',
          'Cat eksterior elastomeric weather-resistant 2 layer finish',
          'Waterproofing membran bakar pada dak talang pembuangan'
        ]
      },
      'card-5': {
        title: 'Remodeling Kamar Mandi & Sanitasi',
        category: 'Renovasi',
        location: 'Bogor Nirwana [Placeholder]',
        desc: 'Peningkatan kenyamanan area basah dengan perlindungan waterproofing ganda lantai dan dinding.',
        area: '2 Kamar Mandi',
        duration: '21 Hari',
        alt: 'Luxury bathroom renovation with terrazzo tiles, freestanding soaking bathtub, matte black thermostatic rain shower fixtures, custom back-lit fluted glass vanity mirror, seamless waterproofing floor transition, soft ambient spa spa-like illumination.',
        scopes: [
          'Pembongkaran keramik lama sampai dasar beton',
          'Screeding ulang dengan aditif anti bocor SikaTop',
          'Pemasangan Homogeneous Tile motif terrazzo anti selip',
          'Instalasi water heater gas tersembunyi dengan jalur flue pipe aman'
        ]
      },
      'card-6': {
        title: 'Custom Wardrobe & Master Bedroom',
        category: 'Interior',
        location: 'Jakarta Barat [Placeholder]',
        desc: 'Transformasi kamar tidur utama menjadi suite eksklusif dengan penyimpanan pakaian terintegrasi.',
        area: '± 36 m²',
        duration: '24 Hari',
        alt: 'Sophisticated master bedroom suite with built-in floor-to-ceiling walk-in wardrobe, smoked glass sliding doors, integrated shelf warm backlighting, upholstered headboard wall paneling, light oak herringbone parquet floor.',
        scopes: [
          'Lemari pakaian custom kaca riben rangka profil aluminium',
          'Lantai vinyl SPC 5mm motif kayu jati tahan air',
          'Dinding aksen acoustic panel peredam gema ruangan',
          'Saklar pintar smart lighting terhubung aplikasi'
        ]
      }
    };

    function filterPortfolio(category, btnElement) {
      // Update Button Styles
      const buttons = document.querySelectorAll('#portfolioFilterContainer .filter-btn');
      buttons.forEach(btn => {
        btn.classList.remove('bg-primary-container', 'text-on-primary');
        btn.classList.add('bg-surface-container-lowest', 'text-on-surface');
      });

      btnElement.classList.remove('bg-surface-container-lowest', 'text-on-surface');
      btnElement.classList.add('bg-primary-container', 'text-on-primary');

      // Filter Projects in Grid
      const cards = document.querySelectorAll('#portfolioGrid .project-card');
      let visibleCount = 0;

      cards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        if (category === 'all' || cardCategory === category) {
          card.classList.remove('hidden');
          visibleCount++;
        } else {
          card.classList.add('hidden');
        }
      });

      // Update text count
      const counterText = document.getElementById('projectCountDisplay');
      if (counterText) {
        counterText.textContent = `Menampilkan ${visibleCount} Proyek Inspirasi Representatif`;
      }
    }

    function openProjectModal(projectId) {
      const data = projectData[projectId];
      if (!data) return;

      document.getElementById('modalProjectTitle').textContent = data.title;
      document.getElementById('modalCategoryTag').textContent = data.category;
      document.getElementById('modalLocationTag').textContent = data.location;
      document.getElementById('modalDescription').textContent = data.desc;
      document.getElementById('modalMetricArea').textContent = data.area;
      document.getElementById('modalMetricDuration').textContent = data.duration;

      const heroImg = document.getElementById('modalHeroImage');
      if (heroImg && data.alt) {
        heroImg.setAttribute('data-alt', data.alt);
      }

      const listContainer = document.getElementById('modalScopeList');
      if (listContainer && data.scopes) {
        listContainer.innerHTML = '';
        data.scopes.forEach(item => {
          const li = document.createElement('li');
          li.className = 'flex items-start gap-2';
          li.innerHTML = `
            <span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">check</span>
            <span>${item}</span>
          `;
          listContainer.appendChild(li);
        });
      }

      const modal = document.getElementById('projectDetailModal');
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    function closeProjectModal() {
      const modal = document.getElementById('projectDetailModal');
      modal.classList.add('hidden');
      document.body.style.overflow = '';
    }

    // Escape key listener for modal
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeProjectModal();
      }
    });
  @endverbatim
</script>
</div></main><footer class="w-full bg-tertiary-container text-on-tertiary border-t border-outline/20"><div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg pt-space-2xl pb-space-xl"><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-lg"><div class="lg:col-span-4 flex flex-col gap-space-md"><a href="{{ route('home') }}" class="flex items-center gap-space-sm" aria-label="TUKANG AJA – Beranda"><img alt="TUKANG AJA Wordmark Logo" class="h-8 w-auto object-contain brightness-0 invert" src="{{ asset('images/logo.JPEG') }}" onerror="this.style.visibility='hidden'"/><span class="font-headline-sm text-headline-sm text-on-tertiary tracking-tight">TUKANG AJA</span></a><p class="font-body-md text-body-md text-on-tertiary-container leading-relaxed max-w-sm">Mitra profesional untuk konstruksi, renovasi, dan perbaikan bangunan hunian maupun komersial di Indonesia.</p><div class="flex items-center gap-space-sm pt-space-xs text-on-tertiary-container"><span class="material-symbols-outlined text-[20px]">verified</span><span class="font-label-sm text-label-sm uppercase tracking-wider">Kontraktor Terverifikasi LPJK</span></div></div><div class="lg:col-span-2 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Navigasi</h3><ul class="flex flex-col gap-space-sm"><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}">Beranda</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="tentang-kami" href="{{ route('tentang-kami') }}">Tentang Kami</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">Layanan</a></li><li role="none"><a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="portofolio" href="{{ route('portofolio') }}" aria-current="page">Portofolio</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">Kontak</a></li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Layanan</h3><ul class="flex flex-col gap-space-sm"><li class="font-body-md text-body-md text-on-tertiary-container">Pembangunan Baru</li><li class="font-body-md text-body-md text-on-tertiary-container">Renovasi Rumah</li><li class="font-body-md text-body-md text-on-tertiary-container">Pengecatan &amp; Finishing</li><li class="font-body-md text-body-md text-on-tertiary-container">Perbaikan Bangunan</li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Kontak</h3><div class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-tertiary-container"><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Alamat:</span> [Alamat Kantor - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Telepon:</span> [08xx-xxxx-xxxx]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Email:</span> [kontak@tukangaja.com - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Jam Operasional:</span> Senin - Sabtu, 08.00 - 17.00 WIB</p></div></div></div><div class="mt-space-2xl pt-space-lg border-t border-outline/20 flex flex-col sm:flex-row items-center justify-between gap-space-md"><p class="font-body-sm text-body-sm text-on-tertiary-container">© 2025 TUKANG AJA. Seluruh hak cipta dilindungi undang-undang.</p><div class="flex items-center gap-space-lg text-on-tertiary-container font-body-sm text-body-sm"><span>Standardisasi K3 Konstruksi</span><span>Garansi Pemeliharaan 90 Hari</span></div></div></div></footer></body></html>