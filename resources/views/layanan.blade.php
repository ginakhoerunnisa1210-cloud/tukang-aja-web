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
      <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}">Beranda</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="tentang-kami" href="{{ route('tentang-kami') }}">Tentang Kami</a><a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="layanan" href="{{ route('layanan') }}" aria-current="page">Layanan</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">Portofolio</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">Kontak</a>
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
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-secondary font-bold bg-surface-container rounded-lg" href="{{ route('layanan') }}" aria-current="page" onclick="closeMobileMenu()">Layanan</a>
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-on-surface hover:bg-surface-container rounded-lg transition-colors" href="{{ route('portofolio') }}" onclick="closeMobileMenu()">Portofolio</a>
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
<!-- Top Blueprint Accent Strip -->
<div class="w-full bg-secondary h-1.5"></div>
<!-- Hero & Breadcrumb Section -->
<section class="w-full relative overflow-hidden bg-surface py-space-xl lg:py-space-2xl">
<!-- Subtle Architectural Grid Background Elements -->
<div class="absolute inset-0 pointer-events-none opacity-40 bg-[linear-gradient(to_right,#cbd5e1_1px,transparent_1px),linear-gradient(to_bottom,#cbd5e1_1px,transparent_1px)] bg-[size:40px_40px] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_20%,#000_70%,transparent_100%)]"></div>
<div class="absolute -top-32 right-10 w-96 h-96 rounded-full bg-secondary-container/10 blur-3xl pointer-events-none"></div>
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg relative z-10">
<!-- Breadcrumb Bar -->
<div class="flex flex-wrap items-center justify-between gap-space-sm mb-space-lg">
<nav class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
<a class="hover:text-secondary transition-colors font-medium" href="{{ route('home') }}">Beranda</a>
<span class="material-symbols-outlined text-base">chevron_right</span>
<span class="text-on-surface font-semibold">Layanan Kami</span>
</nav>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm uppercase tracking-wider">
<span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
          [KATALOG LAYANAN KONSTRUKSI]
        </span>
</div>
<!-- Main Headline Block -->
<div class="max-w-4xl">
<h1 class="font-headline-xl text-headline-xl lg:text-display-lg font-extrabold text-on-surface tracking-tight leading-[1.15] mb-space-md">
          Layanan Komprehensif <br class="hidden sm:inline"/>
<span class="text-secondary underline decoration-secondary-fixed-dim/60 underline-offset-8">Konstruksi &amp; Renovasi</span>
</h1>
<p class="font-body-xl text-body-xl text-on-surface-variant leading-relaxed max-w-3xl">
          Solusi terencana mulai dari pembangunan struktur baru, peremajaan hunian, hingga perbaikan menyeluruh yang dikerjakan dengan standar teknik sipil presisi, pengawasan mandor, dan transparansi anggaran (RAB).
        </p>
</div>
<!-- Quality Metrics / Highlights Ribbon -->
<div class="mt-space-xl pt-space-lg grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="flex items-center gap-space-md p-space-md rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined text-2xl">receipt_long</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm font-bold text-on-surface">Transparansi Rincian RAB</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Detail material &amp; upah kerja tanpa biaya tersembunyi.</p>
</div>
</div>
<div class="flex items-center gap-space-md p-space-md rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined text-2xl">engineering</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm font-bold text-on-surface">Pengawasan Mandor Terlatih</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Quality control harian memastikan kepatuhan standar sipil.</p>
</div>
</div>
<div class="flex items-center gap-space-md p-space-md rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary shrink-0">
<span class="material-symbols-outlined text-2xl">tune</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm font-bold text-on-surface">Kategori Fleksibel Kebutuhan</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Penyesuaian skala parsial maupun pengerjaan skala penuh.</p>
</div>
</div>
</div>
<!-- Disclaimer Note -->
<div class="mt-space-md inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-base text-secondary">info</span>
<span>Catatan: Daftar layanan di bawah ini merupakan katalog representatif yang dapat disesuaikan dengan lingkup proyek Anda.</span>
</div>
</div>
</section>
<!-- 6 Service Cards Section -->
<section class="w-full bg-surface-container-lowest py-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
<div>
<span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-bold mb-1 block">
            [RUANG LINGKUP PENGERJAAN]
          </span>
<h2 class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight">
            Pilihan Solusi Konstruksi Unggulan
          </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">
          Pekerjaan terukur didukung tenaga tukang spesialis, jaminan mutu material SNI, serta berita acara berkala di setiap tahapannya.
        </p>
</div>
<!-- 3x2 Responsive Service Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
<!-- Service 01: Pembangunan Rumah dan Bangunan -->
<div class="group flex flex-col rounded-2xl bg-surface overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
<div class="relative h-60 w-full overflow-hidden bg-surface-container-high">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="A professional construction site showing modern concrete and reinforced brick residential structure under construction in Jakarta Indonesia with licensed builders in safety vests and precise scaffolding under clear daylight." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBICQOeeV5gW0nIeP40mXVYp8Q8x-v6D5ayqDhkhh0hSUudWhnVrIB7QE1p0PqSv2Q0sK8alimy2reefNY_bijoUWMZq6aXY25-hQUy3z-fJNo_8ur5UwY9qcHFjkvMN3VHCaOtEY985mX1xId0SKt2aTVJAiLln2XEUWK-XVp2EdMt-L2HVn1nY3fYlg0fTGgSPblnSAwinpD1LABDEclTHkAlGx_rtOGEP4B7ykTf"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container/80 via-transparent to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="inline-flex items-center px-3 py-1 rounded-md bg-primary-container/90 text-on-tertiary backdrop-blur font-label-sm text-label-sm tracking-widest font-mono">
                01 / STRUKTUR
              </span>
</div>
<div class="absolute bottom-3 left-4 right-4">
<span class="font-label-md text-label-md text-surface-bright font-semibold tracking-wide uppercase">Skala Bangun Baru</span>
</div>
</div>
<div class="p-space-lg flex flex-col flex-grow justify-between bg-surface-container-lowest">
<div>
<h3 class="font-headline-md text-headline-md font-bold text-on-surface mb-2 group-hover:text-secondary transition-colors">
                Pembangunan Rumah dan Bangunan
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md">
                Pengerjaan konstruksi gedung, ruko, dan rumah tinggal dari persiapan lahan, pondasi tiang pancang, struktur beton bertulang, hingga pengerjaan atap.
              </p>
<!-- Scope Chips -->
<div class="flex flex-wrap gap-1.5 mb-space-lg">
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Pondasi &amp; Struktur</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Dinding &amp; Dak Beton</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Konstruksi Atap Baja Ringan</span>
</div>
</div>
<a class="inline-flex items-center justify-between w-full px-5 py-3 rounded-xl bg-surface-container hover:bg-secondary hover:text-on-secondary text-on-surface font-label-lg text-label-lg transition-all font-semibold" href="{{ route('kontak') }}">
<span>Konsultasi Layanan</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 02: Renovasi Rumah -->
<div class="group flex flex-col rounded-2xl bg-surface overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
<div class="relative h-60 w-full overflow-hidden bg-surface-container-high">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="High-end modern Indonesian residential home undergoing clean architectural renovation with updated facade, wooden ceiling accents, and workers meticulously updating structure in natural lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6wJJEuT9BdULGWsrJrrebgdaQYRFaZjiHQrr27VTBmX3jAyOHd5uZvHeHH_FWdaZdvtg4Yka9fRdx3eQlM5YPV9F5H6XbfO7j-bDZHuPmvY6Za2ilUr-pPI-SZmH-91KWBZDp8IWzOCR8GmrcbojeHFDx3WoPd-oV1rjUnhgj3EPDAxwGMsP5JIryDYvpq6IXt20iqnRx78hoYXB2DbUXMk8qLEVnxSDCpBmzAfJz"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container/80 via-transparent to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="inline-flex items-center px-3 py-1 rounded-md bg-primary-container/90 text-on-tertiary backdrop-blur font-label-sm text-label-sm tracking-widest font-mono">
                02 / HUNIAN
              </span>
</div>
<div class="absolute bottom-3 left-4 right-4">
<span class="font-label-md text-label-md text-surface-bright font-semibold tracking-wide uppercase">Peremajaan &amp; Ekspansi</span>
</div>
</div>
<div class="p-space-lg flex flex-col flex-grow justify-between bg-surface-container-lowest">
<div>
<h3 class="font-headline-md text-headline-md font-bold text-on-surface mb-2 group-hover:text-secondary transition-colors">
                Renovasi Rumah
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md">
                Pembaruan tata letak ruangan, peremajaan fasad modern, penambahan lantai (dak/tingkat), perombakan dapur, serta perluasan area hunian keluarga.
              </p>
<!-- Scope Chips -->
<div class="flex flex-wrap gap-1.5 mb-space-lg">
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Peremajaan Fasad</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Penambahan Lantai</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Renovasi Dapur &amp; Kamar Tidur</span>
</div>
</div>
<a class="inline-flex items-center justify-between w-full px-5 py-3 rounded-xl bg-surface-container hover:bg-secondary hover:text-on-secondary text-on-surface font-label-lg text-label-lg transition-all font-semibold" href="{{ route('kontak') }}">
<span>Konsultasi Layanan</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 03: Pengecatan dan Finishing -->
<div class="group flex flex-col rounded-2xl bg-surface overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
<div class="relative h-60 w-full overflow-hidden bg-surface-container-high">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Skilled master painter applying weatherproof premium paint to architectural wall with smooth plastering, laser leveling for granite tiles in modern living room setup." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA25n-8dvYXM6a3XEwkwyvLk8HZMiBQ62ZSdPy7hRvRDFMQsjSIsf5E4fES8CjtFkpDYs_skF0k_pQx8DnOHqWtla_aN3IwvNo3fIt6w8ih1OTezg085omGuyTooeeHlSMJaoSzb3ysFsc8297c2BQnJSLVKK3Kkk06OoA2KvYJcKHDU-E1cbon_a8BCiez7E3z_kxTGAQ5i7xSsU8xsaEWn6CUdJc-e_nKidBmeDEM"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container/80 via-transparent to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="inline-flex items-center px-3 py-1 rounded-md bg-primary-container/90 text-on-tertiary backdrop-blur font-label-sm text-label-sm tracking-widest font-mono">
                03 / FINISHING
              </span>
</div>
<div class="absolute bottom-3 left-4 right-4">
<span class="font-label-md text-label-md text-surface-bright font-semibold tracking-wide uppercase">Estetika &amp; Ketahanan</span>
</div>
</div>
<div class="p-space-lg flex flex-col flex-grow justify-between bg-surface-container-lowest">
<div>
<h3 class="font-headline-md text-headline-md font-bold text-on-surface mb-2 group-hover:text-secondary transition-colors">
                Pengecatan dan Finishing
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md">
                Aplikasi cat interior dan eksterior tahan cuaca (weatherproof), perataan plamir, pemasangan keramik atau granit presisi, serta pemasangan plafon gypsum rapi.
              </p>
<!-- Scope Chips -->
<div class="flex flex-wrap gap-1.5 mb-space-lg">
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Cat Weatherproof Eksterior</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Pemasangan Granit &amp; Keramik</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Plafon Gypsum Bertingkat</span>
</div>
</div>
<a class="inline-flex items-center justify-between w-full px-5 py-3 rounded-xl bg-surface-container hover:bg-secondary hover:text-on-secondary text-on-surface font-label-lg text-label-lg transition-all font-semibold" href="{{ route('kontak') }}">
<span>Konsultasi Layanan</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 04: Perbaikan dan Pemeliharaan Bangunan -->
<div class="group flex flex-col rounded-2xl bg-surface overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
<div class="relative h-60 w-full overflow-hidden bg-surface-container-high">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Technical building maintenance expert inspecting residential roof waterproofing membranes and plumbing network joints using professional measurement instruments." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBLnq5BnuIclnmt7gmzXgunmErrhrUxai4871CiA_j2_SlLw21quV5isAKjnyAhQaTjIOV_Vt4wKNKWfGrXIfQavWm-oSV_EHXZ2LZBrrNz4KLJdLkRPrDlurZu-m0odEzGQYZwFWwjFZDKCARHvugty3xx8cjKqHgPyp0LN69j9nB5nLCQ5pIMTwYolaRqPzbfs5UX01J95bFoi3_mlcDkCpty7cwQgvpLtKJ83Jrm"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container/80 via-transparent to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="inline-flex items-center px-3 py-1 rounded-md bg-primary-container/90 text-on-tertiary backdrop-blur font-label-sm text-label-sm tracking-widest font-mono">
                04 / PEMELIHARAAN
              </span>
</div>
<div class="absolute bottom-3 left-4 right-4">
<span class="font-label-md text-label-md text-surface-bright font-semibold tracking-wide uppercase">Restorasi Fungsional</span>
</div>
</div>
<div class="p-space-lg flex flex-col flex-grow justify-between bg-surface-container-lowest">
<div>
<h3 class="font-headline-md text-headline-md font-bold text-on-surface mb-2 group-hover:text-secondary transition-colors">
                Perbaikan dan Pemeliharaan Bangunan
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md">
                Penanganan cepat dan terarah untuk masalah kebocoran atap/talang, rembesan dinding, retak struktur non-kritis, perbaikan jalur pipa air bersih, serta instalasi kelistrikan.
              </p>
<!-- Scope Chips -->
<div class="flex flex-wrap gap-1.5 mb-space-lg">
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Deteksi Kebocoran &amp; Waterproofing</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Perbaikan Talang &amp; Atap</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Instalasi Pipa &amp; Sanitasi</span>
</div>
</div>
<a class="inline-flex items-center justify-between w-full px-5 py-3 rounded-xl bg-surface-container hover:bg-secondary hover:text-on-secondary text-on-surface font-label-lg text-label-lg transition-all font-semibold" href="{{ route('kontak') }}">
<span>Konsultasi Layanan</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 05: Pekerjaan Interior -->
<div class="group flex flex-col rounded-2xl bg-surface overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
<div class="relative h-60 w-full overflow-hidden bg-surface-container-high">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Warm contemporary Indonesian luxury interior living room featuring custom walnut wood TV backdrop, seamless kitchen set cabinetry, and warm indirect ambient LED lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBx_LxajguP4Imlgc8OIA9weM9seYP0mHwgwf-Sj7he0t2be5bWyOKssm9WmzqSi6V5WgOcBdj3-TD_02qn0vtv4ydQXxxu9fX5TAsqmU0Y2339xDFL6wVLCGkZETUNA7v9NmDENQuzjnPC2Iv7HZKqAOTCRGhpBre_pCMAwPYFXF3B_WlDHMkCUmRwr59n8PGoQSma89CCOtaHtlzvCtNTxEO4bs1YHzhyzbRIWZMC"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container/80 via-transparent to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="inline-flex items-center px-3 py-1 rounded-md bg-primary-container/90 text-on-tertiary backdrop-blur font-label-sm text-label-sm tracking-widest font-mono">
                05 / INTERIOR
              </span>
</div>
<div class="absolute bottom-3 left-4 right-4">
<span class="font-label-md text-label-md text-surface-bright font-semibold tracking-wide uppercase">Desain &amp; Kustom Furnitur</span>
</div>
</div>
<div class="p-space-lg flex flex-col flex-grow justify-between bg-surface-container-lowest">
<div>
<h3 class="font-headline-md text-headline-md font-bold text-on-surface mb-2 group-hover:text-secondary transition-colors">
                Pekerjaan Interior
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md">
                Perancangan dan pembuatan partisi ruangan, pemasangan backdrop TV, kabinet kustom, kitchen set, flooring (vinyl/SPC/parket), serta tata pencahayaan (lighting ambiance).
              </p>
<!-- Scope Chips -->
<div class="flex flex-wrap gap-1.5 mb-space-lg">
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Kitchen Set &amp; Custom Cabinet</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Partisi Ruang &amp; Backdrop</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Pemasangan Lantai Vinyl/SPC</span>
</div>
</div>
<a class="inline-flex items-center justify-between w-full px-5 py-3 rounded-xl bg-surface-container hover:bg-secondary hover:text-on-secondary text-on-surface font-label-lg text-label-lg transition-all font-semibold" href="{{ route('kontak') }}">
<span>Konsultasi Layanan</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
<!-- Service 06: Pekerjaan Konstruksi Lainnya -->
<div class="group flex flex-col rounded-2xl bg-surface overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
<div class="relative h-60 w-full overflow-hidden bg-surface-container-high">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Modern architectural exterior elements including sleek black steel tempered glass carport canopy, decorative concrete block fence, and clean paved drainage channel in bright daylight." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDRkbRMF6CU0zQpk_M_uOTRQA-W3upGh_OdUxYHsJgKA_Viox2-tWJLxIG612ZTJqs8zlfNBUCc5LxDM-RxXSgi_qMjZRk7aKypPMqOnK0rq6jeUvtAGtNCZazkuzjhHER3XgZHKJwCYDY7vQYJhQWLoNtybkznBc6FLsRJNe5ddpTBLypaoGTWAVORpS4xE67rsEHnv_nDHFk1y-BAXKpRnu5PZigyhJwk85f7l71k"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container/80 via-transparent to-transparent"></div>
<div class="absolute top-4 left-4">
<span class="inline-flex items-center px-3 py-1 rounded-md bg-primary-container/90 text-on-tertiary backdrop-blur font-label-sm text-label-sm tracking-widest font-mono">
                06 / EKSTERIOR &amp; PELENGKAP
              </span>
</div>
<div class="absolute bottom-3 left-4 right-4">
<span class="font-label-md text-label-md text-surface-bright font-semibold tracking-wide uppercase">Struktur Penunjang</span>
</div>
</div>
<div class="p-space-lg flex flex-col flex-grow justify-between bg-surface-container-lowest">
<div>
<h3 class="font-headline-md text-headline-md font-bold text-on-surface mb-2 group-hover:text-secondary transition-colors">
                Pekerjaan Konstruksi Lainnya
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md">
                Pekerjaan pelengkap eksterior dan struktur penunjang seperti kanopi baja/kaca tempered, pagar besi minimalis, perkerasan carport, saluran drainase, dan retaining wall taman.
              </p>
<!-- Scope Chips -->
<div class="flex flex-wrap gap-1.5 mb-space-lg">
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Kanopi Besi &amp; Solarflat</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Pagar Minimalis &amp; Railing</span>
<span class="px-2.5 py-1 rounded-md bg-surface-container-low text-on-surface text-body-sm font-medium">Drainase &amp; Paving Carport</span>
</div>
</div>
<a class="inline-flex items-center justify-between w-full px-5 py-3 rounded-xl bg-surface-container hover:bg-secondary hover:text-on-secondary text-on-surface font-label-lg text-label-lg transition-all font-semibold" href="{{ route('kontak') }}">
<span>Konsultasi Layanan</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- Alur Kerja Layanan (Workflow Section) -->
<section class="w-full bg-surface py-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="text-center max-w-3xl mx-auto mb-space-xl">
<span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container text-secondary font-label-sm text-label-sm uppercase tracking-wider font-bold mb-space-xs">
          SISTEMATIKA KERJA
        </span>
<h2 class="font-headline-xl text-headline-xl font-extrabold text-on-surface tracking-tight mt-1 mb-space-sm">
          Alur Pengerjaan Proyek yang Transparan &amp; Terstruktur
        </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
          Dari diskusi awal hingga serah terima, setiap tahapan dirancang agar Anda merasa aman dan terinformasi.
        </p>
</div>
<!-- 4-Step Process Timeline Cards -->
<div class="relative grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Connecting indicator line on desktop -->
<div class="hidden lg:block absolute top-12 left-12 right-12 h-0.5 bg-surface-variant -z-0"></div>
<!-- Step 1 -->
<div class="relative z-10 flex flex-col p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="flex items-center justify-between mb-space-md">
<div class="w-12 h-12 rounded-xl bg-primary text-on-primary font-headline-sm text-headline-sm flex items-center justify-center font-bold shadow">
              01
            </div>
<span class="material-symbols-outlined text-secondary text-2xl">chat_bubble_outline</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-2">Konsultasi Awal</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Diskusi mendalam mengenai kebutuhan renovasi atau bangun baru, estimasi luasan, preferensi desain, dan perkiraan alokasi anggaran.
          </p>
<div class="mt-4 pt-3 flex items-center gap-1.5 text-secondary font-label-sm text-label-sm font-bold uppercase tracking-wider">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
            Tahap Komunikasi
          </div>
</div>
<!-- Step 2 -->
<div class="relative z-10 flex flex-col p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="flex items-center justify-between mb-space-md">
<div class="w-12 h-12 rounded-xl bg-primary text-on-primary font-headline-sm text-headline-sm flex items-center justify-center font-bold shadow">
              02
            </div>
<span class="material-symbols-outlined text-secondary text-2xl">straighten</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-2">Survei Lapangan &amp; Pengukuran</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Kunjungan teknis ke lokasi proyek untuk validasi ukuran riil, kondisi eksisting tanah/bangunan, serta identifikasi tantangan teknis.
          </p>
<div class="mt-4 pt-3 flex items-center gap-1.5 text-secondary font-label-sm text-label-sm font-bold uppercase tracking-wider">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
            Validasi Lapangan
          </div>
</div>
<!-- Step 3 -->
<div class="relative z-10 flex flex-col p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="flex items-center justify-between mb-space-md">
<div class="w-12 h-12 rounded-xl bg-primary text-on-primary font-headline-sm text-headline-sm flex items-center justify-center font-bold shadow">
              03
            </div>
<span class="material-symbols-outlined text-secondary text-2xl">table_chart</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-2">Penawaran &amp; Dokumen RAB</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Penyusunan dokumen RAB terperinci tanpa biaya tersembunyi yang merinci volume material, spesifikasi merek, dan estimasi waktu.
          </p>
<div class="mt-4 pt-3 flex items-center gap-1.5 text-secondary font-label-sm text-label-sm font-bold uppercase tracking-wider">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
            Kalkulasi Transparan
          </div>
</div>
<!-- Step 4 -->
<div class="relative z-10 flex flex-col p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow">
<div class="flex items-center justify-between mb-space-md">
<div class="w-12 h-12 rounded-xl bg-secondary text-on-secondary font-headline-sm text-headline-sm flex items-center justify-center font-bold shadow">
              04
            </div>
<span class="material-symbols-outlined text-secondary text-2xl">verified_user</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-2">Pengerjaan &amp; Pengawasan</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
            Pelaksanaan konstruksi oleh mandor dan tukang berpengalaman dengan update laporan progres fisik berkala hingga serah terima kunci.
          </p>
<div class="mt-4 pt-3 flex items-center gap-1.5 text-secondary font-label-sm text-label-sm font-bold uppercase tracking-wider">
<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
            Serah Terima Kunci
          </div>
</div>
</div>
</div>
</section>
<!-- Interactive Project Cost Estimator / Planner Preview -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="bg-surface rounded-2xl p-space-lg lg:p-space-xl shadow-sm">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
<div class="lg:col-span-7">
<span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-secondary mb-1 block">
              [PANDUAN PERSIAPAN PROYEK]
            </span>
<h3 class="font-headline-lg text-headline-lg font-extrabold text-on-surface mb-2">
              Persiapkan Rencana Bangun dengan Matang
            </h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-lg">
              Setiap estimasi biaya proyek didasarkan pada tiga variabel utama: luas area efektif (m²), spesifikasi mutu material yang dipilih, dan kompleksitas rancangan arsitektur.
            </p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
<div class="p-space-md rounded-xl bg-surface-container-lowest">
<div class="text-secondary font-headline-sm text-headline-sm font-bold mb-1">1. Luas Area</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Perhitungan akurat volume lantai dan struktur bangunan.</div>
</div>
<div class="p-space-md rounded-xl bg-surface-container-lowest">
<div class="text-secondary font-headline-sm text-headline-sm font-bold mb-1">2. Standar Bahan</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Pilihan merek material bersertifikat SNI resmi.</div>
</div>
<div class="p-space-md rounded-xl bg-surface-container-lowest">
<div class="text-secondary font-headline-sm text-headline-sm font-bold mb-1">3. Durasi Kerja</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Timeline pengerjaan terjadwal dengan target milestone.</div>
</div>
</div>
</div>
<div class="lg:col-span-5 bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
<div class="flex items-center gap-space-sm mb-space-md">
<span class="material-symbols-outlined text-secondary">fact_check</span>
<div class="font-headline-sm text-headline-sm font-bold text-on-surface">Cakupan Keamanan Proyek</div>
</div>
<ul class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
<span>Pencatatan Surat Perjanjian Kerja (SPK) Tertulis</span>
</li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
<span>Termin Pembayaran Sesuai Progres Riil Fisik Lapangan</span>
</li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
<span>Garansi Pemeliharaan Pasca Pengerjaan</span>
</li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
<span>Standar K3 Konstruksi untuk Keselamatan Tenaga Kerja</span>
</li>
</ul>
</div>
</div>
</div>
</div>
</section>
<!-- Call to Action Banner (Navy Theme with WhatsApp Integration) -->
<section class="w-full bg-primary-container text-on-tertiary relative overflow-hidden py-space-2xl">
<!-- Blueprint / Grid Background Overlay -->
<div class="absolute inset-0 pointer-events-none opacity-10 bg-[linear-gradient(to_right,#ffffff_1px,transparent_1px),linear-gradient(to_bottom,#ffffff_1px,transparent_1px)] bg-[size:48px_48px]"></div>
<div class="absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none"></div>
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg relative z-10">
<div class="max-w-3xl mx-auto text-center flex flex-col items-center">
<!-- Accent Pill Badge -->
<span class="inline-flex items-center px-3.5 py-1 rounded-full bg-surface-container-highest/20 text-secondary-fixed font-label-sm text-label-sm uppercase tracking-wider mb-space-md">
          [KONSULTASI LANGSUNG / ESTIMASI PROYEK]
        </span>
<!-- Title -->
<h2 class="font-headline-xl text-headline-xl lg:text-display-lg font-extrabold text-surface-bright tracking-tight leading-tight mb-space-sm">
          Butuh Bantuan untuk Proyek Anda?
        </h2>
<!-- Subtitle -->
<p class="font-body-lg text-body-lg text-inverse-primary/90 max-w-2xl leading-relaxed mb-space-xl">
          Konsultasikan rencana bangun baru atau renovasi hunian Anda langsung bersama tim teknis TUKANG AJA. Kami siap membantu kalkulasi estimasi awal dan rekomendasi solusi terbaik.
        </p>
<!-- CTA Buttons -->
<div class="flex flex-col sm:flex-row items-center justify-center gap-space-md w-full max-w-md">
<!-- WhatsApp Primary Button -->
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-xl bg-secondary hover:bg-on-secondary-container text-surface-bright font-label-lg text-label-lg shadow-lg hover:shadow-xl transition-all font-bold" href="{{ route('kontak') }}">
<svg class="w-5 h-5 fill-current" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M12.031 2C6.495 2 2 6.505 2 12.046c0 1.77.464 3.493 1.346 5.023L2 22l5.093-1.336A10.02 10.02 0 0012.031 22c5.535 0 10.03-4.505 10.03-10.046C22.062 6.505 17.566 2 12.031 2zm0 18.358a8.27 8.27 0 01-4.223-1.154l-.303-.18-3.137.823.837-3.058-.198-.315a8.28 8.28 0 01-1.272-4.428c0-4.582 3.722-8.31 8.296-8.31 4.575 0 8.297 3.728 8.297 8.31 0 4.582-3.722 8.31-8.297 8.31zm4.544-6.223c-.249-.125-1.474-.727-1.703-.81-.228-.084-.395-.125-.561.125-.167.249-.645.81-.79 976-.146.166-.291.187-.54.062a6.897 6.897 0 01-2.023-1.246 7.6 7.6 0 01-1.399-1.743c-.146-.25-.016-.385.108-.509.112-.112.25-.291.374-.437.125-.145.166-.25.25-.415.083-.167.041-.312-.021-.437-.063-.125-.562-1.353-.77-1.852-.203-.487-.41-.42-.562-.428l-.479-.008c-.166 0-.437.062-.666.312-.228.25-.873.853-.873 2.08s.894 2.413 1.019 2.58c.125.166 1.758 2.684 4.258 3.764.595.257 1.06.41 1.423.525.598.19 1.142.163 1.572.099.48-.072 1.474-.603 1.682-1.186.208-.582.208-1.081.146-1.186-.063-.104-.229-.166-.479-.291z"></path>
</svg>
<span>Konsultasi via WhatsApp</span>
</a>
<!-- Secondary Project Form Button -->
<a class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-transparent hover:bg-surface-bright/10 text-surface-bright font-label-lg text-label-lg transition-colors font-semibold" href="{{ route('kontak') }}">
            Kirim Formulir Rencana Proyek
          </a>
</div>
<!-- Working Hours Subtext -->
<p class="font-body-sm text-body-sm text-surface-dim mt-space-sm font-mono">
          [Respon Cepat Jam Kerja: 08.00 - 17.00 WIB]
        </p>
<!-- Trust Indicators Bar -->
<div class="mt-space-lg pt-space-md flex flex-wrap items-center justify-center gap-y-2 gap-x-6 text-inverse-primary/80 font-body-sm text-body-sm text-center">
<span class="inline-flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
            Bebas Biaya Konsultasi Awal
          </span>
<span class="hidden sm:inline text-outline-variant">•</span>
<span class="inline-flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
            Diskusi Kebutuhan Fleksibel
          </span>
<span class="hidden sm:inline text-outline-variant">•</span>
<span class="inline-flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-base">check_circle</span>
            Transparansi Tanpa Komitmen Kaku
          </span>
</div>
</div>
</div>
</section>
</div></main><footer class="w-full bg-tertiary-container text-on-tertiary border-t border-outline/20"><div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg pt-space-2xl pb-space-xl"><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-lg"><div class="lg:col-span-4 flex flex-col gap-space-md"><a href="{{ route('home') }}" class="flex items-center gap-space-sm" aria-label="TUKANG AJA – Beranda"><img alt="TUKANG AJA Wordmark Logo" class="h-8 w-auto object-contain brightness-0 invert" src="{{ asset('images/logo.JPEG') }}" onerror="this.style.visibility='hidden'"/><span class="font-headline-sm text-headline-sm text-on-tertiary tracking-tight">TUKANG AJA</span></a><p class="font-body-md text-body-md text-on-tertiary-container leading-relaxed max-w-sm">Mitra profesional untuk konstruksi, renovasi, dan perbaikan bangunan hunian maupun komersial di Indonesia.</p><div class="flex items-center gap-space-sm pt-space-xs text-on-tertiary-container"><span class="material-symbols-outlined text-[20px]">verified</span><span class="font-label-sm text-label-sm uppercase tracking-wider">Kontraktor Terverifikasi LPJK</span></div></div><div class="lg:col-span-2 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Navigasi</h3><ul class="flex flex-col gap-space-sm"><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}">Beranda</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="tentang-kami" href="{{ route('tentang-kami') }}">Tentang Kami</a></li><li role="none"><a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="layanan" href="{{ route('layanan') }}" aria-current="page">Layanan</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">Portofolio</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">Kontak</a></li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Layanan</h3><ul class="flex flex-col gap-space-sm"><li class="font-body-md text-body-md text-on-tertiary-container">Pembangunan Baru</li><li class="font-body-md text-body-md text-on-tertiary-container">Renovasi Rumah</li><li class="font-body-md text-body-md text-on-tertiary-container">Pengecatan &amp; Finishing</li><li class="font-body-md text-body-md text-on-tertiary-container">Perbaikan Bangunan</li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Kontak</h3><div class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-tertiary-container"><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Alamat:</span> [Alamat Kantor - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Telepon:</span> [08xx-xxxx-xxxx]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Email:</span> [kontak@tukangaja.com - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Jam Operasional:</span> Senin - Sabtu, 08.00 - 17.00 WIB</p></div></div></div><div class="mt-space-2xl pt-space-lg border-t border-outline/20 flex flex-col sm:flex-row items-center justify-between gap-space-md"><p class="font-body-sm text-body-sm text-on-tertiary-container">© 2025 TUKANG AJA. Seluruh hak cipta dilindungi undang-undang.</p><div class="flex items-center gap-space-lg text-on-tertiary-container font-body-sm text-body-sm"><span>Standardisasi K3 Konstruksi</span><span>Garansi Pemeliharaan 90 Hari</span></div></div></div></footer></body></html>