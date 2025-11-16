# Maithili Thakur MLA Website

## Project Overview
A multi-page, multi-language political showcase website for Maithili Thakur, Bihar's youngest MLA from Alinagar constituency.

## Key Information
- **MLA**: Maithili Thakur
- **Age**: 25 years (born July 25, 2000)
- **Constituency**: Alinagar (Darbhanga district, Bihar)
- **Party**: Bharatiya Janata Party (BJP)
- **Victory**: Won by 11,730 votes margin with 84,915 total votes in November 2024
- **Background**: Folk/classical singer, Ustad Bismillah Khan Yuva Puraskar winner (2021)

## Technology Stack
- **Backend**: PHP 8.2
- **Frontend**: HTML5, CSS3, JavaScript
- **Animations**: GSAP with ScrollTrigger
- **Languages**: Hindi (default), English, Maithili
- **Color Scheme**: BJP colors (saffron #FF9933, white #FFFFFF, green #138808)

## Project Structure
```
├── index.php                      # Homepage with hero section and highlights
├── biography.php                  # Biography and background
├── manifesto.php                  # Campaign promises and agenda
├── constituency.php               # Alinagar constituency information
├── media.php                      # News and media coverage
├── gallery.php                    # Photo gallery
├── includes/
│   ├── config.php                 # Language configuration and global settings
│   └── components/
│       ├── header.php             # Site header with navigation
│       └── footer.php             # Site footer
├── lang/
│   ├── lang_hindi.php             # Hindi translations (default)
│   ├── lang_english.php           # English translations
│   └── lang_maithili.php          # Maithili translations
├── data/
│   └── news.php                   # News articles data
├── assets/
│   └── images/                    # Photos and images
├── css/
│   ├── modern-style.css           # Main modern stylesheet
│   └── style.css                  # Legacy slide-based styles
└── js/
    └── main.js                    # JavaScript animations and interactions
```

## Features
1. **Multi-Page Navigation**:
   - Homepage with quick stats and highlights
   - Biography page with personal background
   - Manifesto with development promises
   - Constituency information
   - Media and news coverage
   - Photo gallery

2. **Multi-Language System**:
   - Session-based language switching
   - URL parameter support (?lang=hindi/english/maithili)
   - All content dynamically loaded from language files
   - Language switcher in header (हिं / En / मैथ)

3. **Modern Responsive Design**:
   - Mobile-first approach
   - Tablet and desktop optimized
   - BJP color scheme throughout
   - GSAP animations and scroll effects
   - Fixed header with profile badge
   - Side social media ribbon

4. **Social Media Integration**:
   - Instagram: @maithilithakur
   - Facebook: /maithilithakurofficial
   - YouTube: /c/maithilithakur
   - Twitter/X: @maithilithakur

5. **Party Links**:
   - PM Narendra Modi
   - JP Nadda (BJP National President)
   - Amit Shah (Home Minister)
   - BJP Official website

## Replit Environment Setup
- **PHP Version**: 8.2.23 installed via programming language modules
- **Web Server**: PHP built-in development server
- **Host**: 0.0.0.0:5000
- **Workflow**: Configured as "web" workflow with webview output
- **Deployment**: Configured for autoscale deployment (stateless website)
- **Production Command**: `php -S 0.0.0.0:5000`

## Pages Status
All pages tested and working correctly:
- ✅ index.php - Homepage
- ✅ biography.php - Biography
- ✅ manifesto.php - Manifesto
- ✅ constituency.php - Constituency
- ✅ media.php - Media & News
- ✅ gallery.php - Gallery

All pages verified with all three languages (Hindi, English, Maithili).

## Recent Changes
- November 16, 2025: GitHub Import Setup for Replit
  - Verified PHP 8.2.23 installation
  - Configured web workflow on port 5000 with webview output
  - Created .gitignore for PHP project
  - Tested all pages (index, biography, manifesto, constituency, media, gallery)
  - All 6 pages returning HTTP 200 status
  - Configured deployment for autoscale (stateless website)
  - Website fully functional and ready for use

- November 16, 2025: Added new features
  - Added floating download button with PM Modi's picture (bottom-left corner) linking to NaMo App
  - Added BJP resource links in footer (My BJP, Join BJP, BJP Live, Vikas Yatra)
  - Fixed PHP warnings in media.php with proper isset() checks
  - Added Twitter feed embed on biography page (@maithilithakur)
  - Updated hero section button to "Read Biography" with book icon

- November 16, 2025: UI/UX improvements (Part 1)
  - Removed white background from Download App widget (transparent background - only logo, text, and close button visible)
  - Moved language switcher to mobile hamburger menu for better mobile UX (hidden on <1024px screens, visible only in hamburger menu)
  - Adjusted hero section height for better button visibility (500-600px fixed height on mobile, 550-650px on tablet, 600-700px on desktop)
  - Added WebGlow developer credit as styled button in footer (https://webglowx.onrender.com) with globe icon
  - Enhanced hero button positioning with proper z-index and reduced font sizes for mobile
  - Fixed CSS specificity issues for language switcher visibility using media queries with !important declarations

- November 16, 2025: UI/UX improvements (Part 2)
  - Fixed hero section button visibility with strong inline styles (white background with orange text for primary, transparent with white border for secondary)
  - Removed Replit Agent credit line from footer
  - Replaced Twitter/X embed with Facebook page plugin on biography page (due to X being blocked)
  - Added strong button styling with 4px white borders, heavy shadows, and font-weight 900 for maximum visibility
  - All buttons now use !important declarations to override any conflicting CSS

- November 16, 2025: Mobile UX refinements
  - Fixed hero section background positioning across all screen sizes to show full face instead of cutting it off
    - Mobile: center 30%
    - Tablet (768px+): center 35%
    - Desktop (1024px+): center 40%
  - Made full name "Maithili Thakur" visible in header profile badge on all screen sizes including mobile
  - Removed "BJP Resources" heading text from footer section while keeping the BJP links

## Notes
- Website uses session management for language persistence
- No database required - all content in language files
- Images are real photos from assets/images/
- Fully responsive design with smooth animations
- Ready to run on Replit preview
