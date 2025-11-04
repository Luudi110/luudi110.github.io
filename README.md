# 🚀 Luudi_110 Portfolio

En moderne, responsiv PHP-baseret portfolio-side til FiveM server udvikler og web udvikler.

## 📋 Indhold

- [Features](#features)
- [Filstruktur](#filstruktur)
- [Installation](#installation)
- [Konfiguration](#konfiguration)
- [Tilpasning](#tilpasning)
- [Deployment](#deployment)
- [Browser Support](#browser-support)
- [Teknologier](#teknologier)

## ✨ Features

### 🎨 Design
- Moderne, mørkt UI med gradient accenter
- Fuldt responsivt design (desktop, tablet, mobil)
- Smooth scroll og animationer
- Hover effekter og transitions
- Sticky navigation bar
- Back-to-top knap

### 📱 Sektioner
- **Hero Section**: Velkommen med call-to-action knapper
- **Om Mig**: Bio og statistikker
- **Færdigheder**: Skill bars med procent for HTML, CSS, Lua, JS, PHP, 3D
- **Projekter**: 4 projekt cards med tags og links
- **Kontakt**: Formular med validering og sociale links
- **Footer**: Quick links og social media ikoner

### 🔧 Funktionalitet
- PHP kontaktformular med email sending
- Client-side og server-side validering
- Rate limiting / spam beskyttelse
- Responsive hamburger menu
- Smooth scroll navigation
- Real-time form validation
- Animated skill bars
- Intersection Observer animations

## 📁 Filstruktur

```
luudi110.github.io/
│
├── index.php              # Hovedside med alle sektioner
├── contact.php            # PHP backend til kontaktformular
├── README.md              # Denne fil
│
├── css/
│   └── style.css          # Alle styles (variabler, sections, responsive)
│
├── js/
│   └── script.js          # Interaktivitet og validering
│
└── images/                # Screenshots og billeder
    ├── README.md          # Guide til billeder
    ├── project-fivem-rp.jpg
    ├── project-vehicle-shop.jpg
    ├── project-website.jpg
    └── project-3d-assets.jpg
```

## 🚀 Installation

### Forudsætninger
- PHP 7.4+ (med mail() funktion)
- Web server (Apache, Nginx, eller PHP's built-in server)
- Moderne browser

### Trin 1: Download/Clone
```bash
git clone https://github.com/Luudi110/luudi110.github.io.git
cd luudi110.github.io
```

### Trin 2: Test Lokalt
Du kan teste siden lokalt med PHP's built-in server:

```bash
php -S localhost:8000
```

Åbn derefter `http://localhost:8000` i din browser.

### Trin 3: Upload til Server
Upload alle filer til din web server via FTP eller cPanel File Manager.

## ⚙️ Konfiguration

### Email Opsætning
Åbn `contact.php` og rediger email konfigurationen:

```php
$config = [
    'recipient_email' => 'kontakt@luudi110.dk', // SKIFT TIL DIN EMAIL
    'site_name' => 'Luudi_110 Portfolio',
    'redirect_delay' => 2,
    'enable_rate_limiting' => true,
    'max_attempts' => 3,
    'time_window' => 3600
];
```

**Vigtigt:** Mange web hosts har begrænsninger på PHP mail() funktionen. Overvej at bruge:
- SMTP bibliotek som PHPMailer
- Tredjepartstjeneste som SendGrid, Mailgun
- Contact form service som Formspree

### Sociale Links
Opdater dine sociale profiler i `index.php`:

```html
<a href="https://github.com/Luudi110" target="_blank">...</a>
<a href="https://twitter.com/luudi110" target="_blank">...</a>
<a href="https://discord.gg/your-server" target="_blank">...</a>
```

## 🎨 Tilpasning

### Farver
Alle farver er defineret som CSS variabler i `css/style.css`:

```css
:root {
    --primary-color: #00d4ff;
    --secondary-color: #0066ff;
    --dark-bg: #0a0e27;
    --darker-bg: #050811;
    --card-bg: #111936;
    /* ... flere farver ... */
}
```

Skift disse for at ændre hele farveskemaet.

### Indhold
Rediger `index.php` for at ændre:
- Navn og titel i hero section
- Bio tekst i "Om Mig" sektionen
- Færdighedsprocenter (data-progress attributter)
- Projekt beskrivelser, tags og links
- Kontakt information

### Billeder
Placer dine projekt screenshots i `images/` mappen. Se `images/README.md` for specifikationer.

### Projekter
Tilføj eller fjern projekter ved at kopiere `.project-card` blokke i `index.php`:

```html
<div class="project-card">
    <div class="project-image">
        <img src="images/dit-projekt.jpg" alt="Dit Projekt">
        <div class="project-placeholder">
            <i class="fas fa-icon"></i>
        </div>
    </div>
    <div class="project-content">
        <h3>Projekt Titel</h3>
        <p class="project-description">Beskrivelse...</p>
        <div class="project-tags">
            <span class="tag">Tag 1</span>
            <span class="tag">Tag 2</span>
        </div>
        <div class="project-links">
            <a href="#" class="project-link">Link</a>
        </div>
    </div>
</div>
```

## 🌐 Deployment

### GitHub Pages
1. Push til GitHub repository
2. Gå til Settings > Pages
3. Vælg branch (main) og root folder
4. Gem og vent på deployment

**Note:** GitHub Pages understøtter ikke PHP. Du skal konvertere til statisk HTML eller bruge anden hosting.

### Standard Web Hosting
1. Upload alle filer via FTP/SFTP
2. Sørg for at `contact.php` har write permissions til `/logs` mappen
3. Test kontaktformularen
4. Konfigurér SSL certifikat (anbefalet)

### PHP Hosting Providers
Kompatibel med:
- Hostinger
- SiteGround
- Bluehost
- DigitalOcean
- Heroku (med PHP buildpack)

## 🌍 Browser Support

- Chrome/Edge (seneste 2 versioner)
- Firefox (seneste 2 versioner)
- Safari (seneste 2 versioner)
- Opera (seneste 2 versioner)
- Mobile browsers (iOS Safari, Chrome Android)

## 🛠️ Teknologier

### Frontend
- **HTML5**: Semantisk markup
- **CSS3**: Flexbox, Grid, Animations, Custom Properties
- **JavaScript (ES6+)**: Vanilla JS, Intersection Observer API

### Backend
- **PHP 7.4+**: Form handling, validation, email

### Libraries & Dependencies
- **Font Awesome 6.4.0**: Ikoner (CDN)
- Ingen andre dependencies - 100% vanilla code!

## 📝 Kode Struktur

### CSS Organisation
```
- Variabler og reset
- Navigation
- Hero section
- Om mig section
- Færdigheder section
- Projekter section
- Kontakt section
- Footer
- Animationer
- Responsive breakpoints
```

### JavaScript Moduler
```
- Navigation & mobile menu
- Smooth scroll
- Skill bars animation
- Back to top button
- Form validation
- Scroll animations
```

## 🔒 Sikkerhed

Implementerede sikkerhedsforanstaltninger:

- ✅ Input sanitization (htmlspecialchars)
- ✅ Email validation (FILTER_VALIDATE_EMAIL)
- ✅ Rate limiting (max 3 forsøg per time)
- ✅ Spam detection (keyword og link check)
- ✅ XSS beskyttelse
- ✅ CSRF token (kan tilføjes)

**Anbefalinger:**
- Tilføj CAPTCHA (Google reCAPTCHA)
- Brug HTTPS (SSL certifikat)
- Hold PHP opdateret
- Begræns fil uploads (hvis implementeret)

## 🐛 Troubleshooting

### Email sendes ikke
1. Tjek at PHP mail() er aktiveret på serveren
2. Verificér recipient_email i config
3. Tjek spam folder
4. Se server error logs
5. Overvej SMTP alternativ

### Billeder vises ikke
1. Tjek filnavne matcher præcis (case-sensitive)
2. Verificér filer er uploaded til `/images` mappen
3. Tjek filrettigheder (644 for filer)

### CSS/JS loader ikke
1. Verificér filstier er korrekte
2. Tjek at mapper er uploaded
3. Clear browser cache
4. Tjek browser console for fejl

## 📞 Support

Har du spørgsmål eller problemer?

- **GitHub Issues**: [github.com/Luudi110/luudi110.github.io/issues](https://github.com/Luudi110/luudi110.github.io/issues)
- **Email**: kontakt@luudi110.dk
- **Discord**: Luudi_110#0000

## 📄 Licens

Dette projekt er open source og kan frit bruges og modificeres.

## 🙏 Credits

- Design & Udvikling: Luudi_110
- Ikoner: Font Awesome
- Fonts: System fonts (Segoe UI, Arial)

---

**Lavet med ❤️ af Luudi_110**

*FiveM Server & Website Udvikler*