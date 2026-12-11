@extends('layouts.app')

@section('title', 'MondayLens | One Short Weekly Competitor Report by Email')
@section('meta_description', 'MondayLens sends bootstrapped B2B SaaS founders one short weekly competitor report: what changed, why it matters, and 1 to 3 actions to take. 3 to 5 competitors per client. No dashboard. No sales call.')
@section('canonical', 'https://mondaylens.cv/')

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
      "item": "https://mondaylens.cv/"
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
    "url": "https://mondaylens.cv"
  },
  "description": "One short weekly competitor report by email: what changed, why it matters, and 1 to 3 actions to take. 3 to 5 competitors per client. No dashboard. No sales call.",
  "offers": {
    "@type": "Offer",
    "priceCurrency": "USD",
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
        <p class="eyebrow">Weekly competitor reports for B2B SaaS founders</p>
        <h1>Know what your competitors did this week.</h1>
        <p class="lead">You run a bootstrapped SaaS in a crowded category. Your rivals ship every week, change prices, and publish pages that rank for your buyers. MondayLens sends you one short report every Monday: what changed, why it matters, and 1 to 3 actions to take. We watch 3 to 5 competitors for you. No dashboard. No sales call.</p>
        <div class="cta-row">
            <a class="btn" href="/sample-report/">Get a free sample report</a>
            <a class="btn-ghost" href="/pricing/">See pricing</a>
        </div>
        <p class="report-meta">Introductory test pricing from $200/month. Flat monthly. No contract. Cancel anytime.</p>
    </section>

    <section class="section">
        <h2>What is in the report</h2>
        <p>One page. Five minutes to read. Every Monday, in your inbox.</p>
        <div class="cards">
            <div class="card">
                <h3>What changed</h3>
                <p>The moves your competitors made this week: pricing, features, pages, offers, reviews, hiring.</p>
            </div>
            <div class="card">
                <h3>Why it matters</h3>
                <p>Plain context for each change. Not a list of alerts, but what the move means for your business.</p>
            </div>
            <div class="card">
                <h3>1 to 3 actions</h3>
                <p>Concrete next steps, ranked. Do the first one and you have already used the report.</p>
            </div>
            <div class="card">
                <h3>Alert notes and swipe file</h3>
                <p>A short note when something big happens, plus one thing a rival did well that is worth learning from.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <h2>How it works</h2>
        <ol class="steps">
            <li><strong>Tell us your competitors.</strong> Send us your website and the 3 to 5 competitors you care about. That is the whole setup.</li>
            <li><strong>We watch them all week.</strong> A person reviews what your rivals do, with AI checks on top. Nothing is fully automated.</li>
            <li><strong>The report lands on Monday.</strong> One email, one page, ready to read. No login, no dashboard, nothing to learn.</li>
        </ol>
    </section>

    <section class="section">
        <h2>Why a report, not a tool</h2>
        <p>Monitoring tools give you alerts. Then you still have to read them, judge them, and decide what to do. Enterprise platforms do more, but they are quote-only, demo-gated, and built for teams with a dedicated analyst. Their median contracts run about $30,000 a year, and onboarding takes weeks.</p>
        <p>As a founder, you are already the analyst. MondayLens does that job for you: a finished report, written for your business, delivered to your inbox. You read it and act. That is the whole job.</p>
        <p><a href="/alternatives/">See how MondayLens compares to Crayon, Klue, ScoutRival, and MyIntelBrief</a></p>
    </section>

    <section class="section">
        <h2>AI visibility, inside the report</h2>
        <p>Buyers now ask ChatGPT, Perplexity, and Gemini before they buy. Each report checks whether those AI answers mention you or your rivals when buyers ask questions in your category. If a rival is in the answer and you are not, you will know, and you will know what to do about it.</p>
    </section>

    <section class="section">
        <h2>Who it is for</h2>
        <p>Bootstrapped B2B SaaS, $1M to $5M ARR, 5 to 30 people. Founder-led, in a crowded product-led category where buyers compare you side by side with three rivals before they buy: forms, scheduling, analytics, feedback, testimonials, social scheduling.</p>
        <p>If your buyers google you against two or three named competitors before they sign up, this report is for you.</p>
    </section>

    <section class="section">
        <div class="callout teal">
            <h2 style="margin-top: 0;">Start free</h2>
            <p>We write one real report for your business before you pay anything. If the sample does not help you, do not buy. Email us your website and your 3 to 5 competitors to get it.</p>
            <div class="cta-row">
                <a class="btn" href="/sample-report/">See a sample report</a>
                <a class="btn-ghost" href="mailto:{{ 'hello@mondaylens.cv' }}?subject=Free%20sample%20report">Request my free sample</a>
            </div>
        </div>
    </section>
</div>
@endsection
