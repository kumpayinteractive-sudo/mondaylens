<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) - GA4 MondayLens G-E55BKTVWV5 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-E55BKTVWV5"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-E55BKTVWV5');
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MondayLens')</title>
    <meta name="description" content="@yield('meta_description', 'One short weekly competitor report by email for bootstrapped B2B SaaS founders.')">
    <link rel="canonical" href="@yield('canonical', 'https://mondaylens.com/')">
    <meta property="og:title" content="@yield('title', 'MondayLens')">
    <meta property="og:description" content="@yield('meta_description', 'One short weekly competitor report by email for bootstrapped B2B SaaS founders.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('canonical', 'https://mondaylens.com/')">
    <meta property="og:site_name" content="MondayLens">
    <meta property="og:image" content="https://mondaylens.com/og-image.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="https://mondaylens.com/og-image.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="/favicon.png">
    <link rel="apple-touch-icon" href="/favicon.png">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='14' cy='14' r='9' fill='none' stroke='%232383E2' stroke-width='3'/%3E%3Cline x1='21' y1='21' x2='28' y2='28' stroke='%23175A9C' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E">
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "name": "MondayLens",
      "url": "https://mondaylens.com",
      "logo": "https://mondaylens.com/logo.svg"
    },
    {
      "@type": "WebSite",
      "name": "MondayLens",
      "url": "https://mondaylens.com"
    }
  ]
}
    </script>
    @yield('jsonld')
</head>
<body>
<header class="site-header">
    <div class="container">
        <a class="brand" href="/" aria-label="MondayLens home">
            <svg width="30" height="30" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <circle cx="14" cy="14" r="9" stroke="#2383E2" stroke-width="3"/>
                <line x1="21" y1="21" x2="28" y2="28" stroke="#175A9C" stroke-width="3" stroke-linecap="round"/>
                <circle cx="11" cy="11" r="3" fill="#0EA47A" opacity="0.35"/>
            </svg>
            <span class="brand-name">Monday<span>Lens</span></span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="/weekly-competitor-report/">Weekly Report</a>
            <a href="/competitor-analysis-services/">Services</a>
            <a href="/competitor-analysis-cost/">Cost</a>
            <a href="/sample-report/">Sample</a>
            <a href="/pricing/">Pricing</a>
            <a href="/faq/">FAQ</a>
            <a href="/about/">About</a>
            <a href="/contact/">Contact</a>
            <a class="btn btn-sm" href="/sample-report/">Free sample report</a>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div>
            <strong>MondayLens</strong><br>
            One short weekly competitor report, by email.<br>
            mondaylens.com
        </div>
        <nav aria-label="Footer navigation">
            <a href="/pricing/">Pricing</a>
            <a href="/alternatives/">Alternatives</a>
            <a href="/competitor-report-template/">Free Template</a>
            <a href="/faq/">FAQ</a>
            <a href="/privacy-policy/">Privacy</a>
            <a href="/sitemap.xml">Sitemap</a>
            <a href="/llms.txt">llms.txt</a>
        </nav>
    </div>
</footer>
</body>
</html>
