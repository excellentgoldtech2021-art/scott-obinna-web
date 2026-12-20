<?php
/**
 * Front Page Template (Home) — Scott Obinna Architectural Metal Works
 */
get_header();
$img_uri = get_template_directory_uri() . '/assets/images';
?>

  <!-- 6-SLIDE HERO SLIDESHOW -->
  <section class="hero-slider" id="heroSlider" aria-label="Featured Architectural Fabrication">
    <div class="hero-slides">
      <div class="hero-slide active">
        <div class="hero-slide-bg" style="background-image: url('<?php echo esc_url( $img_uri . '/hero-1.jpg' ); ?>');"></div>
        <div class="container">
          <div class="hero-content">
            <span class="hero-badge">01 / Custom Stainless Gates</span>
            <h1 class="hero-title">Grand Stainless Steel Gates Built for Prestige &amp; Security</h1>
            <div class="hero-cta-group">
              <button type="button" class="btn btn-primary" data-open-booking data-service="Stainless Steel Gate">Book Free Measurement</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>" class="btn btn-secondary">Explore Services</a>
            </div>
          </div>
        </div>
      </div>

      <div class="hero-slide">
        <div class="hero-slide-bg" style="background-image: url('<?php echo esc_url( $img_uri . '/hero-2.jpg' ); ?>');"></div>
        <div class="container">
          <div class="hero-content">
            <span class="hero-badge">02 / Stainless Steel Railings</span>
            <h1 class="hero-title">Mirror-Polished Staircase &amp; Balcony Handrails</h1>
            <div class="hero-cta-group">
              <button type="button" class="btn btn-primary" data-open-booking data-service="Stainless Steel Railings">Request Railing Quote</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>" class="btn btn-secondary">View Designs</a>
            </div>
          </div>
        </div>
      </div>

      <div class="hero-slide">
        <div class="hero-slide-bg" style="background-image: url('<?php echo esc_url( $img_uri . '/hero-3.jpg' ); ?>');"></div>
        <div class="container">
          <div class="hero-content">
            <span class="hero-badge">03 / Architectural Carports</span>
            <h1 class="hero-title">Weatherproof Steel &amp; Polycarbonate Carports</h1>
            <div class="hero-cta-group">
              <button type="button" class="btn btn-primary" data-open-booking data-service="Carport">Book Carport Survey</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>" class="btn btn-secondary">See Carport Specs</a>
            </div>
          </div>
        </div>
      </div>

      <div class="hero-slide">
        <div class="hero-slide-bg" style="background-image: url('<?php echo esc_url( $img_uri . '/hero-4.jpg' ); ?>');"></div>
        <div class="container">
          <div class="hero-content">
            <span class="hero-badge">04 / Wrought Iron Gates</span>
            <h1 class="hero-title">Heavy-Duty Wrought Iron &amp; Estate Security Gates</h1>
            <div class="hero-cta-group">
              <button type="button" class="btn btn-primary" data-open-booking data-service="Iron Gate">Get Iron Gate Quote</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>" class="btn btn-secondary">Browse Gate Styles</a>
            </div>
          </div>
        </div>
      </div>

      <div class="hero-slide">
        <div class="hero-slide-bg" style="background-image: url('<?php echo esc_url( $img_uri . '/hero-5.jpg' ); ?>');"></div>
        <div class="container">
          <div class="hero-content">
            <span class="hero-badge">05 / Frameless Glass</span>
            <h1 class="hero-title">Frameless Tempered Glass Balustrades &amp; Terraces</h1>
            <div class="hero-cta-group">
              <button type="button" class="btn btn-primary" data-open-booking data-service="Frameless Glass">Book Glass Consultation</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>" class="btn btn-secondary">Explore Frameless</a>
            </div>
          </div>
        </div>
      </div>

      <div class="hero-slide">
        <div class="hero-slide-bg" style="background-image: url('<?php echo esc_url( $img_uri . '/hero-6.jpg' ); ?>');"></div>
        <div class="container">
          <div class="hero-content">
            <span class="hero-badge">06 / Steel Scaffolding</span>
            <h1 class="hero-title">Industrial-Grade Steel Scaffolding Systems</h1>
            <div class="hero-cta-group">
              <button type="button" class="btn btn-primary" data-open-booking data-service="Scaffolding">Request Scaffolding</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="btn btn-secondary">Speak With Engineers</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <button type="button" class="hero-nav-btn hero-prev" aria-label="Previous slide">&#10094;</button>
    <button type="button" class="hero-nav-btn hero-next" aria-label="Next slide">&#10095;</button>

    <div class="hero-dots-bar">
      <div class="container">
        <div class="hero-dots" role="tablist" aria-label="Hero Slide Navigation">
          <button type="button" class="hero-dot active"><span class="hero-dot-num">01</span><span class="hero-dot-label">Stainless Gates</span></button>
          <button type="button" class="hero-dot"><span class="hero-dot-num">02</span><span class="hero-dot-label">Railings</span></button>
          <button type="button" class="hero-dot"><span class="hero-dot-num">03</span><span class="hero-dot-label">Carports</span></button>
          <button type="button" class="hero-dot"><span class="hero-dot-num">04</span><span class="hero-dot-label">Iron Gates</span></button>
          <button type="button" class="hero-dot"><span class="hero-dot-num">05</span><span class="hero-dot-label">Frameless Glass</span></button>
          <button type="button" class="hero-dot"><span class="hero-dot-num">06</span><span class="hero-dot-label">Scaffolding</span></button>
        </div>
      </div>
    </div>
  </section>

  <!-- Trust & Stats Strip -->
  <section class="stats-strip">
    <div class="container stats-grid">
      <div class="stat-item"><div class="stat-icon">🛡️</div><div><strong>Grade 304 / 316</strong><span>Anti-Rust Stainless Steel</span></div></div>
      <div class="stat-item"><div class="stat-icon">📐</div><div><strong>100% Custom Fit</strong><span>Free On-Site Measurement</span></div></div>
      <div class="stat-item"><div class="stat-icon">⚡</div><div><strong>7 – 14 Days</strong><span>Fast Precision Turnaround</span></div></div>
      <div class="stat-item"><div class="stat-icon">🏆</div><div><strong>500+ Projects</strong><span>Homes, Estates &amp; Plazas</span></div></div>
    </div>
  </section>

  <!-- Featured Design Cards -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Our Core Specialties</span>
        <h2 class="section-title">Architectural Metalwork &amp; Structural Solutions</h2>
        <p class="section-subtitle">From luxury residential staircases and downparlour canopies to heavy-duty security gates and commercial scaffolding, every piece is fabricated to exact engineering standards.</p>
      </div>

      <div class="cards-grid">
        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-2.jpg' ); ?>" alt="Stainless steel staircase railings" loading="lazy" /><span class="design-card-tag">Stainless Steel</span></div>
          <div class="design-card-body">
            <h3>Stainless Steel Railings &amp; Staircases</h3>
            <p>Seamless TIG-welded handrails, balcony balustrades, and bespoke staircase systems in mirror or brushed satin finish.</p>
            <ul class="spec-list"><li>Heavy-wall 304/316 anti-corrosion tubing</li><li>Zero-rust, maintenance-free shine</li><li>Optional tempered glass or rod infills</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Stainless Steel Railings">Book Quote</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#stainless-railings' ); ?>" class="btn btn-outline btn-sm">Details</a>
            </div>
          </div>
        </article>

        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-1.jpg' ); ?>" alt="Custom stainless steel gate" loading="lazy" /><span class="design-card-tag">Luxury Entry</span></div>
          <div class="design-card-body">
            <h3>Custom Stainless Steel Gates</h3>
            <p>Statement architectural entrance gates featuring laser-cut patterns, polished steel slats, and automated motor readiness.</p>
            <ul class="spec-list"><li>Sliding, swing &amp; bi-fold configurations</li><li>Weatherproof &amp; coastal-grade alloy options</li><li>Remote &amp; smart access control compatible</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Stainless Steel Gate">Book Quote</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#stainless-gates' ); ?>" class="btn btn-outline btn-sm">Details</a>
            </div>
          </div>
        </article>

        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-4.jpg' ); ?>" alt="Wrought iron security gate" loading="lazy" /><span class="design-card-tag">Security</span></div>
          <div class="design-card-body">
            <h3>Wrought Iron &amp; Security Gates</h3>
            <p>High-security forged iron and box-section steel gates finished with anti-rust primer and durable automotive paint.</p>
            <ul class="spec-list"><li>Reinforced heavy-duty hinges &amp; tracks</li><li>Classic scrollwork or modern geometric</li><li>Built for residential &amp; commercial security</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Iron Gate">Book Quote</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#iron-gates' ); ?>" class="btn btn-outline btn-sm">Details</a>
            </div>
          </div>
        </article>

        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-3.jpg' ); ?>" alt="Steel and polycarbonate carport" loading="lazy" /><span class="design-card-tag">Shade &amp; Shelter</span></div>
          <div class="design-card-body">
            <h3>Modern Steel &amp; Polycarbonate Carports</h3>
            <p>Sleek cantilevered and double-post carports that shield your fleet from harsh sun, UV rays, and heavy rain.</p>
            <ul class="spec-list"><li>1-car, 2-car, 4-car &amp; commercial bays</li><li>Unbreakable UV-coated polycarbonate sheets</li><li>Powder-coated or galvanized steel frame</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Carport">Book Quote</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#carports' ); ?>" class="btn btn-outline btn-sm">Details</a>
            </div>
          </div>
        </article>

        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/service-downparlour.jpg' ); ?>" alt="Downparlour porch canopy" loading="lazy" /><span class="design-card-tag">Canopies</span></div>
          <div class="design-card-body">
            <h3>Downparlour Canopies &amp; Awnings</h3>
            <p>Signature curved and flat downparlour porch, balcony, and window canopies that keep entrances dry and cool.</p>
            <ul class="spec-list"><li>Royal blue, smoke-grey, bronze &amp; clear tints</li><li>Custom-bent steel brackets &amp; guttering</li><li>Stops rain splash on doors &amp; facades</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Downparlour Canopy">Book Quote</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#downparlour' ); ?>" class="btn btn-outline btn-sm">Details</a>
            </div>
          </div>
        </article>

        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-5.jpg' ); ?>" alt="Frameless glass balustrade" loading="lazy" /><span class="design-card-tag">Frameless</span></div>
          <div class="design-card-body">
            <h3>Frameless Glass Balustrades</h3>
            <p>Ultra-clean architectural glass railings and office partitions mounted with precision stainless steel spigots.</p>
            <ul class="spec-list"><li>10mm – 12mm toughened safety glass</li><li>Satin or mirror stainless spigot mounts</li><li>Ideal for penthouses, pools &amp; staircases</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Frameless Glass">Book Quote</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#frameless' ); ?>" class="btn btn-outline btn-sm">Details</a>
            </div>
          </div>
        </article>
      </div>

      <div style="text-align:center;margin-top:42px;">
        <a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>" class="btn btn-outline">View All 7 Services &amp; Scaffolding Systems &rarr;</a>
      </div>
    </div>
  </section>

  <!-- Real Project Catalog Showcase -->
  <section class="section section-white">
    <div class="container">
      <div class="section-header">
        <span class="section-eyebrow">Real Installed Work</span>
        <h2 class="section-title">Featured Catalog Designs</h2>
        <p class="section-subtitle">Explore real stainless steel staircases, gold-accented balconies, frameless glass, and laser-cut gates fabricated by Scott Obinna.</p>
      </div>

      <div class="cards-grid">
        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/catalog-03.jpg' ); ?>" alt="Royal Blue & Gold Laser-Cut Gate" loading="lazy" /><span class="design-card-tag">Catalog #03</span></div>
          <div class="design-card-body"><h3>Royal Blue &amp; Gold Laser-Cut Gate</h3><p>Custom sliding architectural gate with royal blue panels and brushed gold geometric accents.</p><div class="design-card-footer"><button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Stainless Steel Gate">Book Design</button><a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>" class="btn btn-outline btn-sm">View Gallery</a></div></div>
        </article>
        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/catalog-02.jpg' ); ?>" alt="Glass & Stainless Marble Staircase" loading="lazy" /><span class="design-card-tag">Catalog #02</span></div>
          <div class="design-card-body"><h3>Glass &amp; Stainless Marble Staircase</h3><p>Toughened clear glass balustrades paired with mirror-polished stainless steel handrails.</p><div class="design-card-footer"><button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Frameless Glass">Book Design</button><a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>" class="btn btn-outline btn-sm">View Gallery</a></div></div>
        </article>
        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/catalog-09.jpg' ); ?>" alt="Gold Medallion Laser-Cut Balcony" loading="lazy" /><span class="design-card-tag">Catalog #09</span></div>
          <div class="design-card-body"><h3>Gold Medallion Laser-Cut Balcony</h3><p>Ornamental circular laser-cut gold infill panels framed in heavy-gauge brushed stainless steel.</p><div class="design-card-footer"><button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Stainless Steel Railings">Book Design</button><a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>" class="btn btn-outline btn-sm">View Gallery</a></div></div>
        </article>
        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/catalog-05.jpg' ); ?>" alt="Black & Gold Laser-Cut Security Gate" loading="lazy" /><span class="design-card-tag">Catalog #05</span></div>
          <div class="design-card-body"><h3>Black &amp; Gold Laser-Cut Security Gate</h3><p>CNC-cut dark security gate panels with gold highlights and reinforced concrete pillar mounts.</p><div class="design-card-footer"><button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Iron Gate">Book Design</button><a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>" class="btn btn-outline btn-sm">View Gallery</a></div></div>
        </article>
        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/catalog-07.jpg' ); ?>" alt="Curved-Wave Stainless Balcony Railing" loading="lazy" /><span class="design-card-tag">Catalog #07</span></div>
          <div class="design-card-body"><h3>Curved-Wave Stainless Balcony Railing</h3><p>Architectural S-curved stainless steel balusters built for exterior terraces and balconies.</p><div class="design-card-footer"><button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Stainless Steel Railings">Book Design</button><a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>" class="btn btn-outline btn-sm">View Gallery</a></div></div>
        </article>
        <article class="design-card">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/catalog-12.jpg' ); ?>" alt="Crystal-Accent Stainless Staircase" loading="lazy" /><span class="design-card-tag">Catalog #12</span></div>
          <div class="design-card-body"><h3>Crystal-Accent Stainless Staircase</h3><p>Polished stainless steel staircase railings featuring decorative crystal-style baluster collars.</p><div class="design-card-footer"><button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Stainless Steel Railings">Book Design</button><a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>" class="btn btn-outline btn-sm">View Gallery</a></div></div>
        </article>
      </div>

      <div style="text-align:center;margin-top:42px;">
        <a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>" class="btn btn-primary">Explore All 16 Catalog Designs &rarr;</a>
      </div>
    </div>
  </section>

  <!-- CTA Banner -->
  <section class="section" style="padding-top:20px;">
    <div class="container">
      <div class="cta-banner">
        <div>
          <span class="section-eyebrow" style="margin-bottom:10px;">Ready to Start Your Project?</span>
          <h2 style="font-size:clamp(1.6rem,3vw,2.3rem);margin-bottom:8px;">Get a Custom Quote or Free Site Measurement Today</h2>
          <p style="color:#cbd5e1;max-width:580px;">Call us directly on <strong>0906 384 9557</strong> or <strong>0913 763 2685</strong>, or book your site inspection online in under 60 seconds.</p>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
          <button type="button" class="btn btn-primary" data-open-booking>Book Site Inspection</button>
          <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="btn btn-secondary">Contact Form</a>
        </div>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
