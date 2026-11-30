# OneTaxPayroll

Marketing site for OneTaxPayroll: payroll, GST e-invoicing, TDS/TCS under the Income Tax Act 2025, EPFO/ESI and MSME registration.

Plain PHP with server-rendered pages, one compiled Tailwind stylesheet and a small vanilla JS layer for the interactive parts. No framework, no build step for the HTML.

## Requirements

- PHP 8.1+ (no extensions beyond the defaults)
- Node 18+ only if you want to rebuild the stylesheet

## Run it

```bash
php -S localhost:8000 index.php      # serve
npm install                          # once, for the CSS toolchain
npm run dev                          # serve + watch the stylesheet
npm run build:css                    # compile assets/app.css for production
npm test                             # PHP unit tests + the JS tax tests
```

Deploy by uploading the project as-is. `index.php` is the front controller; `.htaccess` sends all non-file requests to it, so the URLs stay clean (`/services/payroll`, `/tds`, `/calculator`). On nginx use:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

## Layout

```
index.php            front controller: routes, then renders views/layout.php
assets/              compiled app.css, app.js, logo and favicon (served directly)
src/
  data.php           service catalogue + TDS/TCS master chart (81 return codes)
  content.php        home/about copy, reviews, FAQ, tracked changes
  tax.php            new vs old regime slabs, rebate, INR formatting
  helpers.php        constants, escaping, URL helpers, document flattening
  app.css            Tailwind v4 source (theme tokens, components, animations)
views/
  layout.php         <head>, header, page, footer, modals
  partials/          header, footer, modals, backdrop, month dial, mascot, ...
  pages/             one file per route
tests/
  run.php            PHP assertions mirroring the original tax tests
  tax.test.mjs       the same cases against the JS calculator
```

## Routes

| Route | Page |
| --- | --- |
| `/` | Home: hero dial, service explorer, reasons, steps, tools, reviews, FAQ |
| `/services` | All 12 services grouped by category |
| `/services/{id}` | Service detail: workflow, documents, statutory framework |
| `/tds` | Searchable TDS/TCS chart |
| `/calculator` | Sec 115BAC new vs old regime comparison |
| `/about` | Team, working style, tracked regulatory changes |
| `/contact` | Phone, email, enquiry form |

Unknown routes return a proper `404` with the branded page.

## Notes from the React → PHP port

- Hash routes (`#/services/payroll`) became real paths. Old bookmarked links are not rewritten; add a redirect if you need them.
- Motion/CSS-in-JS animations are now CSS keyframes (`draw`, `reveal`, `mascot`, `pop-badge`). Everything honours `prefers-reduced-motion`.
- The canvas backdrops (`silk`, `swell`, `links`) were ported verbatim into `assets/app.js`.
- The tax calculator exists twice by design: PHP renders the first paint, `assets/app.js` keeps it live as you type. `tests/` covers both.
- Forms have no backend. They open the visitor's mail app with the details filled in, same as before. Point `data-mail-form` at an endpoint when one exists.
- Content lives in `src/data.php` and `src/content.php`, so copy and services are edit-and-reload.
