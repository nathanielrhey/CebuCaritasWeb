# Cebu Caritas Inc. — Web Portal

A Laravel web application introducing **Cebu Caritas Inc.**, the official social service and pastoral development arm of the Roman Catholic Archdiocese of Cebu. The platform highlights the organization's mission of *“Realizing the Church for the Poor”* through the **Alay Kapwa** tripod of Humanitarian, Development, and Advocacy programs, alongside direct assistance and partnership pathways.

---

## Key Features & Pages

- **Home & Mission Showcase (`caritas.blade.php`):**
  - Introduces Cebu Caritas Inc.'s mandate, Catholic Social Teachings foundation, and the **Alay Kapwa** pillars (*Humanitarian*, *Development*, and *Advocacy*).
  - Interactive **Programs Serving the Poor** explorer featuring *Archbishop Teofilo Camomot Buhat sa Kalooy*, *Relief, Emergency Response & Rehabilitation (RERR) & Balay sa Kabus*, *CAIFDP (Balik Uma & Tabo sa Abot sa Parokya)*, *YSLEP Youth Scholarships*, and *Parish Formation & Public Health Advocacy*.
  - Voices of solidarity and pastoral impact highlights across Metro Cebu and provincial parishes.
- **Seek Assistance (`seek-assistance.blade.php`):**
  - Guides indigent individuals and families on accessing free medical clinic consultations, laboratory referrals, medicines, emergency food packs, travel fare, and burial aid via the *Buhat sa Kalooy* desk and Parish Social Action Ministries (PSAM).
- **Partner With Us (`partner-with-us.blade.php`):**
  - Connects donors, medical volunteers, and parish organizations to support *Alay Kapwa* solidarity, *YSLEP* scholars, and *CAIFDP* farmer markets.

---

## Tech Stack

- **Backend:** PHP / Laravel Framework
- **Frontend:** Blade Templates, Tailwind CSS, Montserrat Typography, Vanilla JavaScript
- **Database:** MySQL (configurable via `.env`)

---

## Local Setup & Installation

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/nathanielrhey/CebuCaritasWeb.git](https://github.com/nathanielrhey/CebuCaritasWeb.git)
   cd CebuCaritasWeb

   Install PHP dependencies:

Bash
composer install
Configure environment variables:

Bash
cp .env.example .env
php artisan key:generate
(Update DB_DATABASE, DB_USERNAME, and DB_PASSWORD in .env if database features are enabled.)

Run database migrations (optional):

Bash
php artisan migrate
Start the local development server:

Bash
php artisan serve
Open http://127.0.0.1:8000 in your browser.

Organization Reference
Organization: Cebu Caritas Inc. (Roman Catholic Archdiocese of Cebu)

Office Address: Cebu Caritas Bldg., P. Burgos St., Brgy. Sto. Niño, Cebu City

Contact: (032) 255-8835 | cebucaritas@gmail.com

License
Developed for educational and pastoral web development purposes.


### How to Add It to Your Repository
1. Create a file named `README.md` inside the root of your `CebuCaritasWeb` folder and paste the Markdown above (adjust any route names or database steps if your `routes/web.php` has additional endpoints).
2. Commit and push it to GitHub:
   ```cmd
   git add README.md
   git commit -m "Add project README"
   git push
