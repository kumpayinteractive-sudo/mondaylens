@extends('layouts.app')

@section('title', 'Contact MondayLens: Email Us About Your Weekly Report')
@section('meta_description', 'Email MondayLens about your weekly competitor report: hello@mondaylens.cv. Tell us your product and competitors.')
@section('canonical', 'https://mondaylens.com/contact/')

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
      "name": "Contact",
      "item": "https://mondaylens.com/contact/"
    }
  ]
}
</script>
@endsection

@section('content')
<div class="container">
    <section class="hero">
        <p class="eyebrow">Contact</p>
        <h1>Contact MondayLens</h1>
        <p class="lead">Email us about your weekly competitor report. Replies come from the founder.</p>
    </section>

    <section class="section">
        <h2>Email us</h2>
        <p><a href="mailto:{{ 'hello@mondaylens.cv' }}">hello@mondaylens.cv</a></p>
        <p>There is no contact form and no phone line. Email is the fastest way to reach us, and every reply comes from the founder.</p>
    </section>

    <section class="section">
        <h2>What to include</h2>
        <ol class="steps">
            <li><strong>Your product.</strong> Your website, and one line about what it does.</li>
            <li><strong>Your competitors.</strong> The 3 to 5 rivals you want watched.</li>
            <li><strong>What you want watched.</strong> Pricing, features, pages, offers, or anything else you care about. If you are not sure, say so and we will suggest what to watch.</li>
        </ol>
    </section>

    <section class="section">
        <div class="callout">
            <h2 style="margin-top: 0;">Want a free sample first?</h2>
            <p>We write one real report for your business before you pay anything. Email us your website and your 3 to 5 competitors to get it.</p>
            <div class="cta-row">
                <a class="btn" href="mailto:{{ 'hello@mondaylens.cv' }}?subject=Free%20sample%20report">Email MondayLens</a>
                <a class="btn-ghost" href="/sample-report/">See a sample report</a>
            </div>
        </div>
    </section>
</div>
@endsection
