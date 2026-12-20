<?php
/**
 * Template Name: About Page
 * Description: About Scott Obinna Architectural Metal Works.
 */
get_header();
$img_uri = get_template_directory_uri() . '/assets/images';
?>

  <section class="page-hero" style="background-image: url('<?php echo esc_url( $img_uri . '/service-workshop.jpg' ); ?>');">
    <div class="container">
      <span class="section-eyebrow">Our Story &amp; Craftsmanship</span>
      <h1>Built on Strength, Precision &amp; Architectural Integrity</h1>
    </div>
  </section>

  <section class="section section-white">
    <div class="container split-grid">
      <div class="split-image">
        <img src="<?php echo esc_url( $img_uri . '/service-workshop.jpg' ); ?>" alt="Scott Obinna master fabricators TIG-welding stainless steel railings" />
      </div>
      <div>
        <span class="section-eyebrow">Who We Are</span>
        <h2 class="section-title">Master Metalwork for Modern Homes &amp; Estates</h2>
        <p style="color:var(--text-muted);margin-bottom:16px;">At <strong>Scott Obinna</strong>, we believe architectural metalwork should do more than just secure a property—it should define its character. Whether it is a mirror-polished stainless steel staircase, a grand motorized entrance gate, a weatherproof polycarbonate carport, or a frameless glass balcony, we engineer every weld and joint to last.</p>
        <p style="color:var(--text-muted);margin-bottom:24px;">Our skilled fabricators, welders, and site installers serve homeowners, real estate developers, architects, and commercial contractors with honest pricing, verified material gauges, and clean, on-schedule execution.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
          <button type="button" class="btn btn-primary" data-open-booking>Book Free Site Visit</button>
          <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>" class="btn btn-outline">Explore Our Services</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-dark">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Material &amp; Engineering Standards</span>
        <h2 class="section-title">What Sets Our Fabrication Apart</h2>
        <p class="section-subtitle">Quality starts with raw materials and ends with disciplined site installation.</p>
      </div>
      <div class="features-grid">
        <div class="feature-box"><div class="feature-icon">🔩</div><h3>Genuine 304 &amp; 316 Steel</h3><p>We source authentic non-magnetic stainless steel pipes and plates that resist tropical humidity and coastal corrosion without pitting.</p></div>
        <div class="feature-box"><div class="feature-icon">🪟</div><h3>Toughened Safety Glass</h3><p>Our frameless balustrades use 10mm–12mm tempered glass with polished edges and heavy-duty stainless spigots for maximum safety.</p></div>
        <div class="feature-box"><div class="feature-icon">☀️</div><h3>UV-Shielded Polycarbonate</h3><p>All carports and downparlour canopies use impact-resistant, UV-coated sheets that block heat while staying crystal clear or richly tinted.</p></div>
        <div class="feature-box"><div class="feature-icon">🏗️</div><h3>Load-Tested Scaffolding</h3><p>Our scaffolding frames and couplers are inspected for structural integrity so crews work safely at every elevation.</p></div>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
