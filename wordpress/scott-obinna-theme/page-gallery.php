<?php
/**
 * Template Name: Gallery Page
 * Description: 16-project photo catalog & lightbox for Scott Obinna Architectural Metal Works.
 */
get_header();
$img_uri = get_template_directory_uri() . '/assets/images';

$catalog_items = array(
  array( 'img' => 'catalog-01.jpg', 'cat' => 'glass balcony', 'tag' => 'Frameless Glass', 'title' => 'Mezzanine Frameless Glass Gallery', 'desc' => 'Seamless upper-level tempered glass balustrade engineered for open-plan duplex living spaces.', 'service' => 'Frameless Glass' ),
  array( 'img' => 'catalog-02.jpg', 'cat' => 'glass staircase', 'tag' => 'Glass & Steel', 'title' => 'Glass & Stainless Marble Staircase', 'desc' => 'Custom clear tempered glass panels paired with mirror-polished stainless handrails on dark marble treads.', 'service' => 'Frameless Glass' ),
  array( 'img' => 'catalog-03.jpg', 'cat' => 'gates', 'tag' => 'Stainless Gate', 'title' => 'Royal Blue & Gold Laser-Cut Gate', 'desc' => 'Signature custom sliding entrance gate with royal blue architectural panels and brushed gold geometric inlays.', 'service' => 'Stainless Steel Gate' ),
  array( 'img' => 'catalog-04.jpg', 'cat' => 'glass staircase', 'tag' => 'Frameless', 'title' => 'Minimalist Frameless Glass Staircase', 'desc' => '12mm toughened glass stair enclosure with slim matte-black top cap rail for crisp modern lines.', 'service' => 'Frameless Glass' ),
  array( 'img' => 'catalog-05.jpg', 'cat' => 'gates', 'tag' => 'Security Gate', 'title' => 'Black & Gold Laser-Cut Security Gate', 'desc' => 'Heavy-duty perimeter gate with precision CNC-cut dark panels, gold highlights, and reinforced pillar mounts.', 'service' => 'Iron Gate' ),
  array( 'img' => 'catalog-06.jpg', 'cat' => 'staircase', 'tag' => 'Stainless Steel', 'title' => 'Classic Vertical-Baluster Staircase', 'desc' => 'Bright mirror-finish Grade 304 stainless steel handrail with heavy-gauge vertical balusters and ball finials.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'catalog-07.jpg', 'cat' => 'balcony', 'tag' => 'Balcony', 'title' => 'Curved-Wave Stainless Balcony Railing', 'desc' => 'Architectural S-curved stainless steel balusters crafted for exterior balconies with zero-rust weather protection.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'catalog-08.jpg', 'cat' => 'balcony staircase', 'tag' => 'Porch & Steps', 'title' => 'Entrance Porch & Step Railing', 'desc' => 'Custom front-porch and step guardrail featuring decorative gold-ringed stainless balusters.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'catalog-09.jpg', 'cat' => 'balcony', 'tag' => 'Gold Accent', 'title' => 'Gold Medallion Laser-Cut Balcony', 'desc' => 'Bespoke circular medallion laser-cut gold infill panels framed in heavy brushed stainless steel.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'catalog-10.jpg', 'cat' => 'balcony', 'tag' => 'Balcony', 'title' => 'Royal Crest Stainless & Gold Railing', 'desc' => 'Double-frame stainless steel terrace railing accented with a central gold-finished ornamental motif.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'catalog-11.jpg', 'cat' => 'balcony glass', 'tag' => 'Full Facade', 'title' => 'Modern Duplex Facade Balcony System', 'desc' => 'Full-width upper terrace stainless & glass balustrade system tailored for contemporary residential facades.', 'service' => 'Frameless Glass' ),
  array( 'img' => 'catalog-12.jpg', 'cat' => 'staircase', 'tag' => 'Luxury Stair', 'title' => 'Crystal-Accent Stainless Staircase', 'desc' => 'Polished stainless steel staircase railings featuring decorative crystal-style mid-baluster collars.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'catalog-13.jpg', 'cat' => 'balcony staircase', 'tag' => 'Gold & Steel', 'title' => 'Gold & Stainless Corridor Balustrade', 'desc' => 'Long-span interior gallery guardrail finished in warm brushed gold and polished stainless steel.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'catalog-14.jpg', 'cat' => 'staircase', 'tag' => 'Modern Stair', 'title' => 'Geometric Black & Gold Staircase', 'desc' => 'Contemporary dark-tread staircase fitted with sleek black-and-gold architectural metal balusters.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'catalog-15.jpg', 'cat' => 'staircase', 'tag' => 'Multi-Level', 'title' => 'Multi-Level Classic Stainless Staircase', 'desc' => 'Continuous multi-flight stainless steel staircase system with precision-curved landing turns.', 'service' => 'Stainless Steel Railings' ),
  array( 'img' => 'catalog-16.jpg', 'cat' => 'staircase', 'tag' => 'Horizontal Bar', 'title' => 'Horizontal-Bar Stainless Staircase', 'desc' => 'Clean minimalist horizontal-tube stainless steel railing for modern residential and office staircases.', 'service' => 'Stainless Steel Railings' ),
);
?>

  <section class="page-hero" style="background-image: url('<?php echo esc_url( $img_uri . '/catalog-03.jpg' ); ?>');">
    <div class="container">
      <span class="section-eyebrow">Completed Installations Catalog</span>
      <h1>Real Project Gallery &amp; Custom Designs</h1>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="filter-tabs" role="tablist" aria-label="Filter Gallery">
        <button type="button" class="filter-tab active" data-filter="all">All Projects (16)</button>
        <button type="button" class="filter-tab" data-filter="staircase">Staircase Railings</button>
        <button type="button" class="filter-tab" data-filter="balcony">Balcony &amp; Terrace</button>
        <button type="button" class="filter-tab" data-filter="gates">Gates</button>
        <button type="button" class="filter-tab" data-filter="glass">Frameless Glass</button>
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
