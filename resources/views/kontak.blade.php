<!DOCTYPE html>

<html lang="id"><head><meta charset="utf-8"/><meta content="width=device-width, initial-scale=1.0" name="viewport"/><meta content="web_standard" name="shell-type"/><link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&amp;family=Inter:wght@400;600;700&amp;display=swap" rel="stylesheet"/><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">tailwind.config={"darkMode":"class","theme":{"extend":{"colors":{"inverse-on-surface":"#eaf1ff","tertiary":"#000000","primary-fixed-dim":"#bbc7db","on-error-container":"#93000a","tertiary-fixed":"#d8e3fb","on-tertiary-fixed-variant":"#3c475a","surface-container-low":"#eff4ff","surface-container-lowest":"#ffffff","primary":"#000000","on-primary-fixed":"#101c2a","on-secondary-container":"#571a00","on-background":"#0b1c30","on-primary-container":"#798596","primary-container":"#101c2a","inverse-primary":"#bbc7db","surface-variant":"#d3e4fe","surface-dim":"#cbdbf5","background":"#f8f9ff","on-tertiary-container":"#79849a","secondary-fixed-dim":"#ffb599","on-primary-fixed-variant":"#3c4857","surface-container-high":"#dce9ff","outline-variant":"#c5c6cc","tertiary-container":"#111c2d","outline":"#75777c","on-secondary":"#ffffff","surface-bright":"#f8f9ff","on-primary":"#ffffff","tertiary-fixed-dim":"#bcc7de","on-tertiary-fixed":"#111c2d","secondary-fixed":"#ffdbce","secondary-container":"#fd651e","secondary":"#a73a00","on-tertiary":"#ffffff","on-surface":"#0b1c30","on-secondary-fixed-variant":"#7f2b00","surface-tint":"#535f70","primary-fixed":"#d7e3f7","on-surface-variant":"#44474c","error-container":"#ffdad6","inverse-surface":"#213145","error":"#ba1a1a","on-error":"#ffffff","surface-container-highest":"#d3e4fe","on-secondary-fixed":"#370e00","surface":"#f8f9ff","surface-container":"#e5eeff"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"margin-lg":"4rem","gutter-lg":"2rem","margin":"1.5rem","space-xl":"2.5rem","space-lg":"1.5rem","margin-sm":"1rem","space-sm":"0.5rem","space-xs":"0.25rem","space-2xl":"4rem","gutter-sm":"1rem","space-md":"1rem","gutter":"1.5rem","margin-md":"2rem"},"fontFamily":{"display-lg-mobile":["Manrope"],"headline-xl-mobile":["Manrope"],"headline-md":["Manrope"],"headline-lg-mobile":["Manrope"],"headline-xl":["Manrope"],"label-md":["Inter"],"body-xl":["Inter"],"body-sm":["Inter"],"body-lg":["Inter"],"headline-lg":["Manrope"],"body-md":["Inter"],"label-lg":["Inter"],"display-lg":["Manrope"],"label-sm":["Inter"],"headline-sm":["Manrope"]},"fontSize":{"display-lg-mobile":["36px",{"lineHeight":"44px","letterSpacing":"-0.02em","fontWeight":"800"}],"headline-xl-mobile":["28px",{"lineHeight":"36px","letterSpacing":"-0.01em","fontWeight":"700"}],"headline-md":["24px",{"lineHeight":"32px","letterSpacing":"-0.01em","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"32px","letterSpacing":"-0.01em","fontWeight":"700"}],"headline-xl":["40px",{"lineHeight":"48px","letterSpacing":"-0.02em","fontWeight":"700"}],"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.02em","fontWeight":"600"}],"body-xl":["18px",{"lineHeight":"28px","letterSpacing":"-0.01em","fontWeight":"400"}],"body-sm":["12px",{"lineHeight":"16px","letterSpacing":"0.01em","fontWeight":"400"}],"body-lg":["16px",{"lineHeight":"24px","letterSpacing":"0em","fontWeight":"400"}],"headline-lg":["32px",{"lineHeight":"40px","letterSpacing":"-0.02em","fontWeight":"700"}],"body-md":["14px",{"lineHeight":"20px","letterSpacing":"0em","fontWeight":"400"}],"label-lg":["14px",{"lineHeight":"20px","letterSpacing":"0.01em","fontWeight":"600"}],"display-lg":["56px",{"lineHeight":"64px","letterSpacing":"-0.03em","fontWeight":"800"}],"label-sm":["11px",{"lineHeight":"14px","letterSpacing":"0.04em","fontWeight":"700"}],"headline-sm":["20px",{"lineHeight":"28px","letterSpacing":"0em","fontWeight":"600"}]}}}}</script></head><body class="bg-surface font-body-md text-on-surface antialiased"><header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/90 backdrop-blur-md border-b border-outline-variant/30 shadow-[0_1px_8px_rgba(15,27,41,0.04)]">
  <!-- Main header bar -->
  <div class="h-20 max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg flex items-center justify-between gap-space-lg">
    <!-- Logo -->
    <a href="{{ route('home') }}" class="flex items-center gap-space-md" aria-label="TUKANG AJA – Beranda">
      <img alt="TUKANG AJA Wordmark Logo" class="h-8 w-auto object-contain" src="{{ asset('images/logo.JPEG') }}" onerror="this.style.visibility='hidden'"/>
      <span class="hidden sm:inline-block font-headline-sm text-headline-sm text-on-surface tracking-tight border-l border-outline-variant/40 pl-space-md py-1">TUKANG AJA</span>
    </a>

    <!-- Desktop nav (unchanged) -->
    <nav class="hidden md:flex items-center gap-space-xl" aria-label="Navigasi utama">
      <a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}">Beranda</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="tentang-kami" href="{{ route('tentang-kami') }}">Tentang Kami</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">Layanan</a><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">Portofolio</a><a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="kontak" href="{{ route('kontak') }}" aria-current="page">Kontak</a>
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
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-on-surface hover:bg-surface-container rounded-lg transition-colors" href="{{ route('portofolio') }}" onclick="closeMobileMenu()">Portofolio</a>
              <a class="block w-full text-left px-4 py-3 font-label-lg text-label-lg text-secondary font-bold bg-surface-container rounded-lg" href="{{ route('kontak') }}" aria-current="page" onclick="closeMobileMenu()">Kontak</a>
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
</script><main class="w-full pt-20 bg-surface min-h-[calc(100vh-80px)]"><div class="bg-surface-container-low border-b border-outline-variant/30"><div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg py-3 flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}"><span class="material-symbols-outlined text-[16px]">home</span><span>Beranda</span></a><span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span><span class="text-[#EA580C] font-label-md text-label-md">Kontak</span></div></div><div class="flex flex-col w-full">
<!-- SECTION 1: HERO & OFFICIAL ADVISORY BANNER -->
<section class="relative bg-surface overflow-hidden pt-space-xl pb-space-2xl">
<!-- Ambient Blueprint Watermark Grid -->
<div class="absolute inset-0 pointer-events-none opacity-40 bg-[linear-gradient(to_right,#e5eeff_1px,transparent_1px),linear-gradient(to_bottom,#e5eeff_1px,transparent_1px)] bg-[size:40px_40px]"></div>
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg relative z-10">
<div class="max-w-3xl">
<!-- Badge Pill -->
<div class="inline-flex items-center gap-space-xs px-3 py-1 rounded-full bg-surface-container-high text-on-surface text-label-sm font-label-sm uppercase tracking-wider mb-space-md shadow-sm">
<span class="w-2 h-2 rounded-full bg-secondary-container animate-pulse"></span>
<span>Layanan Konsultasi &amp; Informasi Resmi</span>
</div>
<!-- Headline -->
<h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-space-md">
          Hubungi <span class="text-secondary-container">Kami</span>
</h1>
<!-- Subtitle -->
<p class="font-body-xl text-body-xl text-on-surface-variant leading-relaxed mb-space-xl">
          Ceritakan kebutuhan proyek Anda dan mari diskusikan solusinya bersama arsitek serta mandor profesional TUKANG AJA.
        </p>
<!-- Trust Indicators Bar -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md pt-space-xs">
<div class="flex items-center gap-space-sm p-3 rounded-lg bg-surface-container-lowest shadow-sm">
<span class="material-symbols-outlined text-secondary-container text-[20px]">bolt</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Respon Cepat</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Maksimal 1x24 jam kerja</span>
</div>
</div>
<div class="flex items-center gap-space-sm p-3 rounded-lg bg-surface-container-lowest shadow-sm">
<span class="material-symbols-outlined text-secondary-container text-[20px]">check_circle</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Bebas Biaya</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Konsultasi awal &amp; RAB dasar</span>
</div>
</div>
<div class="flex items-center gap-space-sm p-3 rounded-lg bg-surface-container-lowest shadow-sm">
<span class="material-symbols-outlined text-secondary-container text-[20px]">lock</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Data Terlindungi</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Kerahasiaan denah terjamin</span>
</div>
</div>
</div>
</div>
<!-- Formal Disclaimer Notice Box -->
<div class="mt-space-lg p-space-md rounded-xl bg-surface-container-low shadow-sm flex items-start gap-space-md">
<span class="material-symbols-outlined text-secondary-container text-[22px] mt-0.5 shrink-0">info</span>
<div class="flex flex-col gap-1 text-on-surface">
<p class="font-label-md text-label-md tracking-wide uppercase text-on-surface">Status Data Kontak Resmi</p>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Seluruh rincian kontak operasional, nomor saluran resmi, serta titik koordinat di halaman ini merupakan <span class="font-semibold text-on-surface">[Placeholder Resmi Siap Edit]</span> yang difungsikan untuk pengujian alur komunikasi proyek sebelum peluncuran final korporasi.
          </p>
</div>
</div>
</div>
</section>
<!-- SECTION 2: STRUCTURED 4-CARD CONTACT GRID -->
<section class="w-full bg-surface-container-lowest py-space-xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- CARD 1: WHATSAPP -->
<div class="flex flex-col justify-between p-space-lg rounded-xl bg-surface-container-low shadow-sm hover:shadow-md transition-all group">
<div>
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary-container shadow-sm mb-space-md group-hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-[26px]">chat</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block mb-1">Saluran WhatsApp Resmi</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm break-all font-bold">
              [+62 8xx-xxxx-xxxx]
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              Respon cepat konsultasi berkas, spesifikasi, dan jadwal survei lapangan pada jam kerja operasional.
            </p>
</div>
<div class="pt-space-md mt-space-md">
{{-- TODO: Ganti nomor WhatsApp — format href: https://wa.me/628XXXXXXXXXX --}}
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary-container hover:text-secondary group-hover:translate-x-1 transition-all" href="https://wa.me/628XXXXXXXXXX" target="_blank" rel="noopener noreferrer">
<span>Chat Sekarang</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
<!-- CARD 2: EMAIL -->
<div class="flex flex-col justify-between p-space-lg rounded-xl bg-surface-container-low shadow-sm hover:shadow-md transition-all group">
<div>
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary-container shadow-sm mb-space-md group-hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-[26px]">mail</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block mb-1">Email Korespondensi &amp; Tender</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm break-all font-bold">
              [halo@tukangaja.com]
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              Kirim berkas RAB proyek, gambar kerja DWG/PDF, permohonan lelang vendor, atau dokumen legalitas.
            </p>
</div>
<div class="pt-space-md mt-space-md">
{{-- TODO: Ganti alamat email di bawah --}}
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary-container hover:text-secondary group-hover:translate-x-1 transition-all" href="mailto:kontak@tukangaja.com">
<span>Kirim Email</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
<!-- CARD 3: ADDRESS -->
<div class="flex flex-col justify-between p-space-lg rounded-xl bg-surface-container-low shadow-sm hover:shadow-md transition-all group">
<div>
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary-container shadow-sm mb-space-md group-hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-[26px]">location_city</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block mb-1">Kantor &amp; Workshop</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm font-bold line-clamp-2">
              [Kawasan Bisnis Sudirman / Jabodetabek]
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              Kunjungan konsultasi denah arsitektur tatap muka disarankan untuk membuat janji temu terlebih dahulu.
            </p>
</div>
<div class="pt-space-md mt-space-md">
<a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-secondary-container hover:text-secondary group-hover:translate-x-1 transition-all" href="#peta-kantor">
<span>Petunjuk Arah</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
<!-- CARD 4: OPERATIONAL HOURS -->
<div class="flex flex-col justify-between p-space-lg rounded-xl bg-surface-container-low shadow-sm hover:shadow-md transition-all">
<div>
<div class="flex items-center justify-between mb-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary-container shadow-sm">
<span class="material-symbols-outlined text-[26px]">schedule</span>
</div>
<span class="px-2.5 py-1 rounded bg-[#CCFBF1] text-[#0F766E] font-label-sm text-label-sm">
                Buka Sekarang
              </span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block mb-1">Waktu Layanan Supervisi</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm font-bold">
              Senin – Sabtu: 08.00 – 17.00
            </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              Minggu &amp; Libur Nasional: Penanganan kondisi darurat struktural &amp; kunjungan lapangan terjadwal.
            </p>
</div>
<div class="pt-space-md mt-space-md">
<span class="font-label-md text-label-md text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>Waktu Indonesia Barat (WIB)</span>
</span>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 3: CORE WORKSPACE (FORM & MAP/ACTION BENTO) -->
<section class="w-full bg-surface py-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
<!-- LEFT COLUMN: CONSULTATION FORM (7 COLS) -->
<div class="lg:col-span-7 bg-surface-container-lowest p-space-lg lg:p-space-xl rounded-xl shadow-md">
<div class="mb-space-lg">
<div class="inline-flex items-center gap-1 text-secondary-container font-label-sm text-label-sm uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-[16px]">engineering</span>
<span>Formulir Terpadu</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mb-space-xs">
              Formulir Pengajuan Konsultasi &amp; Estimasi Proyek
            </h2>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Isi data detail pekerjaan Anda di bawah ini. Tim arsitektur dan estimator kami akan menelaah data awal Anda dalam 1x24 jam kerja.
            </p>
</div>
<form class="space-y-space-md" id="project-inquiry-form" onsubmit="event.preventDefault(); showFormSuccess();">
<!-- Row: Nama & Whatsapp -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
<div class="space-y-space-xs">
<label class="block font-label-md text-label-md text-on-surface" for="fullName">
                  Nama Lengkap <span class="text-secondary-container">*</span>
</label>
<input class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-secondary-container shadow-inner" id="fullName" placeholder="Contoh: Bpk. Bambang Wijaya" required="" type="text"/>
</div>
<div class="space-y-space-xs">
<label class="block font-label-md text-label-md text-on-surface" for="whatsappNumber">
                  Nomor WhatsApp <span class="text-secondary-container">*</span>
</label>
<div class="relative flex items-center">
<div class="absolute left-0 top-0 bottom-0 px-3 bg-surface-container flex items-center justify-center font-label-md text-label-md text-on-surface rounded-l-lg">
                    +62
                  </div>
<input class="w-full h-12 pl-16 pr-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-secondary-container shadow-inner" id="whatsappNumber" placeholder="812-3456-7890" required="" type="tel"/>
</div>
</div>
</div>
<!-- Row: Email & Jenis Layanan -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
<div class="space-y-space-xs">
<label class="block font-label-md text-label-md text-on-surface" for="emailAddr">
                  Alamat Email (Opsional)
                </label>
<input class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-secondary-container shadow-inner" id="emailAddr" placeholder="Contoh: bambang@perusahaan.com" type="email"/>
</div>
<div class="space-y-space-xs">
<label class="block font-label-md text-label-md text-on-surface" for="serviceType">
                  Jenis Layanan <span class="text-secondary-container">*</span>
</label>
<select class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-secondary-container shadow-inner cursor-pointer" id="serviceType" required="">
<option disabled="" selected="" value="">Pilih lingkup pekerjaan...</option>
<option value="pembangunan-baru">Pembangunan Rumah / Gedung Baru</option>
<option value="renovasi-total">Renovasi Total / Parsial Fasad &amp; Interior</option>
<option value="pengecatan">Pengecatan &amp; Finishing Arsitektural</option>
<option value="waterproofing">Perbaikan &amp; Waterproofing Dak / Atap</option>
<option value="interior">Desain Interior &amp; Custom Furnitur</option>
<option value="lainnya">Pekerjaan Struktur &amp; Khusus Lainnya</option>
</select>
</div>
</div>
<!-- Row: Lokasi Proyek & Estimasi Waktu Mulai -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
<div class="space-y-space-xs">
<label class="block font-label-md text-label-md text-on-surface" for="projectLocation">
                  Lokasi / Kota Proyek <span class="text-secondary-container">*</span>
</label>
<input class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-secondary-container shadow-inner" id="projectLocation" placeholder="Contoh: Jakarta Selatan, BSD, Bekasi" required="" type="text"/>
</div>
<div class="space-y-space-xs">
<label class="block font-label-md text-label-md text-on-surface" for="targetSchedule">
                  Target Mulai Proyek
                </label>
<select class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-secondary-container shadow-inner cursor-pointer" id="targetSchedule">
<option value="segera">Segera (1-2 Minggu)</option>
<option value="bulan-depan">Bulan Depan</option>
<option value="2-3-bulan">2 - 3 Bulan ke Depan</option>
<option selected="" value="tahap-rencana">Masih Tahap Perencanaan / Konsep</option>
</select>
</div>
</div>
<!-- Field: Deskripsi Pekerjaan -->
<div class="space-y-space-xs">
<label class="block font-label-md text-label-md text-on-surface" for="projectMessage">
                Pesan atau Deskripsi Kebutuhan Proyek <span class="text-secondary-container">*</span>
</label>
<textarea class="w-full p-4 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-secondary-container shadow-inner leading-relaxed" id="projectMessage" placeholder="Ceritakan rencana pembangunan Anda: estimasi luas tanah/bangunan, kondisi eksisting saat ini, kendala spesifik yang dihadapi, atau lampiran preferensi material..." required="" rows="4"></textarea>
</div>
<!-- Checkbox Agreement -->
<div class="flex items-start gap-space-sm pt-space-xs">
<input class="mt-1 w-4 h-4 rounded text-secondary-container focus:ring-secondary-container accent-[#EA580C] cursor-pointer" id="agreeWa" required="" type="checkbox"/>
<label class="font-body-sm text-body-sm text-on-surface-variant cursor-pointer" for="agreeWa">
                Saya menyetujui data di atas digunakan oleh tim TUKANG AJA untuk keperluan verifikasi awal, pengiriman estimasi estimasi RAB, serta komunikasi konsultasi proyek via WhatsApp.
              </label>
</div>
<!-- Submission CTA -->
<div class="pt-space-sm">
<button class="w-full md:w-auto min-w-[240px] h-12 px-8 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-label-lg text-label-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-space-sm cursor-pointer group" type="submit">
<span>Kirim Pesan &amp; Ajukan Diskusi</span>
<span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">send</span>
</button>
</div>
<div class="hidden p-space-md rounded-lg bg-[#CCFBF1] text-[#0F766E] font-body-sm text-body-sm items-center gap-space-sm" id="form-success-alert">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
<span>Terima kasih! Permintaan konsultasi Anda telah diterima. Estimator kami akan menghubungi Anda via WhatsApp dalam waktu maksimal 1x24 jam.</span>
</div>
</form>
</div>
<!-- RIGHT COLUMN: INTERACTIVE MAP & DIRECT WHATSAPP ACTION (5 COLS) -->
<div class="lg:col-span-5 flex flex-col gap-space-lg">
<!-- BLOCK 1: STYLIZED MAP CONTAINER -->
<div class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg flex flex-col gap-space-md" id="peta-kantor">
<div class="flex items-center justify-between">
<div>
<span class="font-label-sm text-label-sm text-secondary-container uppercase tracking-wider block">Lokasi Presisi</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Peta Lokasi Kantor</h3>
</div>
<span class="w-8 h-8 rounded-full bg-surface-container-low flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">map</span>
</span>
</div>
<!-- Map View Container with Coordinates Overlay -->
<div class="relative w-full h-64 rounded-lg overflow-hidden shadow-inner bg-surface-container">
<div class="w-full h-full bg-cover bg-center" data-location="Sudirman Central Business District Jakarta Indonesia" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBbUmVLZi9BAKsPV5rjMDi_B7HUWYVSw7oa2MpRM7UfZz6a5HsRnLdYVaW2SIZ-0x7HIIKo6n9Ol6yjKzofNetdLFpuzf5SVX8j34dlQjI-tE_M_UU6gpNaHWYc-xXNbDjc8o2VlVwuyqXccY3pxu8_Z5DMu8zDYEVL-umd8xKN_xl57oqf74YsiNyREZ2U6YwrL-e8vQ4_qefPJUMNVPcx-htMXuJ8BCZljCPDY78q')"></div>
<!-- Stylized Pin Overlay -->
<div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none bg-primary/20 backdrop-blur-[1px]">
<div class="flex flex-col items-center animate-bounce">
<div class="px-3 py-1 bg-[#EA580C] text-white rounded-md text-label-sm font-label-sm shadow-md flex items-center gap-1 mb-1">
<span class="material-symbols-outlined text-[14px]">apartment</span>
<span>TUKANG AJA HQ</span>
</div>
<div class="w-4 h-4 bg-[#EA580C] rotate-45 -mt-2"></div>
</div>
</div>
<!-- Corner Status Indicator -->
<div class="absolute bottom-2 left-2 right-2 px-3 py-1.5 rounded bg-primary-container/85 backdrop-blur-sm text-white font-label-sm text-label-sm flex items-center justify-between">
<span class="truncate">Area Peta Koordinat Kantor [Placeholder API]</span>
<span class="text-secondary-fixed text-[10px] uppercase font-bold shrink-0">Jabodetabek</span>
</div>
</div>
<!-- Accessibility & Directions Metadata -->
<div class="space-y-space-xs font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary-container mt-0.5 shrink-0">local_parking</span>
<span>Area parkir mobil &amp; kendaraan logistik konstruksi tersedia di basement 1.</span>
</div>
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[16px] text-secondary-container mt-0.5 shrink-0">directions_transit</span>
<span>3 menit jalan kaki dari stasiun MRT &amp; halte TransJakarta terdekat.</span>
</div>
</div>
{{-- TODO: Ganti URL Google Maps di bawah dengan link lokasi kantor --}}
<a class="w-full h-11 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors flex items-center justify-center gap-space-xs" href="https://maps.google.com/?q=Kantor+TUKANG+AJA" target="_blank" rel="noopener noreferrer">
<span>Buka di Google Maps</span>
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
<!-- BLOCK 2: DIRECT WHATSAPP ACTION CARD (ARCHITECTURAL DEEP BLUE) -->
<div class="relative overflow-hidden rounded-xl bg-primary-container text-white p-space-lg shadow-lg">
<!-- Decorative Blueprint Grid Pattern -->
<div class="absolute inset-0 opacity-15 pointer-events-none bg-[radial-gradient(#dce9ff_1px,transparent_1px)] [background-size:16px_16px]"></div>
<div class="relative z-10 flex flex-col gap-space-md">
<div class="w-12 h-12 rounded-lg bg-[#EA580C]/20 text-[#EA580C] flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">support_agent</span>
</div>
<div>
<span class="text-secondary-fixed text-label-sm font-label-sm uppercase tracking-wider block mb-1">Jalur Cepat Tanpa Formulir</span>
<h3 class="font-headline-md text-headline-md text-white font-bold tracking-tight">
                  Lebih Suka Berdiskusi Langsung via WhatsApp?
                </h3>
</div>
<p class="font-body-md text-body-md text-on-primary-container leading-relaxed">
                Hubungi tim konsultan teknik dan arsitek kami secara instan untuk kebutuhan estimasi mendesak atau konsultasi darurat di lapangan.
              </p>
<div class="pt-space-xs">
{{-- TODO: Ganti nomor WhatsApp — format href: https://wa.me/628XXXXXXXXXX --}}
<a class="w-full h-12 px-6 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-label-lg text-label-lg shadow-md transition-all flex items-center justify-center gap-space-sm group" href="https://wa.me/628XXXXXXXXXX" target="_blank" rel="noopener noreferrer">
<span class="material-symbols-outlined text-[20px]">chat</span>
<span>Konsultasi Instan WhatsApp</span>
</a>
</div>
<div class="flex items-center gap-2 pt-1 font-body-sm text-body-sm text-on-primary-container">
<span class="w-2 h-2 rounded-full bg-emerald-400"></span>
<span>Respon aktif rata-rata dalam 15 menit pada jam operasional.</span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION 4: FREQUENTLY ASKED QUESTIONS (FAQ) -->
<section class="w-full bg-surface-container-low py-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg">
<div class="max-w-2xl mb-space-xl">
<div class="inline-flex items-center gap-1 text-secondary-container font-label-sm text-label-sm uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-[16px]">help</span>
<span>Transparansi Kerjasama</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mb-space-xs font-bold">
          Pertanyaan Seputar Konsultasi Proyek
        </h2>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
          Pahami alur proses awal sebelum Anda mempercayakan pelaksanaan proyek konstruksi kepada kami.
        </p>
</div>
<!-- FAQ Stack -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- FAQ Item 1 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between">
<div>
<div class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface font-headline-sm text-headline-sm flex items-center justify-center mb-space-md font-bold">
              01
            </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm font-semibold">
              Berapa lama estimasi penawaran atau RAB selesai dibuat?
            </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Untuk renovasi skala kecil, estimasi awal siap dalam 1x24 jam. Untuk proyek pembangunan gedung atau rumah baru terstruktur, RAB detail dengan rincian material diserahkan dalam 2-3 hari kerja setelah pengukuran survei lapangan.
            </p>
</div>
<div class="pt-space-md mt-space-md text-secondary-container font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">timer</span>
<span>2-3 Hari Kerja</span>
</div>
</div>
<!-- FAQ Item 2 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between">
<div>
<div class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface font-headline-sm text-headline-sm flex items-center justify-center mb-space-md font-bold">
              02
            </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm font-semibold">
              Apakah ada biaya untuk survei lokasi dan konsultasi awal?
            </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Konsultasi awal dan survei teknis di wilayah Jabodetabek tidak dipungut biaya (100% gratis). Untuk lokasi di luar area operasional utama, akan disesuaikan dengan penjadwalan tim estimator wilayah terkait.
            </p>
</div>
<div class="pt-space-md mt-space-md text-secondary-container font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">price_check</span>
<span>Bebas Biaya Jabodetabek</span>
</div>
</div>
<!-- FAQ Item 3 -->
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col justify-between">
<div>
<div class="w-8 h-8 rounded-full bg-surface-container-high text-on-surface font-headline-sm text-headline-sm flex items-center justify-center mb-space-md font-bold">
              03
            </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm font-semibold">
              Bagaimana jika saya sudah memiliki gambar arsitektur sendiri?
            </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Tim kontraktor TUKANG AJA siap merealisasikan gambar teknis (DED) Anda. Anda cukup melampirkan file blueprint atau CAD/PDF melalui form kontak ini atau langsung via email untuk segera kami audit volumetriknya.
            </p>
</div>
<div class="pt-space-md mt-space-md text-secondary-container font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">layers</span>
<span>Support Format DWG / PDF</span>
</div>
</div>
</div>
</div>
</section>
<!-- Interactive script for feedback demonstration -->
<script>
    function showFormSuccess() {
      const alert = document.getElementById('form-success-alert');
      if (alert) {
        alert.classList.remove('hidden');
        alert.classList.add('flex');
        alert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    }
  </script>
</div></main><footer class="w-full bg-tertiary-container text-on-tertiary border-t border-outline/20"><div class="max-w-[1280px] mx-auto px-margin-sm lg:px-margin-lg pt-space-2xl pb-space-xl"><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-lg"><div class="lg:col-span-4 flex flex-col gap-space-md"><a href="{{ route('home') }}" class="flex items-center gap-space-sm" aria-label="TUKANG AJA – Beranda"><img alt="TUKANG AJA Wordmark Logo" class="h-8 w-auto object-contain brightness-0 invert" src="{{ asset('images/logo.JPEG') }}" onerror="this.style.visibility='hidden'"/><span class="font-headline-sm text-headline-sm text-on-tertiary tracking-tight">TUKANG AJA</span></a><p class="font-body-md text-body-md text-on-tertiary-container leading-relaxed max-w-sm">Mitra profesional untuk konstruksi, renovasi, dan perbaikan bangunan hunian maupun komersial di Indonesia.</p><div class="flex items-center gap-space-sm pt-space-xs text-on-tertiary-container"><span class="material-symbols-outlined text-[20px]">verified</span><span class="font-label-sm text-label-sm uppercase tracking-wider">Kontraktor Terverifikasi LPJK</span></div></div><div class="lg:col-span-2 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Navigasi</h3><ul class="flex flex-col gap-space-sm"><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="beranda" href="{{ route('home') }}">Beranda</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="tentang-kami" href="{{ route('tentang-kami') }}">Tentang Kami</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="layanan" href="{{ route('layanan') }}">Layanan</a></li><li role="none"><a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors relative py-2" data-path="portofolio" href="{{ route('portofolio') }}">Portofolio</a></li><li role="none"><a class="transition-colors relative py-2 text-secondary font-label-lg font-bold after:w-full" data-path="kontak" href="{{ route('kontak') }}" aria-current="page">Kontak</a></li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Layanan</h3><ul class="flex flex-col gap-space-sm"><li class="font-body-md text-body-md text-on-tertiary-container">Pembangunan Baru</li><li class="font-body-md text-body-md text-on-tertiary-container">Renovasi Rumah</li><li class="font-body-md text-body-md text-on-tertiary-container">Pengecatan &amp; Finishing</li><li class="font-body-md text-body-md text-on-tertiary-container">Perbaikan Bangunan</li></ul></div><div class="lg:col-span-3 flex flex-col gap-space-md"><h3 class="font-headline-sm text-headline-sm text-on-tertiary">Kontak</h3><div class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-tertiary-container"><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Alamat:</span> [Alamat Kantor - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Telepon:</span> [08xx-xxxx-xxxx]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Email:</span> [kontak@tukangaja.com - Placeholder]</p><p><span class="font-label-md text-label-md text-on-tertiary block mb-0.5">Jam Operasional:</span> Senin - Sabtu, 08.00 - 17.00 WIB</p></div></div></div><div class="mt-space-2xl pt-space-lg border-t border-outline/20 flex flex-col sm:flex-row items-center justify-between gap-space-md"><p class="font-body-sm text-body-sm text-on-tertiary-container">© 2025 TUKANG AJA. Seluruh hak cipta dilindungi undang-undang.</p><div class="flex items-center gap-space-lg text-on-tertiary-container font-body-sm text-body-sm"><span>Standardisasi K3 Konstruksi</span><span>Garansi Pemeliharaan 90 Hari</span></div></div></div></footer></body></html>