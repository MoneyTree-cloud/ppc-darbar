<?php

declare(strict_types=1);
/* Configure verified values here before launch. */
$config = [
    'brand' => 'SVG ARWANA',
    'url' => 'https://svgarwana.com/',
    'indexable' => true,
];
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
session_set_cookie_params(['httponly' => true, 'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'), 'samesite' => 'Lax']);
session_start();
function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
// Enquiries are handled by process-form.php via the shared CRM lead handler.
// AJAX submits get JSON back; non-JS submits are flashed here through the session.
$success = $_SESSION['form_success'] ?? false;
$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_success'], $_SESSION['form_errors']);
?>
<!DOCTYPE html><html lang="en" class="scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SVG ARWANA Yamuna Expressway - Luxury 3 &amp; 4 BHK Apartments</title>
  <meta name="description" content="SVG ARWANA on Yamuna Expressway, an upcoming luxury residential project with 3 &amp; 4 BHK apartments, planned amenities and project details.">
  <meta name="robots" content="<?= $config['indexable'] ? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' : 'noindex, follow' ?>">
  <link rel="canonical" href="https://svgarwana.com/">
  <link rel="icon" href="assets/svg-logo.png" type="image/png">
  <link rel="preload" as="image" href="assets/hero.webp">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="SVG ARWANA">
  <meta property="og:url" content="https://svgarwana.com/">
  <meta property="og:title" content="SVG ARWANA Yamuna Expressway - Luxury 3 &amp; 4 BHK Apartments">
  <meta property="og:description" content="SVG ARWANA, an upcoming luxury residential project on Yamuna Expressway with proposed 3 &amp; 4 BHK apartments and premium lifestyle amenities.">
  <meta property="og:locale" content="en_IN">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="SVG ARWANA Yamuna Expressway - Luxury 3 &amp; 4 BHK Apartments">
  <meta name="twitter:description" content="SVG ARWANA on Yamuna Expressway. Explore proposed 3 &amp; 4 BHK apartments, lifestyle amenities and project information.">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "WebSite",
        "@id": "https://svgarwana.com/#website",
        "url": "https://svgarwana.com/",
        "name": "SVG ARWANA",
        "alternateName": "SVG ARWANA Yamuna Expressway",
        "inLanguage": "en-IN"
      },
      {
        "@type": "WebPage",
        "@id": "https://svgarwana.com/#webpage",
        "url": "https://svgarwana.com/",
        "name": "SVG ARWANA Yamuna Expressway - Luxury 3 & 4 BHK Apartments",
        "description": "SVG ARWANA is an upcoming luxury residential project on Yamuna Expressway with proposed 3 and 4 BHK apartments and premium lifestyle amenities.",
        "inLanguage": "en-IN",
        "isPartOf": {
          "@id": "https://svgarwana.com/#website"
        },
        "about": {
          "@id": "https://svgarwana.com/#project"
        },
        "mainEntity": {
          "@id": "https://svgarwana.com/#project"
        }
      },
      {
        "@type": "ApartmentComplex",
        "@id": "https://svgarwana.com/#project",
        "name": "SVG ARWANA",
        "alternateName": "SVG ARWANA Yamuna Expressway",
        "url": "https://svgarwana.com/",
        "description": "An upcoming luxury residential development featuring proposed 3 and 4 BHK apartments, landscaped greens, clubhouse, swimming pool and lifestyle amenities on Yamuna Expressway. RERA registration is under process.",
        "mainEntityOfPage": {
          "@id": "https://svgarwana.com/#webpage"
        },
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "Yamuna Expressway",
          "addressRegion": "Uttar Pradesh",
          "addressCountry": "IN"
        },
        "containedInPlace": {
          "@id": "https://svgarwana.com/#location"
        },
        "includesAccommodation": [
          {
            "@id": "https://svgarwana.com/#3bhk"
          },
          {
            "@id": "https://svgarwana.com/#4bhk"
          }
        ],
        "amenityFeature": [
          {
            "@type": "LocationFeatureSpecification",
            "name": "Proposed Grand Clubhouse",
            "value": true
          },
          {
            "@type": "LocationFeatureSpecification",
            "name": "Proposed Swimming Pool and Deck",
            "value": true
          },
          {
            "@type": "LocationFeatureSpecification",
            "name": "Proposed Landscaped Greens",
            "value": true
          },
          {
            "@type": "LocationFeatureSpecification",
            "name": "Proposed Fitness and Yoga Studio",
            "value": true
          },
          {
            "@type": "LocationFeatureSpecification",
            "name": "Proposed Kids Play and Sports Area",
            "value": true
          },
          {
            "@type": "LocationFeatureSpecification",
            "name": "Proposed Multi-Tier Security",
            "value": true
          },
          {
            "@type": "LocationFeatureSpecification",
            "name": "Proposed Covered Parking",
            "value": true
          }
        ]
      },
      {
        "@type": "Apartment",
        "@id": "https://svgarwana.com/#3bhk",
        "name": "SVG ARWANA 3 BHK Apartments",
        "description": "Proposed 3 BHK luxury apartments at SVG ARWANA on Yamuna Expressway.",
        "numberOfBedrooms": 3,
        "containedInPlace": {
          "@id": "https://svgarwana.com/#project"
        }
      },
      {
        "@type": "Apartment",
        "@id": "https://svgarwana.com/#4bhk",
        "name": "SVG ARWANA 4 BHK Apartments",
        "description": "Proposed 4 BHK luxury apartments at SVG ARWANA on Yamuna Expressway.",
        "numberOfBedrooms": 4,
        "containedInPlace": {
          "@id": "https://svgarwana.com/#project"
        }
      },
      {
        "@type": "Place",
        "@id": "https://svgarwana.com/#location",
        "name": "Yamuna Expressway",
        "address": {
          "@type": "PostalAddress",
          "addressRegion": "Uttar Pradesh",
          "addressCountry": "IN"
        }
      }
    ]
  }
  </script>

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "@id": "https://svgarwana.com/#faq",
    "url": "https://svgarwana.com/",
    "mainEntity": [
      {
        "@type": "Question",
        "name": "What is SVG ARWANA?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "SVG ARWANA is an upcoming luxury residential project on Yamuna Expressway featuring proposed 3 and 4 BHK apartments."
        }
      },
      {
        "@type": "Question",
        "name": "Where is SVG ARWANA located?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "SVG ARWANA is located along Yamuna Expressway in Uttar Pradesh, India."
        }
      },
      {
        "@type": "Question",
        "name": "What apartment configurations are planned at SVG ARWANA?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "SVG ARWANA is planned to feature 3 BHK and 4 BHK luxury residential apartments."
        }
      },
      {
        "@type": "Question",
        "name": "What amenities are planned at SVG ARWANA?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Proposed amenities include a grand clubhouse, swimming pool, landscaped greens, fitness and yoga studio, children's play areas, covered parking and multi-tier security."
        }
      },
      {
        "@type": "Question",
        "name": "Is SVG ARWANA RERA registered?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "According to the current project information, RERA registration is under process."
        }
      },
      {
        "@type": "Question",
        "name": "What is the price of apartments at SVG ARWANA?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Official apartment pricing has not yet been disclosed on this website."
        }
      },
      {
        "@type": "Question",
        "name": "What is the possession date of SVG ARWANA?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "The official possession date has not yet been disclosed on this website."
        }
      }
    ]
  }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Abyssinica+SIL&amp;family=Commissioner:wght@400;500;600;700&amp;family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] {
      display: none !important;
    }
    @keyframes marquee-scroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .animate-marquee {
      display: flex;
      width: max-content;
      animation: marquee-scroll 28s linear infinite;
    }
    .animate-marquee:hover {
      animation-play-state: paused;
    }
    @media (prefers-reduced-motion: reduce) {
      .animate-marquee {
        animation: none;
      }
      .faq-collapse {
        transition: none !important;
      }
    }
    .faq-collapse {
      display: grid;
      grid-template-rows: 0fr;
      opacity: 0;
      transition: grid-template-rows 280ms cubic-bezier(0.2, 0, 0, 1), opacity 220ms ease-out;
    }
    .faq-item.is-open .faq-collapse {
      grid-template-rows: 1fr;
      opacity: 1;
    }
    .faq-collapse-inner {
      overflow: hidden;
    }
    .faq-item.is-open {
      border-color: rgba(200, 30, 35, 0.45);
      box-shadow: 0 10px 25px -5px rgba(26, 26, 26, 0.08), 0 4px 10px -4px rgba(26, 26, 26, 0.04);
    }
    .faq-item.is-open .faq-icon {
      transform: rotate(180deg);
      color: #C81E23;
    }
  </style>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-surface text-on-surface font-body antialiased selection:bg-champagne selection:text-on-champagne">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Floating Rounded-Bottom Header -->
    <div class="sticky top-0 z-50 w-full px-gutter-md lg:px-gutter-xl pointer-events-none">
      <header class="pointer-events-auto max-w-7xl mx-auto bg-surface/95 text-on-surface rounded-b-xl border-x border-b border-outline-variant shadow-md hover:shadow-lg transition-shadow duration-state-change px-gutter-lg py-3.5 flex items-center justify-between gap-gutter-md">
        <a href="#top" class="flex items-center shrink-0 group focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary rounded-sm h-11 w-24 overflow-hidden">
          <img src="assets/svg-logo.png" alt="SVG Realty — On Time, Every Time" class="w-full h-full object-contain scale-[1.85] transition-opacity duration-state-change group-hover:opacity-85">
        </a>

        <nav aria-label="Primary navigation" class="hidden lg:flex items-center gap-gutter-lg">
          <a href="#overview" class="font-label text-label-sm uppercase tracking-wider text-on-surface hover:text-brand-red underline-offset-8 hover:underline transition-colors duration-state-change">Overview</a>
          <a href="#residences" class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant hover:text-on-surface underline-offset-8 hover:underline transition-colors duration-state-change">Residences</a>
          <a href="#media" class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant hover:text-on-surface underline-offset-8 hover:underline transition-colors duration-state-change">Plans &amp; Media</a>
          <a href="#amenities" class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant hover:text-on-surface underline-offset-8 hover:underline transition-colors duration-state-change">Amenities</a>
          <a href="#highlights" class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant hover:text-on-surface underline-offset-8 hover:underline transition-colors duration-state-change">Highlights</a>
          <a href="#enquiry" class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant hover:text-on-surface underline-offset-8 hover:underline transition-colors duration-state-change">Contact</a>
        </nav>

        <div class="flex items-center gap-gutter-md shrink-0">
          <a href="tel:9412234688" class="hidden sm:inline-flex items-center gap-gutter-xs font-headline text-body-md text-brand-red underline underline-offset-4 hover:opacity-80 transition-opacity duration-state-change tabular-nums">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">call</span>
            <span>9412234688</span>
          </a>
          <!-- COMPONENT: button-secondary -->
          <button type="button" data-open-enquiry="Get In Touch — SVG ARWANA" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="open-enquiry-btn inline-flex items-center justify-center rounded-full bg-stone-pill text-on-stone-pill px-gutter-lg py-2.5 font-headline text-label-lg shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:bg-surface-container transition-[transform,box-shadow,background-color] duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <span data-design-text-token="label-lg">Get In Touch</span>
          </button>
        </div>
      </header>
    </div>

    <main id="top" class="flex-1">

      <!-- Full-Bleed Hero Section -->
      <section class="relative -mt-20 pt-36 pb-gutter-xl lg:pb-section min-h-[720px] flex flex-col justify-end overflow-hidden bg-surface-dark text-on-surface-dark">
        <img src="assets/hero.webp" alt="SVG ARWANA luxury residential towers on Yamuna Expressway" class="absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-t from-surface-dark via-surface-dark/75 to-surface-dark/30" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto w-full px-gutter-md lg:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
              <div class="inline-flex items-center gap-gutter-sm self-start rounded-full bg-surface-dark/85 border border-champagne/40 px-gutter-md py-1.5 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-brand-red" aria-hidden="true"></span>
                <span class="font-label text-label-sm uppercase tracking-wider text-champagne">SVG ARWANA · Yamuna Expressway</span>
              </div>

              <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-champagne text-balance">
                SVG ARWANA — Elevated 3 &amp; 4 BHK Living
              </h1>

              <p class="font-body text-body-lg text-on-surface-dark/90 max-w-prose text-pretty">
                An upcoming luxury residential address on Yamuna Expressway — thoughtfully designed 3 &amp; 4 BHK residences surrounded by landscaped podium greens, resort-style clubhouse amenities, and serene skyline views.
              </p>

              <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
                <!-- COMPONENT: button-with-icon -->
                <button type="button" data-open-enquiry="Book a Site Visit — SVG ARWANA" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="open-enquiry-btn inline-flex items-center justify-center gap-gutter-sm rounded-full bg-brand-red text-on-brand-red px-gutter-lg py-3.5 font-body text-label-lg shadow-lg hover:shadow-xl hover:-translate-y-0.5 hover:opacity-95 transition-[transform,box-shadow,opacity] duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-red">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
                  <span data-design-text-token="label-lg">Book a Site Visit</span>
                </button>

                <!-- COMPONENT: button-primary -->
                <button type="button" data-open-enquiry="Request 3 &amp; 4 BHK Floor Plans" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="open-enquiry-btn inline-flex items-center justify-center rounded-full bg-surface text-on-surface px-gutter-lg py-3.5 font-body text-label-lg shadow-lg hover:shadow-xl hover:-translate-y-0.5 hover:bg-surface-container transition-[transform,box-shadow,background-color] duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-surface">
                  <span data-design-text-token="label-lg">Request Floor Plans</span>
                </button>
              </div>
            </div>

            <!-- Hero Priority Access Callout -->
            <div class="lg:col-span-4 hidden lg:flex flex-col gap-gutter-sm rounded-lg bg-surface-dark/85 border border-champagne/30 p-gutter-lg shadow-xl">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-sm uppercase tracking-wider text-champagne">Priority Access</span>
                <span class="material-symbols-outlined text-champagne text-[20px]" aria-hidden="true">arrow_outward</span>
              </div>
              <p class="font-headline text-headline-md text-on-surface-dark leading-snug">
                Pre-Launch Expressions Open for 3 &amp; 4 BHK
              </p>
              <p class="font-body text-body-md text-on-surface-dark/75">
                Register to receive official SVG ARWANA floor plates, pre-launch updates, and priority site tour slots.
              </p>
              <button type="button" data-open-enquiry="Request Brochure — SVG ARWANA" class="open-enquiry-btn inline-flex items-center gap-gutter-xs font-label text-label-lg text-champagne hover:underline underline-offset-4 pt-gutter-xs self-start">
                <span>Request Brochure</span>
                <span aria-hidden="true">→</span>
              </button>
            </div>
          </div>

          <!-- Key Project Quick-Fact Strip -->
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md rounded-lg bg-surface-dark/90 border border-champagne/25 shadow-2xl p-gutter-lg">
            <div class="flex items-start gap-gutter-sm rounded-sm p-gutter-xs hover:bg-surface-dark transition-colors duration-state-change">
              <span class="material-symbols-outlined text-champagne text-[20px] mt-0.5 shrink-0" aria-hidden="true">apartment</span>
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm uppercase text-champagne/80">Project Name</span>
                <span class="font-title text-title-md text-on-surface-dark">SVG ARWANA</span>
              </div>
            </div>
            <div class="flex items-start gap-gutter-sm rounded-sm p-gutter-xs hover:bg-surface-dark transition-colors duration-state-change">
              <span class="material-symbols-outlined text-champagne text-[20px] mt-0.5 shrink-0" aria-hidden="true">bed</span>
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm uppercase text-champagne/80">Residences</span>
                <span class="font-title text-title-md text-on-surface-dark">3 &amp; 4 BHK Homes</span>
              </div>
            </div>
            <div class="flex items-start gap-gutter-sm rounded-sm p-gutter-xs hover:bg-surface-dark transition-colors duration-state-change">
              <span class="material-symbols-outlined text-champagne text-[20px] mt-0.5 shrink-0" aria-hidden="true">location_on</span>
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm uppercase text-champagne/80">Location</span>
                <span class="font-title text-title-md text-on-surface-dark">Yamuna Expressway</span>
              </div>
            </div>
            <div class="flex items-start gap-gutter-sm rounded-sm p-gutter-xs hover:bg-surface-dark transition-colors duration-state-change">
              <span class="material-symbols-outlined text-champagne text-[20px] mt-0.5 shrink-0" aria-hidden="true">verified</span>
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm uppercase text-champagne/80">RERA Status</span>
                <span class="font-title text-title-md text-on-surface-dark">Under Process</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Signature Animated Marquee Divider -->
      <div class="border-y border-outline-variant bg-surface-container-low py-3.5 overflow-hidden">
        
      </div>

      <!-- Project Overview & Investment Highlights -->
      <section id="overview" class="py-section bg-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm uppercase tracking-widest text-brand-red">The Residence</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-display-md text-on-surface text-balance">
                Thoughtful Family Living Along Yamuna Expressway
              </h2>
            </div>

            <p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">
              SVG ARWANA brings together spacious 3 &amp; 4 BHK apartments, open landscaped greens, and curated lifestyle amenities — crafted for families seeking tranquility, natural light, and rapid expressway connectivity.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm">
              <div class="flex items-start gap-gutter-md p-gutter-md rounded-lg bg-surface-container-low border border-outline-variant shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change">
                <span class="material-symbols-outlined text-brand-red text-[22px] shrink-0 mt-0.5" aria-hidden="true">king_bed</span>
                <div class="flex flex-col gap-gutter-xs">
                  <h3 class="font-title text-title-md text-on-surface">Spacious 3 &amp; 4 BHK</h3>
                  <p class="font-body text-body-md text-on-surface-variant">Well-proportioned layouts with wide balconies and abundant daylight.</p>
                </div>
              </div>

              <div class="flex items-start gap-gutter-md p-gutter-md rounded-lg bg-surface-container-low border border-outline-variant shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change">
                <span class="material-symbols-outlined text-brand-red text-[22px] shrink-0 mt-0.5" aria-hidden="true">alt_route</span>
                <div class="flex flex-col gap-gutter-xs">
                  <h3 class="font-title text-title-md text-on-surface">Yamuna Expressway</h3>
                  <p class="font-body text-body-md text-on-surface-variant">Direct corridor connectivity to emerging civic, education, and aviation hubs.</p>
                </div>
              </div>

              <div class="flex items-start gap-gutter-md p-gutter-md rounded-lg bg-surface-container-low border border-outline-variant shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change">
                <span class="material-symbols-outlined text-brand-red text-[22px] shrink-0 mt-0.5" aria-hidden="true">park</span>
                <div class="flex flex-col gap-gutter-xs">
                  <h3 class="font-title text-title-md text-on-surface">Resort-Style Amenities</h3>
                  <p class="font-body text-body-md text-on-surface-variant">Clubhouse, infinity pool, landscaped gardens, and wellness zones.</p>
                </div>
              </div>

              <div class="flex items-start gap-gutter-md p-gutter-md rounded-lg bg-surface-container-low border border-outline-variant shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change">
                <span class="material-symbols-outlined text-brand-red text-[22px] shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                <div class="flex flex-col gap-gutter-xs">
                  <h3 class="font-title text-title-md text-on-surface">On Time, Every Time</h3>
                  <p class="font-body text-body-md text-on-surface-variant">Transparent builder milestones with RERA registration currently in process.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Architectural Fact Sheet Card -->
          <aside class="lg:col-span-5 rounded-lg border border-outline-variant bg-surface-container-low shadow-md hover:shadow-lg transition-shadow duration-surface-enter p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex items-center justify-between border-b border-outline-variant pb-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Project Fact Sheet</span>
                <h3 class="font-headline text-headline-md text-on-surface">SVG ARWANA</h3>
              </div>
              <span class="rounded-full bg-surface px-3 py-1 border border-outline-variant font-mono text-mono-sm text-brand-red shadow-sm">PRE-LAUNCH</span>
            </div>

            <dl class="flex flex-col divide-y divide-outline-variant">
              <div class="py-3 px-2 -mx-2 rounded-sm hover:bg-surface transition-colors duration-state-change flex items-center justify-between gap-gutter-md">
                <dt class="font-body text-body-md text-on-surface-variant">Project Type</dt>
                <dd class="font-title text-title-md text-on-surface text-right">Luxury Residential</dd>
              </div>
              <div class="py-3 px-2 -mx-2 rounded-sm hover:bg-surface transition-colors duration-state-change flex items-center justify-between gap-gutter-md">
                <dt class="font-body text-body-md text-on-surface-variant">Location</dt>
                <dd class="font-title text-title-md text-on-surface text-right">Yamuna Expressway</dd>
              </div>
              <div class="py-3 px-2 -mx-2 rounded-sm hover:bg-surface transition-colors duration-state-change flex items-center justify-between gap-gutter-md">
                <dt class="font-body text-body-md text-on-surface-variant">Configurations</dt>
                <dd class="font-title text-title-md text-on-surface text-right">3 &amp; 4 BHK Apartments</dd>
              </div>
              <div class="py-3 px-2 -mx-2 rounded-sm hover:bg-surface transition-colors duration-state-change flex items-center justify-between gap-gutter-md">
                <dt class="font-body text-body-md text-on-surface-variant">Unit Sizes</dt>
                <dd class="font-title text-title-md text-on-surface text-right">Releasing Soon</dd>
              </div>
              <div class="py-3 px-2 -mx-2 rounded-sm hover:bg-surface transition-colors duration-state-change flex items-center justify-between gap-gutter-md">
                <dt class="font-body text-body-md text-on-surface-variant">RERA Status</dt>
                <dd class="font-mono text-mono-sm text-on-surface text-right">Under Process</dd>
              </div>
            </dl>

            <!-- COMPONENT: button-primary -->
            <button type="button" data-open-enquiry="Request Pre-Launch Brochure — SVG ARWANA" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="open-enquiry-btn inline-flex items-center justify-center rounded-full bg-primary text-on-primary px-gutter-lg py-3 font-body text-label-lg shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:opacity-95 transition-[transform,box-shadow,opacity] duration-state-change w-full">
              <span data-design-text-token="label-lg">Request Pre-Launch Brochure</span>
            </button>
          </aside>
        </div>
      </section>

      <!-- Residences & Configurations -->
      <section id="residences" class="py-section bg-surface-container-low border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs max-w-2xl">
              <span class="font-label text-label-sm uppercase tracking-widest text-brand-red">Residences &amp; Lifestyle</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-display-md text-on-surface text-balance">
                Crafted 3 &amp; 4 BHK Homes
              </h2>
            </div>
            <p class="font-body text-body-md text-on-surface-variant max-w-md">
              Generous living rooms, private balconies, and resort-grade community spaces tailored for modern family living.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            <!-- COMPONENT: card-elevated -->
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="group h-full flex flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface text-on-surface shadow-sm hover:shadow-xl hover:-translate-y-1 transition-[transform,box-shadow] duration-surface-enter">
              <div class="aspect-[4/3] w-full overflow-hidden bg-surface-container">
                <img src="assets/3-BHK.webp" alt="SVG ARWANA 3 BHK Luxury Residence Living Room" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
              </div>
              <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                  <header class="flex flex-col gap-gutter-xs">
                    <p data-design-text-token="label-sm" class="font-label text-label-sm uppercase text-brand-red">Residence Collection</p>
                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">3 BHK Luxury Residences</h3>
                  </header>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                    Expansive living and dining zones with cross-ventilated bedrooms, modular kitchen, and wide sit-out balconies.
                  </p>
                </div>
                <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between">
                  <span class="font-mono text-mono-sm text-on-surface-variant">3 BHK · Pre-Launch</span>
                  <button type="button" data-open-enquiry="Enquire for 3 BHK — SVG ARWANA" data-space-select="3 BHK Luxury Residence" class="open-enquiry-btn inline-flex items-center gap-1 font-label text-label-lg text-on-surface hover:text-brand-red transition-colors duration-state-change">
                    <span>Enquire</span>
                    <span class="inline-block group-hover:translate-x-1 transition-transform duration-state-change" aria-hidden="true">→</span>
                  </button>
                </div>
              </div>
            </article>

            <!-- COMPONENT: card-elevated -->
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="group h-full flex flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface text-on-surface shadow-sm hover:shadow-xl hover:-translate-y-1 transition-[transform,box-shadow] duration-surface-enter">
              <div class="aspect-[4/3] w-full overflow-hidden bg-surface-container">
                <img src="assets/4-BHK.webp" alt="SVG ARWANA 4 BHK Grand Master Suite" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
              </div>
              <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                  <header class="flex flex-col gap-gutter-xs">
                    <p data-design-text-token="label-sm" class="font-label text-label-sm uppercase text-brand-red">Signature Collection</p>
                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">4 BHK Grand Residences</h3>
                  </header>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                    Corner-facing residences featuring a private master suite, family lounge, and panoramic views of landscaped greens.
                  </p>
                </div>
                <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between">
                  <span class="font-mono text-mono-sm text-on-surface-variant">4 BHK · Pre-Launch</span>
                  <button type="button" data-open-enquiry="Enquire for 4 BHK — SVG ARWANA" data-space-select="4 BHK Grand Residence" class="open-enquiry-btn inline-flex items-center gap-1 font-label text-label-lg text-on-surface hover:text-brand-red transition-colors duration-state-change">
                    <span>Enquire</span>
                    <span class="inline-block group-hover:translate-x-1 transition-transform duration-state-change" aria-hidden="true">→</span>
                  </button>
                </div>
              </div>
            </article>

            <!-- COMPONENT: card-elevated -->
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="group h-full flex flex-col overflow-hidden rounded-lg border border-outline-variant bg-surface text-on-surface shadow-sm hover:shadow-xl hover:-translate-y-1 transition-[transform,box-shadow] duration-surface-enter">
              <div class="aspect-[4/3] w-full overflow-hidden bg-surface-container">
                <img src="assets/club-house.webp" alt="SVG ARWANA Clubhouse and Infinity Pool" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
              </div>
              <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                  <header class="flex flex-col gap-gutter-xs">
                    <p data-design-text-token="label-sm" class="font-label text-label-sm uppercase text-brand-red">Resident Privilege</p>
                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-on-surface">Clubhouse &amp; Sky Deck</h3>
                  </header>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-on-surface-variant">
                    Resort-inspired swimming pool, indoor wellness lounge, fitness studio, and curated social spaces for residents.
                  </p>
                </div>
                <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between">
                  <span class="font-mono text-mono-sm text-on-surface-variant">3 &amp; 4 BHK Exclusive</span>
                  <button type="button" data-open-enquiry="Request Amenities &amp; Pricing — SVG ARWANA" data-space-select="3 &amp; 4 BHK Brochure &amp; Pricing" class="open-enquiry-btn inline-flex items-center gap-1 font-label text-label-lg text-on-surface hover:text-brand-red transition-colors duration-state-change">
                    <span>Enquire</span>
                    <span class="inline-block group-hover:translate-x-1 transition-transform duration-state-change" aria-hidden="true">→</span>
                  </button>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- Interactive Floor Plans & Media Gallery -->
      <section id="media" class="py-section bg-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-xs max-w-2xl">
            <span class="font-label text-label-sm uppercase tracking-widest text-brand-red">Visuals &amp; Architecture</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-display-md text-on-surface text-balance">
              Floor Plans &amp; Media Gallery
            </h2>
          </div>

          <!-- COMPONENT: tabs-horizontal -->
          <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="flex flex-col gap-gutter-lg">
            <div role="tablist" aria-label="Project media and plans" class="inline-flex flex-wrap items-center gap-gutter-sm rounded-full bg-surface-container p-gutter-xs self-start">
              <button role="tab" id="tab-photos" aria-selected="true" aria-controls="panel-photos" tabindex="0" data-tab-target="panel-photos" class="tab-btn rounded-full bg-primary text-on-primary px-gutter-lg py-2.5 font-body text-label-lg transition-colors duration-state-change">
                <span data-design-text-token="label-lg">Architectural Photos</span>
              </button>
              <button role="tab" id="tab-plans" aria-selected="false" aria-controls="panel-plans" tabindex="-1" data-tab-target="panel-plans" class="tab-btn rounded-full bg-transparent text-on-surface-variant px-gutter-lg py-2.5 font-body text-label-lg transition-colors duration-state-change hover:text-on-surface">
                <span data-design-text-token="label-lg">Floor Plans</span>
              </button>
              <button role="tab" id="tab-specs" aria-selected="false" aria-controls="panel-specs" tabindex="-1" data-tab-target="panel-specs" class="tab-btn rounded-full bg-transparent text-on-surface-variant px-gutter-lg py-2.5 font-body text-label-lg transition-colors duration-state-change hover:text-on-surface">
                <span data-design-text-token="label-lg">Lifestyle Zones</span>
              </button>
            </div>

            <!-- Panel 1: Photos -->
            <div role="tabpanel" id="panel-photos" aria-labelledby="tab-photos" tabindex="0" class="tab-panel flex flex-col gap-gutter-lg">
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <div class="lg:col-span-8 relative aspect-[16/10] rounded-lg overflow-hidden border border-outline-variant bg-surface-container shadow-lg group">
                  <img id="gallery-main-img" src="assets/hero.webp" alt="SVG ARWANA Residential Towers Dusk View" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-500 ease-out">
                  <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-surface-dark/90 via-surface-dark/50 to-transparent p-gutter-lg flex items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                      <span id="gallery-caption-title" class="font-headline text-headline-md text-champagne">SVG ARWANA Towers</span>
                      <span id="gallery-caption-sub" class="font-body text-body-md text-on-surface-dark/85">Luxury Residential Elevation · Yamuna Expressway</span>
                    </div>
                    <span class="rounded-full bg-surface-dark/80 border border-champagne/30 px-3 py-1 font-mono text-mono-sm text-champagne">HD RENDER</span>
                  </div>
                </div>
                <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-gutter-md">
                  <button type="button" data-gallery-src="../../images/arwana_hero_towers.jpg" data-gallery-alt="SVG ARWANA Residential Towers Dusk View" data-gallery-title="SVG ARWANA Towers" data-gallery-sub="Luxury Residential Elevation · Yamuna Expressway" class="gallery-thumb flex items-center gap-gutter-md p-gutter-sm rounded-lg border-2 border-primary bg-surface-container-low shadow-sm hover:shadow-md hover:-translate-y-0.5 text-left transition-[transform,box-shadow,border-color,background-color] duration-state-change">
                    <img src="assets/hero.webp" alt="Exterior thumbnail" class="w-20 h-16 object-cover rounded-sm shrink-0">
                    <div class="flex flex-col">
                      <span class="font-title text-title-md text-on-surface">SVG ARWANA Towers</span>
                      <span class="font-body text-body-md text-on-surface-variant">Exterior Elevation</span>
                    </div>
                  </button>
                  <button type="button" data-gallery-src="../../images/arwana_living_3bhk.jpg" data-gallery-alt="3 BHK Living and Dining Room" data-gallery-title="3 BHK Living &amp; Dining" data-gallery-sub="Spacious Natural-Lit Living &amp; Balcony" class="gallery-thumb flex items-center gap-gutter-md p-gutter-sm rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:bg-surface-container-low text-left transition-[transform,box-shadow,border-color,background-color] duration-state-change">
                    <img src="assets/3-BHK.webp" alt="3 BHK Living thumbnail" class="w-20 h-16 object-cover rounded-sm shrink-0">
                    <div class="flex flex-col">
                      <span class="font-title text-title-md text-on-surface">3 BHK Living</span>
                      <span class="font-body text-body-md text-on-surface-variant">Spacious Interiors</span>
                    </div>
                  </button>
                  <button type="button" data-gallery-src="../../images/arwana_bedroom_4bhk.jpg" data-gallery-alt="4 BHK Master Suite" data-gallery-title="4 BHK Master Suite" data-gallery-sub="Corner Residence with Private Balcony" class="gallery-thumb flex items-center gap-gutter-md p-gutter-sm rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:bg-surface-container-low text-left transition-[transform,box-shadow,border-color,background-color] duration-state-change">
                    <img src="assets/4-BHK.webp" alt="4 BHK Suite thumbnail" class="w-20 h-16 object-cover rounded-sm shrink-0">
                    <div class="flex flex-col">
                      <span class="font-title text-title-md text-on-surface">4 BHK Suite</span>
                      <span class="font-body text-body-md text-on-surface-variant">Master Bedroom</span>
                    </div>
                  </button>
                  <button type="button" data-gallery-src="../../images/arwana_clubhouse_pool.jpg" data-gallery-alt="Clubhouse and Infinity Pool" data-gallery-title="Clubhouse &amp; Pool" data-gallery-sub="Resort-Style Leisure &amp; Landscaped Deck" class="gallery-thumb flex items-center gap-gutter-md p-gutter-sm rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:bg-surface-container-low text-left transition-[transform,box-shadow,border-color,background-color] duration-state-change">
                    <img src="assets/club-house.webp" alt="Clubhouse pool thumbnail" class="w-20 h-16 object-cover rounded-sm shrink-0">
                    <div class="flex flex-col">
                      <span class="font-title text-title-md text-on-surface">Clubhouse &amp; Pool</span>
                      <span class="font-body text-body-md text-on-surface-variant">Leisure Deck</span>
                    </div>
                  </button>
                </div>
              </div>
            </div>

            <!-- Panel 2: Floor Plans -->
            <div role="tabpanel" id="panel-plans" aria-labelledby="tab-plans" tabindex="0" hidden class="tab-panel">
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center rounded-lg border border-outline-variant bg-surface-container-low shadow-md p-gutter-lg lg:p-gutter-xl">
                <div class="lg:col-span-7 relative aspect-[4/3] rounded-lg overflow-hidden border border-outline-variant bg-surface shadow-sm group">
                  <img src="assets/floor.webp" alt="Locked 3 and 4 BHK apartment floor plan preview" class="w-full h-full object-cover blur-md scale-105">
                  <button type="button" data-open-enquiry="Unlock 3 &amp; 4 BHK Floor Plans — SVG ARWANA" class="open-enquiry-btn absolute inset-0 bg-surface-dark/55 hover:bg-surface-dark/65 transition-colors duration-state-change flex flex-col items-center justify-center gap-gutter-sm p-gutter-lg text-center cursor-pointer">
                    <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-surface text-on-surface shadow-lg group-hover:scale-105 transition-transform duration-state-change">
                      <span class="material-symbols-outlined text-[28px]" aria-hidden="true">lock</span>
                    </span>
                    <span class="font-headline text-headline-md text-on-surface-dark">Floor Plans Locked</span>
                    <span class="font-body text-body-md text-on-surface-dark/85 max-w-xs">Register your details to unlock complete 3 &amp; 4 BHK floor plans.</span>
                    <span class="inline-flex items-center gap-gutter-xs rounded-full bg-brand-red text-on-brand-red px-gutter-lg py-2.5 font-body text-label-lg shadow-md mt-gutter-xs">
                      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">lock_open</span>
                      <span>Unlock Floor Plans</span>
                    </span>
                  </button>
                </div>
                <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                  <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase text-brand-red">Typical Floor Plate</span>
                    <h3 class="font-headline text-headline-md text-on-surface">Thoughtfully Planned 3 &amp; 4 BHK Layouts</h3>
                    <p class="font-body text-body-md text-on-surface-variant">
                      Designed for cross-ventilation, zero wasted corridor space, and wide wrap-around balconies overlooking central greens.
                    </p>
                  </div>
                  <div class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between p-gutter-md rounded-DEFAULT bg-surface border border-outline-variant shadow-sm hover:shadow-md hover:border-brand-red/40 transition-[box-shadow,border-color] duration-state-change">
                      <span class="font-title text-title-md text-on-surface">3 BHK Residence</span>
                      <span class="font-mono text-mono-sm text-on-surface-variant">Flexible Sizing</span>
                    </div>
                    <div class="flex items-center justify-between p-gutter-md rounded-DEFAULT bg-surface border border-outline-variant shadow-sm hover:shadow-md hover:border-brand-red/40 transition-[box-shadow,border-color] duration-state-change">
                      <span class="font-title text-title-md text-on-surface">4 BHK Residence</span>
                      <span class="font-mono text-mono-sm text-on-surface-variant">Corner Layout</span>
                    </div>
                    <div class="flex items-center justify-between p-gutter-md rounded-DEFAULT bg-surface border border-outline-variant shadow-sm hover:shadow-md hover:border-brand-red/40 transition-[box-shadow,border-color] duration-state-change">
                      <span class="font-title text-title-md text-on-surface">Balcony &amp; Utility Decks</span>
                      <span class="font-mono text-mono-sm text-on-surface-variant">Sunlit Open Views</span>
                    </div>
                  </div>
                  <button type="button" data-open-enquiry="Request Complete Floor Plans — SVG ARWANA" class="open-enquiry-btn inline-flex items-center justify-center rounded-full bg-primary text-on-primary px-gutter-lg py-3 font-body text-label-lg shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:opacity-95 transition-[transform,box-shadow,opacity] duration-state-change self-start">
                    Request Complete Floor Plans
                  </button>
                </div>
              </div>
            </div>

            <!-- Panel 3: Lifestyle Zones -->
            <div role="tabpanel" id="panel-specs" aria-labelledby="tab-specs" tabindex="0" hidden class="tab-panel">
              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
                <div class="rounded-lg border border-outline-variant bg-surface-container-low p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 transition-[transform,box-shadow] duration-state-change flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-sm text-brand-red">ARRIVAL &amp; PODIUM</span>
                  <h3 class="font-title text-title-lg text-on-surface">Landscaped Greens</h3>
                  <p class="font-body text-body-md text-on-surface-variant">Vehicle-free central lawns, shaded walkways, and grand arrival courts.</p>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface-container-low p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 transition-[transform,box-shadow] duration-state-change flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-sm text-brand-red">RESIDENTIAL TOWERS</span>
                  <h3 class="font-title text-title-lg text-on-surface">3 &amp; 4 BHK Homes</h3>
                  <p class="font-body text-body-md text-on-surface-variant">High-speed elevators, grand lobbies, and sunlit family residences.</p>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface-container-low p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 transition-[transform,box-shadow] duration-state-change flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-sm text-brand-red">CLUBHOUSE LEVEL</span>
                  <h3 class="font-title text-title-lg text-on-surface">Pool &amp; Wellness</h3>
                  <p class="font-body text-body-md text-on-surface-variant">Infinity pool, modern gymnasium, yoga studio, and social lounge.</p>
                </div>
                <div class="rounded-lg border border-outline-variant bg-surface-container-low p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 transition-[transform,box-shadow] duration-state-change flex flex-col gap-gutter-xs">
                  <span class="font-mono text-mono-sm text-brand-red">BASEMENT LEVELS</span>
                  <h3 class="font-title text-title-lg text-on-surface">Covered Parking</h3>
                  <p class="font-body text-body-md text-on-surface-variant">Dedicated resident parking bays with EV charging readiness.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Features & Amenities Grid -->
      <section id="amenities" class="py-section bg-surface-container-low border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-xs max-w-2xl">
            <span class="font-label text-label-sm uppercase tracking-widest text-brand-red">Lifestyle Amenities</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-display-md text-on-surface text-balance">
              Curated for Wellness, Leisure &amp; Community
            </h2>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
            <div class="group h-full rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-brand-red text-[24px] group-hover:scale-110 transition-transform duration-state-change" aria-hidden="true">location_on</span>
              <h3 class="font-title text-title-md text-on-surface">Yamuna Expressway</h3>
              <p class="font-body text-body-md text-on-surface-variant text-balance">Direct access to the expressway corridor and emerging civic hubs.</p>
            </div>
            <div class="group h-full rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-brand-red text-[24px] group-hover:scale-110 transition-transform duration-state-change" aria-hidden="true">villa</span>
              <h3 class="font-title text-title-md text-on-surface">Grand Clubhouse</h3>
              <p class="font-body text-body-md text-on-surface-variant">Exclusive resident lounge, multipurpose hall, and indoor games room.</p>
            </div>
            <div class="group h-full rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-brand-red text-[24px] group-hover:scale-110 transition-transform duration-state-change" aria-hidden="true">pool</span>
              <h3 class="font-title text-title-md text-on-surface">Swimming Pool &amp; Deck</h3>
              <p class="font-body text-body-md text-on-surface-variant">Resort-style pool with shaded cabanas and leisure poolside seating.</p>
            </div>
            <div class="group h-full rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-brand-red text-[24px] group-hover:scale-110 transition-transform duration-state-change" aria-hidden="true">park</span>
              <h3 class="font-title text-title-md text-on-surface">Landscaped Greens</h3>
              <p class="font-body text-body-md text-on-surface-variant">Lush central gardens, jogging tracks, and serene walking trails.</p>
            </div>
            <div class="group h-full rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-brand-red text-[24px] group-hover:scale-110 transition-transform duration-state-change" aria-hidden="true">fitness_center</span>
              <h3 class="font-title text-title-md text-on-surface">Fitness &amp; Yoga Studio</h3>
              <p class="font-body text-body-md text-on-surface-variant">Well-equipped gymnasium, meditation zone, and wellness deck.</p>
            </div>
            <div class="group h-full rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-brand-red text-[24px] group-hover:scale-110 transition-transform duration-state-change" aria-hidden="true">sports_tennis</span>
              <h3 class="font-title text-title-md text-on-surface">Kids&#39; Play &amp; Sports</h3>
              <p class="font-body text-body-md text-on-surface-variant">Safe outdoor play courts and dedicated activity zones for families.</p>
            </div>
            <div class="group h-full rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-brand-red text-[24px] group-hover:scale-110 transition-transform duration-state-change" aria-hidden="true">shield</span>
              <h3 class="font-title text-title-md text-on-surface">Multi-Tier Security</h3>
              <p class="font-body text-body-md text-on-surface-variant">24/7 CCTV surveillance, boom barriers, and intercom access control.</p>
            </div>
            <div class="group h-full rounded-lg border border-outline-variant bg-surface p-gutter-lg shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-brand-red text-[24px] group-hover:scale-110 transition-transform duration-state-change" aria-hidden="true">local_parking</span>
              <h3 class="font-title text-title-md text-on-surface">Covered Parking</h3>
              <p class="font-body text-body-md text-on-surface-variant">Organized basement parking with EV-ready charging infrastructure.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Project Architectural Highlights Band (Dark Contrast) -->
      <section id="highlights" class="py-section bg-surface-dark text-on-surface-dark">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-6 flex flex-col gap-gutter-md">
            <span class="font-label text-label-sm uppercase tracking-widest text-champagne">SVG ARWANA</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-display-md text-champagne text-balance">
              Designed for Serene 3 &amp; 4 BHK Living
            </h2>
            <p class="font-body text-body-lg text-on-surface-dark/80 max-w-prose">
              Built around open green vistas, cross-ventilated residences, and a private clubhouse on Yamuna Expressway — delivering timeless comfort with complete builder transparency.
            </p>
          </div>

          <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
            <div class="rounded-lg border border-champagne/25 p-gutter-lg hover:border-champagne hover:-translate-y-1 transition-[transform,border-color] duration-state-change flex flex-col gap-gutter-xs">
              <span class="font-headline text-headline-lg text-champagne">3 &amp; 4 BHK</span>
              <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-dark/80">Luxury Residences</span>
            </div>
            <div class="rounded-lg border border-champagne/25 p-gutter-lg hover:border-champagne hover:-translate-y-1 transition-[transform,border-color] duration-state-change flex flex-col gap-gutter-xs">
              <span class="font-headline text-headline-lg text-champagne">Yamuna Expy</span>
              <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-dark/80">Prime Corridor</span>
            </div>
            <div class="rounded-lg border border-champagne/25 p-gutter-lg hover:border-champagne hover:-translate-y-1 transition-[transform,border-color] duration-state-change flex flex-col gap-gutter-xs">
              <span class="font-headline text-headline-lg text-champagne">In Process</span>
              <span class="font-label text-label-sm uppercase tracking-wider text-on-surface-dark/80">RERA Registration</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Frequently Asked Questions -->
      <section id="faq" class="py-section bg-surface-container-low border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-4 flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm uppercase tracking-widest text-brand-red">Project Information</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-display-md text-on-surface text-balance">
                Frequently Asked Questions
              </h2>
            </div>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">
              Key details about SVG ARWANA on Yamuna Expressway, planned 3 &amp; 4 BHK configurations, amenities, and RERA registration status.
            </p>
            <button type="button" data-open-enquiry="Ask a Question — SVG ARWANA" class="open-enquiry-btn inline-flex items-center justify-center gap-gutter-xs rounded-full bg-primary text-on-primary px-gutter-lg py-3 font-body text-label-lg shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:opacity-95 transition-[transform,box-shadow,opacity] duration-state-change self-start">
              <span>Ask Our Team</span>
              <span aria-hidden="true">→</span>
            </button>
          </div>

          <div class="lg:col-span-8 flex flex-col gap-gutter-sm">
            <div class="faq-item rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change overflow-hidden">
              <button type="button" aria-expanded="false" class="faq-toggle w-full px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left hover:bg-surface-container-low/70 transition-colors duration-state-change">
                <span class="font-title text-title-md text-on-surface">What is SVG ARWANA?</span>
                <span class="faq-icon material-symbols-outlined text-[20px] text-on-surface-variant transition-[transform,color] duration-state-change shrink-0" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-collapse">
                <div class="faq-collapse-inner">
                  <div class="px-gutter-lg pb-gutter-md font-body text-body-md text-on-surface-variant">
                    SVG ARWANA is an upcoming luxury residential project on Yamuna Expressway featuring proposed 3 and 4 BHK apartments.
                  </div>
                </div>
              </div>
            </div>

            <div class="faq-item rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change overflow-hidden">
              <button type="button" aria-expanded="false" class="faq-toggle w-full px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left hover:bg-surface-container-low/70 transition-colors duration-state-change">
                <span class="font-title text-title-md text-on-surface">Where is SVG ARWANA located?</span>
                <span class="faq-icon material-symbols-outlined text-[20px] text-on-surface-variant transition-[transform,color] duration-state-change shrink-0" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-collapse">
                <div class="faq-collapse-inner">
                  <div class="px-gutter-lg pb-gutter-md font-body text-body-md text-on-surface-variant">
                    SVG ARWANA is located along Yamuna Expressway in Uttar Pradesh, India.
                  </div>
                </div>
              </div>
            </div>

            <div class="faq-item rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change overflow-hidden">
              <button type="button" aria-expanded="false" class="faq-toggle w-full px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left hover:bg-surface-container-low/70 transition-colors duration-state-change">
                <span class="font-title text-title-md text-on-surface">What apartment configurations are planned at SVG ARWANA?</span>
                <span class="faq-icon material-symbols-outlined text-[20px] text-on-surface-variant transition-[transform,color] duration-state-change shrink-0" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-collapse">
                <div class="faq-collapse-inner">
                  <div class="px-gutter-lg pb-gutter-md font-body text-body-md text-on-surface-variant">
                    SVG ARWANA is planned to feature 3 BHK and 4 BHK luxury residential apartments.
                  </div>
                </div>
              </div>
            </div>

            <div class="faq-item rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change overflow-hidden">
              <button type="button" aria-expanded="false" class="faq-toggle w-full px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left hover:bg-surface-container-low/70 transition-colors duration-state-change">
                <span class="font-title text-title-md text-on-surface">What amenities are planned at SVG ARWANA?</span>
                <span class="faq-icon material-symbols-outlined text-[20px] text-on-surface-variant transition-[transform,color] duration-state-change shrink-0" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-collapse">
                <div class="faq-collapse-inner">
                  <div class="px-gutter-lg pb-gutter-md font-body text-body-md text-on-surface-variant">
                    Proposed amenities include a grand clubhouse, swimming pool, landscaped greens, fitness and yoga studio, children&#39;s play areas, covered parking and multi-tier security.
                  </div>
                </div>
              </div>
            </div>

            <div class="faq-item rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change overflow-hidden">
              <button type="button" aria-expanded="false" class="faq-toggle w-full px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left hover:bg-surface-container-low/70 transition-colors duration-state-change">
                <span class="font-title text-title-md text-on-surface">Is SVG ARWANA RERA registered?</span>
                <span class="faq-icon material-symbols-outlined text-[20px] text-on-surface-variant transition-[transform,color] duration-state-change shrink-0" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-collapse">
                <div class="faq-collapse-inner">
                  <div class="px-gutter-lg pb-gutter-md font-body text-body-md text-on-surface-variant">
                    According to the current project information, RERA registration is under process.
                  </div>
                </div>
              </div>
            </div>

            <div class="faq-item rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change overflow-hidden">
              <button type="button" aria-expanded="false" class="faq-toggle w-full px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left hover:bg-surface-container-low/70 transition-colors duration-state-change">
                <span class="font-title text-title-md text-on-surface">What is the price of apartments at SVG ARWANA?</span>
                <span class="faq-icon material-symbols-outlined text-[20px] text-on-surface-variant transition-[transform,color] duration-state-change shrink-0" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-collapse">
                <div class="faq-collapse-inner">
                  <div class="px-gutter-lg pb-gutter-md font-body text-body-md text-on-surface-variant">
                    Official apartment pricing has not yet been disclosed on this website.
                  </div>
                </div>
              </div>
            </div>

            <div class="faq-item rounded-lg border border-outline-variant bg-surface shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-brand-red/40 transition-[transform,box-shadow,border-color] duration-state-change overflow-hidden">
              <button type="button" aria-expanded="false" class="faq-toggle w-full px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left hover:bg-surface-container-low/70 transition-colors duration-state-change">
                <span class="font-title text-title-md text-on-surface">What is the possession date of SVG ARWANA?</span>
                <span class="faq-icon material-symbols-outlined text-[20px] text-on-surface-variant transition-[transform,color] duration-state-change shrink-0" aria-hidden="true">expand_more</span>
              </button>
              <div class="faq-collapse">
                <div class="faq-collapse-inner">
                  <div class="px-gutter-lg pb-gutter-md font-body text-body-md text-on-surface-variant">
                    The official possession date has not yet been disclosed on this website.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Quick Enquiry & Site Visit Callback -->
      <section id="enquiry" class="py-section bg-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm uppercase tracking-widest text-brand-red">Quick Enquiry</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-display-md text-on-surface text-balance">
                Enquire for SVG ARWANA
              </h2>
              <p class="font-body text-body-lg text-on-surface-variant text-pretty">
                Register for priority pre-launch updates, 3 &amp; 4 BHK floor plans, and a guided site visit on Yamuna Expressway.
              </p>
            </div>

            <div class="flex flex-col gap-gutter-md pt-gutter-sm border-t border-outline-variant">
              <div class="flex items-center gap-gutter-md">
                <span class="material-symbols-outlined text-brand-red text-[20px]" aria-hidden="true">call</span>
                <div class="flex flex-col">
                  <span class="font-label text-label-sm uppercase text-on-surface-variant">Call Us Directly</span>
                  <a href="tel:9412234688" class="font-title text-title-md text-on-surface hover:text-brand-red transition-colors duration-state-change tabular-nums">9412234688</a>
                </div>
              </div>
              <div class="flex items-center gap-gutter-md">
                <span class="material-symbols-outlined text-brand-red text-[20px]" aria-hidden="true">mail</span>
                <div class="flex flex-col">
                  <span class="font-label text-label-sm uppercase text-on-surface-variant">Official Brochure</span>
                  <span class="font-title text-title-md text-on-surface">Shared Upon Registration</span>
                </div>
              </div>
              <div class="flex items-center gap-gutter-md">
                <span class="material-symbols-outlined text-brand-red text-[20px]" aria-hidden="true">apartment</span>
                <div class="flex flex-col">
                  <span class="font-label text-label-sm uppercase text-on-surface-variant">Project Location</span>
                  <span class="font-title text-title-md text-on-surface">Yamuna Expressway</span>
                </div>
              </div>
            </div>
          </div>

          <div class="lg:col-span-7 rounded-xl border border-outline-variant bg-surface-container-low shadow-lg p-gutter-lg lg:p-gutter-xl">
            <div class="flex items-start justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md mb-gutter-lg">
              <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm uppercase tracking-widest text-brand-red">Register Interest</span>
                <h3 class="font-headline text-headline-md text-on-surface">Share Your Enquiry</h3>
              </div>
              <span class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface px-3 py-1 font-label text-label-sm uppercase tracking-wider text-on-surface-variant shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red" aria-hidden="true"></span>
                <span>3 &amp; 4 BHK</span>
              </span>
            </div>

            <form id="enquiry-form" method="post" action="process-form.php" class="flex flex-col gap-gutter-md" data-lead-form>
              <input type="hidden" name="form_source" value="enquiry_section">
              <div class="hidden" aria-hidden="true"><label>Leave empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <!-- COMPONENT: input-field-text -->
                <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Full Name *</span>
                  <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-gutter-md text-on-surface-variant material-symbols-outlined text-[18px]">person</span>
                    <input type="text" name="name" autocomplete="name" minlength="2" maxlength="80" required placeholder="Enter your full name" class="w-full rounded-lg border border-outline-variant bg-surface pl-10 pr-gutter-md py-3 font-body text-body-md text-on-surface placeholder:text-on-surface-variant hover:border-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all duration-state-change">
                  </div>
                </label>

                <!-- COMPONENT: input-field-text -->
                <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Phone Number *</span>
                  <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-gutter-md text-on-surface-variant material-symbols-outlined text-[18px]">call</span>
                    <input type="tel" name="phone" inputmode="numeric" autocomplete="tel-national" pattern="[6-9][0-9]{9}" maxlength="10" title="Enter a valid 10-digit mobile number" required placeholder="Enter your phone number" class="w-full rounded-lg border border-outline-variant bg-surface pl-10 pr-gutter-md py-3 font-body text-body-md text-on-surface placeholder:text-on-surface-variant hover:border-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all duration-state-change">
                  </div>
                </label>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <!-- COMPONENT: input-field-icon -->
                <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg text-on-surface">Email Address *</span>
                  <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-gutter-md text-on-surface-variant material-symbols-outlined text-[18px]">mail</span>
                    <input type="email" name="email" autocomplete="email" maxlength="120" required placeholder="Enter your email address" inputmode="email" class="w-full rounded-lg border border-outline-variant bg-surface pl-10 pr-gutter-md py-3 font-body text-body-md text-on-surface placeholder:text-on-surface-variant hover:border-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all duration-state-change">
                  </div>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-lg text-on-surface">Interested Configuration</span>
                  <div class="relative flex items-center">
                    <span aria-hidden="true" class="absolute left-gutter-md text-on-surface-variant material-symbols-outlined text-[18px]">apartment</span>
                    <select id="space-select" name="configuration" class="w-full rounded-lg border border-outline-variant bg-surface pl-10 pr-gutter-md py-3 font-body text-body-md text-on-surface hover:border-outline focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all duration-state-change">
                      <option>3 BHK Luxury Residence</option>
                      <option>4 BHK Grand Residence</option>
                      <option>3 &amp; 4 BHK Brochure &amp; Pricing</option>
                    </select>
                  </div>
                </label>
              </div>

              <div class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-sm border-t border-outline-variant/60">
                <!-- COMPONENT: button-with-icon -->
                <button data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-brand-red text-on-brand-red px-gutter-xl py-3.5 font-body text-label-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 hover:opacity-95 transition-[transform,box-shadow,opacity] duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-red">
                  <span data-design-text-token="label-lg">Submit</span>
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </button>
                <a href="tel:9412234688" class="inline-flex items-center gap-1.5 font-title text-title-md text-on-surface hover:text-brand-red transition-colors duration-state-change tabular-nums">
                  <span class="material-symbols-outlined text-[18px] text-brand-red" aria-hidden="true">phone_in_talk</span>
                  <span>9412234688</span>
                </a>
              </div>

              <div id="enquiry-success" role="status" <?= $success ? '' : 'hidden' ?> class="rounded-lg border border-success bg-surface p-gutter-md flex items-center gap-gutter-sm text-success shadow-sm">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                <span class="font-body text-body-md" data-message><?= $success ? esc((string)$success) : 'Thank you. Your enquiry has been submitted for SVG ARWANA 3 &amp; 4 BHK residences.' ?></span>
              </div>
              <div id="enquiry-error" role="alert" <?= $errors ? '' : 'hidden' ?> class="rounded-lg border border-brand-red bg-surface p-gutter-md flex items-start gap-gutter-sm text-brand-red">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span>
                <span class="font-body text-body-md" data-message><?= esc(implode('. ', $errors)) ?></span>
              </div>
            </form>
          </div>
        </div>
      </section>

    </main>

    <!-- Footer -->
    <footer class="bg-surface-dark text-on-surface-dark border-t border-on-surface-variant/25 py-gutter-xl">
      <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm max-w-md">
          <div class="inline-flex items-center justify-center rounded-DEFAULT bg-surface px-2.5 py-1 h-11 w-24 overflow-hidden">
            <img src="assets/svg-logo.png" loading="lazy" alt="SVG Realty — On Time, Every Time" class="w-full h-full object-contain scale-[1.85]">
          </div>
          <p class="font-body text-body-md text-on-surface-dark/75">
            SVG ARWANA · Yamuna Expressway — Luxury 3 &amp; 4 BHK Residences. RERA Under Process.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-lg font-label text-label-sm uppercase tracking-wider text-on-surface-dark/80">
          <a href="#overview" class="hover:text-champagne transition-colors duration-state-change">Overview</a>
          <a href="#residences" class="hover:text-champagne transition-colors duration-state-change">Residences</a>
          <a href="#media" class="hover:text-champagne transition-colors duration-state-change">Floor Plans</a>
          <a href="tel:9412234688" class="hover:text-champagne transition-colors duration-state-change tabular-nums">9412234688</a>
        </div>

        <p class="font-body text-body-md text-on-surface-dark/65">
          © 2026 SVG ARWANA. All Rights Reserved.
        </p>
      </div>
    </footer>

  </div>

  <!-- Enquiry Pop-Up Modal -->
  <div id="enquiry-modal" role="dialog" aria-modal="true" aria-labelledby="modal-heading" hidden class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-surface-dark/75">
    <div class="relative w-full max-w-lg rounded-xl bg-surface text-on-surface border border-outline-variant shadow-2xl p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
      <div class="flex items-start justify-between gap-gutter-md border-b border-outline-variant pb-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm uppercase tracking-widest text-brand-red">SVG ARWANA · Yamuna Expressway</span>
          <h3 id="modal-heading" class="font-headline text-headline-md text-on-surface">Request Pre-Launch Details</h3>
        </div>
        <button id="close-enquiry-modal" type="button" aria-label="Close enquiry form" class="inline-flex items-center justify-center w-9 h-9 rounded-full border border-outline-variant bg-surface-container-low text-on-surface hover:bg-surface-container transition-colors duration-state-change shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>

      <form id="modal-enquiry-form" method="post" action="process-form.php" class="flex flex-col gap-gutter-md" data-lead-form>
        <input type="hidden" name="form_source" value="popup_modal">
        <div class="hidden" aria-hidden="true"><label>Leave empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-surface">Full Name *</span>
          <div class="relative flex items-center">
            <span aria-hidden="true" class="absolute left-gutter-md text-on-surface-variant material-symbols-outlined text-[18px]">person</span>
            <input type="text" name="name" autocomplete="name" minlength="2" maxlength="80" required placeholder="Enter your full name" class="w-full rounded-lg border border-outline-variant bg-surface-container-low pl-10 pr-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all duration-state-change">
          </div>
        </label>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-surface">Phone Number *</span>
          <div class="relative flex items-center">
            <span aria-hidden="true" class="absolute left-gutter-md text-on-surface-variant material-symbols-outlined text-[18px]">call</span>
            <input type="tel" name="phone" inputmode="numeric" autocomplete="tel-national" pattern="[6-9][0-9]{9}" maxlength="10" title="Enter a valid 10-digit mobile number" required placeholder="Enter your phone number" class="w-full rounded-lg border border-outline-variant bg-surface-container-low pl-10 pr-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all duration-state-change">
          </div>
        </label>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-surface">Email Address *</span>
          <div class="relative flex items-center">
            <span aria-hidden="true" class="absolute left-gutter-md text-on-surface-variant material-symbols-outlined text-[18px]">mail</span>
            <input type="email" name="email" autocomplete="email" maxlength="120" inputmode="email" required placeholder="Enter your email address" class="w-full rounded-lg border border-outline-variant bg-surface-container-low pl-10 pr-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all duration-state-change">
          </div>
        </label>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg text-on-surface">Interested Configuration</span>
          <div class="relative flex items-center">
            <span aria-hidden="true" class="absolute left-gutter-md text-on-surface-variant material-symbols-outlined text-[18px]">apartment</span>
            <select id="modal-space-select" name="configuration" class="w-full rounded-lg border border-outline-variant bg-surface-container-low pl-10 pr-gutter-md py-2.5 font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all duration-state-change">
              <option>3 BHK Luxury Residence</option>
              <option>4 BHK Grand Residence</option>
              <option>3 &amp; 4 BHK Brochure &amp; Pricing</option>
            </select>
          </div>
        </label>

        <div class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-xs">
          <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-brand-red text-on-brand-red px-gutter-xl py-3 font-body text-label-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-[transform,box-shadow] duration-state-change">
            <span>Submit</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </button>
          <a href="tel:9412234688" class="inline-flex items-center gap-1.5 font-title text-title-md text-brand-red hover:underline tabular-nums">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">phone_in_talk</span>
            <span>9412234688</span>
          </a>
        </div>

        <div id="modal-enquiry-success" role="status" hidden class="rounded-lg border border-success bg-surface-container-low p-gutter-md flex items-center gap-gutter-sm text-success">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
          <span class="font-body text-body-md" data-message>Thank you. Your enquiry has been submitted for SVG ARWANA.</span>
        </div>

        <div id="modal-enquiry-error" role="alert" hidden class="rounded-lg border border-brand-red bg-surface-container-low p-gutter-md flex items-start gap-gutter-sm text-brand-red">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span>
          <span class="font-body text-body-md" data-message></span>
        </div>
      </form>
    </div>
  </div>

  <script src="js/main.js" defer></script>


</body></html>