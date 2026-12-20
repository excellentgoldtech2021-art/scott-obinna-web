<?php
/**
 * Template Name: Services Page
 * Description: Services & Design Cards catalog for Scott Obinna Architectural Metal Works.
 */
get_header();
$img_uri = get_template_directory_uri() . '/assets/images';
?>

  <section class="page-hero" style="background-image: url('<?php echo esc_url( $img_uri . '/hero-2.jpg' ); ?>');">
    <div class="container">
      <span class="section-eyebrow">Full Product &amp; Service Catalog</span>
      <h1>Engineered Metalwork, Glass &amp; Structural Solutions</h1>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="filter-tabs" role="tablist" aria-label="Filter Services">
        <button type="button" class="filter-tab active" data-filter="all">All Services (7)</button>
        <button type="button" class="filter-tab" data-filter="gates">Gates</button>
        <button type="button" class="filter-tab" data-filter="railings">Railings &amp; Glass</button>
        <button type="button" class="filter-tab" data-filter="canopies">Carports &amp; Downparlour</button>
        <button type="button" class="filter-tab" data-filter="scaffolding">Scaffolding</button>
      </div>

      <div class="cards-grid">
        <article class="design-card" id="stainless-railings" data-category="railings">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-2.jpg' ); ?>" alt="Stainless steel railings" loading="lazy" /><span class="design-card-tag">Grade 304 / 316</span></div>
          <div class="design-card-body">
            <h3>Stainless Steel Railings &amp; Handrails</h3>
            <p>Precision-fabricated staircase handrails, gallery balustrades, and balcony guardrails with mirror-polish or brushed satin finishes.</p>
            <ul class="spec-list"><li>1.5mm – 2.0mm heavy-wall stainless tubing</li><li>Vertical baluster, horizontal rod, or glass infill</li><li>Flush-ground TIG welds with zero rust</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Stainless Steel Railings">Book This Service</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="btn btn-outline btn-sm">Request Price</a>
            </div>
          </div>
        </article>

        <article class="design-card" id="stainless-gates" data-category="gates">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-1.jpg' ); ?>" alt="Custom stainless steel gate" loading="lazy" /><span class="design-card-tag">Luxury Entry</span></div>
          <div class="design-card-body">
            <h3>Custom Stainless Steel Gates</h3>
            <p>Prestige residential and corporate entrance gates combining brushed stainless steel frames with CNC laser-cut architectural inserts.</p>
            <ul class="spec-list"><li>Sliding, double-swing &amp; pedestrian wicket options</li><li>Motorized gate automation &amp; intercom ready</li><li>Zero flaking, zero repainting required</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Stainless Steel Gate">Book This Service</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="btn btn-outline btn-sm">Request Price</a>
            </div>
          </div>
        </article>

        <article class="design-card" id="iron-gates" data-category="gates">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-4.jpg' ); ?>" alt="Wrought iron security gate" loading="lazy" /><span class="design-card-tag">Heavy Security</span></div>
          <div class="design-card-body">
            <h3>Wrought Iron &amp; Security Gates</h3>
            <p>Robust wrought iron and box-steel security gates built for maximum perimeter protection without sacrificing aesthetics.</p>
            <ul class="spec-list"><li>Heavy-gauge steel box frames &amp; solid iron bars</li><li>Red-oxide anti-rust primer + 2-pack auto paint</li><li>Heavy-duty ball-bearing hinges &amp; floor tracks</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Iron Gate">Book This Service</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="btn btn-outline btn-sm">Request Price</a>
            </div>
          </div>
        </article>

        <article class="design-card" id="carports" data-category="canopies">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-3.jpg' ); ?>" alt="Modern steel and polycarbonate carport" loading="lazy" /><span class="design-card-tag">Vehicle Shade</span></div>
          <div class="design-card-body">
            <h3>Architectural Steel &amp; Polycarbonate Carports</h3>
            <p>Clean-span cantilevered and twin-post carports engineered to protect SUVs and sedans from intense heat, UV fading, and rain.</p>
            <ul class="spec-list"><li>Single, double, triple &amp; estate multi-bay spans</li><li>High-impact UV-coated polycarbonate sheets</li><li>Integrated rainwater drainage channels</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Carport">Book This Service</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="btn btn-outline btn-sm">Request Price</a>
            </div>
          </div>
        </article>

        <article class="design-card" id="downparlour" data-category="canopies">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/service-downparlour.jpg' ); ?>" alt="Downparlour canopy" loading="lazy" /><span class="design-card-tag">Porch &amp; Window</span></div>
          <div class="design-card-body">
            <h3>Downparlour Canopies &amp; Porch Awnings</h3>
            <p>Custom-fitted downparlour overhangs, front-door awnings, and window shades that protect entrances from driving rain and harsh sun.</p>
            <ul class="spec-list"><li>Curved, arched &amp; modern flat-slope profiles</li><li>Blue, smoke-grey, bronze &amp; clear polycarbonate</li><li>Powder-coated steel brackets anchored to concrete</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Downparlour Canopy">Book This Service</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="btn btn-outline btn-sm">Request Price</a>
            </div>
          </div>
        </article>

        <article class="design-card" id="frameless" data-category="railings">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-5.jpg' ); ?>" alt="Frameless glass balustrade" loading="lazy" /><span class="design-card-tag">12mm Toughened</span></div>
          <div class="design-card-body">
            <h3>Frameless Glass Balustrades &amp; Partitions</h3>
            <p>Minimalist frameless glass railings for staircases, balconies, and rooftop terraces—giving unobstructed sightlines and luxury appeal.</p>
            <ul class="spec-list"><li>10mm – 12mm toughened tempered safety glass</li><li>316 stainless steel spigots or recessed U-channels</li><li>Optional slim stainless top cap rail</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Frameless Glass">Book This Service</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="btn btn-outline btn-sm">Request Price</a>
            </div>
          </div>
        </article>

        <article class="design-card" id="scaffolding" data-category="scaffolding">
          <div class="design-card-media"><img src="<?php echo esc_url( $img_uri . '/hero-6.jpg' ); ?>" alt="Galvanized steel scaffolding" loading="lazy" /><span class="design-card-tag">Construction</span></div>
          <div class="design-card-body">
            <h3>Heavy-Duty Steel Scaffolding Systems</h3>
            <p>High-load H-frame, tubular, and mobile tower scaffolding fabricated and supplied for safe multi-story construction and renovation.</p>
            <ul class="spec-list"><li>Galvanized high-tensile steel tubes &amp; couplers</li><li>Anti-slip steel walkways, guardrails &amp; toe-boards</li><li>Engineered for residential &amp; commercial sites</li></ul>
            <div class="design-card-footer">
              <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="Scaffolding">Book This Service</button>
              <a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>" class="btn btn-outline btn-sm">Request Price</a>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
