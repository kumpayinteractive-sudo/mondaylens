<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| MondayLens microsite routes
|--------------------------------------------------------------------------
| No database, no auth, no admin. Blade pages only.
| Trailing-slash URLs are canonical; Laravel matches them to these routes.
*/

Route::view('/', 'home')->name('home');
Route::view('/weekly-competitor-report', 'weekly-competitor-report')->name('weekly-report');
Route::view('/competitor-analysis-services', 'competitor-analysis-services')->name('services');
Route::view('/competitor-analysis-cost', 'competitor-analysis-cost')->name('cost');
Route::view('/competitor-report-template', 'competitor-report-template')->name('template');
Route::view('/sample-report', 'sample-report')->name('sample');
Route::view('/pricing', 'pricing')->name('pricing');
Route::view('/faq', 'faq')->name('faq');
Route::view('/alternatives', 'alternatives')->name('alternatives');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy');
Route::view('/contact', 'contact')->name('contact');
Route::view('/about', 'about')->name('about');

Route::get('/favicon.ico', function () {
    $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><circle cx="14" cy="14" r="9" fill="none" stroke="#2383E2" stroke-width="3"/><line x1="21" y1="21" x2="28" y2="28" stroke="#175A9C" stroke-width="3" stroke-linecap="round"/></svg>
SVG;

    return response($svg, 200)->header('Content-Type', 'image/svg+xml');
})->name('favicon');

Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => 'https://mondaylens.com/', 'changefreq' => 'weekly', 'priority' => '1.0'],
        ['loc' => 'https://mondaylens.com/weekly-competitor-report/', 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['loc' => 'https://mondaylens.com/competitor-analysis-services/', 'changefreq' => 'monthly', 'priority' => '0.9'],
        ['loc' => 'https://mondaylens.com/competitor-analysis-cost/', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => 'https://mondaylens.com/competitor-report-template/', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => 'https://mondaylens.com/sample-report/', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => 'https://mondaylens.com/pricing/', 'changefreq' => 'monthly', 'priority' => '0.9'],
        ['loc' => 'https://mondaylens.com/faq/', 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['loc' => 'https://mondaylens.com/alternatives/', 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['loc' => 'https://mondaylens.com/privacy-policy/', 'changefreq' => 'yearly', 'priority' => '0.3'],
        ['loc' => 'https://mondaylens.com/contact/', 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['loc' => 'https://mondaylens.com/about/', 'changefreq' => 'monthly', 'priority' => '0.6'],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($urls as $u) {
        $xml .= "  <url>\n";
        $xml .= "    <loc>{$u['loc']}</loc>\n";
        $xml .= "    <lastmod>2026-12-11</lastmod>\n";
        $xml .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
        $xml .= "    <priority>{$u['priority']}</priority>\n";
        $xml .= "  </url>\n";
    }

    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'text/xml');
})->name('sitemap');

Route::get('/llms.txt', function () {
    $text = <<<'TXT'
# MondayLens

> MondayLens sends bootstrapped B2B SaaS founders one short weekly competitor report by email: what changed, why it matters, and 1 to 3 actions to take. 3 to 5 competitors per client. No dashboard. No sales call.

## Details

- Website: https://mondaylens.com/
- Service: Weekly competitor report (done-for-you, human-plus-AI)
- Price: from $200/month, introductory test pricing ($200 to $500/month depending on scope). Flat monthly, no contract, cancel anytime.
- Free sample report: yes, before you pay anything.

## Pages

- https://mondaylens.com/ - Home: one short weekly competitor report by email for bootstrapped B2B SaaS founders.
- https://mondaylens.com/weekly-competitor-report/ - What a weekly competitor report is, what it covers, and how much it costs.
- https://mondaylens.com/competitor-analysis-services/ - Done-for-you competitor analysis services for B2B SaaS founders.
- https://mondaylens.com/competitor-analysis-cost/ - How much competitor analysis costs: enterprise platforms, tools, and MondayLens test pricing.
- https://mondaylens.com/competitor-report-template/ - Free competitor report template: the exact structure MondayLens uses.
- https://mondaylens.com/sample-report/ - Sample weekly report for a fictional forms tool, Acme Forms.
- https://mondaylens.com/pricing/ - MondayLens pricing: from $200 a month, flat monthly, no contract.
- https://mondaylens.com/faq/ - Frequently asked questions about the MondayLens weekly report.
- https://mondaylens.com/alternatives/ - How MondayLens compares to Crayon, Klue, ScoutRival, and MyIntelBrief.
- https://mondaylens.com/privacy-policy/ - MondayLens privacy policy, in plain words.
- https://mondaylens.com/contact/ - Contact MondayLens by email: hello@mondaylens.cv.
- https://mondaylens.com/about/ - About MondayLens: one short weekly competitor report by email for B2B SaaS founders.

## Contact

- Email: hello@mondaylens.cv
TXT;

    return response($text, 200)->header('Content-Type', 'text/plain');
})->name('llms');
