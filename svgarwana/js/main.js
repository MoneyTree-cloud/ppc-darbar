(() => {
  'use strict';

  // Interactive Tabs for Media & Floor Plans
  const tabButtons = document.querySelectorAll('.tab-btn');
  const tabPanels = document.querySelectorAll('.tab-panel');
  tabButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-tab-target');
      tabButtons.forEach((b) => {
        const active = b === btn;
        b.setAttribute('aria-selected', active ? 'true' : 'false');
        b.setAttribute('tabindex', active ? '0' : '-1');
        b.classList.toggle('bg-primary', active);
        b.classList.toggle('text-on-primary', active);
        b.classList.toggle('bg-transparent', !active);
        b.classList.toggle('text-on-surface-variant', !active);
        b.classList.toggle('hover:text-on-surface', !active);
      });
      tabPanels.forEach((panel) => {
        panel.hidden = panel.id !== targetId;
      });
    });
  });

  // Interactive Photo Gallery Switcher + Dynamic Caption
  const mainImg = document.getElementById('gallery-main-img');
  const captionTitle = document.getElementById('gallery-caption-title');
  const captionSub = document.getElementById('gallery-caption-sub');
  const thumbs = document.querySelectorAll('.gallery-thumb');
  thumbs.forEach((thumb) => {
    thumb.addEventListener('click', () => {
      const src = thumb.getAttribute('data-gallery-src');
      const alt = thumb.getAttribute('data-gallery-alt');
      const title = thumb.getAttribute('data-gallery-title');
      const sub = thumb.getAttribute('data-gallery-sub');
      if (mainImg && src) {
        mainImg.src = src;
        mainImg.alt = alt || '';
      }
      if (captionTitle && title) captionTitle.textContent = title;
      if (captionSub && sub) captionSub.textContent = sub;
      thumbs.forEach((t) => {
        const isCurrent = t === thumb;
        t.classList.toggle('border-2', isCurrent);
        t.classList.toggle('border-primary', isCurrent);
        t.classList.toggle('bg-surface-container-low', isCurrent);
        t.classList.toggle('border', !isCurrent);
        t.classList.toggle('border-outline-variant', !isCurrent);
        t.classList.toggle('bg-surface', !isCurrent);
      });
    });
  });

  // Enquiry Pop-Up Modal Logic
  const modal = document.getElementById('enquiry-modal');
  const modalHeading = document.getElementById('modal-heading');
  const modalSelect = document.getElementById('modal-space-select');
  const closeModalBtn = document.getElementById('close-enquiry-modal');
  const modalForm = document.getElementById('modal-enquiry-form');
  let lastTrigger = null;

  function resetStatus(form) {
    form.querySelectorAll('[role="status"], [role="alert"]').forEach((el) => { el.hidden = true; });
  }

  function openModal(btn) {
    const title = btn.getAttribute('data-open-enquiry');
    const config = btn.getAttribute('data-space-select');
    if (modalHeading && title) modalHeading.textContent = title;
    if (modalSelect && config) modalSelect.value = config;
    if (modalForm) resetStatus(modalForm);
    lastTrigger = btn;
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    const first = modal.querySelector('input:not([type="hidden"]):not([name="website"])');
    if (first) first.focus();
  }

  function closeModal() {
    modal.hidden = true;
    document.body.style.overflow = '';
    if (lastTrigger) lastTrigger.focus();
  }

  if (modal) {
    document.querySelectorAll('.open-enquiry-btn').forEach((btn) => {
      btn.addEventListener('click', () => openModal(btn));
    });
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !modal.hidden) closeModal();
    });
  }

  // Lead forms: submit to process-form.php via AJAX (JSON response from the
  // shared lead handler). Without JS the form posts normally and the result is
  // flashed back into the #enquiry section.
  document.querySelectorAll('form[data-lead-form]').forEach((form) => {
    const success = form.querySelector('[role="status"]');
    const error = form.querySelector('[role="alert"]');
    const submit = form.querySelector('button[type="submit"]');
    const submitLabel = submit ? submit.querySelector('span') : null;
    const defaultLabel = submitLabel ? submitLabel.textContent : '';

    function show(el, message) {
      if (!el) return;
      const text = el.querySelector('[data-message]');
      if (text && message) text.textContent = message;
      el.hidden = false;
    }

    const phone = form.querySelector('input[name="phone"]');
    if (phone) {
      phone.addEventListener('input', () => {
        phone.value = phone.value.replace(/\D+/g, '').slice(0, 10);
      });
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (form.dataset.busy === '1') return;
      resetStatus(form);
      form.dataset.busy = '1';
      if (submit) submit.disabled = true;
      if (submitLabel) submitLabel.textContent = 'Submitting…';

      try {
        const res = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
          credentials: 'same-origin',
        });
        const data = await res.json().catch(() => null);
        if (data && data.success) {
          show(success, data.message);
          form.reset();
        } else {
          show(error, (data && data.message) || 'Something went wrong. Please try again or call us.');
        }
      } catch (err) {
        show(error, 'Network error. Please check your connection and try again.');
      } finally {
        form.dataset.busy = '';
        if (submit) submit.disabled = false;
        if (submitLabel) submitLabel.textContent = defaultLabel;
      }
    });
  });

  // Interactive FAQ Accordion (Single Open at a Time, Smooth CSS Grid)
  const faqButtons = document.querySelectorAll('.faq-toggle');
  faqButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const currentItem = btn.closest('.faq-item');
      const willOpen = btn.getAttribute('aria-expanded') !== 'true';
      faqButtons.forEach((otherBtn) => {
        otherBtn.setAttribute('aria-expanded', 'false');
        const otherItem = otherBtn.closest('.faq-item');
        if (otherItem) otherItem.classList.remove('is-open');
      });
      if (willOpen && currentItem) {
        btn.setAttribute('aria-expanded', 'true');
        currentItem.classList.add('is-open');
      }
    });
  });
})();
