<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&amp;family=Inter:wght@400;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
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
      <a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="beranda" href="{{ route('home') }}" aria-current="page">Beranda</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="tentang-kami" href="{{ route('tentang-kami') }}">Tentang Kami</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">Layanan</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">Portofolio</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">Kontak</a>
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
      
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-secondary font-bold bg-surface-container rounded-lg" href="{{ route('home') }}" aria-current="page" onclick="closeMobileMenu()">Beranda</a>
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-on-surface hover:bg-surface-container rounded-lg transition-colors" href="{{ route('tentang-kami') }}" onclick="closeMobileMenu()">Tentang Kami</a>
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
<!-- SECTION 1: HERO SECTION -->
<section class="relative w-full bg-surface-container-lowest overflow-hidden">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg py-space-xl lg:py-space-2xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
<!-- Text Column -->
<div class="lg:col-span-7 flex flex-col gap-space-lg z-10">
<div class="inline-flex items-center gap-space-xs self-start px-3 py-1 rounded-full bg-surface-container text-on-surface">
<span class="material-symbols-outlined text-[16px] text-[#EA580C]">verified</span>
<span class="font-label-sm text-label-sm tracking-wider uppercase">Standar Kontraktor Presisi &amp; Tepercaya</span>
</div>
<h1 class="font-display-lg text-display-lg-mobile lg:text-display-lg text-on-surface tracking-tight">
            Solusi Konstruksi dan Renovasi untuk <span class="text-[#EA580C]">Hunian Impian</span> Anda
          </h1>
<p class="font-body-xl text-body-lg lg:text-body-xl text-on-surface-variant max-w-xl leading-relaxed">
            Wujudkan kebutuhan pembangunan dan renovasi Anda bersama TUKANG AJA.
          </p>
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-md pt-space-xs">
<a class="inline-flex items-center justify-center gap-space-sm h-12 px-8 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-label-lg text-label-lg shadow-md hover:shadow-lg transition-all" data-path="konsultasi-sekarang" href="{{ route('kontak') }}">
<span>Konsultasi Sekarang</span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</a>
<a class="inline-flex items-center justify-center gap-space-sm h-12 px-7 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg transition-all" href="{{ route('layanan') }}">
<span>Lihat Layanan</span>
<span class="material-symbols-outlined text-[20px]">expand_more</span>
</a>
</div>
<!-- Micro specs / meta strip -->
<div class="grid grid-cols-3 gap-space-md pt-space-md mt-space-md">
<div class="flex flex-col">
<span class="font-headline-md text-headline-md text-on-surface font-bold">100%</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">RAB Transparan</span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md text-on-surface font-bold">90 Hari</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Garansi Pemeliharaan</span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md text-on-surface font-bold">K3</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Standar Keselamatan</span>
</div>
</div>
</div>
<!-- Visual Column -->
<div class="lg:col-span-5 relative">
<div class="relative w-full aspect-[4/5] rounded-xl overflow-hidden shadow-xl bg-surface-container">
<img alt="Hunian Impian Modern Tropis Indonesia" class="w-full h-full object-cover" data-alt="Modern tropical luxury house exterior facade in Jakarta Indonesia. Clean architectural lines, textured exposed concrete, refined teak wood louvers, elegant warm architectural ambient downlights, manicured tropical courtyard garden, dusk aesthetic with deep navy blue twilight sky, ultra high-end architectural photography style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuANHG2Aq_y17xvnLoLzQiHvyAqK8XX95n5S46BNIalvaCjtBL5ZYpyNpmfJwGb1DDDiF8g22IpWm4aeeq3QqcEfD97KVlkuJJY6JmprEsKPKfn8Q6Wt2Op2Xc-sxKTe9KFmCEIaGYPYNBquy_78ucFei_GoR7yRhbnX6ZDhxy27qpn_kbEcAcz38o6kZIM99_yJb98s-k7rfx8JXgr0Xs44KjBUilfRSxLxM4OmaOMo"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent"></div>
<!-- Technical Blueprint Badge Overlay -->
<div class="absolute bottom-4 left-4 right-4 p-space-md bg-surface-container-lowest/95 backdrop-blur-md rounded-lg shadow-md flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-[#EA580C]">
<span class="material-symbols-outlined text-[22px]">architecture</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">Spesifikasi Standar SNI</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Kalkulasi Struktur Akurat</span>
</div>
</div>
<span class="font-label-sm text-label-sm text-[#EA580C] px-2.5 py-1 bg-secondary-fixed/50 rounded uppercase font-bold">Terverifikasi</span>
</div>
</div>
</div>
</div>
</div>
<!-- Trust Highlights Bar -->
<div class="w-full bg-surface-container-low py-space-md shadow-sm">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest shadow-sm">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-[#EA580C] shrink-0">
<span class="material-symbols-outlined text-[20px]">receipt_long</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Transparansi Biaya &amp; RAB</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Rincian material, volume, dan tarif jelas</span>
</div>
</div>
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest shadow-sm">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-[#EA580C] shrink-0">
<span class="material-symbols-outlined text-[20px]">engineering</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Mandor &amp; Tukang Terlatih</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Tenaga ahli berpengalaman &amp; tersupervisi</span>
</div>
</div>
<div class="flex items-center gap-space-sm p-space-sm rounded-lg bg-surface-container-lowest shadow-sm">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-[#EA580C] shrink-0">
<span class="material-symbols-outlined text-[20px]">calendar_clock</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Jadwal Pengerjaan Terukur</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Target milestone progres mingguan tertulis</span>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 2: COMPANY INTRODUCTION -->
<section class="w-full py-space-2xl bg-surface">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
<!-- Visual Presentation -->
<div class="lg:col-span-6 relative">
<div class="relative w-full aspect-[4/3] rounded-xl overflow-hidden shadow-lg bg-surface-container">
<img alt="Pengawasan Konstruksi TUKANG AJA" class="w-full h-full object-cover" data-alt="Professional Indonesian structural civil engineers and site supervisor holding blueprint roll on an active contemporary high-end residential renovation site. Clear sunny day, proper safety helmets, high-visibility vests, structured scaffolding in background, disciplined corporate construction environment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5Mrmv14_GV6Ff_22TV-F8O7ZFRABzfcEHGoA1iqCYOs8dilBqZayrVmvA0kjaPbrWajf4QsVuLvYwvXusdbzHhDAQCCp0a3Kp2MT7SUDgDWbHj3tmyUc39nqLT5UejJCKldBFVZWihHi7OoMcvUyCi0mreA_4-eBlVQeYv1k11HPVDwa4ghhE5VkflfEpY8sZWLn2jDCY3ox6qLHz5NsXRavRwszudfmOyE9ZKkkO"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/60 via-transparent to-transparent"></div>
<div class="absolute top-4 left-4 inline-flex items-center gap-space-xs px-3 py-1.5 rounded bg-surface-container-lowest/90 backdrop-blur-md shadow-sm">
<span class="w-2 h-2 rounded-full bg-[#EA580C]"></span>
<span class="font-label-sm text-label-sm text-on-surface uppercase tracking-wider font-bold">Standar Kualitas &amp; Ketelitian</span>
</div>
</div>
<!-- Subtle offset accent box -->
<div class="hidden sm:flex absolute -bottom-6 -right-6 p-space-md bg-surface-container-lowest rounded-xl shadow-xl max-w-xs flex-col gap-space-xs z-10">
<div class="flex items-center gap-space-xs text-[#EA580C]">
<span class="material-symbols-outlined text-[20px]">domain_verification</span>
<span class="font-label-sm text-label-sm uppercase font-bold tracking-wider">Garansi Mutu Kerja</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pemeriksaan berlapis di setiap tahapan serah terima pekerjaan struktural.</p>
</div>
</div>
<!-- Narrative Column -->
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-[#EA580C] uppercase tracking-widest font-bold">TENTANG TUKANG AJA</span>
<h2 class="font-headline-xl text-headline-xl-mobile lg:text-headline-xl text-on-surface font-bold tracking-tight">
              Mitra Terpercaya Membangun dan Memperbaharui Properti Anda
            </h2>
</div>
<p class="font-body-lg text-body-md lg:text-body-lg text-on-surface-variant leading-relaxed">
            TUKANG AJA adalah perusahaan jasa konstruksi dan renovasi di Indonesia yang berdedikasi menghadirkan solusi pembangunan properti dengan prinsip keandalan, perencanaan struktural matang, material berkualitas tinggi, serta komunikasi transparan di setiap fase proyek.
          </p>
<div class="flex flex-col gap-space-sm pt-space-xs">
<div class="flex items-start gap-space-sm">
<div class="w-6 h-6 rounded-full bg-surface-container flex items-center justify-center text-[#EA580C] shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[16px]">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Estimasi dan Rencana Anggaran Biaya (RAB) yang transparan</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Menghindari biaya tak terduga dengan rincian material tertera jelas sejak awal.</span>
</div>
</div>
<div class="flex items-start gap-space-sm">
<div class="w-6 h-6 rounded-full bg-surface-container flex items-center justify-center text-[#EA580C] shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[16px]">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Pengawasan pengerjaan secara berkala</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Mandor dan tim pengawas memastikan eksekusi lapangan sesuai gambar kerja.</span>
</div>
</div>
<div class="flex items-start gap-space-sm">
<div class="w-6 h-6 rounded-full bg-surface-container flex items-center justify-center text-[#EA580C] shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[16px]">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Pemilihan material teruji dan bermutu</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Hanya menggunakan bahan bangunan standar industri dari penyuplai kredibel.</span>
</div>
</div>
</div>
<div class="pt-space-sm">
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="tentang-kami" href="{{ route('tentang-kami') }}">
<span>Pelajari Lebih Lanjut Tentang Kami</span>
<span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 3: OUR SERVICES (LAYANAN KAMI) -->
<section class="w-full py-space-2xl bg-surface-container-low" id="layanan">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg flex flex-col gap-space-xl">
<!-- Section Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-sm text-label-sm text-[#EA580C] uppercase tracking-widest font-bold">LAYANAN KAMI</span>
<h2 class="font-headline-xl text-headline-xl-mobile lg:text-headline-xl text-on-surface font-bold tracking-tight">
            Solusi Lengkap Konstruksi Sesuai Kebutuhan Anda
          </h2>
<p class="font-body-lg text-body-md lg:text-body-lg text-on-surface-variant">
            Layanan komprehensif end-to-end dari tahap perancangan awal, eksekusi sipil struktural, hingga sentuhan interior siap huni.
          </p>
</div>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">
<span>Semua Katalog Layanan</span>
<span class="material-symbols-outlined text-[18px]">north_east</span>
</a>
</div>
<!-- 4 Services Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Service Card 1 -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow group">
<div class="relative w-full h-48 bg-surface-container overflow-hidden">
<img alt="Layanan Pembangunan Baru" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Modern residential building construction site in progress in Indonesia. Structural steel reinforced concrete columns, wooden formwork, precise brick masonry work under natural sunlight, professional construction site ambiance." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1n9SP6dDgq-oMS2croST5AJ7X9ctqp-k3T3Pi-9pFECFp2WvLNi3W_J2LHHdEkU_dQz9dJdd5T7kCUJgC9klcWByWAY4_yWcdDcEZpOlNEHSKzgIL4HuYlwLB78T8VA5YNF_7XFDlSvRv6rybL96bubFKQZlufcC6Rr7Ouh66uzUq6UiAV3Ql-c2z3Mf3dYapTLrcWiFJqjsbSeKf6aTOH9iIafHdzhEG_ZBgC5SV"/>
<div class="absolute top-3 left-3 px-2.5 py-1 rounded bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm font-bold">
              01 / STRUKTUR
            </div>
</div>
<div class="p-space-lg flex flex-col flex-1 justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pembangunan</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Pembangunan rumah tinggal, ruko, dan bangunan baru dari tahap fondasi hingga serah terima kunci dengan pengawasan ketat.
              </p>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Pondasi &amp; Struktur</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Desain Arsitektur</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Manajemen Proyek</span>
</div>
</div>
<div class="pt-space-xs">
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">
<span>Detail Layanan</span>
<span class="material-symbols-outlined text-[16px] transition-transform group-hover/link:translate-x-1">arrow_forward</span>
</a>
</div>
</div>
</div>
<!-- Service Card 2 -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow group">
<div class="relative w-full h-48 bg-surface-container overflow-hidden">
<img alt="Layanan Renovasi Rumah" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Interior transformation and home remodeling renovation in a contemporary Indonesian house. Elegant open space living room with natural oak wood finishes, expansive glass sliding doors opening to patio, warm indoor lighting, impeccable craftsmanship." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrPO7nyGr_FY0fnnV-ld3mu7vOlHZH6dTgTeyaDZNwzJce_TET_D5jb0hhLo_qVHI9OT7BUyzYyJwXwnPew_G-e5BGm_-R7mQTbSXpCPZMu33q-wnY3DleMZ637rcm82l9T_PG9_cqJE7enEezlf8EBUGx-PENXSB_t3achrcYMqPDgwNSrVfPXt2uWXj2LrOPOsjITEbXq9iwNN5IchM1MUrkDbX8SUPGzx-GEzJi"/>
<div class="absolute top-3 left-3 px-2.5 py-1 rounded bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm font-bold">
              02 / PEMBARUAN
            </div>
</div>
<div class="p-space-lg flex flex-col flex-1 justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Renovasi</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Pembaruan tata ruang, penambahan lantai, modernisasi fasad rumah, dan peremajaan interior untuk hunian yang lebih nyaman.
              </p>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Fasad &amp; Eksterior</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Tata Ulang Ruang</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Renovasi Atap</span>
</div>
</div>
<div class="pt-space-xs">
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">
<span>Detail Layanan</span>
<span class="material-symbols-outlined text-[16px] transition-transform group-hover/link:translate-x-1">arrow_forward</span>
</a>
</div>
</div>
</div>
<!-- Service Card 3 -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow group">
<div class="relative w-full h-48 bg-surface-container overflow-hidden">
<img alt="Layanan Pengecatan dan Finishing" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Interior architectural finishing process. Worker applying smooth satin neutral wall paint, flawless seamless large format Italian porcelain floor tiles installation, straight laser-aligned ceiling shadow lines, premium craftsmanship in progress." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBumqKNVrzXGvLHKWwC4DQCPYXbMITEWKRXqXIVS7s3__bP2Vx6SXtrwvK9yvm5H4GXS_lS1BzbTG3aaYXrMn84bgSY9xHiRIH89oUq5r--SouvOWERBcdEfIJ3vN46QeAIAWHaeyOZCGr-wmu15P1R_joQmUM2wZG1t15BL7brEAAIIQnmTKLCxv-oLSidPSf2DvnUsj0Ks3KDMxZN4z1SskXK4vD8byb4tXatib9Q"/>
<div class="absolute top-3 left-3 px-2.5 py-1 rounded bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm font-bold">
              03 / FINISHING
            </div>
</div>
<div class="p-space-lg flex flex-col flex-1 justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pengecatan &amp; Finishing</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Aplikasi cat interior dan eksterior tahan cuaca, pemasangan keramik, granit, plafon gypsum, dan detail estetika rapi.
              </p>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Cat Weatherproof</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Plafon &amp; Partisi</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Lantai &amp; Dinding</span>
</div>
</div>
<div class="pt-space-xs">
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">
<span>Detail Layanan</span>
<span class="material-symbols-outlined text-[16px] transition-transform group-hover/link:translate-x-1">arrow_forward</span>
</a>
</div>
</div>
</div>
<!-- Service Card 4 -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow group">
<div class="relative w-full h-48 bg-surface-container overflow-hidden">
<img alt="Layanan Perbaikan Bangunan" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Building repair and waterproofing maintenance on an urban house roof and wall junction. Technician installing bituminous waterproofing membrane, repairing masonry hairline cracks, clean industrial precision." src="https://lh3.googleusercontent.com/aida-public/AB6AXuChlg3O7C6npHU802sPQ-32SJ2w0WiKE6ZRLPF4N8MotFCMVoZCu498qo7CWhad6vFVIWFfaf4ERmXgCIxtgAcXWJ-jbKMBWAiUzaqIXOGnh2MEKcu7p5geozau9U0fqhdzNFiDRfSN7L2Ykp8_U4bUDW8UiiLMAUrMpSM2JPtsrEoEoCq4UteW6t-aPQzES1GhCx-RxeZ_quXxTECXaoh8O01cVEZuCWerJb6l1n_9"/>
<div class="absolute top-3 left-3 px-2.5 py-1 rounded bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm font-bold">
              04 / PERBAIKAN
            </div>
</div>
<div class="p-space-lg flex flex-col flex-1 justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Perbaikan Bangunan</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Solusi cepat dan tepat untuk kebocoran atap, dinding retak, instalasi pipa air, kelistrikan, serta perawatan berkala.
              </p>
<div class="flex flex-wrap gap-1.5 pt-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Deteksi Kebocoran</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Perbaikan Struktur</span>
<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-body-sm text-[11px]">Sanitasi &amp; Elektrikal</span>
</div>
</div>
<div class="pt-space-xs">
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">
<span>Detail Layanan</span>
<span class="material-symbols-outlined text-[16px] transition-transform group-hover/link:translate-x-1">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 4: WHY CHOOSE US (KEUNGGULAN) -->
<section class="w-full py-space-2xl bg-surface">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg flex flex-col gap-space-xl">
<!-- Section Header -->
<div class="flex flex-col items-center text-center gap-space-xs max-w-2xl mx-auto">
<span class="font-label-sm text-label-sm text-[#EA580C] uppercase tracking-widest font-bold">KEUNGGULAN</span>
<h2 class="font-headline-xl text-headline-xl-mobile lg:text-headline-xl text-on-surface font-bold tracking-tight">
          Mengapa Memilih TUKANG AJA?
        </h2>
<p class="font-body-lg text-body-md lg:text-body-lg text-on-surface-variant">
          Tata kelola proyek terstruktur memberikan rasa tenang dari hari pertama konsultasi hingga kunci rumah diserahkan.
        </p>
</div>
<!-- 4 Pillars Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Keunggulan 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-[#EA580C]">
<span class="material-symbols-outlined text-[28px]">event_available</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Pengerjaan Terencana</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Setiap proyek disusun dengan jadwal kerja rinci (time schedule) dan tahapan jelas untuk memastikan ketepatan progres.
            </p>
</div>
</div>
<!-- Keunggulan 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-[#EA580C]">
<span class="material-symbols-outlined text-[28px]">forum</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Komunikasi Jelas</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Pembaruan progres pengerjaan secara berkala dan konsultasi terbuka tanpa kendala miskomunikasi di lapangan.
            </p>
</div>
</div>
<!-- Keunggulan 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-[#EA580C]">
<span class="material-symbols-outlined text-[28px]">verified_user</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Fokus pada Kualitas</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Standar pengerjaan rapi dengan pemilihan material sesuai spesifikasi kesepakatan bersama tanpa kompromi.
            </p>
</div>
</div>
<!-- Keunggulan 4 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-[#EA580C]">
<span class="material-symbols-outlined text-[28px]">tune</span>
</div>
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Layanan Sesuai Kebutuhan</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Fleksibilitas skema pekerjaan yang disesuaikan dengan skala proyek serta alokasi anggaran Anda secara optimal.
            </p>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 5: FEATURED PROJECTS (CONTOH PORTOFOLIO) -->
<section class="w-full py-space-2xl bg-surface-container-low">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg flex flex-col gap-space-xl">
<!-- Section Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs max-w-2xl">
<span class="font-label-sm text-label-sm text-[#EA580C] uppercase tracking-widest font-bold">CONTOH PORTOFOLIO</span>
<h2 class="font-headline-xl text-headline-xl-mobile lg:text-headline-xl text-on-surface font-bold tracking-tight">
            Inspirasi &amp; Contoh Proyek Konstruksi
          </h2>
<p class="font-body-lg text-body-md lg:text-body-lg text-on-surface-variant">
            Representasi standar eksekusi dan mutu pengerjaan yang kami hadirkan untuk berbagai tipe properti.
          </p>
</div>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">
<span>Lihat Galeri Lengkap</span>
<span class="material-symbols-outlined text-[18px]">north_east</span>
</a>
</div>
<!-- Prototype Representation Disclaimer Banner -->
<div class="flex items-center gap-space-sm p-space-md rounded-lg bg-surface-container text-on-surface text-body-sm font-body-sm shadow-sm">
<span class="material-symbols-outlined text-[20px] text-[#EA580C] shrink-0">info</span>
<span><strong>Catatan:</strong> Proyek di bawah ini merupakan contoh visual representasi (placeholder) untuk kebutuhan demonstrasi prototipe website.</span>
</div>
<!-- 3 Projects Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Project 1 -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow group">
<div class="relative w-full aspect-[16/10] bg-surface-container overflow-hidden">
<img alt="Renovasi Rumah Tinggal Modern Tropis" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Architectural photograph of a renovated tropical modern townhouse facade in Jakarta. Natural timber screen accents, cantilevered canopy with hidden LED strips, lush tropical courtyard plants, dusk atmospheric warm lighting." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCWbI04jZqeIlE0dKIS8XeolEyy3s1ZRDJUBIadFNgO4KlYFw1NnWyd09in1gX6bCellUh0YpfVHgbtqoMld6Nc7y5X4hTZh4A2yusfXeK08b_yGob813lLfa__Tqf52Af8ZROtl9Pdpwr4vq_0R6K1qM5ewlKfsW67icuky4dRg3rvdO2uJLjcARuNYgXc2AAFBYUhJ5cd76caCc4984fgfgDdpe8WgfyGj0ybQ98P"/>
<div class="absolute top-3 left-3 px-3 py-1 rounded bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm font-bold">
              Renovasi Eksterior &amp; Fasad
            </div>
</div>
<div class="p-space-lg flex flex-col flex-1 justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                Renovasi Rumah Tinggal Modern Tropis
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                Contoh renovasi total fasad dan pencahayaan alami di area hunian urban.
              </p>
</div>
<div class="pt-space-xs flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2.5 py-1 rounded">[Contoh Proyek - Konsep Representatif]</span>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</a>
</div>
</div>
</div>
<!-- Project 2 -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow group">
<div class="relative w-full aspect-[16/10] bg-surface-container overflow-hidden">
<img alt="Pembangunan Hunian Minimalis 2 Lantai" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Modern 2-storey contemporary minimalist family residence with clean white cubic architecture, black powder-coated aluminum window frames, warm interior lights glowing through expansive double-height glass panels, crisp landscaped lawn." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAefcFGn_CJWdgfEYNybmWPe-k1x0aXDYVMwt8SjDlYVXSJ53EoJesB-dOFXu0GKR0BCBeDZAi-yO-kDB_6RDWPWKMisda9aadDrDRceeqTk8h61a1xFOy0wEXsshEJiZ0Sv2sq29U4iWAyA-BLs_H4pKvSs-5ghr_I8cW2GEPt7jpPiZLrBxVny_dJvLl1MRorowLg85T_nTcayPhxnu4C03-wogM_sKpJQ_fwi1q2"/>
<div class="absolute top-3 left-3 px-3 py-1 rounded bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm font-bold">
              Pembangunan Baru
            </div>
</div>
<div class="p-space-lg flex flex-col flex-1 justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                Pembangunan Hunian Minimalis 2 Lantai
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                Contoh proyek konstruksi hunian keluarga dengan struktur beton kokoh dan tata ruang terbuka.
              </p>
</div>
<div class="pt-space-xs flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2.5 py-1 rounded">[Contoh Proyek - Konsep Representatif]</span>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</a>
</div>
</div>
</div>
<!-- Project 3 -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow group">
<div class="relative w-full aspect-[16/10] bg-surface-container overflow-hidden">
<img alt="Finishing &amp; Interior Ruang Keluarga Kontemporer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="High-end contemporary interior living room finishing with premium neutral tones. Polished large-format synthetic marble floor tiles, cove lighting gypsum ceiling, custom walnut fluted wall paneling, elegant minimalist furniture layout." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAqeZfKMnGSdJzzK_1jsSt0evZq_f8LzeFrZhWcpMDSXqg_A4Zn89Vd1BxnPymhLrZRzNJlXbxCvCfqqhyYnocOQBmsRYeGo_WqlUPaDQ95dch6TS54BkTondmJl7eCnL_uPTiblNDXENOLx-eA1ozGYAz-t-_v10VoKusK9Dpt3gGKzAOKwemtEgpsgJ0njzfnpoht9vgF5D5N__tv1FCshmKtg5QrU21yuF_4PQWK"/>
<div class="absolute top-3 left-3 px-3 py-1 rounded bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm font-bold">
              Finishing &amp; Pengecatan
            </div>
</div>
<div class="p-space-lg flex flex-col flex-1 justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                Finishing &amp; Interior Ruang Keluarga Kontemporer
              </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                Contoh pekerjaan lantai marmer sintetis, cat aksen premium, dan plafon pencahayaan tersembunyi.
              </p>
</div>
<div class="pt-space-xs flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2.5 py-1 rounded">[Contoh Proyek - Konsep Representatif]</span>
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 6: CALL TO ACTION (CTA BANNER) -->
<section class="w-full py-space-2xl bg-surface">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="relative w-full rounded-2xl overflow-hidden bg-tertiary-container text-on-tertiary p-space-xl lg:p-space-2xl shadow-xl">
<!-- Subtle architectural grid SVG background overlay -->
<div class="absolute inset-0 opacity-10 pointer-events-none">
<svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
<defs>
<pattern height="40" id="arch-grid" patternunits="userSpaceOnUse" width="40">
<path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1"></path>
</pattern>
</defs>
<rect fill="url(#arch-grid)" height="100%" width="100%"></rect>
</svg>
</div>
<div class="relative z-10 max-w-3xl mx-auto flex flex-col items-center text-center gap-space-lg">
<div class="inline-flex items-center gap-space-xs px-3 py-1 rounded-full bg-surface-container/10 text-on-tertiary backdrop-blur-sm">
<span class="w-2 h-2 rounded-full bg-[#EA580C]"></span>
<span class="font-label-sm text-label-sm tracking-wider uppercase">Layanan Konsultasi Langsung</span>
</div>
<h2 class="font-display-lg text-display-lg-mobile lg:text-headline-xl text-on-tertiary font-bold tracking-tight">
            Punya Rencana Bangun atau Renovasi?
          </h2>
<p class="font-body-xl text-body-lg lg:text-body-xl text-on-tertiary-container leading-relaxed max-w-2xl">
            Konsultasikan ide, kebutuhan rancangan, dan anggaran Anda bersama tim TUKANG AJA untuk estimasi pengerjaan yang terukur.
          </p>
<div class="flex flex-col sm:flex-row items-center gap-space-md pt-space-xs">
<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">
<span class="material-symbols-outlined text-[22px]">forum</span>
<span>Hubungi Kami</span>
</a>
</div>
<p class="font-body-sm text-body-sm text-on-tertiary-container">
            Konsultasi awal &amp; estimasi rencana pengerjaan tanpa komitmen mengikat.
          </p>
</div>
</div>
</div>
</section>
</div></main><footer class="w-full bg-tertiary-container text-on-tertiary border-t border-outline/20"><div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg pt-space-2xl pb-space-xl"><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-lg"><div class="lg:col-span-4 flex flex-col gap-space-md"><a href="{{ route('home') }}" class="flex items-center gap-space-sm" aria-label="TUKANG AJA – Beranda"><img alt="TUKANG AJA Wordmark Logo" class="h-8 w-auto object-contain brightness-0 invert" src="{{ asset('images/logo.JPEG') }}" onerror="this.style.visibility='hidden'"/><span class="font-headline-sm text-headline-sm text-on-tertiary tracking-tight">TUKANG AJA</span></a><p class="font-body-md text-body-md text-on-tertiary-container leading-relaxed max-w-sm">Mitra profesional untuk konstruksi, renovasi, dan perbaikan bangunan hunian maupun komersial di Indonesia.</p><div class="flex items-center gap-space-sm pt-space-xs text-on-tertiary-container"><span class="material-symbols-outlined text-[20px]">verified</span><span class="font-label-sm text-label-sm uppercase tracking-wider">Kontraktor Terverifikasi LPJK</span></div></div><div class="lg:col-span-2 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Navigasi</h3><ul class="flex flex-col gap-space-sm"><li role="none"><a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="beranda" href="{{ route('home') }}" aria-current="page">Beranda</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="tentang-kami" href="{{ route('tentang-kami') }}">Tentang Kami</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">Layanan</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">Portofolio</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="kontak" href="{{ route('kontak') }}">Kontak</a></li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Layanan</h3><ul class="flex flex-col gap-space-sm"><li class="font-body-md text-body-md text-on-tertiary-container">Pembangunan Baru</li><li class="font-body-md text-body-md text-on-tertiary-container">Renovasi Rumah</li><li class="font-body-md text-body-md text-on-tertiary-container">Pengecatan &amp; Finishing</li><li class="font-body-md text-body-md text-on-tertiary-container">Perbaikan Bangunan</li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Kontak</h3><div class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-tertiary-container"><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Alamat:</span> [Alamat Kantor - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Telepon:</span> [08xx-xxxx-xxxx]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Email:</span> [kontak@tukangaja.com - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Jam Operasional:</span> Senin - Sabtu, 08.00 - 17.00 WIB</p></div></div></div><div class="mt-space-2xl pt-space-lg border-t border-outline/20 flex flex-col sm:flex-row items-center justify-between gap-space-md"><p class="font-body-sm text-body-sm text-on-tertiary-container">© 2025 TUKANG AJA. Seluruh hak cipta dilindungi undang-undang.</p><div class="flex items-center gap-space-lg text-on-tertiary-container font-body-sm text-body-sm"><span>Standardisasi K3 Konstruksi</span><span>Garansi Pemeliharaan 90 Hari</span></div></div></div></footer></body></html>