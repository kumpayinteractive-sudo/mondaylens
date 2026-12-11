@extends('layouts.app')

@section('title', 'About MondayLens: Weekly Competitor Reports for B2B SaaS')
@section('meta_description', 'MondayLens is a weekly competitor report by email for bootstrapped B2B SaaS founders: 3 to 5 competitors, human-plus-AI, no dashboard, no sales call.')
@section('canonical', 'https://mondaylens.com/about/')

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
      "name": "About",
      "item": "https://mondaylens.com/about/"
    }
  ]
}
</script>
@endsection

@section('content')
<div class="container">
    <section class="hero">
        <p class="eyebrow">About</p>
        <h1>About MondayLens</h1>
        <p class="lead">One short weekly competitor report by email, written for your business.</p>
    </section>

    <section class="section">
        <h2>What MondayLens is</h2>
        <p>MondayLens watches your 3 to 5 competitors and sends you one short report every Monday by email: what changed, why it matters, and 1 to 3 actions to take. A person writes the report, with AI checks on top. Nothing is fully automated, and every report is reviewed by a person before it is sent.</p>
        <p>There is no dashboard, no login, and no sales call. The report is the product.</p>
    </section>

    <section class="section">
        <h2>Who it is for</h2>
        <p>Bootstrapped and seed-stage B2B SaaS founders with small teams. If your buyers compare you side by side with two or three named competitors before they sign up, this report is for you.</p>
    </section>

    <section class="section">
        <h2>What it costs</h2>
        <p>From $200 a month, flat monthly, with no contract. Cancel anytime. Your first real report is free, before you pay anything.</p>
        <p><a href="/pricing/">See full pricing</a></p>
    </section>

    <section class="section">
        <div class="callout teal">
            <h2 style="margin-top: 0;">Start free</h2>
            <p>We write one real report for your business before you pay anything. If the sample does not help you, do not buy.</p>
            <div class="cta-row">
                <a class="btn" href="/sample-report/">See a sample report</a>
                <a class="btn-ghost" href="mailto:{{ 'hello@mondaylens.cv' }}?subject=Free%20sample%20report">Request my free sample</a>
            </div>
        </div>
    </section>
</div>
@endsection
