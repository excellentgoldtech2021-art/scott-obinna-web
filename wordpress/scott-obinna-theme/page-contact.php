<?php
/**
 * Template Name: Contact Page
 * Description: Contact & Quote Request Page with SMTP email delivery.
 */
get_header();
$img_uri = get_template_directory_uri() . '/assets/images';
?>

  <section class="page-hero" style="background-image: url('<?php echo esc_url( $img_uri . '/hero-1.jpg' ); ?>');">
    <div class="container">
      <span class="section-eyebrow">Get In Touch</span>
      <h1>Request a Quote or Book a Site Inspection</h1>
    </div>
  </section>

  <section class="section">
    <div class="container contact-grid">
      <div style="display:flex;flex-direction:column;gap:24px;">
        <div class="contact-card">
          <h2 style="font-size:1.45rem;margin-bottom:8px;">Direct Workshop Lines</h2>
          <p style="color:var(--text-muted);font-size:0.93rem;">Speak directly with Scott Obinna's engineering and fabrication desk.</p>

          <div class="contact-info-list">
            <div class="contact-info-item"><div class="contact-info-icon">📞</div><div><strong>Primary Phone / WhatsApp</strong><br /><a href="tel:09063849557" style="color:var(--accent-blue);font-weight:700;font-size:1.05rem;">0906 384 9557</a></div></div>
            <div class="contact-info-item"><div class="contact-info-icon">📱</div><div><strong>Secondary Line</strong><br /><a href="tel:09137632685" style="color:var(--accent-blue);font-weight:700;font-size:1.05rem;">0913 763 2685</a></div></div>
            <div class="contact-info-item"><div class="contact-info-icon">🕒</div><div><strong>Workshop &amp; Site Hours</strong><br /><span style="color:var(--text-muted);font-size:0.92rem;">Monday – Saturday: 8:00 AM – 6:00 PM</span></div></div>
            <div class="contact-info-item"><div class="contact-info-icon">📐</div><div><strong>On-Site Measurements</strong><br /><span style="color:var(--text-muted);font-size:0.92rem;">Available across residential estates &amp; commercial sites</span></div></div>
          </div>

          <div style="margin-top:26px;padding-top:20px;border-top:1px solid var(--border-light);">
            <button type="button" class="btn btn-primary" style="width:100%;" data-open-booking>Book Free Site Inspection Now</button>
          </div>
        </div>
      </div>

      <div class="form-card">
        <span class="section-eyebrow" style="margin-bottom:8px;">Project Quote Form</span>
        <h2 style="font-size:1.55rem;margin-bottom:6px;">Send Your Project Requirements</h2>
        <p style="color:var(--text-muted);font-size:0.93rem;margin-bottom:24px;">Both you and our workshop team will receive an instant email confirmation.</p>

        <form id="contactInquiryForm">
          <div class="form-grid">
            <div class="form-group">
              <label for="contactName">Full Name *</label>
              <input type="text" id="contactName" class="form-control" placeholder="Your full name" required />
            </div>
            <div class="form-group">
              <label for="contactPhone">Phone Number *</label>
              <input type="tel" id="contactPhone" class="form-control" placeholder="0906 384 9557" required />
            </div>
            <div class="form-group">
              <label for="contactEmail">Email Address (for confirmation email) *</label>
              <input type="email" id="contactEmail" class="form-control" placeholder="you@example.com" required />
            </div>
            <div class="form-group">
              <label for="contactService">Product / Service *</label>
              <select id="contactService" class="form-control" required>
                <option value="Stainless Steel Railings">Stainless Steel Railings</option>
                <option value="Stainless Steel Gate">Stainless Steel Gate</option>
                <option value="Iron Gate">Wrought Iron Gate</option>
                <option value="Carport">Carport (Steel &amp; Polycarbonate)</option>
                <option value="Downparlour Canopy">Downparlour Canopy / Awning</option>
                <option value="Frameless Glass">Frameless Glass Balustrade</option>
                <option value="Scaffolding">Steel Scaffolding</option>
                <option value="Multiple Services">Multiple Services</option>
              </select>
            </div>
            <div class="form-group full">
              <label for="contactLocation">Project Location *</label>
              <input type="text" id="contactLocation" class="form-control" placeholder="Estate, Street, City" required />
            </div>
            <div class="form-group full">
              <label for="contactMessage">Project Details &amp; Dimensions *</label>
              <textarea id="contactMessage" class="form-control" placeholder="Describe your gate width, staircase floors, carport size, or preferred finish..." required></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;margin-top:20px;">Send Quote Request</button>
        </form>
        <div class="form-feedback" id="contactFormFeedback"></div>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
