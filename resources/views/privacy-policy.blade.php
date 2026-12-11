@extends('layouts.app')

@section('title', 'MondayLens Privacy Policy: What We Collect and Why')
@section('meta_description', 'MondayLens privacy policy, in plain words: what we collect, how we use it, and how to ask for deletion.')
@section('canonical', 'https://mondaylens.com/privacy-policy/')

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
      "name": "Privacy Policy",
      "item": "https://mondaylens.com/privacy-policy/"
    }
  ]
}
</script>
@endsection

@section('content')
<div class="container">
    <section class="hero">
        <p class="eyebrow">Privacy policy</p>
        <h1>Privacy Policy</h1>
        <p class="report-meta">Last updated: December 11, 2026.</p>
    </section>

    <section class="section">
        <h2>What we collect</h2>
        <p>When you email us to request a free sample report or the free template, we receive your email address and whatever business details you choose to send: your website and your competitors. That is all we collect. This site has no account system, no checkout, and no form that stores data.</p>

        <h2>How we use it</h2>
        <p>We use your email address to send you what you asked for and to reply to you. We do not add you to a mailing list you did not ask for. We do not sell, rent, or share your data with anyone.</p>

        <h2>Cookies and fonts</h2>
        <p>This site does not use tracking cookies and does not run analytics that follow you across sites. Pages load the Inter font from Google Fonts, so Google receives your IP address when pages load, as with most sites that use web fonts.</p>

        <h2>Your data</h2>
        <p>Email us at hello@mondaylens.cv if you want to know what we hold about you, or if you want it deleted. We will delete it and confirm by reply.</p>

        <h2>Changes</h2>
        <p>If this policy changes, we will update this page and the date above.</p>

        <h2>Contact</h2>
        <p>MondayLens. Email: hello@mondaylens.cv. Website: mondaylens.com.</p>
    </section>
</div>
@endsection
