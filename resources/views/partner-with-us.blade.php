<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Partner With Us — Cebu Caritas Inc.</title>
  <script src="https://cdn.tailwindcss.com"></script>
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
          fontFamily: { sans: ['Montserrat', 'sans-serif'] }
        }
      }
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: Montserrat, sans-serif; color: #1E1E24; background: #FAF8F5; line-height: 1.7; }
    dialog::backdrop { background: rgba(30, 30, 36, 0.72); backdrop-filter: blur(4px); }
  </style>
</head>
<body>
  <header class="bg-white border-b border-stone-200">
    <div class="w-full mx-auto px-5 sm:px-8 py-5 flex flex-wrap items-center justify-between gap-4">
      <a href="{{ route('home') }}" aria-label="Cebu Caritas homepage" class="inline-flex items-center"><img src="{{ asset('images/cebu-caritas-logo.png') }}" alt="Cebu Caritas Inc." class="h-16 w-auto max-w-[90px] object-contain"></a>
      <nav aria-label="Main navigation" class="flex flex-wrap items-center gap-3 sm:gap-6 font-semibold text-base">
        <a href="{{ route('home') }}" class="hover:text-caritas-crimson">Home</a>
        <a href="{{ route('assistance') }}" class="hover:text-caritas-crimson">Seek Assistance</a>
        <a href="{{ route('partners') }}" class="hover:text-caritas-crimson">Our Partners</a>
        <a href="{{ route('partnership') }}" aria-current="page" class="text-caritas-crimson">Partner With Us</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="bg-caritas-charcoal text-white px-5 sm:px-8 py-14 sm:py-20">
      <div class="max-w-6xl mx-auto">
        <p class="text-caritas-amber font-bold uppercase tracking-widest text-sm mb-3">Alay Kapwa · Walking together</p>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight max-w-4xl">Partner with Cebu Caritas.</h1>
        <p class="text-lg sm:text-xl text-stone-200 mt-5 max-w-3xl">Join our work for a Church for the Poor through service, solidarity, and long-term support for communities across Cebu.</p>
        <button type="button" aria-haspopup="dialog" aria-controls="company-details" onclick="document.getElementById('company-details').showModal()" class="inline-flex mt-8 px-7 py-3.5 rounded-xl bg-caritas-amber text-caritas-charcoal font-bold hover:bg-white transition-colors">Email our partnership team</button>
      </div>
    </section>

    <section class="px-5 sm:px-8 py-12 sm:py-16">
      <div class="max-w-6xl mx-auto">
        <div class="max-w-3xl mb-9">
          <p class="text-caritas-crimson font-bold uppercase tracking-widest text-sm">Ways to work together</p>
          <h2 class="text-3xl sm:text-4xl font-extrabold mt-2">Make a practical difference</h2>
          <p class="text-caritas-slate text-lg mt-3">We welcome conversations with parishes, organizations, professionals, and people who want to support Cebu communities.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <span class="text-caritas-crimson font-extrabold text-lg">01</span>
            <h3 class="text-xl sm:text-2xl font-bold mt-3">Support compassionate aid</h3>
            <p class="text-caritas-slate text-lg mt-2">Help sustain medical services, medicines, emergency food, travel assistance, and dignified burial support for families in crisis.</p>
          </article>
          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <span class="text-caritas-gold font-extrabold text-lg">02</span>
            <h3 class="text-xl sm:text-2xl font-bold mt-3">Volunteer your skills</h3>
            <p class="text-caritas-slate text-lg mt-2">Explore parish-based service, medical missions, and other volunteer opportunities with Cebu Caritas.</p>
          </article>
          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <span class="text-caritas-charcoal font-extrabold text-lg">03</span>
            <h3 class="text-xl sm:text-2xl font-bold mt-3">Invest in local development</h3>
            <p class="text-caritas-slate text-lg mt-2">Discuss support for YSLEP scholars, sustainable farming through CAIFDP, and parish farmers’ markets.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="bg-caritas-warm px-5 sm:px-8 py-12 sm:py-16 border-y border-stone-200">
      <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-8 items-center">
        <div>
          <p class="text-caritas-crimson font-bold uppercase tracking-widest text-sm">Start a conversation</p>
          <h2 class="text-3xl sm:text-4xl font-extrabold mt-2">Let’s plan how to serve together.</h2>
          <p class="text-caritas-slate text-lg mt-3">Email us with your organization or parish, the kind of partnership you have in mind, and the best way to reach you. Our team can follow up to discuss next steps.</p>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
          <p class="font-bold text-lg">Cebu Caritas Inc.</p>
          <p class="text-caritas-slate text-lg mt-2">Cebu Caritas Bldg., P. Burgos St., Brgy. Sto. Niño, Cebu City</p>
          <p class="mt-4"><a class="text-caritas-crimson font-bold text-lg" href="tel:0322558835">(032) 255-8835</a></p>
          <p><button type="button" aria-haspopup="dialog" aria-controls="company-details" onclick="document.getElementById('company-details').showModal()" class="text-caritas-crimson font-bold text-lg break-all underline underline-offset-2">Email the partnership team</button></p>
          <a href="{{ route('assistance') }}" class="inline-flex mt-6 text-caritas-charcoal font-bold underline underline-offset-4 hover:text-caritas-crimson">Looking for family assistance instead?</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="bg-caritas-charcoal text-stone-300 px-5 sm:px-8 py-7">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row justify-between gap-3 text-base">
      <span>© 2026 Cebu Caritas Inc. — Roman Catholic Archdiocese of Cebu</span>
      <a href="{{ route('home') }}" class="hover:text-white">Return to homepage</a>
    </div>
  </footer>
  <dialog id="company-details" aria-labelledby="company-details-title" class="w-full max-w-3xl rounded-3xl p-0 shadow-2xl">
    <div class="p-6 sm:p-9">
      <div class="flex items-start justify-between gap-5">
        <div>
          <p class="text-caritas-crimson font-bold uppercase tracking-widest text-sm">Organization details</p>
          <h2 id="company-details-title" class="text-2xl sm:text-3xl font-extrabold mt-1">Cebu Caritas Inc.</h2>
        </div>
        <form method="dialog">
          <button aria-label="Close company details" class="w-10 h-10 rounded-full bg-caritas-stone text-caritas-charcoal font-bold hover:bg-caritas-soft">✕</button>
        </form>
      </div>
      <p class="text-caritas-slate text-lg mt-4">The official social service and pastoral development arm of the Roman Catholic Archdiocese of Cebu, serving communities across Metro Cebu and the province.</p>

      <dl class="grid sm:grid-cols-2 gap-5 mt-7 text-base">
        <div class="bg-caritas-stone rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Office address</dt>
          <dd class="text-caritas-slate mt-1">Cebu Caritas Bldg., P. Burgos St., Brgy. Sto. Niño, Cebu City</dd>
        </div>
        <div class="bg-caritas-stone rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Telephone</dt>
          <dd class="mt-1"><a class="text-caritas-crimson font-semibold" href="tel:0322558835">(032) 255-8835</a></dd>
        </div>
        <div class="bg-caritas-stone rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Email</dt>
          <dd class="mt-1"><a class="text-caritas-crimson font-semibold break-all" href="mailto:cebucaritas@gmail.com?subject=Partnership%20Inquiry">cebucaritas@gmail.com</a></dd>
        </div>
        <div class="bg-caritas-stone rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Office hours</dt>
          <dd class="text-caritas-slate mt-1">Monday–Friday, 8:00 AM–5:00 PM</dd>
        </div>
        <div class="sm:col-span-2 bg-caritas-soft rounded-xl p-4">
          <dt class="font-bold text-caritas-charcoal">Areas of service and partnership</dt>
          <dd class="text-caritas-slate mt-1">Compassionate medical and crisis assistance, parish and volunteer coordination, YSLEP youth scholarships, and CAIFDP sustainable farming and parish markets.</dd>
        </div>
      </dl>
      <div class="flex flex-col sm:flex-row gap-3 mt-7">
        <a href="mailto:cebucaritas@gmail.com?subject=Partnership%20Inquiry" class="inline-flex justify-center px-6 py-3 rounded-xl bg-caritas-crimson text-white font-bold hover:bg-caritas-deep">Compose partnership email</a>
        <form method="dialog">
          <button class="w-full px-6 py-3 rounded-xl border border-stone-300 font-bold hover:bg-caritas-stone">Close</button>
        </form>
      </div>
    </div>
  </dialog>
</body>
</html>
