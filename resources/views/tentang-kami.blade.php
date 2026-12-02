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
      <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}">Beranda</a><a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="tentang-kami" href="{{ route('tentang-kami') }}" aria-current="page">Tentang Kami</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">Layanan</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">Portofolio</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">Kontak</a>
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
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-secondary font-bold bg-surface-container rounded-lg" href="{{ route('tentang-kami') }}" aria-current="page" onclick="closeMobileMenu()">Tentang Kami</a>
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-on-surface hover:bg-surface-container rounded-lg transition-colors" href="{{ route('layanan') }}" onclick="closeMobileMenu()">Layanan</a>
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
<!-- SECTION 1: BREADCRUMB & HERO -->
<section class="w-full bg-surface-container-low/60 pt-space-xl pb-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-space-lg">
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}">Beranda</a>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="text-on-surface font-bold">Tentang Kami</span>
</nav>
<!-- Header Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-end mb-space-xl">
<div class="lg:col-span-8 flex flex-col gap-space-sm">
<div class="inline-flex items-center gap-space-xs px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm w-fit uppercase tracking-wider">
<span class="material-symbols-outlined text-[16px]">domain</span>
            PROFIL PERUSAHAAN
          </div>
<h1 class="font-headline-xl text-headline-xl lg:text-display-lg text-on-surface tracking-tight leading-tight">
            Mengenal <span class="text-secondary">TUKANG AJA</span>
</h1>
<p class="font-headline-md text-headline-md text-on-surface-variant font-medium mt-1">
            Dedikasi Menghadirkan Solusi Konstruksi &amp; Renovasi Berkualitas, Transparan, dan Terpercaya
          </p>
</div>
<div class="lg:col-span-4 flex flex-col justify-end">
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
            Hadir sebagai kontraktor eksekutor yang mengutamakan disiplin teknik sipil, kepastian anggaran, dan kontrol kualitas tanpa kompromi untuk seluruh penjuru Indonesia.
          </p>
</div>
</div>
<!-- Architectural Hero Visual with Data-Alt & Floating Badges -->
<div class="relative w-full h-[380px] lg:h-[460px] rounded-xl overflow-hidden shadow-sm">
<img class="w-full h-full object-cover" data-alt="Modern architectural construction site in Jakarta during daytime, master builders and engineers in safety vests and helmets reviewing blueprint schematics beside a concrete structure with precision finishes and clear sunlight, high detail cinematic corporate photograph." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDW4e7rDg-Ye_89GgdtV51Iflgtewwrx3Eqx56OFDDjOTrBbkCqgaOlVbBpv_7lpg1Z_RbfUyT0HX6iIlfERuURcnB9AN1xiwgFK0jXsi9HfTPrro_6YTMMg4OVFk2qcs899nSJGzE4_QlsLB8T6HSa1Sautkk-DGLxOKGrpagFv-gi39CaW1KnG_JYkN9JUvNC-dMi2XERkM4mTHjgJwngevZXi7H-Dlqz6u5-pgjJ"/>
<!-- Architectural Overlay -->
<div class="absolute inset-0 bg-gradient-to-t from-primary-container/85 via-primary-container/30 to-transparent"></div>
<!-- Floating Badges Layer -->
<div class="absolute bottom-space-lg left-space-lg right-space-lg flex flex-wrap items-center justify-between gap-space-md text-white">
<div class="flex flex-wrap items-center gap-space-sm">
<div class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-lowest/95 text-on-surface shadow-sm backdrop-blur-md">
<span class="material-symbols-outlined text-secondary text-[20px]">architecture</span>
<span class="font-label-lg text-label-lg">Standar Eksekusi Presisi</span>
</div>
<div class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-surface-container-lowest/95 text-on-surface shadow-sm backdrop-blur-md">
<span class="material-symbols-outlined text-[#0F766E] text-[20px]">verified</span>
<span class="font-label-lg text-label-lg">Manajemen Proyek Terukur</span>
</div>
</div>
<div class="hidden sm:flex items-center gap-3 px-4 py-2 rounded-lg bg-primary-container/70 backdrop-blur-sm text-surface">
<span class="w-2.5 h-2.5 rounded-full bg-[#EA580C] animate-pulse"></span>
<span class="font-label-md text-label-md tracking-wide">AKREDITASI K3 &amp; TEKNIS LPJK</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 2: COMPANY PROFILE -->
<section class="w-full bg-surface-container-lowest py-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
<!-- Left Column: Story & Narrative -->
<div class="lg:col-span-7 flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Komitmen Keandalan</span>
<h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">
              Menjembatani Cita-Cita Hunian dengan Integritas Struktural Nyata
            </h2>
</div>
<div class="flex flex-col gap-space-md font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
<p>
              TUKANG AJA lahir dari kesadaran mendalam akan kebutuhan pemilik properti di Indonesia terhadap mitra kontraktor yang jujur, tepat waktu, dan memiliki kapabilitas manajemen yang modern. Kami menepis pola kerja informal tanpa jaminan dengan memperkenalkan tata kelola konstruksi yang akuntabel.
            </p>
<p>
              Setiap rancangan arsitektur diwujudkan melalui pengawasan mandor tersertifikasi, pemilihan material yang sesuai spesifikasi teknis, serta pelaporan progres harian berbasis dokumentasi riil. Kami percaya bangunan yang kokoh berawal dari transparansi proses dan dedikasi pada detail terkecil.
            </p>
</div>
<!-- Feature Highlight Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md pt-space-xs">
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shadow-sm">
<span class="material-symbols-outlined text-[20px]">request_quote</span>
</div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Perencanaan Terukur &amp; RAB Transparan</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Rincian estimasi material dan jasa tanpa biaya terselubung.</p>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shadow-sm">
<span class="material-symbols-outlined text-[20px]">engineering</span>
</div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Tenaga Ahli Berpengalaman</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Mandor dan tukang ahli spesialis dengan rekam jejak teruji.</p>
</div>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shadow-sm">
<span class="material-symbols-outlined text-[20px]">verified_user</span>
</div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold mt-1">Garansi Pemeliharaan 90 Hari</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Perlindungan pasca-serah terima untuk kepuasan menyeluruh.</p>
</div>
</div>
</div>
<!-- Right Column: Engineering Visual & Floating Highlight -->
<div class="lg:col-span-5 relative mt-space-lg lg:mt-0">
<div class="relative w-full h-[420px] rounded-xl overflow-hidden shadow-sm">
<img class="w-full h-full object-cover" data-alt="Indonesian civil engineering professionals in safety vests discussing structural blue-prints at a contemporary modern residential construction build site, warm natural daylight, professional corporate atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCCwAOGsBsKfXRadLyT0HfqgBwNIwfYzLrjp44hJ2d7XI3466oK0KAEJxYJHjHDyrAg6AmCpNpuRN1HcLRU4egIrEoJgxNTgV_gUBa-09yv69iCvo0gnE40kcjks7v1OFlGeViC5tGFS0JiGJBwmqiWsug53sJGrpFHTm6j_SSsjyHmSumhKpW5BQKrwvY5MQJu1qzbEQTIlm7C_VF-80r9CxjTtv8PyjY1zCsyYcUL"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary-container/60 via-transparent to-transparent"></div>
</div>
<!-- Floating Info Card -->
<div class="absolute -bottom-6 -left-4 sm:left-4 right-4 sm:right-auto max-w-xs p-space-md rounded-xl bg-surface-container-lowest shadow-md flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[28px]">health_and_safety</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Fokus K3 &amp; Ketelitian</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Nol kecelakaan kerja dengan kepatuhan standar keselamatan sipil.</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 3: COMPANY HISTORY / TIMELINE -->
<section class="w-full bg-surface-container-low/50 py-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-2xl">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Latar Belakang Perjalanan</span>
<h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">
            Tonggak Perkembangan &amp; Dedikasi Berkelanjutan
          </h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">
            Jejak langkah TUKANG AJA dalam membangun reputasi sebagai mitra konstruksi terpercaya di sektor properti hunian dan komersial.
          </p>
</div>
<div class="px-3 py-1.5 rounded-lg bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm self-start md:self-auto flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px]">edit_note</span>
          Milestone Dapat Disesuaikan (Placeholder)
        </div>
</div>
<!-- Timeline Bento Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Milestone 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between h-full relative">
<div class="flex items-center justify-between mb-space-md">
<span class="px-3 py-1 rounded-full bg-secondary text-on-secondary font-label-md text-label-md font-bold">
              [Tahun Awal - 2020]
            </span>
<span class="font-label-sm text-label-sm text-on-surface-variant tracking-wider uppercase font-semibold">Fase Pendirian</span>
</div>
<div class="flex flex-col gap-space-xs mb-space-lg">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Pendirian &amp; Proyek Residensial Perdana</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Memulai operasional terpadu dengan fokus pengerjaan renovasi rumah tinggal di wilayah Jabodetabek, membuktikan ketepatan serah terima dan transparansi material.
            </p>
</div>
<div class="pt-space-md bg-surface-container-low/60 -mx-space-lg -mb-space-lg px-space-lg pb-space-md rounded-b-xl flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px] text-secondary">check_circle</span>
<span>[Catatan Editable: 45+ Rumah Selesai Tepat Waktu]</span>
</div>
</div>
<!-- Milestone 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between h-full relative">
<div class="flex items-center justify-between mb-space-md">
<span class="px-3 py-1 rounded-full bg-primary-container text-white font-label-md text-label-md font-bold">
              [Tahun Ekspansi - 2022]
            </span>
<span class="font-label-sm text-label-sm text-on-surface-variant tracking-wider uppercase font-semibold">Skala Komersial</span>
</div>
<div class="flex flex-col gap-space-xs mb-space-lg">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Ekspansi Renovasi Ruko &amp; Ruang Komersial</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Memperluas portofolio ke ranah komersial, peremajaan kantor cabang, kafe, serta perbaikan struktural dengan implementasi manajemen jadwal ketat.
            </p>
</div>
<div class="pt-space-md bg-surface-container-low/60 -mx-space-lg -mb-space-lg px-space-lg pb-space-md rounded-b-xl flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px] text-secondary">check_circle</span>
<span>[Catatan Editable: Penambahan Divisi Estimator RAB]</span>
</div>
</div>
<!-- Milestone 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between h-full relative">
<div class="flex items-center justify-between mb-space-md">
<span class="px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md font-bold">
              [Fase Terkini - Sekarang]
            </span>
<span class="font-label-sm text-label-sm text-on-surface-variant tracking-wider uppercase font-semibold">Sistem Modern</span>
</div>
<div class="flex flex-col gap-space-xs mb-space-lg">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Integrasi Sistem Digital &amp; Garansi 90 Hari</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Standardisasi kontrak digital, jurnal harian proyek berbasis foto riil, dan komitmen garansi pemeliharaan pasca serah terima untuk kepuasan total.
            </p>
</div>
<div class="pt-space-md bg-surface-container-low/60 -mx-space-lg -mb-space-lg px-space-lg pb-space-md rounded-b-xl flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px] text-secondary">check_circle</span>
<span>[Catatan Editable: Pelayanan Kontrak Terpadu Nasional]</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 4: VISI & MISI -->
<section class="w-full bg-surface-container-lowest py-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="text-center max-w-3xl mx-auto mb-space-2xl flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Arah &amp; Prinsip</span>
<h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Visi &amp; Misi Perusahaan</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">Pedoman fundamental yang mengarahkan setiap paku yang dipasang dan setiap batu bata yang disusun.</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
<!-- Visi Card -->
<div class="lg:col-span-5 p-space-xl rounded-xl bg-primary-container text-white flex flex-col justify-between shadow-sm relative overflow-hidden">
<div class="absolute -right-8 -bottom-8 opacity-5 text-white">
<span class="material-symbols-outlined text-[200px]">visibility</span>
</div>
<div class="flex flex-col gap-space-md relative z-10">
<div class="w-12 h-12 rounded-lg bg-[#EA580C] text-white flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">flag</span>
</div>
<span class="font-label-md text-label-md uppercase tracking-widest text-[#FFDBCE]">Visi Utama</span>
<h3 class="font-headline-lg text-headline-lg font-bold leading-snug">
              Menjadi mitra konstruksi dan renovasi pilihan utama di Indonesia yang dikenal atas integritas, kualitas pengerjaan presisi, dan kepuasan pelanggan berkelanjutan.
            </h3>
</div>
<div class="pt-space-xl relative z-10 flex items-center gap-space-sm text-surface-container-high/80 font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[20px] text-[#EA580C]">verified</span>
<span>Standar Pengerjaan Tepat Waktu &amp; Mutu Terjamin</span>
</div>
</div>
<!-- Misi Card -->
<div class="lg:col-span-7 p-space-xl rounded-xl bg-surface-container-low shadow-sm flex flex-col justify-between">
<div class="flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest text-secondary flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-[22px]">rocket_launch</span>
</div>
<span class="font-label-lg text-label-lg text-secondary font-bold uppercase tracking-wider">Misi Pelaksanaan</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Empat Pilar Tindakan Nyata Kami:</h3>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md mt-space-xs">
<!-- Pillar 1 -->
<div class="p-space-md rounded-lg bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<div class="flex items-center gap-2">
<span class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold flex items-center justify-center shrink-0">1</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Kualitas Material &amp; Eksekusi</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Menyediakan layanan konstruksi dan renovasi dengan standar mutu material teruji dan ketelitian eksekusi terbaik.
                </p>
</div>
<!-- Pillar 2 -->
<div class="p-space-md rounded-lg bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<div class="flex items-center gap-2">
<span class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold flex items-center justify-center shrink-0">2</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Transparansi RAB &amp; Waktu</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Menjunjung transparansi anggaran biaya (RAB) terperinci dan kepatuhan penuh terhadap jadwal target pengerjaan.
                </p>
</div>
<!-- Pillar 3 -->
<div class="p-space-md rounded-lg bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<div class="flex items-center gap-2">
<span class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold flex items-center justify-center shrink-0">3</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Pengembangan Tenaga Ahli</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Mengembangkan tenaga kerja konstruksi yang terampil, terlatih, berdisiplin tinggi, dan paham standar keselamatan kerja.
                </p>
</div>
<!-- Pillar 4 -->
<div class="p-space-md rounded-lg bg-surface-container-lowest shadow-sm flex flex-col gap-2">
<div class="flex items-center gap-2">
<span class="w-6 h-6 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold flex items-center justify-center shrink-0">4</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Komunikasi Proaktif</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Mengutamakan komunikasi harian proaktif serta solusi teknis yang tepat sasaran bagi setiap pemilik properti.
                </p>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 5: CORE VALUES -->
<section class="w-full bg-surface-container-low/40 py-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="flex flex-col gap-space-xs max-w-2xl mb-space-2xl">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Prinsip Kerja</span>
<h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Nilai-Nilai Utama Perusahaan</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">Fondasi etika kerja yang dipegang teguh oleh setiap tim lapangan maupun manajemen TUKANG AJA.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- 1. Quality -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">verified</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">01 / MUTU</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Quality (Kualitas)</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Standar pengerjaan rapi, pemilihan material bersertifikasi, serta kontrol pengawasan ketat tanpa kompromi di setiap tingkatan.
            </p>
</div>
<div class="mt-space-md pt-space-sm flex items-center gap-1.5 text-secondary font-label-md text-label-md font-semibold">
<span>Presisi Konstruksi</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- 2. Trust -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">handshake</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">02 / INTEGRITAS</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Trust (Kepercayaan)</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Transparansi total pada setiap kalkulasi biaya, spesifikasi material riil, hingga pelaporan progres harian tanpa manipulasi.
            </p>
</div>
<div class="mt-space-md pt-space-sm flex items-center gap-1.5 text-secondary font-label-md text-label-md font-semibold">
<span>Transparansi Biaya</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- 3. Professionalism -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">badge</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">03 / DISIPLIN</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Professionalism</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Komitmen ketat terhadap jadwal pengerjaan, supervisi mandor harian, serta penerapan standar keselamatan kerja K3 di lapangan.
            </p>
</div>
<div class="mt-space-md pt-space-sm flex items-center gap-1.5 text-secondary font-label-md text-label-md font-semibold">
<span>SOP Standar K3</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
<!-- 4. Customer Focus -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div class="flex flex-col gap-space-sm">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">support_agent</span>
</div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">04 / KEMITRAAN</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Customer Focus</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Mendengarkan secara aktif kebutuhan spesifik dan menghadirkan solusi struktural maupun arsitektural yang sesuai harapan klien.
            </p>
</div>
<div class="mt-space-md pt-space-sm flex items-center gap-1.5 text-secondary font-label-md text-label-md font-semibold">
<span>Solusi Terarah</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 6: MANAGEMENT & TEAM DOSSIERS -->
<section class="w-full bg-surface-container-lowest py-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-2xl">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Sumber Daya Manusia</span>
<h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">Tim Profesional di Balik TUKANG AJA</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">Didukung oleh perencana, pengawas, dan mandor yang berdedikasi menjaga kualitas konstruksi.</p>
</div>
<div class="px-3 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm self-start md:self-auto flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-secondary">person_pin</span>
          [Data Profil Tim Representatif / Editable]
        </div>
</div>
<!-- 4 Team Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Team 1 -->
<div class="rounded-xl bg-surface-container-low overflow-hidden shadow-sm flex flex-col justify-between group hover:shadow-md transition-shadow">
<div class="relative w-full h-64 overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Professional Indonesian male construction project director in navy blazer and safety helmet with blueprints in a bright modern office setting, friendly and authoritative portrait photography." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDf5GupRErllWFU5eKyxdCXJ5Xxs0SYjUW10KCfO3gn6-qU_8e7yJG5d_7VzzEPTsK7nWQC9M1vsMltVy_0Mx4KibbXi9BT4Gp48v3bI39YIi6nVgycuXd4FnHW46XSMnSvIXp5_a7dGs1kueif8vyOLK2iGgqF_l6gofJSPQDLXBvZJRR5NptLXd-fz1olyB9Mcm51CpkT_PG_kJg7jRuHI19r5nvF8afcdlNC8CHi"/>
<div class="absolute top-3 right-3 px-2 py-1 rounded bg-primary-container/85 text-surface font-label-sm text-label-sm">
              [Pimpinan]
            </div>
</div>
<div class="p-space-md flex flex-col gap-space-xs flex-grow justify-between">
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Project Director</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">[Nama Pimpinan / Direktur Operasional - Placeholder]</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                Bertanggung jawab penuh atas tata kelola mutu, kepatuhan teknis, dan integrasi strategis seluruh proyek.
              </p>
</div>
<div class="pt-space-sm mt-space-sm flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<span>Pengalaman 12+ Thn</span>
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
</div>
</div>
<!-- Team 2 -->
<div class="rounded-xl bg-surface-container-low overflow-hidden shadow-sm flex flex-col justify-between group hover:shadow-md transition-shadow">
<div class="relative w-full h-64 overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Indonesian female principal architect looking at floor plans on a wooden desk, wearing professional attire and glasses, studio lighting with architectural models in background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8BIDlOt4GQJP8Y3kM8Bk30mrSmtE7u8Mn7pRa3eA-GA2kdMHdGZQqb3pgxkbt-9pYfGOOfveIVs-Mjsha2_3MRGTMNzWlLW0h35Mp7VG3ZTRJqVZdCgxOH-R7prx7yTmTina7sW-hMYVA3ikYaeDSn9TN6WsZoIk0Wf1ahP8nSRKgqTkRjZ7YMHkj5Dm6H4_ZpyeHBi2BCQtKyNav03QCAml4fKczJ_J_oOcUaSS3"/>
<div class="absolute top-3 right-3 px-2 py-1 rounded bg-primary-container/85 text-surface font-label-sm text-label-sm">
              [Perencana]
            </div>
</div>
<div class="p-space-md flex flex-col gap-space-xs flex-grow justify-between">
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Lead Architecture &amp; Planning</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">[Nama Principal Architect - Placeholder]</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                Mengarahkan estetika tata ruang, pemilihan spesifikasi material ramah lingkungan, dan efisiensi sirkulasi.
              </p>
</div>
<div class="pt-space-sm mt-space-sm flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<span>IAI Certified</span>
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
</div>
</div>
<!-- Team 3 -->
<div class="rounded-xl bg-surface-container-low overflow-hidden shadow-sm flex flex-col justify-between group hover:shadow-md transition-shadow">
<div class="relative w-full h-64 overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Experienced Indonesian site construction manager on active residential building site, wearing yellow safety hardhat and high-visibility vest, holding digital tablet for inspection." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCMSvWZfbZ6qdNecLsVWNzoq7we_lw3dFy5UqEC9-2LoM1uvH7HZr8JuEl1-Nmr_Stfr7i0z9UgD_iKR_OzqjapaJg1kFaBcIlU_Aa7lyMSV4JUo5Ns87Qn136EcZUUT2d57qZ6WY94r1E00Rq6iMV3Yak-IhyVk2jv4h4Rr2h27CX39kRR5vaq_P5T94yNYBjoDtMM2QwwNTEYLPJYhjOCodo3zKA2BFsDRqNgSACS"/>
<div class="absolute top-3 right-3 px-2 py-1 rounded bg-primary-container/85 text-surface font-label-sm text-label-sm">
              [Pengawas]
            </div>
</div>
<div class="p-space-md flex flex-col gap-space-xs flex-grow justify-between">
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Site Construction Manager</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">[Nama Site Manager - Placeholder]</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                Mengawasi pengerjaan tukang harian, verifikasi mutu pasangan dinding, dan penerapan prosedur K3 langsung.
              </p>
</div>
<div class="pt-space-sm mt-space-sm flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<span>Sertifikasi Ahli K3</span>
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
</div>
</div>
<!-- Team 4 -->
<div class="rounded-xl bg-surface-container-low overflow-hidden shadow-sm flex flex-col justify-between group hover:shadow-md transition-shadow">
<div class="relative w-full h-64 overflow-hidden bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Indonesian civil quantity surveyor engineer working on financial cost calculation software and architectural drafts in a clean engineering office, confident smile." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfnBJtKNVvTuu3SK3f9eoioBcbgrnfDcOMSst13drZzeMVTFlytwqOtijZ64t4BORa4GmkYq9G-_fdkUWxK1UvKc8bWaLwCk5pCd4Arhi387lLaLzLm_53QNbMkgC0RCumFrnWhxpkSMfdo5AjyeIreim_m5wnqsX0AjtrGyexbtr_2daVBMf_EzTawcGxovS9CFfrf7BrjcMdGreL30-b_L2Ao3nWGkgTmTXk32zM"/>
<div class="absolute top-3 right-3 px-2 py-1 rounded bg-primary-container/85 text-surface font-label-sm text-label-sm">
              [Estimator]
            </div>
</div>
<div class="p-space-md flex flex-col gap-space-xs flex-grow justify-between">
<div class="flex flex-col gap-1">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider">Senior Estimator &amp; RAB</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">[Nama Estimator Biaya - Placeholder]</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                Menyusun rincian rencana anggaran biaya (RAB) yang transparan, akurat, dan sesuai dengan anggaran pemilik hunian.
              </p>
</div>
<div class="pt-space-sm mt-space-sm flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<span>Kalkulasi Akurat</span>
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 7: CALL TO ACTION (CTA) -->
<section class="w-full bg-surface-container-lowest pb-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="rounded-2xl bg-tertiary-container text-white p-space-xl lg:p-space-2xl shadow-xl relative overflow-hidden">
<!-- Structural background accents -->
<div class="absolute -right-16 -top-16 w-96 h-96 rounded-full bg-[#EA580C]/10 blur-3xl pointer-events-none"></div>
<div class="absolute -left-16 -bottom-16 w-96 h-96 rounded-full bg-surface-container-high/5 blur-3xl pointer-events-none"></div>
<div class="relative z-10 max-w-3xl flex flex-col gap-space-md">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-lowest/15 text-[#FFDBCE] font-label-sm text-label-sm w-fit">
<span class="material-symbols-outlined text-[16px]">calendar_today</span>
            KONSULTASI AWAL GRATIS &amp; SURVEI LOKASI
          </div>
<h2 class="font-headline-xl text-headline-xl lg:text-display-lg text-white font-extrabold tracking-tight leading-tight">
            Mari Wujudkan Proyek Anda Bersama Kami
          </h2>
<p class="font-body-xl text-body-xl text-on-tertiary-container max-w-2xl leading-relaxed">
            Konsultasikan gagasan pembangunan atau renovasi hunian Anda. Tim TUKANG AJA siap memberikan solusi perencanaan teknis, visualisasi, dan estimasi biaya yang terukur secara transparan.
          </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-md">
<a class="inline-flex items-center justify-center h-12 px-8 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-label-lg text-label-lg shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#EA580C]/50 gap-2" data-path="konsultasi-sekarang" href="{{ route('kontak') }}">
<span>Konsultasi Sekarang</span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</a>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">
<span class="material-symbols-outlined text-[20px]">call</span>
<span>Hubungi Kontak Kami</span>
</a>
</div>
</div>
</div>
</div>
</section>
</div></main><footer class="w-full bg-tertiary-container text-on-tertiary border-t border-outline/20"><div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg pt-space-2xl pb-space-xl"><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-lg"><div class="lg:col-span-4 flex flex-col gap-space-md"><a href="{{ route('home') }}" class="flex items-center gap-space-sm" aria-label="TUKANG AJA – Beranda"><img alt="TUKANG AJA Wordmark Logo" class="h-8 w-auto object-contain brightness-0 invert" src="{{ asset('images/logo.JPEG') }}" onerror="this.style.visibility='hidden'"/><span class="font-headline-sm text-headline-sm text-on-tertiary tracking-tight">TUKANG AJA</span></a><p class="font-body-md text-body-md text-on-tertiary-container leading-relaxed max-w-sm">Mitra profesional untuk konstruksi, renovasi, dan perbaikan bangunan hunian maupun komersial di Indonesia.</p><div class="flex items-center gap-space-sm pt-space-xs text-on-tertiary-container"><span class="material-symbols-outlined text-[20px]">verified</span><span class="font-label-sm text-label-sm uppercase tracking-wider">Kontraktor Terverifikasi LPJK</span></div></div><div class="lg:col-span-2 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Navigasi</h3><ul class="flex flex-col gap-space-sm"><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}">Beranda</a></li><li role="none"><a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="tentang-kami" href="{{ route('tentang-kami') }}" aria-current="page">Tentang Kami</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">Layanan</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">Portofolio</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">Kontak</a></li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Layanan</h3><ul class="flex flex-col gap-space-sm"><li class="font-body-md text-body-md text-on-tertiary-container">Pembangunan Baru</li><li class="font-body-md text-body-md text-on-tertiary-container">Renovasi Rumah</li><li class="font-body-md text-body-md text-on-tertiary-container">Pengecatan &amp; Finishing</li><li class="font-body-md text-body-md text-on-tertiary-container">Perbaikan Bangunan</li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Kontak</h3><div class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-tertiary-container"><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Alamat:</span> [Alamat Kantor - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Telepon:</span> [08xx-xxxx-xxxx]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Email:</span> [kontak@tukangaja.com - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Jam Operasional:</span> Senin - Sabtu, 08.00 - 17.00 WIB</p></div></div></div><div class="mt-space-2xl pt-space-lg border-t border-outline/20 flex flex-col sm:flex-row items-center justify-between gap-space-md"><p class="font-body-sm text-body-sm text-on-tertiary-container">© 2025 TUKANG AJA. Seluruh hak cipta dilindungi undang-undang.</p><div class="flex items-center gap-space-lg text-on-tertiary-container font-body-sm text-body-sm"><span>Standardisasi K3 Konstruksi</span><span>Garansi Pemeliharaan 90 Hari</span></div></div></div></footer></body></html>