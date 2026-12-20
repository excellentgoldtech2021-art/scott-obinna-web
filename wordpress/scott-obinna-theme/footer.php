<?php
/**
 * Footer Template — Scott Obinna Architectural Metal Works
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$img_uri = get_template_directory_uri() . '/assets/images';
?>

  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="brand" style="margin-bottom:14px;">
            <img src="<?php echo esc_url( $img_uri . '/logo.svg' ); ?>" alt="Scott Obinna Logo" class="brand-logo" />
            <div class="brand-text">
              <strong>SCOTT OBINNA</strong>
              <span>Architectural Metal Works</span>
            </div>
          </div>
          <p style="font-size:0.92rem;max-width:320px;">Trusted specialists in Stainless Steel Railings, Stainless &amp; Iron Gates, Carports, Downparlour Canopies, Frameless Glass, and Construction Scaffolding.</p>
        </div>

        <div>
          <h4>Quick Links</h4>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'home' ) ); ?>">Home</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) ); ?>">Services &amp; Design Cards</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'gallery' ) ); ?>">Project Gallery</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'about' ) ); ?>">About Scott Obinna</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'contact' ) ); ?>">Contact &amp; Quote</a></li>
          </ul>
        </div>

        <div>
          <h4>Core Services</h4>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#stainless-railings' ); ?>">Stainless Steel Railings</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#stainless-gates' ); ?>">Stainless &amp; Iron Gates</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#carports' ); ?>">Carports &amp; Downparlour</a></li>
            <li><a href="<?php echo esc_url( scott_obinna_page_url( 'services' ) . '#frameless' ); ?>">Frameless Glass &amp; Scaffolding</a></li>
          </ul>
        </div>

        <div>
          <h4>Direct Contact</h4>
          <ul class="footer-links">
            <li><a href="tel:09063849557">📞 0906 384 9557</a></li>
            <li><a href="tel:09137632685">📞 0913 763 2685</a></li>
            <li>Mon – Sat: 8:00 AM – 6:00 PM</li>
            <li><button type="button" style="color:#f59e0b;font-weight:600;" data-open-booking>Book Site Inspection &rarr;</button></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Scott Obinna Metal &amp; Architectural Fabrication. All rights reserved.</span>
        <span>Crafted for strength, precision &amp; architectural beauty.</span>
      </div>
    </div>
  </footer>

  <!-- Booking Modal -->
  <div class="modal-backdrop" id="bookingModal" role="dialog" aria-modal="true" aria-labelledby="bookingModalTitle">
    <div class="modal-box">
      <button type="button" class="modal-close" aria-label="Close modal">&times;</button>
      <span class="section-eyebrow" style="margin-bottom:8px;">Free Site Consultation</span>
      <h2 id="bookingModalTitle" style="font-size:1.55rem;margin-bottom:6px;">Book a Site Measurement</h2>
      <p style="color:var(--text-muted);font-size:0.92rem;margin-bottom:20px;">Our fabrication engineer will visit your site, take exact measurements, and send you a confirmation email.</p>

      <form id="modalBookingForm">
        <div class="form-grid">
          <div class="form-group">
            <label for="modalName">Full Name *</label>
            <input type="text" id="modalName" class="form-control" placeholder="e.g. Chinedu Okafor" required />
          </div>
          <div class="form-group">
            <label for="modalPhone">Phone Number *</label>
            <input type="tel" id="modalPhone" class="form-control" placeholder="e.g. 0803 123 4567" required />
          </div>
          <div class="form-group full">
            <label for="modalEmail">Email Address (for confirmation email) *</label>
            <input type="email" id="modalEmail" class="form-control" placeholder="you@example.com" required />
          </div>
          <div class="form-group">
            <label for="modalService">Service Needed *</label>
            <select id="modalService" class="form-control" required>
              <option value="Stainless Steel Railings">Stainless Steel Railings</option>
              <option value="Stainless Steel Gate">Stainless Steel Gate</option>
              <option value="Iron Gate">Wrought Iron Gate</option>
              <option value="Carport">Steel &amp; Polycarbonate Carport</option>
              <option value="Downparlour Canopy">Downparlour Canopy / Awning</option>
              <option value="Frameless Glass">Frameless Glass Balustrade</option>
              <option value="Scaffolding">Construction Scaffolding</option>
            </select>
          </div>
          <div class="form-group">
            <label for="modalDate">Preferred Inspection Date</label>
            <input type="date" id="modalDate" class="form-control" />
          </div>
          <div class="form-group full">
            <label for="modalAddress">Site Location / Address *</label>
            <input type="text" id="modalAddress" class="form-control" placeholder="Street, Estate, or City" required />
          </div>
          <div class="form-group full">
            <label for="modalNotes">Project Details (Optional)</label>
            <textarea id="modalNotes" class="form-control" style="min-height:80px;" placeholder="Approximate gate width, number of cars for carport, staircase floors..."></textarea>
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:18px;">Confirm Inspection Booking</button>
      </form>
      <div class="form-feedback" id="modalBookingFeedback"></div>
    </div>
  </div>

  <!-- Left-Side Scroll Up / Down Controls -->
  <div class="scroll-controls-left" aria-label="Page Scroll Controls">
    <button type="button" class="scroll-btn" id="scrollUpBtn" aria-label="Scroll to top" title="Scroll Up">&#8593;</button>
    <button type="button" class="scroll-btn" id="scrollDownBtn" aria-label="Scroll to bottom" title="Scroll Down">&#8595;</button>
  </div>

  <!-- Right-Side Stacked Chat Launchers (WhatsApp AI + Scott AI) -->
  <div class="floating-right-stack">
    <button type="button" class="whatsapp-launcher" id="waLauncher" aria-label="Open WhatsApp AI Chat">
      <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3C8.82 3 3 8.82 3 16c0 2.29.6 4.53 1.74 6.5L3 29l6.68-1.71A12.94 12.94 0 0 0 16 29c7.18 0 13-5.82 13-13S23.18 3 16 3zm0 23.62c-2.08 0-4.11-.56-5.88-1.62l-.42-.25-3.96 1.01 1.06-3.86-.27-.44A10.56 10.56 0 0 1 5.38 16C5.38 10.14 10.14 5.38 16 5.38S26.62 10.14 26.62 16 21.86 26.62 16 26.62zm5.8-7.92c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1 1.24-.18.21-.37.24-.69.08-.32-.16-1.34-.49-2.55-1.57-.94-.84-1.58-1.88-1.76-2.2-.18-.32-.02-.49.14-.65.14-.14.32-.37.48-.55.16-.18.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.71-1.72-.98-2.35-.26-.62-.52-.54-.71-.55h-.61c-.21 0-.55.08-.84.4-.29.32-1.11 1.08-1.11 2.64s1.14 3.06 1.3 3.27c.16.21 2.24 3.42 5.43 4.8.76.33 1.35.52 1.81.67.76.24 1.45.21 2 .13.61-.09 1.88-.77 2.14-1.51.26-.74.26-1.38.18-1.51-.08-.13-.29-.21-.61-.37z"/></svg>
      <span class="whatsapp-float-text">WhatsApp AI</span>
    </button>

    <button type="button" class="chatbot-launcher" id="chatbotLauncher" aria-label="Open Scott AI Assistant">
      <span class="chatbot-pulse"></span>
      <span>💬</span>
      <span class="chatbot-launcher-text">Ask Scott AI</span>
    </button>
  </div>

  <!-- WhatsApp AI Chat Box -->
  <div class="chatbot-window wa-chat-window" id="waChatWindow" aria-label="WhatsApp AI Customer Chat">
    <div class="chatbot-header">
      <div class="chatbot-header-info">
        <img src="<?php echo esc_url( $img_uri . '/logo.svg' ); ?>" alt="Scott Obinna Logo" class="chatbot-logo" />
        <div>
          <h4>Scott Obinna WhatsApp AI</h4>
          <span>Instant Replies &amp; Live Redirect</span>
        </div>
      </div>
      <button type="button" id="waChatClose" style="color:#fff;font-size:1.3rem;" aria-label="Close WhatsApp chat">&times;</button>
    </div>
    <div class="chatbot-messages" id="waMessages">
      <div class="chat-msg bot">
        Hi there! 👋 I'm the <strong>Scott Obinna WhatsApp AI</strong>. Ask me about our gates, railings, carports, downparlour canopies, frameless glass, or scaffolding—and if you need custom help, I'll connect you straight to WhatsApp!
      </div>
    </div>
    <div class="chat-quick-chips">
      <button type="button" class="chat-chip wa-chip" data-prompt="Tell me about Stainless Steel Gates">Stainless Gates</button>
      <button type="button" class="chat-chip wa-chip" data-prompt="Book a site inspection">Book Visit</button>
      <button type="button" class="chat-chip wa-chip" data-prompt="Custom quote request">Custom Quote</button>
    </div>
    <div class="chatbot-input-bar">
      <input type="text" id="waInput" placeholder="Type a WhatsApp message..." aria-label="WhatsApp AI message" />
      <button type="button" class="chatbot-send" id="waSend">Send</button>
    </div>
  </div>

  <!-- Scott AI Chatbot Agent -->
  <div class="chatbot-window" id="chatbotWindow" aria-label="Scott AI Fabrication Assistant">
    <div class="chatbot-header">
      <div class="chatbot-header-info">
        <img src="<?php echo esc_url( $img_uri . '/logo.svg' ); ?>" alt="Scott Obinna Logo" class="chatbot-logo" />
        <div>
          <h4>Scott AI Assistant</h4>
          <span>Fabrication, Quotes &amp; Booking</span>
        </div>
      </div>
      <button type="button" id="chatbotClose" style="color:#fff;font-size:1.3rem;" aria-label="Close chat">&times;</button>
    </div>
    <div class="chatbot-messages" id="chatbotMessages">
      <div class="chat-msg bot">
        Welcome to <strong>Scott Obinna</strong>! 👋 Ask me about <strong>Stainless Steel Railings, Iron &amp; Stainless Gates, Carports, Downparlour Canopies, Frameless Glass, or Scaffolding</strong>—or book a free site measurement.
      </div>
    </div>
    <div class="chat-quick-chips">
      <button type="button" class="chat-chip" data-prompt="Tell me about Stainless Steel Gates">Stainless Gates</button>
      <button type="button" class="chat-chip" data-prompt="Carport & Downparlour info">Carports &amp; Downparlour</button>
      <button type="button" class="chat-chip" data-prompt="Book a site inspection">Book Inspection</button>
      <button type="button" class="chat-chip" data-prompt="What are your phone numbers?">Phone Numbers</button>
    </div>
    <div class="chatbot-input-bar">
      <input type="text" id="chatbotInput" placeholder="Ask about gates, railings, quotes..." aria-label="Chat message" />
      <button type="button" class="chatbot-send" id="chatbotSend">Send</button>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>
