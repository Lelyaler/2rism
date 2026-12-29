document.addEventListener('DOMContentLoaded', () => {
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
  const lang = document.documentElement.lang === 'ru' ? 'ru' : 'en';
  const langPrefix = lang === 'ru' ? '/ru' : '';

  // Toast notifications
  const toastContainer = document.getElementById('toast-container');
  function showToast(message) {
    if (!toastContainer) return;
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    toastContainer.appendChild(toast);
    setTimeout(() => toast.remove(), 3900);
  }
  window.showToast = showToast;

  // Custom selects & Date picker
  if (typeof customSelect === 'function') {
    const heroSelects = document.querySelectorAll('#search-form select');
    if (heroSelects.length) customSelect(heroSelects);
  }

  document.querySelectorAll('#date, #booking-checkin').forEach((dateInput) => {
    if (typeof easepick !== 'undefined') {
      try {
        new easepick.create({
          element: dateInput,
          css: ['https://cdn.jsdelivr.net/npm/@easepick/bundle@1.2.1/dist/index.css'],
          zIndex: 120,
          format: 'YYYY-MM-DD',
        });
      } catch (err) {
        console.warn('Easepick init skipped', err);
      }
    }
  });

  // Sticky Nav + Back to Top
  const nav = document.querySelector('.nav');
  const backToTopBtn = document.getElementById('btn-back-to-top');
  function handleScroll() {
    const y = window.scrollY;
    if (nav) nav.classList.toggle('is-scrolled', y > 40);
    if (backToTopBtn) backToTopBtn.classList.toggle('is-visible', y > 420);
  }
  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();
  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // Mobile Nav Drawer (with hamburger icon animation + Escape key)
  const navBtn = document.querySelector('.nav-button');
  const menuIcon = document.querySelector('.nav-button-icon');
  const mobileNav = document.getElementById('mobile-nav');
  const navFade = document.getElementById('nav-fade');
  const closeMobileBtn = document.getElementById('btn-close-mobile-nav');
  function toggleMobileNav(open) {
    if (!mobileNav || !navFade) return;
    mobileNav.classList.toggle('mobail__nav--open', open);
    navFade.classList.toggle('mobail__nav-fade--open', open);
    if (menuIcon) menuIcon.classList.toggle('nav-button-icon--active', open);
    document.body.classList.toggle('no-scroll', open);
    mobileNav.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (navBtn) navBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (navBtn) navBtn.addEventListener('click', () => toggleMobileNav(!mobileNav?.classList.contains('mobail__nav--open')));
  if (closeMobileBtn) closeMobileBtn.addEventListener('click', () => toggleMobileNav(false));
  if (navFade) navFade.addEventListener('click', () => toggleMobileNav(false));
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileNav?.classList.contains('mobail__nav--open')) toggleMobileNav(false);
  });

  // Currency Conversion (Server-backed rates with cookie persistence)
  const currencyRates = {
    USD: { symbol: '$', rate: 1.0 },
    EUR: { symbol: '€', rate: 0.92 },
    GBP: { symbol: '£', rate: 0.79 },
  };
  let currentCurrency = localStorage.getItem('2rism_currency') || 'USD';

  function formatMoney(usd, curr) {
    const cfg = currencyRates[curr] || currencyRates.USD;
    const val = Math.round(Number(usd || 0) * cfg.rate);
    return `${cfg.symbol}${val.toLocaleString('en-US')}`;
  }

  function applyCurrency(curr) {
    if (!currencyRates[curr]) curr = 'USD';
    currentCurrency = curr;
    localStorage.setItem('2rism_currency', curr);
    document.cookie = `2rism_currency=${curr}; path=/; max-age=2592000; SameSite=Lax`;

    document.querySelectorAll('.currency-chip').forEach((chip) => {
      const active = chip.getAttribute('data-currency') === curr;
      chip.classList.toggle('is-active', active);
      chip.setAttribute('aria-checked', active ? 'true' : 'false');
    });

    document.querySelectorAll('[data-price-usd]').forEach((el) => {
      const usd = Number(el.getAttribute('data-price-usd') || 0);
      const prefix = el.getAttribute('data-price-prefix') || '';
      const suffix = el.getAttribute('data-price-suffix') || '';
      el.innerHTML = `${prefix}${formatMoney(usd, curr)}${suffix}`;
    });

    // Update hotel booking form total if present
    updateBookingTotal();
  }

  document.querySelectorAll('.currency-chip').forEach((chip) => {
    chip.addEventListener('click', () => {
      const curr = chip.getAttribute('data-currency');
      if (curr) applyCurrency(curr);
    });
  });

  // Favorites (Destinations) & Saved Guides
  function getJsonStore(key) {
    try {
      const parsed = JSON.parse(localStorage.getItem(key) || '[]');
      return Array.isArray(parsed) ? parsed : [];
    } catch {
      return [];
    }
  }

  function updateTripsBadge() {
    const count =
      getJsonStore('2rism_favorites_items').length +
      getJsonStore('2rism_saved_guides').length +
      getJsonStore('2rism_trips').length;
    document.querySelectorAll('[data-trips-count]').forEach((el) => {
      el.textContent = String(count);
      el.style.display = count > 0 ? 'inline-flex' : 'none';
    });
  }

  function initFavorites() {
    let favItems = getJsonStore('2rism_favorites_items');
    document.querySelectorAll('.card__btn-favorite, [data-favorite-btn]').forEach((btn) => {
      const slug = btn.getAttribute('data-id');
      if (!slug) return;
      const isSaved = favItems.some((item) => item.id === slug);
      btn.classList.toggle('is-liked', isSaved);

      btn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        favItems = getJsonStore('2rism_favorites_items');
        const title = btn.getAttribute('data-title') || btn.closest('.section__card')?.querySelector('.section__title')?.textContent?.trim() || slug;
        const url = btn.getAttribute('data-url') || btn.closest('.section__card')?.querySelector('.card__link')?.getAttribute('href') || `${langPrefix}/destinations/${slug}/`;
        const location = btn.getAttribute('data-location') || '';
        const price = btn.getAttribute('data-price') || '';

        const exists = favItems.some((item) => item.id === slug);
        if (exists) {
          favItems = favItems.filter((item) => item.id !== slug);
          btn.classList.remove('is-liked');
          showToast(lang === 'ru' ? `Удалено из «Моих поездок»: ${title}` : `Removed ${title} from My Trips`);
        } else {
          favItems.push({ id: slug, title, url, location, price });
          btn.classList.add('is-liked');
          showToast(lang === 'ru' ? `Сохранено в «Мои поездки»: ${title}` : `Saved ${title} to My Trips!`);
        }
        localStorage.setItem('2rism_favorites_items', JSON.stringify(favItems));
        updateTripsBadge();
      });
    });

    // Save Guide button
    document.querySelectorAll('[data-save-guide]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-save-guide');
        const title = btn.getAttribute('data-title') || document.title;
        const url = window.location.pathname;
        let guides = getJsonStore('2rism_saved_guides');
        if (!guides.some((g) => g.id === id)) {
          guides.push({ id, title, url });
          localStorage.setItem('2rism_saved_guides', JSON.stringify(guides));
          btn.classList.add('is-liked');
          updateTripsBadge();
          showToast(lang === 'ru' ? `Маршрут «${title}» сохранён!` : `Saved "${title}" to My Trips!`);
        } else {
          showToast(lang === 'ru' ? 'Маршрут уже в «Моих поездках»' : 'Already saved in My Trips');
        }
      });
    });
  }
  initFavorites();
  updateTripsBadge();

  // Client-side quick tabs on Home destinations grid
  const homeTabs = document.querySelectorAll('#home-dest-tabs .tab-chip');
  const homeDestCards = document.querySelectorAll('#destinations-grid .section__card');
  homeTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      homeTabs.forEach((t) => t.classList.remove('is-active'));
      tab.classList.add('is-active');
      const region = tab.getAttribute('data-filter');
      homeDestCards.forEach((card) => {
        const cr = card.getAttribute('data-region');
        card.classList.toggle('is-filtered-out', region !== 'all' && cr !== region);
      });
    });
  });

  // AJAX Catalog Filtering on /destinations/ and /hotels/
  const catalogFilterForm = document.getElementById('catalog-filter-form');
  if (catalogFilterForm) {
    const grid = document.getElementById('catalog-grid');
    const countEl = document.getElementById('catalog-count');
    const catalogType = catalogFilterForm.getAttribute('data-catalog-type') || 'destinations';

    const runCatalogFilter = async () => {
      const formData = new FormData(catalogFilterForm);
      const params = new URLSearchParams();
      for (const [k, v] of formData.entries()) {
        if (String(v).trim() !== '' && v !== 'all') params.set(k, String(v).trim());
      }
      params.set('type', catalogType);
      params.set('lang', lang);

      const urlParams = new URLSearchParams(params);
      urlParams.delete('type');
      urlParams.delete('lang');
      const nextUrl = window.location.pathname + (urlParams.toString() ? `?${urlParams.toString()}` : '');
      window.history.replaceState({}, '', nextUrl);

      try {
        const res = await fetch(`/api/v1/catalog?${params.toString()}`, {
          headers: { Accept: 'application/json' },
        });
        const data = await res.json();
        if (data.ok && grid) {
          grid.innerHTML = data.html;
          if (countEl) countEl.textContent = String(data.count);
          applyCurrency(currentCurrency);
          initFavorites();
        }
      } catch (err) {
        console.warn('AJAX filter fallback', err);
      }
    };

    catalogFilterForm.addEventListener('submit', (e) => {
      e.preventDefault();
      runCatalogFilter();
    });
    catalogFilterForm.querySelectorAll('select').forEach((sel) => {
      sel.addEventListener('change', runCatalogFilter);
    });
    catalogFilterForm.querySelectorAll('.tab-chip[data-region-val]').forEach((chip) => {
      chip.addEventListener('click', () => {
        catalogFilterForm.querySelectorAll('.tab-chip[data-region-val]').forEach((c) => c.classList.remove('is-active'));
        chip.classList.add('is-active');
        const hiddenRegion = catalogFilterForm.querySelector('input[name="region"]');
        if (hiddenRegion) hiddenRegion.value = chip.getAttribute('data-region-val') || 'all';
        runCatalogFilter();
      });
    });
  }

  // Real Hotel Booking Form (POST /api/v1/booking -> MODX DB)
  const bookingForm = document.getElementById('hotel-booking-form');
  const nightsInput = document.getElementById('booking-nights');
  const totalDisplay = document.getElementById('booking-total-display');

  function updateBookingTotal() {
    if (!bookingForm || !nightsInput || !totalDisplay) return;
    const baseUsd = Number(bookingForm.getAttribute('data-base-usd') || 0);
    const nights = Math.max(1, Math.min(30, Number(nightsInput.value || 3)));
    totalDisplay.textContent = formatMoney(baseUsd * nights, currentCurrency);
  }

  if (nightsInput) {
    nightsInput.addEventListener('input', updateBookingTotal);
    nightsInput.addEventListener('change', updateBookingTotal);
    const btnMinus = document.getElementById('nights-minus');
    const btnPlus = document.getElementById('nights-plus');
    if (btnMinus) {
      btnMinus.addEventListener('click', () => {
        const cur = Number(nightsInput.value || 3);
        if (cur > 1) {
          nightsInput.value = String(cur - 1);
          updateBookingTotal();
        }
      });
    }
    if (btnPlus) {
      btnPlus.addEventListener('click', () => {
        const cur = Number(nightsInput.value || 3);
        if (cur < 30) {
          nightsInput.value = String(cur + 1);
          updateBookingTotal();
        }
      });
    }
  }

  if (bookingForm) {
    const feedback = document.getElementById('booking-feedback');
    bookingForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = bookingForm.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      const payload = Object.fromEntries(new FormData(bookingForm).entries());
      payload.currency = currentCurrency;
      payload.lang = lang;
      payload.csrf = csrfToken;

      try {
        const res = await fetch('/api/v1/booking', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (data.ok && data.booking) {
          const b = data.booking;
          if (feedback) {
            feedback.className = 'form-feedback is-success';
            feedback.innerHTML =
              lang === 'ru'
                ? `<strong>✓ Бронирование ${b.ref} подтверждено!</strong><br>${b.hotel} · ${b.nights} ноч. · Итого: <strong>${b.total}</strong>`
                : `<strong>✓ Reservation ${b.ref} Confirmed!</strong><br>${b.hotel} · ${b.nights} nights · Total: <strong>${b.total}</strong>`;
          }
          const trips = getJsonStore('2rism_trips');
          trips.unshift(b);
          localStorage.setItem('2rism_trips', JSON.stringify(trips));
          updateTripsBadge();
          showToast(lang === 'ru' ? `Бронь ${b.ref} сохранена в базе!` : `Booking ${b.ref} saved to database!`);
          bookingForm.reset();
          if (nightsInput) nightsInput.value = '3';
          updateBookingTotal();
        } else if (feedback) {
          feedback.className = 'form-feedback is-error';
          feedback.textContent = data.error || 'Error';
        }
      } catch {
        if (feedback) {
          feedback.className = 'form-feedback is-error';
          feedback.textContent = lang === 'ru' ? 'Ошибка сети. Попробуйте снова.' : 'Network error. Please try again.';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // Real Contact Form (POST /api/v1/contact) + URL query prefill (?topic=&destination=)
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    const urlP = new URLSearchParams(window.location.search);
    const preDest = urlP.get('destination');
    const preTopic = urlP.get('topic');
    if (preTopic === 'custom') {
      const topicEl = contactForm.querySelector('#contact-topic');
      if (topicEl) topicEl.value = 'Custom Itinerary';
    }
    if (preDest) {
      const msgEl = contactForm.querySelector('#contact-message');
      if (msgEl && !msgEl.value) {
        msgEl.value =
          lang === 'ru'
            ? `Здравствуйте! Интересует авторский маршрут: ${preDest}. Подскажите, пожалуйста, доступные даты и отели.`
            : `Hi! I'm interested in a custom itinerary for ${preDest}. Could you share available dates and boutique stays?`;
      }
    }

    const feedback = document.getElementById('contact-feedback');
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = Object.fromEntries(new FormData(contactForm).entries());
      payload.lang = lang;
      payload.csrf = csrfToken;

      try {
        const res = await fetch('/api/v1/contact', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (data.ok) {
          if (feedback) {
            feedback.className = 'form-feedback is-success';
            feedback.textContent =
              lang === 'ru'
                ? '✓ Спасибо! Ваша заявка сохранена в базе MODX. Консьерж свяжется с вами в течение 2 часов.'
                : '✓ Thank you! Your inquiry has been saved. Our travel concierge will reply within 2 hours.';
          }
          contactForm.reset();
          showToast(lang === 'ru' ? 'Заявка отправлена!' : 'Inquiry sent!');
        } else if (feedback) {
          feedback.className = 'form-feedback is-error';
          feedback.textContent = data.error || 'Validation error';
        }
      } catch {
        if (feedback) {
          feedback.className = 'form-feedback is-error';
          feedback.textContent = lang === 'ru' ? 'Ошибка сети.' : 'Network error.';
        }
      }
    });
  }

  // Real Newsletter Form (POST /api/v1/newsletter)
  const newsletterForm = document.getElementById('newsletter-form');
  if (newsletterForm) {
    const feedback = document.getElementById('newsletter-feedback');
    newsletterForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const email = newsletterForm.querySelector('input[name="email"]')?.value.trim() || '';
      try {
        const res = await fetch('/api/v1/newsletter', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
          body: JSON.stringify({ email, lang, csrf: csrfToken }),
        });
        const data = await res.json();
        if (data.ok) {
          if (feedback) {
            feedback.className = 'newsletter-feedback is-success';
            feedback.textContent = data.message;
          }
          newsletterForm.reset();
          showToast(data.message);
        } else if (feedback) {
          feedback.className = 'newsletter-feedback is-error';
          feedback.textContent = data.error;
        }
      } catch {
        if (feedback) {
          feedback.className = 'newsletter-feedback is-error';
          feedback.textContent = lang === 'ru' ? 'Ошибка отправки' : 'Request failed';
        }
      }
    });
  }

  // Real Comments / Reviews Form (POST /api/v1/comment)
  const commentForm = document.getElementById('comment-form');
  if (commentForm) {
    const list = document.getElementById('reviews-list');
    const feedback = document.getElementById('comment-feedback');
    commentForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = Object.fromEntries(new FormData(commentForm).entries());
      payload.lang = lang;
      payload.csrf = csrfToken;

      try {
        const res = await fetch('/api/v1/comment', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (data.ok && data.comment) {
          const c = data.comment;
          const empty = list?.querySelector('.empty-comments');
          if (empty) empty.remove();
          const card = document.createElement('div');
          card.className = 'review-card';
          const stars = '★'.repeat(Number(c.rating || 5));
          card.innerHTML = `
            <div class="review-card__head">
              <span class="review-card__author"></span>
              <span class="review-card__stars">${stars}</span>
            </div>
            <p class="review-card__body"></p>
            <span class="review-card__date">${c.created_at}</span>
          `;
          card.querySelector('.review-card__author').textContent = c.author_name;
          card.querySelector('.review-card__body').textContent = c.body;
          if (list) list.prepend(card);
          commentForm.reset();
          if (feedback) {
            feedback.className = 'form-feedback is-success';
            feedback.textContent = lang === 'ru' ? '✓ Отзыв опубликован!' : '✓ Review published!';
          }
          showToast(lang === 'ru' ? 'Спасибо за отзыв!' : 'Thank you for your review!');
        } else if (feedback) {
          feedback.className = 'form-feedback is-error';
          feedback.textContent = data.error || 'Error';
        }
      } catch {
        if (feedback) {
          feedback.className = 'form-feedback is-error';
          feedback.textContent = lang === 'ru' ? 'Ошибка сети' : 'Network error';
        }
      }
    });
  }

  // Render /my-trips/ page dynamically from localStorage
  const myTripsRoot = document.getElementById('my-trips-root');
  if (myTripsRoot) {
    const bookingsBox = document.getElementById('my-trips-bookings');
    const favsBox = document.getElementById('my-trips-favorites');
    const guidesBox = document.getElementById('my-trips-guides');
    const emptyText = myTripsRoot.getAttribute('data-empty-text') || 'Nothing saved yet.';

    const bookings = getJsonStore('2rism_trips');
    const favs = getJsonStore('2rism_favorites_items');
    const guides = getJsonStore('2rism_saved_guides');

    if (bookingsBox) {
      bookingsBox.innerHTML = bookings.length
        ? bookings
            .map(
              (b) => `
          <div class="trip-ticket">
            <span class="trip-ticket__ref">${b.ref || '#TRV'}</span>
            <h3 class="trip-ticket__title">${b.hotel || ''}</h3>
            <p class="trip-ticket__meta">${b.nights || 3} ${lang === 'ru' ? 'ночей' : 'nights'} · ${b.total || ''} · ${b.date || ''}</p>
          </div>`
            )
            .join('')
        : `<div class="empty-state">${emptyText}</div>`;
    }

    if (favsBox) {
      favsBox.innerHTML = favs.length
        ? favs
            .map(
              (f) => `
          <a class="trip-ticket" href="${f.url}">
            <span class="trip-ticket__ref">${f.location || 'Destination'}</span>
            <h3 class="trip-ticket__title">${f.title}</h3>
            <p class="trip-ticket__meta">${lang === 'ru' ? 'Открыть направление →' : 'Explore destination →'}</p>
          </a>`
            )
            .join('')
        : `<div class="empty-state">${emptyText}</div>`;
    }

    if (guidesBox) {
      guidesBox.innerHTML = guides.length
        ? guides
            .map(
              (g) => `
          <a class="trip-ticket" href="${g.url}">
            <span class="trip-ticket__ref">Guide</span>
            <h3 class="trip-ticket__title">${g.title}</h3>
            <p class="trip-ticket__meta">${lang === 'ru' ? 'Открыть маршрут →' : 'Open itinerary →'}</p>
          </a>`
            )
            .join('')
        : `<div class="empty-state">${emptyText}</div>`;
    }

    const clearBtn = document.getElementById('btn-clear-trips');
    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        localStorage.removeItem('2rism_favorites_items');
        localStorage.removeItem('2rism_saved_guides');
        localStorage.removeItem('2rism_trips');
        window.location.reload();
      });
    }
  }

  // Guides category filter tabs
  const guideTabs = document.querySelectorAll('#guides-filter-tabs .tab-chip');
  const guideCards = document.querySelectorAll('#guides-grid .section__travel-block');
  guideTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      guideTabs.forEach((t) => t.classList.remove('is-active'));
      tab.classList.add('is-active');
      const cat = (tab.getAttribute('data-guide-filter') || 'all').toLowerCase();
      guideCards.forEach((card) => {
        const badge = (card.getAttribute('data-badge') || '').toLowerCase();
        card.style.display = cat === 'all' || badge.includes(cat) ? '' : 'none';
      });
    });
  });

  // Hero Autocomplete (redirects to /search/ on selection)
  const locationInput = document.getElementById('location');
  if (locationInput && typeof autoComplete !== 'undefined') {
    const suggestions =
      lang === 'ru'
        ? ['Биг-Сур, США', 'Прескотт, США', 'Форт-Майерс, США', 'Тусон, США', 'Сент-Джозеф, США', 'Мадрид, Испания', 'Салерно, Италия', 'Озеро Комо, Италия', 'Удайпур, Индия', 'Лос-Анджелес, США']
        : ['Big Sur, California', 'Prescott, Arizona', 'Fort Myers, Florida', 'Tucson, Arizona', 'St. Joseph, Michigan', 'Madrid, Spain', 'Salerno, Italy', 'Lake Como, Italy', 'Udaipur, India', 'Los Angeles, USA'];

    new autoComplete({
      selector: '#location',
      placeHolder: locationInput.getAttribute('placeholder') || '',
      data: { src: suggestions, cache: true },
      resultItem: { highlight: true },
      events: {
        input: {
          selection: (event) => {
            locationInput.value = event.detail.selection.value;
          },
        },
      },
      resultList: { maxResultsLimit: 6 },
      searchEngine: 'loose',
    });
  }

  applyCurrency(currentCurrency);
});
