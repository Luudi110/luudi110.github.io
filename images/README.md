# Images Directory

Denne mappe indeholder alle billeder og ikoner til portfolio-siden.

## Struktur

Placer dine projekt screenshots og billeder her med følgende navngivning:

- `project-fivem-rp.jpg` - Screenshot af FiveM RP Server projekt
- `project-vehicle-shop.jpg` - Screenshot af Vehicle Shop script
- `project-website.jpg` - Screenshot af Gaming Community Website
- `project-3d-assets.jpg` - Screenshot af 3D Assets pack

## Anbefalede Billede Specifikationer

### Projekt Screenshots
- **Format:** JPG eller PNG
- **Størrelse:** 1200x800px (3:2 aspect ratio)
- **Fil størrelse:** Under 500KB (optimér for web)
- **Kvalitet:** Høj kvalitet men komprimeret

### Ikoner og Logos
- **Format:** PNG (med transparent baggrund) eller SVG
- **Størrelse:** 512x512px for ikoner
- **Fil størrelse:** Under 100KB

## Hvor Finder Man Billeder?

Hvis du ikke har egne screenshots endnu, kan du:

1. **Tage screenshots** af dine faktiske projekter
2. **Bruge mockups** fra:
   - [Unsplash](https://unsplash.com/) - Gratis stock photos
   - [Pexels](https://www.pexels.com/) - Gratis stock photos
   - [Pixabay](https://pixabay.com/) - Gratis billeder
3. **Oprette mockups** med værktøjer som:
   - Canva
   - Figma
   - Photoshop

## Optimering af Billeder

For bedste performance, optimér dine billeder før upload:

### Online Tools:
- [TinyPNG](https://tinypng.com/) - Komprimér PNG og JPG
- [Squoosh](https://squoosh.app/) - Google's billedoptimering
- [ImageOptim](https://imageoptim.com/) - Mac app til optimering

### Kommandolinje (ImageMagick):
```bash
# Resize og optimér billede
magick convert input.jpg -resize 1200x800 -quality 85 output.jpg
```

## Placeholder Billeder

Hvis du ikke har billeder klar endnu, vises placeholder ikoner i stedet. 
Disse er defineret i HTML'en og vises automatisk hvis billedet ikke findes.

## Tips

- Brug konsistente aspect ratios for et professionelt look
- Sørg for at billederne er relevante for projektet
- Overvej at bruge WebP format for bedre komprimering
- Test at alle billeder loader korrekt efter upload
- Backup dine originale billeder før komprimering

## Filnavne

Sørg for at filnavnene matcher præcis med dem der er angivet i `index.php`:

```html
<img src="images/project-fivem-rp.jpg" alt="FiveM RP Server">
<img src="images/project-vehicle-shop.jpg" alt="Vehicle Shop Script">
<img src="images/project-website.jpg" alt="Gaming Community Website">
<img src="images/project-3d-assets.jpg" alt="3D Assets">
```

Hvis du omdøber filer, husk at opdatere stien i `index.php` tilsvarende.
