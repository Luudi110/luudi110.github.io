# 🧪 TEST GUIDE

Komplet guide til at teste Luudi_110 Portfolio før og efter deployment.

---

## 🖥️ LOKAL TEST

### Start Development Server

**Windows PowerShell:**
```powershell
cd "e:\Github Clone\luudi110.github.io"
php -S localhost:8000
```

**Mac/Linux Terminal:**
```bash
cd /path/to/luudi110.github.io
php -S localhost:8000
```

**Åbn i browser:** http://localhost:8000

---

## ✅ FUNKTIONEL TEST CHECKLIST

### 1. Navigation Test
- [ ] Navbar er sticky (følger med ved scroll)
- [ ] Klik på "Hjem" scroller til top
- [ ] Klik på "Om Mig" scroller til about sektion
- [ ] Klik på "Færdigheder" scroller til skills sektion
- [ ] Klik på "Projekter" scroller til projects sektion
- [ ] Klik på "Kontakt" scroller til contact sektion
- [ ] Active link highlightes baseret på scroll position
- [ ] Smooth scroll virker på alle links

### 2. Mobile Menu Test (resize browser < 768px)
- [ ] Hamburger menu vises på mobil
- [ ] Klik åbner menu
- [ ] Klik igen lukker menu
- [ ] Klik på link lukker menu og scroller
- [ ] Animation er smooth

### 3. Hero Section Test
- [ ] Navn og titel vises korrekt
- [ ] Beskrivelse er læsbar
- [ ] "Se Projekter" knap scroller til projekter
- [ ] "Kontakt Mig" knap scroller til kontakt
- [ ] Scroll down indikator vises
- [ ] Scroll down pil animerer (bounce)
- [ ] Fade-in animationer kører

### 4. Om Mig Section Test
- [ ] Placeholder ikon vises (hvis intet billede)
- [ ] Bio tekst er læsbar
- [ ] Statistikker vises korrekt
- [ ] Float animation på ikon
- [ ] Layout er responsivt

### 5. Færdigheder Section Test
- [ ] Alle 6 skills vises
- [ ] Ikoner er synlige
- [ ] Skill bars animerer når du scroller til sektionen
- [ ] Procenttal matcher bar længde
- [ ] Teknologi badges vises
- [ ] Hover effekt på skill items
- [ ] Hover effekt på badges

### 6. Projekter Section Test
- [ ] Alle 4 projekt cards vises
- [ ] Placeholder ikoner vises (hvis ingen billeder)
- [ ] Projekt titler og beskrivelser læsbare
- [ ] Tags vises korrekt
- [ ] Links er synlige
- [ ] Hover effekt på cards (lift + glow)
- [ ] Hover effekt på billeder (zoom)

### 7. Kontakt Section Test
- [ ] Kontaktinformation vises
- [ ] Email adresse er synlig
- [ ] Discord tag er synlig
- [ ] Sociale ikoner vises
- [ ] Formular vises korrekt
- [ ] Alle felter er synlige

### 8. Kontaktformular Test
#### A. Client-side Validering
- [ ] Tom formular → fejl beskeder
- [ ] Ugyldig email → fejl besked
- [ ] Kort navn (< 2 tegn) → fejl
- [ ] Kort besked (< 10 tegn) → fejl
- [ ] Fejl forsvinder når du retter
- [ ] Submit knap disabled ved fejl

#### B. Form Submission (Local)
- [ ] Udfyld alle felter korrekt
- [ ] Klik "Send Besked"
- [ ] Loading state vises (spinner)
- [ ] Redirect sker (med status parameter)
- [ ] Success/error alert vises

**Note:** Email vil ikke fungere lokalt uden mail server!

### 9. Footer Test
- [ ] Branding vises
- [ ] Quick links virker
- [ ] Sociale ikoner vises
- [ ] Sociale links virker (åbner i ny tab)
- [ ] Dynamisk år vises (PHP)
- [ ] Copyright tekst er læsbar

### 10. Back-to-Top Button Test
- [ ] Knap er skjult ved page load
- [ ] Scroll ned > 300px → knap vises
- [ ] Klik på knap → scroller til top
- [ ] Smooth scroll animation
- [ ] Hover effekt virker

---

## 📱 RESPONSIVT DESIGN TEST

### Desktop (1200px+)
- [ ] Layout er centeret
- [ ] Max-width 1200px respekteres
- [ ] Navigation horizontal
- [ ] Projekter i grid (2-3 kolonner)
- [ ] About section: billede + tekst side-by-side
- [ ] Kontakt: info + formular side-by-side

### Tablet (768px - 1199px)
- [ ] Hamburger menu vises
- [ ] Projekter i 2 kolonner
- [ ] About section stadig side-by-side
- [ ] Kontakt stacked (vertical)
- [ ] Tekststørrelser justeret
- [ ] Spacing passende

### Mobile (480px - 767px)
- [ ] Hamburger menu fungerer
- [ ] Projekter i 1 kolonne
- [ ] About section stacked
- [ ] Skill items i 1 kolonne
- [ ] Hero tekst læsbar
- [ ] Buttons stacked vertical
- [ ] Footer stacked

### Small Mobile (< 480px)
- [ ] Alt indhold passer på skærmen
- [ ] Ingen horizontal scroll
- [ ] Tekst ikke for lille
- [ ] Touch targets store nok
- [ ] Formular brugervenlig

---

## 🎨 VISUAL TEST

### Farver
- [ ] Primær farve (#00d4ff) anvendt korrekt
- [ ] Gradient effekter synlige
- [ ] Kontrast er god (læsbar tekst)
- [ ] Hover states har farveændring
- [ ] Dark theme ser professionelt ud

### Typography
- [ ] Headings er tydelige
- [ ] Body text læsbar (line-height OK)
- [ ] Font sizes passende
- [ ] Gradient tekst vises korrekt

### Spacing
- [ ] Sektioner har tilstrækkelig padding
- [ ] Elementer har god margin
- [ ] Ikke for tæt sammen
- [ ] Ikke for spredt ud
- [ ] Responsivt spacing fungerer

### Animationer
- [ ] Fade-in på hero
- [ ] Bounce på scroll indikator
- [ ] Float på about billede
- [ ] Skill bars smooth animation
- [ ] Scroll-triggered animations
- [ ] Hover transitions smooth
- [ ] Ingen animation jitter

---

## 🔒 SIKKERHED TEST

### Input Sanitization
Test i kontaktformular:

#### Test 1: XSS Attempt
```
Navn: <script>alert('XSS')</script>
Email: test@test.com
Besked: Normal besked
```
**Forventet:** Script tags fjernes/escapes

#### Test 2: SQL Injection Attempt
```
Navn: ' OR '1'='1
Email: test@test.com
Besked: Normal besked
```
**Forventet:** Input sanitized

#### Test 3: HTML Injection
```
Navn: Normal
Email: test@test.com
Besked: <b>Bold</b> <a href="evil.com">Link</a>
```
**Forventet:** HTML tags escaped

### Rate Limiting Test
1. Send formular 3 gange hurtigt
2. Prøv at sende 4. gang
3. **Forventet:** Fejl besked om for mange forsøg

### Spam Detection Test
```
Besked: Click here to buy viagra! http://spam.com http://spam2.com http://spam3.com http://spam4.com
```
**Forventet:** Markeret som spam

---

## ⚡ PERFORMANCE TEST

### Loading Speed
- [ ] Siden loader på < 3 sekunder
- [ ] Ingen blocking scripts
- [ ] CSS loader hurtigt
- [ ] JavaScript ikke-blocking
- [ ] Font Awesome loader fra CDN

### Browser Console
- [ ] Ingen JavaScript errors
- [ ] Ingen CSS warnings
- [ ] Ingen 404 fejl (missing files)
- [ ] Ingen CORS errors

### Lighthouse Audit (Chrome DevTools)
Run audit og check scores:
- [ ] Performance: > 80
- [ ] Accessibility: > 80
- [ ] Best Practices: > 80
- [ ] SEO: > 80

**Hvordan:**
1. Åbn Chrome DevTools (F12)
2. Gå til "Lighthouse" tab
3. Klik "Generate report"
4. Review scores og suggestions

---

## 🌐 BROWSER KOMPATIBILITET TEST

Test i følgende browsere:

### Desktop
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Edge (latest)
- [ ] Safari (hvis Mac) (latest)
- [ ] Opera (optional)

### Mobile
- [ ] Chrome Mobile (Android)
- [ ] Safari Mobile (iPhone)
- [ ] Samsung Internet
- [ ] Firefox Mobile

### Check for hver browser:
- Layout OK
- Animationer virker
- Formular virker
- Navigation fungerer
- Ingen visual bugs

---

## 📧 EMAIL TEST (Efter deployment)

### Setup Test Email
I `contact.php`, skift til din test email:
```php
'recipient_email' => 'din-test-email@example.com',
```

### Send Test Besked
1. Udfyld formular med test data
2. Submit formular
3. Check inbox (og spam folder!)
4. Verificer email modtaget
5. Check email formatting
6. Test reply-to fungerer

### Email Checklist
- [ ] Email modtaget
- [ ] Subject korrekt
- [ ] Sender navn/email korrekt
- [ ] Besked indhold korrekt
- [ ] HTML formatting OK
- [ ] Reply-to virker
- [ ] Styling ser professionelt ud

---

## 🔗 LINK VALIDATION TEST

### Interne Links
Test alle navigation links:
- [ ] #home
- [ ] #about
- [ ] #skills
- [ ] #projects
- [ ] #contact

### Eksterne Links
Test alle eksterne links:
- [ ] GitHub link (footer)
- [ ] Twitter link (footer)
- [ ] Discord link (footer)
- [ ] Projekt demo links
- [ ] Projekt GitHub links
- [ ] Font Awesome CDN

Check:
- Links åbner korrekt
- Eksterne links i ny tab
- Ingen 404 errors

---

## 🎯 SEO TEST

### Meta Tags
Verificer i page source (Ctrl+U):
- [ ] Title tag present
- [ ] Meta description present
- [ ] Meta keywords present
- [ ] Meta author present
- [ ] Viewport meta present
- [ ] Charset UTF-8

### Semantic HTML
- [ ] Proper heading hierarchy (h1, h2, h3)
- [ ] Semantic tags used (nav, header, section, footer)
- [ ] Alt text på billeder
- [ ] Proper link text (ikke "click here")

### Google Test
1. Gå til: https://search.google.com/test/mobile-friendly
2. Indtast din URL
3. Kør test
4. **Forventet:** "Page is mobile-friendly"

---

## 📋 PRE-DEPLOYMENT CHECKLIST

Før du uploader til production:

### Kode Review
- [ ] Email adresse ændret i contact.php
- [ ] Sociale links opdateret
- [ ] Alle placeholder tekst erstattet
- [ ] Kommentarer checked
- [ ] Console.logs fjernet (eller beholdt)

### Content Review
- [ ] Stavefejl rettet
- [ ] Links verificeret
- [ ] Projekt beskrivelser opdateret
- [ ] Kontaktinfo korrekt
- [ ] Bio tekst personaliseret

### Filer
- [ ] Alle filer uploaded
- [ ] Mappestruktur korrekt
- [ ] .htaccess uploaded
- [ ] Images folder oprettet
- [ ] Permissions sat (644/755)

### Testing
- [ ] Alle funktioner testet
- [ ] Responsivt design verificeret
- [ ] Cross-browser testet
- [ ] Performance OK
- [ ] Sikkerhed verificeret

---

## 🚀 POST-DEPLOYMENT TEST

Efter upload til live server:

### Basic Functionality
- [ ] Siden loader
- [ ] Ingen 500 errors
- [ ] Ingen 404 errors
- [ ] CSS loader korrekt
- [ ] JavaScript virker
- [ ] Billeder loader (eller placeholders)

### Formular Live Test
- [ ] Udfyld formular
- [ ] Submit
- [ ] Check email modtages
- [ ] Success message vises
- [ ] Test error scenarios

### Performance Check
- [ ] Run Lighthouse på live URL
- [ ] Check loading speed
- [ ] Verify caching works
- [ ] Check mobile performance

### Final Check
- [ ] Test på rigtig mobil device
- [ ] Send link til ven for feedback
- [ ] Check analytics setup (hvis tilføjet)
- [ ] Verify SSL works (HTTPS)

---

## 🐛 COMMON ISSUES & FIXES

### Issue: Email ikke sendt
**Check:**
- PHP mail() enabled på server?
- SMTP alternative nødvendig?
- Spam folder?
- Server logs for errors?

### Issue: CSS ikke loader
**Check:**
- Fil uploaded?
- Correct path i index.php?
- File permissions (644)?
- Browser cache cleared?

### Issue: Formular virker ikke
**Check:**
- contact.php uploaded?
- PHP version 7.4+?
- Sessions enabled?
- Error reporting enabled?

### Issue: Billeder vises ikke
**Check:**
- Files uploaded til /images/?
- Correct filenames?
- File permissions?
- Path korrekt i HTML?

---

## ✅ TEST RAPPORT TEMPLATE

Brug denne template til at dokumentere din test:

```markdown
## Test Rapport
**Dato:** [Dato]
**Testet af:** [Navn]
**Environment:** [Lokal/Production]

### Browser Info
- Browser: [Chrome/Firefox/Safari]
- Version: [Version nummer]
- OS: [Windows/Mac/Linux]
- Device: [Desktop/Tablet/Mobile]

### Test Results
- Navigation: ✅/❌
- Responsivt design: ✅/❌
- Animationer: ✅/❌
- Formular: ✅/❌
- Email: ✅/❌
- Performance: ✅/❌
- Cross-browser: ✅/❌

### Issues Found
1. [Beskrivelse af issue]
2. [Beskrivelse af issue]

### Notes
[Eventuelle noter]
```

---

## 🎉 TEST COMPLETE!

Når alle tests er grønne:
- ✅ Portfolio er klar til launch!
- 🚀 Deploy med tillid
- 🎊 Fejr din nye portfolio!

**Held og lykke! 🌟**

---

*Test Guide Version 1.0 - Luudi_110 Portfolio*
