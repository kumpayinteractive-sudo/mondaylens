@extends('layouts.app')

@section('title', 'Sample Weekly Competitor Report | MondayLens')
@section('meta_description', 'A sample MondayLens weekly report for a fictional forms tool, Acme Forms, watched against Typeform and Google Forms. See the exact format before you order a free sample.')
@section('canonical', 'https://mondaylens.cv/sample-report/')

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
      "name": "Sample Report",
      "item": "https://mondaylens.cv/sample-report/"
    }
  ]
}
</script>
@endsection

@section('content')
<div class="container">
    <section class="hero">
        <p class="eyebrow">Sample report</p>
        <h1>Sample Weekly Report: Acme Forms</h1>
        <p class="report-meta">Week of December 8, 2026. Competitors watched: Typeform, Google Forms, QuickForm.</p>
    </section>

    <div class="sample-label">
        <strong>Sample report.</strong> Acme Forms and QuickForm are fictional companies. Typeform and Google Forms are named only as the competitive set for this fictional example. Every move, price, and AI answer below is illustrative, not a real announcement. It shows the format of a real MondayLens report.
    </div>

    <section class="section">
        <h2>This week at a glance</h2>
        <ul>
            <li>Typeform added a free plan with 10 responses a month, and a new page ranking for "free form builder". Acme Forms missed this change for two weeks.</li>
            <li>Google Forms added an AI summary for form responses.</li>
            <li>QuickForm launched a template gallery with 40 ready-made forms.</li>
        </ul>
    </section>

    <section class="section">
        <h2>Competitor moves</h2>

        <h3>Typeform: free plan and a "free form builder" page (the change you missed)</h3>
        <p><strong>What changed:</strong> Typeform added a free plan with 10 responses a month, and published a page targeting "free form builder" that now ranks on the first page for that search.</p>
        <p><strong>Why it matters:</strong> Buyers searching "free form builder" now meet Typeform first. Acme Forms has no free plan and no page for that search, so those buyers never reach your pricing page. This is the most expensive miss in this report: free-plan buyers are the top of your funnel, and a rival just took the front door.</p>
        <p><strong>Action:</strong> See the 30-minute action at the bottom of this report.</p>

        <h3>Google Forms: AI summary for responses</h3>
        <p><strong>What changed:</strong> Google Forms added an AI summary for form responses, shown in its product updates.</p>
        <p><strong>Why it matters:</strong> Google Forms is free, so its AI features set the baseline buyers expect. Acme Forms cannot win on "we have AI too". It has to win on what paid buys that free does not: logic, branding, and support. Your pricing page does not say that yet.</p>
        <p><strong>Action:</strong> Add one line to your pricing page this week: "Everything Google Forms does, plus logic, branding, and support." Do not build anything new.</p>

        <h3>QuickForm: template gallery</h3>
        <p><strong>What changed:</strong> QuickForm launched a gallery with 40 ready-made form templates.</p>
        <p><strong>Why it matters:</strong> Templates are how form buyers start. A buyer who picks a template is a buyer who already chose a tool. Acme Forms has 12 templates, buried two clicks deep.</p>
        <p><strong>Action:</strong> Nothing to build this week. Move your 12 templates to the homepage before the end of the month, and watch whether QuickForm adds more.</p>
    </section>

    <section class="section">
        <h2>AI visibility check</h2>
        <p>We asked ChatGPT, Perplexity, and Gemini: "What is the best form builder for a small team?"</p>
        <ul>
            <li>Google Forms was named in 5 of 6 answers.</li>
            <li>Typeform was named in 4 of 6 answers.</li>
            <li>QuickForm was named in 1 of 6 answers.</li>
            <li>Acme Forms was named in 0 of 6 answers.</li>
        </ul>
        <p><strong>Why it matters:</strong> Buyers now ask AI before they buy. Acme Forms is invisible in these answers while Typeform shows up in most of them. This gap decides who even gets considered, and it is wider than the pricing gap.</p>
        <p><strong>Action:</strong> The 30-minute action below closes part of this gap. AI answers quote pages that answer the exact question, and you do not have that page yet.</p>
    </section>

    <section class="section">
        <h2>Swipe file</h2>
        <p>Typeform's "free form builder" page is worth learning from: short headline, one form to try on the page, one comparison table, one call to action. No long paragraphs. Copy the structure, not the claims.</p>
    </section>

    <section class="section">
        <h2>Your actions this week</h2>
        <ol>
            <li><strong>30 minutes, tied to money: publish a "Typeform alternative" page.</strong> Your price, a 2-minute setup video, and one comparison table. Buyers searching "Typeform alternative" are already comparing and ready to switch. One page puts you in front of them, and it is the page AI answers can quote when buyers ask for alternatives.</li>
            <li>Add "Everything Google Forms does, plus logic, branding, and support" to your pricing page.</li>
            <li>Move your 12 templates to the homepage before the end of the month.</li>
        </ol>
    </section>

    <div class="sample-label">
        <strong>Reminder:</strong> Acme Forms and QuickForm are fictional. Typeform and Google Forms appear only as the competitive set in this fictional example. All moves, prices, and AI answers above are illustrative, not real announcements.
    </div>

    <section class="section">
        <div class="callout">
            <h2 style="margin-top: 0;">Want a report like this for your business?</h2>
            <p>This sample is fictional. Your free sample report is real: your business, your competitors, one full week. Email us your website and your 3 to 5 competitors.</p>
            <div class="cta-row">
                <a class="btn" href="mailto:{{ 'hello@mondaylens.cv' }}?subject=Free%20sample%20report">Request my free sample</a>
                <a class="btn-ghost" href="/pricing/">See pricing</a>
            </div>
        </div>
    </section>
</div>
@endsection
