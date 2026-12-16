# pgihematology Custom WordPress Theme & Child Theme

Custom WordPress parent theme (`pgihematology`) and child theme (`pgihematology-child`) designed to match `https://pgihematology.com/` using HTML, CSS, Tailwind CSS, JavaScript, and PHP.

## Folder Structure

```text
themes/
├── pgihematology/
│   ├── style.css
│   ├── functions.php
│   ├── header.php
│   ├── footer.php
│   ├── front-page.php
│   ├── page.php
│   ├── index.php
│   ├── single.php
│   ├── archive.php
│   ├── search.php
│   ├── 404.php
│   ├── inc/
│   │   ├── class-pgi-nav-walker.php
│   │   ├── class-pgi-footer-walker.php
│   │   └── customizer.php
│   ├── template-parts/
│   │   ├── page-title-band.php
│   │   └── home-sections.php
│   ├── assets/
│   │   ├── css/main.css
│   │   ├── js/main.js
│   │   └── images/*.svg
│   └── page-template/
│       ├── template-home.php
│       ├── template-about-hematology.php
│       ├── template-about-chmo.php
│       ├── template-faculty-hematology.php
│       ├── template-faculty-chmo.php
│       ├── template-services-hematology.php
│       ├── template-services-chmo.php
│       ├── template-in-patient-services.php
│       ├── template-out-patient-services.php
│       ├── template-upcoming-events.php
│       ├── template-training-hematology.php
│       ├── template-training-chmo.php
│       ├── template-publications-hematology.php
│       ├── template-publications-chmo.php
│       ├── template-teaching-materials.php
│       ├── template-alumni.php
│       ├── template-gallery.php
│       ├── template-contact-main.php
│       ├── template-contact-hematology.php
│       └── template-contact-chmo.php
└── pgihematology-child/
    ├── style.css
    └── functions.php
```

## Installation in WordPress

1. Copy both `themes/pgihematology` and `themes/pgihematology-child` into your WordPress installation's `wp-content/themes/` directory.
2. In WordPress Admin go to **Appearance -> Themes** and activate **pgihematology Child** (or **pgihematology**).

## Menus & Pages Behavior

- **No auto-created pages or menus:** Activating the theme does **not** create any dummy pages or menus in your database, and WordPress's automatic page-list fallback (`wp_page_menu`) is disabled (`fallback_cb => false`).
- **Menus appear only when you create them:**
  1. Go to **Appearance -> Menus**, create a menu, add your desired pages/links (supports up to 3 levels for dropdowns), and assign it to **Primary Navigation Menu**.
  2. Create a second menu (with parent items and nested child links for the accordion toggles) and assign it to **Footer Quick Links Menu**.
- **Pages appear only when you add them:**
  1. Go to **Pages -> Add New**.
  2. In the Page Attributes / Template panel, select any template from `page-template/` (e.g., *About - Department of Hematology*, *Faculty & Staff - Hematology*, *In-Patient Services*, *Upcoming Events*, etc.).
  3. If you enter custom text/blocks in the WordPress editor, text-based templates display your editor content inside the themed card layout automatically.

## Customization

Go to **Appearance -> Customize -> PGI Hematology Settings** (and **Site Identity** for the main logo) to update:
- Header title lines & circular logo
- Hero slide images, Our Team images, Conference banner image, Chandigarh emblem, and Footer blood-drop icon
- Footer brand title, description, Quick Links heading, Social Links URLs, and copyright text
