# 🚀 QUICK START GUIDE

Kom i gang med din Luudi_110 portfolio på under 5 minutter!

## ⚡ Hurtig Start (Lokal Test)

### Windows (PowerShell)
```powershell
# Naviger til projekt mappen
cd "e:\Github Clone\luudi110.github.io"

# Start PHP server
php -S localhost:8000

# Åbn i browser: http://localhost:8000
```

### Mac/Linux (Terminal)
```bash
# Naviger til projekt mappen
cd /path/to/luudi110.github.io

# Start PHP server
php -S localhost:8000

# Åbn i browser: http://localhost:8000
```

## 📝 3 VIGTIGE TING AT ÆNDRE

### 1. Email Adresse (VIGTIGT!)
Åbn `contact.php` og find linje ~14:

```php
'recipient_email' => 'kontakt@luudi110.dk', // SKIFT TIL DIN EMAIL
```

Skift til din egen email adresse!

### 2. Sociale Links
Åbn `index.php` og søg efter disse linjer (ca. linje 350, 370, 545):

```html
<a href="https://github.com/Luudi110" target="_blank">
<a href="https://twitter.com/luudi110" target="_blank">
<a href="https://discord.gg/your-server" target="_blank">
```

Udskift med dine egne profiler!

### 3. Kontakt Information
Åbn `index.php` og find kontakt sektionen (ca. linje 300):

```html
<p>kontakt@luudi110.dk</p>
<p>Luudi_110#0000</p>
```

Udskift med din egen info!

## 🎨 Tilpas Indhold

### Navn og Titel
Åbn `index.php`, linje ~45:

```html
<h1 class="hero-title">Hej, jeg er <span class="highlight">Luudi_110</span></h1>
<p class="hero-subtitle">FiveM Server & Website Udvikler</p>
```

### Om Mig Tekst
Find "Om Mig" sektionen (ca. linje 75) og skift teksterne.

### Færdigheder
Find skill items (ca. linje 115) og juster procenter:

```html
<div class="skill-progress" data-progress="95"></div>
<span class="skill-percentage">95%</span>
```

### Projekter
Find projekter sektionen (ca. linje 200) og opdater:
- Projekt titler
- Beskrivelser
- Tags
- Links

## 🖼️ Tilføj Billeder

1. Placer dine projekt screenshots i `images/` mappen
2. Navngiv dem præcis:
   - `project-fivem-rp.jpg`
   - `project-vehicle-shop.jpg`
   - `project-website.jpg`
   - `project-3d-assets.jpg`

3. Eller skift filnavnene i `index.php` til at matche dine billeder!

## 🎨 Skift Farver

Åbn `css/style.css`, linje ~9-13:

```css
:root {
    --primary-color: #00d4ff;      /* Primær farve (blå) */
    --secondary-color: #0066ff;     /* Sekundær farve */
    --dark-bg: #0a0e27;            /* Mørk baggrund */
    --card-bg: #111936;            /* Card baggrund */
}
```

Prøv fx:
- **Grøn tema**: `--primary-color: #00ff88;`
- **Lilla tema**: `--primary-color: #a855f7;`
- **Orange tema**: `--primary-color: #ff6b35;`

## 🌐 Upload til Webserver

### Via FTP (FileZilla, WinSCP)
1. Opret forbindelse til din server
2. Upload ALLE filer til `public_html` eller `www` mappen
3. Sørg for at mappestrukturen bevares:
   ```
   /public_html/
   ├── index.php
   ├── contact.php
   ├── .htaccess
   ├── css/
   ├── js/
   └── images/
   ```

### Via cPanel File Manager
1. Log ind på cPanel
2. Åbn File Manager
3. Naviger til `public_html`
4. Upload alle filer (du kan uploade en ZIP og unzip)
5. Sæt permissions:
   - Filer: 644
   - Mapper: 755

### Via Git (Avanceret)
```bash
# På serveren (via SSH)
cd /path/to/public_html
git clone https://github.com/Luudi110/luudi110.github.io.git .
```

## ✅ Tjekliste Efter Upload

- [ ] Siden loader korrekt
- [ ] Alle sektioner er synlige
- [ ] Navigation virker (smooth scroll)
- [ ] Billeder loader (eller placeholders vises)
- [ ] Kontaktformular vises
- [ ] Responsivt design virker på mobil
- [ ] Sociale links virker
- [ ] Test send en test-besked via formularen
- [ ] Tjek at du modtager email (tjek spam!)

## 🐛 Almindelige Problemer

### "Email blev ikke sendt"
**Problem:** PHP mail() virker ikke på serveren.

**Løsning:**
1. Kontakt din web host og spørg om mail() er aktiveret
2. Eller brug SMTP (kræver ændringer i `contact.php`)
3. Eller brug tredjepartstjeneste som Formspree.io

### "404 - Siden findes ikke"
**Problem:** Fil ikke uploaded korrekt.

**Løsning:**
1. Tjek at `index.php` er i root mappen
2. Tjek at alle filer er uploaded
3. Clear browser cache

### "CSS loader ikke"
**Problem:** Fil stier er forkerte.

**Løsning:**
1. Åbn `index.php`
2. Find linje ~10: `<link rel="stylesheet" href="css/style.css">`
3. Sørg for at `css/style.css` findes på serveren

### "Formularen virker ikke"
**Problem:** PHP versionen er for gammel eller mail() fejler.

**Løsning:**
1. Tjek PHP version (skal være 7.4+)
2. Test email funktionen
3. Se server error logs

## 📱 Test På Forskellige Devices

Åbn siden på:
- [ ] Desktop browser (Chrome, Firefox, Edge)
- [ ] Tablet (iPad, Android tablet)
- [ ] Smartphone (iPhone, Android phone)
- [ ] Forskellige orientations (portrait/landscape)

## 🎓 Næste Skridt

Nu hvor din portfolio er oppe, kan du:

1. **SEO Optimering**
   - Tilføj Google Analytics
   - Submit til Google Search Console
   - Optimér meta descriptions

2. **Tilføj Mere Content**
   - Flere projekter
   - Blog sektion
   - Testimonials

3. **Avancerede Features**
   - CAPTCHA på kontaktform
   - Dark/Light mode toggle
   - Sprog switcher (dansk/engelsk)
   - Admin panel til at redigere content

4. **Performance**
   - Optimér billeder (WebP format)
   - Minify CSS/JS
   - Implement lazy loading
   - Add Service Worker (PWA)

## 💡 Tips & Tricks

### Hurtig Farve Test
Åbn Developer Tools (F12) i browseren og skriv i console:

```javascript
// Test ny primær farve
document.documentElement.style.setProperty('--primary-color', '#ff0066');

// Test ny baggrund
document.documentElement.style.setProperty('--dark-bg', '#1a1a2e');
```

### Backup Før Ændringer
```bash
# Opret backup
zip -r backup_$(date +%Y%m%d).zip .

# Eller på Windows PowerShell
Compress-Archive -Path * -DestinationPath backup.zip
```

## 📞 Har Du Brug for Hjælp?

- **Dokumentation**: Se `README.md` for detaljeret info
- **Billeder**: Se `images/README.md` for billedguide
- **Code**: Alle filer er kommenteret på dansk
- **Support**: Åbn et GitHub issue eller kontakt mig

---

## 🎉 Du Er Klar!

Din portfolio skulle nu være live og klar til at imponere!

**Husk at:**
1. Dele din portfolio URL på sociale medier
2. Tilføje linket til din GitHub profil
3. Opdatere indholdet regelmæssigt med nye projekter
4. Holde kontaktinformationen opdateret

**Lykke til med din portfolio! 🚀**

*- Luudi_110*
