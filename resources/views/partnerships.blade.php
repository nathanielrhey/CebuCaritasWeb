<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Partners — Cebu Caritas Inc.</title>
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
        <a href="{{ route('assistance') }}" class="hover:text-caritas-crimson">Seek Assistance</a>
        <a href="{{ route('partners') }}" aria-current="page" class="text-caritas-crimson">Our Partners</a>
        <a href="{{ route('partnership') }}" class="hover:text-caritas-crimson">Partner With Us</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="bg-caritas-charcoal text-white px-5 sm:px-8 py-14 sm:py-20">
      <div class="max-w-6xl mx-auto">
        <p class="text-caritas-amber font-bold uppercase tracking-widest text-sm mb-3">Walking together · Serving communities</p>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight max-w-4xl">Our partners in service.</h1>
        <p class="text-lg sm:text-xl text-stone-200 mt-5 max-w-3xl">Cebu Caritas works alongside schools, organizations, government, parishes, and community groups to bring compassionate care and lasting support to people across Cebu.</p>
      </div>
    </section>

    <section class="px-5 sm:px-8 py-12 sm:py-16">
      <div class="max-w-6xl mx-auto">
        <div class="max-w-3xl mb-9">
          <p class="text-caritas-crimson font-bold uppercase tracking-widest text-sm">Our network</p>
          <h2 class="text-3xl sm:text-4xl font-extrabold mt-2">Many hands, one mission</h2>
          <p class="text-caritas-slate text-lg mt-3">These partners contribute through education, humanitarian response, health services, community development, and grassroots action.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-5">
          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <p class="text-caritas-charcoal font-extrabold uppercase tracking-wider text-sm">01 · Academic &amp; Educational Institutions</p>
            <ul class="mt-5 space-y-5">
              <li><h3 class="text-lg font-bold">Cebu Technological University (CTU)</h3><p class="text-caritas-charcoal mt-1">Partners on Project LABANG vocational and water-vending-machine assembly training for probationers, Project ESKOLAR human development formation for YSLEP scholars, Basic Psychological First Aid training, and medical volunteer missions.</p></li>
              <li><h3 class="text-lg font-bold">University of San Carlos (USC) – Justice, Peace, and Integrity of Creation (JPIC)</h3><p class="text-caritas-charcoal mt-1">Collaborates on parish medical missions and community outreach.</p></li>
              <li><h3 class="text-lg font-bold">Cebu Institute of Medicine (CIM) &amp; Cebu Doctors' University (CDU)</h3><p class="text-caritas-charcoal mt-1">Partner institutions that deploy medical volunteers for humanitarian missions.</p></li>
            </ul>
          </article>

          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <p class="text-caritas-charcoal font-extrabold uppercase tracking-wider text-sm">02 · Corporate &amp; Foundation Partners</p>
            <ul class="mt-5 space-y-5">
              <li><h3 class="text-lg font-bold">GT Foundation &amp; Metrobank Foundation</h3><p class="text-caritas-charcoal mt-1">Partner on food distribution and community outreach initiatives through Caritas Padayun.</p></li>
              <li><h3 class="text-lg font-bold">LH Foundation</h3><p class="text-caritas-charcoal mt-1">Collaborates on disaster relief, donating relief buckets to complement Cebu Caritas's Bags of Love, including support for Binaliw trash slide victims.</p></li>
              <li><h3 class="text-lg font-bold">PLDT &amp; Smart Communications</h3><p class="text-caritas-charcoal mt-1">Support sustainable agriculture and food security through the Balik-Uma organic farming program and Demo Training Farms.</p></li>
              <li><h3 class="text-lg font-bold">Tanging Yaman Foundation</h3><p class="text-caritas-charcoal mt-1">Partners on post-typhoon core housing through Balay sa Kabus and rehabilitation projects.</p></li>
            </ul>
          </article>

          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <p class="text-caritas-charcoal font-extrabold uppercase tracking-wider text-sm">03 · International, Faith-Based &amp; NGO Partners</p>
            <ul class="mt-5 space-y-5">
              <li><h3 class="text-lg font-bold">Caritas Philippines &amp; Caritas Germany</h3><p class="text-caritas-charcoal mt-1">Core network partners for national Alay Kapwa initiatives and the Building Disaster and Climate Resilient Communities program, including CBDRR training.</p></li>
              <li><h3 class="text-lg font-bold">The Church of Jesus Christ of Latter-day Saints — Light the World Giving Machines</h3><p class="text-caritas-charcoal mt-1">Charity partner in Cebu, alongside UNICEF Philippines, Feed the Children, Parents Reach Foundation, and Kythe Foundation, to raise funds for vulnerable families.</p></li>
              <li><h3 class="text-lg font-bold">PhilCHAN-Cebu &amp; Home of Hope of St. Camillus</h3><p class="text-caritas-charcoal mt-1">Coordinate specialized healthcare services, including HIV/AIDS advocacy, tuberculosis programs, and drop-in care centers.</p></li>
            </ul>
          </article>

          <article class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <p class="text-caritas-charcoal font-extrabold uppercase tracking-wider text-sm">04 · Government &amp; Legal Partners</p>
            <ul class="mt-5 space-y-5">
              <li><h3 class="text-lg font-bold">Department of Justice – Parole and Probation Administration (DOJ-PPA) Region 7</h3><p class="text-caritas-charcoal mt-1">Co-implements Project LABANG for livelihood training and community reintegration of probationers.</p></li>
              <li><h3 class="text-lg font-bold">Integrated Bar of the Philippines (IBP) – Cebu &amp; Cebu City Chapters</h3><p class="text-caritas-charcoal mt-1">Provide free legal aid, law-information drives, and justice-and-peace support during humanitarian missions.</p></li>
              <li><h3 class="text-lg font-bold">Local Government Units (LGUs) &amp; Barangays</h3><p class="text-caritas-charcoal mt-1">Coordinate disaster rehabilitation and local medical missions, including in Boljoon, Argao, and Barangay Basak San Nicolas.</p></li>
            </ul>
          </article>

          <article class="md:col-span-2 bg-white rounded-2xl border border-stone-200 p-6 sm:p-8">
            <p class="text-caritas-charcoal font-extrabold uppercase tracking-wider text-sm">05 · Church &amp; Parish Network</p>
            <h3 class="text-xl sm:text-2xl font-bold mt-4">113+ Parish Caritas Units</h3>
            <p class="text-caritas-charcoal text-lg mt-2">Local parish social action arms across the Archdiocese of Cebu—including St. Francis of Assisi Parish, San Pedro Calungsod Parish, Our Lady of Lourdes Parish, and the Archdiocesan Shrine of St. Arnold Janssen—carry out grassroots feeding, relief, and scholarship programs.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="bg-caritas-warm px-5 sm:px-8 py-12 sm:py-16 border-y border-stone-200">
      <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
          <p class="text-caritas-crimson font-bold uppercase tracking-widest text-sm">Join our mission</p>
          <h2 class="text-3xl sm:text-4xl font-extrabold mt-2">Let’s serve Cebu together.</h2>
          <p class="text-caritas-slate text-lg mt-3 max-w-2xl">Interested in working with Cebu Caritas? We welcome conversations about meaningful, community-centered partnerships.</p>
        </div>
        <a href="{{ route('partnership') }}" class="inline-flex shrink-0 px-7 py-3.5 rounded-xl bg-caritas-crimson text-white font-bold hover:bg-caritas-deep transition-colors">Partner With Us</a>
      </div>
    </section>
  </main>

  <footer class="bg-caritas-charcoal text-stone-300 px-5 sm:px-8 py-7">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row justify-between gap-3 text-base">
      <span>© 2026 Cebu Caritas Inc. — Roman Catholic Archdiocese of Cebu</span>
      <a href="{{ route('home') }}" class="hover:text-white">Return to homepage</a>
    </div>
  </footer>
</body>
</html>
