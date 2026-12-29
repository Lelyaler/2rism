{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'contact']}{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <div class="contact-grid">
      <div class="detail-card">
        <h2 class="detail-card__title">{$t.contact_title}</h2>
        <p style="color:var(--text-muted);margin-bottom:22px;">{$t.contact_subtitle}</p>
        <form id="contact-form">
          <div class="form-row-2">
            <div class="form-field">
              <label for="contact-name">{$t.booking_name}</label>
              <input class="form-control" id="contact-name" name="name" type="text" required>
            </div>
            <div class="form-field">
              <label for="contact-email">{$t.booking_email}</label>
              <input class="form-control" id="contact-email" name="email" type="email" required>
            </div>
          </div>
          <div class="form-field">
            <label for="contact-topic">{$t.contact_topic}</label>
            <select class="form-control" id="contact-topic" name="topic">
              <option value="Custom Itinerary">{$t.contact_topic_custom}</option>
              <option value="Hotel Booking">{$t.contact_topic_hotel}</option>
              <option value="Boutique Partnership">{$t.contact_topic_partner}</option>
            </select>
          </div>
          <div class="form-field">
            <label for="contact-message">{$t.contact_message}</label>
            <textarea class="form-control" id="contact-message" name="message" rows="5" required></textarea>
          </div>
          <button class="btn-primary-full" type="submit">{$t.contact_send}</button>
          <div class="form-feedback" id="contact-feedback" aria-live="polite"></div>
        </form>
      </div>

      <aside class="detail-card">
        <h3 class="detail-card__title">2rism Concierge Desk</h3>
        <div class="contact-info-item">
          <span class="contact-info-label">Email</span>
          <span class="contact-info-val">concierge@2rism.travel</span>
        </div>
        <div class="contact-info-item">
          <span class="contact-info-label">24/7 Line</span>
          <span class="contact-info-val">+1 (415) 890-2410</span>
        </div>
        <div class="contact-info-item">
          <span class="contact-info-label">{if $tw.lang == 'ru'}Офисы{else}Offices{/if}</span>
          <span class="contact-info-val">{if $tw.lang == 'ru'}Сан-Франциско · Милан · Минск{else}San Francisco · Milan · Minsk{/if}</span>
        </div>
        <div class="contact-info-item">
          <span class="contact-info-label">{if $tw.lang == 'ru'}Время ответа{else}Response Time{/if}</span>
          <span class="contact-info-val">{if $tw.lang == 'ru'}В течение 2 часов (без выходных){else}Under 2 hours (7 days a week){/if}</span>
        </div>
      </aside>
    </div>

    <div class="feature-band">
      <div class="section__header" style="margin-bottom:20px;">
        <h2 class="header__cards">{$t.faq_title}</h2>
      </div>
      <div class="faq-list">
        <details class="faq-item" open>
          <summary>{if $tw.lang == 'ru'}Как быстро вы готовите индивидуальный маршрут?{else}How fast do you prepare a custom travel itinerary?{/if}</summary>
          <p>{if $tw.lang == 'ru'}Первый вариант маршрута с отелями, логистикой и бюджетом отправляем в течение 24 часов после получения вашей заявки.{else}We deliver your initial bespoke itinerary with curated boutique stays, transfers, and pricing within 24 hours of your inquiry.{/if}</p>
        </details>
        <details class="faq-item">
          <summary>{if $tw.lang == 'ru'}Какие условия отмены бронирования отелей?{else}What is your hotel cancellation policy?{/if}</summary>
          <p>{if $tw.lang == 'ru'}Большинство наших партнёрских бутик-отелей поддерживают бесплатную отмену или перенос дат за 7 дней до заезда.{else}Most of our curated partner properties offer free date changes or penalty-free cancellation up to 7 days before check-in.{/if}</p>
        </details>
        <details class="faq-item">
          <summary>{if $tw.lang == 'ru'}Входят ли в стоимость трансферы и локальные гиды?{else}Are airport transfers and private guides included?{/if}</summary>
          <p>{if $tw.lang == 'ru'}Да, в авторских маршрутах по умолчанию предусмотрены частные трансферы и сертифицированные местные гиды — или мы можем забронировать только проживание.{else}Yes — our full itineraries include private transfers and vetted local guides, or you can book standalone boutique stays directly.{/if}</p>
        </details>
        <details class="faq-item">
          <summary>{if $tw.lang == 'ru'}В какой валюте можно оплачивать поездки?{else}Which currencies do you accept?{/if}</summary>
          <p>{if $tw.lang == 'ru'}Мы принимаем оплату в USD, EUR и GBP без скрытых комиссий конвертации — вы можете переключить валюту прямо на сайте.{else}We accept USD, EUR, and GBP with transparent rates — switch your preferred currency anytime in our catalog or hotel cards.{/if}</p>
        </details>
      </div>
    </div>
  </div>
</section>
{/block}
