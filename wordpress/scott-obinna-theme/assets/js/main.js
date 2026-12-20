/* ==========================================================================
   Scott Obinna Metal & Architectural Fabrication — Interactive Scripts
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  initMobileNav();
  initHeroSlider();
  initServiceFilters();
  initBookingModal();
  initForms();
  initAIChatbot();
  initWhatsAppAIChat();
  initScrollControls();
  initAnimationsAndInteractivity();
  initGalleryLightbox();
});

/* --------------------------------------------------------------------------
   1. Mobile Navigation Drawer
   -------------------------------------------------------------------------- */
function initMobileNav() {
  const hamburger = document.getElementById('hamburgerBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  if (!hamburger || !mobileMenu) return;

  hamburger.addEventListener('click', () => {
    const isOpen = mobileMenu.classList.toggle('open');
    hamburger.setAttribute('aria-expanded', String(isOpen));
  });

  mobileMenu.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
      hamburger.setAttribute('aria-expanded', 'false');
    });
  });
}

/* --------------------------------------------------------------------------
   2. 6-Slide Hero Slideshow
   -------------------------------------------------------------------------- */
function initHeroSlider() {
  const slider = document.getElementById('heroSlider');
  if (!slider) return;

  const slides = Array.from(slider.querySelectorAll('.hero-slide'));
  const dots = Array.from(slider.querySelectorAll('.hero-dot'));
  const prevBtn = slider.querySelector('.hero-prev');
  const nextBtn = slider.querySelector('.hero-next');

  if (slides.length === 0) return;

  let current = 0;
  let timer = null;
  const INTERVAL = 5500;

  function goTo(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle('active', i === current));
    dots.forEach((dot, i) => dot.classList.toggle('active', i === current));
  }

  function next() {
    goTo(current + 1);
  }

  function prev() {
    goTo(current - 1);
  }

  function startAuto() {
    stopAuto();
    timer = setInterval(next, INTERVAL);
  }

  function stopAuto() {
    if (timer) clearInterval(timer);
  }

  if (prevBtn) prevBtn.addEventListener('click', () => { prev(); startAuto(); });
  if (nextBtn) nextBtn.addEventListener('click', () => { next(); startAuto(); });

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      goTo(i);
      startAuto();
    });
  });

  slider.addEventListener('mouseenter', stopAuto);
  slider.addEventListener('mouseleave', startAuto);

  // Touch swipe support
  let touchStartX = 0;
  slider.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
  }, { passive: true });

  slider.addEventListener('touchend', (e) => {
    const diff = e.changedTouches[0].screenX - touchStartX;
    if (Math.abs(diff) > 45) {
      if (diff < 0) next();
      else prev();
      startAuto();
    }
  }, { passive: true });

  goTo(0);
  startAuto();
}

/* --------------------------------------------------------------------------
   3. Services Category Filter
   -------------------------------------------------------------------------- */
function initServiceFilters() {
  const tabs = document.querySelectorAll('.filter-tab');
  const cards = document.querySelectorAll('.design-card[data-category]');
  if (!tabs.length || !cards.length) return;

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const filter = tab.dataset.filter;
      tabs.forEach((t) => t.classList.remove('active'));
      tab.classList.add('active');

      cards.forEach((card) => {
        const categories = (card.dataset.category || '').split(' ');
        const match = filter === 'all' || categories.includes(filter);
        card.style.display = match ? 'flex' : 'none';
      });
    });
  });
}

/* --------------------------------------------------------------------------
   4. Booking Modal
   -------------------------------------------------------------------------- */
function openBookingModal(preselectService = '') {
  const backdrop = document.getElementById('bookingModal');
  if (!backdrop) return;
  backdrop.classList.add('open');
  document.body.style.overflow = 'hidden';

  const serviceSelect = backdrop.querySelector('#modalService');
  if (serviceSelect && preselectService) {
    const option = Array.from(serviceSelect.options).find(
      (opt) => opt.value.toLowerCase() === preselectService.toLowerCase()
    );
    if (option) serviceSelect.value = option.value;
  }
}

function closeBookingModal() {
  const backdrop = document.getElementById('bookingModal');
  if (!backdrop) return;
  backdrop.classList.remove('open');
  document.body.style.overflow = '';
}

function initBookingModal() {
  const backdrop = document.getElementById('bookingModal');
  if (!backdrop) return;

  document.querySelectorAll('[data-open-booking]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      openBookingModal(btn.dataset.service || '');
    });
  });

  const closeBtn = backdrop.querySelector('.modal-close');
  if (closeBtn) closeBtn.addEventListener('click', closeBookingModal);

  backdrop.addEventListener('click', (e) => {
    if (e.target === backdrop) closeBookingModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && backdrop.classList.contains('open')) {
      closeBookingModal();
    }
  });
}

/* --------------------------------------------------------------------------
   5. Booking & Contact Form Submissions
   -------------------------------------------------------------------------- */
function initForms() {
  const modalForm = document.getElementById('modalBookingForm');
  if (modalForm) {
    modalForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = modalForm.querySelector('#modalName').value.trim();
      const phone = modalForm.querySelector('#modalPhone').value.trim();
      const emailEl = modalForm.querySelector('#modalEmail');
      const email = emailEl ? emailEl.value.trim() : '';
      const service = modalForm.querySelector('#modalService').value;
      const date = modalForm.querySelector('#modalDate').value;
      const address = modalForm.querySelector('#modalAddress').value.trim();
      const notes = modalForm.querySelector('#modalNotes').value.trim();
      const feedback = document.getElementById('modalBookingFeedback');
      const submitBtn = modalForm.querySelector('button[type="submit"]');

      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Sending...'; }

      let refCode = 'SO-' + Math.floor(100000 + Math.random() * 900000);
      let emailNote = '';

      if (typeof scottObinnaAjax !== 'undefined' && scottObinnaAjax.ajaxurl) {
        try {
          const body = new URLSearchParams({
            action: 'scott_obinna_submit_booking',
            nonce: scottObinnaAjax.nonce,
            name, phone, email, service, date, address, notes
          });
          const res = await fetch(scottObinnaAjax.ajaxurl, { method: 'POST', body });
          const json = await res.json();
          if (json && json.success && json.data) {
            refCode = json.data.ref || refCode;
            if (json.data.visitor_sent) {
              emailNote = ` A confirmation email has been sent to <strong>${escapeHtml(email)}</strong>.`;
            }
          }
        } catch (err) {
          console.error('Booking AJAX error:', err);
        }
      }

      if (feedback) {
        feedback.innerHTML = `
          <strong>Site Inspection Booked! (Ref: ${escapeHtml(refCode)})</strong><br>
          Thank you, <strong>${escapeHtml(name)}</strong>. Our fabrication engineer will call <strong>${escapeHtml(phone)}</strong> to confirm your <strong>${escapeHtml(service)}</strong> measurement appointment${date ? ` for <strong>${escapeHtml(date)}</strong>` : ''}.${emailNote} Need urgent help? Call <a href="tel:09063849557" style="text-decoration:underline;font-weight:700;">0906 384 9557</a>.
        `;
        feedback.classList.add('show');
      }
      if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Confirm Inspection Booking'; }
      modalForm.reset();
    });
  }

  const contactForm = document.getElementById('contactInquiryForm');
  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = contactForm.querySelector('#contactName').value.trim();
      const phone = contactForm.querySelector('#contactPhone').value.trim();
      const email = contactForm.querySelector('#contactEmail').value.trim();
      const service = contactForm.querySelector('#contactService').value;
      const location = contactForm.querySelector('#contactLocation').value.trim();
      const message = contactForm.querySelector('#contactMessage').value.trim();
      const feedback = document.getElementById('contactFormFeedback');
      const submitBtn = contactForm.querySelector('button[type="submit"]');

      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Sending...'; }

      let ticket = 'INQ-' + Math.floor(10000 + Math.random() * 90000);
      let emailNote = '';

      if (typeof scottObinnaAjax !== 'undefined' && scottObinnaAjax.ajaxurl) {
        try {
          const body = new URLSearchParams({
            action: 'scott_obinna_submit_contact',
            nonce: scottObinnaAjax.nonce,
            name, phone, email, service, location, message
          });
          const res = await fetch(scottObinnaAjax.ajaxurl, { method: 'POST', body });
          const json = await res.json();
          if (json && json.success && json.data) {
            ticket = json.data.ticket || ticket;
            if (json.data.visitor_sent) {
              emailNote = ` A confirmation email has been sent to <strong>${escapeHtml(email)}</strong>.`;
            }
          }
        } catch (err) {
          console.error('Contact AJAX error:', err);
        }
      }

      if (feedback) {
        feedback.innerHTML = `
          <strong>Quote Request Received! (Ticket: ${escapeHtml(ticket)})</strong><br>
          Thank you, <strong>${escapeHtml(name)}</strong>. We have received your inquiry for <strong>${escapeHtml(service)}</strong> and will reach out shortly with pricing and design options.${emailNote} Direct lines: <strong>0906 384 9557</strong> / <strong>0913 763 2685</strong>.
        `;
        feedback.classList.add('show');
      }
      if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Send Quote Request'; }
      contactForm.reset();
    });
  }
}

/* --------------------------------------------------------------------------
   6. Scott AI Chatbot Agent
   -------------------------------------------------------------------------- */
function initAIChatbot() {
  const launcher = document.getElementById('chatbotLauncher');
  const win = document.getElementById('chatbotWindow');
  const closeBtn = document.getElementById('chatbotClose');
  const messagesEl = document.getElementById('chatbotMessages');
  const inputEl = document.getElementById('chatbotInput');
  const sendBtn = document.getElementById('chatbotSend');
  const chips = document.querySelectorAll('.chat-chip');

  if (!launcher || !win || !messagesEl) return;

  launcher.addEventListener('click', () => {
    const waWin = document.getElementById('waChatWindow');
    if (waWin) waWin.classList.remove('open');
    win.classList.toggle('open');
    if (win.classList.contains('open') && inputEl) inputEl.focus();
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', () => win.classList.remove('open'));
  }

  function addMessage(html, sender = 'bot') {
    const div = document.createElement('div');
    div.className = `chat-msg ${sender}`;
    div.innerHTML = html;
    messagesEl.appendChild(div);
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  function getBotReply(rawText) {
    const text = rawText.toLowerCase();

    if (text.includes('book') || text.includes('inspection') || text.includes('measure') || text.includes('appointment')) {
      return `We offer <strong>free site measurements & design consultations</strong>! You can <button type="button" onclick="openBookingModal()" style="color:#d97706;font-weight:700;text-decoration:underline;">open the Booking Form here</button> or call <strong>0906 384 9557</strong>.`;
    }

    if (text.includes('stainless') && text.includes('gate')) {
      return `Our <strong>Custom Stainless Steel Gates</strong> are built from heavy-gauge Grade 304/316 anti-rust stainless steel with laser-cut or mirror-polished bars, compatible with automated sliding/swing motors. Typical fabrication takes 7–14 days after site measurement.`;
    }

    if (text.includes('stainless') || text.includes('railing') || text.includes('staircase') || text.includes('balustrade')) {
      return `We fabricate mirror-finish and brushed <strong>304/316 Stainless Steel Railings & Staircases</strong> (with vertical/horizontal balusters or tempered glass inserts). Zero rust, zero repainting, and precision TIG-welded joints.`;
    }

    if (text.includes('iron') || text.includes('wrought')) {
      return `Our <strong>Wrought Iron & Security Gates</strong> combine reinforced steel frames, decorative scrollwork or modern laser-cut patterns, anti-rust primer, and automotive-grade weatherproof coatings. Ideal for residential estates and commercial compounds.`;
    }

    if (text.includes('carport') || text.includes('downparlour') || text.includes('parlour') || text.includes('canopy') || text.includes('awning')) {
      return `We engineer <strong>Steel & Polycarbonate Carports</strong> (1-car to 6+ car spans) and <strong>Downparlour Canopies / Porch Awnings</strong> using UV-protected tinted polycarbonate sheets and galvanized steel trusses—keeping vehicles and entrances cool and rain-free.`;
    }

    if (text.includes('frameless') || text.includes('glass')) {
      return `Our <strong>Frameless Glass Balustrades & Partitions</strong> use 10mm–12mm toughened safety glass anchored with marine-grade stainless steel spigots or U-channels—perfect for luxury balconies, staircases, and terraces.`;
    }

    if (text.includes('scaffold')) {
      return `We supply, fabricate, and install <strong>Heavy-Duty Steel Scaffolding</strong> for multi-story residential and commercial construction—engineered for maximum load safety and fast site assembly.`;
    }

    if (text.includes('price') || text.includes('cost') || text.includes('quote') || text.includes('how much')) {
      return `Pricing depends on dimensions, material grade (e.g., Grade 304 stainless vs. wrought iron), and design complexity. Send your dimensions on our <a href="contact.html" style="color:#0284c7;font-weight:700;text-decoration:underline;">Contact Page</a> or <button type="button" onclick="openBookingModal()" style="color:#d97706;font-weight:700;text-decoration:underline;">book a free measurement</button> for an exact quote!`;
    }

    if (text.includes('phone') || text.includes('call') || text.includes('number') || text.includes('contact') || text.includes('location')) {
      return `You can reach <strong>Scott Obinna</strong> directly on:<br>📞 <a href="tel:09063849557" style="color:#0284c7;font-weight:700;">0906 384 9557</a><br>📞 <a href="tel:09137632685" style="color:#0284c7;font-weight:700;">0913 763 2685</a><br>Mon–Sat, 8:00 AM – 6:00 PM.`;
    }

    return `Thanks for reaching out to <strong>Scott Obinna</strong>! I can help with <strong>Stainless Steel Railings, Stainless & Iron Gates, Carports, Downparlour Canopies, Frameless Glass, and Scaffolding</strong>. Ask me about materials, turnaround times, or <button type="button" onclick="openBookingModal()" style="color:#d97706;font-weight:700;text-decoration:underline;">book a free site inspection</button>.`;
  }

  function handleSend(text) {
    const clean = text.trim();
    if (!clean) return;
    addMessage(escapeHtml(clean), 'user');
    if (inputEl) inputEl.value = '';
    setTimeout(() => {
      addMessage(getBotReply(clean), 'bot');
    }, 350);
  }

  if (sendBtn && inputEl) {
    sendBtn.addEventListener('click', () => handleSend(inputEl.value));
    inputEl.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        handleSend(inputEl.value);
      }
    });
  }

  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      handleSend(chip.dataset.prompt || chip.textContent);
    });
  });
}

function escapeHtml(str) {
  return str
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

/* --------------------------------------------------------------------------
   7. WhatsApp AI Chatbot Box (with Direct WhatsApp Redirect Fallback)
   -------------------------------------------------------------------------- */
function initWhatsAppAIChat() {
  const launcher = document.getElementById('waLauncher');
  const win = document.getElementById('waChatWindow');
  const closeBtn = document.getElementById('waChatClose');
  const messagesEl = document.getElementById('waMessages');
  const inputEl = document.getElementById('waInput');
  const sendBtn = document.getElementById('waSend');
  const chips = document.querySelectorAll('.wa-chip');

  if (!launcher || !win || !messagesEl) return;

  launcher.addEventListener('click', () => {
    const scottWin = document.getElementById('chatbotWindow');
    if (scottWin) scottWin.classList.remove('open');
    win.classList.toggle('open');
    if (win.classList.contains('open') && inputEl) inputEl.focus();
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', () => win.classList.remove('open'));
  }

  function addWaMsg(html, sender = 'bot') {
    const div = document.createElement('div');
    div.className = `chat-msg ${sender}`;
    div.innerHTML = html;
    messagesEl.appendChild(div);
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  function getWaReply(rawText) {
    const text = rawText.toLowerCase();

    if (text.includes('hello') || text.includes('hi') || text.includes('hey') || text.includes('good')) {
      return `Hello! Welcome to <strong>Scott Obinna</strong> on WhatsApp AI 👋. How can we help you today? You can ask about <strong>Stainless Steel, Iron Gates, Carports, Downparlour Canopies, Frameless Glass, Scaffolding</strong>, or <strong>Booking</strong>.`;
    }
    if (text.includes('book') || text.includes('inspection') || text.includes('measure')) {
      return `We provide <strong>free on-site measurements</strong>! <button type="button" onclick="openBookingModal()" style="color:#075e54;font-weight:700;text-decoration:underline;">Tap here to book your inspection</button>, or message us directly on WhatsApp.`;
    }
    if (text.includes('stainless') && text.includes('gate')) {
      return `Our <strong>Custom Stainless Steel Gates</strong> use Grade 304/316 anti-rust steel, laser-cut or bar designs, and support motorized automation (7–14 days turnaround).`;
    }
    if (text.includes('stainless') || text.includes('railing') || text.includes('staircase')) {
      return `Our <strong>Stainless Steel Railings &amp; Staircases</strong> are TIG-welded and mirror-polished or brushed satin—zero rust and built to last.`;
    }
    if (text.includes('iron') || text.includes('gate')) {
      return `We fabricate heavy-duty <strong>Wrought Iron &amp; Security Gates</strong> with anti-rust primer and weatherproof coatings for homes and estates.`;
    }
    if (text.includes('carport') || text.includes('downparlour') || text.includes('parlour') || text.includes('canopy')) {
      return `Our <strong>Carports &amp; Downparlour Canopies</strong> use UV-protected polycarbonate sheets and powder-coated steel trusses to shield cars, doors, and windows.`;
    }
    if (text.includes('frameless') || text.includes('glass')) {
      return `Our <strong>Frameless Glass Balustrades</strong> feature 10–12mm toughened safety glass with 316 stainless steel spigots or U-channels.`;
    }
    if (text.includes('scaffold')) {
      return `We supply and fabricate <strong>Heavy-Duty Galvanized Steel Scaffolding</strong> for multi-story residential and commercial projects.`;
    }
    if (text.includes('phone') || text.includes('number') || text.includes('call') || text.includes('contact')) {
      return `Call Scott Obinna directly on <strong>0906 384 9557</strong> or <strong>0913 763 2685</strong> (Mon–Sat, 8 AM – 6 PM).`;
    }

    // Fallback: redirect visitor to live WhatsApp with their question pre-filled
    const waUrl = `https://wa.me/2349063849557?text=${encodeURIComponent('Hello Scott Obinna, ' + rawText)}`;
    return `Great question! For exact custom pricing, site-specific advice, or photos of recent jobs, let me connect you directly with our lead engineer on WhatsApp:<br><a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="wa-redirect-btn">Continue on WhatsApp &rarr;</a>`;
  }

  function handleWaSend(text) {
    const clean = text.trim();
    if (!clean) return;
    addWaMsg(escapeHtml(clean), 'user');
    if (inputEl) inputEl.value = '';
    setTimeout(() => {
      addWaMsg(getWaReply(clean), 'bot');
    }, 350);
  }

  if (sendBtn && inputEl) {
    sendBtn.addEventListener('click', () => handleWaSend(inputEl.value));
    inputEl.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        handleWaSend(inputEl.value);
      }
    });
  }

  chips.forEach((chip) => {
    chip.addEventListener('click', () => handleWaSend(chip.dataset.prompt || chip.textContent));
  });
}

/* --------------------------------------------------------------------------
   8. Left-Side Scroll Up & Scroll Down Controls
   -------------------------------------------------------------------------- */
function initScrollControls() {
  const upBtn = document.getElementById('scrollUpBtn');
  const downBtn = document.getElementById('scrollDownBtn');

  if (upBtn) {
    upBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  if (downBtn) {
    downBtn.addEventListener('click', () => {
      window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' });
    });
  }
}

/* --------------------------------------------------------------------------
   9. Scroll-Reveal Animations, Reading Progress Bar & 3D Card Tilt
   -------------------------------------------------------------------------- */
function initAnimationsAndInteractivity() {
  // 1. Top reading progress bar
  const bar = document.createElement('div');
  bar.className = 'scroll-progress-bar';
  document.body.prepend(bar);

  window.addEventListener('scroll', () => {
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
    bar.style.width = pct + '%';
  }, { passive: true });

  // 2. Scroll-reveal with IntersectionObserver
  const targets = document.querySelectorAll(
    '.design-card, .feature-box, .process-step, .stat-item, .contact-card, .form-card, .cta-banner, .split-image'
  );
  targets.forEach((el, idx) => {
    el.classList.add('reveal');
    el.style.transitionDelay = `${(idx % 4) * 70}ms`;
  });

  if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );
    targets.forEach((el) => obs.observe(el));
  } else {
    targets.forEach((el) => el.classList.add('is-visible'));
  }

  // 3. Subtle 3D tilt interactivity on design cards (desktop)
  if (window.matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('.design-card').forEach((card) => {
      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        card.style.transform = `perspective(900px) rotateX(${(-y * 4).toFixed(2)}deg) rotateY(${(x * 4).toFixed(2)}deg) translateY(-6px)`;
      });
      card.addEventListener('mouseleave', () => {
        card.style.transform = '';
      });
    });
  }
}

/* --------------------------------------------------------------------------
   10. Gallery Lightbox Preview
   -------------------------------------------------------------------------- */
function initGalleryLightbox() {
  const lightbox = document.getElementById('galleryLightbox');
  if (!lightbox) return;

  const imgEl = document.getElementById('lightboxImg');
  const titleEl = document.getElementById('lightboxTitle');
  const tagEl = document.getElementById('lightboxTag');
  const bookBtn = document.getElementById('lightboxBookBtn');
  const closeBtn = lightbox.querySelector('.modal-close');

  document.querySelectorAll('[data-lightbox-img]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      if (imgEl) imgEl.src = trigger.dataset.lightboxImg || '';
      if (imgEl) imgEl.alt = trigger.dataset.lightboxTitle || 'Scott Obinna Project';
      if (titleEl) titleEl.textContent = trigger.dataset.lightboxTitle || '';
      if (tagEl) tagEl.textContent = trigger.dataset.lightboxTag || '';
      if (bookBtn) bookBtn.dataset.service = trigger.dataset.lightboxService || 'Stainless Steel Railings';
      lightbox.classList.add('open');
      document.body.style.overflow = 'hidden';
    });
  });

  function closeLightbox() {
    lightbox.classList.remove('open');
    document.body.style.overflow = '';
  }

  if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) closeLightbox();
  });
  if (bookBtn) {
    bookBtn.addEventListener('click', () => {
      closeLightbox();
      openBookingModal(bookBtn.dataset.service || '');
    });
  }
}
