@extends('layouts.app')

@section('title', 'Free Competitor Report Template | MondayLens')
@section('meta_description', 'A free competitor report template: the exact structure MondayLens uses for its weekly report. Copy it and run your own weekly report, or let us fill it in for you.')
@section('canonical', 'https://mondaylens.cv/competitor-report-template/')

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
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Competitor Report Template",
      "item": "https://mondaylens.cv/competitor-report-template/"
    }
  ]
}
</script>
@endsection

@section('content')
<div class="container">
    <section class="hero">
        <p class="eyebrow">Free lead magnet</p>
        <h1>Free Competitor Report Template</h1>
        <p class="lead">This is the exact structure we use for the MondayLens weekly report. Copy it, use it every Monday, and run your own competitor report. No account, no card, no catch.</p>
        <div class="cta-row">
            <a class="btn" href="mailto:{{ 'hello@mondaylens.cv' }}?subject=Competitor%20report%20template">Email me the template</a>
            <a class="btn-ghost" href="/sample-report/">See a filled-in sample</a>
        </div>
    </section>

    <section class="section">
        <h2>The template</h2>
        <p>One report, one page, five sections. Fill it in every Monday for your 3 to 5 competitors.</p>

        <h3>1. This week at a glance</h3>
        <p>Three bullets, maximum. The three most important things that happened this week. If you need more than three bullets, you are listing noise, not news.</p>

        <h3>2. Competitor moves</h3>
        <p>One short block per competitor. For each move, write four lines:</p>
        <ul>
            <li><strong>What changed:</strong> the move, in one sentence.</li>
            <li><strong>Source:</strong> where you saw it (pricing page, changelog, blog, review site, job post).</li>
            <li><strong>Why it matters:</strong> what the move means for your business, in plain words.</li>
            <li><strong>Action:</strong> what you will do about it, or "nothing, watch it" if that is the honest answer.</li>
        </ul>

        <h3>3. AI visibility check</h3>
        <p>Ask the same buyer questions in ChatGPT, Perplexity, and Gemini every week. Example questions: "What is the best [your category] for a small team?" Write down who gets named: you, or your rivals. This is the part most weekly reports skip, and it is the part buyers now care about most.</p>

        <h3>4. Swipe file</h3>
        <p>One thing a rival did well this week that is worth learning from: a headline, a page layout, an offer, an email. Save a screenshot and one line about why it works.</p>

        <h3>5. Your actions this week</h3>
        <p>1 to 3 actions, ranked, specific enough to do this week. An action like "improve marketing" is not an action. An action like "match TaskFlow's new onboarding checklist on our pricing page" is.</p>
    </section>

    <section class="section">
        <h2>Get the template by email</h2>
        <p>Email us and we will send you the template as a file you can keep and reuse. No account needed, and we will not add you to a list you did not ask for.</p>
        <div class="cta-row">
            <a class="btn" href="mailto:{{ 'hello@mondaylens.cv' }}?subject=Competitor%20report%20template">Email me the template</a>
        </div>
    </section>

    <section class="section">
        <div class="callout">
            <h2 style="margin-top: 0;">Want us to fill it in for you?</h2>
            <p>The template is free and it works. But filling it in every week takes hours. MondayLens fills it in for you: one finished report, every Monday, from $200 a month. Start with a free sample report and compare.</p>
            <div class="cta-row">
                <a class="btn" href="/sample-report/">See a sample report</a>
                <a class="btn-ghost" href="/pricing/">See pricing</a>
            </div>
        </div>
    </section>
</div>
@endsection
