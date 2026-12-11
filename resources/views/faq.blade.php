@extends('layouts.app')

@section('title', 'MondayLens FAQ: Weekly Competitor Report Questions Answered')
@section('meta_description', 'Frequently asked questions about the MondayLens weekly competitor report: coverage, competitors, cost, and cancellation.')
@section('canonical', 'https://mondaylens.com/faq/')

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
      "name": "FAQ",
      "item": "https://mondaylens.com/faq/"
    }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What does the weekly report cover?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Each report covers what your 3 to 5 competitors changed in the last seven days, why each change matters for your business, and 1 to 3 actions to take. It also includes alert notes for big moves and a swipe file with one thing a rival did well."
      }
    },
    {
      "@type": "Question",
      "name": "How many competitors do you watch?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "3 to 5 competitors per client. You choose them. If you want to swap one out for another, email us and we change it from the next report."
      }
    },
    {
      "@type": "Question",
      "name": "What is the AI visibility check?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Each report checks whether ChatGPT, Perplexity, and Gemini mention you or your rivals when buyers ask questions in your category. If a rival is in the answer and you are not, the report says so and suggests what to do about it."
      }
    },
    {
      "@type": "Question",
      "name": "Is there a dashboard?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No. The report arrives by email, one page, ready to read. There is nothing to log in to and nothing to learn."
      }
    },
    {
      "@type": "Question",
      "name": "Is there onboarding or setup?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No. Send us your website and your 3 to 5 competitors. Your first report arrives the following Monday."
      }
    },
    {
      "@type": "Question",
      "name": "Who writes the report?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A person writes the report, with AI checks on top. Nothing is fully automated, and every report is reviewed by a person before it is sent."
      }
    },
    {
      "@type": "Question",
      "name": "What if nothing changed this week?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "You still get a report. It says there were no big moves, tells you what to watch, and includes one swipe file item worth learning from."
      }
    },
    {
      "@type": "Question",
      "name": "How much does it cost?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "From $200 a month, in a test range of $200 to $500 a month depending on scope. The price is flat monthly, with no contract, no seats, and no sales call. Cancel anytime."
      }
    },
    {
      "@type": "Question",
      "name": "How do I start?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Email us your website and your 3 to 5 competitors. We write one real report for your business first, free. If it does not help you, do not buy."
      }
    },
    {
      "@type": "Question",
      "name": "Do you work with agencies?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Agencies can subscribe for their own business like any client. White-label reports for agency clients are not offered yet. If you run an agency, email us and we will talk about it."
      }
    },
    {
      "@type": "Question",
      "name": "How do I cancel?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Email us. You keep receiving reports until the end of the month you paid for. There is no contract, no fee, and no cancellation call."
      }
    },
    {
      "@type": "Question",
      "name": "Who is MondayLens for?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "MondayLens is built for bootstrapped and seed-stage B2B SaaS founders with small teams. The report works for any business whose competitors are online, but it is priced and written for small teams, not enterprise companies."
      }
    },
    {
      "@type": "Question",
      "name": "How is the report delivered, and can I share it with my team?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The report arrives by email every Monday, one page, ready to read. There is no portal and nothing to log in to. Forward the email to anyone on your team."
      }
    },
    {
      "@type": "Question",
      "name": "Do you have any certifications or credentials?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No. MondayLens holds no certifications. The honest check is the free sample: we write one real report for your business first, so you can judge the work yourself before you pay."
      }
    },
    {
      "@type": "Question",
      "name": "How do you check accuracy, and what if something is wrong?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A person reviews every report before it is sent, with AI checks on top. Nothing is fully automated. The free sample lets you judge accuracy yourself. If you spot an error, email us and we correct it."
      }
    },
    {
      "@type": "Question",
      "name": "Do you have testimonials or case studies?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Not yet. MondayLens is new and has no public testimonials or case studies. The free sample report is the way to judge it: one real report for your business, before you pay anything."
      }
    },
    {
      "@type": "Question",
      "name": "Is there a service guarantee?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No formal guarantee. There is no contract, you can cancel anytime, and your first real report is free. If the sample does not help you, do not buy."
      }
    },
    {
      "@type": "Question",
      "name": "Are there annual plans or volume discounts?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No annual plans or volume discounts yet. The price is flat, from $200 a month, with no contract. Cancel anytime."
      }
    },
    {
      "@type": "Question",
      "name": "Can I resell MondayLens reports to my clients?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Not yet. There is no white-label or reseller program. Agencies can subscribe for their own business like any client. If you run an agency, email us and we will talk about it."
      }
    }
  ]
}
</script>
@endsection

@section('content')
<div class="container">
    <section class="hero">
        <p class="eyebrow">FAQ</p>
        <h1>Frequently Asked Questions</h1>
        <p class="lead">Short answers about the MondayLens weekly competitor report.</p>
    </section>

    <section class="section">
        <div class="faq-item">
            <h3>What does the weekly report cover?</h3>
            <p>Each report covers what your 3 to 5 competitors changed in the last seven days, why each change matters for your business, and 1 to 3 actions to take. It also includes alert notes for big moves and a swipe file with one thing a rival did well.</p>
        </div>
        <div class="faq-item">
            <h3>How many competitors do you watch?</h3>
            <p>3 to 5 competitors per client. You choose them. If you want to swap one out for another, email us and we change it from the next report.</p>
        </div>
        <div class="faq-item">
            <h3>What is the AI visibility check?</h3>
            <p>Each report checks whether ChatGPT, Perplexity, and Gemini mention you or your rivals when buyers ask questions in your category. If a rival is in the answer and you are not, the report says so and suggests what to do about it.</p>
        </div>
        <div class="faq-item">
            <h3>Is there a dashboard?</h3>
            <p>No. The report arrives by email, one page, ready to read. There is nothing to log in to and nothing to learn.</p>
        </div>
        <div class="faq-item">
            <h3>Is there onboarding or setup?</h3>
            <p>No. Send us your website and your 3 to 5 competitors. Your first report arrives the following Monday.</p>
        </div>
        <div class="faq-item">
            <h3>Who writes the report?</h3>
            <p>A person writes the report, with AI checks on top. Nothing is fully automated, and every report is reviewed by a person before it is sent.</p>
        </div>
        <div class="faq-item">
            <h3>What if nothing changed this week?</h3>
            <p>You still get a report. It says there were no big moves, tells you what to watch, and includes one swipe file item worth learning from.</p>
        </div>
        <div class="faq-item">
            <h3>How much does it cost?</h3>
            <p>From $200 a month, in a test range of $200 to $500 a month depending on scope. The price is flat monthly, with no contract, no seats, and no sales call. Cancel anytime.</p>
        </div>
        <div class="faq-item">
            <h3>How do I start?</h3>
            <p>Email us your website and your 3 to 5 competitors. We write one real report for your business first, free. If it does not help you, do not buy.</p>
        </div>
        <div class="faq-item">
            <h3>Do you work with agencies?</h3>
            <p>Agencies can subscribe for their own business like any client. White-label reports for agency clients are not offered yet. If you run an agency, email us and we will talk about it.</p>
        </div>
        <div class="faq-item">
            <h3>How do I cancel?</h3>
            <p>Email us. You keep receiving reports until the end of the month you paid for. There is no contract, no fee, and no cancellation call.</p>
        </div>
        <div class="faq-item">
            <h3>Who is MondayLens for?</h3>
            <p>MondayLens is built for bootstrapped and seed-stage B2B SaaS founders with small teams. The report works for any business whose competitors are online, but it is priced and written for small teams, not enterprise companies.</p>
        </div>
        <div class="faq-item">
            <h3>How is the report delivered, and can I share it with my team?</h3>
            <p>The report arrives by email every Monday, one page, ready to read. There is no portal and nothing to log in to. Forward the email to anyone on your team.</p>
        </div>
        <div class="faq-item">
            <h3>Do you have any certifications or credentials?</h3>
            <p>No. MondayLens holds no certifications. The honest check is the free sample: we write one real report for your business first, so you can judge the work yourself before you pay.</p>
        </div>
        <div class="faq-item">
            <h3>How do you check accuracy, and what if something is wrong?</h3>
            <p>A person reviews every report before it is sent, with AI checks on top. Nothing is fully automated. The free sample lets you judge accuracy yourself. If you spot an error, email us and we correct it.</p>
        </div>
        <div class="faq-item">
            <h3>Do you have testimonials or case studies?</h3>
            <p>Not yet. MondayLens is new and has no public testimonials or case studies. The free sample report is the way to judge it: one real report for your business, before you pay anything.</p>
        </div>
        <div class="faq-item">
            <h3>Is there a service guarantee?</h3>
            <p>No formal guarantee. There is no contract, you can cancel anytime, and your first real report is free. If the sample does not help you, do not buy.</p>
        </div>
        <div class="faq-item">
            <h3>Are there annual plans or volume discounts?</h3>
            <p>No annual plans or volume discounts yet. The price is flat, from $200 a month, with no contract. Cancel anytime.</p>
        </div>
        <div class="faq-item">
            <h3>Can I resell MondayLens reports to my clients?</h3>
            <p>Not yet. There is no white-label or reseller program. Agencies can subscribe for their own business like any client. If you run an agency, email us and we will talk about it.</p>
        </div>
    </section>

    <section class="section">
        <div class="callout">
            <h2 style="margin-top: 0;">Still have a question?</h2>
            <p>Email us and we will answer it directly.</p>
            <div class="cta-row">
                <a class="btn" href="mailto:{{ 'hello@mondaylens.cv' }}">Email MondayLens</a>
            </div>
        </div>
    </section>
</div>
@endsection
