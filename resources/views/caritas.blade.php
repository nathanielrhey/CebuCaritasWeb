<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cebu Caritas Inc. — Realizing the Church for the Poor</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            caritas: {
              crimson: '#C8102E',
              deep: '#A60D24',
              soft: '#FDECEF',
              gold: '#D49A2A',
              amber: '#F2B705',
              stone: '#FAF8F5',
              warm: '#F3EFEA',
              charcoal: '#1E1E24',
              slate: '#4A4A54'
            }
          },
          fontFamily: {
            sans: ['"Montserrat"', 'sans-serif'],
            display: ['"Montserrat"', 'sans-serif']
          },
          boxShadow: {
            'editorial': '0 20px 50px -15px rgba(30, 30, 36, 0.08)',
            'crimson-glow': '0 14px 32px -6px rgba(200, 16, 46, 0.35)'
          }
        }
      }
    }
  </script>
  <style>
    dialog::backdrop {
      background: rgba(30, 30, 36, 0.72);
      backdrop-filter: blur(4px);
    }

    body {
      background-color: #FAF8F5;
      color: #1E1E24;
      font-family: 'Montserrat', sans-serif;
      font-weight: 400;
      letter-spacing: 0.01em;
      line-height: 1.75;
      overflow-x: hidden;
    }

    p {
      line-height: 1.78;
    }

    /* Senior-friendly reading sizes */
    h1 {
      font-size: 3.25rem !important;
      line-height: 1.12 !important;
    }

    h2 {
      font-size: 2.5rem !important;
      line-height: 1.18 !important;
    }

    h3 {
      font-size: 1.875rem !important;
      line-height: 1.25 !important;
    }

    h4 {
      font-size: 1.375rem !important;
      line-height: 1.35 !important;
    }

    p {
      font-size: 1.125rem;
    }

    nav a,
    button,
    input,
    textarea,
    select {
      font-size: 1rem !important;
    }

    button,
    a {
      line-height: 1.5;
    }

    .text-xs {
      font-size: 0.875rem !important;
      line-height: 1.5;
    }

    .text-sm {
      font-size: 1rem !important;
      line-height: 1.55;
    }

    .text-base {
      font-size: 1.125rem !important;
      line-height: 1.65;
    }

    .text-lg {
      font-size: 1.25rem !important;
    }

    .text-xl {
      font-size: 1.375rem !important;
    }

    .text-2xl {
      font-size: 1.5rem !important;
    }

    [class*="text-[10px]"],
    [class*="text-[11px]"] {
      font-size: 0.875rem !important;
      line-height: 1.5;
    }

    label {
      font-size: 0.875rem !important;
      line-height: 1.5;
    }

    @media (max-width: 640px) {
      h1 {
        font-size: 2.25rem !important;
      }

      h2 {
        font-size: 2rem !important;
      }

      h3 {
        font-size: 1.625rem !important;
      }

      h4 {
        font-size: 1.25rem !important;
      }
    }

    /* Custom subtle grain texture */
    .bg-grain {
      background-image: radial-gradient(rgba(30, 30, 36, 0.04) 1px, transparent 0);
      background-size: 24px 24px;
    }

    /* Infinite ticker animation */
    @keyframes marquee {
      0% { transform: translateX(0%); }
      100% { transform: translateX(-50%); }
    }
    .animate-marquee {
      display: flex;
      width: max-content;
      animation: marquee 38s linear infinite;
    }
    .animate-marquee:hover {
      animation-play-state: paused;
    }

    /* Bento Card Hover */
    .bento-card {
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.3s ease;
    }
    .bento-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 24px 48px -14px rgba(30, 30, 36, 0.12);
    }

    /* Custom Range Slider */
    input[type=range] {
      -webkit-appearance: none;
      background: transparent;
    }
    input[type=range]::-webkit-slider-thumb {
      -webkit-appearance: none;
      height: 24px;
      width: 24px;
      border-radius: 50%;
      background: #C8102E;
      border: 4px solid #FFFFFF;
      box-shadow: 0 4px 12px rgba(200, 16, 46, 0.45);
      cursor: pointer;
      margin-top: -9px;
      transition: transform 0.15s ease;
    }
    input[type=range]::-webkit-slider-thumb:hover {
      transform: scale(1.15);
    }
    input[type=range]::-webkit-slider-runnable-track {
      width: 100%;
      height: 6px;
      cursor: pointer;
      background: #E5E0D8;
      border-radius: 999px;
    }
  </style>
</head>
<body class="antialiased selection:bg-caritas-crimson selection:text-white">

  <!-- TOP UTILITY BAR -->
  <div class="bg-caritas-crimson text-white text-xs py-2.5 px-4 border-b border-caritas-deep">
    <div class="w-full mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
      <div class="flex items-center gap-2.5 text-center sm:text-left">
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-caritas-amber text-caritas-charcoal">
          Archdiocese of Cebu
        </span>
        <span class="font-medium tracking-wide">
          Social Action & Pastoral Ministry: <strong class="font-bold">Cebu Caritas Bldg., P. Burgos St., Brgy. Sto. Niño, Cebu City</strong>
        </span>
      </div>
      <div class="flex items-center gap-4 text-white/95 font-medium">
        <a href="tel:0322558835" class="hover:text-caritas-amber transition-colors flex items-center gap-1">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
          (032) 255-8835
        </a>
        <span class="opacity-40">|</span>
        <a href="mailto:cebucaritas@gmail.com" class="hover:text-caritas-amber transition-colors">cebucaritas@gmail.com</a>
      </div>
    </div>
  </div>

  <!-- GLASSMORPHIC STICKY HEADER -->
  <header class="sticky top-0 z-40 bg-caritas-stone/90 backdrop-blur-md border-b border-stone-200/80">
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      <!-- Brand Identity -->
      <a href="{{ route('home') }}" class="flex items-center">
        <img src="{{ asset('images/cebu-caritas-logo.png') }}" alt="Cebu Caritas Inc." class="h-16 w-auto max-w-[90px] object-contain">
      </a>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-caritas-slate">
        <a href="#who-we-are" class="hover:text-caritas-crimson transition-colors">Who We Are</a>
        <a href="#alay-kapwa" class="hover:text-caritas-crimson transition-colors">Alay Kapwa Pillars</a>
        <a href="#programs" class="hover:text-caritas-crimson transition-colors">Programs for the Poor</a>
        <a href="#assistance" class="hover:text-caritas-crimson transition-colors">How We Serve</a>
        <a href="#stories" class="hover:text-caritas-crimson transition-colors">Pastoral Impact</a>
        <a href="{{ route('partners') }}" class="hover:text-caritas-crimson transition-colors">Our Partners</a>
      </nav>

      <!-- Action Buttons -->
      <div class="flex items-center gap-3">
        <a href="{{ route('assistance') }}" class="hidden sm:inline-flex items-center px-4 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider border border-stone-300 text-caritas-charcoal hover:border-caritas-crimson hover:text-caritas-crimson transition-colors">
          Seek Assistance
        </a>
        <a href="{{ route('partnership') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider bg-caritas-crimson text-white shadow-crimson-glow hover:bg-caritas-deep transition-all">
          <span>Partner With Us</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
      </div>
    </div>
  </header>

  <!-- ASYMMETRIC SPLIT HERO SECTION: INTRODUCING CEBU CARITAS INC. -->
  <section class="relative bg-grain pt-12 pb-16 lg:pt-20 lg:pb-24 overflow-hidden">
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
        
        <!-- Left 7 Columns: Company Introduction & Mission to the Poor -->
        <div class="lg:col-span-7 space-y-7">
          <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-caritas-soft border border-caritas-crimson/20 text-caritas-crimson text-xs font-bold tracking-wide">
            <span class="w-2 h-2 rounded-full bg-caritas-crimson animate-ping"></span>
            Social Service Arm of the Archdiocese of Cebu
          </div>

          <h1 class="text-4xl sm:text-5xl lg:text-[3.35rem] font-extrabold text-caritas-charcoal leading-[1.12] tracking-tight">
            Realizing the <span class="text-caritas-crimson">Church for the Poor</span> Across Cebu.
          </h1>

          <p class="text-base sm:text-lg text-caritas-slate font-light leading-relaxed max-w-2xl">
            <strong class="font-semibold text-caritas-charcoal">Cebu Caritas Inc.</strong> is the official frontline social action and pastoral ministry organization of the Roman Catholic Archdiocese of Cebu—walking alongside impoverished families, vulnerable sectors, and grassroots communities in their struggle against poverty, social injustice, and ecological crisis.
          </p>

          <!-- Core Intention Highlight Strip -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
            <div class="bg-white rounded-2xl p-4 border border-stone-200/80 shadow-sm">
              <span class="block text-xs font-extrabold uppercase tracking-wider text-caritas-crimson">01 · Compassionate Aid</span>
              <span class="block text-xs text-caritas-slate mt-1 leading-relaxed">Immediate medical, burial, food, and emergency relief for families in crisis.</span>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-stone-200/80 shadow-sm">
              <span class="block text-xs font-extrabold uppercase tracking-wider text-caritas-gold">02 · Self-Reliance</span>
              <span class="block text-xs text-caritas-slate mt-1 leading-relaxed">Sustainable farming, livelihood markets, and youth scholarships.</span>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-stone-200/80 shadow-sm">
              <span class="block text-xs font-extrabold uppercase tracking-wider text-caritas-charcoal">03 · Social Conscience</span>
              <span class="block text-xs text-caritas-slate mt-1 leading-relaxed">Integral human development rooted in Catholic Social Teachings.</span>
            </div>
          </div>

          <!-- Primary CTAs -->
          <div class="flex flex-wrap items-center gap-4 pt-2">
            <a href="#programs" class="px-7 py-3.5 rounded-full bg-caritas-crimson text-white font-bold text-sm shadow-crimson-glow hover:bg-caritas-deep transition-all">
              Explore Our Programs for the Poor
            </a>
            <a href="#who-we-are" class="px-7 py-3.5 rounded-full bg-white text-caritas-charcoal border border-stone-300 font-bold text-sm hover:border-caritas-crimson hover:text-caritas-crimson transition-all">
              Read Our Mission & Mandate
            </a>
          </div>
        </div>

        <!-- Right 5 Columns: Mission Charter & Quick Orientation Card -->
        <div class="lg:col-span-5">
          <div class="relative bg-white rounded-3xl p-7 sm:p-8 shadow-editorial border border-stone-200/90">
            <!-- Top Badge -->
            <div class="flex items-center justify-between mb-6">
              <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-caritas-gold">Our Pastoral Mandate</span>
                <h2 class="text-xl font-extrabold text-caritas-charcoal mt-0.5">Why Cebu Caritas Exists</h2>
              </div>
              <span class="w-11 h-11 rounded-2xl bg-caritas-soft text-caritas-crimson flex items-center justify-center font-extrabold text-sm">
                CCI
              </span>
            </div>

            <!-- Interactive Pillar Preview Tabs inside Hero Card -->
            <div class="grid grid-cols-3 gap-2 mb-5">
              <button onclick="selectHeroIntention('mercy')" id="hero-tab-mercy" class="hero-tab active py-2.5 px-2 rounded-xl border-2 border-caritas-crimson bg-caritas-soft text-caritas-crimson font-extrabold text-xs text-center transition-all cursor-pointer">
                Buhat sa Kalooy
              </button>
              <button onclick="selectHeroIntention('livelihood')" id="hero-tab-livelihood" class="hero-tab py-2.5 px-2 rounded-xl border border-stone-200 hover:border-caritas-crimson text-caritas-charcoal font-bold text-xs text-center transition-all cursor-pointer">
                Balik Uma
              </button>
              <button onclick="selectHeroIntention('youth')" id="hero-tab-youth" class="hero-tab py-2.5 px-2 rounded-xl border border-stone-200 hover:border-caritas-crimson text-caritas-charcoal font-bold text-xs text-center transition-all cursor-pointer">
                YSLEP Scholars
              </button>
            </div>

            <!-- Dynamic Intention Display Box -->
            <div class="bg-caritas-stone rounded-2xl p-5 mb-6 border border-stone-200/70">
              <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-caritas-crimson text-white flex items-center justify-center shrink-0 mt-0.5">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <div>
                  <span id="hero-intention-title" class="block text-sm font-extrabold text-caritas-charcoal">
                    Archbishop Teofilo Camomot Buhat sa Kalooy
                  </span>
                  <p id="hero-intention-desc" class="text-xs text-caritas-slate mt-1.5 leading-relaxed">
                    Providing free medical clinics, diagnostic referrals, medicines, food packs, travel fare, and burial assistance so no poor Cebuano faces illness or grief alone.
                  </p>
                </div>
              </div>
            </div>

            <!-- Official Office Info Footer inside Card -->
            <div class="border-t border-stone-200 pt-5 space-y-2.5 text-xs text-caritas-slate">
              <div class="flex items-center justify-between">
                <span class="font-semibold text-caritas-charcoal">Headquarters:</span>
                <span>P. Burgos St., Brgy. Sto. Niño, Cebu City</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="font-semibold text-caritas-charcoal">Ecclesiastical Scope:</span>
                <span>Parishes across Metro & Province of Cebu</span>
              </div>
            </div>

            <a href="{{ route('assistance') }}" class="mt-6 w-full py-3.5 rounded-xl bg-caritas-charcoal text-white font-bold text-xs uppercase tracking-wider hover:bg-caritas-crimson transition-all flex items-center justify-center gap-2">
              <span>View Direct Assistance & Parish Services</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- INFINITE PASTORAL MISSION TICKER -->
  <div class="bg-caritas-charcoal text-white py-3.5 overflow-hidden border-y border-stone-800">
    <div class="animate-marquee flex items-center gap-10 text-xs font-semibold tracking-wider uppercase">
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-amber"></span> Realizing the Church for the Poor in Cebu</span>
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-crimson"></span> Alay Kapwa Tripod: Humanitarian · Development · Advocacy</span>
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-amber"></span> Arch. Teofilo Camomot Buhat sa Kalooy Health & Crisis Care</span>
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-crimson"></span> CAIFDP Balik Uma & Tabo sa Abot sa Parokya</span>
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-amber"></span> Young Servant Leadership Educational Program (YSLEP)</span>
      <!-- Duplicate for seamless loop -->
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-amber"></span> Realizing the Church for the Poor in Cebu</span>
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-crimson"></span> Alay Kapwa Tripod: Humanitarian · Development · Advocacy</span>
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-amber"></span> Arch. Teofilo Camomot Buhat sa Kalooy Health & Crisis Care</span>
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-crimson"></span> CAIFDP Balik Uma & Tabo sa Abot sa Parokya</span>
      <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-caritas-amber"></span> Young Servant Leadership Educational Program (YSLEP)</span>
    </div>
  </div>

  <!-- WHO WE ARE & ALAY KAPWA TRIPOD SECTION -->
  <section id="who-we-are" class="py-16 lg:py-24 w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
    
    <!-- Crimson Editorial Feature Block: Who We Are -->
    <div class="rounded-[2rem] bg-caritas-crimson text-white p-8 sm:p-12 lg:p-16 shadow-crimson-glow relative overflow-hidden">
      <div class="max-w-4xl space-y-6 relative z-10">
        <span class="inline-block text-xs font-bold uppercase tracking-[0.2em] text-caritas-amber">
          Roman Catholic Archdiocese of Cebu · Social Service Arm
        </span>
        <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-bold tracking-tight leading-tight">
          Who We Are
        </h2>
        <p class="text-base sm:text-lg lg:text-xl font-light text-white/95 leading-[1.8]">
          Cebu Caritas Inc. is the frontline social service and pastoral development arm of the Roman Catholic Archdiocese of Cebu, committed to realizing the vision of a “Church for the Poor.” Serving marginalized communities across Cebu, it stands in solidarity with the poorest of the poor in their struggle against poverty, social injustice, and ecological degradation.
        </p>
        <p class="text-base sm:text-lg lg:text-xl font-light text-white/95 leading-[1.8]">
          Guided by Catholic Social Teachings and the <strong class="font-semibold">Alay Kapwa</strong> spirit of Lenten solidarity, Cebu Caritas Inc. is geared toward total human development, immediate merciful aid in times of crisis, sustainable grassroots livelihood, and forming Christian communities with an active social conscience.
        </p>
      </div>
      <!-- Subtle decorative emblem watermark -->
      <svg class="w-72 h-72 text-white/[0.06] absolute -right-10 -bottom-12 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
        <path d="M11 2h2v6h6v2h-6v12h-2V10H5V8h6V2z"/>
      </svg>
    </div>

    <!-- THE ALAY KAPWA TRIPOD: HOW CEBU CARITAS SERVES THE POOR -->
    <div id="alay-kapwa" class="bg-white rounded-[2rem] p-8 sm:p-12 shadow-editorial border border-stone-200/80">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-10 gap-6">
        <div>
          <span class="text-xs font-bold uppercase tracking-[0.2em] text-caritas-crimson">Our Pastoral Framework</span>
          <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-caritas-charcoal mt-1">
            The Alay Kapwa Tripod of Service
          </h3>
        </div>
        <p class="text-sm text-caritas-slate max-w-xl font-light">
          Every program of Cebu Caritas Inc. is anchored on three interconnected pillars designed to uplift poor families from emergency survival to dignified self-reliance.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Pillar 1: Humanitarian -->
        <div class="rounded-3xl p-7 bg-caritas-stone border border-stone-200/90 hover:border-caritas-crimson transition-colors flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-caritas-crimson text-white flex items-center justify-center font-extrabold text-base mb-5 shadow-sm">
              01
            </div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-caritas-crimson">Immediate Mercy</span>
            <h4 class="text-xl font-extrabold text-caritas-charcoal mt-1 mb-3">Humanitarian Ministry</h4>
            <p class="text-sm text-caritas-slate font-light leading-relaxed">
              Responding swiftly when poor families face sudden illness, death in the family, typhoons, fires, or displacement—providing free medical care, medicines, food packs, burial aid, and emergency shelter.
            </p>
          </div>
          <div class="mt-6 pt-4 border-t border-stone-200/80 text-xs font-bold text-caritas-charcoal">
            Key Programs: Buhat sa Kalooy · RERR · Balay sa Kabus
          </div>
        </div>

        <!-- Pillar 2: Development -->
        <div class="rounded-3xl p-7 bg-caritas-stone border border-stone-200/90 hover:border-caritas-gold transition-colors flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-caritas-gold text-caritas-charcoal flex items-center justify-center font-extrabold text-base mb-5 shadow-sm">
              02
            </div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-caritas-gold">Long-Term Empowerment</span>
            <h4 class="text-xl font-extrabold text-caritas-charcoal mt-1 mb-3">Development Ministry</h4>
            <p class="text-sm text-caritas-slate font-light leading-relaxed">
              Breaking generational poverty by equipping smallholder farmers with sustainable agriculture, linking parish producers directly to consumers, and funding college education for underprivileged youth.
            </p>
          </div>
          <div class="mt-6 pt-4 border-t border-stone-200/80 text-xs font-bold text-caritas-charcoal">
            Key Programs: CAIFDP Balik Uma · Tabo sa Parokya · YSLEP
          </div>
        </div>

        <!-- Pillar 3: Advocacy -->
        <div class="rounded-3xl p-7 bg-caritas-stone border border-stone-200/90 hover:border-caritas-charcoal transition-colors flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-caritas-charcoal text-white flex items-center justify-center font-extrabold text-base mb-5 shadow-sm">
              03
            </div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-caritas-slate">Justice & Stewardship</span>
            <h4 class="text-xl font-extrabold text-caritas-charcoal mt-1 mb-3">Advocacy & Formation</h4>
            <p class="text-sm text-caritas-slate font-light leading-relaxed">
              Forming Parish Social Action Ministries (PSAM), promoting public health awareness (HIV/AIDS & TB prevention), caring for our common home, and defending the dignity of the poor.
            </p>
          </div>
          <div class="mt-6 pt-4 border-t border-stone-200/80 text-xs font-bold text-caritas-charcoal">
            Key Programs: Catholic Social Teachings · Parish Formation
          </div>
        </div>
      </div>
    </div>

  </section>

  <!-- BENTO-GRID PROGRAMS FOR THE POOR -->
  <section id="programs" class="py-12 lg:py-20 w-full mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
      <div>
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-caritas-crimson">Concrete Action for Marginalized Cebuanos</span>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-caritas-charcoal mt-1">
          Programs Serving the Poor
        </h2>
        <p class="text-sm text-caritas-slate mt-2 max-w-2xl font-light">
          Explore the core initiatives of Cebu Caritas Inc. across Metro Cebu and provincial parishes. Click any program card to view full services and how poor families benefit.
        </p>
      </div>

      <!-- Category Filter Tabs -->
      <div class="flex flex-wrap gap-2" id="program-filters">
        <button onclick="filterPrograms('all')" class="filter-btn active px-4 py-2 rounded-full text-xs font-bold bg-caritas-charcoal text-white transition-all cursor-pointer">All Programs</button>
        <button onclick="filterPrograms('humanitarian')" class="filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white text-caritas-slate border border-stone-200 hover:border-caritas-crimson transition-all cursor-pointer">Health & Relief</button>
        <button onclick="filterPrograms('development')" class="filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white text-caritas-slate border border-stone-200 hover:border-caritas-crimson transition-all cursor-pointer">Livelihood & Youth</button>
        <button onclick="filterPrograms('advocacy')" class="filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white text-caritas-slate border border-stone-200 hover:border-caritas-crimson transition-all cursor-pointer">Formation & Advocacy</button>
      </div>
    </div>

    <!-- Asymmetric Bento Grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6" id="bento-grid">
      
      <!-- Card 1: Arch. Teofilo Camomot Buhat sa Kalooy (Large Featured 7 Cols) -->
      <article data-category="humanitarian" class="bento-card md:col-span-7 bg-caritas-charcoal text-white rounded-3xl p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
        <div class="relative z-10">
          <div class="flex items-center justify-between mb-6">
            <span class="px-3 py-1 rounded-full bg-caritas-amber text-caritas-charcoal text-[11px] font-bold uppercase tracking-wider">Flagship Mercy & Health Ministry</span>
            <span class="text-xs text-stone-400 font-semibold">Buhat sa Kalooy</span>
          </div>
          <h3 class="text-2xl sm:text-3xl font-extrabold leading-snug mb-3">
            Archbishop Teofilo Camomot Buhat sa Kalooy Program
          </h3>
          <p class="text-stone-300 text-sm sm:text-base leading-relaxed max-w-xl font-light">
            Named after Cebu’s beloved shepherd of the poor, this program delivers free medical clinics, diagnostic laboratory referrals, medicines, medical missions, and emergency aid for food, travel fare, clothing, and burial expenses.
          </p>
        </div>

        <div class="relative z-10 mt-8 pt-6 border-t border-white/10 flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-6">
            <div>
              <span class="block text-xl font-extrabold text-caritas-amber">Free Clinic</span>
              <span class="text-[11px] text-stone-400">Consultations & Meds</span>
            </div>
            <div>
              <span class="block text-xl font-extrabold text-white">5 Aid Pillars</span>
              <span class="text-[11px] text-stone-400">Food, Travel, Burial, Clothes, Referral</span>
            </div>
          </div>
          <button onclick="openProgramModal('kalooy')" class="px-5 py-2.5 rounded-full bg-white text-caritas-charcoal text-xs font-bold hover:bg-caritas-amber transition-colors cursor-pointer">
            Program Details →
          </button>
        </div>
      </article>

      <!-- Card 2: Relief, Emergency Response & Rehabilitation (5 Cols) -->
      <article data-category="humanitarian" class="bento-card md:col-span-5 bg-caritas-crimson text-white rounded-3xl p-8 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between mb-5">
            <span class="px-3 py-1 rounded-full bg-white/15 text-white text-[11px] font-bold uppercase tracking-wider">Disaster & Shelter</span>
            <span class="text-xs text-white/80 font-semibold">RERR & Balay sa Kabus</span>
          </div>
          <h3 class="text-2xl sm:text-3xl font-extrabold leading-snug mb-3">
            Relief, Emergency Response & Rehabilitation
          </h3>
          <p class="text-white/90 text-sm leading-relaxed font-light">
            Mobilizing parish networks across Cebu during typhoons, fires, earthquakes, and crises—providing immediate food packs, clean water, and resilient housing recovery through <strong class="font-semibold">Balay sa Kabus</strong>.
          </p>
        </div>

        <div class="mt-8 pt-5 border-t border-white/15 flex items-center justify-between">
          <span class="text-xs font-semibold text-caritas-amber">Rapid Parish Disaster Response</span>
          <button onclick="openProgramModal('rerr')" class="px-4 py-2 rounded-full bg-caritas-charcoal text-white text-xs font-bold hover:bg-white hover:text-caritas-charcoal transition-colors cursor-pointer">
            Learn More →
          </button>
        </div>
      </article>

      <!-- Card 3: CAIFDP - Balik Uma & Tabo sa Abot sa Parokya (4 Cols) -->
      <article data-category="development" class="bento-card md:col-span-4 bg-white rounded-3xl p-7 border border-stone-200/90 flex flex-col justify-between">
        <div>
          <span class="inline-block px-3 py-1 rounded-full bg-caritas-soft text-caritas-crimson text-[11px] font-bold uppercase tracking-wider mb-4">
            Sustainable Agriculture
          </span>
          <h3 class="text-xl font-extrabold text-caritas-charcoal mb-2">
            CAIFDP: Balik Uma & Tabo sa Abot sa Parokya
          </h3>
          <p class="text-sm text-caritas-slate leading-relaxed font-light">
            The Cebu Archdiocesan Integrated Farming Development Program empowers rural farmers through organic farming and direct parish farmers’ markets (<em class="italic">Tabo</em>) for fair income.
          </p>
        </div>
        <div class="mt-6 pt-4 border-t border-stone-100 flex items-center justify-between">
          <span class="text-xs font-bold text-caritas-gold">Food Security & Livelihood</span>
          <button onclick="openProgramModal('caifdp')" class="text-xs font-bold text-caritas-crimson hover:underline cursor-pointer">Explore →</button>
        </div>
      </article>

      <!-- Card 4: YSLEP Cebu (4 Cols) -->
      <article data-category="development" class="bento-card md:col-span-4 bg-white rounded-3xl p-7 border border-stone-200/90 flex flex-col justify-between">
        <div>
          <span class="inline-block px-3 py-1 rounded-full bg-amber-50 text-caritas-gold text-[11px] font-bold uppercase tracking-wider mb-4">
            Youth Scholarship & Leadership
          </span>
          <h3 class="text-xl font-extrabold text-caritas-charcoal mb-2">
            Young Servant Leadership Educational Program (YSLEP)
          </h3>
          <p class="text-sm text-caritas-slate leading-relaxed font-light">
            Providing college financial grants, values formation, and community service mentorship to poor but deserving Cebuano youth so they become servant leaders for their parishes.
          </p>
        </div>
        <div class="mt-6 pt-4 border-t border-stone-100 flex items-center justify-between">
          <span class="text-xs font-bold text-caritas-charcoal">Education Breaking Poverty</span>
          <button onclick="openProgramModal('yslep')" class="text-xs font-bold text-caritas-crimson hover:underline cursor-pointer">Explore →</button>
        </div>
      </article>

      <!-- Card 5: Formation, Public Health & Social Advocacy (4 Cols) -->
      <article data-category="advocacy" class="bento-card md:col-span-4 bg-caritas-warm rounded-3xl p-7 border border-stone-200/90 flex flex-col justify-between">
        <div>
          <span class="inline-block px-3 py-1 rounded-full bg-stone-200 text-caritas-charcoal text-[11px] font-bold uppercase tracking-wider mb-4">
            Catholic Social Teachings
          </span>
          <h3 class="text-xl font-extrabold text-caritas-charcoal mb-2">
            Parish Formation & Public Health Advocacy
          </h3>
          <p class="text-sm text-caritas-slate leading-relaxed font-light">
            Strengthening Parish Social Action Ministries (PSAM), conducting First Aid & Basic Life Support training, and leading compassionate HIV/AIDS and Tuberculosis awareness campaigns.
          </p>
        </div>
        <div class="mt-6 pt-4 border-t border-stone-200/70 flex items-center justify-between">
          <span class="text-xs font-bold text-caritas-crimson">Grassroots Solidarity</span>
          <button onclick="openProgramModal('advocacy')" class="text-xs font-bold text-caritas-charcoal hover:text-caritas-crimson cursor-pointer">Explore →</button>
        </div>
      </article>

    </div>
  </section>

  <!-- HOW WE SERVE & DIRECT ASSISTANCE / PARISH COORDINATION HUB -->
  <section id="assistance" class="py-14 lg:py-20 bg-caritas-warm border-y border-stone-200/80">
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        
        <!-- Left 6 Cols: Direct Assistance Guide for Families in Need -->
        <div class="lg:col-span-6 bg-white rounded-3xl p-8 sm:p-10 shadow-editorial border border-stone-200/80 flex flex-col justify-between">
          <div>
            <div class="flex items-center gap-2 text-caritas-crimson text-xs font-bold uppercase tracking-widest mb-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
              Direct Pastoral Assistance
            </div>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-caritas-charcoal mb-3">
              How Cebu Caritas Walks With Families in Crisis
            </h3>
            <p class="text-sm text-caritas-slate mb-6 leading-relaxed font-light">
              Through our <strong class="font-semibold text-caritas-charcoal">Buhat sa Kalooy</strong> desk at P. Burgos St., Cebu City and our parish social action coordinators, indigent individuals and families can access compassionate accompaniment:
            </p>

            <!-- Structured Assistance Directory -->
            <div class="space-y-3.5">
              <div class="p-4 rounded-2xl bg-caritas-stone border border-stone-200/80 flex items-start gap-3.5">
                <span class="w-8 h-8 rounded-xl bg-caritas-crimson text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">01</span>
                <div>
                  <h4 class="text-sm font-extrabold text-caritas-charcoal">Free Medical Clinic & Diagnostic Referrals</h4>
                  <p class="text-xs text-caritas-slate mt-1 leading-relaxed">Outpatient consultations, basic medicines, medical mission outreach, and partner hospital laboratory referrals for indigent patients.</p>
                </div>
              </div>

              <div class="p-4 rounded-2xl bg-caritas-stone border border-stone-200/80 flex items-start gap-3.5">
                <span class="w-8 h-8 rounded-xl bg-caritas-gold text-caritas-charcoal font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">02</span>
                <div>
                  <h4 class="text-sm font-extrabold text-caritas-charcoal">Immediate Food, Travel & Burial Aid</h4>
                  <p class="text-xs text-caritas-slate mt-1 leading-relaxed">Emergency food packs, stranded traveler fare assistance, clothing distribution, and dignified burial support for bereaved poor families.</p>
                </div>
              </div>

              <div class="p-4 rounded-2xl bg-caritas-stone border border-stone-200/80 flex items-start gap-3.5">
                <span class="w-8 h-8 rounded-xl bg-caritas-charcoal text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">03</span>
                <div>
                  <h4 class="text-sm font-extrabold text-caritas-charcoal">Parish Endorsement & Social Casework</h4>
                  <p class="text-xs text-caritas-slate mt-1 leading-relaxed">Coordinated pastoral assessment with your local Parish Social Action Ministry (PSAM) to ensure holistic family support.</p>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-7 pt-5 border-t border-stone-200 flex flex-wrap items-center justify-between gap-3 text-xs">
            <span class="font-semibold text-caritas-charcoal">Walk-in & Hotline: <strong class="text-caritas-crimson">(032) 255-8835</strong></span>
            <span class="text-caritas-slate">Mon–Fri · 8:00 AM – 5:00 PM</span>
          </div>
        </div>

        <!-- Right 6 Cols: Link to the dedicated assistance page -->
        <div class="lg:col-span-6 bg-caritas-charcoal text-white rounded-3xl p-8 sm:p-10 shadow-editorial flex flex-col justify-between relative overflow-hidden">
          <div>
            <span class="inline-block px-3 py-1 rounded-full bg-caritas-crimson text-white text-[11px] font-bold uppercase tracking-wider mb-4">
              Need support?
            </span>
            <h3 class="text-2xl sm:text-3xl font-extrabold leading-tight mb-3">Contact our Social Action Desk</h3>
            <p class="text-stone-300 text-lg leading-relaxed mb-6 font-light">
              Visit the dedicated assistance page for support information and the inquiry form. You can also call our office at <strong class="text-white">(032) 255-8835</strong>.
            </p>
            <a href="{{ route('assistance') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-caritas-amber text-caritas-charcoal font-extrabold hover:bg-white transition-colors">
              Go to Seek Assistance
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- PASTORAL IMPACT & VOICES OF SOLIDARITY -->
  <section id="stories" class="py-16 lg:py-24 w-full mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.2em] text-caritas-crimson">Testimonies of Hope in Cebu</span>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-caritas-charcoal mt-1">
        Communities Transformed Through Solidarity
      </h2>
    </div>

    <div class="bg-white rounded-3xl p-8 sm:p-12 shadow-editorial border border-stone-200/80 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-4 space-y-3" id="story-tabs">
        <button onclick="selectStory(0)" class="story-tab active w-full text-left p-4 rounded-2xl border-2 border-caritas-crimson bg-caritas-soft transition-all cursor-pointer">
          <span class="block text-xs font-bold uppercase text-caritas-crimson">CAIFDP · Balik Uma</span>
          <span class="block font-extrabold text-caritas-charcoal text-base mt-0.5">Upland Farmers of Cebu</span>
        </button>
        <button onclick="selectStory(1)" class="story-tab w-full text-left p-4 rounded-2xl border border-stone-200 hover:border-caritas-crimson transition-all cursor-pointer">
          <span class="block text-xs font-bold uppercase text-caritas-slate">Buhat sa Kalooy</span>
          <span class="block font-extrabold text-caritas-charcoal text-base mt-0.5">Dignified Care in Medical Crisis</span>
        </button>
        <button onclick="selectStory(2)" class="story-tab w-full text-left p-4 rounded-2xl border border-stone-200 hover:border-caritas-crimson transition-all cursor-pointer">
          <span class="block text-xs font-bold uppercase text-caritas-slate">YSLEP Cebu</span>
          <span class="block font-extrabold text-caritas-charcoal text-base mt-0.5">Parish Youth Servant Leaders</span>
        </button>
      </div>

      <div class="lg:col-span-8 lg:pl-8 lg:border-l border-stone-200">
        <span id="story-badge" class="inline-block px-3 py-1 rounded-full bg-caritas-crimson text-white text-[11px] font-bold uppercase tracking-wider mb-4">
          CAIFDP · Sustainable Agriculture
        </span>
        <blockquote id="story-quote" class="text-xl sm:text-2xl font-bold text-caritas-charcoal leading-relaxed mb-6">
          “Through Cebu Caritas’ Balik Uma training and Tabo sa Abot sa Parokya, our small farming families no longer rely on middlemen—we bring fresh harvests straight to parish communities and sustain our children’s schooling.”
        </blockquote>
        <div class="flex items-center justify-between flex-wrap gap-4">
          <div>
            <p id="story-author" class="font-extrabold text-caritas-charcoal text-sm">Cebu Archdiocesan Farmers’ Cluster</p>
            <p id="story-role" class="text-xs text-caritas-slate">Partner Rural Parish Community, Archdiocese of Cebu</p>
          </div>
          <a href="#programs" class="px-5 py-2.5 rounded-full bg-caritas-charcoal text-white text-xs font-bold hover:bg-caritas-crimson transition-colors">
            Explore All Programs →
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- STRUCTURED EDITORIAL FOOTER -->
  <footer class="bg-caritas-charcoal text-stone-300 pt-16 pb-10 border-t border-stone-800">
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
        
        <!-- Brand Column -->
        <div class="lg:col-span-4 space-y-4">
          <div class="inline-flex rounded-xl bg-white p-1">
            <img src="{{ asset('images/cebu-caritas-logo.png') }}" alt="Cebu Caritas Inc." class="h-16 w-auto max-w-[90px] object-contain">
          </div>
          <p class="text-xs text-stone-400 leading-relaxed font-light">
            The official social service and pastoral development arm of the Roman Catholic Archdiocese of Cebu—standing in solidarity with the poorest of the poor toward integral human development and a Church for the Poor.
          </p>
          <p class="text-[11px] text-caritas-amber font-semibold">
            Cebu Caritas Bldg., P. Burgos St., Brgy. Sto. Niño, Cebu City
          </p>
        </div>

        <!-- Alay Kapwa Pillars -->
        <div class="lg:col-span-2 space-y-2.5 text-xs">
          <h4 class="font-bold text-white uppercase tracking-wider mb-3">Alay Kapwa</h4>
          <ul class="space-y-2 text-stone-400">
            <li><a href="#alay-kapwa" class="hover:text-white transition-colors">Humanitarian Ministry</a></li>
            <li><a href="#alay-kapwa" class="hover:text-white transition-colors">Development Ministry</a></li>
            <li><a href="#alay-kapwa" class="hover:text-white transition-colors">Advocacy & Formation</a></li>
            <li><a href="#who-we-are" class="hover:text-white transition-colors">Catholic Social Teachings</a></li>
          </ul>
        </div>

        <!-- Core Programs -->
        <div class="lg:col-span-3 space-y-2.5 text-xs">
          <h4 class="font-bold text-white uppercase tracking-wider mb-3">Core Programs</h4>
          <ul class="space-y-2 text-stone-400">
            <li><a href="#programs" class="hover:text-white transition-colors">Buhat sa Kalooy (Health & Aid)</a></li>
            <li><a href="#programs" class="hover:text-white transition-colors">Relief & Balay sa Kabus</a></li>
            <li><a href="#programs" class="hover:text-white transition-colors">CAIFDP Balik Uma & Tabo</a></li>
            <li><a href="#programs" class="hover:text-white transition-colors">YSLEP Youth Scholarships</a></li>
            <li><a href="#programs" class="hover:text-white transition-colors">HIV/AIDS & TB Advocacy</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="lg:col-span-3 space-y-2.5 text-xs">
          <h4 class="font-bold text-white uppercase tracking-wider mb-3">Contact & Office</h4>
          <p class="text-white font-semibold">(032) 255-8835</p>
          <p class="text-stone-400">cebucaritas@gmail.com</p>
          <p class="text-stone-400">Archdiocese of Cebu · Central Visayas, Philippines</p>
          <div class="flex items-center gap-3 pt-2">
            <button type="button" aria-haspopup="dialog" aria-controls="social-action-contact" onclick="document.getElementById('social-action-contact').showModal()" class="px-3.5 py-2 rounded-lg bg-caritas-crimson text-white font-bold hover:bg-caritas-deep transition-colors">Contact Social Action Desk</button>
          </div>
        </div>

      </div>

      <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-[11px] text-stone-500 gap-4">
        <p>© 2026 Cebu Caritas Inc. — Roman Catholic Archdiocese of Cebu. All Rights Reserved.</p>
        <p>Guided by Catholic Social Teachings · Serving the Poor of Cebu</p>
      </div>
    </div>
  </footer>

  <dialog id="social-action-contact" aria-labelledby="social-action-contact-title" class="w-full max-w-2xl rounded-3xl p-0 shadow-2xl">
    <div class="p-6 sm:p-8">
      <div class="flex items-start justify-between gap-4">
        <div>
          <p class="text-caritas-crimson font-bold uppercase tracking-widest text-sm">Contact & Office</p>
          <h2 id="social-action-contact-title" class="text-2xl sm:text-3xl font-extrabold mt-1">Cebu Caritas Social Action Desk</h2>
        </div>
        <form method="dialog">
          <button aria-label="Close contact details" class="w-10 h-10 rounded-full bg-caritas-stone text-caritas-charcoal font-bold hover:bg-caritas-soft">✕</button>
        </form>
      </div>
      <p class="text-caritas-slate text-base sm:text-lg mt-4">The Social Action Desk of Cebu Caritas Inc., the social service arm of the Roman Catholic Archdiocese of Cebu.</p>

      <dl class="grid sm:grid-cols-2 gap-4 mt-6 text-base">
        <div class="bg-caritas-stone rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Telephone</dt>
          <dd class="mt-1"><a class="text-caritas-crimson font-semibold" href="tel:0322558835">(032) 255-8835</a></dd>
        </div>
        <div class="bg-caritas-stone rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Email</dt>
          <dd class="mt-1"><a class="text-caritas-crimson font-semibold break-all" href="mailto:cebucaritas@gmail.com">cebucaritas@gmail.com</a></dd>
        </div>
        <div class="bg-caritas-stone rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Office address</dt>
          <dd class="text-caritas-slate mt-1">Cebu Caritas Bldg., P. Burgos St., Brgy. Sto. Niño, Cebu City</dd>
        </div>
        <div class="bg-caritas-stone rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Office hours</dt>
          <dd class="text-caritas-slate mt-1">Monday–Friday, 8:00 AM–5:00 PM</dd>
        </div>
        <div class="sm:col-span-2 bg-caritas-soft rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Service area</dt>
          <dd class="text-caritas-slate mt-1">Parishes and communities across Metro Cebu and the Province of Cebu; Archdiocese of Cebu, Central Visayas, Philippines.</dd>
        </div>
      </dl>
      <div class="flex flex-col sm:flex-row gap-3 mt-6">
        <a href="{{ route('assistance') }}" class="inline-flex justify-center px-5 py-3 rounded-xl bg-caritas-crimson text-white font-bold hover:bg-caritas-deep">Seek assistance</a>
        <form method="dialog">
          <button class="w-full px-5 py-3 rounded-xl border border-stone-300 font-bold hover:bg-caritas-stone">Close</button>
        </form>
      </div>
    </div>
  </dialog>

  <!-- PROGRAM DETAIL MODAL -->
  <div id="program-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-caritas-charcoal/70 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-7 sm:p-8 shadow-2xl border border-stone-200 relative">
      <button onclick="closeProgramModal()" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-stone-100 text-caritas-charcoal flex items-center justify-center hover:bg-caritas-crimson hover:text-white transition-colors cursor-pointer">
        ✕
      </button>
      <span id="pm-badge" class="inline-block px-3 py-1 rounded-full bg-caritas-soft text-caritas-crimson text-[11px] font-bold uppercase tracking-wider mb-3">Program</span>
      <h3 id="pm-title" class="text-2xl font-extrabold text-caritas-charcoal mb-3">Program Title</h3>
      <p id="pm-desc" class="text-sm text-caritas-slate leading-relaxed mb-5 font-light">Program description.</p>
      <div class="bg-caritas-stone rounded-2xl p-4 mb-6 border border-stone-200">
        <span class="block text-xs font-bold uppercase text-caritas-charcoal mb-1.5">How This Serves the Poor of Cebu:</span>
        <p id="pm-impact" class="text-xs text-caritas-slate leading-relaxed">Impact details.</p>
      </div>
      <div class="flex gap-3">
        <button onclick="closeProgramModal(); document.getElementById('assistance').scrollIntoView({behavior:'smooth'});" class="flex-1 py-3 rounded-xl bg-caritas-crimson text-white font-bold text-xs uppercase tracking-wider hover:bg-caritas-deep transition-colors cursor-pointer">
          Coordinate With This Program
        </button>
        <button onclick="closeProgramModal()" class="px-5 py-3 rounded-xl border border-stone-300 text-caritas-charcoal font-bold text-xs uppercase tracking-wider hover:border-caritas-charcoal transition-colors cursor-pointer">
          Close
        </button>
      </div>
    </div>
  </div>

  <script>
    // Hero Intention Switcher
    const heroIntentions = {
      mercy: {
        title: 'Archbishop Teofilo Camomot Buhat sa Kalooy',
        desc: 'Providing free medical clinics, diagnostic referrals, medicines, food packs, travel fare, and burial assistance so no poor Cebuano faces illness or grief alone.'
      },
      livelihood: {
        title: 'CAIFDP: Balik Uma & Tabo sa Abot sa Parokya',
        desc: 'Equipping smallholder Cebuano farmers with sustainable organic agriculture and direct parish market access so rural families achieve dignified, self-reliant livelihoods.'
      },
      youth: {
        title: 'Young Servant Leadership Educational Program (YSLEP)',
        desc: 'Empowering underprivileged yet deserving Cebuano youth with college scholarships, spiritual formation, and grassroots parish leadership training.'
      }
    };

    function selectHeroIntention(key) {
      const data = heroIntentions[key];
      document.getElementById('hero-intention-title').innerText = data.title;
      document.getElementById('hero-intention-desc').innerText = data.desc;

      document.querySelectorAll('.hero-tab').forEach(btn => {
        btn.classList.remove('border-2', 'border-caritas-crimson', 'bg-caritas-soft', 'text-caritas-crimson', 'font-extrabold');
        btn.classList.add('border', 'border-stone-200', 'text-caritas-charcoal', 'font-bold');
      });

      const activeBtn = document.getElementById('hero-tab-' + key);
      activeBtn.classList.remove('border', 'border-stone-200', 'text-caritas-charcoal', 'font-bold');
      activeBtn.classList.add('border-2', 'border-caritas-crimson', 'bg-caritas-soft', 'text-caritas-crimson', 'font-extrabold');
    }

    // Program Filter Logic
    function filterPrograms(category) {
      document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('bg-caritas-charcoal', 'text-white');
        btn.classList.add('bg-white', 'text-caritas-slate', 'border', 'border-stone-200');
      });
      event.target.classList.remove('bg-white', 'text-caritas-slate', 'border', 'border-stone-200');
      event.target.classList.add('bg-caritas-charcoal', 'text-white');

      document.querySelectorAll('#bento-grid article').forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // Program Details Modal Data
    const programDetails = {
      kalooy: {
        badge: 'Humanitarian · Health & Crisis Care',
        title: 'Archbishop Teofilo Camomot Buhat sa Kalooy Program',
        desc: 'Honoring the legacy of Archbishop Teofilo Camomot, this frontline ministry serves indigent Cebuanos walking into Cebu Caritas Inc. and parish missions with holistic health and immediate crisis relief.',
        impact: 'Includes a Free Medical Clinic, free medicines, medical missions, partner hospital laboratory/diagnostic referrals, First Aid/CPR training, plus immediate Travel, Food, Burial, and Clothing assistance.'
      },
      rerr: {
        badge: 'Humanitarian · Disaster & Shelter',
        title: 'Relief, Emergency Response & Rehabilitation (RERR)',
        desc: 'When typhoons, urban fires, earthquakes, or public emergencies strike Cebu, Cebu Caritas mobilizes parishes to deliver rapid relief and long-term shelter recovery.',
        impact: 'Provides immediate family food packs, clean water, hygiene kits, psychosocial support, and dignified housing rehabilitation through the Balay sa Kabus shelter initiative.'
      },
      caifdp: {
        badge: 'Development · Sustainable Farming',
        title: 'CAIFDP: Balik Uma & Tabo sa Abot sa Parokya',
        desc: 'The Cebu Archdiocesan Integrated Farming Development Program addresses rural poverty by restoring sustainable, chemical-free agriculture and fair local trade.',
        impact: 'Trains smallholder farmers in organic farming (Balik Uma) and establishes weekend parish farmers’ markets (Tabo sa Abot sa Parokya) so farmers earn fair prices without middlemen.'
      },
      yslep: {
        badge: 'Development · Youth Education',
        title: 'Young Servant Leadership Educational Program (YSLEP)',
        desc: 'Education is one of the surest pathways out of generational poverty. YSLEP invests in poor but academically determined Cebuano students.',
        impact: 'Provides tertiary educational subsidies, spiritual and moral formation, and active weekend parish volunteer immersion to raise servant leaders in Cebu.'
      },
      advocacy: {
        badge: 'Advocacy · Formation & Public Health',
        title: 'Parish Formation & Public Health Advocacy',
        desc: 'Building a Church with an active social conscience across all vicariates and parishes of the Roman Catholic Archdiocese of Cebu.',
        impact: 'Organizes Parish Social Action Ministries (PSAM), promotes Catholic Social Teachings, ecological stewardship, and compassionate HIV/AIDS and Tuberculosis awareness.'
      }
    };

    function openProgramModal(key) {
      const data = programDetails[key];
      document.getElementById('pm-badge').innerText = data.badge;
      document.getElementById('pm-title').innerText = data.title;
      document.getElementById('pm-desc').innerText = data.desc;
      document.getElementById('pm-impact').innerText = data.impact;
      const modal = document.getElementById('program-modal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeProgramModal() {
      const modal = document.getElementById('program-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    // Voices of Solidarity Switcher
    const stories = [
      {
        badge: 'CAIFDP · Sustainable Agriculture',
        quote: '“Through Cebu Caritas’ Balik Uma training and Tabo sa Abot sa Parokya, our small farming families no longer rely on middlemen—we bring fresh harvests straight to parish communities and sustain our children’s schooling.”',
        author: 'Cebu Archdiocesan Farmers’ Cluster',
        role: 'Partner Rural Parish Community, Archdiocese of Cebu'
      },
      {
        badge: 'Buhat sa Kalooy · Compassionate Care',
        quote: '“When my husband fell critically ill and we had nothing left for laboratory tests and medicines, Cebu Caritas’ Buhat sa Kalooy desk welcomed us with dignity, free clinic care, and hospital referrals.”',
        author: 'Beneficiary Family, Metro Cebu',
        role: 'Assisted via Cebu Caritas Bldg., P. Burgos St.'
      },
      {
        badge: 'YSLEP · Youth Servant Leadership',
        quote: '“Being a Cebu Caritas YSLEP scholar taught me that education is not just for personal success—it is a calling to serve the poorest families in our own parish with compassion and faith.”',
        author: 'YSLEP Scholar Graduate',
        role: 'Parish Social Action Youth Volunteer, Cebu'
      }
    ];

    function selectStory(idx) {
      const s = stories[idx];
      document.getElementById('story-badge').innerText = s.badge;
      document.getElementById('story-quote').innerText = s.quote;
      document.getElementById('story-author').innerText = s.author;
      document.getElementById('story-role').innerText = s.role;

      document.querySelectorAll('.story-tab').forEach((tab, i) => {
        if (i === idx) {
          tab.classList.add('border-2', 'border-caritas-crimson', 'bg-caritas-soft');
          tab.classList.remove('border', 'border-stone-200');
          tab.querySelector('span:first-child').classList.replace('text-caritas-slate', 'text-caritas-crimson');
        } else {
          tab.classList.remove('border-2', 'border-caritas-crimson', 'bg-caritas-soft');
          tab.classList.add('border', 'border-stone-200');
          tab.querySelector('span:first-child').classList.replace('text-caritas-crimson', 'text-caritas-slate');
        }
      });
    }
  </script>
</body>
</html>