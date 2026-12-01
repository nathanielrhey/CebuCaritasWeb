<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seek Assistance — Cebu Caritas Inc.</title>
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
  </style>
</head>
<body>
  <header class="bg-white border-b border-stone-200">
    <div class="w-full mx-auto px-5 sm:px-8 py-5 flex flex-wrap items-center justify-between gap-4">
      <a href="{{ route('home') }}" aria-label="Cebu Caritas homepage" class="inline-flex items-center"><img src="{{ asset('images/cebu-caritas-logo.png') }}" alt="Cebu Caritas Inc." class="h-16 w-auto max-w-[90px] object-contain"></a>
      <nav aria-label="Main navigation" class="flex flex-wrap items-center gap-3 sm:gap-6 font-semibold text-base">
        <a href="{{ route('home') }}" class="hover:text-caritas-crimson">Home</a>
        <a href="{{ route('assistance') }}" aria-current="page" class="text-caritas-crimson">Seek Assistance</a>
        <a href="{{ route('partners') }}" class="hover:text-caritas-crimson">Our Partners</a>
        <a href="{{ route('partnership') }}" class="hover:text-caritas-crimson">Partner With Us</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="bg-caritas-crimson text-white px-5 sm:px-8 py-14 sm:py-20">
      <div class="max-w-6xl mx-auto">
        <p class="text-amber-200 font-bold uppercase tracking-widest text-sm mb-3">Direct Pastoral Assistance</p>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight max-w-4xl">We are here to walk with you.</h1>
        <p class="text-lg sm:text-xl text-white/90 mt-5 max-w-3xl">Cebu Caritas supports individuals and families facing medical needs, emergencies, and hardship. Contact our Social Action Desk or coordinate through your parish.</p>
      </div>
    </section>

    <section class="px-5 sm:px-8 py-12 sm:py-16">
      <div class="max-w-6xl mx-auto grid lg:grid-cols-12 gap-8 items-start">
        <div class="order-2 lg:order-1 lg:col-span-5 space-y-6 min-w-0">
          <div>
            <p class="text-caritas-crimson font-bold uppercase tracking-widest text-sm">How we can help</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold mt-2">Support for families in need</h2>
          </div>

          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <h3 class="text-xl sm:text-2xl font-bold">Medical care and referrals</h3>
            <p class="text-caritas-slate text-lg mt-2">Ask about clinic consultations, basic medicines, medical missions, and diagnostic referrals for indigent patients.</p>
          </article>
          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <h3 class="text-xl sm:text-2xl font-bold">Emergency and crisis assistance</h3>
            <p class="text-caritas-slate text-lg mt-2">The team coordinates available food, travel, clothing, burial, and disaster-response support with families and parishes.</p>
          </article>
          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <h3 class="text-xl sm:text-2xl font-bold">Parish coordination</h3>
            <p class="text-caritas-slate text-lg mt-2">Your Parish Social Action Ministry can help coordinate an assessment and connect your family with the appropriate service.</p>
          </article>
        </div>

        <section class="order-1 lg:order-2 lg:col-span-7 min-w-0 bg-caritas-charcoal text-white rounded-3xl p-5 sm:p-9 shadow-xl" aria-labelledby="inquiry-heading">
          <span class="inline-block px-3 py-1 rounded-full bg-caritas-crimson text-white text-sm font-bold uppercase tracking-wider mb-4">Connect With Cebu Caritas Inc.</span>
          <h2 id="inquiry-heading" class="text-2xl sm:text-3xl font-extrabold">Coordinate with our Social Action Desk</h2>
          <p class="text-stone-200 text-lg mt-3 mb-6">Share your contact details and how we may assist. Submitting this form opens an email draft for you to review and send.</p>

          <form id="inquiry-form" class="space-y-5">
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label for="inquiry-name" class="block text-sm font-bold uppercase tracking-wide text-stone-200 mb-2">Full name</label>
                <input id="inquiry-name" name="name" type="text" autocomplete="name" required placeholder="Juan Dela Cruz" class="w-full min-w-0 px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-base text-white placeholder-stone-400 focus:outline-none focus:border-caritas-amber">
              </div>
              <div>
                <label for="inquiry-phone" class="block text-sm font-bold uppercase tracking-wide text-stone-200 mb-2">Contact number</label>
                <input id="inquiry-phone" name="phone" type="tel" autocomplete="tel" required placeholder="09XX XXX XXXX" class="w-full min-w-0 px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-base text-white placeholder-stone-400 focus:outline-none focus:border-caritas-amber">
              </div>
              <div>
                <label for="inquiry-parish" class="block text-sm font-bold uppercase tracking-wide text-stone-200 mb-2">Municipality / Parish</label>
                <input id="inquiry-parish" name="parish" type="text" required placeholder="e.g., Cebu City / Consolacion / Mandaue" class="w-full min-w-0 px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-base text-white placeholder-stone-400 focus:outline-none focus:border-caritas-amber">
              </div>
              <div>
                <label for="inquiry-purpose" class="block text-sm font-bold uppercase tracking-wide text-stone-200 mb-2">Purpose of inquiry</label>
                <select id="inquiry-purpose" name="purpose" required class="w-full min-w-0 px-4 py-3 rounded-xl bg-caritas-charcoal border border-white/20 text-base text-white focus:outline-none focus:border-caritas-amber">
                  <option value="Buhat sa Kalooy Assistance">Buhat sa Kalooy (Medical/Crisis Aid)</option>
                  <option value="Parish Social Action">Parish Social Action Coordination</option>
                  <option value="YSLEP Scholarship">YSLEP Youth Scholarship Inquiry</option>
                  <option value="CAIFDP Farming">CAIFDP Farming & Tabo Partnership</option>
                  <option value="Volunteer / Solidarity">Volunteer & Alay Kapwa Solidarity</option>
                </select>
              </div>
            </div>
            <div>
              <label for="inquiry-message" class="block text-sm font-bold uppercase tracking-wide text-stone-200 mb-2">Brief message or need</label>
              <textarea id="inquiry-message" name="message" rows="4" required placeholder="Share how Cebu Caritas Inc. can assist or collaborate with your community..." class="w-full min-w-0 px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-base text-white placeholder-stone-400 focus:outline-none focus:border-caritas-amber"></textarea>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-xl bg-caritas-amber text-caritas-charcoal font-extrabold text-base hover:bg-white transition-colors">Prepare Inquiry Email</button>
            <p id="inquiry-status" class="hidden rounded-xl bg-white/10 border border-white/20 p-4 text-base text-stone-100" role="status" aria-live="polite"></p>
          </form>

          <div class="mt-7 pt-6 border-t border-white/15 grid sm:grid-cols-2 gap-4 text-base">
            <p><span class="block text-stone-400 text-sm font-bold uppercase">Call</span><a class="font-bold hover:text-caritas-amber" href="tel:0322558835">(032) 255-8835</a></p>
            <p><span class="block text-stone-400 text-sm font-bold uppercase">Email</span><a class="font-bold hover:text-caritas-amber break-all" href="mailto:cebucaritas@gmail.com">cebucaritas@gmail.com</a></p>
            <p class="sm:col-span-2"><span class="block text-stone-400 text-sm font-bold uppercase">Office hours</span>Monday–Friday, 8:00 AM–5:00 PM</p>
          </div>
        </section>
      </div>
    </section>
  </main>

  <footer class="bg-caritas-charcoal text-stone-300 px-5 sm:px-8 py-7">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row justify-between gap-3 text-base">
      <span>© 2026 Cebu Caritas Inc. — Roman Catholic Archdiocese of Cebu</span>
      <a href="{{ route('partnership') }}" class="hover:text-white">Explore partnership opportunities</a>
    </div>
  </footer>
  <script>
    document.getElementById('inquiry-form').addEventListener('submit', function (event) {
      event.preventDefault();

      const formData = new FormData(event.currentTarget);
      const message = [
        `Full name: ${formData.get('name')}`,
        `Contact number: ${formData.get('phone')}`,
        `Municipality / Parish: ${formData.get('parish')}`,
        `Purpose: ${formData.get('purpose')}`,
        '',
        `Message: ${formData.get('message')}`
      ].join('\n');
      const mailto = `mailto:cebucaritas@gmail.com?subject=${encodeURIComponent('Assistance Inquiry')}&body=${encodeURIComponent(message)}`;

      document.getElementById('inquiry-status').textContent =
        'Your email app should open with your inquiry. Review and send the email to contact Cebu Caritas. If it does not open, email cebucaritas@gmail.com directly.';
      document.getElementById('inquiry-status').classList.remove('hidden');
      window.location.href = mailto;
    });
  </script>
</body>
</html>
