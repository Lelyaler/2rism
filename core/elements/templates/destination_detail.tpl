{extends 'file:templates/base.tpl'}
{block 'bootstrap'}{'!TworismBootstrap' | snippet : ['page' => 'destination_detail']}{/block}

{block 'hero_meta'}
<div class="page-hero__meta">
  <span class="hero-pill">📍 {$tw.detail.location_label}</span>
  <span class="hero-pill">★ {$tw.detail.rating}</span>
  {if $tw.detail.duration}<span class="hero-pill">⏱ {$tw.detail.duration}</span>{/if}
  <span class="hero-pill" data-price-usd="{$tw.detail.price_usd}" data-price-prefix="{$t.from_price} ">{$t.from_price} ${$tw.detail.price_usd}</span>
</div>
{/block}

{block 'content'}
<section class="detail-section">
  <div class="container">
    <div class="detail-grid">
      <div>
        <img class="detail-cover" src="{$tw.detail.image}" alt="{$tw.detail.pagetitle}">
        <div class="detail-card">
          <h2 class="detail-card__title">{$tw.detail.longtitle}</h2>
          <div class="detail-prose">{$tw.detail.content}</div>
        </div>

        <div class="detail-card">
          <h2 class="detail-card__title">{$t.trip_info_title}</h2>
          <div class="facts-grid">
            <div class="fact-box">
              <span class="fact-box__label">{$t.trip_best_season}</span>
              <span class="fact-box__value">{if $tw.lang == 'ru'}Апрель – Октябрь{else}April – October{/if}</span>
            </div>
            <div class="fact-box">
              <span class="fact-box__label">{$t.search_activity}</span>
              <span class="fact-box__value">{$tw.detail.activity_type}</span>
            </div>
            <div class="fact-box">
              <span class="fact-box__label">{if $tw.lang == 'ru'}Рекомендуемый формат{else}Ideal Group{/if}</span>
              <span class="fact-box__value">{if $tw.lang == 'ru'}Пары и мини-группы 2–6 чел.{else}Couples &amp; Private Groups (2–6){/if}</span>
            </div>
            <div class="fact-box">
              <span class="fact-box__label">{if $tw.lang == 'ru'}Поддержка{else}Concierge{/if}</span>
              <span class="fact-box__value">{if $tw.lang == 'ru'}24/7 личный куратор + трансферы{else}24/7 Local Architect + Transfers{/if}</span>
            </div>
          </div>

          <h3 style="font-size:1.05rem;font-weight:700;margin:24px 0 12px;">{$t.trip_included_title}</h3>
          <div class="amenities-grid">
            <div class="amenity-item">✓ {if $tw.lang == 'ru'}Проверенные бутик-отели{else}Verified Boutique Stays{/if}</div>
            <div class="amenity-item">✓ {if $tw.lang == 'ru'}Индивидуальный трансфер{else}Private Airport Transfers{/if}</div>
            <div class="amenity-item">✓ {if $tw.lang == 'ru'}Авторская карта локаций{else}Curated Offline Route Map{/if}</div>
            <div class="amenity-item">✓ {if $tw.lang == 'ru'}Гибкая отмена за 7 дней{else}7-Day Flexible Cancellation{/if}</div>
          </div>
        </div>

        {if $tw.detail.itinerary | count > 0}
        <div class="detail-card">
          <h2 class="detail-card__title">{$t.itinerary_title}</h2>
          <div class="timeline-list">
            {foreach $tw.detail.itinerary as $step}
              <div class="timeline-item">
                <span class="timeline-item__time">{$step.time}</span>
                <h3 class="timeline-item__title">{$step.title}</h3>
                <p class="timeline-item__desc">{$step.desc}</p>
              </div>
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
            <span class="booking-panel__unit">{$tw.detail.duration}</span>
          </div>
          <div class="currency-selector" role="radiogroup" aria-label="{$t.currency_label}">
            <button type="button" class="currency-chip is-active" data-currency="USD" role="radio" aria-checked="true">$</button>
            <button type="button" class="currency-chip" data-currency="EUR" role="radio" aria-checked="false">€</button>
            <button type="button" class="currency-chip" data-currency="GBP" role="radio" aria-checked="false">£</button>
          </div>
        </div>
        <div class="card__tags" style="margin-bottom:20px;">
          {foreach $tw.detail.tags as $tag}
            <span class="tag-pill">{$tag}</span>
          {/foreach}
        </div>
        <a class="btn-primary-full" href="{$tw.prefix}/contact/?topic=custom&destination={$tw.detail.pagetitle | urlencode}" style="margin-bottom:12px;">
          {$t.contact_topic_custom} →
        </a>
        <button
          class="btn-outline-full"
          type="button"
          data-favorite-btn
          data-id="{$tw.detail.alias}"
          data-title="{$tw.detail.pagetitle}"
          data-url="{$tw.detail.url}"
          data-location="{$tw.detail.location_label}"
          data-price="{$tw.detail.price_usd}"
        >
          ♥ {$t.save_favorite}
        </button>

        {if $tw.related_hotels | count > 0}
        <div style="margin-top:26px;padding-top:20px;border-top:1px solid var(--border-subtle);">
          <h3 style="font-size:15px;font-weight:700;margin-bottom:12px;">{$t.related_hotels}</h3>
          <div style="display:flex;flex-direction:column;gap:12px;">
            {foreach $tw.related_hotels as $rh}
              <a href="{$rh.url}" style="display:flex;gap:12px;align-items:center;padding:8px;border-radius:10px;background:var(--bg-page);">
                <img src="{$rh.image}" alt="{$rh.pagetitle}" width="56" height="56" style="width:56px;height:56px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                <div>
                  <div style="font-size:13px;font-weight:600;color:var(--text-main);">{$rh.pagetitle}</div>
                  <div style="font-size:12px;color:var(--text-muted);" data-price-usd="{$rh.price_usd}" data-price-suffix=" {$t.per_night}">${$rh.price_usd} {$t.per_night}</div>
                </div>
              </a>
            {/foreach}
          </div>
        </div>
        {/if}
      </aside>
    </div>
  </div>
</section>
{/block}
