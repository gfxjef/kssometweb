# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

KOSSOMET is a corporate website for a laboratory equipment and metrology solutions company. The site is built as a **static website with dynamic components** using vanilla HTML, CSS, and JavaScript, with a PHP contact form backend.

## Architecture Pattern

This project uses a **component-based architecture** without a framework:

- **Dynamic Header/Footer Loading**: `header.html` and `footer.html` are loaded dynamically into all pages via JavaScript `fetch()`
- **Modular CSS**: Each page has its own CSS file plus shared `common.css` with design tokens
- **Shared Form Handler**: All contact forms use a single `enviar_contacto.php` backend
- **Consistent JavaScript Patterns**: All pages follow the same structure for header loading, dropdown handling, and form submission

## Key Development Commands

**Local Development:**
```bash
# Simple HTTP server for development
python -m http.server 8000
# Or use any static file server
```

**No build process** - this is a static website that can be deployed directly to any web server with PHP support.

## CSS Architecture

**Design System Structure:**
- `common.css` - CSS custom properties (variables), reset, and base styles using 8pt spacing system
- `header.css` / `footer.css` - Component-specific styles
- `index.css`, `ingenieria.css`, etc. - Page-specific styles
- `UIA-custom.css` - Special override file for banner content alignment (70% width, left-aligned within container)

**Key CSS Patterns:**
- BEM methodology for class naming
- CSS custom properties for consistent spacing and colors
- Mobile-first responsive design
- Banner content uses wrapper pattern: `.hero__content > .hero__content-wrapper` for proper alignment

## JavaScript Patterns

**Every page follows this structure:**
```javascript
document.addEventListener('DOMContentLoaded', function() {
  // 1. Load header.html dynamically
  fetch('header.html').then(...)
  
  // 2. Initialize header functionality (menu toggle, dropdowns)
  
  // 3. Load footer.html dynamically
  fetch('footer.html').then(...)
  
  // 4. Initialize page-specific functionality (forms, sliders, etc.)
});
```

**Form Handling Pattern:**
All forms use `fetch('enviar_contacto.php')` with FormData, returning JSON responses. Forms have consistent validation and user feedback.

## Site Structure

**Page Types:**
- **Homepage** (`index.html`) - Hero slider, services grid, contact section
- **Service Pages** (`ingenieria.html`, `UIA.html`, `soporte.html`, `bioseguridad.html`) - Hero banner + content cards + contact form
- **Laboratory Pages** (`laboratorio-*.html`) - Banner-only or banner + 2-3 cards + contact form
- **Contact Page** (`contacto.html`) - Large map (800px) + contact form
- **Navigation Page** (`metrologia.html`) - Grid of laboratory links

**Navigation Structure:**
- Main nav: Inicio | Nosotros | Servicios (dropdown) | Contacto
- Services dropdown: Metrología | Ingeniería y Proyectos | Instrumentación Analítica | Servicio Técnico | Bioseguridad
- All `.html` extensions are explicit in navigation links

## Banner Content Alignment

**Critical Pattern:** All banner content uses a wrapper approach for consistent 70% width alignment within the web container (not full screen):

```html
<div class="hero__content">
  <div class="hero__content-wrapper">
    <!-- Content here -->
  </div>
</div>
```

```css
.hero__content-wrapper {
  width: 70%;
  max-width: 800px;
}
```

## Contact Form System

**Single PHP Backend:** `enviar_contacto.php` handles all contact forms across the site
- Sends emails to `ventas@kossomet.com`
- Returns JSON responses: `{success: boolean, message: string}`
- All forms use: `<form method="POST" action="enviar_contacto.php">`

**Required Form Fields:** nombres, dni, telefono, email, mensaje
**Optional Field:** ruc

## Image and Content Sources

Images are hosted externally at `https://www.kossomet.com/AppUp/web_kossodomet/`

## Development Notes

- **No framework dependencies** - pure HTML/CSS/JavaScript
- **PHP required** for contact forms to function
- **Responsive breakpoints:** Mobile (320-480px), Tablet (481-768px), Desktop (769px+)
- **Design tokens** defined in `common.css` CSS custom properties
- **BEM naming** for CSS classes
- **Semantic HTML** with proper ARIA labels and accessibility attributes