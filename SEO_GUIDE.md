# SenaPrep SEO Optimization & Guidelines Guide

This document lists the technical SEO configurations, structured schema implementations, and page-creation checklists established for the SenaPrep web application. Refer to this guide whenever adding a new page, blog article, or informational resource.

---

## 1. Core Technical SEO Infrastructure

### A. Forced HTTPS Scheme (Canonical Integrity)
* **Rule:** Mismatched canonical protocols (e.g., HTTP canonical on HTTPS website) prevent Google from indexing pages or trigger indexing loop penalties.
* **Implementation:** Forced HTTPS routing scheme in production within `app/Providers/AppServiceProvider.php`:
  ```php
  public function boot(): void
  {
      if ($this->app->environment('production')) {
          \Illuminate\Support\Facades\URL::forceScheme('https');
      }
  }
  ```

### B. Automated Sitemap & Robots.txt Rebuilds
* **Rule:** A static physical `sitemap.xml` served directly by the web server (like LiteSpeed) bypasses Laravel dynamic routes. It must be physically regenerated whenever new content is pushed to production.
* **Implementation:** 
  1. Artisan Command: `php artisan seo:generate` (triggers physical generation of sitemap/robots).
  2. Integration: Added to `.github/workflows/laravel.yml` to automatically execute on the production VPS during code deployments.

---

## 2. Dynamic JSON-LD Structured Data (Schema.org)

Google requires specific fields to authorize pages for **Rich Search Snippets** (like Article cards and FAQ lists).

### A. Article Schema Properties
Every blog post, resource guide, or detail page must render an `Article` schema with the following fields:
* **Headline & Description:** Matching the page title/meta description.
* **Featured Image:** High-resolution thumbnail image.
* **Author Name:** Typically `"SenaPrep Defence Team"` or the writer's name.
* **Timestamps:** ISO 8601 formatted string dates (`datePublished` and `dateModified`).

* **Helper Implementation (`app/Helpers/SEOHelper.php`):**
  ```php
  public static function getArticleSchema($headline, $description, $url, $image = null, $author = null, $datePublished = null)
  ```

### B. FAQ Schema Properties
For pages containing FAQs, the `FAQPage` schema must be dynamically injected into the head via the `x-seo` blade component to capture Google FAQ rich snippets.

---

## 3. SEO Checklist for Page & Article Creation

When creating any new view, route, or database article/resource record, ensure it includes all 7 components:

| # | SEO Component | Requirement / Guidelines | Blade Example |
|---|---|---|---|
| **1** | **SEO Title** | Keep between 50–60 characters. Place primary keywords at the beginning. | `<x-seo title="NDA Syllabus..." />` |
| **2** | **Meta Description** | Keep between 140–160 characters. Include a clear call-to-action. | `<x-seo description="..." />` |
| **3** | **H1 Heading** | Exactly **one** `<h1>` per page. Represents the main topic or title. | `<h1>NDA Previous Year Questions</h1>` |
| **4** | **H2 Headings** | Wrap all primary sections, CTAs, and FAQ wrappers in `<h2>` tags. | `<h2>Frequently Asked Questions</h2>` |
| **5** | **Images with Alt Text** | Avoid CSS `background-image` for key graphics. Use `<img>` with descriptive, keyword-rich `alt` text. | `<img src="..." alt="SenaPrep solved previous year papers interface on mobile device">` |
| **6** | **Internal Links** | Link related guides, about, contact, and pricing pages inside the text body. | `<a href="{{ route('plans') }}">Pricing Plans</a>` |
| **7** | **App Install CTA** | Include a call-to-action banner/card leading to Google Play at the bottom. | `<a href="https://play.google.com/store/apps/details?id=com.senaprep">Install App</a>` |

---

## 4. Code Implementation Example for a Blade View

When writing a new page view, follow this structure:

```html
@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Parent Page' => route('parent.route'),
            'Current Page' => url()->current()
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            'Current Page Title',
            'Current page meta description.',
            url()->current(),
            asset('assets/images/featured_image.png'),
            'SenaPrep Expert Faculty',
            '2026-07-14'
        )
    ];
@endphp

@section('seo')
    <x-seo 
        title="Page SEO Title | SenaPrep"
        description="Meta description text goes here, containing target keywords."
        keywords="target, keywords, list"
        :schemas="$schemas"
    />
@endsection

@section('content')
    <section class="section-padding">
        <div class="container">
            <!-- 1. H1 Page Header -->
            <h1>Main Page Title (H1)</h1>
            
            <!-- 2. Image with Descriptive Alt Text -->
            <div class="featured-image">
                <img src="{{ asset('assets/images/featured_image.png') }}" alt="Descriptive, keyword-relevant description of the image content">
            </div>

            <!-- 3. Section Heading (H2) & Body Content -->
            <h2>Detailed Guide Subsection (H2)</h2>
            <p>Body text containing context-rich <a href="{{ route('plans') }}">internal links</a> to other site sections.</p>

            <!-- 4. Google Play Installation Call-to-Action -->
            <div class="cta-banner">
                <h2>Practice Live on the SenaPrep App</h2>
                <p>Download the official Android app to practice over 10,000+ syllabus questions.</p>
                <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent"><i class="fab fa-google-play"></i> Download Free App</a>
            </div>
        </div>
    </section>
@endsection
```
