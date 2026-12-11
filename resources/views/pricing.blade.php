@extends('layouts.app')

@section('title', 'MondayLens Pricing: Weekly Competitor Reports from $200 a Month')
@section('meta_description', 'MondayLens pricing: from $200 a month, flat monthly, no contract, no seats, no sales call. Free sample report first.')
@section('canonical', 'https://mondaylens.com/pricing/')

@section('jsonld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://mondaylens.com/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Pricing",
      "item": "https://mondaylens.com/pricing/"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Weekly Competitor Report",
  "provider": {
    "@type": "Organization",
    "name": "MondayLens",
    "url": "https://mondaylens.com"
  },
  "description": "One short weekly competitor report by email: what changed, why it matters, and 1 to 3 actions to take. 3 to 5 competitors per client. No dashboard. No sales call.",
  "offers": {
    "@type": "Offer",
    "priceCurrency": "USD",
    "price": "200",
    "priceSpecification": {
      "@type": "PriceSpecification",
      "minPrice": 200,
      "maxPrice": 500,
      "priceCurrency": "USD"
    }
  }
}
</script>
@endsection

@section('content')
<div class="container">
    <section class="hero">
        <p class="eyebrow">Pricing</p>
        <h1>Pricing</h1>
        <p class="lead">MondayLens costs from $200 a month. The test range is $200 to $500 a month depending on scope, flat monthly, with no contract, no seats, and no sales call. Your first report is free.</p>
    </section>

    <section class="section">
        <div class="price-card">
            <h2 style="margin-top: 0;">Weekly Report</h2>
            <p class="price">$200<small>/month, from</small></p>
            <p>Test range: $200 to $500 a month, depending on scope. The price is agreed with you before we start.</p>
            <ul>
                <li>One short weekly report, every Monday, by email</li>
                <li>3 to 5 competitors watched for you</li>
                <li>Alert notes when a rival makes a big move</li>
                <li>Swipe file: one thing a rival did well each week</li>
                <li>AI visibility check inside every report</li>
                <li>Free sample report first</li>
            </ul>
        </div>

        <div class="callout amber">
            <p><strong>Introductory test pricing.</strong> We are testing this $200 to $500 range with our first clients. The price is agreed before we start, and there are no hidden fees. If the range changes later, it changes for new clients, not for work you already agreed to.</p>
        </div>
    </section>

    <section class="section">
        <h2>What changes the price?</h2>
        <ul>
            <li><strong>Number of competitors.</strong> 3 to 5 per client. More rivals means more watching.</li>
            <li><strong>Niche depth.</strong> A narrow niche with fast-moving rivals takes more analysis than a slow one.</li>
            <li><strong>AI visibility checks.</strong> How many buyer questions we test in ChatGPT, Perplexity, and Gemini each week.</li>
        </ul>
        <p>We tell you your price before you pay anything, and it does not change month to month without your agreement.</p>
    </section>

    <section class="section">
        <h2>How does MondayLens compare?</h2>
        <p>Enterprise platforms like Crayon and Klue run about $30,000 a year on median contracts, and they need demos, annual contracts, and weeks of onboarding. Monitoring tools run $29 to $209 a month, but you do the work yourself. MondayLens sits between them: a finished report, written for you, at a bootstrapped SaaS price.</p>
        <p>See the full, honest comparison on the <a href="/alternatives/">alternatives page</a>.</p>
    </section>

    <section class="section">
        <h2>Can I cancel anytime?</h2>
        <p>Yes. There is no contract and no lock-in. If you cancel, you keep receiving reports until the end of the month you paid for. To cancel, email us. No form, no call, no fee.</p>
        <p>Payment details are agreed by email before we start. There is no checkout page and no card stored on this site.</p>
    </section>

    <section class="section">
        <div class="callout">
            <h2 style="margin-top: 0;">Start with a free sample</h2>
            <p>We write one real report for your business before you pay anything. If it does not help you, do not buy.</p>
            <div class="cta-row">
                <a class="btn" href="mailto:{{ 'hello@mondaylens.cv' }}?subject=Free%20sample%20report">Request my free sample</a>
                <a class="btn-ghost" href="/sample-report/">See a sample report</a>
            </div>
        </div>
    </section>
</div>
@endsection
