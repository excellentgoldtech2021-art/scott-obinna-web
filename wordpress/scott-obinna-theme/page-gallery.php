<?php
/**
 * Template Name: Gallery Page
 * Description: High-resolution 12-project photo catalog & lightbox for Scott Obinna Architectural Metal Works.
 */
get_header();
$img_uri = get_template_directory_uri() . '/assets/images';

$catalog_items = array(
  array( 'img' => 'catalog-03.jpg', 'cat' => 'gates', 'tag' => 'Stainless Gate', 'title' => 'Royal Blue & Gold Laser-Cut Gate', 'desc' => 'Signature custom sliding entrance gate with royal blue architectural panels and brushed gold geometric inlays.', 'service' => 'Stainless Steel Gate' ),
  array( 'img' => 'catalog-05.jpg', 'cat' => 'gates', 'tag' => 'Security Gate', 'title' => 'Black & Gold Laser-Cut Security Gate', 'desc' => 'Heavy-duty perimeter gate with precision CNC-cut dark panels, gold highlights, and reinforced pillar mounts.', 'service' => 'Iron Gate' ),
  array( 'img' => 'catalog-01.jpg', 'cat' => 'railings', 'tag' => 'Frameless Glass', 'title' => 'Mezzanine Frameless Glass Gallery', 'desc' => 'Seamless upper-level tempered glass balustrade engineered for open-plan duplex living spaces.', 'service' => 'Frameless Glass' ),
  array( 'img' => 'catalog-09.jpg', 'cat' => 'railings', 'tag' => 'Gold Accent', 'title' => 'Gold Medallion Laser-Cut Balcony', 'desc' => 'Bespoke circular medallion laser-cut gold infill panels framed in heavy brushed stainless steel.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'hero-1.jpg', 'cat' => 'gates', 'tag' => 'Luxury Entry', 'title' => 'Brushed 304 Stainless Steel Villa Gate', 'desc' => 'Grand residential entrance gate with laser-cut architectural geometry and motorized sliding track.', 'service' => 'Stainless Steel Gate' ),
  array( 'img' => 'hero-2.jpg', 'cat' => 'railings', 'tag' => 'Staircase', 'title' => 'Mirror-Polished Stainless & Glass Staircase', 'desc' => 'Precision TIG-welded stainless steel handrails with vertical balusters and clear tempered glass panels.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'hero-3.jpg', 'cat' => 'canopies', 'tag' => 'Carport', 'title' => 'Cantilevered Steel & Polycarbonate Carport', 'desc' => 'Multi-bay structural steel truss carport with smoke-tinted UV-shielded polycarbonate roofing.', 'service' => 'Carport' ),
  array( 'img' => 'hero-4.jpg', 'cat' => 'gates', 'tag' => 'Iron Gate', 'title' => 'Ornate Wrought Iron & Gold Gate', 'desc' => 'Matte-black heavy wrought iron sliding security gate accented with brushed gold geometric details.', 'service' => 'Iron Gate' ),
  array( 'img' => 'hero-5.jpg', 'cat' => 'railings', 'tag' => 'Terrace Glass', 'title' => 'Frameless Glass Upper Terrace Balustrade', 'desc' => '12mm toughened safety glass mounted in marine-grade brushed stainless steel spigots.', 'service' => 'Frameless Glass' ),
  array( 'img' => 'service-downparlour.jpg', 'cat' => 'canopies', 'tag' => 'Downparlour', 'title' => 'Curved Royal-Blue Downparlour Canopy', 'desc' => 'Custom arched polycarbonate porch & window awning supported by powder-coated steel brackets.', 'service' => 'Downparlour Canopy' ),
  array( 'img' => 'hero-6.jpg', 'cat' => 'craft', 'tag' => 'Scaffolding', 'title' => 'Commercial Galvanized Steel Scaffolding', 'desc' => 'High-load tubular and H-frame steel scaffolding erected cleanly for multi-story construction.', 'service' => 'Scaffolding' ),
  array( 'img' => 'service-workshop.jpg', 'cat' => 'craft', 'tag' => 'Workshop', 'title' => 'Precision TIG-Welding Craftsmanship', 'desc' => 'Master fabricators welding and polishing Grade 304/316 stainless steel balustrades in our workshop.', 'service' => 'Stainless Steel Railings' ),
);
?>

  <section class="page-hero" style="background-image: url('<?php echo esc_url( $img_uri . '/catalog-03.jpg' ); ?>');">
    <div class="container">
      <span class="section-eyebrow">High-Resolution Project Showcase</span>
      <h1>Real Project Gallery &amp; Custom Designs</h1>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="filter-tabs" role="tablist" aria-label="Filter Gallery">
        <button type="button" class="filter-tab active" data-filter="all">All Projects (12)</button>
        <button type="button" class="filter-tab" data-filter="gates">Gates</button>
        <button type="button" class="filter-tab" data-filter="railings">Railings &amp; Glass</button>
        <button type="button" class="filter-tab" data-filter="canopies">Carports &amp; Canopies</button>
        <button type="button" class="filter-tab" data-filter="craft">Workshop &amp; Scaffolding</button>
      </div>

      <div class="cards-grid">
        <?php foreach ( $catalog_items as $item ) : ?>
          <?php $img_src = $img_uri . '/' . $item['img']; ?>
          <article class="design-card" data-category="<?php echo esc_attr( $item['cat'] ); ?>">
            <div class="design-card-media">
              <img src="<?php echo esc_url( $img_src ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" />
              <span class="design-card-tag"><?php echo esc_html( $item['tag'] ); ?></span>
              <button type="button" class="gallery-zoom-btn" data-lightbox-img="<?php echo esc_url( $img_src ); ?>" data-lightbox-title="<?php echo esc_attr( $item['title'] ); ?>" data-lightbox-tag="<?php echo esc_attr( $item['tag'] ); ?>" data-lightbox-service="<?php echo esc_attr( $item['service'] ); ?>" aria-label="Zoom image">&#128269;</button>
            </div>
            <div class="design-card-body">
              <h3><?php echo esc_html( $item['title'] ); ?></h3>
              <p><?php echo esc_html( $item['desc'] ); ?></p>
              <div class="design-card-footer">
                <button type="button" class="btn btn-primary btn-sm" data-open-booking data-service="<?php echo esc_attr( $item['service'] ); ?>">Book Design</button>
                <button type="button" class="btn btn-outline btn-sm" data-lightbox-img="<?php echo esc_url( $img_src ); ?>" data-lightbox-title="<?php echo esc_attr( $item['title'] ); ?>" data-lightbox-tag="<?php echo esc_attr( $item['tag'] ); ?>" data-lightbox-service="<?php echo esc_attr( $item['service'] ); ?>">Zoom</button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Gallery Lightbox Modal -->
  <div class="lightbox-backdrop" id="galleryLightbox" role="dialog" aria-modal="true" aria-labelledby="lightboxTitle">
    <div class="lightbox-card">
      <button type="button" class="modal-close" aria-label="Close lightbox">&times;</button>
      <img id="lightboxImg" src="" alt="" />
      <div class="lightbox-body">
        <div>
          <span class="section-eyebrow" id="lightboxTag" style="margin-bottom:6px;">Project</span>
          <h3 id="lightboxTitle" style="font-size:1.3rem;"></h3>
        </div>
        <button type="button" class="btn btn-primary btn-sm" id="lightboxBookBtn" data-service="">Book This Design</button>
      </div>
    </div>
  </div>

<?php get_footer(); ?>
