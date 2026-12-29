{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'hotel_detail']}{/block}

{block 'hero_meta'}
<div class="page-hero__meta">
  <span class="hero-pill">📍 {$tw.detail.location_label}</span>
  <span class="hero-pill">★ {$tw.detail.rating} ({$tw.detail.reviews_count} {$t.comments_count})</span>
  {if $tw.detail.badge}<span class="hero-pill">✦ {$tw.detail.badge}</span>{/if}
</div>
{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <div class="detail-grid">
      <div>
        <img class="detail-cover" src="{$tw.detail.image}" alt="{$tw.detail.pagetitle}">
        <div class="detail-card">
          <h2 class="detail-card__title">{$tw.detail.pagetitle}</h2>
          <div class="detail-prose">{$tw.detail.content}</div>
        </div>

        {if $tw.detail.amenities | count > 0}
        <div class="detail-card">
          <h2 class="detail-card__title">{$t.amenities_title}</h2>
          <div class="amenities-grid">
            {foreach $tw.detail.amenities as $am}
              <div class="amenity-item">✓ {$am.title}</div>
            {/foreach}
          </div>
        </div>
        {/if}

        {include 'file:chunks/reviews.tpl' comments=$tw.comments detail=$tw.detail t=$t}
      </div>

      <aside class="booking-panel">
        <div class="booking-panel__price">
          <div>
            <span class="booking-panel__amount" data-price-usd="{$tw.detail.price_usd}">${$tw.detail.price_usd}</span>
            <span class="booking-panel__unit">{$t.per_night}</span>
          </div>
          <div class="currency-selector" role="radiogroup" aria-label="{$t.currency_label}">
            <button type="button" class="currency-chip is-active" data-currency="USD" role="radio" aria-checked="true">$</button>
            <button type="button" class="currency-chip" data-currency="EUR" role="radio" aria-checked="false">€</button>
            <button type="button" class="currency-chip" data-currency="GBP" role="radio" aria-checked="false">£</button>
          </div>
        </div>

        <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:14px;">{$t.booking_title}</h3>
        <form id="hotel-booking-form" data-base-usd="{$tw.detail.price_usd}">
          <input type="hidden" name="hotel_id" value="{$tw.detail.id}">
          <div class="form-field">
            <label for="booking-name">{$t.booking_name}</label>
            <input class="form-control" id="booking-name" name="guest_name" type="text" required>
          </div>
          <div class="form-field">
            <label for="booking-email">{$t.booking_email}</label>
            <input class="form-control" id="booking-email" name="guest_email" type="email" required>
          </div>
          <div class="form-field">
            <label for="booking-checkin">{$t.booking_checkin}</label>
            <input class="form-control" id="booking-checkin" name="checkin_date" type="text" placeholder="YYYY-MM-DD">
          </div>
          <div class="form-row-2">
            <div class="form-field">
              <label for="booking-nights">{$t.booking_nights}</label>
              <div class="nights-stepper">
                <button class="nights-stepper__btn" type="button" id="nights-minus" aria-label="Decrease nights">−</button>
                <input class="nights-stepper__input" id="booking-nights" name="nights" type="number" min="1" max="30" value="3">
                <button class="nights-stepper__btn" type="button" id="nights-plus" aria-label="Increase nights">+</button>
              </div>
            </div>
            <div class="form-field">
              <label for="booking-guests">{$t.booking_guests}</label>
              <input class="form-control" id="booking-guests" name="guests" type="number" min="1" max="10" value="2">
            </div>
          </div>
          <div class="form-field">
            <label for="booking-notes">{$t.booking_notes}</label>
            <textarea class="form-control" id="booking-notes" name="notes" rows="2"></textarea>
          </div>

          <div class="booking-summary-bar">
            <span>{$t.booking_total}</span>
            <span id="booking-total-display">$0</span>
          </div>

          <button class="btn-primary-full" type="submit">{$t.book_now}</button>
          <div class="form-feedback" id="booking-feedback" aria-live="polite"></div>
        </form>
      </aside>
    </div>

    {if $tw.other_hotels | count > 0}
    <div class="feature-band">
      <div class="section__header" style="margin-bottom:24px;">
        <h2 class="header__cards">{$t.other_hotels}</h2>
      </div>
      <div class="section__cards section__cards--hotels-3">
        {foreach $tw.other_hotels as $oh}
          {if $oh@index < 3}
            {include 'file:chunks/card_hotel.tpl' item=$oh t=$t}
          {/if}
        {/foreach}
      </div>
    </div>
    {/if}
  </div>
</section>
{/block}
