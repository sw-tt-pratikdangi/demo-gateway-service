<?php
/**
 * The Front page for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package gateway_service
 */
get_header();
?>
<!-- ====================================================================
       Hero Section (Full Variant)
       ==================================================================== -->
  <section class="hero hero--full">
    <div class="container">
      <div>
        <h1>Compassionate Pet Aftercare You Can Trust</h1>
        <p>North America's leading provider of pet cremation and memorial services</p>
        <div style="margin-top: var(--spacing-md); display: flex; gap: var(--spacing-sm);">
          <a href="pages/location-search.html" class="cta-button">Find a Location</a>
          <a href="pages/for-pet-parents.html" class="cta-button" style="background-color: transparent; border: 2px solid var(--color-white);">For Pet Parents</a>
        </div>
      </div>
      <div class="placeholder-image" style="min-height: 320px;"><img src="https://placedog.net/800/500?id=1" alt="Family with their beloved dog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;"></div>
    </div>
  </section>

  <!-- ====================================================================
       Gold Standard Section
       ==================================================================== -->
  <section class="section">
    <div class="container">
      <h2>The Gold Standard in Pet Aftercare</h2>
      <p style="max-width: 700px; margin-top: var(--spacing-sm); color: var(--color-text-muted);">
        At Gateway, we hold ourselves to the highest standards in pet aftercare. Our Gold Standard program ensures that every family receives the dignity, transparency, and compassion they deserve during a difficult time. From state-of-the-art facilities to rigorous chain-of-custody protocols, we set the benchmark for the industry.
      </p>
      <a href="pages/the-gold-standard.html" class="cta-button" style="margin-top: var(--spacing-md);">Learn More</a>
    </div>
  </section>

  <!-- ====================================================================
       Proof Points Section
       ==================================================================== -->
  <section class="section section--alt">
    <div class="container">
      <h2 style="text-align: center; margin-bottom: var(--spacing-lg);">Why Families and Veterinarians Trust Gateway</h2>
      <div class="grid-3col" style="text-align: center;">
        <div>
          <h3 style="font-size: var(--font-size-hero); color: var(--color-blue-accent);">145+</h3>
          <h4>Locations</h4>
          <p style="color: var(--color-text-muted); margin-top: var(--spacing-xs);">Serving communities across North America with local, compassionate care.</p>
        </div>
        <div>
          <h3 style="font-size: var(--font-size-hero); color: var(--color-blue-accent);">20+</h3>
          <h4>Years of Service</h4>
          <p style="color: var(--color-text-muted); margin-top: var(--spacing-xs);">Two decades of trusted pet aftercare for families and veterinary partners.</p>
        </div>
        <div>
          <h3 style="font-size: var(--font-size-hero); color: var(--color-blue-accent);">Gold</h3>
          <h4>Standard Accreditation</h4>
          <p style="color: var(--color-text-muted); margin-top: var(--spacing-xs);">The industry's most rigorous quality and accountability program.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ====================================================================
       Paws e-Track Section
       ==================================================================== -->
  <section class="section">
    <div class="container">
      <div class="grid-2col" style="align-items: center;">
        <div>
          <h2>Paws e-Track Technology</h2>
          <p style="margin-top: var(--spacing-sm); color: var(--color-text-muted);">
            Our proprietary Paws e-Track system provides real-time visibility into the aftercare process. From the moment your pet is received into our care, every step is tracked, documented, and shared with you — giving families and veterinary partners complete peace of mind and transparency.
          </p>
          <a href="pages/external-paws-etrack.html" class="cta-button" style="margin-top: var(--spacing-md);">Learn More</a>
        </div>
        <div class="placeholder-image" style="min-height: 250px;"><img src="https://placedog.net/800/500?id=2" alt="Veterinarian caring for a pet" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;"></div>
      </div>
    </div>
  </section>

  <!-- ====================================================================
       Testimonial (Text Only)
       ==================================================================== -->
  <section class="testimonial testimonial--text-only">
    <div class="container">
      <blockquote>
        "We cannot thank you enough for the compassion you showed us and for taking care of Charlie like he was your own."
      </blockquote>
      <cite>— Monica S.</cite>
    </div>
  </section>

  <!-- ====================================================================
       Articles Section
       ==================================================================== -->
  <section class="section">
    <div class="container">
      <h2 style="margin-bottom: var(--spacing-lg);">Resources &amp; Insights</h2>
      <div class="article-cards--grid">
        <a href="pages/article.html" class="article-card">
          <div class="article-card__image"><img src="https://placedog.net/400/300?id=10" alt="Dog looking up lovingly" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;"></div>
          <div class="article-card__content">
            <h4 class="article-card__headline">Coping with the Loss of a Pet: A Guide for Families</h4>
            <p class="article-card__excerpt">Losing a beloved companion is never easy. Learn about healthy ways to grieve and honor the bond you shared.</p>
          </div>
        </a>
        <a href="pages/article.html" class="article-card">
          <div class="article-card__image"><img src="https://placedog.net/400/300?id=11" alt="Cat resting peacefully" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;"></div>
          <div class="article-card__content">
            <h4 class="article-card__headline">Pre-Planning Pet Aftercare: What Every Family Should Know</h4>
            <p class="article-card__excerpt">Thinking ahead about aftercare options can bring peace of mind during an already difficult time.</p>
          </div>
        </a>
        <a href="pages/article.html" class="article-card">
          <div class="article-card__image"><img src="https://placedog.net/400/300?id=12" alt="Person hugging their dog" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;"></div>
          <div class="article-card__content">
            <h4 class="article-card__headline">Creating Lasting Memorials: Honoring Your Pet's Legacy</h4>
            <p class="article-card__excerpt">Explore meaningful ways to remember and celebrate the life of your cherished companion.</p>
          </div>
        </a>
      </div>
    </div>
  </section>
  <?php
get_footer();  