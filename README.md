# MondayLens

One short weekly competitor report by email, for bootstrapped B2B SaaS founders.

MondayLens sends you one report every Monday: what your 3 to 5 competitors changed, why it matters, and 1 to 3 actions to take. No dashboard. No sales call. Free sample report first.

- Website: https://mondaylens.com
- Stack: Laravel 11 (PHP 8.2+), Blade pages only. No database, no auth, no admin panel.

## Pages

| Route | Page |
|---|---|
| `/` | Home |
| `/weekly-competitor-report/` | Money page: weekly competitor report |
| `/competitor-analysis-services/` | Money page: competitor analysis services |
| `/competitor-analysis-cost/` | Price page: competitor analysis cost |
| `/competitor-report-template/` | Free lead magnet: report template |
| `/sample-report/` | Sample weekly report (fictional Acme Forms) |
| `/pricing/` | Pricing: from $200/month, introductory test pricing |
| `/faq/` | FAQ (with FAQPage schema) |
| `/alternatives/` | Comparison: Crayon, Klue, ScoutRival, MyIntelBrief |
| `/privacy-policy/` | Privacy policy |
| `/sitemap.xml` | Sitemap |
| `/llms.txt` | Business description + page list for AI search |
| `/robots.txt` | Static file in `public/` |

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

No database is needed. All pages are static Blade views served by `routes/web.php`.

## Brand

- Wordmark: inline SVG lens mark + "MondayLens" (see `resources/views/layouts/app.blade.php`, logo file `public/logo.svg`)
- Palette: navy `#175A9C`, blue `#2383E2`, teal-green `#0EA47A`, amber `#CB7C26`, white background
- Font: Inter via Google Fonts
- One layout file, one CSS file (`public/css/app.css`), no heavy JS

## AEO

Every page carries JSON-LD in the layout (Organization + WebSite) plus a per-page BreadcrumbList. `/faq/` adds FAQPage schema that matches the visible FAQ word for word. Home and `/pricing/` add a Service schema for "Weekly Competitor Report" with test pricing (USD 200-500). No social links are listed anywhere: MondayLens has no social accounts yet.

## Deploy

Point `mondaylens.com` DNS at the server, set `APP_URL=https://mondaylens.com` in `.env`, and serve `public/` as the web root. `mondaylens.cv` remains live as an alias; all canonical URLs use `mondaylens.com`.
